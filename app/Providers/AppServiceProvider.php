<?php

namespace App\Providers;

use App\Support\Constantes;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
use Laravel\Passport\Passport;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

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
        
        $per = 5;

        RateLimiter::for('api/v1', function (Request $request) use($per) {
            return Limit::perSecond($per)
                ->by($request->ip())
                ->response(function (Request $request, array $headers) {
                    $retryAfterSeconds = $headers['Retry-After'] ?? 60;
                    return response()->json(
                        [
                            'data' => ['retry_after_seconds' => (int)$retryAfterSeconds], 
                            'status' => false, 
                            'message' => "Has superado el límite de peticiones, inténtalo de nuevo en {$retryAfterSeconds} segundos", 
                            'error' => "Too Many Requests"
                        ], Constantes::CODIGO_HTTP_429, $headers);
                });
        });

        $tiempoAdd = 72;
        $nowAdd = now()->addHours($tiempoAdd);
        Paginator::useBootstrapFive();
        Passport::enablePasswordGrant();
        Passport::tokensExpireIn($nowAdd);
        Passport::refreshTokensExpireIn($nowAdd);
        Passport::personalAccessTokensExpireIn($nowAdd);

        Passport::tokensCan([
            'users:list' => 'Permite ver la lista de usuarios',
            'users:create' => 'Permite crear un usuario nuevo',
            'users:show' => 'Permite ver el detalle de un usuario',
            'users:update' => 'Permite actualiar un usuario',
            'users:delete' => 'Permite eliminar un usuario',

            'documentos:show' => 'Visualizar detalle de un documento archivo de cobranza',
            'documentos:download' => 'Descargar un documento archivo de cobranza',

            'cobranzas:list' => 'Lista de cobranzas, detalle paginado',
            'cobranzas:show' => 'Detalle de la cobranza',

            'rendiciones:list' => 'Lista de rendiciones, detalle paginado',
            'rendiciones:show' => 'Detalle de la rendición',

            'grupos:list' => 'incluye users:list cobranza:list',
            'grupos:show' => 'incluye users:show cobranza:show documento:download',

        ]);

    }
}
