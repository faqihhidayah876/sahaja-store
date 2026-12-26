<?php

namespace App\Providers;

use App\Socialite\SahajaIdProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Laravel\Socialite\Facades\Socialite;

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
        if (app()->environment('production')) {
            URL::forceScheme('https');
        }

        Socialite::extend('sahaja_id', function () {
            return Socialite::buildProvider(
                SahajaIdProvider::class,
                config('services.sahaja_id')
            );
        });
    }
}
