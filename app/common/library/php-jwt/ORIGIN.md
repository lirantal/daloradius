# php-jwt vendored snapshot

Vendored from: https://github.com/googleapis/php-jwt (formerly `firebase/php-jwt`)
Release: `v7.3.0` (`80013d089d8de1b69c8cf4b495d44c11738d8ef3`)
License: BSD 3-Clause License, copyright Neuman Vong.

Only the runtime `src/` files are included, unmodified. `CachedKeySet.php` is
omitted because it requires PSR cache and HTTP client interfaces; daloRADIUS
fetches the JWK Set itself in `app/operators/library/operator_oidc.php`.
Tests, CI, Composer, and documentation files are intentionally omitted.

Used by the operator OpenID Connect provider to verify ID token signatures
(RS256/RS384/RS512/ES256/ES384, and EdDSA when enabled in the configuration)
and the `exp`, `nbf`, and `iat` claims.
