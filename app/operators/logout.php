<?php
/*
 *********************************************************************************************************
 * daloRADIUS - RADIUS Web Platform
 * Copyright (C) 2007 - Liran Tal <liran@lirantal.com> All Rights Reserved.
 *
 * This program is free software; you can redistribute it and/or
 * modify it under the terms of the GNU General Public License
 * as published by the Free Software Foundation; either version 2
 * of the License, or (at your option) any later version.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program; if not, write to the Free Software
 * Foundation, Inc., 59 Temple Place - Suite 330, Boston, MA  02111-1307, USA.
 *
 *********************************************************************************************************
 *
 * Authors:    Liran Tal <liran@lirantal.com>
 *             Filippo Lauria <filippo.lauria@iit.cnr.it>
 *
 *********************************************************************************************************
 */

include('library/sessions.php');
dalo_session_start();

/* Optional OpenID Connect RP-initiated logout: also end the provider session.
 * It requires the logout form's POST token, so a cross-site link or redirect
 * cannot sign the operator out of the identity provider. The local session is
 * destroyed either way. */
$logoutLocation = 'login.php';
$logoutConfirmed = ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST'
    && dalo_check_logout_token($_POST['logout_token'] ?? null);
if ($logoutConfirmed
    && ($_SESSION['operator_auth_source'] ?? null) === 'oidc'
    && isset($_SESSION['operator_oidc_id_token']) && is_string($_SESSION['operator_oidc_id_token'])) {
    try {
        include_once('../common/includes/config_read.php');
        include_once('library/operator_login.php');
        if (dalo_operator_auth_enabled($configValues, 'oidc')
            && dalo_operator_config_boolean($configValues, 'CONFIG_OPERATOR_AUTH_OIDC_LOGOUT_AT_IDP', false)) {
            include_once('library/operator_oidc.php');
            $client = new OperatorOidcClient(dalo_operator_oidc_provider_config($configValues));
            $logoutLocation = $client->buildLogoutUrl($_SESSION['operator_oidc_id_token']) ?: 'login.php';
        }
    } catch (Throwable $exception) {
        error_log('Operator OIDC logout failure: ' . ($exception instanceof OperatorOidcException
            ? $exception->getMessage() : get_class($exception)));
        $logoutLocation = 'login.php';
    }
}

dalo_session_destroy();
header('Location: ' . $logoutLocation);

?>
