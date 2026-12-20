#!/bin/sh
set -e
cd /var/www/html
if [ -z "${APP_KEY:-}" ]; then
  export APP_KEY="$(php artisan key:generate --show)"
fi
php artisan migrate --force
php artisan db:seed --force
exec apache2-foreground
