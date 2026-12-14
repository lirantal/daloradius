<?php
/*
 * Browser-level end-to-end checks for operator OpenID Connect SSO.
 *
 * Started by run.sh inside the daloRADIUS web container, which reaches both
 * Keycloak and the operators site by their Docker network names. Each
 * Browser instance keeps its own cookie jar and follows no redirect
 * automatically, so every hop of the flow is asserted.
 */

const WEB = 'http://dalo-sso-e2e-web:8000';
const KC = 'http://dalo-sso-e2e-kc:8080/realms/dalo';
const SUB_ALICE = '11111111-1111-4111-8111-111111111111';
const SUB_CAROL = '33333333-3333-4333-8333-333333333333';
const SUB_DAVE = '44444444-4444-4444-8444-444444444444';
const TOTP_SECRET = 'JBSWY3DPEHPK3PXPJBSWY3DPEHPK3PXP';

$failures = array();
$checks = 0;

function check($name, $condition, $detail = '')
{
    global $failures, $checks;
    $checks++;
    if ($condition) {
        echo "  ok   $name\n";
        return true;
    }
    $failures[] = $name;
    echo "  FAIL $name" . ($detail !== '' ? " -- $detail" : '') . "\n";
    return false;
}

function section($title)
{
    echo "\n== $title\n";
}

final class Browser
{
    private $jar;

    public function __construct()
    {
        $this->jar = tempnam(sys_get_temp_dir(), 'jar');
    }

    public function request($method, $url, ?array $form = null)
    {
        $handle = curl_init($url);
        $headers = array();
        curl_setopt_array($handle, array(
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_COOKIEJAR => $this->jar,
            CURLOPT_COOKIEFILE => $this->jar,
            CURLOPT_TIMEOUT => 20,
            CURLOPT_HEADERFUNCTION => function ($unused, $line) use (&$headers) {
                $parts = explode(':', $line, 2);
                if (count($parts) === 2) {
                    $headers[strtolower(trim($parts[0]))] = trim($parts[1]);
                }
                return strlen($line);
            },
        ));
        if ($method === 'POST') {
            curl_setopt($handle, CURLOPT_POST, true);
            curl_setopt($handle, CURLOPT_POSTFIELDS, http_build_query($form ?? array()));
        }
        $body = curl_exec($handle);
        if ($body === false) {
            throw new RuntimeException('HTTP failure for ' . $url . ': ' . curl_error($handle));
        }
        $status = (int) curl_getinfo($handle, CURLINFO_RESPONSE_CODE);
        $location = $headers['location'] ?? null;
        if ($location !== null && !preg_match('#^https?://#', $location)) {
            $base = preg_replace('#^(https?://[^/]+).*$#', '$1', $url);
            $location = $base . (strpos($location, '/') === 0 ? '' : '/') . $location;
        }
        return array('status' => $status, 'location' => $location, 'body' => (string) $body, 'headers' => $headers);
    }

    public function get($url)
    {
        return $this->request('GET', $url);
    }

    public function post($url, array $form)
    {
        return $this->request('POST', $url, $form);
    }
}

function csrf_from($html)
{
    if (preg_match('/name="csrf_token"[^>]*value="([0-9a-f]{64})"/', $html, $m)
        || preg_match('/value="([0-9a-f]{64})"[^>]*name="csrf_token"/', $html, $m)) {
        return $m[1];
    }
    throw new RuntimeException('No CSRF token in page');
}

function path_of($url)
{
    return $url === null ? null : (string) parse_url($url, PHP_URL_PATH);
}

