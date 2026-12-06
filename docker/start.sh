#!/bin/sh
# Dijalankan Railway setiap kali aplikasi menyala.
set -e
cd /var/www/html

php artisan config:cache
php artisan view:cache
php artisan migrate --force
php artisan edusync:seed-awal

export PHP_CLI_SERVER_WORKERS="${PHP_CLI_SERVER_WORKERS:-4}"
exec php -S "0.0.0.0:${PORT:-8080}" -t public vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php
