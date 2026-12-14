#!/usr/bin/env bash
# End-to-end test for operator OpenID Connect SSO.
#
# Builds the daloRADIUS image from this checkout and starts it with MariaDB and
# a Keycloak identity provider on a private, internal Docker network, then
# drives the complete browser flow (driver.php) from inside the web container.
#
#   contrib/tests/operator-sso-oidc-e2e/run.sh
#
# Requirements: Docker, and network access on the host to pull the MariaDB and
# Keycloak images. Every run uses its own resource names (labelled
# dalo-sso-e2e.run=<id>), so concurrent runs and environments kept with KEEP=1
# are never touched. Containers reach each other through fixed network aliases
# (dalo-sso-e2e-web, -kc, -db) that exist only on the run's own network.
# Set KEEP=1 to leave this run's resources in place for inspection.
# Uses plain HTTP and DALORADIUS_OIDC_ALLOW_INSECURE_HTTP=true: test use only.
set -euo pipefail
# Git Bash on Windows would rewrite container paths such as /tmp/... .
export MSYS_NO_PATHCONV=1

cd "$(dirname "$0")/../../.."
RUN_ID=${RUN_ID:-$(date +%s)-$$}
P="dalo-sso-e2e-$RUN_ID"
LABEL="dalo-sso-e2e.run=$RUN_ID"
IMAGE="dalo-sso-e2e:$RUN_ID"
KC_IMAGE=${KC_IMAGE:-quay.io/keycloak/keycloak:26.4}
DB_IMAGE=${DB_IMAGE:-mariadb:11.8}
HERE=contrib/tests/operator-sso-oidc-e2e
WEB_HOST=dalo-sso-e2e-web
KC_HOST=dalo-sso-e2e-kc
DB_HOST=dalo-sso-e2e-db

cleanup() {
    if [ "${KEEP:-0}" = 1 ]; then
        echo "KEEP=1: leaving containers $P-{web,kc,db}, network $P and image $IMAGE."
        echo "Remove them with: docker rm -f -v \$(docker ps -aq --filter label=$LABEL);" \
             "docker network rm $P; docker image rm $IMAGE"
        return
    fi
    # Only resources created by this run: containers (with their anonymous
    # volumes), the network, and the temporary image tag.
    docker ps -aq --filter "label=$LABEL" | xargs -r docker rm -f -v >/dev/null 2>&1 || true
    docker network rm "$P" >/dev/null 2>&1 || true
    docker image rm "$IMAGE" >/dev/null 2>&1 || true
}
trap cleanup EXIT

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

echo "Run $RUN_ID"
docker pull -q "$DB_IMAGE" >/dev/null
docker pull -q "$KC_IMAGE" >/dev/null
echo "Building the daloRADIUS image..."
docker build -q --label "$LABEL" -t "$IMAGE" . >/dev/null

# --internal: no route outside the run's network, no published ports.
docker network create --internal --label "$LABEL" "$P" >/dev/null

docker run -d --name "$P-db" --label "$LABEL" --network "$P" --network-alias "$DB_HOST" \
    -e MARIADB_DATABASE=radius -e MARIADB_USER=radius -e MARIADB_PASSWORD=radpass \
    -e MARIADB_ROOT_PASSWORD=rootpass \
    --health-cmd "healthcheck.sh --connect --innodb_initialized" --health-interval 3s \
    "$DB_IMAGE" >/dev/null

docker create --name "$P-kc" --label "$LABEL" --network "$P" --network-alias "$KC_HOST" \
    -e KC_BOOTSTRAP_ADMIN_USERNAME=admin -e KC_BOOTSTRAP_ADMIN_PASSWORD=admin \
    -e KC_HOSTNAME="http://$KC_HOST:8080" \
    "$KC_IMAGE" start-dev --import-realm >/dev/null
docker cp "$HERE/keycloak-import" "$P-kc:/opt/keycloak/data/import"
docker start "$P-kc" >/dev/null

wait_for "MariaDB" 60 sh -c "docker inspect -f '{{.State.Health.Status}}' $P-db | grep -q healthy"

docker run -d --name "$P-web" --label "$LABEL" --network "$P" --network-alias "$WEB_HOST" \
    -e MYSQL_HOST="$DB_HOST" -e MYSQL_DATABASE=radius -e MYSQL_USER=radius -e MYSQL_PASSWORD=radpass \
    -e DEFAULT_CLIENT_SECRET=testing123 \
    -e DALORADIUS_OPERATOR_AUTH_LOCAL_ENABLED=true \
    -e DALORADIUS_OPERATOR_AUTH_OIDC_ENABLED=true \
    -e DALORADIUS_OIDC_ISSUER="http://$KC_HOST:8080/realms/dalo" \
    -e DALORADIUS_OIDC_CLIENT_ID=daloradius \
    -e DALORADIUS_OIDC_CLIENT_SECRET=e2e-client-secret \
    -e DALORADIUS_OIDC_REDIRECT_URI="http://$WEB_HOST:8000/sso-callback.php" \
    -e DALORADIUS_OIDC_ALLOWED_GROUPS='["/daloradius-operators"]' \
    -e DALORADIUS_OIDC_ALLOW_INSECURE_HTTP=true \
    -e DALORADIUS_OIDC_LOGOUT_AT_IDP=true \
    -e DALORADIUS_OIDC_POST_LOGOUT_REDIRECT_URI="http://$WEB_HOST:8000/login.php" \
    "$IMAGE" >/dev/null

wait_for "Keycloak" 100 docker exec "$P-web" php -r \
    "exit(@file_get_contents('http://$KC_HOST:8080/realms/dalo/.well-known/openid-configuration') ? 0 : 1);"
wait_for "daloRADIUS" 60 docker exec "$P-web" php -r \
    "exit(@file_get_contents('http://localhost:8000/login.php') ? 0 : 1);"

# mod_php writes error_log() output to the Apache error log inside the image;
# the access log goes to the container output.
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
    echo "ok   no PHP warnings, notices, or fatal errors in the web container logs"
fi
if ! web_log | grep -q '"GET /sso-callback.php HTTP/'; then
    echo "FAIL: the OIDC callback is missing from the access log" >&2
    status=1
elif web_log | grep -qE 'sso-callback\.php\?|[?&]code=|[?&]state='; then
    echo "FAIL: the OIDC callback query string (code/state) reached the web logs" >&2
    status=1
else
    echo "ok   the OIDC callback is logged without its query string"
fi
echo "Authentication failure reasons logged during the run:"
web_log | grep -o "Operator authentication failure: [^,]*" | sort | uniq -c || true
exit "$status"
