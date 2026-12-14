<?php
/*
 *********************************************************************************************************
 * daloRADIUS - RADIUS Web Platform
 * Copyright (C) 2007 - Liran Tal <liran@lirantal.com> All Rights Reserved.
 *********************************************************************************************************
 * Operator single sign-on with OpenID Connect.
 *
 * Implements the OpenID Connect Core 1.0 authorization code flow for a
 * confidential (or PKCE-only public) client:
 *
 *  - provider metadata from OpenID Connect Discovery 1.0, with an exact issuer match;
 *  - PKCE with S256 (RFC 7636), `state`, and `nonce` on every request;
 *  - the authorization response `iss` parameter (RFC 9207) against IdP mix-up;
 *  - ID token signature verification against the provider JWK Set with the
 *    vendored firebase/php-jwt library, restricted to asymmetric algorithms;
 *  - `iss`, `aud`, `azp`, `exp`, `iat`, `nbf`, and `nonce` claim validation;
 *  - optional group, `acr`, and `amr` authorization requirements.
 *
 * The operator is identified only by the immutable `sub` claim, which must be
 * stored beforehand in the operator's `external_id`. Mutable claims such as
 * `email` or `preferred_username` are never used to select or link an account.
 *
 * HTTP access is injectable so the flow can be tested without a live provider.
 */

if (isset($_SERVER['PHP_SELF']) && strpos($_SERVER['PHP_SELF'], '/library/operator_oidc.php') !== false) {
    header('Location: ../index.php');
    exit;
}

require_once __DIR__ . '/../../common/library/php-jwt/autoload.php';
require_once __DIR__ . '/operator_auth.php';
require_once __DIR__ . '/../include/management/operator_identity.php';

use Firebase\JWT\BeforeValidException;
use Firebase\JWT\ExpiredException;
use Firebase\JWT\JWK;
use Firebase\JWT\JWT;
use Firebase\JWT\SignatureInvalidException;

/** A failure whose message is a fixed, log-safe reason code. */
final class OperatorOidcException extends RuntimeException
{
}

interface OperatorOidcHttpClient
{
    /**
     * @param string      $method  GET or POST
     * @param string      $url     Absolute URL
     * @param string[]    $headers Raw "Name: value" request headers
     * @param string|null $body    Request body for POST
     * @return array{status:int, body:string}
     */
    public function request($method, $url, array $headers = array(), $body = null);
}

/** Native cURL transport: no redirects, bounded time and response size. */
final class OperatorOidcCurlHttpClient implements OperatorOidcHttpClient
{
    const MAX_RESPONSE_BYTES = 1048576;

    private $timeout;
    private $verify;
    private $caFile;
    private $allowHttp;

    public function __construct($timeout = 5, $verify = true, $caFile = '', $allowHttp = false)
    {
        $this->timeout = max(1, (int) $timeout);
        $this->verify = (bool) $verify;
        $this->caFile = is_string($caFile) ? $caFile : '';
        $this->allowHttp = (bool) $allowHttp;
    }

    public function request($method, $url, array $headers = array(), $body = null)
    {
        if (!function_exists('curl_init')) {
            throw new OperatorOidcException('oidc_curl_unavailable');
        }
        $handle = curl_init();
        if ($handle === false) {
            throw new OperatorOidcException('oidc_http_failed');
        }
        $received = '';
        $tooLarge = false;
        $options = array(
            CURLOPT_URL => (string) $url,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_CONNECTTIMEOUT => $this->timeout,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_SSL_VERIFYPEER => $this->verify,
            CURLOPT_SSL_VERIFYHOST => $this->verify ? 2 : 0,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_USERAGENT => 'daloRADIUS-OIDC',
            CURLOPT_WRITEFUNCTION => function ($unused, $chunk) use (&$received, &$tooLarge) {
                if (strlen($received) + strlen($chunk) > self::MAX_RESPONSE_BYTES) {
                    $tooLarge = true;
                    return 0;
                }
                $received .= $chunk;
                return strlen($chunk);
            },
        );
        if (defined('CURLOPT_PROTOCOLS_STR')) {
            $options[CURLOPT_PROTOCOLS_STR] = $this->allowHttp ? 'http,https' : 'https';
        } else {
            $options[CURLOPT_PROTOCOLS] = $this->allowHttp ? (CURLPROTO_HTTP | CURLPROTO_HTTPS) : CURLPROTO_HTTPS;
        }
        if ($this->caFile !== '') {
            $options[CURLOPT_CAINFO] = $this->caFile;
        }
        if (strtoupper((string) $method) === 'POST') {
            $options[CURLOPT_POST] = true;
            $options[CURLOPT_POSTFIELDS] = (string) $body;
        }
        if (!curl_setopt_array($handle, $options)) {
            throw new OperatorOidcException('oidc_http_failed');
        }
        $ok = curl_exec($handle);
        $status = (int) curl_getinfo($handle, CURLINFO_RESPONSE_CODE);
        unset($handle);
        if ($tooLarge) {
            throw new OperatorOidcException('oidc_http_response_too_large');
        }
        if ($ok === false) {
            throw new OperatorOidcException('oidc_http_failed');
        }
        return array('status' => $status, 'body' => $received);
    }
}

