# syntax=docker/dockerfile:1
#
# Dua tahap saja (SnapDeploy paket gratis membatasi maksimal 2 tahap build):
#   1) assets  : membangun aset Vue/Vite dengan Node
#   2) runtime : PHP (FrankenPHP) + Composer, kode Nadi, paket PHP, lalu aset dari tahap 1
# Repo ini sudah proyek Laravel lengkap, jadi tidak perlu membuat rangka Laravel baru saat build.

# ---- 1. Aset (Vite + Vue) ----
FROM node:22-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm install --no-audit --no-fund
COPY vite.config.js ./
COPY resources ./resources
RUN npm run build

# ---- 2. Runtime ----
FROM dunglas/frankenphp:1-php8.4 AS runtime
RUN install-php-extensions @composer pdo_sqlite pdo_pgsql gd zip intl opcache \
    && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"
ENV COMPOSER_ALLOW_SUPERUSER=1
WORKDIR /app
COPY . .
COPY --from=assets /app/public/build public/build
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-scripts --no-progress \
    && php artisan package:discover --ansi \
    && mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
COPY docker/Caddyfile /etc/caddy/Caddyfile
COPY docker/start.sh /usr/local/bin/start
RUN chmod +x /usr/local/bin/start
ENV APP_ENV=production APP_DEBUG=false LOG_CHANNEL=stderr
EXPOSE 8080
CMD ["start"]
