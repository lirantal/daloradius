# Operator single sign-on (OpenID Connect)

This guide explains how to let operators sign in to the **daloRADIUS operators
portal** through an OpenID Connect (OIDC) identity provider such as Keycloak,
Microsoft Entra ID, AD FS, Authentik, or any other certified OpenID Provider.

SSO is optional and disabled by default. Local, LDAP, and SSO operators can
coexist, and daloRADIUS never falls back automatically from one provider to
another.

An SSO operator still has a local daloRADIUS record for:

- ACLs and locations;
- optional TOTP MFA and recovery codes;
- sessions, login history, and auditing.

The identity provider authenticates the person; daloRADIUS still decides what
the operator may do. Keep at least one tested local administrator account for
recovery.

## How it works

daloRADIUS acts as a confidential OIDC client using the authorization code
flow:

1. The operator clicks **Sign in with SSO** on the login page.
2. `sso-start.php` reads the provider metadata from
   `<issuer>/.well-known/openid-configuration` and redirects the browser to the
   provider with a fresh `state`, `nonce`, and PKCE (`S256`) challenge.
3. The operator authenticates at the provider, which redirects back to
   `sso-callback.php` with an authorization code.
4. daloRADIUS exchanges the code for an ID token over a direct TLS connection
   and validates it.
5. The operator record whose **External ID** equals the token's `sub` claim is
   signed in, followed by the daloRADIUS TOTP prompt when MFA is enabled for
   that operator.

The implementation enforces:

- an exact match between the configured issuer, the discovery document, the
  `iss` authorization response parameter (RFC 9207), and the ID token `iss`;
- PKCE `S256`, single-use `state` values that expire after 10 minutes, and a
  `nonce` bound to the browser session;
- ID token signatures from the provider JWK Set, restricted to asymmetric
  algorithms (`RS256`, `RS384`, `RS512`, `ES256`, `ES384` by default); `none`,
  HMAC, and symmetric keys are always rejected;
- `aud`, `azp`, `exp`, `iat`, and `nbf` validation with a bounded clock skew;
- optional group, `acr`, and `amr` requirements;
- HTTPS for every provider URL, with certificate verification enabled.

