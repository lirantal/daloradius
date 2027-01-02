# RADIUS over TLS (RadSec)

RADIUS over UDP hides only the password, and only with MD5 and the shared
secret. RADIUS over TLS ([RFC 6614](https://www.rfc-editor.org/rfc/rfc6614))
encrypts the whole exchange and identifies both sides with certificates.

This guide is for the Docker Compose setup. The feature is optional and disabled
by default, and the UDP ports keep working when it is enabled. Requests received
over TLS go through the same virtual server as UDP requests, so users, groups,
NAS restrictions and accounting behave identically.

## Certificates

Use a private CA that issues certificates for RADIUS only: **any client
certificate signed by this CA is accepted** from the configured addresses. Do
not use a public CA.

Keep `ca.key` somewhere only root can read. FreeRADIUS does not need it.

```bash
# CA
openssl req -x509 -newkey ec -pkeyopt ec_paramgen_curve:P-384 -nodes -sha384 \
    -days 3650 -subj "/CN=RADIUS CA" -addext keyUsage=critical,keyCertSign,cRLSign \
    -keyout ca.key -out ca.crt

# Server: the name or address that clients connect to must be in subjectAltName
openssl req -newkey ec -pkeyopt ec_paramgen_curve:P-384 -nodes -sha384 \
    -subj "/CN=radius.example.com" -keyout server.key -out server.csr
openssl x509 -req -in server.csr -CA ca.crt -CAkey ca.key -CAcreateserial \
    -sha384 -days 825 -out server.crt \
    -extfile <(printf 'subjectAltName=DNS:radius.example.com\nextendedKeyUsage=serverAuth\nauthorityKeyIdentifier=keyid')

# One certificate for each client
openssl req -newkey ec -pkeyopt ec_paramgen_curve:P-384 -nodes -sha384 \
    -subj "/CN=vpn1" -keyout vpn1.key -out vpn1.csr
openssl x509 -req -in vpn1.csr -CA ca.crt -CAkey ca.key -CAcreateserial \
    -sha384 -days 825 -out vpn1.crt \
    -extfile <(printf 'extendedKeyUsage=clientAuth\nauthorityKeyIdentifier=keyid')
```

Put `ca.crt`, `server.crt` and `server.key` in `./data/freeradius/radsec/`, which
the container sees as `/data/radsec`. They can be owned by root with mode `0600`.

## Docker Compose

Enable the listener in `.env` and list the clients as `name=ipv4[/prefix]`,
separated by commas:

```dotenv
FREERADIUS_RADSEC=enabled
FREERADIUS_RADSEC_CLIENTS=vpn1=192.0.2.10,branch=198.51.100.0/24
```

The address is the source address FreeRADIUS sees. These clients are separate
from the NAS table, which still applies to UDP.

Publish the port in `docker-compose.override.yml`:

```yaml
services:
  radius:
    ports:
      - '2083:2083/tcp'
```

Then rebuild and start the container:

```bash
docker compose up -d --build radius
docker compose logs radius | grep RadSec
```

The container refuses to start if a certificate is missing or a client entry is
malformed; the reason is in its log. Restart it after replacing certificates.

## Clients

The shared secret is always `radsec`, as RFC 6614 requires. The certificate is
what authenticates the client.

If a NAS or VPN server supports only UDP, or reconnects poorly after FreeRADIUS
restarts, run [radsecproxy](https://radsecproxy.github.io/) next to it. The NAS
talks UDP to the proxy on the loopback interface, and the proxy maintains the TLS
connection. A minimal `/etc/radsecproxy.conf`:

```text
ListenUDP 127.0.0.1:1812
ListenUDP 127.0.0.1:1813

tls default {
    CACertificateFile /etc/radsec/ca.crt
    CertificateFile /etc/radsec/vpn1.crt
    CertificateKeyFile /etc/radsec/vpn1.key
}
client 127.0.0.1 {
    type UDP
    secret CHANGE_ME_LOCAL_SECRET
}
server radius.example.com {
    type TLS
    secret radsec
    statusServer on
}
realm * {
    server radius.example.com
    accountingServer radius.example.com
}
```

Once every client uses TLS, you can stop publishing UDP ports 1812 and 1813.
