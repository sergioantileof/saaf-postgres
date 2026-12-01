<?php

/*
|--------------------------------------------------------------------------
| Lector de Formularios (OCR con Claude)
|--------------------------------------------------------------------------
|
| Configuración central del módulo. Todos los valores se pueden sobrescribir
| desde el archivo .env sin tocar código.
|
*/

return [

    /*
    |--------------------------------------------------------------------------
    | Almacenamiento
    |--------------------------------------------------------------------------
    |
    | Discos definidos en config/filesystems.php. El módulo funciona igual con
    | S3 o SFTP porque siempre usa la API de Storage (lectura por streams).
    |  - storage_disk: archivos originales e imágenes de cada página.
    |  - output_disk : archivos JSON de salida.
    |  - import_disk : disco desde donde el comando `form-reader:import` lee carpetas.
    |
    */
    'storage_disk' => env('FORM_READER_DISK', 's3'),
    'output_disk'  => env('FORM_READER_OUTPUT_DISK', env('FORM_READER_DISK', 's3')),
    'import_disk'  => env('FORM_READER_IMPORT_DISK', env('FORM_READER_DISK', 's3')),

    // Prefijo (carpeta raíz) dentro del disco.
    'base_path' => env('FORM_READER_BASE_PATH', 'form-reader'),

    /*
    |--------------------------------------------------------------------------
    | Archivos aceptados
    |--------------------------------------------------------------------------
    */
    'allowed_extensions' => ['png', 'jpg', 'jpeg', 'tif', 'tiff', 'pdf'],
    'allowed_mimes' => [
        'image/png', 'image/jpeg', 'image/tiff', 'application/pdf',
    ],
    // Tamaño máximo por archivo en kilobytes (50 MB por defecto).
    'max_file_kb' => (int) env('FORM_READER_MAX_FILE_KB', 51200),
    // Máximo de páginas por documento (protección contra PDFs gigantes).
    'max_pages' => (int) env('FORM_READER_MAX_PAGES', 50),

    /*
    |--------------------------------------------------------------------------
    | Rasterizado (Imagick + Ghostscript)
    |--------------------------------------------------------------------------
    |
    | Cada página se convierte a JPEG. Claude reescala internamente las imágenes
    | cuyo lado mayor supera ~1568 px, por lo que enviar imágenes más grandes
    | sólo aumenta el tamaño de la petición. La imagen guardada para el visor
    | puede ser más grande (viewer_long_edge) para que el usuario pueda hacer zoom.
    |
    */
    'raster' => [
        'pdf_dpi'          => (int) env('FORM_READER_PDF_DPI', 200),
        'viewer_long_edge' => (int) env('FORM_READER_VIEWER_LONG_EDGE', 2400),
        'claude_long_edge' => (int) env('FORM_READER_CLAUDE_LONG_EDGE', 1568),
        'jpeg_quality'     => (int) env('FORM_READER_JPEG_QUALITY', 85),
    ],

    /*
    |--------------------------------------------------------------------------
    | Claude (Anthropic Messages API)
    |--------------------------------------------------------------------------
    */
    'claude' => [
        'api_key'           => env('ANTHROPIC_API_KEY'),
        'base_url'          => env('ANTHROPIC_BASE_URL', 'https://api.anthropic.com'),
        'version'           => env('ANTHROPIC_VERSION', '2023-06-01'),
        'model'             => env('ANTHROPIC_MODEL', 'claude-sonnet-5-5'),
        // Incluye el razonamiento interno del modelo + la respuesta.
        'max_tokens'        => (int) env('ANTHROPIC_MAX_TOKENS', 16000),
        'timeout'           => (int) env('ANTHROPIC_TIMEOUT', 180),
        // Vacío = no se envía. Los modelos que razonan antes de responder (thinking)
        // no aceptan una temperatura distinta de 1, por eso por defecto no se envía.
        'temperature'       => env('ANTHROPIC_TEMPERATURE', ''),
        // "auto": compatible con todos los modelos (Claude decide llamar a la herramienta;
        //         si responde con JSON en texto, también se acepta).
        // "tool": fuerza la herramienta; sólo para modelos que lo soportan (sin thinking).
        'tool_choice'       => env('ANTHROPIC_TOOL_CHOICE', 'auto'),
        // Páginas enviadas en cada petición (documentos largos se procesan por bloques).
        'pages_per_request' => (int) env('FORM_READER_PAGES_PER_REQUEST', 10),
        // Texto opcional con contexto del negocio (tipos de formulario, campos esperados, etc.).
        'extra_instructions' => env('FORM_READER_EXTRA_INSTRUCTIONS', ''),
    ],

    /*
    |--------------------------------------------------------------------------
    | Umbrales de confianza
    |--------------------------------------------------------------------------
    |
    | confianza < danger  => alerta roja   ("lectura poco confiable")
    | confianza < warning => alerta amarilla ("revisar")
    |
    */
    'confidence' => [
        'warning' => (float) env('FORM_READER_CONFIDENCE_WARNING', 0.85),
        'danger'  => (float) env('FORM_READER_CONFIDENCE_DANGER', 0.60),
        // Confianza máxima asignada cuando Claude marca un campo como ilegible.
        'illegible_cap' => 0.40,
    ],

    /*
    |--------------------------------------------------------------------------
    | Búsqueda por RUT / póliza
    |--------------------------------------------------------------------------
    |
    | Patrones (% = cualquier texto, sin distinguir mayúsculas) que identifican la
    | CLAVE del campo. Se evalúan en PHP al guardar cada campo (columna key_type),
    | por lo que funcionan igual en MySQL y Postgres.
    | Si los modifica, ejecute: php artisan form-reader:reindex-search
    | match_any_key = true busca el valor en cualquier campo (más resultados, menos preciso).
    |
    */
    'search' => [
        'rut_keys'      => ['%rut%', '%r.u.t%', '%r. u. t%'],
        'poliza_keys'   => ['%poliza%', '%póliza%', '%pól.%', '%pol.%'],
        'match_any_key' => (bool) env('FORM_READER_SEARCH_ANY_KEY', false),
        'min_rut_length'    => 6,
        'min_poliza_length' => 3,
        // Estados que se muestran en la consulta (sólo documentos con datos).
        'statuses' => ['transcrito', 'requiere_revision', 'revisado'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Importación batch desde SFTP / S3 (form-reader:batch-import)
    |--------------------------------------------------------------------------
    |
    | Se ejecuta cada 5 minutos con el scheduler. En cada ejecución:
    |   1. lista las carpetas de entrada de cada origen;
    |   2. "reclama" los archivos nuevos moviéndolos a processing_path (así no se toman dos veces);
    |   3. crea un lote y encola un job de importación por archivo;
    |   4. cada job copia el archivo al almacenamiento, lo registra y lo envía a transcribir;
    |   5. al terminar, el archivo de origen queda en done_path (o en error_path si falló).
    |
    | Las rutas son relativas a la raíz del disco. NO deben quedar dentro de "path"
    | (o se agregan automáticamente a la lista de exclusión).
    |
    */
    'batch_import' => [
        'enabled' => (bool) env('FORM_READER_BATCH_ENABLED', true),

        // Máximo de archivos que se reclaman por origen en cada ejecución.
        'max_files_per_run' => (int) env('FORM_READER_BATCH_MAX_FILES', 300),

        // Sólo se toman archivos sin modificar hace al menos N segundos
        // (evita leer un archivo que todavía se está subiendo por SFTP).
        'min_file_age_seconds' => (int) env('FORM_READER_BATCH_MIN_AGE', 120),

        // Control de carga: si hay más documentos esperando transcripción que este número,
        // la ejecución no reclama archivos nuevos (evita acumular una cola enorme).
        'max_pending_documents' => (int) env('FORM_READER_BATCH_MAX_PENDING', 1000),

        // Importaciones "pendiente" más antiguas que esto se vuelven a encolar (recuperación).
        'stale_after_minutes' => 120,

        // Orígenes a revisar. Puede agregar más (por ejemplo un SFTP y un S3 a la vez).
        'sources' => [
            [
                'name'            => env('FORM_READER_BATCH_NAME', 'principal'),
                'disk'            => env('FORM_READER_BATCH_DISK', env('FORM_READER_IMPORT_DISK', 'sftp')),
                'path'            => env('FORM_READER_BATCH_PATH', 'entrada'),
                'recursive'       => (bool) env('FORM_READER_BATCH_RECURSIVE', true),
                'extensions'      => ['tif', 'tiff'],
                'processing_path' => env('FORM_READER_BATCH_PROCESSING_PATH', 'en-proceso'),
                'done_path'       => env('FORM_READER_BATCH_DONE_PATH', 'procesados'),
                'error_path'      => env('FORM_READER_BATCH_ERROR_PATH', 'errores'),
                // 'skip' = un archivo idéntico (mismo sha256) ya importado se omite y va a error_path/duplicados
                // 'process' = se procesa igual
                'duplicates'      => env('FORM_READER_BATCH_DUPLICATES', 'skip'),
            ],
            // Ejemplo de un segundo origen en S3:
            // [
            //     'name' => 's3-sucursales', 'disk' => 's3-entrada', 'path' => 'formularios/entrada',
            //     'recursive' => true, 'extensions' => ['tif', 'tiff'],
            //     'processing_path' => 'formularios/en-proceso', 'done_path' => 'formularios/procesados',
            //     'error_path' => 'formularios/errores', 'duplicates' => 'skip',
            // ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Relación con la tabla Deuda
    |--------------------------------------------------------------------------
    |
    | Nombre real de la tabla Deuda en la base de datos. Se usa para advertir
    | campos del catálogo que no existen como columna.
    |
    */
    'mapping' => [
        'deuda_table' => env('FORM_READER_DEUDA_TABLE', 'deuda'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Exportación CSV
    |--------------------------------------------------------------------------
    |
    | Valores pensados para Excel con configuración regional de Chile
    | (separador ";" y coma decimal). Para otros sistemas use "," y ".".
    |
    */
    'csv' => [
        'delimiter'         => env('FORM_READER_CSV_DELIMITER', ';'),
        'decimal_separator' => env('FORM_READER_CSV_DECIMAL', ','),
        'bom'               => true,   // UTF-8 con BOM: Excel muestra bien tildes y ñ
        'include_metadata'  => (bool) env('FORM_READER_CSV_METADATA', true), // filas "# Documento", "# Archivo"...
    ],

    /*
    |--------------------------------------------------------------------------
    | Colas
    |--------------------------------------------------------------------------
    */
    'queue' => [
        'connection' => env('FORM_READER_QUEUE_CONNECTION', env('QUEUE_CONNECTION', 'database')),
        'name'       => env('FORM_READER_QUEUE', 'form-reader'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Flujo de revisiones
    |--------------------------------------------------------------------------
    |
    | Cada "Guardar y marcar revisado" cierra la revisión en curso y abre la siguiente.
    | Al cerrar la última, el documento queda "Revisado" y bloqueado (sólo lectura).
    | La cantidad se puede cambiar por documento (entre 1 y "maximo") mientras no se finalice.
    |
    */
    'revisiones' => [
        'por_defecto'     => (int) env('FORM_READER_REVISIONES', 3),
        'maximo'          => (int) env('FORM_READER_REVISIONES_MAX', 6),
        // true = una misma persona no puede cerrar dos revisiones del mismo documento.
        'revisor_distinto' => (bool) env('FORM_READER_REVISOR_DISTINTO', true),
    ],

    /*
    | Catálogos con más filas que este límite se filtran escribiendo en un buscador
    | (por ejemplo vía de cobro, 14.000 filas); los demás se muestran completos en el select.
    */
    'catalogo_select_max' => 400,

    /*
    |--------------------------------------------------------------------------
    | Interfaz web
    |--------------------------------------------------------------------------
    */
    'ui' => [
        // Layout Blade de la plataforma (ajustar si el suyo tiene otro nombre).
        'layout'   => env('FORM_READER_LAYOUT', 'layouts.app'),
        // URL del <script> de ApexCharts que carga el panel de control (@assets).
        // Ej: /assets/libs/apexcharts/apexcharts.min.js  o  https://cdn.jsdelivr.net/npm/apexcharts
        // Vacío = el panel usa el ApexCharts que ya carga el layout de la plataforma.
        'apexcharts_url' => env('FORM_READER_APEXCHARTS_URL', ''),
        // Layout mínimo (sin menú) para la ventana del visor en el modo "dos pantallas".
        'viewer_layout' => env('FORM_READER_VIEWER_LAYOUT', 'layouts.form-reader-visor'),
        'per_page' => 15,
        // Lotes en borrador (carga iniciada y nunca enviada) se eliminan después de N horas.
        'draft_ttl_hours' => 24,
    ],

    /*
    |--------------------------------------------------------------------------
    | API externa (Laravel Passport)
    |--------------------------------------------------------------------------
    |
    | Ver README: el middleware depende de si los sistemas externos usan
    | tokens de usuario (auth:api) o client_credentials.
    |
    */
    'api' => [
        // routes/api.php ya agrega el prefijo "api" => las rutas quedan en /api/v1/...
        'prefix'     => 'v1',
        'middleware' => array_filter(explode(',', env(
            'FORM_READER_API_MIDDLEWARE',
            'client:formularios-leer'
        ))),
        'per_page_max' => 100,
    ],
];
