#!/usr/bin/env bash
set -e

php artisan config:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache || true

# Run migrations against Neon
php artisan migrate --force

# Start PHP-FPM in background and Nginx in foreground
php-fpm -D
exec nginx -g "daemon off;"