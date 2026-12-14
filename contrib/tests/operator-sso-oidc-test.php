<?php
/*
 * Self-contained tests for operator OpenID Connect single sign-on.
 *
 * Runs without a database, web server, or identity provider: HTTP is replaced
 * by an in-memory fake and RSA/EC keys are generated per run.
 *
 *   php contrib/tests/operator-sso-oidc-test.php
 *
 * Requires PHP 8.0+ with the openssl extension. Exits non-zero on failure.
 */

$_SERVER['PHP_SELF'] = 'contrib/tests/operator-sso-oidc-test.php';
error_reporting(E_ALL);
set_error_handler(function ($severity, $message, $file, $line) {
    throw new ErrorException($message, 0, $severity, $file, $line);
});

$root = dirname(__DIR__, 2);
require_once $root . '/app/operators/library/sessions.php';
require_once $root . '/app/operators/library/operator_login.php';
require_once $root . '/app/operators/library/operator_oidc.php';
require_once $root . '/app/operators/include/management/operator_identity.php';

use Firebase\JWT\JWT;

const ISSUER = 'https://idp.example.test/realms/dalo';
const AUTH_URI = 'https://idp.example.test/realms/dalo/protocol/openid-connect/auth';
const TOKEN_URI = 'https://idp.example.test/realms/dalo/protocol/openid-connect/token';
const JWKS_URI = 'https://idp.example.test/realms/dalo/protocol/openid-connect/certs';
const LOGOUT_URI = 'https://idp.example.test/realms/dalo/protocol/openid-connect/logout';
const CLIENT_ID = 'daloradius';
const CLIENT_SECRET = 's3cr:et/+ &';
const REDIRECT_URI = 'https://dalo.example.test/sso-callback.php';

$GLOBALS['tests_run'] = 0;
$GLOBALS['tests_failed'] = array();

function check($name, $condition, $detail = '')
{
    $GLOBALS['tests_run']++;
    if ($condition) {
        echo "  ok   $name\n";
        return;
    }
    $GLOBALS['tests_failed'][] = $name;
    echo "  FAIL $name" . ($detail !== '' ? " ($detail)" : '') . "\n";
}

function section($title)
{
    echo "\n== $title\n";
}

final class FakeOidcHttp implements OperatorOidcHttpClient
{
    public $routes = array();
    public $requests = array();

    public function request($method, $url, array $headers = array(), $body = null)
    {
        $this->requests[] = array('method' => $method, 'url' => $url, 'headers' => $headers, 'body' => $body);
        $route = $this->routes[$method . ' ' . $url] ?? array('status' => 404, 'body' => '');
        return is_callable($route) ? $route($method, $url, $headers, $body) : $route;
    }

    public function last($method, $url)
    {
        foreach (array_reverse($this->requests) as $request) {
            if ($request['method'] === $method && $request['url'] === $url) {
                return $request;
            }
        }
        return null;
    }
}

function b64u($bytes)
{
    return rtrim(strtr(base64_encode($bytes), '+/', '-_'), '=');
}

function json200($document)
{
    return array('status' => 200, 'body' => json_encode($document));
}

function new_rsa_key()
{
    $key = openssl_pkey_new(array('private_key_type' => OPENSSL_KEYTYPE_RSA, 'private_key_bits' => 2048));
    openssl_pkey_export($key, $pem);
    $details = openssl_pkey_get_details($key);
    return array('private' => $pem, 'public' => $details['key'],
                 'n' => b64u($details['rsa']['n']), 'e' => b64u($details['rsa']['e']));
}

function new_ec_key()
{
    $key = openssl_pkey_new(array('private_key_type' => OPENSSL_KEYTYPE_EC, 'curve_name' => 'prime256v1'));
    openssl_pkey_export($key, $pem);
    $details = openssl_pkey_get_details($key);
    return array('private' => $pem,
                 'x' => b64u(str_pad($details['ec']['x'], 32, "\0", STR_PAD_LEFT)),
                 'y' => b64u(str_pad($details['ec']['y'], 32, "\0", STR_PAD_LEFT)));
}

$RSA = new_rsa_key();
$RSA_OTHER = new_rsa_key();
$EC = new_ec_key();

function rsa_jwk($key, $kid, array $extra = array())
{
    return array_merge(array('kty' => 'RSA', 'kid' => $kid, 'use' => 'sig', 'alg' => 'RS256',
                             'n' => $key['n'], 'e' => $key['e']), $extra);
}

