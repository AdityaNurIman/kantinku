# Tahap 1: bangun aset CSS/JS
FROM node:22-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY . .
RUN npm run build

# Tahap 2: aplikasi PHP
FROM php:8.3-cli
RUN apt-get update \
    && apt-get install -y --no-install-recommends unzip libzip-dev \
    && docker-php-ext-install zip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

COPY composer.json composer.lock ./
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-progress

COPY . .
COPY --from=assets /app/public/build ./public/build

RUN mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views \
        storage/logs storage/app/public bootstrap/cache database public \
    && chown -R 1000:1000 storage bootstrap/cache database public

ENV PORT=8000
EXPOSE 8000

USER 1000

CMD ["sh", "-c", "touch database/database.sqlite && php artisan migrate --force && php artisan storage:link --force && php artisan db:seed --force && php artisan serve --host=0.0.0.0 --port=${PORT}"]
