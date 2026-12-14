# Operator single sign-on (OpenID Connect)

This guide explains how to let operators sign in to the **daloRADIUS operators
portal** through an OpenID Connect (OIDC) identity provider such as Keycloak,
Microsoft Entra ID, or AD FS.

SSO is optional and disabled by default. Local, LDAP, and SSO operators can
coexist, and daloRADIUS never falls back automatically from one provider to
another.

For username and password authentication against a directory, see
[`operator-ldap.md`](operator-ldap.md).

The provider authenticates the person; daloRADIUS still decides what the
operator may do. An SSO operator has a local daloRADIUS record for:

- ACLs and locations;
- optional TOTP MFA and recovery codes;
- sessions, login history, and auditing.

Keep at least one tested local administrator account for recovery.

## How it works

1. The operator clicks **Sign in with SSO** on the login page.
2. daloRADIUS redirects the browser to the provider (authorization code flow
   with PKCE).
3. The provider authenticates the operator and redirects back to
   `sso-callback.php`.
4. daloRADIUS exchanges the code for an ID token, validates it, and signs in
   the operator whose **External ID** equals the token's `sub` claim. The
   daloRADIUS TOTP prompt follows if MFA is enabled for that operator.

daloRADIUS enforces:

- PKCE `S256`, a single-use `state` valid for 10 minutes, and a `nonce`;
- the same issuer in the configuration, the discovery document, the `iss`
  response parameter (RFC 9207), and the ID token;
- an ID token signed by a key from the provider JWK Set with an asymmetric
  algorithm (`none` and HMAC are always rejected);
- `aud`, `azp`, `exp`, `iat`, and `nbf` checks with a bounded clock skew;
- optional group, `acr`, and `amr` requirements;
- HTTPS with certificate verification for every provider URL.

