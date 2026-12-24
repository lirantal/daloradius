<?php
// Run with php tests/auth-password-test.php. No database or RADIUS server required.
require_once __DIR__ . '/../app/common/includes/auth_password_validation.php';

$cases = [
    ["'sample", false],
    ['"sample', false],
    ['`sample', false],
    ["middle'quote", true],
    ['middle"quote', true],
    ['middle`quote', true],
    ['ordinary', true],
    ['0', false],
    ['', false],
];

foreach ($cases as $i => [$value, $expected]) {
    if (dalo_valid_new_auth_password($value) !== $expected) {
        throw new RuntimeException("Password validation case $i failed");
    }
}
echo count($cases) . " password validation cases passed\n";
