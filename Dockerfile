# syntax=docker/dockerfile:1

FROM dunglas/frankenphp:1-php8.5 AS base
RUN install-php-extensions pdo_mysql zip
WORKDIR /app

FROM base AS vendor
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction

FROM node:24-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY . .
# app.css scans Laravel's pagination views for Tailwind classes.
COPY --from=vendor /app/vendor/laravel/framework/src/Illuminate/Pagination/resources/views vendor/laravel/framework/src/Illuminate/Pagination/resources/views
RUN npm run build

FROM base
ENV SERVER_NAME=:8080 \
    LOG_CHANNEL=stderr
COPY --from=vendor /usr/bin/composer /usr/bin/composer
COPY --from=vendor /app/vendor vendor
COPY . .
COPY --from=assets /app/public/build public/build
RUN mkdir -p storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && composer dump-autoload --optimize --classmap-authoritative --no-dev \
    && php artisan storage:link \
    && chown -R www-data:www-data storage bootstrap/cache /config/caddy /data/caddy
USER www-data
EXPOSE 8080
ENTRYPOINT ["docker/entrypoint.sh"]
CMD ["frankenphp", "run", "--config", "/etc/frankenphp/Caddyfile", "--adapter", "caddyfile"]
