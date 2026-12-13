<?php

namespace Modules\Buku\Providers;

use Illuminate\Support\ServiceProvider;

class BukuServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->loadViewsFrom(
            __DIR__ . '/../../resources/views',
            'buku'
        );
    }
}
