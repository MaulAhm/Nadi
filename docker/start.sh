#!/bin/sh
set -e
cd /app

# Berkas SQLite hanya dibuat bila DB_CONNECTION=sqlite (bawaan). Dengan PostgreSQL (mis. Neon) dilewati.
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
  DB="${DB_DATABASE:-/app/database/database.sqlite}"
  mkdir -p "$(dirname "$DB")"
  [ -f "$DB" ] || touch "$DB"
fi

# Migrasi dan data referensi aman dijalankan berulang (seeder memakai updateOrCreate/firstOrCreate)
php artisan migrate --force
php artisan db:seed --force

# Ambil konfigurasi dari variabel lingkungan saat ini
php artisan config:cache

exec frankenphp run --config /etc/caddy/Caddyfile --adapter caddyfile