/** Drive login.php -> sso-start.php -> Keycloak login form -> sso-callback.php. */
function sso_login(Browser $browser, $user, $password, ?array &$trace = null)
{
    $trace = array();
    $login = $browser->get(WEB . '/login.php');
    $start = $browser->post(WEB . '/sso-start.php', array('csrf_token' => csrf_from($login['body'])));
    $trace['start'] = $start;
    if ($start['status'] !== 302 || strpos((string) $start['location'], KC . '/protocol/openid-connect/auth?') !== 0) {
        return array('stage' => 'start', 'location' => $start['location']);
    }
    $form = $browser->get($start['location']);
    $trace['idp_form'] = $form;
    if ($form['status'] === 302) {
        // Existing IdP session: Keycloak answers immediately.
        $callbackUrl = $form['location'];
    } else {
        if (!preg_match('/action="([^"]*login-actions\/authenticate[^"]*)"/', $form['body'], $m)) {
            return array('stage' => 'idp_form', 'location' => null);
        }
        $submit = $browser->post(html_entity_decode($m[1], ENT_QUOTES | ENT_HTML5),
            array('username' => $user, 'password' => $password, 'credentialId' => ''));
        $trace['idp_submit'] = $submit;
        $callbackUrl = $submit['location'];
    }
    if (strpos((string) $callbackUrl, WEB . '/sso-callback.php?') !== 0) {
        return array('stage' => 'idp_submit', 'location' => $callbackUrl);
    }
    $trace['callback_url'] = $callbackUrl;
    $callback = $browser->get($callbackUrl);
    $trace['callback'] = $callback;
    return array('stage' => 'callback', 'location' => $callback['location'], 'callback_url' => $callbackUrl);
}

function local_login(Browser $browser, $user, $password)
{
    $login = $browser->get(WEB . '/login.php');
    return $browser->post(WEB . '/dologin.php', array('csrf_token' => csrf_from($login['body']),
        'operator_user' => $user, 'operator_pass' => $password, 'operator_auth_source' => 'local'));
}

function totp_now($base32)
{
    $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
    $bits = '';
    foreach (str_split(rtrim(strtoupper($base32), '=')) as $char) {
        $bits .= str_pad(decbin(strpos($alphabet, $char)), 5, '0', STR_PAD_LEFT);
    }
    $key = '';
    foreach (str_split($bits, 8) as $byte) {
        if (strlen($byte) === 8) {
            $key .= chr(bindec($byte));
        }
    }
    $hash = hash_hmac('sha1', pack('N2', 0, intdiv(time(), 30)), $key, true);
    $offset = ord($hash[19]) & 0x0f;
    $value = ((ord($hash[$offset]) & 0x7f) << 24) | (ord($hash[$offset + 1]) << 16)
           | (ord($hash[$offset + 2]) << 8) | ord($hash[$offset + 3]);
    return str_pad((string) ($value % 1000000), 6, '0', STR_PAD_LEFT);
}

function create_operator(Browser $admin, array $fields)
{
    $page = $admin->get(WEB . '/config-operators-new.php');
    if (!preg_match('/name="(ACL_[A-Za-z0-9_]+)"/', $page['body'], $m)) {
        throw new RuntimeException('No ACL field on the operator creation page');
    }
    $form = array_merge(array('csrf_token' => csrf_from($page['body']), $m[1] => '1', 'submit' => 'Apply'), $fields);
    return $admin->post(WEB . '/config-operators-new.php', $form);
}

/** Collect the fields a browser would submit for the form containing $marker. */
function browser_form_fields($html, $marker)
{
    $dom = new DOMDocument();
    libxml_use_internal_errors(true);
    $dom->loadHTML('<?xml encoding="UTF-8">' . $html);
    libxml_clear_errors();
    foreach ($dom->getElementsByTagName('form') as $form) {
        $xpath = new DOMXPath($dom);
        if ($xpath->query('.//*[@name="' . $marker . '"]', $form)->length === 0) {
            continue;
        }
        $fields = array();
        $submitted = false;
        foreach ($xpath->query('.//input|.//select|.//textarea', $form) as $element) {
            $name = $element->getAttribute('name');
            if ($name === '' || $element->hasAttribute('disabled')) {
                continue;
            }
            $tag = strtolower($element->nodeName);
            $type = strtolower($element->getAttribute('type'));
            if ($tag === 'select') {
                $value = null;
                foreach ($xpath->query('.//option', $element) as $option) {
                    $optionValue = $option->hasAttribute('value') ? $option->getAttribute('value') : $option->textContent;
                    if ($value === null || $option->hasAttribute('selected')) {
                        $value = $optionValue;
                        if ($option->hasAttribute('selected')) {
                            break;
                        }
                    }
                }
                $fields[$name] = (string) $value;
            } elseif ($tag === 'textarea') {
                $fields[$name] = $element->textContent;
            } elseif (in_array($type, array('checkbox', 'radio'), true)) {
                if ($element->hasAttribute('checked')) {
                    $fields[$name] = $element->hasAttribute('value') ? $element->getAttribute('value') : 'on';
                }
            } elseif (in_array($type, array('submit', 'button', 'image', 'reset'), true)) {
                if ($type === 'submit' && !$submitted) {
                    $fields[$name] = $element->getAttribute('value');
                    $submitted = true;
                }
            } else {
                $fields[$name] = $element->getAttribute('value');
            }
        }
        return $fields;
    }
    throw new RuntimeException('No form containing ' . $marker);
}

