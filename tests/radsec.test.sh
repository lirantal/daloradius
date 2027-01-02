#!/usr/bin/env bash
# End-to-end test of the optional RADIUS over TLS listener. Needs Docker and OpenSSL.
set -euo pipefail

ROOT=$(CDPATH= cd -- "$(dirname -- "${BASH_SOURCE[0]}")/.." && pwd)
NAME="daloradius-radsec-test"
WORK=$(mktemp -d)

fail() {
    printf 'FAIL: %s\n' "$1" >&2
    docker logs --tail 30 "$NAME" >&2 2>/dev/null || true
    exit 1
}

cleanup() {
    docker rm -f "$NAME" "$NAME-db" >/dev/null 2>&1 || true
    docker network rm "$NAME" >/dev/null 2>&1 || true
    docker image rm "$NAME" >/dev/null 2>&1 || true
    rm -rf "$WORK"
}
trap cleanup EXIT

issue() { # ca name extension
    openssl req -newkey ec -pkeyopt ec_paramgen_curve:P-384 -nodes -subj "/CN=$2" \
        -keyout "$WORK/$2.key" -out "$WORK/$2.csr" 2>/dev/null
    printf '%s\n' "$3" authorityKeyIdentifier=keyid > "$WORK/$2.ext"
    openssl x509 -req -in "$WORK/$2.csr" -CA "$WORK/$1.crt" -CAkey "$WORK/$1.key" \
        -set_serial "$RANDOM" -days 2 -extfile "$WORK/$2.ext" -out "$WORK/$2.crt" 2>/dev/null
}

start_radius() { # extra docker arguments
    docker rm -f "$NAME" >/dev/null 2>&1 || true
    docker run -d --name "$NAME" --network "$NAME" --network-alias radius \
        -e MYSQL_HOST="$NAME-db" -e MYSQL_DATABASE=radius -e MYSQL_USER=radius \
        -e MYSQL_PASSWORD=radpass -e MYSQL_WAIT_INTERVAL=1 \
        -e DEFAULT_CLIENT_SECRET=udpsecret "$@" "$NAME" >/dev/null
}

wait_ready() {
    local i
    for ((i = 0; i < 60; i++)); do
        docker logs "$NAME" 2>&1 | grep -q 'Ready to process requests' && return
        [ "$(docker inspect -f '{{.State.Running}}' "$NAME")" = true ] || fail "FreeRADIUS exited"
        sleep 1
    done
    fail "FreeRADIUS did not become ready"
}

# Send one PAP Access-Request over TLS; prints ACCEPT, REJECT or REFUSED.
radsec_auth() { # password [certificate name] [idle seconds, then ask again]
    docker run --rm -i --network "$NAME" -v "$WORK:/certs:ro,z" python:3-alpine \
        python - "$1" "${2:-}" "${3:-0}" <<'PY'
import hashlib, hmac, os, socket, ssl, struct, sys, time
password, cert = sys.argv[1].encode(), sys.argv[2]
secret, auth = b"radsec", os.urandom(16)
ctx = ssl.create_default_context(cafile="/certs/ca.crt")
if cert:
    ctx.load_cert_chain(f"/certs/{cert}.crt", f"/certs/{cert}.key")
padded = password.ljust(16, b"\0")
hidden = bytes(a ^ b for a, b in zip(padded, hashlib.md5(secret + auth).digest()))
def attr(kind, value): return struct.pack("!BB", kind, len(value) + 2) + value
def packet(number, mac):
    body = attr(80, mac) + attr(1, b"alice") + attr(2, hidden)
    return struct.pack("!BBH", 1, number, 20 + len(body)) + auth + body
def request(number):
    return packet(number, hmac.new(secret, packet(number, bytes(16)), "md5").digest())
try:
    with socket.create_connection(("radius", 2083), 10) as raw:
        with ctx.wrap_socket(raw, server_hostname="radius") as tls:
            tls.sendall(request(1))
            reply = tls.recv(4096)
            if sys.argv[3] != "0":
                time.sleep(int(sys.argv[3]))
                tls.sendall(request(2))
                reply = tls.recv(4096)
except OSError:
    reply = b""
print({2: "ACCEPT", 3: "REJECT"}.get(reply[0], reply[0]) if reply else "REFUSED")
PY
}

expect() { # description expected actual
    [ "$2" = "$3" ] || fail "$1: expected $2, got $3"
    printf 'ok: %s\n' "$1"
}

