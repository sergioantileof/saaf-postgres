<?php

/*
|--------------------------------------------------------------------------
| Configuración del módulo de llamados automáticos (Callbot de cobranza)
|--------------------------------------------------------------------------
|
| Todas las claves se pueden sobrescribir desde el archivo .env.
| No se utiliza ningún SDK externo: Twilio y Claude se consumen mediante
| el cliente HTTP de Laravel (Illuminate\Support\Facades\Http).
|
*/

return [

    /*
    |----------------------------------------------------------------------
    | Twilio
    |----------------------------------------------------------------------
    */
    'twilio' => [
        'account_sid'   => env('TWILIO_ACCOUNT_SID'),
        'auth_token'    => env('TWILIO_AUTH_TOKEN'),
        'from_number'   => env('TWILIO_FROM_NUMBER'),          // Número en formato E.164, ej: +56229999999
        'base_url'      => env('TWILIO_BASE_URL', 'https://api.twilio.com/2010-04-01'),
        'timeout'       => (int) env('TWILIO_HTTP_TIMEOUT', 15),

        // Voz para leer el guion (Amazon Polly vía Twilio). Ej: Polly.Mia-Neural, Polly.Lupe-Neural
        'voice'         => env('TWILIO_VOICE', 'Polly.Mia-Neural'),
        'say_language'  => env('TWILIO_SAY_LANGUAGE', 'es-MX'),

        // Idioma de reconocimiento de voz (transcripción de lo que dice el cliente)
        'speech_language' => env('TWILIO_SPEECH_LANGUAGE', 'es-CL'),
        'speech_model'    => env('TWILIO_SPEECH_MODEL', 'phone_call'),
        'gather_timeout'  => (int) env('TWILIO_GATHER_TIMEOUT', 6), // segundos esperando que el cliente hable

        // Segundos que el teléfono suena antes de considerar "no contesta"
        'ring_timeout'  => (int) env('TWILIO_RING_TIMEOUT', 30),

        // Grabar la llamada (se guarda sólo la URL de la grabación en Twilio)
        'record_calls'  => (bool) env('TWILIO_RECORD_CALLS', true),

        // Detección de contestador automático (Twilio AMD). Valores: null | Enable | DetectMessageEnd
        'machine_detection' => env('TWILIO_MACHINE_DETECTION', 'Enable'),

        // Validar firma X-Twilio-Signature en los webhooks (desactivar SOLO en desarrollo local)
        'validate_signature' => (bool) env('TWILIO_VALIDATE_SIGNATURE', true),

        // URL pública base para webhooks (si es distinta de APP_URL, por ejemplo detrás de un proxy)
        'webhook_base_url' => env('CALLBOT_WEBHOOK_BASE_URL', env('APP_URL')),
    ],

    /*
    |----------------------------------------------------------------------
    | Claude (Anthropic Messages API)
    |----------------------------------------------------------------------
    */
    'claude' => [
        'api_key'     => env('ANTHROPIC_API_KEY'),
        'base_url'    => env('ANTHROPIC_BASE_URL', 'https://api.anthropic.com/v1'),
        'version'     => env('ANTHROPIC_VERSION', '2023-06-01'),

        // Modelo para generar la conclusión del llamado (precisión)
        'conclusion_model' => env('CLAUDE_CONCLUSION_MODEL', 'claude-sonnet-5-5'),

        // Modelo para la conversación en tiempo real (modo B, prioriza latencia)
        'conversation_model' => env('CLAUDE_CONVERSATION_MODEL', 'claude-haiku-5-5'),

        'max_tokens_conclusion'   => (int) env('CLAUDE_MAX_TOKENS_CONCLUSION', 1200),
        'max_tokens_conversation' => (int) env('CLAUDE_MAX_TOKENS_CONVERSATION', 300),

        // Timeout HTTP. En modo B debe ser bajo: Twilio corta el webhook a los 15 segundos.
        'timeout_conclusion'   => (int) env('CLAUDE_TIMEOUT_CONCLUSION', 60),
        'timeout_conversation' => (int) env('CLAUDE_TIMEOUT_CONVERSATION', 8),
    ],

    /*
    |----------------------------------------------------------------------
    | Comportamiento del bot
    |----------------------------------------------------------------------
    */
    'bot' => [
        // Modo por defecto cuando el guion no define uno: script (A) | conversational (B)
        'default_mode' => env('CALLBOT_DEFAULT_MODE', 'script'),

        // Máximo de turnos del cliente en modo conversacional antes de cerrar la llamada
        'max_conversation_turns' => (int) env('CALLBOT_MAX_TURNS', 8),

        // Aviso legal leído al inicio de cada llamada
        'disclosure' => env(
            'CALLBOT_DISCLOSURE',
            'Hola, le habla un asistente virtual automatizado de :empresa. Esta llamada está siendo grabada para fines de calidad.'
        ),
        'company_name' => env('CALLBOT_COMPANY_NAME', env('APP_NAME', 'nuestra empresa')),

        // Mensaje si el cliente no responde nada
        'no_input_message' => env('CALLBOT_NO_INPUT_MESSAGE', 'No logramos escuchar su respuesta.'),

        // Mensaje de cierre genérico ante errores técnicos
        'fallback_goodbye' => env('CALLBOT_FALLBACK_GOODBYE', 'Le volveremos a contactar más adelante. Que tenga un buen día.'),
    ],

    /*
    |----------------------------------------------------------------------
    | Despacho y cumplimiento normativo (Ley 19.496 art. 37, mod. Ley 21.320)
    |----------------------------------------------------------------------
    */
    'dispatch' => [
        'timezone'         => env('CALLBOT_TIMEZONE', 'America/Santiago'),
        'window_start'     => env('CALLBOT_WINDOW_START', '08:00'),
        'window_end'       => env('CALLBOT_WINDOW_END', '20:00'),
        // Días permitidos ISO-8601 (1 = lunes ... 7 = domingo). Por defecto lunes a sábado.
        'allowed_weekdays' => array_map('intval', explode(',', env('CALLBOT_ALLOWED_WEEKDAYS', '1,2,3,4,5,6'))),

        // Máximo de contactos telefónicos efectivos (llamada contestada) por deudor por semana calendario
        'max_contacts_per_week' => (int) env('CALLBOT_MAX_CONTACTS_PER_WEEK', 1),

        // Máximo de intentos (contestados o no) por deudor en un mismo día
        'max_attempts_per_day' => (int) env('CALLBOT_MAX_ATTEMPTS_PER_DAY', 1),

        // Máximo de intentos totales por caso antes de marcarlo como agotado
        'max_attempts_per_case' => (int) env('CALLBOT_MAX_ATTEMPTS_PER_CASE', 6),

        // Horas de espera antes de reintentar un caso que no contestó
        'retry_after_hours' => (int) env('CALLBOT_RETRY_AFTER_HOURS', 24),

        // Llamadas simultáneas permitidas
        'max_concurrent_calls' => (int) env('CALLBOT_MAX_CONCURRENT', 5),

        // Casos tomados por cada ejecución del despachador
        'batch_size' => (int) env('CALLBOT_BATCH_SIZE', 20),

        // Minutos tras los cuales una llamada "en curso" sin noticias se da por perdida
        'stale_call_minutes' => (int) env('CALLBOT_STALE_CALL_MINUTES', 30),
    ],

    /*
    |----------------------------------------------------------------------
    | Tabla de feriados existente en la plataforma
    |----------------------------------------------------------------------
    | Si la tabla indicada no existe, la migración del módulo la crea.
    */
    'holidays' => [
        'table'       => env('CALLBOT_HOLIDAYS_TABLE', 'holidays'),
        'date_column' => env('CALLBOT_HOLIDAYS_DATE_COLUMN', 'date'),
    ],

    /*
    |----------------------------------------------------------------------
    | Tabla de deudores existente (para importar casos y enlazar el detalle)
    |----------------------------------------------------------------------
    | Ajusta el nombre de la tabla y de cada columna a tu modelo actual.
    | Las columnas "filter_*" son opcionales (null = no filtrar).
    */
    'debtors' => [
        'table'          => env('CALLBOT_DEBTORS_TABLE', 'deudores'),
        'columns' => [
            'id'             => env('CALLBOT_DEBTOR_COL_ID', 'id'),
            'name'           => env('CALLBOT_DEBTOR_COL_NAME', 'nombre'),
            'rut'            => env('CALLBOT_DEBTOR_COL_RUT', 'rut'),
            'phone'          => env('CALLBOT_DEBTOR_COL_PHONE', 'celular'),
            'amount_due'     => env('CALLBOT_DEBTOR_COL_AMOUNT', 'monto_deuda'),
            'due_date'       => env('CALLBOT_DEBTOR_COL_DUE_DATE', 'fecha_vencimiento'),
            'document_ref'   => env('CALLBOT_DEBTOR_COL_DOCUMENT', 'numero_documento'),
            'legal_hold'     => env('CALLBOT_DEBTOR_COL_LEGAL_HOLD'), // ej: 'en_cobranza_judicial'
        ],
        // Días mínimos de mora para generar un caso
        'min_days_overdue' => (int) env('CALLBOT_MIN_DAYS_OVERDUE', 20),
        // Ruta (nombre) del detalle del deudor en la plataforma; null si no existe
        'show_route'     => env('CALLBOT_DEBTOR_SHOW_ROUTE'),
    ],

    /*
    |----------------------------------------------------------------------
    | Interfaz web
    |----------------------------------------------------------------------
    */
    'ui' => [
        'layout'      => env('CALLBOT_LAYOUT', 'layouts.app'),
        'middleware'  => ['web', 'auth'],
        'prefix'      => 'cobranza/llamados',
        'per_page'    => 15,
        'currency'    => 'CLP',
    ],
];