function default_jwks()
{
    global $RSA, $EC;
    return array('keys' => array(
        rsa_jwk($RSA, 'rsa-1'),
        array('kty' => 'EC', 'kid' => 'ec-1', 'use' => 'sig', 'crv' => 'P-256', 'x' => $EC['x'], 'y' => $EC['y']),
        // An encryption key with the same family must never be used to verify.
        rsa_jwk($GLOBALS['RSA_OTHER'], 'rsa-enc', array('use' => 'enc', 'alg' => 'RSA-OAEP')),
    ));
}

function base_config()
{
    return array(
        'issuer' => ISSUER,
        'client_id' => CLIENT_ID,
        'client_secret' => CLIENT_SECRET,
        'redirect_uri' => REDIRECT_URI,
        'scopes' => 'openid profile email',
    );
}

function base_discovery()
{
    return array(
        'issuer' => ISSUER,
        'authorization_endpoint' => AUTH_URI,
        'token_endpoint' => TOKEN_URI,
        'jwks_uri' => JWKS_URI,
        'end_session_endpoint' => LOGOUT_URI,
        'response_types_supported' => array('code'),
    );
}

function base_claims($nonce)
{
    $now = time();
    return array(
        'iss' => ISSUER,
        'sub' => '5f1c0c7e-6c4b-4d5e-9a7b-1f2e3d4c5b6a',
        'aud' => CLIENT_ID,
        'exp' => $now + 300,
        'iat' => $now,
        'nonce' => $nonce,
        'preferred_username' => 'jdoe',
        'groups' => array('/daloradius-operators', '/staff'),
        'amr' => array('pwd', 'otp'),
        'acr' => 'gold',
    );
}

function sign_token(array $claims, $alg = 'RS256', $kid = 'rsa-1', $privateKey = null, array $header = array())
{
    global $RSA, $EC;
    if ($privateKey === null) {
        $privateKey = $alg === 'ES256' ? $EC['private'] : $RSA['private'];
    }
    return JWT::encode($claims, $privateKey, $alg, $kid, $header ?: null);
}

function unsigned_token(array $header, array $claims, $signature = '')
{
    return b64u(json_encode($header)) . '.' . b64u(json_encode($claims)) . '.' . $signature;
}

/**
 * Run one complete authorization-code round trip against the fake provider.
 * @return array{0:OperatorAuthResult,1:FakeOidcHttp,2:array,3:OperatorOidcClient}
 */
function run_flow(array $options = array())
{
    $config = array_merge(base_config(), $options['config'] ?? array());
    $discovery = array_merge(base_discovery(), $options['discovery'] ?? array());
    $http = new FakeOidcHttp();
    $http->routes['GET ' . ISSUER . '/.well-known/openid-configuration'] = json200($discovery);
    $http->routes['GET ' . JWKS_URI] = json200($options['jwks'] ?? default_jwks());

    $client = new OperatorOidcClient($config, $http);
    $start = $client->beginAuthentication();
    $pending = $start['pending'];

    $claims = array_merge(base_claims($pending['nonce']), $options['claims'] ?? array());
    foreach ($options['unset_claims'] ?? array() as $name) {
        unset($claims[$name]);
    }
    $token = isset($options['token'])
        ? $options['token']($claims, $pending)
        : sign_token($claims, $options['alg'] ?? 'RS256',
            array_key_exists('kid', $options) ? $options['kid'] : 'rsa-1', $options['key'] ?? null);
    $http->routes['POST ' . TOKEN_URI] = $options['token_response']
        ?? json200(array('access_token' => 'at', 'token_type' => 'Bearer', 'id_token' => $token));

    $query = array_merge(array('code' => 'auth-code-123', 'state' => $pending['state']), $options['query'] ?? array());
    foreach ($options['unset_query'] ?? array() as $name) {
        unset($query[$name]);
    }
    $pendingArgument = array_key_exists('pending', $options) ? $options['pending'] : $pending;
    if (isset($options['pending_mutator'])) {
        $pendingArgument = $options['pending_mutator']($pending);
    }
    return array($client->completeAuthentication($query, $pendingArgument), $http, $start, $client);
}

function reason(OperatorAuthResult $result)
{
    return $result->isAuthenticated() ? 'authenticated' : $result->getReason();
}

function expect_failure($name, array $options, $expected)
{
    list($result) = run_flow($options);
    check($name, !$result->isAuthenticated() && $result->getReason() === $expected,
        'got ' . reason($result) . ', expected ' . $expected);
}

