#!/bin/sh
set -eu

ROOT=/var/www/html

if [ ! -f "$ROOT/config/appprofile.php" ]; then
    cp "$ROOT/config/appprofile.example.php" "$ROOT/config/appprofile.php"
fi

php /usr/local/bin/sspanel-render-config.php

mkdir -p \
    "$ROOT/storage/framework/smarty/cache" \
    "$ROOT/storage/framework/smarty/compile" \
    "$ROOT/storage/framework/twig/cache" \
    "$ROOT/storage/GeoLite2-City" \
    "$ROOT/storage/GeoLite2-Country"

chown -R www-data:www-data "$ROOT/storage"
chmod -R ug+rwX "$ROOT/storage"

exec /usr/bin/supervisord -c /etc/supervisor/conf.d/sspanel.conf