final class OperatorOidcClient
{
    const PENDING_MAX_AGE_SECONDS = 600;
    const TIMEOUT_MIN_SECONDS = 1;
    const TIMEOUT_MAX_SECONDS = 30;
    const CLOCK_SKEW_MAX_SECONDS = 300;
    const MAX_ID_TOKEN_BYTES = 16384;
    const MAX_CODE_BYTES = 4096;
    const SUPPORTED_ALGS = array('RS256', 'RS384', 'RS512', 'ES256', 'ES384', 'EdDSA');
    const DEFAULT_ALGS = array('RS256', 'RS384', 'RS512', 'ES256', 'ES384');

    private $config;
    private $configError = null;
    private $http;
    private $clock;
    private $discovery = null;

    /**
     * @param array                       $config Provider settings (see dalo_operator_oidc_provider_config()).
     * @param OperatorOidcHttpClient|null $http   Transport; cURL when omitted.
     * @param callable|null               $clock  Returns the current Unix time; time() when omitted.
     */
    public function __construct(array $config, $http = null, $clock = null)
    {
        try {
            $this->config = self::normalizeConfig($config);
        } catch (OperatorOidcException $exception) {
            $this->config = null;
            $this->configError = $exception->getMessage();
        }
        if ($http !== null && !$http instanceof OperatorOidcHttpClient) {
            throw new InvalidArgumentException('Invalid OIDC HTTP client');
        }
        if ($http === null && $this->config !== null) {
            $http = new OperatorOidcCurlHttpClient($this->config['timeout'], $this->config['tls_verify'],
                $this->config['tls_ca_file'], $this->config['allow_insecure_http']);
        }
        $this->http = $http;
        $this->clock = is_callable($clock) ? $clock : null;
    }

    public function getName()
    {
        return 'oidc';
    }

    /** @return string|null A log-safe reason when the configuration is unusable. */
    public function configurationError()
    {
        return $this->configError;
    }

    /**
     * Start an authentication request.
     *
     * @return array{url:string, pending:array} Redirect URL and the values to keep server-side.
     */
    public function beginAuthentication()
    {
        $this->assertConfigured();
        $discovery = $this->discover();

        $state = self::randomToken();
        $nonce = self::randomToken();
        $verifier = self::randomToken();
        $params = array(
            'response_type' => 'code',
            'client_id' => $this->config['client_id'],
            'redirect_uri' => $this->config['redirect_uri'],
            'scope' => implode(' ', $this->config['scopes']),
            'state' => $state,
            'nonce' => $nonce,
            'code_challenge' => self::pkceChallenge($verifier),
            'code_challenge_method' => 'S256',
        );
        if ($this->config['required_acr']) {
            $params['acr_values'] = implode(' ', $this->config['required_acr']);
        }
        if ($this->config['prompt'] !== '') {
            $params['prompt'] = $this->config['prompt'];
        }

        return array(
            'url' => self::appendQuery($discovery['authorization_endpoint'], $params),
            'pending' => array(
                'state' => $state,
                'nonce' => $nonce,
                'code_verifier' => $verifier,
                'created_at' => $this->now(),
            ),
        );
    }

