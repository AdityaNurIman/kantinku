#!/usr/bin/env bash
set -e
cd /var/www/html

if [ ! -f .env ]; then
    cp .env.example .env
    php artisan key:generate --force
fi

export APP_URL="${RENDER_EXTERNAL_URL:-http://localhost}"

php artisan migrate --force

USER_COUNT=$(php -r "echo (new PDO('sqlite:database/database.sqlite'))->query('SELECT COUNT(*) FROM users')->fetchColumn();")
if [ "$USER_COUNT" = "0" ]; then
    php artisan db:seed --force
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache

exec apache2-foreground