ID token signatures are verified with the vendored
[firebase/php-jwt](https://github.com/googleapis/php-jwt) library
(`app/common/library/php-jwt`, BSD-3-Clause).

## Identity binding

An SSO operator is identified **only** by the provider's `sub` (subject)
claim, which OIDC guarantees to be stable and never reassigned within an
issuer. Mutable claims such as `email`, `preferred_username`, or `upn` are
never used to find or link an operator, because they can be renamed,
recycled, or, with some providers, edited by the user.

This is why the **External ID** is mandatory for SSO operators and must be set
by an administrator before the first login. There is no automatic first-login
linking as there is for LDAP.

When a person authenticates successfully at the provider but no operator has
their subject, the login page shows that subject once so they can hand it to
an administrator. Users rejected by the group restriction are not shown it.

Subjects are scoped to the issuer and, for some providers, to the client
application (Microsoft Entra ID issues a different `sub` per application).
Changing the issuer or recreating the client application therefore requires
updating the External ID of every SSO operator.

## Requirements

- PHP `curl` and `openssl` extensions in the web runtime (included in the
  Docker image and in the Debian and AlmaLinux installation guides);
- HTTPS for the operators portal in production, because the redirect URI
  carries the authorization code;
- network access from daloRADIUS to the provider's discovery, token, and JWK
  Set endpoints;
- the operator `auth_source` / `external_id` columns from the operator LDAP
  migration (`contrib/db/migrations/2026-09-operator-ldap.sql`). Fresh
  installations and installations upgraded with the
  [migration runner](upgrade.md) already have them; SSO needs no further
  schema change.

A CLI check is useful, although Apache or PHP-FPM may load a different PHP
configuration:

```bash
php -m | grep -Ei '^(curl|openssl)$'
```

## Registering daloRADIUS at the provider

Create one confidential web client (also called a "web application" or
"server application") with these settings:

| Setting | Value |
| --- | --- |
| Grant / flow | Authorization code (standard flow). Disable implicit and password grants. |
| Redirect URI | `https://<operators host>/sso-callback.php`, exactly as configured in `CONFIG_OPERATOR_AUTH_OIDC_REDIRECT_URI`. |
| Client authentication | Client secret (`client_secret_basic` or `client_secret_post`). |
| PKCE | `S256` (daloRADIUS always sends it; require it when the provider allows). |
| Scopes | `openid` plus `profile email` (optional, for display only). |
| Post-logout redirect URI | `https://<operators host>/login.php`, only if single logout is enabled. |
| Groups in ID token | Optional; required only when `CONFIG_OPERATOR_AUTH_OIDC_ALLOWED_GROUPS` is used. |

The redirect URI is configured explicitly: daloRADIUS never derives it from
the request `Host` header. Behind a reverse proxy, use the public URL.

## Configuration reference

Native installations configure SSO in:

```text
app/common/includes/daloradius.conf.php
```

Docker deployments use the corresponding environment variables.

| PHP key | Docker variable | Default / description |
| --- | --- | --- |
| `CONFIG_OPERATOR_AUTH_OIDC_ENABLED` | `DALORADIUS_OPERATOR_AUTH_OIDC_ENABLED` | `false`; shows the SSO button and enables the SSO endpoints. |
| `CONFIG_OPERATOR_AUTH_DEFAULT` | `DALORADIUS_OPERATOR_AUTH_DEFAULT` | `local`; `oidc` makes SSO the primary button on the login page. |
| `CONFIG_OPERATOR_AUTH_OIDC_ISSUER` | `DALORADIUS_OIDC_ISSUER` | Issuer URL, exactly as published in the discovery document (no trailing slash unless the provider uses one). |
| `CONFIG_OPERATOR_AUTH_OIDC_CLIENT_ID` | `DALORADIUS_OIDC_CLIENT_ID` | Client ID registered at the provider. |
| `CONFIG_OPERATOR_AUTH_OIDC_CLIENT_SECRET` | `DALORADIUS_OIDC_CLIENT_SECRET` | Client secret. A non-empty environment value overrides the PHP value and is never written to the PHP config by Docker. |
| `CONFIG_OPERATOR_AUTH_OIDC_TOKEN_AUTH_METHOD` | `DALORADIUS_OIDC_TOKEN_AUTH_METHOD` | `client_secret_basic`; or `client_secret_post`, or `none` for a PKCE-only public client. |
| `CONFIG_OPERATOR_AUTH_OIDC_REDIRECT_URI` | `DALORADIUS_OIDC_REDIRECT_URI` | Public URL of `sso-callback.php`. |
| `CONFIG_OPERATOR_AUTH_OIDC_SCOPES` | `DALORADIUS_OIDC_SCOPES` | `openid profile email`; `openid` is always added. |
| `CONFIG_OPERATOR_AUTH_OIDC_ALLOWED_ALGS` | `DALORADIUS_OIDC_ALLOWED_ALGS` | `RS256 RS384 RS512 ES256 ES384`; ID token algorithms accepted. `EdDSA` is also supported. Docker uses a JSON array. |
| `CONFIG_OPERATOR_AUTH_OIDC_ALLOWED_GROUPS` | `DALORADIUS_OIDC_ALLOWED_GROUPS` | Optional; at least one value must appear in the groups claim. Exact, case-sensitive match. Docker uses a JSON array. |
| `CONFIG_OPERATOR_AUTH_OIDC_GROUPS_CLAIM` | `DALORADIUS_OIDC_GROUPS_CLAIM` | `groups`; a claim name or a dotted path such as `realm_access.roles`. |
| `CONFIG_OPERATOR_AUTH_OIDC_REQUIRED_ACR` | `DALORADIUS_OIDC_REQUIRED_ACR` | Optional; sent as `acr_values`, and the ID token `acr` must be one of them. Docker uses a JSON array. |
| `CONFIG_OPERATOR_AUTH_OIDC_REQUIRED_AMR` | `DALORADIUS_OIDC_REQUIRED_AMR` | Optional; at least one value must appear in the ID token `amr` claim, e.g. `mfa`. Docker uses a JSON array. |
| `CONFIG_OPERATOR_AUTH_OIDC_PROMPT` | `DALORADIUS_OIDC_PROMPT` | Optional `prompt`: `login`, `select_account`, `consent`, or `none`. |
| `CONFIG_OPERATOR_AUTH_OIDC_TLS_VERIFY` | `DALORADIUS_OIDC_TLS_VERIFY` | `true`; validates the provider certificate. |
| `CONFIG_OPERATOR_AUTH_OIDC_TLS_CA_FILE` | `DALORADIUS_OIDC_TLS_CA_FILE` | Optional CA bundle path visible to PHP, for a private CA. |
| `CONFIG_OPERATOR_AUTH_OIDC_TIMEOUT` | `DALORADIUS_OIDC_TIMEOUT` | `5`; per-request timeout, clamped to 1–30 seconds. |
| `CONFIG_OPERATOR_AUTH_OIDC_CLOCK_SKEW` | `DALORADIUS_OIDC_CLOCK_SKEW` | `60`; tolerated clock difference in seconds, clamped to 0–300. |
| `CONFIG_OPERATOR_AUTH_OIDC_ALLOW_INSECURE_HTTP` | `DALORADIUS_OIDC_ALLOW_INSECURE_HTTP` | `false`; permits `http://` provider and redirect URLs. Test environments only. |
| `CONFIG_OPERATOR_AUTH_OIDC_BUTTON_LABEL` | `DALORADIUS_OIDC_BUTTON_LABEL` | Optional button text, e.g. `Sign in with Contoso`. |
| `CONFIG_OPERATOR_AUTH_OIDC_LOGOUT_AT_IDP` | `DALORADIUS_OIDC_LOGOUT_AT_IDP` | `false`; on logout, also end the provider session through its `end_session_endpoint`. |
| `CONFIG_OPERATOR_AUTH_OIDC_POST_LOGOUT_REDIRECT_URI` | `DALORADIUS_OIDC_POST_LOGOUT_REDIRECT_URI` | Optional page the provider returns to after single logout. |

## Multi-factor authentication

**Recommended:** enforce MFA at the identity provider and make daloRADIUS
verify that it happened.

- One policy then covers every application, the provider can offer
  phishing-resistant methods (FIDO2/WebAuthn, platform authenticators), and
  joiners/leavers are handled in one place.
- Set `CONFIG_OPERATOR_AUTH_OIDC_REQUIRED_AMR` (for example `mfa`) or
  `CONFIG_OPERATOR_AUTH_OIDC_REQUIRED_ACR` (an assurance level defined by the
  provider) so that a provider-side policy change cannot silently downgrade
  operator logins to password-only. Confirm with a test login which values
  your provider emits; the ID token claims can be inspected in the provider's
  admin console or token evaluation tool.
- Do not also enroll daloRADIUS TOTP for SSO operators unless the provider
  cannot express MFA in its tokens: it adds a second prompt and a second
  secret to manage. If enrolled, daloRADIUS TOTP is still enforced after SSO,
  bound to the same subject, exactly as for local and LDAP operators.
- Keep TOTP enabled on the local break-glass administrator, which does not
  benefit from the provider's MFA.

## Keycloak example

Create a confidential client `daloradius` in the realm with **Client
authentication** on, **Standard flow** only, the redirect URI above, and
**PKCE Method** `S256` (*Advanced* tab). To restrict access to a group, add a
**Group Membership** mapper with claim name `groups`, *Full group path* on, and
*Add to ID token* on.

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
$configValues['CONFIG_OPERATOR_AUTH_OIDC_GROUPS_CLAIM'] = 'groups';
$configValues['CONFIG_OPERATOR_AUTH_OIDC_BUTTON_LABEL'] = 'Sign in with Corporate SSO';
```

The Keycloak `sub` is the user ID shown in **Users > (user) > Details**. To
require MFA, configure a step-up flow with an ACR level (for example `2`)
and set `CONFIG_OPERATOR_AUTH_OIDC_REQUIRED_ACR` to that value (`array('2')`,
or `["2"]` in Docker), or add the
**Authentication Method Reference (AMR)** mapper and require the reference
configured on your OTP/WebAuthn authenticators.

To use realm roles instead of groups, set the groups claim to
`realm_access.roles` and list role names in the allowed groups.

## Microsoft Entra ID example

Register an application (single tenant), add a **Web** redirect URI, create a
client secret, and, for group restrictions, add the `groups` optional claim
to the ID token (security groups). Entra ID lists group **object IDs**, not
names.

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

Use the tenant ID (not `common` or `organizations`) so the issuer is fixed.
Enforce MFA with a Conditional Access policy targeting the application.
Entra ID issues a per-application `sub` that differs from the object ID: let
the operator attempt a login once and copy the subject shown on the login
page.

## AD FS example

On AD FS 2016 or later, create an **Application Group** with a *Server
application* (redirect URI and generated secret) and a *Web API* granting
`openid` to it. Emit group membership through an issuance transform rule if
group restrictions are needed.

```php
$configValues['CONFIG_OPERATOR_AUTH_OIDC_ENABLED'] = true;
$configValues['CONFIG_OPERATOR_AUTH_OIDC_ISSUER'] = 'https://adfs.example.org/adfs';
$configValues['CONFIG_OPERATOR_AUTH_OIDC_CLIENT_ID'] =
    '33333333-3333-3333-3333-333333333333';
$configValues['CONFIG_OPERATOR_AUTH_OIDC_REDIRECT_URI'] =
    'https://radius-admin.example.org/sso-callback.php';
```

AD FS signs ID tokens with `RS256`; the issuer must be copied from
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
DALORADIUS_OIDC_GROUPS_CLAIM=groups
DALORADIUS_OIDC_REQUIRED_AMR=[]
DALORADIUS_OIDC_BUTTON_LABEL=Sign in with Corporate SSO
```

Algorithm, group, ACR, and AMR lists must be valid single-line JSON arrays of
non-empty strings; `[]` disables a restriction. Integers such as an ACR level
of `2` are accepted and compared as strings. Any other entry (an empty string,
`true`, `null`, or a nested array) stops the container at startup instead of
silently dropping the restriction, and so does a JSON object, even `{}`: only
`[]` means "no restriction". The same rule applies to
`daloradius.conf.php`: an invalid list makes SSO fail with
`oidc_configuration_invalid` rather than ignore the requirement.
The client secret is read from the environment at login time and is not
written to `daloradius.conf.php`.

For a private CA, mount the certificate read-only into `radius-web` and set
`DALORADIUS_OIDC_TLS_CA_FILE` to the container path:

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
Containers created by an older release receive the new SSO keys in their
existing `daloradius.conf.php` automatically on the next start.

The operators portal itself must be published over HTTPS (for example behind
a TLS-terminating reverse proxy); the default Compose file binds it to
`127.0.0.1:8000` over plain HTTP.

## Debian

The PHP `curl` package is part of the standard installation:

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
LDAP drop-in may list several files):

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