    /**
     * Complete an authentication request from the redirect URI query.
     *
     * @param array      $query   The callback query parameters ($_GET).
     * @param array|null $pending The values returned by beginAuthentication() for this state.
     * @return OperatorAuthResult Success carries external_id (= sub) and the validated claims.
     */
    public function completeAuthentication(array $query, $pending)
    {
        try {
            $this->assertConfigured();
            if (!is_array($pending) || !self::pendingIsUsable($pending, $this->now())) {
                return OperatorAuthResult::failure('oidc_state_invalid');
            }
            $state = $query['state'] ?? null;
            if (!is_string($state) || !hash_equals((string) $pending['state'], $state)) {
                return OperatorAuthResult::failure('oidc_state_invalid');
            }
            if (array_key_exists('error', $query)) {
                return OperatorAuthResult::failure('oidc_idp_error');
            }
            $code = $query['code'] ?? null;
            if (!is_string($code) || $code === '' || strlen($code) > self::MAX_CODE_BYTES) {
                return OperatorAuthResult::failure('oidc_code_missing');
            }

            $discovery = $this->discover();
            // RFC 9207: reject a response minted by a different authorization server.
            if (array_key_exists('iss', $query)) {
                if (!is_string($query['iss']) || $query['iss'] !== $this->config['issuer']) {
                    return OperatorAuthResult::failure('oidc_issuer_mismatch');
                }
            } elseif (($discovery['authorization_response_iss_parameter_supported'] ?? false) === true) {
                return OperatorAuthResult::failure('oidc_issuer_missing');
            }

            $tokens = $this->exchangeCode($discovery, $code, (string) $pending['code_verifier']);
            $claims = $this->validateIdToken($tokens['id_token'], (string) $pending['nonce'], $discovery);
            $this->authorize($claims);

            $identity = array(
                'source' => 'oidc',
                'external_id' => $claims['sub'],
                'username' => self::displayName($claims),
                'claims' => $claims,
                'id_token' => $tokens['id_token'],
            );
            return OperatorAuthResult::success($identity);
        } catch (OperatorOidcException $exception) {
            return OperatorAuthResult::failure($exception->getMessage());
        }
    }

    /**
     * RP-initiated logout URL, or null when the provider does not publish an
     * end_session_endpoint.
     */
    public function buildLogoutUrl($idTokenHint = null)
    {
        $this->assertConfigured();
        $discovery = $this->discover();
        if (!isset($discovery['end_session_endpoint'])) {
            return null;
        }
        $params = array('client_id' => $this->config['client_id']);
        if (is_string($idTokenHint) && $idTokenHint !== '' && strlen($idTokenHint) <= self::MAX_ID_TOKEN_BYTES) {
            $params['id_token_hint'] = $idTokenHint;
        }
        if ($this->config['post_logout_redirect_uri'] !== '') {
            $params['post_logout_redirect_uri'] = $this->config['post_logout_redirect_uri'];
        }
        return self::appendQuery($discovery['end_session_endpoint'], $params);
    }

    /** Provider metadata, fetched once per request and bound to the configured issuer. */
    public function discover()
    {
        $this->assertConfigured();
        if ($this->discovery !== null) {
            return $this->discovery;
        }
        $url = rtrim($this->config['issuer'], '/') . '/.well-known/openid-configuration';
        $document = $this->getJson($url, 'oidc_discovery_failed');
        if (!isset($document['issuer']) || !is_string($document['issuer'])
            || $document['issuer'] !== $this->config['issuer']) {
            throw new OperatorOidcException('oidc_discovery_issuer_mismatch');
        }
        foreach (array('authorization_endpoint', 'token_endpoint', 'jwks_uri') as $required) {
            if (!isset($document[$required]) || !$this->isAllowedUrl($document[$required])) {
                throw new OperatorOidcException('oidc_discovery_invalid');
            }
        }
        if (isset($document['end_session_endpoint']) && !$this->isAllowedUrl($document['end_session_endpoint'])) {
            unset($document['end_session_endpoint']);
        }
        $this->discovery = $document;
        return $document;
    }

    private function exchangeCode(array $discovery, $code, $verifier)
    {
        $form = array(
            'grant_type' => 'authorization_code',
            'code' => $code,
            'redirect_uri' => $this->config['redirect_uri'],
            'code_verifier' => $verifier,
        );
        $headers = array(
            'Accept: application/json',
            'Content-Type: application/x-www-form-urlencoded',
        );
        switch ($this->config['token_auth_method']) {
            case 'client_secret_basic':
                // RFC 6749 section 2.3.1: form-encode both values before Basic encoding.
                $headers[] = 'Authorization: Basic ' . base64_encode(
                    urlencode($this->config['client_id']) . ':' . urlencode($this->config['client_secret']));
                break;
            case 'client_secret_post':
                $form['client_id'] = $this->config['client_id'];
                $form['client_secret'] = $this->config['client_secret'];
                break;
            default:
                $form['client_id'] = $this->config['client_id'];
        }

        $response = $this->http->request('POST', $discovery['token_endpoint'], $headers,
            http_build_query($form, '', '&', PHP_QUERY_RFC1738));
        if (!is_array($response) || (int) ($response['status'] ?? 0) !== 200) {
            throw new OperatorOidcException('oidc_token_request_failed');
        }
        $tokens = json_decode((string) ($response['body'] ?? ''), true);
        if (!is_array($tokens)) {
            throw new OperatorOidcException('oidc_token_response_invalid');
        }
        if (isset($tokens['token_type']) && (!is_string($tokens['token_type'])
            || strcasecmp($tokens['token_type'], 'Bearer') !== 0)) {
            throw new OperatorOidcException('oidc_token_response_invalid');
        }
        if (!isset($tokens['id_token']) || !is_string($tokens['id_token']) || $tokens['id_token'] === '') {
            throw new OperatorOidcException('oidc_id_token_missing');
        }
        return $tokens;
    }

