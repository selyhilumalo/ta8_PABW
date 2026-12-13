@echo off
REM Jalankan: setup.bat   (pastikan MySQL aktif & database db_sipustaka sudah dibuat)
set HERE=%~dp0
cd /d "%HERE%"

call composer create-project laravel/laravel sipustaka_hmvc || goto :err
cd sipustaka_hmvc

call composer config --no-plugins allow-plugins.wikimedia/composer-merge-plugin true
call composer require nwidart/laravel-modules wikimedia/composer-merge-plugin || goto :err
php "%HERE%patch_project.php" || goto :err
call composer dump-autoload

php artisan vendor:publish --provider="Nwidart\Modules\LaravelModulesServiceProvider"
php artisan module:make Buku Peminjaman UserManagement || goto :err

xcopy "%HERE%overlay\*" . /E /Y /I /Q
call composer dump-autoload
php artisan optimize:clear

php artisan migrate --seed || goto :err
php artisan storage:link

echo.
echo Selesai. Jalankan: cd sipustaka_hmvc ^&^& php artisan serve
echo Admin: admin@sipustaka.test / password ^| User: user@sipustaka.test / password
goto :eof
:err
echo Terjadi kesalahan, periksa pesan di atas.
exit /b 1
