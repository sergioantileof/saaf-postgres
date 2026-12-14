<?php

/*
|--------------------------------------------------------------------------
| Catálogos (tabla "auxiliares") para el OCR
|--------------------------------------------------------------------------
|
| Cada catálogo se guarda en la tabla existente "auxiliares":
|   titulo   = identificador del catálogo ("sexo", "comunas", ...)
|   key      = valor principal por el cual se busca (la glosa; en via_cobro el RUT; en agentes el código)
|   valor_1  = ID del catálogo (el que se asocia al campo transcrito)
|   valor_2+ = datos adicionales (código migra, DV, nombre, etc.)
|
| Carga:   php artisan form-reader:catalogos-importar
| Origen:  database/data/catalogos_zurich_pf/*.csv (generados desde "Catalogos_Zurich_PF.xlsx")
|
*/

return [

    // Columnas obligatorias de "auxiliares" (NOT NULL en la tabla).
    'empresa_id' => env('FORM_READER_AUX_EMPRESA_ID'),
    'estado_id'  => env('FORM_READER_AUX_ESTADO_ID'),
    // Valor del ENUM "grupo": entrada | salida | respuesta | reporte | grafico | todo
    'grupo'      => env('FORM_READER_AUX_GRUPO', 'entrada'),
    // Prefijo opcional del título, para no mezclarse con otros usos de "auxiliares" (ej. "ocr_").
    'prefijo'    => env('FORM_READER_AUX_PREFIJO', ''),

    'directorio' => database_path('data/catalogos_zurich_pf'),

    // Minutos que el catálogo queda en caché al buscar (se limpia al importar).
    'cache_minutos' => 60,

    /*
    |--------------------------------------------------------------------------
    | Definición de cada catálogo
    |--------------------------------------------------------------------------
    |
    | columnas   : nombre de cada columna para mostrar y exportar.
    | Casillas: si el valor es "Marcado", "X" o "Sí" se busca la última parte del título
    | ("Coberturas › Fallecimiento accidental" = "Marcado" → busca "Fallecimiento accidental").
    |
    | buscar_en  : columnas donde se busca el valor transcrito (key = glosa principal).
    | tipo_key   : 'texto' (por defecto) o 'rut' (compara sólo dígitos, con o sin DV).
    | difuso     : permitir coincidencia por similitud (no conviene en catálogos muy grandes).
    | reemplazos : palabras que se reemplazan en el valor transcrito antes de buscar
    |              (se comparan palabras completas, sin tildes ni mayúsculas).
    | homologacion: columna con los nombres que usa el formulario para cada fila (varios separados
    |              por "|"). Se revisa antes que todo lo demás. Ej.: plan, valor_2 = "PLAN MUJER A".
    |
    */
    'catalogos' => [
        'sexo'                  => ['nombre' => 'Sexo', 'columnas' => ['key' => 'Glosa', 'valor_1' => 'TipoID', 'valor_2' => 'Código migra'], 'buscar_en' => ['key', 'valor_2']],
        'estado_civil'          => ['nombre' => 'Estado civil', 'columnas' => ['key' => 'Glosa', 'valor_1' => 'TipoID', 'valor_2' => 'Código migra'], 'buscar_en' => ['key']],
        'tipo_via'              => ['nombre' => 'Tipo vía de cobro', 'columnas' => ['key' => 'Glosa', 'valor_1' => 'TipoID'], 'buscar_en' => ['key'],
                                    'reemplazos' => ['descuento por planilla' => 'descuento planilla', 'pago automatico de cuenta' => 'pac', 'pago automatico con tarjeta' => 'pat']],
        'via_cobro'             => ['nombre' => 'Vía de cobro (empleador)', 'columnas' => ['key' => 'RUT', 'valor_1' => 'ID vía cobro', 'valor_2' => 'Índice', 'valor_3' => 'DV', 'valor_4' => 'Nombre fantasía'],
                                    'buscar_en' => ['key', 'valor_4'], 'tipo_key' => 'rut', 'difuso' => false],
        'tipo_venta'            => ['nombre' => 'Tipo de venta', 'columnas' => ['key' => 'Glosa', 'valor_1' => 'TipoVentaID'], 'buscar_en' => ['key']],
        'agentes'               => ['nombre' => 'Agentes', 'columnas' => ['key' => 'Código agente', 'valor_1' => 'AgenteID', 'valor_2' => 'RUT', 'valor_3' => 'DV', 'valor_4' => 'Email'],
                                    'buscar_en' => ['key', 'valor_2', 'valor_4'], 'difuso' => false],
        'plan'                  => ['nombre' => 'Plan', 'columnas' => ['key' => 'Glosa', 'valor_1' => 'Plan ID', 'valor_2' => 'Nombre en formulario'], 'buscar_en' => ['key'],
                                    'homologacion' => 'valor_2',
                                    'reemplazos' => ['proteccion familiar' => 'pf', 'plan' => '']],
        'tipo_flujo'            => ['nombre' => 'Tipo de flujo', 'columnas' => ['key' => 'Glosa', 'valor_1' => 'TipoFlujoID'], 'buscar_en' => ['key']],
        'tipo_plan'             => ['nombre' => 'Tipo de plan', 'columnas' => ['key' => 'Glosa', 'valor_1' => 'TipoPlanID'], 'buscar_en' => ['key']],
        'tipo_asegurado'        => ['nombre' => 'Tipo de asegurado', 'columnas' => ['key' => 'Glosa', 'valor_1' => 'TipoAseguradoID'], 'buscar_en' => ['key'],
                                    'reemplazos' => ['hijo a' => 'hijo', 'hija' => 'hijo', 'esposa' => 'conyuge', 'esposo' => 'conyuge', 'madre' => 'padre']],
        'parentesco'            => ['nombre' => 'Parentesco', 'columnas' => ['key' => 'Glosa', 'valor_1' => 'ParentescoID', 'valor_2' => 'Código migra', 'valor_3' => 'Nombre en formulario'], 'buscar_en' => ['key'],
                                    'homologacion' => 'valor_3',
                                    'reemplazos' => ['esposa' => 'conyuge', 'esposo' => 'conyuge', 'hija' => 'hijo a', 'hijo' => 'hijo a']],
        'regiones'              => ['nombre' => 'Regiones', 'columnas' => ['key' => 'Nombre', 'valor_1' => 'RegionID'], 'buscar_en' => ['key'],
                                    'reemplazos' => ['region metropolitana' => 'metropolitana de santiago', 'rm' => 'metropolitana de santiago']],
        'centro_ventas'         => ['nombre' => 'Centro de ventas', 'columnas' => ['key' => 'Glosa', 'valor_1' => 'TipoID'], 'buscar_en' => ['key']],
        'actividades_riesgosas' => ['nombre' => 'Actividades riesgosas', 'columnas' => ['key' => 'Nombre', 'valor_1' => 'ActividadTipoID'], 'buscar_en' => ['key']],
        'ocupaciones'           => ['nombre' => 'Ocupaciones', 'columnas' => ['key' => 'Glosa', 'valor_1' => 'TipoID', 'valor_2' => 'Código migra', 'valor_3' => 'Nombre en formulario'], 'buscar_en' => ['key'],
                                    'homologacion' => 'valor_3'],
        'comunas'               => ['nombre' => 'Comunas', 'columnas' => ['key' => 'Nombre', 'valor_1' => 'ComunaID', 'valor_2' => 'Comuna migra', 'valor_3' => 'Ciudad migra', 'valor_4' => 'RegionID'], 'buscar_en' => ['key'],
                                    // Localidades que no son comuna: El Belloto → Quilpué.
                                    'reemplazos' => ['stgo' => 'santiago', 'est central' => 'estacion central', 'pdte' => 'presidente', 'el belloto' => 'quilpue', 'belloto' => 'quilpue']],
        'coberturas'            => ['nombre' => 'Coberturas', 'columnas' => ['key' => 'Glosa', 'valor_1' => 'Cobertura ID'], 'buscar_en' => ['key'],
                                    'reemplazos' => ['muerte' => 'fallecimiento', 'cancer' => 'cancer', 'enfermedad catastrofica' => 'enf catastrofica', 'consulta medica' => 'consultamedica']],
        'alternativa_dss'       => ['nombre' => 'Alternativas DSS', 'columnas' => ['key' => 'Glosa', 'valor_1' => 'AlternativaID', 'valor_2' => 'Pregunta', 'valor_3' => 'Descripción alternativa'], 'buscar_en' => ['key']],
        'origen_cotizacion'     => ['nombre' => 'Origen cotización', 'columnas' => ['key' => 'Glosa', 'valor_1' => 'IdOrigenCotizacion'], 'buscar_en' => ['key']],
    ],

    /*
    |--------------------------------------------------------------------------
    | Reglas: qué campo transcrito se busca en qué catálogo
    |--------------------------------------------------------------------------
    |
    | Se compara el TÍTULO del campo (clave) con los patrones, sin tildes ni mayúsculas
    | (% = cualquier texto). Gana la primera regla que calce, en el orden de esta lista,
    | por eso las más específicas van primero. Ajuste los patrones a sus formularios.
    |
    */
    'reglas' => [
        ['patrones' => ['%rut%empleador%', '%rut%empresa%', '%rut%entidad%pagadora%'], 'catalogo' => 'via_cobro'],
        ['patrones' => ['%codigo%agente%', '%cod%agente%', '%numero%agente%', '%nro%agente%', 'agente'], 'catalogo' => 'agentes'],
        ['patrones' => ['%estado civil%'], 'catalogo' => 'estado_civil'],
        ['patrones' => ['%sexo%', '%genero%'], 'catalogo' => 'sexo'],
        ['patrones' => ['%parentesco%', '%relacion con%titular%', '%vinculo%'], 'catalogo' => 'parentesco'],
        ['patrones' => ['%tipo%asegurado%'], 'catalogo' => 'tipo_asegurado'],
        ['patrones' => ['%actividad%laboral%', '%ocupacion%', '%profesion%', '%oficio%'], 'catalogo' => 'ocupaciones'],
        ['patrones' => ['%actividad%riesgo%', '%deporte%riesgo%'], 'catalogo' => 'actividades_riesgosas'],
        ['patrones' => ['%comuna%'], 'catalogo' => 'comunas'],
        ['patrones' => ['%region%'], 'catalogo' => 'regiones'],
        ['patrones' => ['%tipo%de%plan%'], 'catalogo' => 'tipo_plan'],
        ['patrones' => ['%plan%'], 'catalogo' => 'plan'],
        ['patrones' => ['%tipo%flujo%'], 'catalogo' => 'tipo_flujo'],
        ['patrones' => ['%tipo%venta%'], 'catalogo' => 'tipo_venta'],
        ['patrones' => ['%forma%de%pago%', '%via%de%cobro%', '%medio%de%pago%', '%tipo%via%'], 'catalogo' => 'tipo_via'],
        ['patrones' => ['%cobertura%'], 'catalogo' => 'coberturas'],
        ['patrones' => ['%prevision%', '%tramo%fonasa%', '%isapre%', '%fonasa%'], 'catalogo' => 'alternativa_dss'],
        ['patrones' => ['%centro%venta%', '%sucursal%'], 'catalogo' => 'centro_ventas'],
    ],

    // Puntaje mínimo (0-1) para aceptar una coincidencia por similitud.
    'similitud_minima' => 0.82,
];