    /** @return array The validated ID token claims. */
    public function validateIdToken($jwt, $nonce, array $discovery)
    {
        if (!is_string($jwt) || strlen($jwt) > self::MAX_ID_TOKEN_BYTES || substr_count($jwt, '.') !== 2) {
            throw new OperatorOidcException('oidc_id_token_malformed');
        }
        $segments = explode('.', $jwt);
        try {
            $header = json_decode(JWT::urlsafeB64Decode($segments[0]), true);
        } catch (Throwable $exception) {
            $header = null;
        }
        if (!is_array($header) || !isset($header['alg']) || !is_string($header['alg'])) {
            throw new OperatorOidcException('oidc_id_token_malformed');
        }
        // RFC 7515 section 4.1.11: no critical header extension is understood here.
        if (array_key_exists('crit', $header)) {
            throw new OperatorOidcException('oidc_id_token_malformed');
        }
        $alg = $header['alg'];
        if (!in_array($alg, $this->config['allowed_algs'], true)) {
            throw new OperatorOidcException('oidc_alg_not_allowed');
        }
        $kid = null;
        if (array_key_exists('kid', $header)) {
            if (!is_string($header['kid']) || $header['kid'] === '') {
                throw new OperatorOidcException('oidc_id_token_malformed');
            }
            $kid = $header['kid'];
        }

        $jwks = $this->getJson($discovery['jwks_uri'], 'oidc_jwks_failed');
        $key = self::selectKey($jwks, $alg, $kid);

        $previousLeeway = JWT::$leeway;
        $previousTimestamp = JWT::$timestamp;
        JWT::$leeway = $this->config['clock_skew'];
        JWT::$timestamp = $this->now();
        try {
            $payload = JWT::decode($jwt, $key);
        } catch (ExpiredException $exception) {
            throw new OperatorOidcException('oidc_id_token_expired');
        } catch (BeforeValidException $exception) {
            throw new OperatorOidcException('oidc_id_token_not_yet_valid');
        } catch (SignatureInvalidException $exception) {
            throw new OperatorOidcException('oidc_signature_invalid');
        } catch (Throwable $exception) {
            throw new OperatorOidcException('oidc_id_token_invalid');
        } finally {
            JWT::$leeway = $previousLeeway;
            JWT::$timestamp = $previousTimestamp;
        }

        $claims = json_decode(json_encode($payload), true);
        if (!is_array($claims)) {
            throw new OperatorOidcException('oidc_id_token_invalid');
        }
        if (!isset($claims['iss']) || !is_string($claims['iss']) || $claims['iss'] !== $this->config['issuer']) {
            throw new OperatorOidcException('oidc_issuer_mismatch');
        }

        $audience = $claims['aud'] ?? null;
        if (is_string($audience)) {
            $audience = array($audience);
        }
        if (!is_array($audience) || !$audience || !in_array($this->config['client_id'], $audience, true)) {
            throw new OperatorOidcException('oidc_audience_mismatch');
        }
        foreach ($audience as $value) {
            if (!is_string($value)) {
                throw new OperatorOidcException('oidc_audience_mismatch');
            }
        }
        if (count($audience) > 1 && !array_key_exists('azp', $claims)) {
            throw new OperatorOidcException('oidc_azp_mismatch');
        }
        if (array_key_exists('azp', $claims)
            && (!is_string($claims['azp']) || $claims['azp'] !== $this->config['client_id'])) {
            throw new OperatorOidcException('oidc_azp_mismatch');
        }

        // OIDC Core 3.1.3.7 requires exp and iat; php-jwt only checks them when present.
        if (!isset($claims['exp']) || !is_numeric($claims['exp'])
            || !isset($claims['iat']) || !is_numeric($claims['iat'])) {
            throw new OperatorOidcException('oidc_id_token_invalid');
        }
        // php-jwt skips its iat check whenever nbf is present: check it here as well.
        if ((float) $claims['iat'] > $this->now() + $this->config['clock_skew']) {
            throw new OperatorOidcException('oidc_id_token_not_yet_valid');
        }
        if (!isset($claims['nonce']) || !is_string($claims['nonce']) || $nonce === ''
            || !hash_equals($nonce, $claims['nonce'])) {
            throw new OperatorOidcException('oidc_nonce_mismatch');
        }
        if (!operator_oidc_subject_is_valid($claims['sub'] ?? null)) {
            throw new OperatorOidcException('oidc_subject_invalid');
        }
        return $claims;
    }