function expect_success($name, array $options)
{
    list($result) = run_flow($options);
    check($name, $result->isAuthenticated(), 'got ' . reason($result));
    return $result;
}

function config_error(array $overrides, array $unset = array())
{
    $config = array_merge(base_config(), $overrides);
    foreach ($unset as $key) {
        unset($config[$key]);
    }
    return (new OperatorOidcClient($config, new FakeOidcHttp()))->configurationError();
}

/* ------------------------------------------------------------------------- */

section('Configuration validation');
check('valid configuration is accepted', config_error(array()) === null, (string) config_error(array()));
check('missing issuer is rejected', config_error(array(), array('issuer')) === 'oidc_configuration_invalid');
check('http issuer is rejected by default', config_error(array('issuer' => 'http://idp.example.test')) === 'oidc_configuration_invalid');
check('http issuer is accepted only with allow_insecure_http',
    config_error(array('issuer' => 'http://idp.example.test', 'redirect_uri' => 'http://dalo.test/sso-callback.php',
                       'allow_insecure_http' => true)) === null);
check('issuer with a query is rejected', config_error(array('issuer' => ISSUER . '?x=1')) === 'oidc_configuration_invalid');
check('missing client id is rejected', config_error(array('client_id' => '')) === 'oidc_configuration_invalid');
check('relative redirect URI is rejected', config_error(array('redirect_uri' => '/sso-callback.php')) === 'oidc_configuration_invalid');
check('missing secret is rejected for client_secret_basic', config_error(array('client_secret' => '')) === 'oidc_client_secret_missing');
check('public client without secret is accepted with token_auth_method none',
    config_error(array('client_secret' => '', 'token_auth_method' => 'none')) === null);
check('unknown token auth method is rejected', config_error(array('token_auth_method' => 'private_key_jwt')) === 'oidc_configuration_invalid');
check('symmetric HS256 cannot be allowed', config_error(array('allowed_algs' => array('HS256'))) === 'oidc_configuration_invalid');
check('alg "none" cannot be allowed', config_error(array('allowed_algs' => array('none'))) === 'oidc_configuration_invalid');
check('invalid prompt is rejected', config_error(array('prompt' => 'always')) === 'oidc_configuration_invalid');
foreach (array('allowed_groups', 'required_acr', 'required_amr', 'allowed_algs') as $listKey) {
    foreach (array('a non-string entry' => array(true), 'a null entry' => array(null), 'a nested array' => array(array('x')),
                   'an empty entry' => array(''), 'a blank entry' => array('  '), 'a float' => array(2.5),
                   'a boolean value' => true, 'an object' => new stdClass()) as $label => $value) {
        check("$listKey with $label fails closed",
            config_error(array($listKey => $value)) === 'oidc_configuration_invalid');
    }
}
foreach (array('allowed_groups', 'required_acr', 'required_amr') as $listKey) {
    check("$listKey [] is an explicit empty list",
        OperatorOidcClient::normalizeConfig(array_merge(base_config(), array($listKey => array())))[$listKey] === array());
}
check('a numeric ACR level is kept as a restriction', OperatorOidcClient::normalizeConfig(
    array_merge(base_config(), array('required_acr' => array(2))))['required_acr'] === array('2'));
check('a scalar numeric ACR level is kept as a restriction', OperatorOidcClient::normalizeConfig(
    array_merge(base_config(), array('required_acr' => 2)))['required_acr'] === array('2'));
$normalized = OperatorOidcClient::normalizeConfig(array_merge(base_config(),
    array('scopes' => 'profile,email', 'timeout' => '99', 'clock_skew' => '1000', 'tls_verify' => '')));
check('openid scope is always requested', $normalized['scopes'][0] === 'openid');
check('timeout is clamped to 30 seconds', $normalized['timeout'] === 30);
check('clock skew is clamped to 300 seconds', $normalized['clock_skew'] === 300);
check('config_write empty-string false is read as false', $normalized['tls_verify'] === false);
check('default algorithms are asymmetric only',
    OperatorOidcClient::normalizeConfig(base_config())['allowed_algs'] === OperatorOidcClient::DEFAULT_ALGS);

$failed = false;
try {
    (new OperatorOidcClient(array(), new FakeOidcHttp()))->beginAuthentication();
} catch (OperatorOidcException $exception) {
    $failed = $exception->getMessage() === 'oidc_configuration_invalid';
}
check('an unconfigured client refuses to start', $failed);

