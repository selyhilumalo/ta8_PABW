<?php

namespace Modules\Peminjaman\Providers;

use Illuminate\Support\ServiceProvider;

class PeminjamanServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->loadViewsFrom(
            __DIR__ . '/../../resources/views',
            'peminjaman'
        );
    }
}
