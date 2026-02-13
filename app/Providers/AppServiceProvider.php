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
        try {
            if (file_exists(storage_path('secrets/db.php'))) {
                $__v = include storage_path('secrets/db.php');
                if (is_array($__v)) {
                    config([
                        'database.connections.pgsql.host'     => $__v['host']     ?? config('database.connections.pgsql.host'),
                        'database.connections.pgsql.database' => $__v['database'] ?? config('database.connections.pgsql.database'),
                        'database.connections.pgsql.username' => $__v['username'] ?? config('database.connections.pgsql.username'),
                        'database.connections.pgsql.password' => $__v['password'] ?? config('database.connections.pgsql.password'),
                    ]);
                }
            }
        }catch(\Throwable $e)
        { 
            
        }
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
