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
 * Description:    This script provides commonly used regex patterns for ensuring data integrity
 *                 and security. Additionally, it defines whitelists and collections of valid options
 *                 for parameters like authentication types, billing actions, plan currencies
 *                 and supported languages.
 *
 * Authors:        Filippo Lauria <filippo.lauria@iit.cnr.it>
 *
 *********************************************************************************************************
 */

// prevent this file to be directly accessed
if (strpos($_SERVER['PHP_SELF'], '/common/includes/validation.php') !== false) {
    http_response_code(404);
    exit;
}

// commonly used regexes collection
define("DATE_REGEX", '/^([0-9]{4})-([0-9]{2})-([0-9]{2})$/');
define("ORDER_TYPE_REGEX", '/^(de|a)sc$/');
define("HOSTNAME_REGEX", '/^(([a-zA-Z0-9]|[a-zA-Z0-9][a-zA-Z0-9\-]*[a-zA-Z0-9])\.)*([A-Za-z0-9]|[A-Za-z0-9][A-Za-z0-9\-]*[A-Za-z0-9])$/');
define("IP_REGEX", '/^(((2(5[0-5]|[0-4][0-9]))|1[0-9]{2}|[1-9]?[0-9]).){3}((2(5[0-5]|[0-4][0-9]))|1[0-9]{2}|[1-9]?[0-9])$/');
define("NETMASK_LENGTH_REGEX", '/^3[0-2]|[1-2][0-9]|[1-9]$/');
define("MACADDR_REGEX", '/^[0-9A-Fa-f]{12}|(?:[0-9A-Fa-f]{2}([-:]))(?:[0-9A-Fa-f]{2}\1){4}[0-9A-Fa-f]{2}$/');
define("PINCODE_REGEX", '/^[a-zA-Z0-9]+$/');

// this regex allows input like (e.g.) 127, 127., 127.0, 127.0., 127.0.0, 127.0.0 and 127.0.0.1
define("LOOSE_IP_REGEX", '/^(((2(5[0-5]|[0-4][0-9]))|1[0-9]{2}|[1-9]?[0-9])\.?){1,4}$/');

define("FIRST_LAST_NAME_REGEX", '/^[ \-\p{L}0-9]+$/u');
define("SAFE_PASSWORD_REGEX", '/^\P{C}+$/u');
define("EMAIL_LIKE_USERNAME_REGEX", '/^[A-Za-z0-9][A-Za-z0-9_.-]*(?:@[A-Za-z0-9.-]+\.[A-Za-z]{2,})?$/');
define("LOG_FILEPATH_REGEX", '/^(\/[a-zA-Z0-9]+)+(\.log)?$/');

define("DB_TABLE_NAME_REGEX", '/^[a-zA-Z0-9_]+$/');
define("ALLOWED_RANDOM_CHARS_REGEX", DB_TABLE_NAME_REGEX);
define("ALLOWED_ATTRIBUTE_CHARS_REGEX", '/^[a-zA-Z0-9-]+$/');

if (!function_exists('normalize_custom_attributes')) {
    /**
     * Validate optional custom RADIUS attributes and drop malformed entries.
     *
     * Keeps only items shaped like `Attribute=Value`, rejects empty values,
     * rejects `User-Name`, and allows only attribute names that match the
     * shared whitelist regex.
     *
     * @param string $customAttributes Comma-separated `Attr=Value` pairs.
     * @return string Normalized comma-separated list of valid pairs.
     */
    function normalize_custom_attributes($customAttributes) {
        $customAttributes = trim((string)$customAttributes);
        if ($customAttributes === "") {
            return "";
        }

        $out = array();
        foreach (explode(",", $customAttributes) as $pair) {
            if (strpos($pair, "=") === false) {
                continue;
            }

            list($attr, $value) = explode("=", $pair, 2);
            $attr  = trim($attr);
            $value = trim($value);

            if ($attr === "" || $value === "" || $attr === 'User-Name') {
                continue;
            }

            if (preg_match(ALLOWED_ATTRIBUTE_CHARS_REGEX, $attr) !== 1) {
                continue;
            }

            $out[] = sprintf("%s=%s", $attr, $value);
        }

        return implode(", ", $out);
    }
}

if (!function_exists('dalo_cleartext_password_attributes')) {
    function dalo_cleartext_password_attributes() {
        return array("Cleartext-Password", "User-Password");
    }
}

if (!function_exists('dalo_cleartext_password_allowed')) {
    function dalo_cleartext_password_allowed() {
        global $configValues;

        return !isset($configValues['CONFIG_DB_PASSWORD_ENCRYPTION']) ||
               strtolower(trim($configValues['CONFIG_DB_PASSWORD_ENCRYPTION'])) === 'yes';
    }
}

