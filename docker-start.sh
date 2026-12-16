#!/bin/sh
set -e
mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache storage/logs bootstrap/cache
php artisan config:clear
php artisan migrate --force
php artisan tinker --execute="if (\App\Models\User::count() == 0) { Artisan::call('db:seed', ['--force' => true]); }"
php artisan serve --host=0.0.0.0 --port=${PORT:-10000}
