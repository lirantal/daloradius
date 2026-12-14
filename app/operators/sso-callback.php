<?php
/*
 *********************************************************************************************************
 * daloRADIUS - RADIUS Web Platform
 * Copyright (C) 2007 - Liran Tal <liran@lirantal.com> All Rights Reserved.
 *********************************************************************************************************
 * OpenID Connect redirect URI for operator single sign-on.
 *
 * Validates the authorization response and ID token, selects the operator by
 * the immutable `sub` claim stored in `external_id`, and then hands over to
 * the same finalization and TOTP flow as the password providers.
 */

include_once implode(DIRECTORY_SEPARATOR, [ __DIR__, '..', 'common', 'includes', 'config_read.php' ]);
include implode(DIRECTORY_SEPARATOR, [ $configValues['OPERATORS_LIBRARY'], 'sessions.php' ]);
include_once implode(DIRECTORY_SEPARATOR, [ $configValues['OPERATORS_LIBRARY'], 'operator_login.php' ]);
include_once implode(DIRECTORY_SEPARATOR, [ $configValues['OPERATORS_LIBRARY'], 'operator_oidc.php' ]);
require_once implode(DIRECTORY_SEPARATOR, [ __DIR__, '..', 'common', 'includes', 'pdo_connection.php' ]);

dalo_session_start();
header('Cache-Control: no-store');
header('Referrer-Policy: no-referrer');

/* Every state is single-use, whatever the outcome. */
$pending = dalo_operator_oidc_take_pending($_SESSION, $_GET['state'] ?? null, time());
if ($pending === null) {
    // Unknown, expired, or replayed response: it was not started from this
    // session, so it must neither sign in nor disturb an existing session.
    if (($_SESSION['daloradius_logged_in'] ?? false) !== true) {
        $_SESSION['operator_login_error'] = true;
    }
    error_log('Operator authentication failure: source=oidc reason=oidc_state_invalid');
    header('Location: login.php');
    exit;
}
dalo_operator_auth_reset_login_state($_SESSION);
unset($_SESSION['operator_oidc_unlinked_subject']);

$authenticationFailure = 'invalid_credentials';
$authenticated = false;
$needsMfa = false;
$row = null;
$externalId = null;
$idToken = null;
$pdo = null;
$locationName = dalo_operator_auth_location($configValues, $pending['location'] ?? 'default');

if (!dalo_operator_auth_enabled($configValues, 'oidc')) {
    $authenticationFailure = 'provider_not_enabled';
} else {
    try {
        $client = new OperatorOidcClient(dalo_operator_oidc_provider_config($configValues));
        $result = $client->completeAuthentication($_GET, $pending);
        if (!$result->isAuthenticated()) {
            $authenticationFailure = $result->getReason();
        } else {
            $identity = $result->getIdentity();
            $externalId = (string) $identity['external_id'];
            $idToken = $identity['id_token'];

            $table = dalo_operator_auth_table($configValues);
            $pdo = dalo_pdo_connect($configValues, $locationName);
            dalo_operator_auth_innodb($pdo, $table);
            /* The subject is the only lookup key: it is never linked implicitly
             * from a mutable claim such as email or preferred_username. */
            $select = $pdo->prepare("SELECT * FROM $table WHERE auth_source='oidc' AND external_id=? LIMIT 2");
            $select->execute(array($externalId));
            $matches = $select->fetchAll(PDO::FETCH_ASSOC);
            if (count($matches) !== 1) {
                $authenticationFailure = 'oidc_operator_not_linked';
                // Shown once on the login page so the operator can hand it to an administrator.
                $_SESSION['operator_oidc_unlinked_subject'] = $externalId;
            } else {
                $row = $matches[0];
                $finalized = dalo_operator_auth_finalize($pdo, $table, $row, 'oidc', $externalId);
                if ($finalized !== false) {
                    $authenticated = true;
                    $needsMfa = $finalized['mfa'];
                } else {
                    $authenticationFailure = 'operator_identity_changed';
                }
            }
        }
    } catch (Throwable $exception) {
        $authenticationFailure = 'provider_exception_' . get_class($exception);
    }
}
$pdo = null;

if ($authenticated) {
    session_regenerate_id(true);
    $_SESSION['location_name'] = $locationName;
    $operatorId = (int) $row['id'];
    $operator = (string) $row['username'];
    if (dalo_operator_config_boolean($configValues, 'CONFIG_OPERATOR_AUTH_OIDC_LOGOUT_AT_IDP', false)
        && is_string($idToken)) {
        $_SESSION['operator_oidc_id_token'] = $idToken;
    }
    if ($needsMfa) {
        dalo_operator_auth_set_pending($_SESSION, $operatorId, $operator, 'oidc', $externalId);
        header('Location: login-otp.php');
        exit;
    }
    dalo_operator_auth_set_authenticated($_SESSION, $operatorId, $operator, 'oidc');
    include implode(DIRECTORY_SEPARATOR, [ $configValues['OPERATORS_INCLUDE_CONFIG'], 'logging.php' ]);
    header('Location: index.php');
    exit;
}

$_SESSION['operator_login_error'] = true;
error_log('Operator authentication failure: source=oidc reason=' . dalo_operator_auth_safe_reason($authenticationFailure)
    . ($authenticationFailure === 'oidc_operator_not_linked'
        ? ' sub=' . dalo_operator_auth_safe_reason($externalId) : ''));
header('Location: login.php');
exit;
