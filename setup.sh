#!/usr/bin/env bash
# Jalankan: bash setup.sh   (pastikan MySQL aktif & database db_sipustaka sudah dibuat)
set -e
HERE="$(cd "$(dirname "$0")" && pwd)"
cd "$HERE"

composer create-project laravel/laravel sipustaka_hmvc
cd sipustaka_hmvc

composer config --no-plugins allow-plugins.wikimedia/composer-merge-plugin true
composer require nwidart/laravel-modules wikimedia/composer-merge-plugin
php "$HERE/patch_project.php"
composer dump-autoload

php artisan vendor:publish --provider="Nwidart\Modules\LaravelModulesServiceProvider"
php artisan module:make Buku Peminjaman UserManagement

cp -r "$HERE/overlay/." .
composer dump-autoload
php artisan optimize:clear

php artisan migrate --seed
php artisan storage:link

echo ""
echo "Selesai. Jalankan: cd sipustaka_hmvc && php artisan serve"
echo "Admin: admin@sipustaka.test / password | User: user@sipustaka.test / password"
