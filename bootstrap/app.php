<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use PragmaRX\Google2FALaravel\Middleware as MiddlewareGoogle;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: [
                __DIR__.'/../routes/web.php', 
                __DIR__.'/../routes/web1.php'
            ],
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
        then: function () {
           Route::group([], base_path('routes/callbot-webhooks.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware){
        $middleware->alias([
            '2fa' => \PragmaRX\Google2FALaravel\Middleware::class,
            // Seguridad: token para procesos internos y validación de webhooks.
            'token.interno' => \App\Http\Middleware\VerificarTokenInterno::class,
            'webhook.brevo' => \App\Http\Middleware\VerificarWebhookBrevo::class,
            'webhook.whatsapp' => \App\Http\Middleware\VerificarFirmaWhatsapp::class,
        ]);
        // Seguridad: cabeceras HTTP en todas las respuestas web (config/seguridad.php).
        $middleware->web(append: [
            \App\Http\Middleware\CabecerasSeguridad::class,
            // Seguridad: permiso Spatie por ruta (config/permisos_rutas.php).
            \App\Http\Middleware\VerificarPermisoRuta::class,
        ]);
        $middleware->validateCsrfTokens(except: [
            '/whatsappRecepcion',
            '/respuestaEmailBrevo',
            '/brevoRespuestas',
            '/estadosEmailApi',
            '/webhook',
            '/saml/acs',
            'retornoPatPass'
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions){
    })->create();