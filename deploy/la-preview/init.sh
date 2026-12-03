#!/usr/bin/env bash
set -euo pipefail

cd "$(dirname "$0")"

docker compose exec -T web php /var/www/html/deploy/la-preview/wait-for-db.php

if ! docker compose exec -T web php /var/www/html/deploy/la-preview/database-initialized.php; then
    docker compose exec -T web php xcat Migration new
fi

docker compose exec -T web php xcat Migration latest
docker compose exec -T -w /var/www/html web php xcat Tool importSetting

if ! docker compose exec -T web php /var/www/html/deploy/la-preview/admin-exists.php; then
    docker compose exec -T web php xcat Tool createAdmin \
        "${ADMIN_EMAIL:?ADMIN_EMAIL is required}" \
        "${ADMIN_PASSWORD:?ADMIN_PASSWORD is required}"
fi

docker compose exec -T web php /var/www/html/deploy/la-preview/admin-exists.php
docker compose ps