section('Authorization request');
list($result, $http, $start) = run_flow();
$url = $start['url'];
parse_str((string) parse_url($url, PHP_URL_QUERY), $params);
check('redirects to the discovered authorization endpoint', strpos($url, AUTH_URI . '?') === 0, $url);
check('response_type is code', ($params['response_type'] ?? null) === 'code');
check('client_id and redirect_uri are sent', ($params['client_id'] ?? null) === CLIENT_ID
    && ($params['redirect_uri'] ?? null) === REDIRECT_URI);
check('scope includes openid', in_array('openid', explode(' ', $params['scope'] ?? ''), true));
check('state and nonce are 256-bit random values', strlen($params['state'] ?? '') === 43 && strlen($params['nonce'] ?? '') === 43
    && $params['state'] !== $params['nonce']);
check('PKCE uses S256 with the stored verifier', ($params['code_challenge_method'] ?? null) === 'S256'
    && ($params['code_challenge'] ?? null) === b64u(hash('sha256', $start['pending']['code_verifier'], true)));
check('code verifier length is within RFC 7636 bounds', strlen($start['pending']['code_verifier']) >= 43
    && strlen($start['pending']['code_verifier']) <= 128);
check('client secret never appears in the browser redirect', strpos($url, rawurlencode(CLIENT_SECRET)) === false
    && strpos($url, 's3cr') === false);
list(, , $start) = run_flow(array('discovery' => array('authorization_endpoint' => AUTH_URI . '?kc_idp_hint=corp')));
check('an existing query on the authorization endpoint is preserved', strpos($start['url'], AUTH_URI . '?kc_idp_hint=corp&') === 0);
list(, , $start) = run_flow(array('config' => array('required_acr' => array('gold'), 'prompt' => 'login')));
parse_str((string) parse_url($start['url'], PHP_URL_QUERY), $params);
check('acr_values and prompt are requested when configured', ($params['acr_values'] ?? null) === 'gold'
    && ($params['prompt'] ?? null) === 'login');

section('Discovery');
foreach (array(
    'issuer mismatch in metadata is rejected' => array(array('issuer' => 'https://evil.example.test'), 'oidc_discovery_issuer_mismatch'),
    'http token endpoint is rejected' => array(array('token_endpoint' => 'http://idp.example.test/token'), 'oidc_discovery_invalid'),
    'missing jwks_uri is rejected' => array(array('jwks_uri' => null), 'oidc_discovery_invalid'),
) as $name => $case) {
    $http = new FakeOidcHttp();
    $http->routes['GET ' . ISSUER . '/.well-known/openid-configuration'] = json200(array_merge(base_discovery(), $case[0]));
    $reasonCode = null;
    try {
        (new OperatorOidcClient(base_config(), $http))->beginAuthentication();
    } catch (OperatorOidcException $exception) {
        $reasonCode = $exception->getMessage();
    }
    check($name, $reasonCode === $case[1], (string) $reasonCode);
}
$http = new FakeOidcHttp();
$reasonCode = null;
try {
    (new OperatorOidcClient(base_config(), $http))->beginAuthentication();
} catch (OperatorOidcException $exception) {
    $reasonCode = $exception->getMessage();
}
check('unreachable discovery fails closed', $reasonCode === 'oidc_discovery_failed');

section('Successful login');
list($result, $http) = run_flow();
check('RS256 ID token authenticates', $result->isAuthenticated(), reason($result));
$identity = $result->getIdentity();
check('identity is the immutable sub claim', ($identity['external_id'] ?? null) === '5f1c0c7e-6c4b-4d5e-9a7b-1f2e3d4c5b6a');
check('identity source is oidc', ($identity['source'] ?? null) === 'oidc');
$tokenRequest = $http->last('POST', TOKEN_URI);
parse_str((string) $tokenRequest['body'], $form);
check('token request uses the authorization code grant', ($form['grant_type'] ?? null) === 'authorization_code'
    && ($form['code'] ?? null) === 'auth-code-123' && ($form['redirect_uri'] ?? null) === REDIRECT_URI);
check('token request sends the PKCE verifier', isset($form['code_verifier']) && strlen($form['code_verifier']) === 43);
check('client_secret_basic form-encodes credentials (RFC 6749 2.3.1)',
    in_array('Authorization: Basic ' . base64_encode(urlencode(CLIENT_ID) . ':' . urlencode(CLIENT_SECRET)),
        $tokenRequest['headers'], true) && !isset($form['client_secret']));
