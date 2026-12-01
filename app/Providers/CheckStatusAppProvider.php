<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class CheckStatusAppProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // $appName = config('app.cliente');
        // $file = 'https://plataforma.saaf-spa.com/vendor/times.json';
        // $array = @file_get_contents($file);
        // $array = (!empty($array)) ? (array)json_decode($array) : [];
        // $time = (key_exists($appName, $array)) ? $array[$appName] : NULL;
        
        // if($time)
        // {
        //     $contenido = $time;
        //     $date = strtotime($contenido);

        //     if( $date <= strtotime(NOW()) )
        //     {
        //         abort(404);
        //     }
        // }else{ 
        //     abort(404);
        // }
    }
}
