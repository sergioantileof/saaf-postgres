<?php

/*
|--------------------------------------------------------------------------
| JSON "Cotización" (botón "JSON Cotización" del detalle)
|--------------------------------------------------------------------------
|
| Arma el JSON con la estructura del modelo de cotización OCR a partir de los
| campos transcritos y de los catálogos (tabla auxiliares).
|
| "datos": qué campo del formulario alimenta cada dato. Se compara el título del
| campo (sin tildes ni mayúsculas, "›" como espacio) con los patrones (% = cualquier
| texto; cada palabra se compara completa). Gana el primer campo del documento que
| calce con el primer patrón de la lista. Ajuste los patrones a sus formularios.
|
*/

return [

    // Valores fijos del modelo.
    'fijos' => [
        'IdOrigenCotizacion'          => (int) env('FORM_READER_COT_ORIGEN', 1035), // 1035 = Venta_OCR
        'ActividadRiesgosa'           => -1,   // validación del modelo: sólo -1
        'ConsentimientoSegundaPoliza' => false,
        'FotoTitular'                 => '0',
        'FotoFrente'                  => '0',
        'FotoDorso'                   => '0',
    ],

    // Valores por defecto cuando el formulario no trae el dato (null = se informa en "Errores").
    'por_defecto' => [
        'TipoVentaID' => env('FORM_READER_COT_TIPO_VENTA'),   // ej. 1004 NUEVA_CONTRATACION
        'TipoFlujoID' => env('FORM_READER_COT_TIPO_FLUJO'),   // ej. 1011 TRADICIONAL_PRESENCIAL
        'TipoPlanID'  => env('FORM_READER_COT_TIPO_PLAN'),    // ej. 648 TRADICIONAL
        'IdOperaciones' => env('FORM_READER_COT_ID_OPERACIONES'),
    ],

    // Glosas de los objetos {TipoID, Glosa} en mayúsculas (como los enums: MASCULINO, CASADO, PAT...).
    'glosa_mayusculas' => true,

    /*
    | Respuestas DSS (RespuestasDss[]). Se replica el modelo recibido: AlternativaID 1 lleva
    | el peso y la 2 la estatura. OJO: en el modelo la descripción del peso es "Cm" y la de la
    | estatura "Kg" (parecen invertidas); se dejan configurables para ajustarlas si corresponde.
    */
    'dss' => [
        'prevision_pregunta' => 'Previsión de salud',
        'tramo_pregunta'     => 'Tramo Fonasa',
        'marcado'            => ':selected:',
        'peso'     => ['id' => 1, 'pregunta' => 'IMC', 'alternativa' => env('FORM_READER_COT_DSS_PESO', 'Cm')],
        'estatura' => ['id' => 2, 'pregunta' => 'IMC', 'alternativa' => env('FORM_READER_COT_DSS_ESTATURA', 'Kg')],
        // Si la previsión escrita no es FONASA ni se encuentra en el catálogo (ej. "Banmédica"), se asume ISAPRE.
        'isapre_id' => 30,
    ],

    // Beneficiarios: el modelo los entrega vacíos. Active si su servicio los recibe.
    'incluir_beneficiarios' => false,

    // Nombre completo del titular: posición del apellido paterno ("ultima" o "penultima").
    'paterno_posicion' => 'ultima',

    // Títulos que NO corresponden al titular (se excluyen al buscar datos del titular/contratante).
    'excluir_titular' => ['%dependiente%', '%beneficiario%', '%empleador%', '%empresa%', '%agente%', '%fila%',
        '%conyuge%', '%hijo%', '%carga%', '%asegurado%adicional%', '%grupo%familiar%'],

    'datos' => [
        // Titular
        'titular_rut'              => ['patrones' => ['%rut%titular%', '%rut%asegurado%', '%rut%contratante%', 'rut', '%rut%'], 'titular' => true],
        'titular_documento'        => ['patrones' => ['%numero%documento%', '%n%documento%', '%numero%serie%', '%serie%', '%documento%'], 'titular' => true],
        'titular_nombres'          => ['patrones' => ['%nombres%', 'nombre', '%nombre%'], 'titular' => true, 'excluir' => ['%apellido%', '%completo%']],
        // Nombre y apellidos en un solo campo: se separan si faltan los campos individuales.
        'titular_nombre_completo' => ['patrones' => ['%titular%nombre%completo%', '%asegurado%nombre%completo%', '%nombre%completo%', '%nombres%y%apellidos%'], 'titular' => true, 'excluir' => ['%contratante%']],
        'titular_apellido_paterno' => ['patrones' => ['%apellido%paterno%', '%primer%apellido%'], 'titular' => true],
        'titular_apellido_materno' => ['patrones' => ['%apellido%materno%', '%segundo%apellido%'], 'titular' => true],
        'titular_fecha_nacimiento' => ['patrones' => ['%fecha%nacimiento%', '%nacimiento%'], 'titular' => true],
        'titular_sexo'             => ['patrones' => ['%sexo%', '%genero%'], 'titular' => true],
        'titular_estado_civil'     => ['patrones' => ['%estado%civil%'], 'titular' => true],
        'titular_ocupacion'        => ['patrones' => ['%ocupacion%', '%profesion%', '%oficio%'], 'titular' => true],

        // Contacto y dirección
        'telefono' => ['patrones' => ['%celular%', '%telefono%', '%fono%', '%movil%'], 'titular' => true],
        'email'    => ['patrones' => ['%email%', '%e mail%', '%correo%', '%mail%'], 'titular' => true],
        'calle'    => ['patrones' => ['%calle%', '%direccion%', '%domicilio%'], 'titular' => true,
                       'excluir' => ['%numero%', '%n', '%nro%', '%depto%', '%comuna%', '%region%', '%ciudad%', '%correo%', '%electronica%']],
        'numero'   => ['patrones' => ['%numero%calle%', '%numero%domicilio%', '%numero%direccion%', '%calle% n', '%domicilio% n', '%direccion% n', '%calle%nro%', 'numero', 'nro', 'n'], 'titular' => true,
                       'excluir' => ['%documento%', '%serie%', '%cuenta%', '%poliza%', '%empleado%', '%agente%', '%telefono%', '%celular%']],
        'comuna'   => ['patrones' => ['%comuna%'], 'titular' => true],
        'region'   => ['patrones' => ['%region%'], 'titular' => true],

        // Cotización
        'capital'   => ['patrones' => ['%capital%', '%monto%asegurado%', '%suma%asegurada%']],
        'prima'     => ['patrones' => ['%prima%']],
        'plan'      => ['patrones' => ['%plan%'], 'excluir' => ['%tipo%']],
        'tipo_plan' => ['patrones' => ['%tipo%de%plan%', '%tipo%plan%']],
        'cobertura' => ['patrones' => ['%cobertura%'], 'excluir' => ['%capital%', '%moneda%', '%prima%', '%tope%']], // todos los campos marcados

        // Vía de cobro
        'forma_pago'      => ['patrones' => ['%forma%de%pago%', '%via%de%cobro%', '%medio%de%pago%', '%tipo%via%']],
        'rut_empleador' => ['patrones' => ['%rut%empleador%', '%rut%empresa%', '%rut%entidad%pagadora%', '%lugar%cierre%rut%', '%empresa%rut%', '%empleador%rut%']],
        // Índice del empleador en un campo aparte (si no viene como "Rut-Dv/Índice").
        'indice_empleador' => ['patrones' => ['%lugar%cierre%indice%', '%empresa%indice%', '%empleador%indice%', '%indice%empleador%', 'indice']],
        'numero_cuenta'   => ['patrones' => ['%numero%cuenta%', '%n%cuenta%', '%nro%cuenta%', '%cuenta%'], 'excluir' => ['%tipo%']],
        'banco'           => ['patrones' => ['%banco%']],
        'numero_empleado' => ['patrones' => ['%numero%empleado%', '%n%empleado%', '%codigo%empleado%', '%ficha%']],

        // Venta
        'agente' => ['patrones' => ['%codigo%agente%', '%cod%agente%', '%numero%agente%', '%nro%agente%', '%agente%codigo%', '%vendedor%codigo%', '%codigo%vendedor%', 'agente']],
        // Título genérico ("Código") que se toma como código del agente sólo si está en la
        // sección del agente o justo después de un campo del agente (agente_contexto).
        'agente_codigo' => ['patrones' => ['codigo', 'cod', 'codigo vendedor', 'nro', 'numero']],
        'agente_contexto' => ['patrones' => ['%agente%', '%vendedor%', '%ejecutivo%venta%', '%corredor%']],
        'id_operaciones'   => ['patrones' => ['%id%operaciones%', '%operaciones%']],
        'fecha_cotizacion' => ['patrones' => ['%fecha%cotizacion%', '%fecha%solicitud%', '%fecha%propuesta%', '%fecha%firma%', 'fecha']],
        'tipo_venta'       => ['patrones' => ['%tipo%venta%']],
        'tipo_flujo'       => ['patrones' => ['%tipo%flujo%']],
        'consentimiento_segunda_poliza' => ['patrones' => ['%consentimiento%segunda%poliza%', '%segunda%poliza%']],

        // Declaración de salud (DSS)
        'prevision'    => ['patrones' => ['%prevision%', '%sistema%salud%'], 'excluir' => ['%tramo%']],
        'tramo_fonasa' => ['patrones' => ['%tramo%']],
        'peso'         => ['patrones' => ['%peso%']],
        'estatura'     => ['patrones' => ['%estatura%', '%altura%', '%talla%']],
    ],

    /*
    | Asegurados dependientes (Cotizacion.AseguradosDependientes[]) y beneficiarios.
    | Se agrupan por fila: "Dependientes › Nombre (fila 2)" o "Dependiente 2 › Nombre".
    */
    'grupos' => [
        'dependientes'  => ['%dependiente%', '%asegurado%adicional%', '%carga%', '%grupo%familiar%', '%asegurados%'],
        'beneficiarios' => ['%beneficiario%'],
    ],
    'columnas_grupo' => [
        'rut'              => ['%rut%'],
        'apellido_paterno' => ['%apellido%paterno%', '%primer%apellido%'],
        'apellido_materno' => ['%apellido%materno%', '%segundo%apellido%'],
        'nombre'           => ['%nombres%', '%nombre%'],
        'fecha_nacimiento' => ['%fecha%nacimiento%', '%nacimiento%'],
        'sexo'             => ['%sexo%', '%genero%'],
        'tipo_asegurado'   => ['%tipo%asegurado%'],
        'parentesco'       => ['%parentesco%', '%relacion%', '%vinculo%'],
        'porcentaje'       => ['%porcentaje%', '%participacion%'],
    ],

    // Datos que deben venir; si faltan se informan en "Errores" (el JSON se genera igual).
    'obligatorios' => [
        'Titular.Rut', 'Titular.Nombre', 'Titular.ApellidoPaterno', 'Titular.FechaNacimiento',
        'Titular.Sexo.TipoID', 'Cotizacion.Plan.ID', 'TipoVentaID', 'TipoFlujoID', 'ViaCobro.TipoVia.TipoID',
    ],
];
