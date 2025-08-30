<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Filesystem Disk
    |--------------------------------------------------------------------------
    |
    | Here you may specify the default filesystem disk that should be used
    | by the framework. The "local" disk, as well as a variety of cloud
    | based disks are available to your application for file storage.
    |
    */

    'default' => env('FILESYSTEM_DISK', 'local'),

    /*
    |--------------------------------------------------------------------------
    | Filesystem Disks
    |--------------------------------------------------------------------------
    |
    | Below you may configure as many filesystem disks as necessary, and you
    | may even configure multiple disks for the same driver. Examples for
    | most supported storage drivers are configured here for reference.
    |
    | Supported drivers: "local", "ftp", "sftp", "s3"
    |
    */

    'disks' => [
        'raiz' => [
            'driver' => 'local',
            'root' => public_path(),
            'url' => env('APP_URL'),
            'throw' => false,
        ],
        'local' => [
            'driver' => 'local',
            'root' => storage_path('app'),
            'throw' => false,
        ],
        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => env('APP_URL').'/storage/app/public',
            'visibility' => 'public',
            'throw' => false,
        ],
        's3' => [
            'driver' => 's3',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION'),
            'bucket' => env('AWS_BUCKET'),
            'url' => env('AWS_URL'),
            'endpoint' => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', true),
            'throw' => false,
        ],
        's3v1' => [
            'driver' => 's3',
            'key' => env('AWS1_ACCESS_KEY_ID'),
            'secret' => env('AWS1_SECRET_ACCESS_KEY'),
            'region' => env('AWS1_DEFAULT_REGION'),
            'bucket' => env('AWS1_BUCKET'),
            'url' => env('AWS1_URL'),
            'endpoint' => env('AWS1_ENDPOINT'),
            'use_path_style_endpoint' => env('AWS1_USE_PATH_STYLE_ENDPOINT', true),
            'throw' => false,
        ],
        'sftp' => [
            'driver' => 'sftp',
            'host' => env('SFTP_HOST'),
            // Settings for basic authentication...
            'username' => env('SFTP_USERNAME'),
            'password' => env('SFTP_PASSWORD'),
            // Settings for SSH key based authentication with encryption password...
            'privateKey' => env('SFTP_PRIVATE_KEY', null),
            'password' => env('SFTP_PASSWORD'),
            // Optional SFTP Settings...
            'port' => env('SFTP_PORT', 9222),
            'root' => env('SFTP_ROOT'),
            'timeout' => 30,
        ],
        'ftp' => [
            'driver' => 'ftp',
            'host' => env('FTP_HOST'),
            // Settings for basic authentication...
            'username' => env('FTP_USERNAME'),
            'password' => env('FTP_PASSWORD'),
            'root' => env('FTP_ROOT'),

        ],
        'gcs' => [
            'driver' => 'gcs',
            'key_file_path' => env('GOOGLE_CLOUD_KEY_FILE', base_path('laravel-gcs.json')),
            'project_id' => env('GOOGLE_CLOUD_PROJECT_ID', 'midyear-freedom-466717-g5'),
            'bucket' => env('GOOGLE_CLOUD_STORAGE_BUCKET', 'pruebakleu'),
            'path_prefix' => env('GOOGLE_CLOUD_STORAGE_PATH_PREFIX', ''),
            'storage_api_uri' => env('GOOGLE_CLOUD_STORAGE_API_URI', null),
            'apiEndpoint' => env('GOOGLE_CLOUD_STORAGE_API_ENDPOINT', null),
            'visibility' => 'private',
            'visibility_handler' => null,
            'metadata' => ['cacheControl'=> 'public,max-age=86400'],
            'throw' => true,
        ],
        'sharepoint' => [
            'driver' => 'sharepoint',
            'tenantId' => env('SHAREPOINT_TENANT_ID'),
            'clientId' => env('SHAREPOINT_CLIENT_ID'),
            'clientSecret' => env('SHAREPOINT_CLIENT_SECRET'),
            'siteUrl' => env('SHAREPOINT_SITE_URL'),
            'root' => env('SHAREPOINT_ROOT_FOLDER', '/'), // Carpeta raíz en SharePoint
        ]    
    ],

    /*
    |--------------------------------------------------------------------------
    | Symbolic Links
    |--------------------------------------------------------------------------
    |
    | Here you may configure the symbolic links that will be created when the
    | `storage:link` Artisan command is executed. The array keys should be
    | the locations of the links and the values should be their targets.
    |
    */

    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],

];
