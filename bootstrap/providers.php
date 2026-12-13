<?php

use App\Providers\AppServiceProvider;
use Modules\Buku\Providers\BukuServiceProvider;
use Modules\Peminjaman\Providers\PeminjamanServiceProvider;
use Modules\UserManagement\Providers\UserManagementServiceProvider;

return [
    AppServiceProvider::class,
    BukuServiceProvider::class,
    PeminjamanServiceProvider::class,
    UserManagementServiceProvider::class,
];