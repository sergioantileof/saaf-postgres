<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
use Laravel\Passport\Passport;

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
        if(env(key: 'APP_ENV') !== 'local')
        {
            URL::forceScheme(scheme: 'https');
        }
        Paginator::useBootstrapFive();
        Passport::enablePasswordGrant();
        Passport::tokensExpireIn(now()->addMonths(6));
        Passport::refreshTokensExpireIn(now()->addMonths(6));
        Passport::personalAccessTokensExpireIn(now()->addMonths(6));
    }
}
