<?php
/*
 *********************************************************************************************************
 * daloRADIUS - RADIUS Web Platform
 * Copyright (C) 2007 - Liran Tal <liran@lirantal.com> All Rights Reserved.
 *********************************************************************************************************
 * Provider-independent operator login helpers shared by the password login
 * (dologin.php) and the OpenID Connect callback (sso-callback.php).
 *
 * These functions have no side effects at include time so they can be loaded
 * by tests without executing a request handler.
 */

if (isset($_SERVER['PHP_SELF']) && strpos($_SERVER['PHP_SELF'], '/library/operator_login.php') !== false) {
    header('Location: ../index.php');
    exit;
}

/* Callers load library/sessions.php first: it provides
 * dalo_operator_auth_external_id_matches() used by dalo_operator_auth_finalize(). */

/** Authentication sources that are bound to an immutable external identity. */
function dalo_operator_auth_external_sources()
{
    return array('ldap', 'oidc');
}

function dalo_operator_config_boolean(array $config, $key, $default = false)
{
    if (!array_key_exists($key, $config)) {
        return (bool) $default;
    }
    $value = $config[$key];
    if (is_string($value)) {
        return !in_array(strtolower(trim($value)), array('', '0', 'false', 'no', 'off'), true);
    }
    return (bool) $value;
}

function dalo_operator_auth_enabled(array $config, $source)
{
    if ($source === 'local') {
        return dalo_operator_config_boolean($config, 'CONFIG_OPERATOR_AUTH_LOCAL_ENABLED', true);
    }
    if ($source === 'ldap') {
        return dalo_operator_config_boolean($config, 'CONFIG_OPERATOR_AUTH_LDAP_ENABLED', false);
    }
    if ($source === 'oidc') {
        return dalo_operator_config_boolean($config, 'CONFIG_OPERATOR_AUTH_OIDC_ENABLED', false);
    }
    return false;
}

function dalo_operator_auth_row_source(array $row)
{
    return array_key_exists('auth_source', $row) && is_string($row['auth_source'])
        ? $row['auth_source'] : 'local';
}

/** Return a configured location name, or 'default'. */
function dalo_operator_auth_location(array $config, $locationName)
{
    $locationName = is_string($locationName) ? $locationName : 'default';
    if (!isset($config['CONFIG_LOCATIONS']) || !is_array($config['CONFIG_LOCATIONS'])
        || !$config['CONFIG_LOCATIONS'] || !array_key_exists($locationName, $config['CONFIG_LOCATIONS'])) {
        return 'default';
    }
    return $locationName;
}

function dalo_operator_auth_safe_reason($reason)
{
    $reason = preg_replace('/[^A-Za-z0-9_.-]/', '_', (string) $reason);
    return substr($reason === '' ? 'unknown' : $reason, 0, 80);
}

function dalo_operator_auth_table(array $config)
{
    $name = $config['CONFIG_DB_TBL_DALOOPERATORS'] ?? null;
    if (!is_string($name) || !preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/D', $name)) {
        throw new InvalidArgumentException('Invalid operator table');
    }
    return '`' . $name . '`';
}

function dalo_operator_auth_innodb(PDO $pdo, $table)
{
    $check = $pdo->prepare('SELECT ENGINE FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=?');
    $check->execute(array(trim($table, '`')));
    if (strcasecmp((string) $check->fetchColumn(), 'InnoDB') !== 0) {
        throw new RuntimeException('Operator authentication requires a transactional table');
    }
}

/** Recheck the authenticated identity under lock before opening a session. */
function dalo_operator_auth_finalize(PDO $pdo, $table, array $row, $source, $externalId)
{
    if (!$pdo->beginTransaction()) {
        return false;
    }
    try {
        $select = $pdo->prepare("SELECT * FROM $table WHERE id=? AND username=? FOR UPDATE");
        if (!$select->execute(array((int) $row['id'], $row['username']))) {
            throw new RuntimeException('Operator identity lookup failed');
        }
        $locked = $select->fetchAll(PDO::FETCH_ASSOC);
        if (count($locked) !== 1 || !hash_equals($source, dalo_operator_auth_row_source($locked[0]))) {
            $pdo->rollBack();
            return false;
        }
        $current = $locked[0];
        if ($source === 'local') {
            $valid = isset($current['password'], $row['password'])
                && hash_equals((string) $row['password'], (string) $current['password']);
        } else {
            $valid = dalo_operator_auth_external_id_matches($current['external_id'] ?? null, $externalId);
        }
        if (!$valid) {
            $pdo->rollBack();
            return false;
        }
        $mfa = !empty($current['totp_enabled']) && !empty($current['totp_secret']);
        if (!$mfa) {
            $update = $pdo->prepare("UPDATE $table SET lastlogin=? WHERE id=? AND username=?");
            if (!$update->execute(array(date('Y-m-d H:i:s'), (int) $row['id'], $row['username']))) {
                throw new RuntimeException('Operator login timestamp update failed');
            }
            // A repeated login in the same second can affect zero changed rows.
            // The locked identity above proves existence; execute must succeed.
        }
        if (!$pdo->commit()) {
            throw new RuntimeException('Operator authentication commit failed');
        }
        return array('mfa' => $mfa);
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $exception;
    }
}

function dalo_operator_auth_set_pending(array &$session, $operatorId, $operatorUser, $source, $externalId = null)
{
    $session['operator_2fa_pending'] = true;
    $session['operator_2fa_id'] = (int) $operatorId;
    $session['operator_2fa_user'] = (string) $operatorUser;
    $session['operator_2fa_auth_source'] = (string) $source;
    $session['operator_2fa_attempts'] = 0;
    if (in_array($source, dalo_operator_auth_external_sources(), true)) {
        $session['operator_2fa_external_id'] = (string) $externalId;
    } else {
        unset($session['operator_2fa_external_id']);
    }
    unset($session['operator_pass'], $session['operator_password'], $session['operator_2fa_password']);
}

function dalo_operator_auth_set_authenticated(array &$session, $operatorId, $operatorUser, $source)
{
    $session['daloradius_logged_in'] = true;
    $session['operator_user'] = (string) $operatorUser;
    $session['operator_id'] = (int) $operatorId;
    $session['operator_auth_source'] = (string) $source;
    unset($session['operator_2fa_external_id']);
    unset($session['operator_pass'], $session['operator_password'], $session['operator_2fa_password']);
}

/** Drop every login-state key before a new authentication attempt. */
function dalo_operator_auth_reset_login_state(array &$session)
{
    unset(
        $session['operator_2fa_pending'],
        $session['operator_2fa_id'],
        $session['operator_2fa_user'],
        $session['operator_2fa_auth_source'],
        $session['operator_2fa_external_id'],
        $session['operator_2fa_attempts'],
        $session['operator_auth_source'],
        $session['operator_oidc_id_token'],
        $session['location_name']
    );
    $session['daloradius_logged_in'] = false;
}