if (!function_exists('dalo_filter_cleartext_password_attributes')) {
    function dalo_filter_cleartext_password_attributes($attributes) {
        if (!is_array($attributes)) {
            return array();
        }

        if (dalo_cleartext_password_allowed()) {
            return array_values($attributes);
        }

        return array_values(array_diff($attributes, dalo_cleartext_password_attributes()));
    }
}

if (!function_exists('dalo_filter_password_types')) {
    function dalo_filter_password_types($passwordTypes) {
        return dalo_filter_cleartext_password_attributes($passwordTypes);
    }
}

define("SENDER_NAME_REGEX", '/^[a-zA-Z0-9 -]+$/');
define("SUBJECT_PREFIX_REGEX", '/^[a-zA-Z0-9 -\[\]]+$/');
define("RECIPIENT_NAME_REGEX", '/^[a-zA-Z0-9 -]+$/');

// some parameters can be validated using a whitelist.
// here we collect some useful whitelist.
// this lists can be also used for presentation purpose.
// whitelists naming convention:
// $valid_ [param_name] s
$valid_radiusReplys = array( "Any", "Access-Accept", "Access-Reject" );


$valid_backupActions = array( "download" => t('all','Download'), "rollback" => t('all','Rollback'), "delete" => t('all','del'));

$valid_authTypes = array(
                            "userAuth" => "Based on username and password",
                            "macAuth" => "Based on MAC address",
                            "pincodeAuth" => "Based on PIN code"
                        );

// complete list of password types. it is used as-is wherever a password type
// identifies a RADIUS request attribute (e.g. the maintenance test-user flow),
// which is unrelated to what gets stored in the database.
// pages offering a password type to be *stored* must narrow this list down
// through dalo_filter_password_types() first.
$valid_passwordTypes = array(
                                "Cleartext-Password",
                                "NT-Password",
                                "MD5-Password",
                                "SHA1-Password",
                                "SHA2-Password",
                                "User-Password",
                                "Crypt-Password",
                                // CHAP-Password is intentionally unsupported.
                             );

// https://wiki.freeradius.org/config/Operators
$valid_ops = [
                ":=", // Always matches as a check item and replaces or adds attribute in the configuration items
                "=" , // Not allowed as a check item for RADIUS protocol attributes. It is allowed for server configuration attributes (Auth-Type, etc), and sets the value of on attribute, only if there is no other item of the same attribute.
                "+=", // Always matches as a check item and adds the attribute with value to the configuration items
                "==", // As a check item, it matches if the named attribute is present in the request and has the given value
                "!=", // As a check item, matches if the given attribute is in the request and does not have the given value
                ">" , // As a check item, it matches if the request contains an attribute with a value greater than the given value
                ">=", // As a check item, it matches if the request contains an attribute with a value greater than or equal to the given value
                "<" , // As a check item, it matches if the request contains an attribute with a value less than the given value
                "<=", // As a check item, it matches if the request contains an attribute with a value less than or equal to the given value
                "=~", // As a check item, it matches if the request contains an attribute which matches the given regular expression. This operator may only be applied to string attributes.
                "!~", // As a check item, it matches if the request contains an attribute which does not match the given regular expression.
                "=*", // As a check item, it matches if the request contains the named attribute, no matter what the value is.
                "!*", // As a check item, it matches if the request does not contain the named attribute, no matter what the value is.
              ];


$valid_recommendedHelpers = array(
                                    "date", "datetime", "authtype", "framedprotocol", "servicetype",
                                    "kbitspersecond", "bitspersecond", "volumebytes", "mikrotikRateLimit",
                                 );

// Populate the datalist (UX): only types meant to be picked by hand
$datalist_attributeTypes = array(
    "string", "integer", "ipaddr", "ipv6addr", "ipv6prefix",
    "date", "octets", "byte", "short", "signed", "ifid", "abinary",
);

// Validate on save (correctness): full set, including structural/exotic types
$valid_attributeTypes = array_merge($datalist_attributeTypes, array(
    "tlv", "combo-ip", "ipv4prefix", "integer64", "ether",
));

$valid_db_engines = array(
                            "mysql" => "MySQL",
                            "pgsql" => "PostgreSQL",
                            "odbc" => "ODBC",
                            "mssql" => "MsSQL",
                            "mysqli" => "MySQLi",
                            "msql" => "MsQL",
                            "sybase" => "Sybase",
                            "sqlite" => "Sqlite",
                            "oci8" => "Oci8",
                            "ibase" => "ibase",
                            "fbsql" => "fbsql",
                            "informix" => "informix"
                         );

