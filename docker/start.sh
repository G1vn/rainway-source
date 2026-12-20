#!/bin/sh
set -eu

PORT="${PORT:-10000}"
case "$PORT" in
    ''|*[!0-9]*)
        echo "ERROR: PORT must be a numeric TCP port; received '$PORT'." >&2
        exit 1
        ;;
esac
if [ "$PORT" -lt 1 ] || [ "$PORT" -gt 65535 ]; then
    echo "ERROR: PORT is outside the valid TCP port range: $PORT." >&2
    exit 1
fi

PORTS_CONF="/etc/apache2/ports.conf"
VHOST_CONF="/etc/apache2/sites-available/000-default.conf"

if ! grep -Eq '^[[:space:]]*Listen[[:space:]]+80[[:space:]]*$' "$PORTS_CONF"; then
    echo "ERROR: Could not find Apache's default Listen 80 directive in $PORTS_CONF." >&2
    cat "$PORTS_CONF" >&2
    exit 1
fi
if ! grep -Fq '<VirtualHost *:80>' "$VHOST_CONF"; then
    echo "ERROR: Could not find Apache's default *:80 virtual host in $VHOST_CONF." >&2
    cat "$VHOST_CONF" >&2
    exit 1
fi

# Bind Apache explicitly to all IPv4 interfaces on Render's assigned port.
sed -i -E "s|^[[:space:]]*Listen[[:space:]]+80[[:space:]]*$|Listen 0.0.0.0:${PORT}|" "$PORTS_CONF"
sed -i "s|<VirtualHost \\*:80>|<VirtualHost *:${PORT}>|" "$VHOST_CONF"

echo "RONIX: validating Apache; expected listener is 0.0.0.0:${PORT}"
apache2ctl configtest
grep -E '^[[:space:]]*Listen[[:space:]]' "$PORTS_CONF"
grep -E '^<VirtualHost ' "$VHOST_CONF"

php artisan package:discover --ansi || true
php artisan storage:link || true
php artisan config:cache || true
php artisan migrate --force

echo "RONIX: starting Apache on port ${PORT}"
exec apache2-foreground
