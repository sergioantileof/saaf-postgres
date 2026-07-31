<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Passport\Passport;

class InitializePassportProvider extends ServiceProvider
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
        $tiempoAdd = 72;
        $nowAdd = now()->addHours($tiempoAdd);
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
