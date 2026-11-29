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
 * Description:    provides common functions
 *
 * Authors:        Filippo Lauria <filippo.lauria@iit.cnr.it>
 *
 *********************************************************************************************************
 */

// prevent this file to be directly accessed
if (strpos($_SERVER['PHP_SELF'], '/include/management/functions.php') !== false) {
    header('Location: ../../index.php');
    exit;
}

include_once dirname(__DIR__, 3) . '/common/includes/portal_password.php';

function get_table_column_names(PDO $dbSocket, $table_name, $fallback_columns=array()) {
    require_once __DIR__ . '/read_helpers_pdo.php';
    try {
        $quoted = dalo_read_identifier($dbSocket, $table_name);
        if ($dbSocket->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
            $columns = dalo_read_statement($dbSocket, "SHOW COLUMNS FROM $quoted")->fetchAll(PDO::FETCH_COLUMN);
        } else {
            $columns = dalo_read_statement($dbSocket,
                'SELECT column_name FROM information_schema.columns WHERE table_schema=current_schema() AND table_name=? ORDER BY ordinal_position',
                array($table_name))->fetchAll(PDO::FETCH_COLUMN);
        }
        $columns = array_values(array_filter($columns, function ($column) {
            return is_string($column) && preg_match('/^[A-Za-z0-9_]+$/', $column);
        }));
        return $columns ?: $fallback_columns;
    } catch (Throwable $error) {
        error_log('Column read failed: ' . get_class($error));
        return $fallback_columns;
    }
}

function get_accounting_custom_query_options(PDO $dbSocket, $radacct_table, $fallback_all, $fallback_default) {
    $all = get_table_column_names($dbSocket, $radacct_table, $fallback_all);
    $default = array_values(array_intersect($fallback_default, $all));

    if (count($default) == 0) {
        $default = array_slice($all, 0, min(10, count($all)));
    }

    return array($all, $default);
}



function insert_single_attribute(PDO $dbSocket, $subject, $attribute, $op, $value, $table_index='CONFIG_DB_TBL_RADCHECK') {
    global $configValues, $logDebugSQL;

    require_once __DIR__ . '/../../library/user_create.php';
    return dalo_create_attribute($dbSocket,$configValues,$subject,$attribute,$op,$value,$table_index);
}

// give an open $dbSocket and a $username,
// returns true if the provided username is found
// in the radcheck table, if $table_index is not provided
// otherwise in the table associated with $table_index
// in the $convigValues array
function user_exists(PDO $dbSocket, $username, $table_index='CONFIG_DB_TBL_RADCHECK') {
    require_once __DIR__ . '/read_helpers_pdo.php';
    global $configValues, $logDebugSQL;
    $table = dalo_read_table($dbSocket, $configValues, $table_index);
    $sql = "SELECT COUNT(DISTINCT(username)) FROM $table WHERE username=?";
    $logDebugSQL .= "$sql;\n";
    return dalo_read_statement($dbSocket, $sql, array(trim($username)))->fetchColumn() > 0;
}

if (!defined('DALO_DISABLED_USERS_GROUP')) {
    define('DALO_DISABLED_USERS_GROUP', 'daloRADIUS-Disabled-Users');
}
if (!defined('DALO_DISABLED_USERS_GROUP_PRIORITY')) {
    define('DALO_DISABLED_USERS_GROUP_PRIORITY', -1);
}

function is_disabled_users_group($groupname) {
    return trim($groupname) === DALO_DISABLED_USERS_GROUP;
}

function normalize_user_group_priority($groupname, $priority=0) {
    if (is_disabled_users_group($groupname)) {
        return DALO_DISABLED_USERS_GROUP_PRIORITY;
    }

    $priority = intval($priority);
    return ($priority < 0) ? 0 : $priority;
}

// give an open $dbSocket, an $username and an array of groupnames
// inserts (if possible) an user-group mapping for each groupname
function insert_multiple_user_group_mappings(PDO $dbSocket, $username, $groupnames) {
    global $configValues, $logDebugSQL;

    require_once __DIR__ . '/groupMappingsPdo.php';
    return dalo_mapping_insert_many($dbSocket, $configValues, $username, $groupnames);
}

function add_info(PDO $dbSocket, $username, $params, $allowedFields, $skipFields, $table_index,
                  $sensitiveFields = array()) {
    global $configValues, $logDebugSQL;

    require_once __DIR__ . '/../../library/user_create.php';
    return dalo_create_info($dbSocket,$configValues,$username,$params,$allowedFields,$skipFields,$table_index,false);
}

function add_user_info(PDO $dbSocket, $username, $params) {
    $allowedFields = array(
                            "id", "username", "firstname", "lastname", "email", "department", "company", "workphone",
                            "homephone", "mobilephone", "address", "city", "state", "country", "zip", "notes",
                            "changeuserinfo", "portalloginpassword", "enableportallogin", "creationdate",
                            "creationby", "updatedate", "updateby"
                          );

    $skipFields = array( "id", "username" );

    if (array_key_exists('portalloginpassword', $params)) {
        if ($params['portalloginpassword'] === '') {
            unset($params['portalloginpassword']);
        } else {
            $params['portalloginpassword'] = dalo_portal_password_hash($params['portalloginpassword']);
            if ($params['portalloginpassword'] === false) {
                throw new RuntimeException('Could not hash portal password');
            }
        }
    }

    return add_info($dbSocket, $username, $params, $allowedFields, $skipFields,
                    'CONFIG_DB_TBL_DALOUSERINFO', array('portalloginpassword'));
}

function user_portal_password_is_set(PDO $dbSocket, $username) {
    require_once __DIR__ . '/read_helpers_pdo.php';
    global $configValues;
    try {
        $table = dalo_read_table($dbSocket, $configValues, 'CONFIG_DB_TBL_DALOUSERINFO');
        $sql = "SELECT COUNT(id) FROM $table WHERE username=? AND portalloginpassword IS NOT NULL AND portalloginpassword<>''";
        return (int) dalo_read_statement($dbSocket, $sql, array($username))->fetchColumn() === 1;
    } catch (Throwable $error) {
        error_log('Portal presence read failed: ' . get_class($error));
        return false;
    }
}

function add_user_billing_info(PDO $dbSocket, $username, $params) {
    $allowedFields = array(
                            "id", "username", "planName", "hotspot_id", "hotspotlocation", "contactperson", "company",
                            "email", "phone", "address", "city", "state", "country", "zip", "paymentmethod", "cash",
                            "creditcardname", "creditcardnumber", "creditcardverification", "creditcardtype",
                            "creditcardexp", "notes", "changeuserbillinfo", "lead", "coupon", "ordertaker", "billstatus",
                            "lastbill", "nextbill", "nextinvoicedue", "billdue", "postalinvoice", "faxinvoice",
                            "emailinvoice", "batch_id", "creationdate", "creationby", "updatedate", "updateby"
                          );

    $skipFields = array( "id", "username" );

    return add_info($dbSocket, $username, $params, $allowedFields, $skipFields, 'CONFIG_DB_TBL_DALOUSERBILLINFO');
}
