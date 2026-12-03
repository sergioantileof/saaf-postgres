<?php

namespace App\Providers;

use App\Support\Constantes;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Event;
use Illuminate\Console\Events\CommandFinished;
use Illuminate\Support\Facades\Log;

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
            if (file_exists(storage_path('secrets/dbm.php'))) {
                $__v = include storage_path('secrets/dbm.php');
                if (is_array($__v)) {
                    config([
                        'database.connections.mysql.host'     => $__v['host']     ?? config('database.connections.mysql.host'),
                        'database.connections.mysql.database' => $__v['database'] ?? config('database.connections.mysql.database'),
                        'database.connections.mysql.username' => $__v['username'] ?? config('database.connections.mysql.username'),
                        'database.connections.mysql.password' => $__v['password'] ?? config('database.connections.mysql.password'),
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
        // Seguridad: las acciones de Livewire (/livewire/update) vuelven a pasar por la
        // verificación de permisos de la página donde está el componente.
        \Livewire\Livewire::addPersistentMiddleware([
            \App\Http\Middleware\VerificarPermisoRuta::class,
        ]);
        
        if(env(key: 'APP_ENV') !== 'local')
        {
            URL::forceScheme(scheme: 'https');
        }

        // Event::listen(CommandFinished::class, function (CommandFinished $event) {
        //     Log::info("El comando {$event->command} terminó con código {$event->exitCode}");
        // });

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

        Paginator::useBootstrapFive();
        
    }
}
