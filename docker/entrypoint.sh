#!/bin/sh
set -e
cd /var/www/html

# Platform (Railway/Render) menentukan port lewat variabel PORT.
PORT="${PORT:-80}"
sed -ri "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

if [ -z "$APP_KEY" ]; then
  echo "ERROR: variabel APP_KEY belum diisi. Buat di laptop dengan: php artisan key:generate --show" >&2
  exit 1
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache

if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
  echo "Menjalankan migrasi database..."
  php artisan migrate --force
fi

# Hanya untuk deploy pertama (mengisi admin demo + data portofolio). Setelah itu set false,
# karena seeder menimpa data portofolio bawaan yang sudah kamu ubah dari dashboard.
if [ "${RUN_SEEDER:-false}" = "true" ]; then
  echo "Menjalankan seeder..."
  php artisan db:seed --force
fi

chown -R www-data:www-data storage bootstrap/cache
exec apache2-foreground
