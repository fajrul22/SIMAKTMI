<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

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
        // Force HTTPS for assets when behind Ngrok or other reverse proxies
        if (request()->server('HTTP_X_FORWARDED_PROTO') == 'https' || app()->environment('local')) {
            URL::forceScheme('https');
        }
    }
}
