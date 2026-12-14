<?php
/*
 * Minimal loader for the vendored firebase/php-jwt runtime files.
 * daloRADIUS intentionally vendors this small dependency instead of requiring Composer.
 * CachedKeySet is omitted because it depends on PSR cache/HTTP interfaces.
 */

require_once __DIR__ . '/src/JWTExceptionWithPayloadInterface.php';
require_once __DIR__ . '/src/BeforeValidException.php';
require_once __DIR__ . '/src/ExpiredException.php';
require_once __DIR__ . '/src/SignatureInvalidException.php';
require_once __DIR__ . '/src/Key.php';
require_once __DIR__ . '/src/JWT.php';
require_once __DIR__ . '/src/JWK.php';