    private function authorize(array $claims)
    {
        if ($this->config['allowed_groups']) {
            $groups = self::claimValues($claims, $this->config['groups_claim']);
            if (!array_intersect($this->config['allowed_groups'], $groups)) {
                throw new OperatorOidcException('oidc_group_not_allowed');
            }
        }
        if ($this->config['required_acr']) {
            $acr = $claims['acr'] ?? null;
            if (!is_string($acr) || !in_array($acr, $this->config['required_acr'], true)) {
                throw new OperatorOidcException('oidc_acr_not_satisfied');
            }
        }
        if ($this->config['required_amr']) {
            $amr = self::claimValues($claims, 'amr');
            if (!array_intersect($this->config['required_amr'], $amr)) {
                throw new OperatorOidcException('oidc_amr_not_satisfied');
            }
        }
    }

    /**
     * Pick exactly one public signing key compatible with the token algorithm.
     * Symmetric ("oct") keys are never considered.
     */
    public static function selectKey($jwks, $alg, $kid)
    {
        if (!is_array($jwks) || !isset($jwks['keys']) || !is_array($jwks['keys'])) {
            throw new OperatorOidcException('oidc_jwks_invalid');
        }
        $family = array('RS256' => 'RSA', 'RS384' => 'RSA', 'RS512' => 'RSA',
                        'ES256' => 'EC', 'ES384' => 'EC', 'EdDSA' => 'OKP');
        $curves = array('ES256' => 'P-256', 'ES384' => 'P-384');
        if (!isset($family[$alg])) {
            throw new OperatorOidcException('oidc_alg_not_allowed');
        }
        $candidates = array();
        foreach ($jwks['keys'] as $jwk) {
            if (!is_array($jwk) || ($jwk['kty'] ?? null) !== $family[$alg]) {
                continue;
            }
            if (isset($jwk['use']) && $jwk['use'] !== 'sig') {
                continue;
            }
            if (isset($jwk['key_ops']) && (!is_array($jwk['key_ops']) || !in_array('verify', $jwk['key_ops'], true))) {
                continue;
            }
            if (isset($jwk['alg']) && $jwk['alg'] !== $alg) {
                continue;
            }
            if (isset($curves[$alg]) && ($jwk['crv'] ?? null) !== $curves[$alg]) {
                continue;
            }
            if ($kid !== null && (!isset($jwk['kid']) || !is_scalar($jwk['kid']) || (string) $jwk['kid'] !== $kid)) {
                continue;
            }
            $candidates[] = $jwk;
        }
        if (count($candidates) !== 1) {
            throw new OperatorOidcException('oidc_signing_key_not_found');
        }
        $jwk = $candidates[0];
        $jwk['alg'] = $alg;
        try {
            $key = JWK::parseKey($jwk, $alg);
        } catch (Throwable $exception) {
            $key = null;
        }
        if ($key === null) {
            throw new OperatorOidcException('oidc_signing_key_invalid');
        }
        return $key;
    }

    /**
     * String values of a claim. A claim name containing dots is looked up
     * literally first, then as a path into nested objects (e.g. realm_access.roles).
     */
    public static function claimValues(array $claims, $path)
    {
        if (!is_string($path) || $path === '') {
            return array();
        }
        if (array_key_exists($path, $claims)) {
            $value = $claims[$path];
        } else {
            $value = $claims;
            foreach (explode('.', $path) as $segment) {
                if (!is_array($value) || !array_key_exists($segment, $value)) {
                    return array();
                }
                $value = $value[$segment];
            }
        }
        if (is_string($value)) {
            return array($value);
        }
        if (!is_array($value)) {
            return array();
        }
        return array_values(array_filter($value, 'is_string'));
    }