Signatures are verified with the vendored
[firebase/php-jwt](https://github.com/googleapis/php-jwt) library
(`app/common/library/php-jwt`, BSD-3-Clause).

## Requirements

- PHP `curl` and `openssl` extensions in the web runtime;
- HTTPS for the operators portal in production;
- network access from daloRADIUS to the provider;
- the operator columns from the LDAP migration
  (`contrib/db/migrations/2026-09-operator-ldap.sql`). Fresh installations and
  installations upgraded with the [migration runner](upgrade.md) already have
  them; SSO needs no other schema change.

A CLI check is useful, although Apache or PHP-FPM may load a different PHP
configuration:

```bash
for ext in curl openssl; do php -m | grep -qix "$ext" || echo "missing: $ext"; done
```

The command prints nothing when both extensions are loaded.

## Registering daloRADIUS at the provider

Create one confidential web application:

| Setting | Value |
| --- | --- |
| Flow | Authorization code only. Disable implicit and password grants. |
| Redirect URI | `https://<operators host>/sso-callback.php`, identical to `CONFIG_OPERATOR_AUTH_OIDC_REDIRECT_URI`. |
| Client authentication | Client secret. |
| PKCE | `S256`; require it if the provider allows. |
| Scopes | `openid`; `profile email` are optional. |
| Post-logout redirect URI | `https://<operators host>/login.php`, only for single logout. |
| Groups claim | Only when `CONFIG_OPERATOR_AUTH_OIDC_ALLOWED_GROUPS` is used. |

daloRADIUS never derives the redirect URI from the request: behind a reverse
proxy, configure the public URL.

## Configuration reference

Native installations configure SSO in:

```text
app/common/includes/daloradius.conf.php
```

Docker deployments use the corresponding environment variables.

| PHP key | Docker variable | Default / description |
| --- | --- | --- |
| `CONFIG_OPERATOR_AUTH_OIDC_ENABLED` | `DALORADIUS_OPERATOR_AUTH_OIDC_ENABLED` | `false`; enables SSO. |
| `CONFIG_OPERATOR_AUTH_DEFAULT` | `DALORADIUS_OPERATOR_AUTH_DEFAULT` | `local`; `oidc` makes SSO the primary login button. |
| `CONFIG_OPERATOR_AUTH_OIDC_ISSUER` | `DALORADIUS_OIDC_ISSUER` | Issuer URL, exactly as in the provider discovery document. |
| `CONFIG_OPERATOR_AUTH_OIDC_CLIENT_ID` | `DALORADIUS_OIDC_CLIENT_ID` | Client ID. |
| `CONFIG_OPERATOR_AUTH_OIDC_CLIENT_SECRET` | `DALORADIUS_OIDC_CLIENT_SECRET` | Client secret. A non-empty environment value overrides the PHP value. |
| `CONFIG_OPERATOR_AUTH_OIDC_TOKEN_AUTH_METHOD` | `DALORADIUS_OIDC_TOKEN_AUTH_METHOD` | `client_secret_basic`, `client_secret_post`, or `none` (public client). |
| `CONFIG_OPERATOR_AUTH_OIDC_REDIRECT_URI` | `DALORADIUS_OIDC_REDIRECT_URI` | Public URL of `sso-callback.php`. |
| `CONFIG_OPERATOR_AUTH_OIDC_SCOPES` | `DALORADIUS_OIDC_SCOPES` | `openid profile email`; `openid` is always added. |
| `CONFIG_OPERATOR_AUTH_OIDC_ALLOWED_ALGS` | `DALORADIUS_OIDC_ALLOWED_ALGS` | `RS256`, `RS384`, `RS512`, `ES256`, `ES384`; `EdDSA` is also supported. |
| `CONFIG_OPERATOR_AUTH_OIDC_ALLOWED_GROUPS` | `DALORADIUS_OIDC_ALLOWED_GROUPS` | Optional; the groups claim must contain one of them (exact match). |
| `CONFIG_OPERATOR_AUTH_OIDC_GROUPS_CLAIM` | `DALORADIUS_OIDC_GROUPS_CLAIM` | `groups`; a claim name or a dotted path such as `realm_access.roles`. |
| `CONFIG_OPERATOR_AUTH_OIDC_REQUIRED_ACR` | `DALORADIUS_OIDC_REQUIRED_ACR` | Optional; sent as `acr_values`, and the ID token `acr` must be one of them. |
| `CONFIG_OPERATOR_AUTH_OIDC_REQUIRED_AMR` | `DALORADIUS_OIDC_REQUIRED_AMR` | Optional; the ID token `amr` must contain one of them, e.g. `mfa`. |
| `CONFIG_OPERATOR_AUTH_OIDC_PROMPT` | `DALORADIUS_OIDC_PROMPT` | Optional: `login`, `select_account`, `consent`, or `none`; space-separated values are allowed, but `none` must be alone. |
| `CONFIG_OPERATOR_AUTH_OIDC_TLS_VERIFY` | `DALORADIUS_OIDC_TLS_VERIFY` | `true`; validates the provider certificate. |
| `CONFIG_OPERATOR_AUTH_OIDC_TLS_CA_FILE` | `DALORADIUS_OIDC_TLS_CA_FILE` | Optional CA file path visible to PHP, for a private CA. |
| `CONFIG_OPERATOR_AUTH_OIDC_TIMEOUT` | `DALORADIUS_OIDC_TIMEOUT` | `5`; request timeout, clamped to 1–30 seconds. |
| `CONFIG_OPERATOR_AUTH_OIDC_CLOCK_SKEW` | `DALORADIUS_OIDC_CLOCK_SKEW` | `60`; tolerated clock difference, clamped to 0–300 seconds. |
| `CONFIG_OPERATOR_AUTH_OIDC_ALLOW_INSECURE_HTTP` | `DALORADIUS_OIDC_ALLOW_INSECURE_HTTP` | `false`; allows `http://` URLs. Test environments only. |
| `CONFIG_OPERATOR_AUTH_OIDC_BUTTON_LABEL` | `DALORADIUS_OIDC_BUTTON_LABEL` | Optional button text, e.g. `Sign in with Contoso`. |
| `CONFIG_OPERATOR_AUTH_OIDC_LOGOUT_AT_IDP` | `DALORADIUS_OIDC_LOGOUT_AT_IDP` | `false`; logout also ends the provider session. |
| `CONFIG_OPERATOR_AUTH_OIDC_POST_LOGOUT_REDIRECT_URI` | `DALORADIUS_OIDC_POST_LOGOUT_REDIRECT_URI` | Optional page the provider returns to after logout. |

Algorithm, group, ACR, and AMR lists are PHP arrays, or single-line JSON
arrays in Docker such as `["mfa"]`. Entries are non-empty strings; integers
such as `2` are accepted as strings. `[]` disables a restriction. Any other
value, including a JSON object such as `{}`, is rejected so that a restriction
is never silently dropped: the Docker container does not start, and a native
installation refuses SSO logins with `oidc_configuration_invalid`.

## Keycloak example

Create a confidential client `daloradius` with **Client authentication** on,
**Standard flow** only, the redirect URI, and **PKCE Method** `S256`
(*Advanced* tab). For group restrictions, add a **Group Membership** mapper
with claim name `groups`, *Full group path* on, and *Add to ID token* on.

```php
$configValues['CONFIG_OPERATOR_AUTH_LOCAL_ENABLED'] = true;
$configValues['CONFIG_OPERATOR_AUTH_OIDC_ENABLED'] = true;
$configValues['CONFIG_OPERATOR_AUTH_DEFAULT'] = 'oidc';

$configValues['CONFIG_OPERATOR_AUTH_OIDC_ISSUER'] =
    'https://sso.example.org/realms/corporate';
$configValues['CONFIG_OPERATOR_AUTH_OIDC_CLIENT_ID'] = 'daloradius';
$configValues['CONFIG_OPERATOR_AUTH_OIDC_CLIENT_SECRET'] = '';
$configValues['CONFIG_OPERATOR_AUTH_OIDC_REDIRECT_URI'] =
    'https://radius-admin.example.org/sso-callback.php';

$configValues['CONFIG_OPERATOR_AUTH_OIDC_ALLOWED_GROUPS'] = array(
    '/daloradius-operators',
);
$configValues['CONFIG_OPERATOR_AUTH_OIDC_BUTTON_LABEL'] = 'Sign in with Corporate SSO';
```

The Keycloak `sub` is the user ID shown in **Users > (user) > Details**. To use
realm roles instead of groups, set the groups claim to `realm_access.roles`.
To require MFA, configure a step-up flow with an ACR level such as `2` and set
`CONFIG_OPERATOR_AUTH_OIDC_REQUIRED_ACR` to `array('2')` (`["2"]` in Docker).

## Microsoft Entra ID example

Register a single-tenant application with a **Web** redirect URI and a client
secret. For group restrictions, add the `groups` optional claim to the ID
token; Entra ID sends group **object IDs**, not names.

```php
$configValues['CONFIG_OPERATOR_AUTH_OIDC_ENABLED'] = true;
$configValues['CONFIG_OPERATOR_AUTH_OIDC_ISSUER'] =
    'https://login.microsoftonline.com/00000000-0000-0000-0000-000000000000/v2.0';
$configValues['CONFIG_OPERATOR_AUTH_OIDC_CLIENT_ID'] =
    '11111111-1111-1111-1111-111111111111';
$configValues['CONFIG_OPERATOR_AUTH_OIDC_TOKEN_AUTH_METHOD'] = 'client_secret_post';
$configValues['CONFIG_OPERATOR_AUTH_OIDC_REDIRECT_URI'] =
    'https://radius-admin.example.org/sso-callback.php';
$configValues['CONFIG_OPERATOR_AUTH_OIDC_ALLOWED_GROUPS'] = array(
    '22222222-2222-2222-2222-222222222222',
);
$configValues['CONFIG_OPERATOR_AUTH_OIDC_REQUIRED_AMR'] = array('mfa');
$configValues['CONFIG_OPERATOR_AUTH_OIDC_BUTTON_LABEL'] = 'Sign in with Microsoft';
```

Use the tenant ID in the issuer, not `common` or `organizations`, and enforce
MFA with a Conditional Access policy. Entra ID issues a per-application `sub`
that differs from the user object ID: copy it from the login page after a
first attempt (see [Creating an SSO operator](#creating-an-sso-operator)).

## AD FS example

On AD FS 2016 or later, create an **Application Group** with a *Server
application* (redirect URI and secret) and a *Web API* granting `openid`. Emit
groups through an issuance transform rule if group restrictions are needed.

```php
$configValues['CONFIG_OPERATOR_AUTH_OIDC_ENABLED'] = true;
$configValues['CONFIG_OPERATOR_AUTH_OIDC_ISSUER'] = 'https://adfs.example.org/adfs';
$configValues['CONFIG_OPERATOR_AUTH_OIDC_CLIENT_ID'] =
    '33333333-3333-3333-3333-333333333333';
$configValues['CONFIG_OPERATOR_AUTH_OIDC_REDIRECT_URI'] =
    'https://radius-admin.example.org/sso-callback.php';
```

Copy the issuer from
`https://adfs.example.org/adfs/.well-known/openid-configuration`.

## Docker Compose

Copy the example environment file and restrict access to it:

```bash
cp .env.example .env
chmod 600 .env
```

Example settings:

```dotenv
DALORADIUS_OPERATOR_AUTH_LOCAL_ENABLED=true
DALORADIUS_OPERATOR_AUTH_OIDC_ENABLED=true
DALORADIUS_OPERATOR_AUTH_DEFAULT=oidc

DALORADIUS_OIDC_ISSUER=https://sso.example.org/realms/corporate
DALORADIUS_OIDC_CLIENT_ID=daloradius
DALORADIUS_OIDC_CLIENT_SECRET=CHANGE_ME_OIDC_CLIENT_SECRET
DALORADIUS_OIDC_REDIRECT_URI=https://radius-admin.example.org/sso-callback.php

DALORADIUS_OIDC_ALLOWED_GROUPS=["/daloradius-operators"]
DALORADIUS_OIDC_REQUIRED_AMR=[]
DALORADIUS_OIDC_BUTTON_LABEL=Sign in with Corporate SSO
```

The client secret is read from the environment at login time and is never
written to `daloradius.conf.php`.

### Mounting a private CA

Add a read-only mount to `radius-web` and set `DALORADIUS_OIDC_TLS_CA_FILE` to
the container path:

```yaml
services:
  radius-web:
    volumes:
      - ./certs/corporate-ca.crt:/etc/ssl/certs/corporate-ca.crt:ro
```

Apply changes by recreating the web container:

```bash
docker compose config --quiet
docker compose up -d --build --force-recreate radius-web
```

A simple `docker compose restart` does not reload values changed in `.env`.
Existing containers receive the new SSO keys in `daloradius.conf.php` on the
next start.

The default Compose file publishes the operators portal over plain HTTP on
`127.0.0.1:8000`: put a TLS-terminating reverse proxy in front of it.

## Debian

Install the curl extension and CA tools:

```bash
sudo apt update
sudo apt install php-curl ca-certificates
```

For a private CA:

```bash
sudo install -m 0644 corporate-ca.crt \
  /usr/local/share/ca-certificates/corporate-ca.crt
sudo update-ca-certificates
```

Put the non-secret configuration in `daloradius.conf.php`. Store the client
secret in `/etc/daloradius/operator-sso.env`:

```dotenv
DALORADIUS_OIDC_CLIENT_SECRET=CHANGE_ME_OIDC_CLIENT_SECRET
```

Protect the file:

```bash
sudo chown root:root /etc/daloradius/operator-sso.env
sudo chmod 600 /etc/daloradius/operator-sso.env
```

Add an Apache systemd drop-in with `sudo systemctl edit apache2` (an existing
LDAP drop-in can list both files):

```ini
[Service]
EnvironmentFile=/etc/daloradius/operator-sso.env
```

Then restart Apache:

```bash
sudo systemctl daemon-reload
sudo systemctl restart apache2
```

If PHP-FPM is used, supply the variable through its service or pool environment
and restart the matching `php*-fpm` service.

## AlmaLinux

Install the curl extension and CA tools:

```bash
sudo dnf install php-curl ca-certificates
```

For a private CA:

```bash
sudo install -m 0644 corporate-ca.crt \
  /etc/pki/ca-trust/source/anchors/corporate-ca.crt
sudo update-ca-trust
```

Create `/etc/daloradius/operator-sso.env` as in the Debian section, owned by
`root:root` with mode `0600`. Add an HTTPD systemd drop-in with
`sudo systemctl edit httpd`:

```ini
[Service]
EnvironmentFile=/etc/daloradius/operator-sso.env
```

Allow the web service to contact the provider when SELinux is enforcing, then
restart HTTPD:

```bash
sudo setsebool -P httpd_can_network_connect 1
sudo systemctl daemon-reload
sudo systemctl restart httpd
```

Configure and restart PHP-FPM as well when the installation uses it.

## Creating an SSO operator

An SSO operator is identified **only** by the provider's `sub` claim, which is
stable and never reassigned. Mutable claims such as `email` or
`preferred_username` are never used, because they can be renamed or recycled.
An administrator must therefore enter the `sub` before the first login; unlike
LDAP, there is no automatic first-login linking.

1. Obtain the person's `sub`: from the provider's admin console, or by letting
   them click **Sign in with SSO** once. When no operator matches, the login
   page shows the `sub` once so they can pass it on (not for users rejected by
   the group restriction).
2. Sign in with a local administrator.
3. Open **Config > Operators > New Operator**.
4. Enter a daloRADIUS username (shown in logs and audit fields).
5. Select **OpenID Connect (SSO)** as the authentication source.
6. Enter the `sub` in **External ID**.
7. Assign the required ACLs and location.
8. Save, then test in a separate private browser session with **Sign in with
   SSO**.

The local password is disabled for SSO operators; converting one to **Local**
requires a new password.

The `sub` is specific to the issuer, and for some providers (Entra ID) to the
application: changing the issuer or recreating the application requires
updating the External ID of every SSO operator.

To prevent future logins, disable the account at the provider, or change the
operator's authentication source, External ID, or delete it. Sessions already
open in daloRADIUS remain valid until logout or expiration.

## Multi-factor authentication

**Recommended:** enforce MFA at the identity provider, and have daloRADIUS
check that it happened.

- One provider policy covers every application and can offer
  phishing-resistant methods such as FIDO2/WebAuthn.
- Set `CONFIG_OPERATOR_AUTH_OIDC_REQUIRED_AMR` (e.g. `mfa`) or
  `CONFIG_OPERATOR_AUTH_OIDC_REQUIRED_ACR` so that a provider policy change
  cannot silently downgrade operator logins to password-only. Check with a
  test login which values your provider sends.
- Avoid also enrolling daloRADIUS TOTP for SSO operators: it adds a second
  prompt and a second secret. If enrolled, it is still enforced after SSO.
- Keep TOTP enabled on the local recovery administrator.

## Login page and logout

When SSO is enabled, the login page shows a **Sign in with SSO** button next
to the username and password form. It becomes the primary action when
`CONFIG_OPERATOR_AUTH_DEFAULT` is `oidc` or when local and LDAP logins are
disabled. The location selector applies to SSO as well.

**Log out** always ends the daloRADIUS session. With
`CONFIG_OPERATOR_AUTH_OIDC_LOGOUT_AT_IDP` enabled, it also ends the provider
session if the provider publishes an `end_session_endpoint`, then returns to
`CONFIG_OPERATOR_AUTH_OIDC_POST_LOGOUT_REDIRECT_URI`, which must be registered
at the provider. Only the **Log out** button of the menu, which carries a
session token, ends the provider session: opening `logout.php` directly, for
example from another site, ends the daloRADIUS session only.

## Access logs

The provider returns the authorization code and `state` in the query string of
`sso-callback.php`. They must stay out of access logs, especially logs shipped
to a central collector.

The Apache virtual hosts shipped with daloRADIUS (Docker image,
`setup/install.sh`, and the Debian, AlmaLinux, and SSL guides) log the callback
without its query string. **Apply the same change to an operators virtual host
created by an older release:**

```apache
SetEnvIf Request_URI "/sso-callback\.php$" dalo_oidc_callback
LogFormat "%h %l %u %t \"%m %U %H\" %>s %O \"%{Referer}i\" \"%{User-Agent}i\"" dalo_combined_noquery
CustomLog ${APACHE_LOG_DIR}/daloradius/operators/access.log combined env=!dalo_oidc_callback
CustomLog ${APACHE_LOG_DIR}/daloradius/operators/access.log dalo_combined_noquery env=dalo_oidc_callback
```

This matches the Debian `combined` format. On AlmaLinux, whose `combined`
format uses `%b`, replace `%O` with `%b` and use the log path from the
AlmaLinux guide.

A reverse proxy also logs the request line: with nginx, log `$uri` instead of
`$request` for the callback; with HAProxy, capture `path` instead of the full
request.

## Verification and troubleshooting

Test all of the following before production use:

- successful SSO login of a linked operator;
- rejection of an unlinked user and of a user outside the allowed groups;
- MFA enforcement;
- local recovery login while the provider is unavailable;
- TOTP and recovery codes for SSO operators with MFA enrolled;
- single logout, if enabled.

The browser intentionally displays a generic error. The web server error log
records the reason as
`Operator authentication failure: source=oidc reason=<reason>`:

| Reason | Cause and fix |
| --- | --- |
| `provider_not_enabled` | `CONFIG_OPERATOR_AUTH_OIDC_ENABLED` is false. |
| `oidc_configuration_invalid` | A required setting is missing, a list is invalid, or a provider URL is not `https://`. |
| `oidc_client_secret_missing` | No client secret reaches PHP; check `DALORADIUS_OIDC_CLIENT_SECRET`. |
| `oidc_curl_unavailable` | The PHP `curl` extension is not loaded by the web server. |
| `oidc_start_csrf_invalid` | The SSO start was not submitted from a fresh login page; reload it. |
| `oidc_discovery_failed`, `oidc_http_failed`, `oidc_http_response_too_large`, `oidc_jwks_failed` | The provider is unreachable or answered with an error or more than 1 MiB: check DNS, firewall, SELinux, TLS trust, and the issuer URL. |
| `oidc_discovery_issuer_mismatch` | The configured issuer differs from the discovery document, often by a trailing slash or `v2.0` suffix. |
| `oidc_discovery_invalid`, `oidc_jwks_invalid`, `oidc_signing_key_invalid` | The provider metadata or keys are incomplete or not HTTPS. |
| `oidc_state_invalid` | The callback does not match a login started in this browser within 10 minutes (expired, replayed, or another browser). |
| `oidc_idp_error` | The provider returned an error (user cancelled, client misconfigured); see the provider log. |
| `oidc_code_missing` | The callback has neither a code nor an error. |
| `oidc_token_request_failed` | Code exchange refused: wrong secret or authentication method, or redirect URI not registered exactly. |
| `oidc_token_response_invalid`, `oidc_id_token_missing`, `oidc_id_token_malformed`, `oidc_id_token_invalid` | The provider did not return a usable ID token. |
| `oidc_issuer_mismatch`, `oidc_issuer_missing` | The response or ID token comes from another issuer. |
| `oidc_signature_invalid`, `oidc_signing_key_not_found`, `oidc_alg_not_allowed` | The ID token is not signed by a provider key with an allowed algorithm. |
| `oidc_id_token_expired`, `oidc_id_token_not_yet_valid` | Server clock difference: synchronize time with NTP. |
| `oidc_audience_mismatch`, `oidc_azp_mismatch` | The ID token was issued for another client. |
| `oidc_nonce_mismatch` | Replayed or mixed-up ID token. |
| `oidc_subject_invalid` | The `sub` is missing, longer than 255 bytes, or contains control characters. |
| `oidc_group_not_allowed` | The groups claim is missing or contains no allowed group; check the provider mapper. |
| `oidc_acr_not_satisfied`, `oidc_amr_not_satisfied` | The provider did not report the required MFA or assurance level. |
| `oidc_operator_not_linked` | No SSO operator has this `sub`; the `sub` is logged with the reason. |
| `operator_identity_changed` | The operator was modified during login; retry. |

Common checks:

- **No SSO button:** SSO is disabled, or the Docker container was not
  recreated after editing `.env`.
- **"Invalid redirect URI" at the provider:** the registered URI and
  `CONFIG_OPERATOR_AUTH_OIDC_REDIRECT_URI` must match exactly, including
  scheme, port, and path.
- **Back on the login page after the provider:** the session cookie was lost;
  the redirect URI must use the same host name as the login page.

Never log or share client secrets, authorization codes, ID tokens, TOTP
values, or recovery codes. Apply login rate limiting at the reverse proxy or
WAF and retain a tested local administrator account for recovery.
