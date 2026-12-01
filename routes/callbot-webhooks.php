<?php

/*
|--------------------------------------------------------------------------
| Webhooks de Twilio
|--------------------------------------------------------------------------
| Se registran SIN el grupo "web" (no usan sesión ni CSRF) y protegidos por la
| firma X-Twilio-Signature. Registrar en bootstrap/app.php:
|
|   ->withRouting(
|       web: __DIR__.'/../routes/web.php',
|       ...
|       then: function () {
|           Route::group([], base_path('routes/callbot-webhooks.php'));
|       },
|   )
*/

use App\Http\Controllers\Callbot\TwilioWebhookController;
use App\Http\Middleware\VerifyTwilioSignature;
use Illuminate\Support\Facades\Route;

Route::prefix('callbot/twilio')
    ->middleware([VerifyTwilioSignature::class, 'throttle:600,1'])
    ->name('callbot.twilio.')
    ->group(function () {
        Route::post('voice/{call}', [TwilioWebhookController::class, 'voice'])->name('voice');
        Route::post('gather/{call}', [TwilioWebhookController::class, 'gather'])->name('gather');
        Route::post('status/{call}', [TwilioWebhookController::class, 'status'])->name('status');
        Route::post('recording/{call}', [TwilioWebhookController::class, 'recording'])->name('recording');
    });