The provider authenticates the person, but daloRADIUS still controls
authorization. Create one local operator record for each SSO operator:

1. Obtain the person's subject: from the provider's admin console (Keycloak
   user ID), or by letting them click **Sign in with SSO** once and copy the
   identifier shown on the login page.
2. Sign in with a local administrator.
3. Open **Config > Operators > New Operator**.
4. Enter a daloRADIUS username (shown in logs and audit fields).
5. Select **OpenID Connect (SSO)** as the authentication source.
6. Enter the subject in **External ID**. It is required.
7. Assign the required ACLs and location.
8. Save, then test in a separate private browser session with **Sign in with
   SSO**.

The local password field is disabled for SSO operators, and converting an
operator to **Local** requires setting a new password.

To prevent future SSO logins, change the operator's authentication source,
replace its External ID, or delete the operator. Existing authenticated
daloRADIUS sessions remain valid until logout or session expiration.
Disabling an account at the identity provider prevents subsequent
authentication but does not automatically terminate existing daloRADIUS
sessions.

## Login page and logout

When SSO is enabled the login page shows a **Sign in with SSO** button next to
the username/password form. With `CONFIG_OPERATOR_AUTH_DEFAULT` set to `oidc`,
or when local and LDAP are both disabled, the SSO button becomes the primary
action; the location selector applies to SSO as well.