/** Open an operator's edit page and save it as a browser would, with optional overrides. */
function edit_operator_unchanged(Browser $admin, $username, array $overrides = array())
{
    $page = $admin->get(WEB . '/config-operators-edit.php?operator_username=' . rawurlencode($username));
    $fields = browser_form_fields($page['body'], 'identity_operator_id');
    $response = $admin->post(WEB . '/config-operators-edit.php', array_merge($fields, $overrides));
    return array($fields, $response);
}

$pdo = new PDO('mysql:host=dalo-sso-e2e-db;dbname=radius;charset=utf8mb4', 'radius', 'radpass',
    array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));
$operatorRow = function ($username) use ($pdo) {
    $statement = $pdo->prepare('SELECT * FROM operators WHERE username=?');
    $statement->execute(array($username));
    return $statement->fetch(PDO::FETCH_ASSOC);
};

section('Login page and entry-point hardening');
$browser = new Browser();
$page = $browser->get(WEB . '/login.php');
check('login page offers the SSO button', strpos($page['body'], 'formaction="sso-start.php"') !== false);
check('local login form is still offered', strpos($page['body'], 'name="operator_pass"') !== false);
$response = $browser->get(WEB . '/sso-start.php');
check('GET sso-start.php does not redirect to the IdP', path_of($response['location']) === '/login.php', (string) $response['location']);
$response = $browser->post(WEB . '/sso-start.php', array('csrf_token' => str_repeat('0', 64)));
check('sso-start.php with a forged CSRF token is refused', path_of($response['location']) === '/login.php');
$response = $browser->get(WEB . '/sso-callback.php?state=forged&code=x&iss=' . rawurlencode(KC));
check('callback with an unknown state is refused', path_of($response['location']) === '/login.php');
$start = $browser->post(WEB . '/sso-start.php', array('csrf_token' => csrf_from($browser->get(WEB . '/login.php')['body'])));
parse_str((string) parse_url((string) $start['location'], PHP_URL_QUERY), $params);
check('authorization request uses code + PKCE S256 + state + nonce', ($params['response_type'] ?? '') === 'code'
    && ($params['code_challenge_method'] ?? '') === 'S256' && strlen($params['state'] ?? '') === 43
    && strlen($params['nonce'] ?? '') === 43 && ($params['redirect_uri'] ?? '') === WEB . '/sso-callback.php');
check('sso-start.php is not cacheable', stripos($start['headers']['cache-control'] ?? '', 'no-store') !== false);

section('Unlinked identity (strict sub binding)');
$alice = new Browser();
$result = sso_login($alice, 'alice', 'alice-pass');
check('unlinked IdP user returns to the login page', $result['stage'] === 'callback'
    && path_of($result['location']) === '/login.php', json_encode($result));
$page = $alice->get(WEB . '/login.php');
check('login page shows the subject to hand to an administrator', strpos($page['body'], SUB_ALICE) !== false);
$page = $alice->get(WEB . '/login.php');
check('the subject is shown only once', strpos($page['body'], SUB_ALICE) === false);
check('no operator row was linked implicitly', $operatorRow('alice') === false && $operatorRow('alice-op') === false);

