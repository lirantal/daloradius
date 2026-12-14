<?php
/*
 *********************************************************************************************************
 * daloRADIUS - RADIUS Web Platform
 * Copyright (C) 2007 - Liran Tal <liran@lirantal.com> All Rights Reserved.
 *********************************************************************************************************
 * Starts operator single sign-on: stores state, nonce, and the PKCE verifier
 * in the session and redirects the browser to the OpenID Connect provider.
 */

include_once implode(DIRECTORY_SEPARATOR, [ __DIR__, '..', 'common', 'includes', 'config_read.php' ]);
include implode(DIRECTORY_SEPARATOR, [ $configValues['OPERATORS_LIBRARY'], 'sessions.php' ]);
include_once implode(DIRECTORY_SEPARATOR, [ $configValues['OPERATORS_LIBRARY'], 'operator_login.php' ]);
include_once implode(DIRECTORY_SEPARATOR, [ $configValues['OPERATORS_LIBRARY'], 'operator_oidc.php' ]);

dalo_session_start();
header('Cache-Control: no-store');
header('Referrer-Policy: no-referrer');

$failure = null;
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST'
    || !isset($_POST['csrf_token']) || !is_string($_POST['csrf_token'])
    || !dalo_check_csrf_token($_POST['csrf_token'])) {
    $failure = 'oidc_start_csrf_invalid';
} elseif (!dalo_operator_auth_enabled($configValues, 'oidc')) {
    $failure = 'provider_not_enabled';
} else {
    $locationName = dalo_operator_auth_location($configValues,
        isset($_POST['location']) && is_string($_POST['location']) ? $_POST['location'] : 'default');
    try {
        $client = new OperatorOidcClient(dalo_operator_oidc_provider_config($configValues));
        $start = $client->beginAuthentication();
        dalo_operator_oidc_store_pending($_SESSION, $start['pending'], $locationName, time());
        header('Location: ' . $start['url']);
        exit;
    } catch (OperatorOidcException $exception) {
        $failure = $exception->getMessage();
    } catch (Throwable $exception) {
        $failure = 'provider_exception_' . get_class($exception);
    }
}

$_SESSION['operator_login_error'] = true;
error_log('Operator authentication failure: source=oidc reason=' . dalo_operator_auth_safe_reason($failure));
header('Location: login.php');
exit;