list($result, $http) = run_flow(array('config' => array('token_auth_method' => 'client_secret_post')));
parse_str((string) $http->last('POST', TOKEN_URI)['body'], $form);
check('client_secret_post sends credentials in the body', $result->isAuthenticated()
    && ($form['client_id'] ?? null) === CLIENT_ID && ($form['client_secret'] ?? null) === CLIENT_SECRET);
list($result, $http) = run_flow(array('config' => array('token_auth_method' => 'none', 'client_secret' => '')));
$tokenRequest = $http->last('POST', TOKEN_URI);
parse_str((string) $tokenRequest['body'], $form);
check('public PKCE client sends client_id only', $result->isAuthenticated() && ($form['client_id'] ?? null) === CLIENT_ID
    && !isset($form['client_secret']) && !preg_grep('/^Authorization:/', $tokenRequest['headers']));
expect_success('ES256 ID token authenticates', array('alg' => 'ES256', 'kid' => 'ec-1'));
expect_success('JWK without "alg" is accepted for a matching key type',
    array('jwks' => array('keys' => array(rsa_jwk($RSA, 'rsa-1', array('alg' => null))))));
expect_success('token without kid uses the single compatible key',
    array('kid' => null, 'jwks' => array('keys' => array(rsa_jwk($RSA, 'only')))));
expect_success('correct RFC 9207 iss parameter is accepted', array('query' => array('iss' => ISSUER)));
expect_success('multiple audiences with matching azp are accepted',
    array('claims' => array('aud' => array(CLIENT_ID, 'account'), 'azp' => CLIENT_ID)));
expect_success('expiry within the configured clock skew is accepted', array('claims' => array('exp' => time() - 30)));

section('Authorization response and state');
expect_failure('missing pending request is rejected', array('pending' => null), 'oidc_state_invalid');
expect_failure('state mismatch is rejected', array('query' => array('state' => 'forged')), 'oidc_state_invalid');
expect_failure('missing state is rejected', array('unset_query' => array('state')), 'oidc_state_invalid');
expect_failure('expired pending request is rejected', array('pending_mutator' => function ($pending) {
    $pending['created_at'] -= 601;
    return $pending;
}), 'oidc_state_invalid');
expect_failure('provider error response is rejected', array('query' => array('error' => 'access_denied')), 'oidc_idp_error');
expect_failure('missing code is rejected', array('unset_query' => array('code')), 'oidc_code_missing');
expect_failure('iss parameter from another issuer is rejected (RFC 9207)',
    array('query' => array('iss' => 'https://evil.example.test')), 'oidc_issuer_mismatch');
expect_failure('missing iss parameter is rejected when the provider advertises it',
    array('discovery' => array('authorization_response_iss_parameter_supported' => true)), 'oidc_issuer_missing');

section('Token endpoint');
expect_failure('token endpoint error status fails', array('token_response' => array('status' => 400,
    'body' => '{"error":"invalid_grant"}')), 'oidc_token_request_failed');
expect_failure('token response without id_token fails', array('token_response' => json200(array(
    'access_token' => 'at', 'token_type' => 'Bearer'))), 'oidc_id_token_missing');
expect_failure('non-JSON token response fails', array('token_response' => array('status' => 200,
    'body' => '<html>')), 'oidc_token_response_invalid');
expect_failure('non-Bearer token type fails', array('token_response' => function () {
    return json200(array('token_type' => 'mac', 'id_token' => 'a.b.c'));
}), 'oidc_token_response_invalid');

section('ID token signature and algorithm');
expect_failure('signature from another key is rejected', array('key' => $RSA_OTHER['private']), 'oidc_signature_invalid');
expect_failure('tampered payload is rejected', array('token' => function ($claims) {
    $token = sign_token($claims);
    $parts = explode('.', $token);
    $claims['sub'] = 'administrator';
    $parts[1] = b64u(json_encode($claims));
    return implode('.', $parts);
}), 'oidc_signature_invalid');
expect_failure('alg "none" is rejected', array('token' => function ($claims) {
    return unsigned_token(array('alg' => 'none', 'typ' => 'JWT'), $claims);
}), 'oidc_alg_not_allowed');
expect_failure('HS256 signed with the public key is rejected (algorithm confusion)', array('token' => function ($claims) use ($RSA) {
    return JWT::encode($claims, $RSA['public'], 'HS256', 'rsa-1');
}), 'oidc_alg_not_allowed');
expect_failure('algorithm outside the allow-list is rejected',
    array('alg' => 'ES256', 'kid' => 'ec-1', 'config' => array('allowed_algs' => array('RS256'))), 'oidc_alg_not_allowed');