section('Administrator provisions SSO operators (local break-glass account)');
$admin = new Browser();
$response = local_login($admin, 'administrator', 'radius');
check('local administrator still signs in while SSO is enabled', path_of($response['location']) === '/index.php',
    (string) $response['location']);
$page = $admin->get(WEB . '/config-operators-new.php');
check('operator form offers the OpenID Connect source', strpos($page['body'], 'value="oidc"') !== false);
$response = create_operator($admin, array('operator_username' => 'alice-op', 'auth_source' => 'oidc', 'external_id' => ''));
check('an OIDC operator without subject is refused', strpos($response['body'], 'require the provider subject') !== false
    && $operatorRow('alice-op') === false);
$response = create_operator($admin, array('operator_username' => 'alice-op', 'auth_source' => 'oidc',
    'external_id' => SUB_ALICE, 'operator_password' => 'should-be-ignored', 'firstname' => 'Alice'));
$row = $operatorRow('alice-op');
check('an OIDC operator is created with its subject', is_array($row) && $row['auth_source'] === 'oidc'
    && $row['external_id'] === SUB_ALICE);
check('an OIDC operator stores no local password', is_array($row) && $row['password'] === null);
$response = create_operator($admin, array('operator_username' => 'dave-op', 'auth_source' => 'oidc', 'external_id' => SUB_DAVE));
check('a second OIDC operator is created', is_array($operatorRow('dave-op')));
section('Editing existing external operators keeps their identity');
list($fields, $response) = edit_operator_unchanged($admin, 'alice-op', array('firstname' => 'Alicia'));
check('the edit form is prefilled with the stored subject', ($fields['external_id'] ?? null) === SUB_ALICE,
    json_encode($fields['external_id'] ?? null));
check('saving an OIDC operator without touching External ID succeeds',
    strpos($response['body'], 'Updated settings for') !== false
    && strpos($response['body'], 'require the provider subject') === false);
$row = $operatorRow('alice-op');
check('the subject and source are preserved, the edit is applied', is_array($row) && $row['external_id'] === SUB_ALICE
    && $row['auth_source'] === 'oidc' && $row['firstname'] === 'Alicia' && $row['password'] === null);
list($fields, $response) = edit_operator_unchanged($admin, 'alice-op', array('external_id' => ''));
check('clearing the subject of an OIDC operator is refused', strpos($response['body'], 'require the provider subject') !== false
    && $operatorRow('alice-op')['external_id'] === SUB_ALICE);
$ldapDn = 'uid=ldap-op,ou=people,dc=example,dc=test';
create_operator($admin, array('operator_username' => 'ldap-op', 'auth_source' => 'ldap', 'external_id' => $ldapDn));
check('an LDAP operator with External ID is created', is_array($operatorRow('ldap-op'))
    && $operatorRow('ldap-op')['external_id'] === $ldapDn);
list($fields, $response) = edit_operator_unchanged($admin, 'ldap-op', array('lastname' => 'Directory'));
$row = $operatorRow('ldap-op');
check('saving an LDAP operator unchanged keeps its External ID', ($fields['external_id'] ?? null) === $ldapDn
    && strpos($response['body'], 'Updated settings for') !== false
    && is_array($row) && $row['external_id'] === $ldapDn && $row['lastname'] === 'Directory');

$pdo->prepare("UPDATE operators SET totp_enabled=1, totp_secret=?, totp_confirmed_at=NOW() WHERE username='dave-op'")
    ->execute(array(TOTP_SECRET));

section('Linked identity');
$alice = new Browser();
$result = sso_login($alice, 'alice', 'alice-pass', $trace);
check('Keycloak returns the RFC 9207 iss parameter', strpos((string) ($trace['callback_url'] ?? ''), 'iss=') !== false);
check('linked SSO operator is signed in', $result['stage'] === 'callback' && path_of($result['location']) === '/index.php',
    json_encode($result));