// values taken from an instance of freeradius 3.0.21
$valid_nastypes = array(
                         "livingston", "cisco", "cvx", "juniper", "multitech", "computone", "max40xx",
                         "ascend", "portslave", "tc", "pathras", "pr3000", "pr4000", "patton", "digitro",
                         "usrhiper", "netserver", "versanet", "bay", "cisco_l2tp", "mikrotik", "mikrotik_snmp",
                         "redback", "dot1x", "other"
                       );

// accounting custom-query options list
$acct_custom_query_options_all = array(
                                        "radacctid",
                                        "acctsessionid",
                                        "acctuniqueid",
                                        "username",
                                        "realm",
                                        "nasipaddress",
                                        "nasportid",
                                        "nasporttype",
                                        "acctstarttime",
                                        "acctupdatetime",
                                        "acctstoptime",
                                        "acctinterval",
                                        "acctsessiontime",
                                        "acctauthentic",
                                        "connectinfo_start",
                                        "connectinfo_stop",
                                        "acctinputoctets",
                                        "acctoutputoctets",
                                        "calledstationid",
                                        "callingstationid",
                                        "acctterminatecause",
                                        "servicetype",
                                        "framedprotocol",
                                        "framedipaddress",
                                        "framedipv6address",
                                        "framedipv6prefix",
                                        "framedinterfaceid",
                                        "delegatedipv6prefix",
                                      );

// accounting custom-query options selected by default
$acct_custom_query_options_default = array(
                                            "username", "nasipaddress", "acctstarttime", "acctstoptime",
                                            "acctsessiontime", "acctinputoctets", "acctoutputoctets", "calledstationid",
                                            "callingstationid", "acctterminatecause", "framedipaddress"
                                          );

// billing history query options list
$bill_history_query_options_all = array(
                                            "id" => t('all','ID'),
                                            "username" => t('all','Username'),
                                            "planId" => t('all','PlanId'),

                                            "billAmount" => t('all','BillAmount'),
                                            "billAction" => t('all','BillAction'),
                                            "billPerformer" => t('all','BillPerformer'),
                                            "billReason" => t('all','BillReason'),

                                            "paymentmethod" => t('ContactInfo','PaymentMethod'),
                                            "cash" => t('ContactInfo','Cash'),

                                            "creditcardname" => t('ContactInfo','CreditCardName'),
                                            "creditcardnumber" => t('ContactInfo','CreditCardNumber'),
                                            "creditcardverification" => t('ContactInfo','CreditCardVerificationNumber'),
                                            "creditcardtype" => t('ContactInfo','CreditCardType'),
                                            "creditcardexp" => t('ContactInfo','CreditCardExpiration'),
                                            "coupon" => t('all','Coupon'),
                                            "discount" => t('all','Discount'),
                                            "notes" => t('ContactInfo','Notes'),
                                            "creationdate" => t('all','CreationDate'),
                                            "creationby" => t('all','CreationBy'),
                                            "updatedate" => t('all','UpdateDate'),
                                            "updateby" => t('all','UpdateBy')
                                       );

// billing history query options selected by default
$bill_history_query_options_default = array(
                                                "username",
                                                "planId",
                                                "billAmount",
                                                "billAction",
                                                "billPerformer",
                                                "paymentmethod"
                                           );

$bill_merchant_transactions_options_all = array(
                                                    "id" => t('all','ID'),
                                                    "username" => t('all','Username'),
                                                    "password"  => t('all','Password'),
                                                    "txnId"  => t('all','TxnId'),
                                                    "planName" => t('all','PlanName'),
                                                    "planId"  => t('all','PlanId'),
                                                    "quantity"  => t('all','Quantity'),
                                                    "business_email"  => t('all','ReceiverEmail'),
                                                    "business_id"  => t('all','Business'),
                                                    "payment_tax" => t('all','Tax'),
                                                    "payment_cost"  => t('all','Cost'),
                                                    "payment_fee" => t('all','TransactionFee'),
                                                    "payment_total" => t('all','TotalCost'),
                                                    "payment_currency" => t('all','PaymentCurrency'),
                                                    "first_name" => t('all','FirstName'),
                                                    "last_name" => t('all','LastName'),
                                                    "payer_email" => t('all','PayerEmail'),
                                                    "payer_address_name"  => t('all','AddressRecipient'),
                                                    "payer_address_street"  => t('all','Street'),
                                                    "payer_address_country" => t('all','Country'),
                                                    "payer_address_country_code"  => t('all','CountryCode'),
                                                    "payer_address_city" => t('all','City'),
                                                    "payer_address_state" => t('all','State'),
                                                    "payer_address_zip"  => t('all','Zip'),
                                                    "payment_date" => t('all','PaymentDate'),
                                                    "payment_status" => t('all','PaymentStatus'),
                                                    "payer_status" => t('all','PayerStatus'),
                                                    "payment_address_status" => t('all','PaymentAddressStatus'),
                                                    "vendor_type" => t('all','VendorType')
                                               );