expect_failure('unknown kid is rejected', array('kid' => 'rotated-away'), 'oidc_signing_key_not_found');
expect_failure('encryption key is never used for verification', array('kid' => 'rsa-enc', 'key' => $RSA_OTHER['private']),
    'oidc_signing_key_not_found');
expect_failure('ambiguous key set without kid is rejected', array('kid' => null, 'jwks' => array('keys' => array(
    rsa_jwk($RSA, 'a'), rsa_jwk($RSA_OTHER, 'b')))), 'oidc_signing_key_not_found');
expect_failure('symmetric JWK is never used', array('token' => function ($claims) {
    return JWT::encode($claims, str_repeat('k', 32), 'HS256', 'oct-1');
}, 'jwks' => array('keys' => array(array('kty' => 'oct', 'kid' => 'oct-1', 'k' => b64u(str_repeat('k', 32)),
    'alg' => 'HS256')))), 'oidc_alg_not_allowed');
expect_failure('crit header is rejected', array('token' => function ($claims) {
    return sign_token($claims, 'RS256', 'rsa-1', null, array('crit' => array('exp')));
}), 'oidc_id_token_malformed');
expect_failure('malformed token is rejected', array('token' => function () {
    return 'not-a-jwt';
}), 'oidc_id_token_malformed');
expect_failure('unreachable JWK Set fails closed', array('jwks' => null, 'token' => function ($claims) {
    return sign_token($claims);
}, 'discovery' => array('jwks_uri' => 'https://idp.example.test/missing-jwks')), 'oidc_jwks_failed');

section('ID token claims');
expect_failure('wrong issuer claim is rejected', array('claims' => array('iss' => 'https://evil.example.test')), 'oidc_issuer_mismatch');
expect_failure('wrong audience is rejected', array('claims' => array('aud' => 'another-client')), 'oidc_audience_mismatch');
expect_failure('multiple audiences without azp are rejected',
    array('claims' => array('aud' => array(CLIENT_ID, 'account'))), 'oidc_azp_mismatch');
expect_failure('azp for another client is rejected', array('claims' => array('azp' => 'another-client')), 'oidc_azp_mismatch');
expect_failure('expired token is rejected', array('claims' => array('exp' => time() - 120)), 'oidc_id_token_expired');
expect_failure('token not yet valid is rejected', array('claims' => array('nbf' => time() + 600)), 'oidc_id_token_not_yet_valid');
expect_failure('token issued in the future is rejected', array('claims' => array('iat' => time() + 600)), 'oidc_id_token_not_yet_valid');
expect_failure('future iat is rejected even when nbf is valid', array('claims' => array('iat' => time() + 600, 'nbf' => time() - 10)),
    'oidc_id_token_not_yet_valid');
expect_success('iat within the clock skew is accepted', array('claims' => array('iat' => time() + 30, 'nbf' => time() - 10)));
expect_failure('missing exp is rejected', array('unset_claims' => array('exp')), 'oidc_id_token_invalid');
expect_failure('missing iat is rejected', array('unset_claims' => array('iat')), 'oidc_id_token_invalid');
expect_failure('nonce mismatch is rejected (replay)', array('claims' => array('nonce' => 'other')), 'oidc_nonce_mismatch');
expect_failure('missing nonce is rejected', array('unset_claims' => array('nonce')), 'oidc_nonce_mismatch');
expect_failure('missing sub is rejected', array('unset_claims' => array('sub')), 'oidc_subject_invalid');
expect_failure('sub longer than 255 bytes is rejected', array('claims' => array('sub' => str_repeat('a', 256))), 'oidc_subject_invalid');
expect_failure('sub with control characters is rejected', array('claims' => array('sub' => "abc\ndef")), 'oidc_subject_invalid');

section('Authorization requirements');
expect_success('member of an allowed group is accepted',
    array('config' => array('allowed_groups' => array('/daloradius-operators'))));
expect_failure('non-member is rejected', array('config' => array('allowed_groups' => array('/radius-admins'))), 'oidc_group_not_allowed');
expect_failure('missing groups claim is rejected when groups are required',
    array('config' => array('allowed_groups' => array('/daloradius-operators')), 'unset_claims' => array('groups')),
    'oidc_group_not_allowed');
