#!/usr/bin/env bash
set -e

if ! php -m | grep -qi pdo_sqlite; then
    sudo apt-get update
    sudo apt-get install -y php-sqlite3
fi

composer install --no-interaction --prefer-dist

if [ ! -f .env ]; then
    cp .env.example .env
fi

php artisan key:generate --force
touch database/database.sqlite
php artisan migrate:fresh --seed --force

echo "Selesai! App jalan otomatis di port 8000."