$bill_merchant_transactions_options_default = array(
                                                        "username",
                                                        "planName",
                                                        "payment_fee",
                                                        "payment_total",
                                                        "payment_currency",
                                                        "first_name",
                                                        "last_name",
                                                        "payer_email",
                                                        "payer_address_country",
                                                        "payer_address_city",
                                                        "payer_address_state",
                                                        "payment_date",
                                                        "payment_status",
                                                        "vendor_type"
                                                   );

// validating values

$valid_paymentStatus = array(
                              "Any", "Completed",  "Denied",  "Expired",  "Failed",  "In-Progress",  "Pending",
                              "Processed",  "Refunded",  "Reversed",  "Canceled-Reversal",  "Voided",
                            );
$valid_vendorTypes = array( "Any", "2Checkout", "PayPal" );
$valid_billactions = array( "Any", "Refill Session Time", "Refill Session Traffic" );

$valid_planTypes = array( "Prepaid", "Postpaid", "2Checkout", "PayPal", );
$valid_planRecurringPeriods = array( "Never", "Daily", "Weekly", "Monthly", "Quarterly", "Semi-Yearly", "Yearly", );
$valid_planRecurringBillingSchedules = array( "Fixed", "Anniversary", );
$valid_planCurrencys = [
                        "USD", // United States Dollar
                        "EUR", // Euro
                        "JPY", // Japanese Yen
                        "GBP", // British Pound Sterling
                        "CAD", // Canadian Dollar
                        "AUD", // Australian Dollar
                        "CHF", // Swiss Franc
                        "CNY", // Chinese Yuan
                        "HKD", // Hong Kong Dollar
                        "NZD", // New Zealand Dollar
                        "SEK", // Swedish Krona
                        "KRW", // South Korean Won
                        "SGD", // Singapore Dollar
                        "NOK", // Norwegian Krone
                        "MXN", // Mexican Peso
                        "INR", // Indian Rupee
                        "RUB", // Russian Ruble
                        "ZAR", // South African Rand
                        "TRY", // Turkish Lira
                        "BRL", // Brazilian Real
                        "TWD", // New Taiwan Dollar
                        "DKK", // Danish Krone
                        "PLN", // Polish Zloty
                        "THB", // Thai Baht
                        "IDR", // Indonesian Rupiah
                        "HUF", // Hungarian Forint
                        "CZK", // Czech Koruna
                        "ILS", // Israeli New Shekel
                        "PHP", // Philippine Peso
                        "ARS", // Argentine Peso
                        "CLP", // Chilean Peso
                        "COP", // Colombian Peso
                        "MYR", // Malaysian Ringgit
                        "KES", // Kenyan Shilling
                        "UAH", // Ukrainian Hryvnia
                        "NGN", // Nigerian Naira
                        "EGP", // Egyptian Pound
                        "PKR", // Pakistani Rupee
                        "VND", // Vietnamese Dong
                        "BDT", // Bangladeshi Taka
                        "IQD", // Iraqi Dinar
                        "IRR", // Iranian Rial
                        "QAR", // Qatari Riyal
                        "KWD", // Kuwaiti Dinar
                        "OMR", // Omani Rial
                        "BHD", // Bahraini Dinar
                        "LYD", // Libyan Dinar
                        "AED", // United Arab Emirates Dirham
                        "SAR", // Saudi Riyal
                        "JOD", // Jordanian Dinar
                        "LBP", // Lebanese Pound
                      ];

$valid_planTimeTypes = array( "Accumulative", "Time-To-Finish" );

$valid_timeUnits = array( "second", "minute", "hour", "day", "week", "month", );

// ordered by country code
$operators_valid_languages = array(
                                    "ar" => "Arabic",
                                    "de" => "German",
                                    "en" => "English",
                                    "es_ve" => "Spanish - Venezuelan",
                                    "fr" => "French",
                                    "hu" => "Hungarian",
                                    "it" => "Italian",
                                    "ja" => "Japanese",
                                    "pt_br" => "Portuguese - Brazilian",
                                    "ro" => "Romanian",
                                    "ru" => "Russian",
                                    "tr" => "Turkish",
                                    "zh" => "Chinese - Simplified",
                                    "zh_tw" => "Chinese - Traditional",
                                  );
// users allowed languages
$users_valid_languages = array(
                                    "de" => "Deutsch (German)",
                                    "en" => "English",
                                    "it" => "Italiano (Italian)",
                                    "ro" => "Română (Romanian)",
                                    "ru" => "Русский (Russian)",
                                    "zh_tw" => "繁體中文 (Traditional Chinese)",
                                  );

$valid_message_types = array(
                                 "login", "support", "dashboard",
                              );