expect_success('nested claim path is supported (realm_access.roles)', array(
    'config' => array('allowed_groups' => array('dalo-operator'), 'groups_claim' => 'realm_access.roles'),
    'claims' => array('realm_access' => array('roles' => array('offline_access', 'dalo-operator')))));
expect_success('literal claim names containing dots are supported', array(
    'config' => array('allowed_groups' => array('ops'), 'groups_claim' => 'https://example.test/groups'),
    'claims' => array('https://example.test/groups' => array('ops'))));
expect_success('required AMR value present is accepted', array('config' => array('required_amr' => array('mfa', 'otp'))));
expect_failure('required AMR value absent is rejected', array('config' => array('required_amr' => array('mfa')),
    'claims' => array('amr' => array('pwd'))), 'oidc_amr_not_satisfied');
expect_failure('missing amr claim is rejected when AMR is required', array('config' => array('required_amr' => array('mfa')),
    'unset_claims' => array('amr')), 'oidc_amr_not_satisfied');
expect_success('required ACR value present is accepted', array('config' => array('required_acr' => array('gold'))));
expect_failure('numeric ACR requirement is enforced (not dropped)', array('config' => array('required_acr' => array(2)),
    'claims' => array('acr' => '1')), 'oidc_acr_not_satisfied');
expect_success('numeric ACR requirement accepts the matching level', array('config' => array('required_acr' => array(2)),
    'claims' => array('acr' => '2')));
expect_failure('insufficient ACR is rejected', array('config' => array('required_acr' => array('gold')),
    'claims' => array('acr' => 'silver')), 'oidc_acr_not_satisfied');

section('Logout');
list($result, , , $client) = run_flow(array('config' => array('post_logout_redirect_uri' => 'https://dalo.example.test/login.php')));
$logout = $client->buildLogoutUrl('id.token.hint');
parse_str((string) parse_url((string) $logout, PHP_URL_QUERY), $params);
check('logout URL targets end_session_endpoint', strpos((string) $logout, LOGOUT_URI . '?') === 0);
check('logout URL carries id_token_hint, client_id and post_logout_redirect_uri',
    ($params['id_token_hint'] ?? null) === 'id.token.hint' && ($params['client_id'] ?? null) === CLIENT_ID
    && ($params['post_logout_redirect_uri'] ?? null) === 'https://dalo.example.test/login.php');
list(, , , $client) = run_flow(array('discovery' => array('end_session_endpoint' => null)));
check('no logout URL without end_session_endpoint', $client->buildLogoutUrl('x') === null);

section('Pending request storage');
$session = array();
$now = time();
for ($i = 0; $i < 7; $i++) {
    dalo_operator_oidc_store_pending($session, array('state' => "state-$i", 'nonce' => 'n', 'code_verifier' => 'v',
        'created_at' => $now), 'default', $now);
}
check('at most five outstanding requests are kept', count($session['operator_oidc_pending']) === 5
    && !isset($session['operator_oidc_pending']['state-0']) && isset($session['operator_oidc_pending']['state-6']));
$taken = dalo_operator_oidc_take_pending($session, 'state-6', $now);
check('a pending request is returned with its location', is_array($taken) && $taken['location'] === 'default');
check('a state can be used only once', dalo_operator_oidc_take_pending($session, 'state-6', $now) === null);
check('an unknown state returns nothing', dalo_operator_oidc_take_pending($session, 'nope', $now) === null);
check('a non-string state returns nothing', dalo_operator_oidc_take_pending($session, array('state-5'), $now) === null);
check('an expired request is not returned', dalo_operator_oidc_take_pending($session, 'state-5', $now + 601) === null);
dalo_operator_oidc_store_pending($session, array('state' => 'fresh', 'nonce' => 'n', 'code_verifier' => 'v',
    'created_at' => $now + 700), 'default', $now + 700);
check('expired requests are pruned on store', array_keys($session['operator_oidc_pending']) === array('fresh'));

section('Configuration mapping');
putenv('DALORADIUS_OIDC_CLIENT_SECRET');
$provider = dalo_operator_oidc_provider_config(array('CONFIG_OPERATOR_AUTH_OIDC_ISSUER' => ISSUER,
    'CONFIG_OPERATOR_AUTH_OIDC_CLIENT_SECRET' => 'from-config', 'CONFIG_OPERATOR_AUTH_OIDC_ALLOWED_GROUPS' => array('g')));
check('daloRADIUS keys map to provider settings', $provider['issuer'] === ISSUER
    && $provider['client_secret'] === 'from-config' && $provider['allowed_groups'] === array('g'));