    public static function pendingIsUsable(array $pending, $now)
    {
        foreach (array('state', 'nonce', 'code_verifier') as $key) {
            if (!isset($pending[$key]) || !is_string($pending[$key]) || $pending[$key] === '') {
                return false;
            }
        }
        $created = $pending['created_at'] ?? null;
        return is_int($created) && $created <= $now + 5
            && $created >= $now - self::PENDING_MAX_AGE_SECONDS;
    }

    public static function pkceChallenge($verifier)
    {
        return self::base64UrlEncode(hash('sha256', $verifier, true));
    }

    private static function displayName(array $claims)
    {
        foreach (array('preferred_username', 'email', 'name') as $claim) {
            if (isset($claims[$claim]) && is_string($claims[$claim]) && $claims[$claim] !== '') {
                return $claims[$claim];
            }
        }
        return $claims['sub'];
    }

    private function getJson($url, $failure)
    {
        $response = $this->http->request('GET', $url, array('Accept: application/json'));
        if (!is_array($response) || (int) ($response['status'] ?? 0) !== 200) {
            throw new OperatorOidcException($failure);
        }
        $document = json_decode((string) ($response['body'] ?? ''), true);
        if (!is_array($document)) {
            throw new OperatorOidcException($failure);
        }
        return $document;
    }

    private function isAllowedUrl($url)
    {
        return self::urlAllowed($url, $this->config['allow_insecure_http']);
    }

    private static function urlAllowed($url, $allowHttp)
    {
        if (!is_string($url) || $url === '' || preg_match('/[\x00-\x20\x7F]/', $url)) {
            return false;
        }
        $parts = parse_url($url);
        if (!is_array($parts) || empty($parts['host']) || isset($parts['user']) || isset($parts['pass'])) {
            return false;
        }
        $scheme = strtolower($parts['scheme'] ?? '');
        return $scheme === 'https' || ($allowHttp && $scheme === 'http');
    }

    private function assertConfigured()
    {
        if ($this->config === null) {
            throw new OperatorOidcException($this->configError ?: 'oidc_configuration_invalid');
        }
        if ($this->http === null) {
            throw new OperatorOidcException('oidc_configuration_invalid');
        }
    }

    private function now()
    {
        return $this->clock !== null ? (int) call_user_func($this->clock) : time();
    }

    private static function appendQuery($url, array $params)
    {
        return $url . (strpos($url, '?') === false ? '?' : '&')
            . http_build_query($params, '', '&', PHP_QUERY_RFC3986);
    }

    private static function randomToken()
    {
        return self::base64UrlEncode(random_bytes(32));
    }

    private static function base64UrlEncode($bytes)
    {
        return rtrim(strtr(base64_encode($bytes), '+/', '-_'), '=');
    }

