# syntax=docker/dockerfile:1
#
# Repo ini hanya berisi lapisan Nadi di atas Laravel. Dockerfile ini membuat rangka
# Laravel segar, menimpanya dengan kode Nadi, memasang paket, membangun aset Vue,
# lalu menjalankannya dengan FrankenPHP.

# ---- 1. Rangka Laravel + kode Nadi + paket PHP ----
FROM composer:2 AS app
WORKDIR /build
RUN composer create-project laravel/laravel app \
    --no-interaction --no-scripts --prefer-dist --ignore-platform-reqs
WORKDIR /build/app
COPY . /overlay
RUN cp -a /overlay/. /build/app/ \
    && rm -f resources/views/welcome.blade.php resources/js/bootstrap.js
RUN composer require inertiajs/inertia-laravel barryvdh/laravel-dompdf \
        --no-interaction --no-scripts --ignore-platform-reqs \
    && composer install --no-dev --optimize-autoloader \
        --no-interaction --no-scripts --ignore-platform-reqs

# ---- 2. Bangun aset (Vite + Vue) ----
FROM node:22-alpine AS assets
WORKDIR /app
COPY --from=app /build/app /app
RUN npm install --no-audit --no-fund && npm run build

# ---- 3. Runtime ----
FROM dunglas/frankenphp:1-php8.4 AS runtime
RUN install-php-extensions pdo_sqlite pdo_pgsql gd zip intl opcache \
    && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"
WORKDIR /app
COPY --from=app /build/app /app
COPY --from=assets /app/public/build /app/public/build
COPY docker/Caddyfile /etc/caddy/Caddyfile
COPY docker/start.sh /usr/local/bin/start
RUN chmod +x /usr/local/bin/start \
    && php artisan package:discover --ansi \
    && mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
ENV APP_ENV=production APP_DEBUG=false LOG_CHANNEL=stderr
EXPOSE 8080
CMD ["start"]
