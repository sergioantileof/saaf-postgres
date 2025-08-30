<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Mailer
    |--------------------------------------------------------------------------
    |
    | This option controls the default mailer that is used to send all email
    | messages unless another mailer is explicitly specified when sending
    | the message. All additional mailers can be configured within the
    | "mailers" array. Examples of each type of mailer are provided.
    |
    */

    'default' => env('MAIL_MAILER', 'log'),

    /*
    |--------------------------------------------------------------------------
    | Mailer Configurations
    |--------------------------------------------------------------------------
    |
    | Here you may configure all of the mailers used by your application plus
    | their respective settings. Several examples have been configured for
    | you and you are free to add your own as your application requires.
    |
    | Laravel supports a variety of mail "transport" drivers that can be used
    | when delivering an email. You may specify which one you're using for
    | your mailers below. You may also add additional mailers if needed.
    |
    | Supported: "smtp", "sendmail", "mailgun", "ses", "ses-v2",
    |            "postmark", "resend", "log", "array",
    |            "failover", "roundrobin"
    |
    */

    'mailers' => [

        'smtp' => [
            'transport' => 'smtp',
            'url' => env('MAIL_URL'),
            'host' => env('MAIL_HOST', '127.0.0.1'),
            'port' => env('MAIL_PORT', 2525),
            'encryption' => env('MAIL_ENCRYPTION', 'tls'),
            'username' => env('MAIL_USERNAME'),
            'password' => env('MAIL_PASSWORD'),
            'timeout' => null,
            'local_domain' => env('MAIL_EHLO_DOMAIN', parse_url(env('APP_URL', 'http://localhost'), PHP_URL_HOST)),
        ],

        'smtp1' => [
            'transport' => 'smtp',
            'url' => env('MAIL1_URL'),
            'host' => env('MAIL1_HOST', '127.0.0.1'),
            'port' => env('MAIL1_PORT', 2525),
            'encryption' => env('MAIL1_ENCRYPTION', 'tls'),
            'username' => env('MAIL1_USERNAME'),
            'password' => env('MAIL1_PASSWORD'),
            'timeout' => null,
            'local_domain' => env('MAIL1_EHLO_DOMAIN', parse_url(env('APP_URL', 'http://localhost'), PHP_URL_HOST)),
        ],

        'smtp2' => [
            'transport' => 'smtp',
            'url' => env('MAIL2_URL'),
            'host' => env('MAIL2_HOST', '127.0.0.1'),
            'port' => env('MAIL2_PORT', 587),
            'encryption' => env('MAIL2_ENCRYPTION', 'tls'),
            'username' => env('MAIL2_USERNAME'),
            'password' => env('MAIL2_PASSWORD'),
            'timeout' => null,
            'local_domain' => env('MAIL2_EHLO_DOMAIN', parse_url(env('APP_URL', 'http://localhost'), PHP_URL_HOST)),
        ],

        'smtp3' => [
            'transport' => 'smtp',
            'url' => env('MAIL3_URL'),
            'host' => env('MAIL3_HOST', '127.0.0.1'),
            'port' => env('MAIL3_PORT', 465),
            'encryption' => env('MAIL3_ENCRYPTION', 'tls'),
            'username' => env('MAIL3_USERNAME'),
            'password' => env('MAIL3_PASSWORD'),
            'timeout' => null,
            'local_domain' => env('MAIL3_EHLO_DOMAIN', parse_url(env('APP_URL', 'http://localhost'), PHP_URL_HOST)),
        ],

        'smtp4' => [
            'transport' => 'smtp',
            'url' => env('MAIL4_URL'),
            'host' => env('MAIL4_HOST', '127.0.0.1'),
            'port' => env('MAIL4_PORT', 465),
            'encryption' => env('MAIL4_ENCRYPTION', 'tls'),
            'username' => env('MAIL4_USERNAME'),
            'password' => env('MAIL4_PASSWORD'),
            'timeout' => null,
            'local_domain' => env('MAIL4_EHLO_DOMAIN', parse_url(env('APP_URL', 'http://localhost'), PHP_URL_HOST)),
        ],

        'smtp5' => [
            'transport' => 'smtp',
            'url' => env('MAIL5_URL'),
            'host' => env('MAIL5_HOST', '127.0.0.1'),
            'port' => env('MAIL5_PORT', 465),
            'encryption' => env('MAIL5_ENCRYPTION', 'tls'),
            'username' => env('MAIL5_USERNAME'),
            'password' => env('MAIL5_PASSWORD'),
            'timeout' => null,
            'local_domain' => env('MAIL5_EHLO_DOMAIN', parse_url(env('APP_URL', 'http://localhost'), PHP_URL_HOST)),
        ],

        'ses' => [
            'transport' => 'ses',
        ],

        'postmark' => [
            'transport' => 'postmark',
            // 'message_stream_id' => env('POSTMARK_MESSAGE_STREAM_ID'),
            // 'client' => [
            //     'timeout' => 5,
            // ],
        ],

        'resend' => [
            'transport' => 'resend',
        ],

        'sendmail' => [
            'transport' => 'sendmail',
            'path' => env('MAIL_SENDMAIL_PATH', '/usr/sbin/sendmail -bs -i'),
        ],

        'log' => [
            'transport' => 'log',
            'channel' => env('MAIL_LOG_CHANNEL'),
        ],

        'array' => [
            'transport' => 'array',
        ],

        'failover' => [
            'transport' => 'failover',
            'mailers' => [
                'smtp',
                'log',
            ],
        ],

        'roundrobin' => [
            'transport' => 'roundrobin',
            'mailers' => [
                'ses',
                'postmark',
            ],
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Global "From" Address
    |--------------------------------------------------------------------------
    |
    | You may wish for all emails sent by your application to be sent from
    | the same address. Here you may specify a name and address that is
    | used globally for all emails that are sent by your application.
    |
    */

    'from' => [
        'address' => env('MAIL_FROM_ADDRESS', 'hello@example.com'),
        'name' => env('MAIL_FROM_NAME', 'Example'),
    ],

];