putenv('DALORADIUS_OIDC_CLIENT_SECRET=from-env');
$provider = dalo_operator_oidc_provider_config(array('CONFIG_OPERATOR_AUTH_OIDC_CLIENT_SECRET' => 'from-config'));
check('DALORADIUS_OIDC_CLIENT_SECRET overrides the PHP config', $provider['client_secret'] === 'from-env');
putenv('DALORADIUS_OIDC_CLIENT_SECRET');

section('Operator identity rules');
$created = operator_prepare_create_identity('oidc', '', null);
check('an OIDC operator cannot be created without a subject', !$created['ok']);
$created = operator_prepare_create_identity('oidc', 'ignored-password', ' sub-123 ');
check('an OIDC operator is created with its subject and no password', $created['ok']
    && $created['auth_source'] === 'oidc' && $created['external_id'] === 'sub-123' && $created['password_hash'] === null);
check('auth source is normalized case-insensitively', operator_normalize_auth_source(' OIDC ') === 'oidc');
check('unknown auth source is rejected', operator_normalize_auth_source('saml') === null);
$updated = operator_prepare_update_identity('local', 'oidc', 'x', true, 'sub-123');
check('local to OIDC conversion clears the password', $updated['ok'] && $updated['password_mode'] === 'clear'
    && $updated['external_id'] === 'sub-123');
check('local to OIDC conversion requires confirmation', !operator_prepare_update_identity('local', 'oidc', '', false, 'sub-1')['ok']);
check('OIDC operator edit cannot clear the subject', !operator_prepare_update_identity('oidc', 'oidc', '', false, '')['ok']);
$updated = operator_prepare_update_identity('oidc', 'local', '', true, null);
check('OIDC to local conversion requires a new password', !$updated['ok']
    && $updated['error'] === 'OpenID Connect to Local conversion requires a new password');
$updated = operator_prepare_update_identity('oidc', 'local', 'N3w-password', true, 'sub-1');
check('OIDC to local conversion drops the subject', $updated['ok'] && $updated['external_id'] === null
    && $updated['password_mode'] === 'replace');
check('LDAP rules are unchanged', operator_prepare_create_identity('ldap', '', null)['ok']
    && operator_prepare_update_identity('ldap', 'local', '', true)['error'] === 'LDAP to Local conversion requires a new password');

section('Shared login helpers');
check('OIDC is disabled by default', !dalo_operator_auth_enabled(array(), 'oidc'));
check('OIDC enabled flag accepts config_write strings', dalo_operator_auth_enabled(array('CONFIG_OPERATOR_AUTH_OIDC_ENABLED' => '1'), 'oidc')
    && !dalo_operator_auth_enabled(array('CONFIG_OPERATOR_AUTH_OIDC_ENABLED' => ''), 'oidc'));
check('local stays enabled by default', dalo_operator_auth_enabled(array(), 'local'));
$session = array();
dalo_operator_auth_set_pending($session, 7, 'jdoe', 'oidc', 'sub-123');
check('OIDC MFA stays bound to the subject', ($session['operator_2fa_external_id'] ?? null) === 'sub-123'
    && $session['operator_2fa_auth_source'] === 'oidc');
dalo_operator_auth_set_pending($session, 7, 'admin', 'local', 'ignored');
check('local MFA carries no external identity', !isset($session['operator_2fa_external_id']));
$session = array('operator_oidc_id_token' => 'x', 'operator_2fa_pending' => true, 'daloradius_logged_in' => true,
    'location_name' => 'x', 'csrf_token' => 'keep');
dalo_operator_auth_reset_login_state($session);
check('a new attempt clears previous login state', $session == array('csrf_token' => 'keep', 'daloradius_logged_in' => false));
check('unknown location falls back to default', dalo_operator_auth_location(array('CONFIG_LOCATIONS' => array('a' => array())), 'b') === 'default'
    && dalo_operator_auth_location(array('CONFIG_LOCATIONS' => array('a' => array())), 'a') === 'a');
check('external identity comparison is exact', dalo_operator_auth_external_id_matches('sub-1', 'sub-1')
    && !dalo_operator_auth_external_id_matches('sub-1', 'SUB-1') && !dalo_operator_auth_external_id_matches(null, ''));

echo "\n" . $GLOBALS['tests_run'] . ' checks, ' . count($GLOBALS['tests_failed']) . " failed\n";
exit($GLOBALS['tests_failed'] ? 1 : 0);
