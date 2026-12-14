#!/usr/bin/env bash
# Regression tests for the Docker init.sh validation of OIDC security lists
# (DALORADIUS_OIDC_ALLOWED_ALGS, _ALLOWED_GROUPS, _REQUIRED_ACR, _REQUIRED_AMR).
#
# The functions under test are extracted from init.sh itself, so the test
# always exercises the shipped code. Requires bash and the php CLI.
#
#   contrib/tests/operator-sso-oidc-init-test.sh

set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
INIT_SH="$ROOT/init.sh"
WORK="$(mktemp -d)"
trap 'rm -rf "$WORK"' EXIT

extract_function() {
    sed -n "/^function $1 {/,/^}/p" "$INIT_SH"
}

FUNCTIONS="$WORK/functions.sh"
extract_function escape_sed_replacement > "$FUNCTIONS"
extract_function php_config_set_string_list >> "$FUNCTIONS"
grep -q '^function php_config_set_string_list {' "$FUNCTIONS" || {
    echo "php_config_set_string_list not found in init.sh" >&2
    exit 1
}

KEY="CONFIG_OPERATOR_AUTH_OIDC_REQUIRED_ACR"
PASS=0
FAIL=0

# Runs the init.sh function in a subshell with init.sh's shell options, on a
# fresh configuration line. Prints the resulting PHP literal, or fails.
run_case() {
    local json="$1"
    local conf="$WORK/daloradius.conf.php"
    printf '%s\n' "<?php" "\$configValues['$KEY'] = array('sentinel');" > "$conf"
    (
        set -euo pipefail
        DALORADIUS_CONF_PATH="$conf"
        # shellcheck source=/dev/null
        . "$FUNCTIONS"
        php_config_set_string_list "$KEY" "$json"
    ) 2>/dev/null || return 1
    php -r 'include $argv[1]; echo json_encode($configValues[$argv[2]]);' "$conf" "$KEY"
}

expect_accept() {
    local json="$1" expected="$2" actual
    if actual="$(run_case "$json")" && [[ "$actual" == "$expected" ]]; then
        PASS=$((PASS + 1))
        echo "ok   accept $json -> $actual"
    else
        FAIL=$((FAIL + 1))
        echo "FAIL accept $json: expected $expected, got ${actual:-<rejected>}"
    fi
}

expect_reject() {
    local json="$1" actual
    if actual="$(run_case "$json")"; then
        FAIL=$((FAIL + 1))
        echo "FAIL reject $json: accepted as $actual"
    else
        PASS=$((PASS + 1))
        echo "ok   reject $json"
    fi
}

expect_accept '[]' '[]'
expect_accept '["2"]' '["2"]'
expect_accept '[2]' '["2"]'
expect_accept '["mfa","otp"]' '["mfa","otp"]'
expect_accept '[" mfa "]' '["mfa"]'
expect_accept '["RS256","ES256"]' '["RS256","ES256"]'

# A JSON object is not a list, even an empty one or one with numeric keys.
expect_reject '{}'
expect_reject '{"0":"2"}'
expect_reject '{"test":2}'
expect_reject '[{}]'
expect_reject '[true]'
expect_reject '[false]'
expect_reject '[null]'
expect_reject '[""]'
expect_reject '[" "]'
expect_reject '[2.5]'
expect_reject '[["x"]]'
expect_reject '"mfa"'
expect_reject '2'
expect_reject 'null'
expect_reject 'nope'
expect_reject ''

echo
echo "$PASS passed, $FAIL failed"
[[ "$FAIL" -eq 0 ]]