**Logout** always ends the daloRADIUS session. With
`CONFIG_OPERATOR_AUTH_OIDC_LOGOUT_AT_IDP` enabled and an `end_session_endpoint`
in the provider metadata, it also redirects to the provider to end the SSO
session, then back to `CONFIG_OPERATOR_AUTH_OIDC_POST_LOGOUT_REDIRECT_URI`
(which must be registered at the provider).

## Verification and troubleshooting

Test all of the following before production use:

- successful SSO login of a linked operator;
- rejection of a user outside the allowed groups, and of an unlinked user;
- MFA enforcement (`amr`/`acr` requirement or provider policy);
- local recovery login while the provider is unavailable;
- TOTP and recovery codes for any SSO operator with MFA enrolled;
- single logout, if enabled.

The browser intentionally displays a generic authentication error. The web
server error log records the internal reason as
`Operator authentication failure: source=oidc reason=<reason>`:

| Reason | Meaning and fix |
| --- | --- |
| `provider_not_enabled` | `CONFIG_OPERATOR_AUTH_OIDC_ENABLED` is false. |
| `oidc_configuration_invalid` | Issuer, client ID, redirect URI, algorithm, prompt, or a group, ACR, or AMR list is missing or invalid; provider URLs must be `https://`. |
| `oidc_client_secret_missing` | No client secret for `client_secret_basic`/`client_secret_post`; check `DALORADIUS_OIDC_CLIENT_SECRET` reaches PHP. |
| `oidc_curl_unavailable` | The PHP `curl` extension is not loaded in the web runtime. |
| `oidc_start_csrf_invalid` | `sso-start.php` was opened without the login form (direct GET, expired page, or forged request); reload the login page. |
| `oidc_discovery_failed` | Discovery document unreachable: check DNS, firewall/SELinux, TLS trust, and the issuer path. |
| `oidc_http_failed`, `oidc_http_response_too_large` | A provider request failed (network, TLS, timeout) or returned more than 1 MiB. |
| `oidc_jwks_failed`, `oidc_jwks_invalid`, `oidc_signing_key_invalid` | The JWK Set could not be fetched or contains no usable signing key. |
| `oidc_discovery_issuer_mismatch` | The configured issuer differs from the `issuer` in the discovery document (often a trailing slash or `v2.0` suffix). |
| `oidc_discovery_invalid` | An endpoint in the metadata is missing or not HTTPS. |
| `oidc_state_invalid` | The callback did not match a login started in this browser within 10 minutes (expired, replayed, or opened in another browser). |
| `oidc_idp_error` | The provider returned an error, e.g. the user cancelled or the client is misconfigured; see the provider log. |
| `oidc_issuer_mismatch` / `oidc_issuer_missing` | The response or ID token comes from another issuer. |
| `oidc_token_request_failed` | Code exchange refused: wrong secret or authentication method, or redirect URI not registered exactly. |
| `oidc_token_response_invalid`, `oidc_id_token_missing`, `oidc_id_token_malformed`, `oidc_id_token_invalid` | The token response has no usable ID token, or the token is malformed or has an unsupported header. |
| `oidc_code_missing` | The callback carried neither a code nor an error. |
| `oidc_signature_invalid`, `oidc_signing_key_not_found`, `oidc_alg_not_allowed` | The ID token is not signed by a provider key with an allowed algorithm; check `CONFIG_OPERATOR_AUTH_OIDC_ALLOWED_ALGS`. |
| `oidc_id_token_expired`, `oidc_id_token_not_yet_valid` | Clock difference: synchronize the server time (NTP). |
| `oidc_audience_mismatch`, `oidc_azp_mismatch` | The ID token was issued for another client ID. |
| `oidc_nonce_mismatch` | Replayed or mixed-up ID token. |
| `oidc_subject_invalid` | The `sub` claim is missing, longer than 255 bytes, or contains control characters. |
| `oidc_group_not_allowed` | The groups claim is missing or contains none of the allowed groups; check the provider's groups mapper. |
| `oidc_acr_not_satisfied`, `oidc_amr_not_satisfied` | Required MFA or assurance level not reported by the provider. |
| `oidc_operator_not_linked` | No SSO operator has this `sub`; the subject is logged alongside and shown once on the login page. |
| `operator_identity_changed` | The operator was modified during login; retry. |

