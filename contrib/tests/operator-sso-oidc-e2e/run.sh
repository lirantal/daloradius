#!/usr/bin/env bash
# End-to-end test for operator OpenID Connect SSO.
#
# Builds the daloRADIUS image from this checkout and starts it with MariaDB and
# a Keycloak identity provider on a private Docker network, then drives the
# complete browser flow (driver.php) from inside the web container.
#
#   contrib/tests/operator-sso-oidc-e2e/run.sh
#
# Requirements: Docker with network access to pull mariadb and Keycloak images.
# Set KEEP=1 to leave the containers running for inspection.
# Uses plain HTTP and DALORADIUS_OIDC_ALLOW_INSECURE_HTTP=true: test use only.
set -euo pipefail

cd "$(dirname "$0")/../../.."
P=dalo-sso-e2e
KC_IMAGE=${KC_IMAGE:-quay.io/keycloak/keycloak:26.4}
DB_IMAGE=${DB_IMAGE:-mariadb:11.8}
HERE=contrib/tests/operator-sso-oidc-e2e

cleanup() {
    if [ "${KEEP:-0}" != 1 ]; then
        docker rm -f "$P-web" "$P-db" "$P-kc" >/dev/null 2>&1 || true
        docker network rm "$P" >/dev/null 2>&1 || true
    fi
}
trap cleanup EXIT
KEEP=0 cleanup

wait_for() {
    local what="$1" tries="$2"
    shift 2
    for _ in $(seq 1 "$tries"); do
        if "$@" >/dev/null 2>&1; then
            echo "$what is ready"
            return 0
        fi
        sleep 3
    done
    echo "Timed out waiting for $what" >&2
    return 1
}

docker network create "$P" >/dev/null

docker run -d --name "$P-db" --network "$P" \
    -e MARIADB_DATABASE=radius -e MARIADB_USER=radius -e MARIADB_PASSWORD=radpass \
    -e MARIADB_ROOT_PASSWORD=rootpass \
    --health-cmd "healthcheck.sh --connect --innodb_initialized" --health-interval 3s \
    "$DB_IMAGE" >/dev/null

docker create --name "$P-kc" --network "$P" \
    -e KC_BOOTSTRAP_ADMIN_USERNAME=admin -e KC_BOOTSTRAP_ADMIN_PASSWORD=admin \
    -e KC_HOSTNAME="http://$P-kc:8080" \
    "$KC_IMAGE" start-dev --import-realm >/dev/null
docker cp "$HERE/keycloak-import" "$P-kc:/opt/keycloak/data/import"
docker start "$P-kc" >/dev/null

echo "Building the daloRADIUS image..."
docker build -q -t "$P-image" . >/dev/null

wait_for "MariaDB" 60 sh -c "docker inspect -f '{{.State.Health.Status}}' $P-db | grep -q healthy"

docker run -d --name "$P-web" --network "$P" \
    -e MYSQL_HOST="$P-db" -e MYSQL_DATABASE=radius -e MYSQL_USER=radius -e MYSQL_PASSWORD=radpass \
    -e DEFAULT_CLIENT_SECRET=testing123 \
    -e DALORADIUS_OPERATOR_AUTH_LOCAL_ENABLED=true \
    -e DALORADIUS_OPERATOR_AUTH_OIDC_ENABLED=true \
    -e DALORADIUS_OIDC_ISSUER="http://$P-kc:8080/realms/dalo" \
    -e DALORADIUS_OIDC_CLIENT_ID=daloradius \
    -e DALORADIUS_OIDC_CLIENT_SECRET=e2e-client-secret \
    -e DALORADIUS_OIDC_REDIRECT_URI="http://$P-web:8000/sso-callback.php" \
    -e DALORADIUS_OIDC_ALLOWED_GROUPS='["/daloradius-operators"]' \
    -e DALORADIUS_OIDC_ALLOW_INSECURE_HTTP=true \
    -e DALORADIUS_OIDC_LOGOUT_AT_IDP=true \
    -e DALORADIUS_OIDC_POST_LOGOUT_REDIRECT_URI="http://$P-web:8000/login.php" \
    "$P-image" >/dev/null

wait_for "Keycloak" 100 docker exec "$P-web" php -r \
    "exit(@file_get_contents('http://$P-kc:8080/realms/dalo/.well-known/openid-configuration') ? 0 : 1);"
wait_for "daloRADIUS" 60 docker exec "$P-web" php -r \
    "exit(@file_get_contents('http://localhost:8000/login.php') ? 0 : 1);"

# mod_php writes error_log() output to the Apache error log inside the image.
web_log() {
    docker logs "$P-web" 2>&1
    docker exec "$P-web" cat /var/log/apache2/error.log 2>/dev/null || true
}

docker cp "$HERE/driver.php" "$P-web:/tmp/oidc-e2e-driver.php"
status=0
docker exec "$P-web" php /tmp/oidc-e2e-driver.php || status=$?

echo
if web_log | grep -E "PHP (Fatal|Warning|Notice|Deprecated|Parse)"; then
    echo "FAIL: PHP diagnostics were logged by the web container" >&2
    status=1
else
    echo "No PHP warnings, notices, or fatal errors in the web container log."
fi
echo "Authentication failure reasons logged during the run:"
web_log | grep -o "Operator authentication failure: [^,]*" | sort | uniq -c || true
exit "$status"
