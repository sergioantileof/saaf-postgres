<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'sura_health' => [
        'rut' => env('SURA_HEALTH_RUT'),
        'dv'  => env('SURA_HEALTH_DV'),
        'subscription_key' => env('SURA_SUBSCRIPTION_KEY'),
    ],

    // Credenciales de integraciones (antes escritas en el código). Valores en .env o Vault.
    'brevo' => [
        'key' => env('BREVO_API_KEY'),
        // Token compartido para validar los webhooks de Brevo (?token=... en la URL configurada en Brevo).
        'webhook_token' => env('BREVO_WEBHOOK_TOKEN'),
    ],

    'alodesk' => [
        'token' => env('ALODESK_TOKEN'),
    ],

    'whatsapp' => [
        // Token de verificación configurado en Meta (GET hub.verify_token).
        'verify_token' => env('WHATSAPP_VERIFY_TOKEN'),
        // App Secret de Meta para validar la firma X-Hub-Signature-256 de los webhooks.
        'app_secret' => env('WHATSAPP_APP_SECRET'),
    ],

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI'),
    ],

];