Other checks:

- **No SSO button:** `CONFIG_OPERATOR_AUTH_OIDC_ENABLED` is false, or, for
  Docker, the container was not recreated after editing `.env`.
- **Provider shows "invalid redirect URI":** the registered URI and
  `CONFIG_OPERATOR_AUTH_OIDC_REDIRECT_URI` must match character for
  character, including scheme, port, and path.
- **Redirect loop back to the login page:** the session cookie is not kept
  between `sso-start.php` and `sso-callback.php`; make sure the redirect URI
  uses the same host name as the page where the button was clicked.

Never log or share client secrets, authorization codes, ID tokens, TOTP
values, or recovery codes. Apply login rate limiting at the reverse proxy or
WAF and retain a tested local administrator account for recovery.

## Access logs

The provider returns the authorization code and `state` in the query string
of `sso-callback.php`. The code is single-use, bound to the PKCE verifier,
and useless without the client secret, but it must still stay out of access
logs, especially when they are shipped to a central collector.

The Apache virtual hosts shipped with daloRADIUS (Docker image,
`setup/install.sh`, and the Debian, AlmaLinux, and SSL guides) log the
callback with its path only, keeping the client address, method, status, and
date:

```apache
SetEnvIf Request_URI "/sso-callback\.php$" dalo_oidc_callback
LogFormat "%h %l %u %t \"%m %U %H\" %>s %O \"%{Referer}i\" \"%{User-Agent}i\"" dalo_combined_noquery
CustomLog ${APACHE_LOG_DIR}/daloradius/operators/access.log combined env=!dalo_oidc_callback
CustomLog ${APACHE_LOG_DIR}/daloradius/operators/access.log dalo_combined_noquery env=dalo_oidc_callback
```

Apply the same change to an existing operators virtual host created by an
older release. A reverse proxy in front of daloRADIUS logs the request line
too: with nginx, use a `log_format` based on `$uri` instead of `$request`
for the callback location, and with HAProxy capture `path` instead of the
full request. `sso-start.php` and `sso-callback.php` send
`Referrer-Policy: no-referrer` so the callback URL is not passed on as a
`Referer`.

## Automated tests

Provider-independent tests (no database, web server, or provider needed):

```bash
php contrib/tests/operator-sso-oidc-test.php
contrib/tests/operator-sso-oidc-init-test.sh
```

Full browser-level test with the daloRADIUS Docker image, MariaDB, and a
Keycloak provider (Docker required, test use only):

```bash
contrib/tests/operator-sso-oidc-e2e/run.sh
```