    /** Validate and canonicalize the provider settings; throws on unusable values. */
    public static function normalizeConfig(array $config)
    {
        $allowHttp = self::boolean($config['allow_insecure_http'] ?? false, false);

        $issuer = is_string($config['issuer'] ?? null) ? trim($config['issuer']) : '';
        $issuerParts = $issuer === '' ? false : parse_url($issuer);
        if (!self::urlAllowed($issuer, $allowHttp) || !is_array($issuerParts)
            || isset($issuerParts['query']) || isset($issuerParts['fragment'])) {
            throw new OperatorOidcException('oidc_configuration_invalid');
        }

        $clientId = is_string($config['client_id'] ?? null) ? trim($config['client_id']) : '';
        $redirectUri = is_string($config['redirect_uri'] ?? null) ? trim($config['redirect_uri']) : '';
        if ($clientId === '' || !self::urlAllowed($redirectUri, $allowHttp)) {
            throw new OperatorOidcException('oidc_configuration_invalid');
        }

        $method = strtolower(trim((string) ($config['token_auth_method'] ?? 'client_secret_basic')));
        if ($method === '') {
            $method = 'client_secret_basic';
        }
        if (!in_array($method, array('client_secret_basic', 'client_secret_post', 'none'), true)) {
            throw new OperatorOidcException('oidc_configuration_invalid');
        }
        $secret = is_string($config['client_secret'] ?? null) ? $config['client_secret'] : '';
        if ($method !== 'none' && $secret === '') {
            throw new OperatorOidcException('oidc_client_secret_missing');
        }

        $scopes = self::stringList($config['scopes'] ?? 'openid profile email', '/[\s,]+/');
        if (!in_array('openid', $scopes, true)) {
            array_unshift($scopes, 'openid');
        }

        $algs = self::stringList($config['allowed_algs'] ?? array(), '/[\s,]+/');
        if (!$algs) {
            $algs = self::DEFAULT_ALGS;
        }
        foreach ($algs as $alg) {
            if (!in_array($alg, self::SUPPORTED_ALGS, true)) {
                throw new OperatorOidcException('oidc_configuration_invalid');
            }
        }

        $prompt = strtolower(trim((string) ($config['prompt'] ?? '')));
        $promptValues = self::stringList($prompt, '/\s+/');
        foreach ($promptValues as $value) {
            if (!in_array($value, array('none', 'login', 'consent', 'select_account'), true)) {
                throw new OperatorOidcException('oidc_configuration_invalid');
            }
        }
        // OIDC Core 3.1.2.1: "none" must not be combined with any other value.
        if (count($promptValues) > 1 && in_array('none', $promptValues, true)) {
            throw new OperatorOidcException('oidc_configuration_invalid');
        }

        $postLogout = is_string($config['post_logout_redirect_uri'] ?? null)
            ? trim($config['post_logout_redirect_uri']) : '';
        if ($postLogout !== '' && !self::urlAllowed($postLogout, $allowHttp)) {
            throw new OperatorOidcException('oidc_configuration_invalid');
        }

        $groupsClaim = is_string($config['groups_claim'] ?? null) ? trim($config['groups_claim']) : '';

        return array(
            'issuer' => $issuer,
            'client_id' => $clientId,
            'client_secret' => $secret,
            'token_auth_method' => $method,
            'redirect_uri' => $redirectUri,
            'scopes' => $scopes,
            'allowed_algs' => array_values(array_unique($algs)),
            'allowed_groups' => self::stringList($config['allowed_groups'] ?? array(), '/[\r\n;]+/'),
            'groups_claim' => $groupsClaim === '' ? 'groups' : $groupsClaim,
            'required_acr' => self::stringList($config['required_acr'] ?? array(), '/\s+/'),
            'required_amr' => self::stringList($config['required_amr'] ?? array(), '/[\s,]+/'),
            'prompt' => implode(' ', $promptValues),
            'timeout' => self::clampInteger($config['timeout'] ?? 5, 5,
                self::TIMEOUT_MIN_SECONDS, self::TIMEOUT_MAX_SECONDS),
            'clock_skew' => self::clampInteger($config['clock_skew'] ?? 60, 60, 0, self::CLOCK_SKEW_MAX_SECONDS),
            'allow_insecure_http' => $allowHttp,
            'tls_verify' => self::boolean($config['tls_verify'] ?? true, true),
            'tls_ca_file' => is_string($config['tls_ca_file'] ?? null) ? trim($config['tls_ca_file']) : '',
            'post_logout_redirect_uri' => $postLogout,
        );
    }

    /**
     * Canonicalize a configured list. A string is split on $separator; an
     * array may hold non-empty strings or integers (e.g. an ACR level of 2).
     * Any other type, or an empty entry, makes the whole configuration invalid
     * rather than silently dropping a restriction (fail closed). An empty
     * string, an empty array, or null is an explicit empty list.
     */
    private static function stringList($value, $separator)
    {
        if ($value === null) {
            return array();
        }
        if (is_string($value)) {
            $value = preg_split($separator, $value, -1, PREG_SPLIT_NO_EMPTY);
        } elseif (is_int($value)) {
            $value = array($value);
        }
        if (!is_array($value)) {
            throw new OperatorOidcException('oidc_configuration_invalid');
        }
        $result = array();
        foreach ($value as $item) {
            if (is_int($item)) {
                $item = (string) $item;
            }
            if (!is_string($item) || trim($item) === '') {
                throw new OperatorOidcException('oidc_configuration_invalid');
            }
            $result[] = trim($item);
        }
        return array_values(array_unique($result));
    }

