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
        $middleware->alias(['2fa' => \PragmaRX\Google2FALaravel\Middleware::class]);
        $middleware->validateCsrfTokens(except: [
            '/whatsappRecepcion',
            '/respuestaEmailBrevo',
            '/brevoRespuestas',
            '/postTest',
            '/webhookRecepcion',
            '/webhook',
            '/saml/acs',
            'retornoPatPass'
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions){
    })->create();