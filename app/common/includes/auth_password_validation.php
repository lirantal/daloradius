<?php
// Input is already trimmed by the portal form handler.
function dalo_valid_new_auth_password(string $value): bool {
    // Keep new credentials literal when parsed by RADIUS, even after storage truncation.
    return $value !== '' && $value !== '0' && !in_array($value[0], ["'", '"', '`'], true);
}