    private static function boolean($value, $default)
    {
        if (is_bool($value)) {
            return $value;
        }
        if (is_int($value)) {
            return $value !== 0;
        }
        if (is_string($value)) {
            $parsed = filter_var(trim($value), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if (trim($value) === '') {
                return false;
            }
            return $parsed === null ? (bool) $default : $parsed;
        }
        return (bool) $default;
    }

    private static function clampInteger($value, $default, $min, $max)
    {
        if (is_string($value) && preg_match('/^\s*\d{1,6}\s*$/D', $value)) {
            $value = (int) trim($value);
        }
        if (!is_int($value)) {
            $value = $default;
        }
        return max($min, min($max, $value));
    }
}

/** Map daloRADIUS configuration keys to the provider settings. */
function dalo_operator_oidc_provider_config(array $config)
{
    $map = array(
        'CONFIG_OPERATOR_AUTH_OIDC_ISSUER' => 'issuer',
        'CONFIG_OPERATOR_AUTH_OIDC_CLIENT_ID' => 'client_id',
        'CONFIG_OPERATOR_AUTH_OIDC_TOKEN_AUTH_METHOD' => 'token_auth_method',
        'CONFIG_OPERATOR_AUTH_OIDC_REDIRECT_URI' => 'redirect_uri',
        'CONFIG_OPERATOR_AUTH_OIDC_SCOPES' => 'scopes',
        'CONFIG_OPERATOR_AUTH_OIDC_ALLOWED_ALGS' => 'allowed_algs',
        'CONFIG_OPERATOR_AUTH_OIDC_ALLOWED_GROUPS' => 'allowed_groups',
        'CONFIG_OPERATOR_AUTH_OIDC_GROUPS_CLAIM' => 'groups_claim',
        'CONFIG_OPERATOR_AUTH_OIDC_REQUIRED_ACR' => 'required_acr',
        'CONFIG_OPERATOR_AUTH_OIDC_REQUIRED_AMR' => 'required_amr',
        'CONFIG_OPERATOR_AUTH_OIDC_PROMPT' => 'prompt',
        'CONFIG_OPERATOR_AUTH_OIDC_TIMEOUT' => 'timeout',
        'CONFIG_OPERATOR_AUTH_OIDC_CLOCK_SKEW' => 'clock_skew',
        'CONFIG_OPERATOR_AUTH_OIDC_ALLOW_INSECURE_HTTP' => 'allow_insecure_http',
        'CONFIG_OPERATOR_AUTH_OIDC_TLS_VERIFY' => 'tls_verify',
        'CONFIG_OPERATOR_AUTH_OIDC_TLS_CA_FILE' => 'tls_ca_file',
        'CONFIG_OPERATOR_AUTH_OIDC_POST_LOGOUT_REDIRECT_URI' => 'post_logout_redirect_uri',
    );
    $provider = array();
    foreach ($map as $configKey => $providerKey) {
        if (array_key_exists($configKey, $config)) {
            $provider[$providerKey] = $config[$configKey];
        }
    }
    // A protected environment value keeps the client secret out of the PHP config.
    $secret = getenv('DALORADIUS_OIDC_CLIENT_SECRET');
    if ($secret !== false && $secret !== '') {
        $provider['client_secret'] = $secret;
    } elseif (array_key_exists('CONFIG_OPERATOR_AUTH_OIDC_CLIENT_SECRET', $config)) {
        $provider['client_secret'] = $config['CONFIG_OPERATOR_AUTH_OIDC_CLIENT_SECRET'];
    }
    return $provider;
}

/** Keep a small set of outstanding requests so parallel tabs do not clobber each other. */
function dalo_operator_oidc_store_pending(array &$session, array $pending, $location, $now)
{
    $list = isset($session['operator_oidc_pending']) && is_array($session['operator_oidc_pending'])
        ? $session['operator_oidc_pending'] : array();
    foreach ($list as $state => $entry) {
        if (!is_array($entry) || !OperatorOidcClient::pendingIsUsable($entry, $now)) {
            unset($list[$state]);
        }
    }
    $pending['location'] = (string) $location;
    $list[(string) $pending['state']] = $pending;
    while (count($list) > 5) {
        array_shift($list);
    }
    $session['operator_oidc_pending'] = $list;
}

/** Remove and return the outstanding request for a state; every state is single-use. */
function dalo_operator_oidc_take_pending(array &$session, $state, $now)
{
    if (!isset($session['operator_oidc_pending']) || !is_array($session['operator_oidc_pending'])
        || !is_string($state) || $state === '' || strlen($state) > 256) {
        return null;
    }
    $found = null;
    foreach ($session['operator_oidc_pending'] as $key => $entry) {
        if (hash_equals((string) $key, $state)) {
            $found = $entry;
            unset($session['operator_oidc_pending'][$key]);
            break;
        }
    }
    if (!$session['operator_oidc_pending']) {
        unset($session['operator_oidc_pending']);
    }
    return is_array($found) && OperatorOidcClient::pendingIsUsable($found, $now) ? $found : null;
}