expect_start_failure() { # description message docker-arguments...
    local description="$1" message="$2" i
    shift 2
    start_radius "$@"
    for ((i = 0; i < 30; i++)); do
        [ "$(docker inspect -f '{{.State.Running}}' "$NAME")" = true ] || break
        sleep 1
    done
    docker logs "$NAME" 2>&1 | grep -qF "$message" || fail "$description"
    [ "$(docker inspect -f '{{.State.ExitCode}}' "$NAME")" != 0 ] || fail "$description: exited with 0"
    printf 'ok: %s\n' "$description"
}

for ca in ca otherca; do
    openssl req -x509 -newkey ec -pkeyopt ec_paramgen_curve:P-384 -nodes -days 2 \
        -subj "/CN=$ca" -addext keyUsage=critical,keyCertSign,cRLSign -keyout "$WORK/$ca.key" -out "$WORK/$ca.crt" 2>/dev/null
done
issue ca server $'subjectAltName=DNS:radius\nextendedKeyUsage=serverAuth'
issue ca client 'extendedKeyUsage=clientAuth'
issue otherca stranger 'extendedKeyUsage=clientAuth'
mkdir "$WORK/radsec"
cp "$WORK/ca.crt" "$WORK/server.crt" "$WORK/server.key" "$WORK/radsec/"
chmod 755 "$WORK"; chmod 644 "$WORK"/client.key "$WORK"/stranger.key

docker build -q -f "$ROOT/Dockerfile-freeradius" -t "$NAME" "$ROOT" >/dev/null
docker network create "$NAME" >/dev/null
SUBNET=$(docker network inspect -f '{{(index .IPAM.Config 0).Subnet}}' "$NAME")
docker run -d --name "$NAME-db" --network "$NAME" -e MARIADB_DATABASE=radius \
    -e MARIADB_USER=radius -e MARIADB_PASSWORD=radpass -e MARIADB_RANDOM_ROOT_PASSWORD=1 \
    mariadb:11.8 >/dev/null

CERTS=(-v "$WORK/radsec:/data/radsec:ro,z")
ENABLED=(-e FREERADIUS_RADSEC=enabled -e "FREERADIUS_RADSEC_CLIENTS=test=$SUBNET")

start_radius "${CERTS[@]}" "${ENABLED[@]}"
wait_ready
docker exec -i "$NAME-db" mariadb -uradius -pradpass radius <<'SQL'
INSERT INTO radcheck (username, attribute, op, value)
VALUES ('alice', 'Cleartext-Password', ':=', 'correct-horse');
SQL
expect "right password over TLS" ACCEPT "$(radsec_auth correct-horse client)"
expect "wrong password over TLS" REJECT "$(radsec_auth wrong client)"
expect "connection survives 40 idle seconds" ACCEPT "$(radsec_auth correct-horse client 40)"
expect "no client certificate" REFUSED "$(radsec_auth correct-horse)"
expect "certificate from another CA" REFUSED "$(radsec_auth correct-horse stranger)"

docker restart -t 2 "$NAME" >/dev/null
sleep 1
wait_ready
for _ in 1 2 3 4 5; do
    result=$(radsec_auth correct-horse client)
    [ "$result" = ACCEPT ] && break
    sleep 2
done
expect "still works after a container restart" ACCEPT "$result"

start_radius -e FREERADIUS_RADSEC=enabled -e FREERADIUS_RADSEC_CLIENTS=test=192.0.2.1 "${CERTS[@]}"
wait_ready
expect "address that is not a configured client" REFUSED "$(radsec_auth correct-horse client)"

start_radius "${CERTS[@]}"
wait_ready
expect "disabled by default" REFUSED "$(radsec_auth correct-horse client)"

expect_start_failure "missing certificates stop the container" "ca.crt is missing" "${ENABLED[@]}"
expect_start_failure "malformed client stops the container" "Invalid FREERADIUS_RADSEC_CLIENTS entry" \
    "${CERTS[@]}" -e FREERADIUS_RADSEC=enabled -e 'FREERADIUS_RADSEC_CLIENTS=x=1.2.3.4}'
expect_start_failure "empty client list stops the container" "must list at least one client" \
    "${CERTS[@]}" -e FREERADIUS_RADSEC=enabled
expect_start_failure "unknown mode stops the container" "Invalid FREERADIUS_RADSEC value" \
    -e FREERADIUS_RADSEC=yes

printf 'PASS: RADIUS over TLS\n'
