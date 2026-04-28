<?php

namespace App\Providers;

use App\Events\SiswaMendaftarUjikom;
use App\Listeners\InsertSiswaToListSiswaUjikom;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register any application services.
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Event::listen(
            SiswaMendaftarUjikom::class,
            InsertSiswaToListSiswaUjikom::class
        );
    }
}
