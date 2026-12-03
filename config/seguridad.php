<?php

/*
|--------------------------------------------------------------------------
| Seguridad de la plataforma
|--------------------------------------------------------------------------
|
| Valores usados por los middleware de seguridad (token interno, webhooks y
| cabeceras HTTP). Se leen desde .env / Vault; nunca escribir secretos aquí.
|
*/

return [

    // Token para rutas que se invocan desde procesos externos (cron, monitoreo),
    // por ejemplo /carga. Se envía en la cabecera X-Token-Interno o en ?token=.
    'token_interno' => env('SEGURIDAD_TOKEN_INTERNO'),

    // Webhooks: si el secreto del proveedor no está configurado, true = rechazar (403)
    // y false = aceptar registrando una advertencia (útil sólo durante la transición).
    'webhooks_estricto' => (bool) env('SEGURIDAD_WEBHOOKS_ESTRICTO', false),

    // Certificados de autoridades (CA) para llamadas HTTPS salientes. Dejar vacío para
    // usar los del sistema operativo; indicar una ruta (.pem) si un proveedor usa una CA propia.
    'ca_bundle' => env('SEGURIDAD_CA_BUNDLE'),

    // Cabeceras de seguridad HTTP (middleware App\Http\Middleware\CabecerasSeguridad).
    'cabeceras' => [
        'habilitadas' => (bool) env('SEGURIDAD_CABECERAS', true),
        'hsts' => (bool) env('SEGURIDAD_HSTS', false),            // activar sólo con HTTPS en todo el sitio
        'frame_options' => env('SEGURIDAD_FRAME_OPTIONS', 'SAMEORIGIN'),
        // Content-Security-Policy en modo "sólo reporte": no bloquea, sólo informa en la consola.
        'csp_report_only' => env('SEGURIDAD_CSP_REPORT_ONLY'),
    ],

    // Permisos verificados en el servidor (config/permisos_rutas.php y trait VerificaPermisos).
    // registrar = sólo deja en el log lo que se negaría; bloquear = responde 403; desactivado.
    'permisos' => [
        'modo' => env('SEGURIDAD_PERMISOS_MODO', 'registrar'),
        'registrar_sin_mapa' => (bool) env('SEGURIDAD_PERMISOS_REGISTRAR_SIN_MAPA', false),
    ],
];