$home = $alice->get(WEB . '/home-main.php');
check('dashboard is served to the SSO operator', $home['status'] === 200 && $home['location'] === null);
$row = $operatorRow('alice-op');
check('last login timestamp is updated', is_array($row) && substr((string) $row['lastlogin'], 0, 4) >= '2020');
$replay = (new Browser())->get($result['callback_url']);
check('replaying the callback URL in another browser fails', path_of($replay['location']) === '/login.php');
$replay = $alice->get($result['callback_url']);
check('replaying the callback URL in the same browser fails', path_of($replay['location']) === '/login.php');
$home = $alice->get(WEB . '/home-main.php');
check('a replayed callback does not disturb the current session', $home['status'] === 200 && $home['location'] === null);

section('Single logout');
$alice = new Browser();
$result = sso_login($alice, 'alice', 'alice-pass');
$logout = $alice->get(WEB . '/logout.php');
parse_str((string) parse_url((string) $logout['location'], PHP_URL_QUERY), $params);
check('logout redirects to the IdP end_session_endpoint', strpos((string) $logout['location'], KC . '/protocol/openid-connect/logout?') === 0,
    (string) $logout['location']);
check('logout sends id_token_hint and post_logout_redirect_uri', !empty($params['id_token_hint'])
    && ($params['post_logout_redirect_uri'] ?? '') === WEB . '/login.php');
$back = $alice->get($logout['location']);
check('the IdP returns to the daloRADIUS login page', path_of($back['location']) === '/login.php'
    && strpos((string) $back['location'], WEB) === 0, (string) $back['location'] . ' status ' . $back['status']);
$home = $alice->get(WEB . '/home-main.php');
check('the daloRADIUS session is gone after logout', path_of($home['location']) === '/login.php');
$result = sso_login($alice, 'alice', 'alice-pass', $trace);
check('the IdP session is gone too (login form shown again)', ($trace['idp_form']['status'] ?? 0) === 200);

section('Group restriction');
$bob = new Browser();
$result = sso_login($bob, 'bob', 'bob-pass');
check('IdP user outside the allowed group is refused', path_of($result['location']) === '/login.php');
$page = $bob->get(WEB . '/login.php');
check('a refused group member is not shown a subject', strpos($page['body'], '22222222-2222') === false);

section('Allowed but unlinked user');
$carol = new Browser();
$result = sso_login($carol, 'carol', 'carol-pass');
$page = $carol->get(WEB . '/login.php');
check('allowed but unlinked user sees their subject', path_of($result['location']) === '/login.php'
    && strpos($page['body'], SUB_CAROL) !== false);

section('SSO followed by daloRADIUS TOTP');
$dave = new Browser();
$result = sso_login($dave, 'dave', 'dave-pass');
check('an SSO operator with TOTP is sent to the OTP prompt', path_of($result['location']) === '/login-otp.php',
    json_encode($result));
$home = $dave->get(WEB . '/home-main.php');
check('the dashboard is not reachable before the OTP', path_of($home['location']) === '/login.php');
$sso = sso_login($dave, 'dave', 'dave-pass');
$otpPage = $dave->get(WEB . '/login-otp.php');
$response = $dave->post(WEB . '/login-otp.php', array('csrf_token' => csrf_from($otpPage['body']), 'otp_code' => '000000'));
check('a wrong OTP is refused', $response['status'] === 200 && strpos($response['body'], 'Invalid verification code') !== false);
$response = $dave->post(WEB . '/login-otp.php', array('csrf_token' => csrf_from($response['body']), 'otp_code' => totp_now(TOTP_SECRET)));
check('a valid OTP completes the SSO login', path_of($response['location']) === '/index.php', (string) $response['location']);
$home = $dave->get(WEB . '/home-main.php');
check('dashboard is served after SSO + TOTP', $home['status'] === 200);

section('Provider separation');
$response = local_login(new Browser(), 'alice-op', 'should-be-ignored');
check('an OIDC operator cannot use the local password form', path_of($response['location']) === '/login.php');
$pdo->prepare("UPDATE operators SET external_id='99999999-9999-4999-8999-999999999999' WHERE username='alice-op'")->execute();
$result = sso_login(new Browser(), 'alice', 'alice-pass');
check('changing the stored subject revokes SSO access', path_of($result['location']) === '/login.php');

echo "\n$checks checks, " . count($failures) . " failed\n";
exit($failures ? 1 : 0);
