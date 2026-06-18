<?php

namespace App\Providers;

use App\Models\DjProfile;
use App\Observers\DjProfileObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        DjProfile::observe(DjProfileObserver::class);
    }
}
