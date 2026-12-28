<?php

namespace App\Services\FormReader\Cotizacion;

use App\Models\FormDocument;
use App\Models\FormField;
use App\Services\FormReader\Catalogos\CatalogoMatcher;
use App\Services\FormReader\Catalogos\CatalogoRepositorio;
use App\Services\FormReader\Catalogos\FormCatalogResolver;
use App\Support\FormReader\CamposDuplicados;
use App\Support\FormReader\Rut;
use App\Support\FormReader\Texto;
use App\Support\FormReader\ValidadorFecha;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Throwable;
use App\Services\FormReader\Catalogos\IndiceEmpresa;

/**
 * Arma el JSON "Cotización" a partir de los campos transcritos de un documento y de los
 * catálogos de la tabla auxiliares.
 *
 * Estructura: contrato Venta/Ingresar de la API Emisión Póliza (Protección Familiar),
 * "Guía de Integración API – Serviex v1.0" (03/12/2026), planes 241, 106, 1, 2 y 252.
 * El mismo arreglo se descarga como JSON/Excel y se envía a la API (EmisionPolizaApi).
 *
 * Reglas configurables en la tabla configuraciones (grupo form_reader_cotizacion, ver
 * CotizacionConfiguracion). Los datos que no se
 * encuentran quedan en null y, si son obligatorios, se informan en "Errores".
 */
class CotizacionJsonBuilder
{
    /** @var Collection<int, array{key:string, norm:string, value:string, field:FormField}> */
    private Collection $campos;

    private array $cfg;

    /** Observaciones del armado (dato sin coincidencia en catálogo, valor por defecto aplicado, etc.). No impiden el envío. */
    private array $avisos = [];

    /**
     * Errores bloqueantes: datos obligatorios vacíos o inválidos que el revisor debe corregir a mano.
     * Con alguno de estos, la cotización no se envía a la API Emisión Póliza.
     */
    private array $bloqueantes = [];

    /** Prefijo de los errores bloqueantes dentro de "Errores". */
    public const PREFIJO_BLOQUEANTE = 'BLOQUEANTE: ';

    /** Campo "Indice Empresa" del documento (null en documentos anteriores a ese campo). */
    private ?FormField $campoIndiceEmpresa = null;

    /**
     * Todos los campos del último armado (también los vacíos), para ubicar la página de cada
     * error o aviso (paginasDeMensajes()).
     *
     * @var array<int, array{key: string, norm: string, value: string, page: int}>
     */
    private array $todosCampos = [];

    public function __construct(
        private readonly CatalogoMatcher $matcher,
        private readonly FormCatalogResolver $resolver,
        private readonly CotizacionConfiguracion $configuracion,
        private readonly CatalogoRepositorio $repositorio,
    ) {
    }

    /**
     * Campos de la pantalla de revisión (arrays key/value/page/catalogo_id/id, en el orden en que se
     * muestran) como FormField sin guardar, para armar() en vivo. No toca la base de datos.
     *
     * @return array<int, FormField>
     */
    public static function camposDePantalla(array $campos): array
    {
        $lista = [];
        $posicion = 0;
        foreach ($campos as $c) {
            $f = new FormField;
            $f->forceFill([
                'id'          => $c['id'] ?? null,
                'key'         => trim((string) ($c['key'] ?? '')),
                'value'       => (string) ($c['value'] ?? ''),
                'page_number' => (int) ($c['page'] ?? 0),
                'position'    => $posicion++,
                'catalogo_id' => ($c['catalogo_id'] ?? '') !== '' ? (string) $c['catalogo_id'] : null,
            ]);
            $lista[] = $f;
        }

        return $lista;
    }

    /**
     * Ruta del JSON (o etiqueta del mensaje) → datos de configuraciones cuyos campos la originan.
     * Se usa para ubicar en qué página del formulario está cada error o aviso.
     */
    private const DATOS_POR_RUTA = [
        'fechacotizacion'             => ['fecha_cotizacion'],
        'idoperaciones'               => ['id_operaciones'],
        'tipoventaid'                 => ['tipo_venta'],
        'tipoflujoid'                 => ['tipo_flujo', 'plan'],
        'agenteid'                    => ['agente', 'agente_codigo'],
        'rutagente'                   => ['agente', 'agente_codigo'],
        'consentimientosegundapoliza' => ['consentimiento_segunda_poliza'],
        'titular rut'                 => ['titular_rut'],
        'titular numerodocumento'     => ['titular_documento'],
        'titular nombre'              => ['titular_nombres', 'titular_nombre_completo'],
        'titular apellidopaterno'     => ['titular_apellido_paterno', 'titular_nombre_completo'],
        'titular apellidomaterno'     => ['titular_apellido_materno', 'titular_nombre_completo'],
        'titular fechanacimiento'     => ['titular_fecha_nacimiento'],
        'titular sexo'                => ['titular_sexo'],
        'titular estadocivil'         => ['titular_estado_civil'],
        'titular ocupacion'           => ['titular_ocupacion'],
        'cotizacion capital'          => ['capital'],
        'cotizacion prima'            => ['prima'],
        'cotizacion plan'             => ['plan'],
        'cotizacion tipoplanid'       => ['tipo_plan', 'plan'],
        'cotizacion coberturas'       => ['cobertura'],
        'dpsoncologica'               => ['plan'],
        'datoscontacto email'         => ['email'],
        'datoscontacto telefono'      => ['telefono'],
        'direccion calle'             => ['calle'],
        'direccion numero'            => ['numero', 'calle'],
        'direccion comuna'            => ['comuna'],
        'direccion region'            => ['region', 'comuna'],
        'direccion'                   => ['calle', 'comuna'],
        'viacobro tipovia'            => ['forma_pago'],
        'viacobro bancoid'            => ['banco'],
        'viacobro numerocuenta'       => ['numero_cuenta'],
        'viacobro numeroempleado'     => ['numero_empleado'],
        'viacobro indice'             => ['indice_empleador', 'rut_empleador'],
        'viacobro'                    => ['rut_empleador'],
    ];

    /**
     * Páginas del formulario de cada mensaje (bloqueante o aviso) del último armado, para que el
     * revisor sepa dónde mirar. Se buscan, en este orden:
     *  1. el campo citado entre comillas (nombre o valor) en el mensaje;
     *  2. la fila del grupo ("Beneficiario 2: …", "Dependiente 1: …"), y su columna si se nombra;
     *  3. el dato de la ruta del JSON ("Cotizacion.Prima", "Falta el dato Titular.Rut").
     * Se consideran también los campos vacíos ("Falta el dato…" apunta al campo sin valor).
     *
     * @param  array<int, string>  $mensajes
     * @return array<int, array<int, int>>  [índice del mensaje => páginas ordenadas]
     */
    public function paginasDeMensajes(array $mensajes): array
    {
        $resultado = [];
        foreach ($mensajes as $i => $mensaje) {
            try {
                $resultado[$i] = $this->paginasDeMensaje((string) $mensaje);
            } catch (Throwable) {
                $resultado[$i] = [];
            }
        }

        return $resultado;
    }

    /** @return array<int, int> */
    private function paginasDeMensaje(string $mensaje): array
    {
        $campos = $this->todosCampos;
        // Texto antes del primer ":" (o tras "Falta el dato"): "Beneficiario 1", "Cotizacion.Prima"…
        $prefijo = preg_match('/^falta el dato\s+([^\s.,;]+(?:\.[^\s.,;]+)*)/iu', $mensaje, $m)
            ? $m[1]
            : (string) strtok($mensaje, ':');
        $ruta = Texto::normalizar(str_replace('.', ' ', $prefijo));

        // 1) Citas entre comillas que corresponden a un nombre o valor de campo.
        $citados = [];
        if (preg_match_all('/"([^"]{2,200})"/u', $mensaje, $mm)) {
            foreach ($mm[1] as $cita) {
                $n = Texto::normalizar($cita);
                $nSinIndice = Texto::normalizar(explode('/', $cita)[0]);
                if (mb_strlen($n) < 3) {
                    continue;
                }
                foreach ($campos as $k => $c) {
                    $v = Texto::normalizar($c['value']);
                    if ($c['norm'] === $n || ($v !== '' && ($v === $n || Texto::normalizar(explode('/', $c['value'])[0]) === $nSinIndice))) {
                        $citados[$k] = $c;
                    }
                }
            }
        }

        // 2) Fila de un grupo: "Beneficiario 2", "Dependiente 1".
        $grupo = null;
        $fila = null;
        if (preg_match('/^(beneficiario|dependiente)s?\s+(\d+)/u', Texto::normalizar($prefijo), $g)) {
            $grupo = $g[1] === 'beneficiario' ? 'beneficiarios' : 'dependientes';
            $fila = (int) $g[2];
        } elseif (str_starts_with($ruta, 'beneficiarios')) {
            $grupo = 'beneficiarios';
        }
        $delGrupo = [];
        if ($grupo !== null) {
            $patrones = (array) ($this->cfg['grupos'][$grupo] ?? []);
            foreach ($campos as $k => $c) {
                if (! $this->calzaAlguno($c['norm'], $patrones)) {
                    continue;
                }
                if ($fila !== null) {
                    $n = preg_match('/\bfila (\d+)\b/', $c['norm'], $mf) || preg_match('/\b(?:dependientes?|asegurados?|cargas?|beneficiarios?)\s+(\d+)\b/', $c['norm'], $mf)
                        ? (int) $mf[1] : null;
                    if ($n !== $fila) {
                        continue;
                    }
                }
                $delGrupo[$k] = $c;
            }
            // Si el mensaje nombra la columna (FechaNacimiento, Rut, porcentaje…), sólo esa.
            $columna = $this->columnaDeMensaje($mensaje);
            if ($columna !== null) {
                $patronesCol = (array) ($this->cfg['columnas_grupo'][$columna] ?? []);
                $soloColumna = array_filter($delGrupo, fn ($c) => $this->calzaAlguno(Texto::normalizar(FormCatalogResolver::ultimaParte($c['key'])), $patronesCol)
                    || ($columna === 'porcentaje' && str_contains(FormCatalogResolver::ultimaParte($c['key']), '%')));
                $delGrupo = $soloColumna ?: $delGrupo;
            }
            // Las citas ambiguas (mismo valor en beneficiario y dependiente) se quedan con las del grupo.
            if ($citados !== [] && ($comunes = array_intersect_key($citados, $delGrupo)) !== []) {
                $citados = $comunes;
            }
        }

        $elegidos = $citados ?: $delGrupo;

        // 3) Declaración de salud: previsión/tramo o las preguntas nombradas ("pregunta A").
        if ($elegidos === [] && str_starts_with($ruta, 'respuestasdss')) {
            $texto = Texto::normalizar($mensaje);
            if (preg_match('/prevision|tramo|salud|isapre|fonasa/', $texto)) {
                $elegidos = $this->camposDelDato('prevision', $campos) + $this->camposDelDato('tramo_fonasa', $campos);
            } elseif (preg_match('/preguntas?\s+([A-Z0-9][A-Z0-9 ,y]*)/u', $mensaje, $mp)) {
                $nombradas = array_filter(array_map('trim', preg_split('/[,\s]+|\by\b/u', $mp[1]) ?: []));
                foreach ((array) ($this->cfg['dss']['preguntas'] ?? []) as $pregunta) {
                    if (! in_array((string) ($pregunta['letra'] ?? ''), $nombradas, true) && ! in_array((string) ($pregunta['id'] ?? ''), $nombradas, true)) {
                        continue;
                    }
                    foreach ($campos as $k => $c) {
                        if ($this->calzaAlguno($c['norm'], (array) ($pregunta['patrones'] ?? []))) {
                            $elegidos[$k] = $c;
                        }
                    }
                }
            }

            return $this->paginasOrdenadas($elegidos);   // una pregunta que no está en el formulario no tiene página
        }

        // 4) Dato de la ruta del JSON.
        if ($elegidos === []) {
            foreach (self::DATOS_POR_RUTA as $clave => $datos) {
                if ($ruta === $clave || str_starts_with($ruta, $clave.' ')) {
                    foreach ($datos as $dato) {
                        $elegidos += $this->camposDelDato($dato, $campos);
                    }
                    if ($elegidos !== []) {
                        break;
                    }
                }
            }
        }

        return $this->paginasOrdenadas($elegidos);
    }

    /** @return array<int, int> páginas distintas, ordenadas (máximo 5) */
    private function paginasOrdenadas(array $campos): array
    {
        $paginas = array_values(array_unique(array_filter(array_map(fn ($c) => (int) $c['page'], $campos))));
        sort($paginas);

        return array_slice($paginas, 0, 5);
    }

    /** Columna de grupo que nombra el mensaje ("FechaNacimiento" → fecha_nacimiento). */
    private function columnaDeMensaje(string $mensaje): ?string
    {
        $t = Texto::normalizar($mensaje);

        return match (true) {
            str_contains($t, 'fechanacimiento') || str_contains($t, 'fecha de nacimiento') => 'fecha_nacimiento',
            str_contains($t, 'porcentaje')                                                => 'porcentaje',
            str_contains($t, 'parentesco')                                                => 'parentesco',
            str_contains($t, 'sexo')                                                      => 'sexo',
            (bool) preg_match('/\brut\b/', $t)                                           => 'rut',
            str_contains($t, 'nombre') || str_contains($t, 'apellido')                    => 'nombre',
            str_contains($t, 'email') || str_contains($t, 'correo')                       => 'email',
            str_contains($t, 'telefono')                                                  => 'telefono',
            default                                                                       => null,
        };
    }

    /**
     * Campos (también vacíos) que calzan con los patrones de un dato de configuraciones.
     *
     * @return array<int, array{key: string, norm: string, value: string, page: int}>
     */
    private function camposDelDato(string $dato, array $campos): array
    {
        $def = $this->cfg['datos'][$dato] ?? null;
        if (! is_array($def)) {
            return [];
        }
        $excluir = (array) ($def['excluir'] ?? []);
        if ($def['titular'] ?? false) {
            $excluir = array_merge($excluir, (array) ($this->cfg['excluir_titular'] ?? []));
        }
        $encontrados = [];
        foreach ((array) ($def['patrones'] ?? []) as $patron) {
            foreach ($campos as $k => $c) {
                if ($c['norm'] !== '' && FormCatalogResolver::calza($c['norm'], (string) $patron) && ! $this->calzaAlguno($c['norm'], $excluir)) {
                    $encontrados[$k] = $c;
                }
            }
            if ($encontrados !== []) {
                break;   // el primer patrón que encuentra algo manda (como campo())
            }
        }

        return $encontrados;
    }

    /** JSON Cotización (descarga JSON/Excel y envío a la API). */
    public function build(FormDocument $document): array
    {
        return $this->armar($document)['json'];
    }

    /**
     * Arma el JSON y separa los errores:
     *   json        → el JSON; "Errores" lista primero los bloqueantes (con el prefijo "BLOQUEANTE: ") y luego los avisos.
     *   bloqueantes → datos que hay que corregir antes de enviar a la API.
     *   avisos      → observaciones que no impiden el envío.
     *
     * Con $campos (FormField sin guardar, ver camposDePantalla()) se arma con lo que el revisor tiene
     * en pantalla en vez de lo guardado: validación en vivo del editor (punto 3.5).
     *
     * @param  iterable<FormField>|null  $campos
     * @return array{json: array, bloqueantes: array<int, string>, avisos: array<int, string>}
     */
    public function armar(FormDocument $document, ?iterable $campos = null): array
    {
        // Parámetros desde la tabla configuraciones (antes config/form_reader_cotizacion.php).
        $this->cfg = $this->configuracion->cargar();
        $this->avisos = [];
        $this->bloqueantes = [];
        $todos = $campos !== null
            ? collect($campos)->values()
            : $document->fields()->orderBy('page_number')->orderBy('position')->get();
        $this->todosCampos = $todos->map(fn (FormField $f) => [
            'key'   => (string) $f->key,
            'norm'  => Texto::normalizar($f->key),
            'value' => (string) $f->value,
            'page'  => (int) ($f->page_number ?? 0),
        ])->values()->all();
        // Campo adicional "Indice Empresa" (aunque esté vacío): define ViaCobro.Indice.
        $this->campoIndiceEmpresa = $todos->first(fn (FormField $f) => IndiceEmpresa::esCampo($f->key));
        $this->campos = $todos
            ->reject(fn (FormField $f) => IndiceEmpresa::esCampo($f->key))
            ->map(fn (FormField $f) => [
                'key'   => (string) $f->key,
                'norm'  => Texto::normalizar($f->key),
                'value' => self::limpiarOcr((string) $f->value),
                'field' => $f,
            ])
            ->filter(fn ($c) => $c['value'] !== '' && $c['value'] !== '[Firma]')
            ->values();

        // Campos repetidos (mismo nombre): con valores distintos el JSON podría tomar el equivocado.
        $this->validarDuplicados();

        $fechaLeida = $this->fecha($this->valor('fecha_cotizacion'), 'FechaCotizacion');
        if ($fechaLeida === null) {
            $this->avisos[] = 'FechaCotizacion: no se leyó en el formulario; se usó la fecha de carga del documento.';
        } elseif ($fechaLeida->greaterThan(CarbonImmutable::now()->startOfDay())) {
            $this->avisos[] = 'FechaCotizacion: '.$fechaLeida->format('d/m/Y').' es una fecha futura; revise el formulario.';
        } elseif ($fechaLeida->lessThan(CarbonImmutable::now()->subYear()->startOfDay())) {
            $this->avisos[] = 'FechaCotizacion: '.$fechaLeida->format('d/m/Y').' tiene más de un año de antigüedad; revise el formulario.';
        }
        $fechaCotizacion = $fechaLeida ?? CarbonImmutable::parse($document->created_at ?? 'now')->startOfDay();

        $fijos = $this->cfg['fijos'] ?? [];
        $defecto = $this->cfg['por_defecto'] ?? [];

        // ---- Agente (AgenteID, RutAgente y RutDvAgente desde el catálogo "agentes") ----
        $agente = $this->agente();

        // ---- Plan: sus parámetros (TipoFlujoID, TipoPlanID, nombre, coberturas) según la guía ----
        $plan = $this->plan();
        $planCfg = $plan['ID'] !== null ? ($this->cfg['planes'][(string) $plan['ID']] ?? null) : null;
        if ($plan['ID'] !== null && $planCfg === null) {
            $this->avisos[] = "Cotizacion.Plan.ID: el plan {$plan['ID']} no tiene parámetros en la configuración (subgrupo planes); la guía cubre los planes "
                .implode(', ', array_keys((array) ($this->cfg['planes'] ?? []))).'.';
        }
        if (! empty($planCfg['Nombre'])) {
            $plan['Nombre'] = $planCfg['Nombre'];   // nombre comercial de la guía
        }

        // ---- Titular ----
        [$nombreTitular, $paternoTitular, $maternoTitular] = $this->nombreTitular();
        [$rutTitular, $dvTitular] = $this->rut($this->valor('titular_rut'), 'Titular.Rut');
        $ocupacion = $this->catalogo('ocupaciones', 'titular_ocupacion')
            ?? $this->porDefecto('ocupaciones', 'ocupacion_id', 'Titular.Ocupacion');
        $emailTitular = $this->email($this->valor('email'));

        // ---- Personas: beneficiarios y dependientes (asegurados adicionales) ----
        $beneficiarios = ($this->cfg['incluir_beneficiarios'] ?? true) ? $this->beneficiarios($emailTitular) : [];
        $dependientes = $this->dependientes($fechaCotizacion, $emailTitular, $beneficiarios);

        $json = [
            'IdOrigenCotizacion'          => $this->entero($fijos['IdOrigenCotizacion'] ?? 1035),
            'IdentificadorExterno'        => mb_strtoupper((string) $document->uuid), // GUID de la venta, siempre en mayúsculas
            'TipoFlujoID'                 => $this->idCatalogo('tipo_flujo', 'tipo_flujo')
                ?? $this->entero($planCfg['TipoFlujoID'] ?? null)
                ?? $this->entero($defecto['TipoFlujoID'] ?? null),
            'TipoVentaID'                 => $this->idCatalogo('tipo_venta', 'tipo_venta') ?? $this->entero($defecto['TipoVentaID'] ?? null),
            'AgenteID'                    => $this->entero($agente['id'] ?? null),
            'IdOperaciones'               => $this->enteroLeido($this->valor('id_operaciones'), 'IdOperaciones') ?? $this->entero($defecto['IdOperaciones'] ?? null),
            'RutAgente'                   => $this->entero($agente['fila']['valor_2'] ?? null),
            'RutDvAgente'                 => $agente['fila']['valor_3'] ?? null,
            'FechaCotizacion'             => $this->iso($fechaCotizacion),
            'ConsentimientoSegundaPoliza' => $this->booleano($this->valor('consentimiento_segunda_poliza'), (bool) ($fijos['ConsentimientoSegundaPoliza'] ?? false)),
            'ViaCobro'                    => $this->viaCobro(),
            'Titular'                     => [
                'Rut'               => $rutTitular,
                'RutDV'             => $dvTitular,
                // Sin número de serie en el formulario: valor por defecto (los ejemplos de la guía envían "0").
                'NumeroDocumento'   => $this->valor('titular_documento') ?? $this->texto($defecto['NumeroDocumento'] ?? null),
                'Nombre'            => $nombreTitular,
                'ApellidoPaterno'   => $paternoTitular,
                'ApellidoMaterno'   => $maternoTitular,
                'FechaNacimiento'   => $this->iso($this->fechaNacimiento($this->valor('titular_fecha_nacimiento'), 'Titular.FechaNacimiento')),
                'ActividadRiesgosa' => $this->enteroConSigno($fijos['ActividadRiesgosa'] ?? -1),
                'Sexo'              => $this->tipo($this->catalogo('sexo', 'titular_sexo')),
                'EstadoCivil'       => $this->tipo($this->catalogo('estado_civil', 'titular_estado_civil')),
                'Ocupacion'         => $this->ocupacion($ocupacion),
            ],
            'Cotizacion' => [
                // Número con formato chileno: "25.000." → 25000; "25.000,50" → bloqueante (la API recibe enteros).
                'Capital'                 => $this->enteroLeido($this->valor('capital'), 'Cotizacion.Capital'),
                'Plan'                    => $plan,
                'AseguradosDependientes'  => array_map(fn ($d) => $d['asegurado'], $dependientes),
                'Prima'                   => $this->decimalLeido($this->valor('prima'), 'Cotizacion.Prima'),
                'TipoPlanID'              => $this->idCatalogo('tipo_plan', 'tipo_plan')
                    ?? $this->entero($planCfg['TipoPlanID'] ?? null)
                    ?? $this->entero($defecto['TipoPlanID'] ?? null),
                // Plan modular (241): lista por tipo de asegurado. Resto de los planes: null (no [] ni omitir).
                'CoberturasSeleccionadas' => ($planCfg['Coberturas'] ?? false) ? $this->coberturasSeleccionadas() : null,
            ],
            // La API recibe "beneficiarios" con sus propiedades en camelCase (ejemplos de la guía).
            'beneficiarios' => $beneficiarios,
            'Dependientes'  => array_map(fn ($d) => $d['dependiente'], $dependientes),
            'Direccion'     => $this->direccion(),
            'RespuestasDss' => $this->respuestasDss(),
            'DpsOncologica' => ['Dependientes' => [], 'EnfermedadesRespuestas' => [], 'SeccionesDps' => []],
            'DatosContacto' => [
                'Telefono' => $this->telefono($this->valor('telefono'), 'DatosContacto.Telefono'),
                'Email'    => $emailTitular,
            ],
            'Errores' => null,
        ];

        $this->validarReglasGuia($json);

        // ---- Errores: obligatorios faltantes + avisos ----
        // general.obligatorios + los de la guía (subgrupo obligatorios, por sección).
        $obligatorios = (array) ($this->cfg['obligatorios'] ?? []);
        foreach ((array) ($this->cfg['obligatorios_guia'] ?? []) as $rutas) {
            $obligatorios = array_merge($obligatorios, (array) $rutas);
        }
        $faltantes = [];
        foreach (array_unique($obligatorios) as $ruta) {
            if (data_get($json, $ruta) === null || data_get($json, $ruta) === '') {
                $faltantes[] = "Falta el dato {$ruta}.";
            }
        }
        $bloqueantes = array_values(array_unique(array_merge($faltantes, $this->bloqueantes)));
        $avisos = array_values(array_diff(array_unique($this->avisos), $bloqueantes));

        $errores = array_merge(array_map(fn ($e) => self::PREFIJO_BLOQUEANTE.$e, $bloqueantes), $avisos);
        $json['Errores'] = $errores ?: null;

        return ['json' => $json, 'bloqueantes' => $bloqueantes, 'avisos' => $avisos];
    }

    /** Registra un error bloqueante (dato que se debe corregir a mano antes de enviar). */
    private function bloquear(string $mensaje): void
    {
        $this->bloqueantes[] = $mensaje;
    }

    /**
     * Campos con el mismo nombre (punto 3.3). Mismo valor: aviso. Valores distintos: bloqueante
     * (general.duplicados_bloquean = false lo deja como aviso).
     */
    private function validarDuplicados(): void
    {
        try {
            $lista = $this->campos->map(fn ($c) => [
                'key'   => $c['key'],
                'value' => $c['value'],
                'page'  => (int) ($c['field']->page_number ?? 0),
            ])->all();

            foreach (CamposDuplicados::grupos($lista) as $g) {
                $paginas = 'pág. '.implode(', ', $g['paginas']);
                if (! $g['distintos']) {
                    $this->avisos[] = "Campo duplicado \"{$g['key']}\" ({$paginas}) con el mismo valor: elimine el que sobra.";
                    continue;
                }
                $valores = implode(' / ', array_map(fn ($v) => '"'.mb_substr($v, 0, 40).'"', $g['valores']));
                $mensaje = "Campo duplicado \"{$g['key']}\" ({$paginas}) con valores distintos: {$valores}. Elimine el que no corresponde.";
                if ($this->cfg['duplicados_bloquean'] ?? true) {
                    $this->bloquear($mensaje);
                } else {
                    $this->avisos[] = $mensaje;
                }
            }
        } catch (Throwable $e) {
            $this->avisos[] = 'No se pudieron revisar los campos duplicados: '.mb_substr($e->getMessage(), 0, 150);
        }
    }

    /**
     * Fila de un catálogo indicada como valor por defecto en configuraciones (subgrupo por_defecto),
     * con el mismo formato que devuelve el buscador ({id, glosa, fila}). Agrega un aviso.
     */
    private function porDefecto(string $catalogo, string $parametro, string $dato): ?array
    {
        $id = $this->cfg['por_defecto'][$parametro] ?? null;
        if ($id === null || $id === '') {
            return null;
        }
        try {
            $fila = $this->repositorio->porId($catalogo, (string) $id);
        } catch (Throwable) {
            $fila = null;
        }
        if ($fila === null) {
            $this->avisos[] = "{$dato}: el valor por defecto {$id} (por_defecto.{$parametro}) no existe en el catálogo {$catalogo}.";

            return null;
        }
        $this->avisos[] = "{$dato}: no se reconoció en el formulario; se usó el valor por defecto \"{$fila['key']}\" ({$id}).";

        return ['id' => (string) $fila['valor_1'], 'glosa' => (string) $fila['key'], 'fila' => $fila, 'por_defecto' => true];
    }

    /**
     * Limpia el texto leído por el OCR: quita caracteres invisibles (espacio de ancho cero,
     * BOM, guiones suaves) y espacios repetidos.
     */
    public static function limpiarOcr(string $valor): string
    {
        $v = preg_replace('/[\x{200B}-\x{200D}\x{2060}\x{FEFF}\x{00AD}]/u', '', $valor) ?? $valor;
        $v = preg_replace('/[\x{00A0}\s]+/u', ' ', $v) ?? $v;

        return trim($v);
    }

    /**
     * Reglas de la guía de integración que no dependen de un solo campo.
     * No cambian el JSON: sólo agregan avisos en "Errores".
     */
    private function validarReglasGuia(array $json): void
    {
        $tipoVia = $json['ViaCobro']['TipoVia']['TipoID'] ?? null;
        $validas = array_map('intval', (array) ($this->cfg['tipo_via_validas'] ?? [365, 366]));
        if ($tipoVia !== null && $validas !== [] && ! in_array((int) $tipoVia, $validas, true)) {
            $this->avisos[] = "ViaCobro.TipoVia.TipoID: {$tipoVia} no es un medio de cobro válido para la API (".implode(' o ', $validas).').';
        }

        // Montos e IDs que no pueden ir en 0.
        foreach (['Cotizacion.Capital', 'Cotizacion.Prima', 'Cotizacion.TipoPlanID'] as $ruta) {
            $v = data_get($json, $ruta);
            if ($v !== null && $v <= 0) {
                $this->bloquear("{$ruta}: no puede ser 0; ingrese el valor del formulario.");
            }
        }

        if (($rut = $json['Titular']['Rut'] ?? null) !== null && $rut < 1000000) {
            $this->bloquear('Titular.Rut: debe ser mayor o igual a 1.000.000.');
        }

        // Beneficiarios: la suma de los porcentajes debe ser 100.
        if ($json['beneficiarios'] !== []) {
            $porcentajes = array_map(fn ($b) => (int) ($b['porcentaje'] ?? 0), $json['beneficiarios']);
            $suma = array_sum($porcentajes);
            if ($suma !== 100) {
                $detalle = count($porcentajes) > 1 ? ' ('.implode(' + ', $porcentajes).')' : '';
                $this->bloquear("Beneficiarios: la suma de los porcentajes es {$suma}{$detalle}; debe ser 100.");
            }
        }

        // DPS oncológica: el formulario no la trae; el plan oncológico puede requerirla.
        $planId = $json['Cotizacion']['Plan']['ID'] ?? null;
        $conDps = array_map('intval', (array) ($this->cfg['planes_con_dps'] ?? [252]));
        if ($planId !== null && in_array((int) $planId, $conDps, true)) {
            $this->avisos[] = "DpsOncologica: el plan {$planId} puede requerir la declaración oncológica y el formulario no la trae; se envía vacía.";
        }
    }

    /* =================================================================
     | Secciones
     * ================================================================= */

    /**
     * Nombre y apellidos del titular.
     *
     * Si el formulario los trae en campos separados se usan esos. Lo que falte se completa
     * desde el campo "Nombre Completo" (dato titular_nombre_completo), por ejemplo
     * "1. Asegurable Titular › Nombre Completo" = "VICTORIA PAZ SALAS GONZALEZ." (ver separarNombre()).
     *
     * @return array{0: ?string, 1: ?string, 2: ?string}
     */
    private function nombreTitular(): array
    {
        $nombre = $this->valor('titular_nombres');
        $paterno = $this->valor('titular_apellido_paterno');
        $materno = $this->valor('titular_apellido_materno');

        if ($nombre !== null && $paterno !== null && $materno !== null) {
            return [$nombre, $paterno, $materno];
        }

        [$dNombre, $dPaterno, $dMaterno] = $this->separarNombre($this->valor('titular_nombre_completo'));

        return [$nombre ?? $dNombre, $paterno ?? $dPaterno, $materno ?? $dMaterno];
    }

    /**
     * Separa un nombre completo:
     *   - se eliminan los puntos y se separa por espacios;
     *   - apellidos: las dos últimas palabras. Cuál es el paterno lo define el parámetro
     *     general.paterno_posicion ("ultima" o "penultima"); la otra es el materno;
     *   - nombre: las palabras anteriores a los apellidos.
     *   Con 2 palabras: nombre y apellido paterno. Con 1 palabra: sólo nombre.
     *
     * @return array{0: ?string, 1: ?string, 2: ?string}
     */
    private function separarNombre(?string $completo): array
    {
        if ($completo === null) {
            return [null, null, null];
        }

        $limpio = trim(preg_replace('/\s+/u', ' ', str_replace('.', ' ', $completo)) ?? '');
        $partes = $limpio === '' ? [] : explode(' ', $limpio);
        $n = count($partes);

        if ($n >= 3) {
            $ultima = $partes[$n - 1];
            $penultima = $partes[$n - 2];
            $paternoEsUltima = mb_strtolower((string) ($this->cfg['paterno_posicion'] ?? 'ultima')) !== 'penultima';

            return [
                implode(' ', array_slice($partes, 0, $n - 2)),
                $paternoEsUltima ? $ultima : $penultima,
                $paternoEsUltima ? $penultima : $ultima,
            ];
        }
        if ($n === 2) {
            return [$partes[0], $partes[1], null];
        }

        return [$partes[0] ?? null, null, null];
    }

    /**
     * Titular.Ocupacion desde "Detalle Actividad Laboral" (dato titular_ocupacion):
     *   TipoID      = ID del catálogo ocupaciones (incluye la homologación de valor_3, ej. DOCENTE → PROFESOR);
     *   Glosa       = la ocupación tal como está escrita en el formulario (sin el punto final);
     *   CodigoMigra = código migra del catálogo.
     */
    private function ocupacion(?array $catalogo): array
    {
        $texto = $this->valor('titular_ocupacion');
        $glosa = $texto !== null ? trim(preg_replace('/\s+/u', ' ', rtrim($texto, " .\t")) ?? '') : null;
        if ($glosa !== null && $glosa !== '' && ($this->cfg['glosa_mayusculas'] ?? true)) {
            $glosa = mb_strtoupper($glosa);
        }

        // Ocupación por defecto (no reconocida): se envía la glosa del catálogo ("ACTIVIDAD NO ESPECIFICADA").
        if (! empty($catalogo['por_defecto'])) {
            $glosa = null;
        }

        return [
            'TipoID'      => $this->entero($catalogo['id'] ?? null),
            'Glosa'       => ($glosa !== null && $glosa !== '') ? $glosa : ($this->tipo($catalogo)['Glosa'] ?? null),
            'CodigoMigra' => $this->texto($catalogo['fila']['valor_2'] ?? null),
        ];
    }

    private function viaCobro(): array
    {
        $tipo = $this->catalogo('tipo_via', 'forma_pago') ?? $this->porDefecto('tipo_via', 'tipo_via_id', 'ViaCobro.TipoVia');
        [$rut, $dv, $indice] = $this->empleador();

        return [
            'TipoVia'        => $this->tipo($tipo),
            'Rut'            => $rut,
            'RutDv'          => $dv,
            'BancoID'        => $this->enteroLeido($this->valor('banco'), 'ViaCobro.BancoID') ?? 0, // catálogo de bancos pendiente: sólo si se escribió el código
            'NumeroCuenta'   => $this->valor('numero_cuenta'),
            'Indice'         => $indice,
            'NumeroEmpleado' => $this->enteroLeido($this->valor('numero_empleado'), 'ViaCobro.NumeroEmpleado') ?? 0,
        ];
    }

    /**
     * RUT, DV e índice del empleador (vía de cobro por planilla).
     *
     * El formulario puede traerlos en un solo campo con el formato "Rut-Dv/Índice", por
     * ejemplo "8. Identificación del lugar de cierre, empresa › Rut" = "61.981.240-9/01"
     * (RUT 61981240, DV 9, índice 1), o el índice en un campo aparte (dato "indice_empleador").
     * Los valores escritos mandan; el catálogo via_cobro (key = RUT, valor_2 = índice,
     * valor_3 = DV) completa lo que falte y valida que la combinación exista.
     *
     * Índice: el del campo "Indice Empresa" (lo revisa el usuario en el editor); en documentos
     * sin ese campo, el escrito en el formulario o, si el RUT tiene una sola fila, el de esa
     * fila. Si queda vacío se usa 1.
     *
     * @return array{0: ?int, 1: ?string, 2: ?int}
     */
    private function empleador(): array
    {
        [$rutTexto, $indiceTexto] = $this->separarRutIndice($this->valor('rut_empleador'));
        $indiceTexto ??= $this->valor('indice_empleador');
        $indiceEmpresa = $this->indiceEmpresa($rutTexto);
        if ($indiceEmpresa !== null) {
            $indiceTexto = (string) $indiceEmpresa;
        }
        $digitos = preg_replace('/\D+/', '', (string) $indiceTexto) ?? '';
        $indice = $digitos === '' ? null : (int) $digitos;   // "00" → 0 (el índice 0 es válido)

        [$rut, $dv] = $this->rut($rutTexto, 'ViaCobro.Rut', false);

        $filas = [];
        try {
            $filas = $this->matcher->filasPorRut('via_cobro', $rutTexto);
        } catch (Throwable) {
            $filas = [];
        }

        $fila = null;
        if ($filas !== []) {
            if ($indice !== null) {
                foreach ($filas as $f) {
                    if ((int) $f['valor_2'] === $indice) {
                        $fila = $f;
                        break;
                    }
                }
                if ($fila === null) {
                    $indices = implode(', ', array_map(fn ($f) => (int) $f['valor_2'], $filas));
                    $this->viaCobroFueraDeCatalogo("ViaCobro: el RUT \"{$rutTexto}\" existe en el catálogo via_cobro, pero no con el índice {$indice} (índices de la empresa: {$indices}).");
                }
            } elseif (count($filas) === 1) {
                $fila = $filas[0];
            } else {
                // Varios índices y ninguno indicado: se usa el índice por defecto (1).
                foreach ($filas as $f) {
                    if ((int) $f['valor_2'] === 1) {
                        $fila = $f;
                        break;
                    }
                }
                $fila ??= $filas[0];
                $this->avisos[] = "ViaCobro: el RUT {$rutTexto} tiene ".count($filas).' índices en el catálogo y no se indicó cuál; se usó el índice 1.';
                $indice = 1;
            }
        } elseif ($rut !== null) {
            $this->viaCobroFueraDeCatalogo("ViaCobro: el RUT \"{$rutTexto}\" no existe en el catálogo de vía de cobro (via_cobro); revise el RUT de la empresa.");
        }

        if ($fila !== null) {
            $rut ??= $this->entero(Rut::normalize((string) $fila['key']) ?: null);
            $dv = ($dv !== null && Rut::isValid($rut.$dv)) ? $dv : ($fila['valor_3'] ?? $dv);
            $indice ??= $this->entero($fila['valor_2'] ?? null);
        }

        // Sin índice: 1 por defecto.
        if ($indice === null && $rut !== null) {
            $this->avisos[] = 'ViaCobro.Indice: no se indicó el índice de la empresa (campo "'.IndiceEmpresa::KEY.'" vacío); se usó 1.';
        }

        return [$rut, $dv !== null ? (string) $dv : null, $indice ?? 1];
    }

    /**
     * RUT o índice de la vía de cobro que no están en el catálogo via_cobro (punto 3.1).
     * Bloqueante salvo general.via_cobro_estricto = false (entonces se envía lo escrito, con aviso).
     */
    private function viaCobroFueraDeCatalogo(string $mensaje): void
    {
        if ($this->cfg['via_cobro_estricto'] ?? true) {
            $this->bloquear($mensaje);
        } else {
            $this->avisos[] = $mensaje.' Se usan el RUT y el índice escritos.';
        }
    }

    /**
     * Índice del campo "Indice Empresa": el de la fila de via_cobro elegida en el editor o el
     * número escrito; 1 si el campo está vacío. null si el documento no tiene ese campo.
     * Si la fila elegida es de otro RUT (se corrigió el RUT de la empresa después de elegir el
     * índice), no se usa: vale el número escrito.
     */
    private function indiceEmpresa(?string $rutEmpresa = null): ?int
    {
        $campo = $this->campoIndiceEmpresa;
        if ($campo === null) {
            return null;
        }

        try {
            if ($campo->catalogo_id !== null && $campo->catalogo_id !== ''
                && ($fila = app(IndiceEmpresa::class)->filaPorId((string) $campo->catalogo_id))) {
                $rut = IndiceEmpresa::rutSinDv($rutEmpresa);
                if ($rut === null || (int) Rut::normalize((string) $fila['key']) === $rut) {
                    return (int) $fila['valor_2'];
                }
                $this->avisos[] = 'ViaCobro.Indice: el índice elegido en "'.IndiceEmpresa::KEY.'" es de otra empresa (RUT '.$fila['key'].'); vuelva a elegirlo.';
            }
        } catch (Throwable) {
            // Sin catálogo disponible: se usa el valor escrito.
        }

        // Vacío: manda el índice escrito en el formulario ("/02" o campo "Índice"); si tampoco hay,
        // empleador() usa la fila única del RUT o, con varias, el índice 1 (con aviso).
        return $this->entero($campo->value);
    }

    /**
     * "61.981.240-9/01" → ["61.981.240-9", "01"]; "61.981.240-9" → ["61.981.240-9", null].
     * Acepta como separador del índice "/", "\" o "|".
     *
     * @return array{0: ?string, 1: ?string}
     */
    private function separarRutIndice(?string $valor): array
    {
        if ($valor === null || trim($valor) === '') {
            return [null, null];
        }
        if (preg_match('/^\s*(.+?)\s*[\/\\\\|]\s*(\d{1,4})\s*$/u', $valor, $m)) {
            return [$m[1], $m[2]];
        }

        return [trim($valor), null];
    }

    /** {Nombre, ID} del plan desde el catálogo "plan". El nombre comercial lo pone build() si está configurado. */
    private function plan(): array
    {
        $plan = $this->catalogo('plan', 'plan');

        return [
            'Nombre' => $plan['glosa'] ?? $this->valor('plan'),
            'ID'     => $this->entero($plan['id'] ?? null),
        ];
    }

    /**
     * Dirección del titular.
     *  - Calle y número: si el número viene vacío y la calle lo trae ("pasaje las Hualtatas Nº 16479"),
     *    se separan. Sin número (o "S/N") se envía "0". Se quita el punto final ("1525." → "1525").
     *  - Comuna: catálogo comunas (valor_4 = RegionID). Si no se lee o no se encuentra, se usa la
     *    comuna por defecto (por_defecto.comuna_id, 348 Santiago).
     *  - Región: la de la comuna (RegionID del catálogo comunas y nombre del catálogo regiones).
     *    Si la comuna no trae región, se usa el campo región del formulario.
     */
    private function direccion(): array
    {
        [$calle, $numero] = $this->calleNumero($this->valor('calle'), $this->valor('numero'));

        $comuna = $this->catalogo('comunas', 'comuna') ?? $this->porDefecto('comunas', 'comuna_id', 'Direccion.Comuna');

        $regionId = $this->entero($comuna['fila']['valor_4'] ?? null);
        $regionNombre = $regionId !== null ? $this->glosaPorId('regiones', $regionId) : null;
        if ($regionId === null) {
            $region = $this->catalogo('regiones', 'region');
            $regionId = $this->entero($region['id'] ?? null);
            $regionNombre = $region['glosa'] ?? $this->valor('region');
        }

        return [
            'Calle'    => $calle,
            'Numero'   => $numero,
            'ComunaID' => $this->entero($comuna['id'] ?? null),
            'Comuna'   => $comuna['glosa'] ?? $this->valor('comuna'),
            'RegionID' => $regionId,
            'Region'   => $regionNombre,
        ];
    }

    /**
     * Separa calle y número.
     *   ("pasaje las Hualtatas Nº 16479", null) → ["pasaje las Hualtatas", "16479"]
     *   ("Batalla de Maipú # 208", null)        → ["Batalla de Maipú", "208"]
     *   ("Los Aromos S/N", null)                 → ["Los Aromos", "0"]
     *   ("Av. Francia", "1525.")                 → ["Av. Francia", "1525"]
     *
     * @return array{0: ?string, 1: string}
     */
    private function calleNumero(?string $calle, ?string $numero): array
    {
        $calle = $calle !== null ? trim($calle, " ,.\t") : null;
        $numero = $numero !== null ? trim($numero, " ,.\t") : null;
        $sinNumero = '/\bs\s*\/\s*n\b\.?|\bsin\s+n(?:u|ú)mero\b/iu';

        if (($numero === null || $numero === '') && $calle !== null) {
            if (preg_match($sinNumero, $calle)) {
                $calle = trim(preg_replace($sinNumero, '', $calle) ?? $calle, " ,.\t");
                $numero = '0';
            } elseif (preg_match('/^(.*?\S)\s*(?:,\s*)?(?:n\s*[º°o]\.?|n[uú]mero|nro\.?|#)\s*(\d+[a-z]?)\b(.*)$/iu', $calle, $m)
                || preg_match('/^(.*?\D)\s+(\d{1,6}[a-z]?)(?=\s*(?:,|$|depto|dpto|departamento|casa|block|torre|of\b|oficina))(.*)$/iu', $calle, $m)) {
                // Lo que sigue al número (depto, block) se mantiene en la calle.
                $resto = trim($m[3] ?? '', " ,\t");
                $calle = trim($m[1], " ,\t").($resto !== '' ? ', '.$resto : '');
                $numero = $m[2];
            }
        }

        if ($numero !== null && preg_match($sinNumero, $numero)) {
            $numero = '0';
        }
        if ($numero === null || $numero === '') {
            $numero = '0';
            if ($calle !== null) {
                $this->avisos[] = 'Direccion.Numero: no viene en el formulario; se envía "0".';
            }
        }

        return [$calle !== '' ? $calle : null, $numero];
    }

    /**
     * Cotizacion.CoberturasSeleccionadas del plan modular (241): una entrada por tipo de asegurado
     * con las coberturas marcadas en el formulario.
     *
     *  - La sección del campo define el tipo de asegurado (parámetros coberturas.grupo_{TipoID}):
     *    "5.1 A. Cobertura Base", "B. Cobertura Adicionales", "C. Cobertura Opcionales" → Titular (593);
     *    "D. Cónyuge" → 595; "E. Hijos" → 594; "F. Madre" / "G. Padre" → 1030.
     *  - Sólo cuentan los campos marcados (valor "Marcado", "X", "Sí"...; parámetro coberturas.marcado).
     *    Se ignoran los campos de capital, tope o USRT (coberturas.excluir).
     *  - El nombre de la cobertura (sin "(Marcar)") se busca en el catálogo coberturas; antes se
     *    revisan los alias configurados (coberturas.alias, por ejemplo "oncologico=65").
     *  - El titular siempre lleva las coberturas base/fijas del plan (coberturas.base: 1, 2, 3 y 37)
     *    y debe tener al menos una adicional (si no, se avisa).
     *  - Topes: null. El catálogo de topes no está disponible; si el formulario trae un tope, se avisa.
     */
    private function coberturasSeleccionadas(): array
    {
        $cfg = (array) ($this->cfg['coberturas'] ?? []);
        $grupos = (array) ($cfg['grupos'] ?? []);
        $nombresGrupo = (array) ($cfg['nombres_grupo'] ?? []);
        $marcado = array_map(fn ($v) => Texto::normalizar((string) $v), (array) ($cfg['marcado'] ?? []));
        $excluir = (array) ($cfg['excluir'] ?? []);
        $alias = $this->alias((array) ($cfg['alias'] ?? []));
        $base = array_map('intval', (array) ($cfg['base'] ?? []));
        $titularId = (int) ($cfg['titular_id'] ?? 593);

        /** @var array<int, array<int, array>> $porGrupo [TipoID => [CoberturaId => item]] */
        $porGrupo = [];
        $topes = [];
        $marcadas = [];   // "tipo|nombre" de las coberturas marcadas (para avisar sólo sus topes)

        foreach ($this->campos as $c) {
            $tipoId = $this->grupoCobertura($c['key'], $grupos);
            if ($tipoId === null) {
                continue;
            }
            $nombre = trim(preg_replace('/\([^)]*\)/u', '', FormCatalogResolver::ultimaParte($c['key'])) ?? '');

            // Tope escrito: se revisa al final (sólo importa si la cobertura quedó marcada).
            if ($this->calzaAlguno($c['norm'], ['%tope%'])) {
                $topes[] = [$tipoId.'|'.Texto::normalizar($nombre), $c];
                continue;
            }
            if ($this->calzaAlguno($c['norm'], $excluir) || ! in_array(Texto::normalizar($c['value']), $marcado, true)) {
                continue;
            }
            $marcadas[$tipoId.'|'.Texto::normalizar($nombre)] = true;

            $id = $alias[Texto::normalizar($nombre)] ?? null;
            if ($id === null) {
                try {
                    $m = $this->matcher->buscar('coberturas', $nombre);
                } catch (Throwable) {
                    $m = null;
                }
                $id = $m ? (int) $m['id'] : null;
            }
            if ($id === null) {
                $this->avisos[] = "\"{$c['key']}\": la cobertura \"{$nombre}\" no se encontró en el catálogo coberturas.";
                continue;
            }

            $porGrupo[$tipoId][$id] ??= $this->cobertura($id, $nombre);
        }

        // Topes: el catálogo de topes de la API no está disponible; Topes se envía en null.
        foreach ($topes as [$clave, $c]) {
            if (isset($marcadas[$clave])) {
                $this->avisos[] = "\"{$c['key']}\": la API pide el tope desde su catálogo (IdPlanCoberturaAseguradoTope); el tope \"{$c['value']}\" no se envía.";
            }
        }

        // Titular: coberturas base/fijas del plan siempre incluidas.
        $adicionalesTitular = array_diff(array_keys($porGrupo[$titularId] ?? []), $base);
        foreach ($base as $id) {
            $porGrupo[$titularId][$id] ??= $this->cobertura($id, null);
        }
        if ($adicionalesTitular === []) {
            $this->avisos[] = 'Cotizacion.CoberturasSeleccionadas: el titular debe tener al menos una cobertura adicional a las base ('.implode(', ', $base).').';
        }

        // Titular primero; luego en el orden de los grupos configurados. Base en el orden configurado.
        $orden = array_unique(array_merge([$titularId], array_map('intval', array_keys($grupos))));
        $lista = [];
        foreach ($orden as $tipoId) {
            if (empty($porGrupo[$tipoId])) {
                continue;
            }
            $items = $porGrupo[$tipoId];
            if ($tipoId === $titularId) {
                $items = array_replace(array_intersect_key(array_flip($base), $items), $items);
            }
            $lista[] = [
                'TipoAsegurado' => [
                    'TipoID' => $tipoId,
                    'Nombre' => (string) ($nombresGrupo[$tipoId] ?? $nombresGrupo[(string) $tipoId] ?? $this->glosaPorId('tipo_asegurado', $tipoId) ?? $tipoId),
                ],
                'Coberturas' => array_values($items),
            ];
        }

        return $lista;
    }

    /** Tipo de asegurado (TipoID) según la sección del campo; null si el campo no es de coberturas. */
    private function grupoCobertura(string $key, array $grupos): ?int
    {
        // Sección: todo lo anterior al último "›" (así el nombre de la cobertura no influye).
        $partes = preg_split('/\s*(?:›|>|»|\|)\s*/u', $key);
        if (count($partes) < 2) {
            return null;
        }
        array_pop($partes);
        $seccion = Texto::normalizar(implode(' ', $partes));

        foreach ($grupos as $tipoId => $patrones) {
            if ($this->calzaAlguno($seccion, (array) $patrones)) {
                return (int) $tipoId;
            }
        }

        return null;
    }

    /** Elemento {Cobertura: {Id, Nombre, Topes}}. Nombre: el del formulario o, si no hay, el del catálogo. */
    private function cobertura(int $id, ?string $nombre): array
    {
        if ($nombre === null || $nombre === '') {
            $glosa = $this->glosaPorId('coberturas', $id);
            // "FALLECIMIENTO_ACCIDENTAL" → "Fallecimiento accidental"
            $texto = $glosa !== null ? mb_strtolower(str_replace('_', ' ', $glosa)) : null;
            $nombre = $texto !== null ? mb_strtoupper(mb_substr($texto, 0, 1)).mb_substr($texto, 1) : null;
        }

        return ['Cobertura' => ['Id' => $id, 'Nombre' => $nombre, 'Topes' => null]];
    }

    /** "oncologico=65" → ["oncologico" => 65]. */
    private function alias(array $lista): array
    {
        $mapa = [];
        foreach ($lista as $par) {
            if (! str_contains((string) $par, '=')) {
                continue;
            }
            [$texto, $id] = array_map('trim', explode('=', (string) $par, 2));
            if ($texto !== '' && ctype_digit($id)) {
                $mapa[Texto::normalizar($texto)] = (int) $id;
            }
        }

        return $mapa;
    }

    private function glosaPorId(string $catalogo, int|string $id): ?string
    {
        try {
            $fila = $this->repositorio->porId($catalogo, (string) $id);
        } catch (Throwable) {
            $fila = null;
        }

        return $fila['key'] ?? null;
    }

    /**
     * RespuestasDss, en el orden de los ejemplos del cliente:
     *  1. IMC: 1 = estatura en centímetros ("Cm", 1,78 → 178) y 2 = peso ("Kg").
     *  2. Presión arterial: 4 "Normal" (el formulario no la pregunta).
     *  3. Previsión de salud: 30 Isapre / 31 Fonasa (obligatoria: sin previsión es bloqueante).
     *  4. Tramo Fonasa: 32 A, 33 B, 34 C, 35 D (obligatorio con Fonasa).
     *  5. Preguntas de la Declaración Personal de Salud: SIEMPRE todas (la API rechaza con
     *     "No ingresó las respuestas de la DSS"). Por cada una: AlternativaID del catálogo,
     *     ValorRespuesta "true", DescripcionPregunta (texto de la pregunta) y DescripcionAlternativa
     *     = lo marcado en el formulario ("NO" / "SI"). Si la pregunta no se leyó, "NO" por defecto
     *     (dss.respuesta_por_defecto) y un aviso.
     */
    private function respuestasDss(): array
    {
        $dss = $this->cfg['dss'] ?? [];
        $respuestas = [];

        // 1) IMC: estatura (cm) y peso (kg), en ese orden.
        foreach (['estatura', 'peso'] as $dato) {
            $valor = $this->numero($this->valor($dato));
            if ($valor === null || ! isset($dss[$dato])) {
                continue;
            }
            if ($dato === 'estatura') {
                // En centímetros y sin decimales: 1,78 → 178; 178 → 178.
                $valor = (int) round($valor < 3 ? $valor * 100 : $valor);
            }
            $respuestas[] = $this->respuesta((int) $dss[$dato]['id'], $this->textoNumero($valor), $dss[$dato]['pregunta'], $dss[$dato]['alternativa']);
        }

        // 2) Presión arterial
        if (! empty($dss['presion']['id'])) {
            $respuestas[] = $this->respuesta((int) $dss['presion']['id'], 'true', (string) $dss['presion']['pregunta'], (string) $dss['presion']['alternativa']);
        }

        // 3) Previsión (FONASA / ISAPRE) del titular: se omiten los campos de dependientes y
        //    beneficiarios ("Dependiente 1 › Sistema de salud") (ver PrevisionSalud).
        $prevision = null;
        $estadoSalud = app(PrevisionSalud::class)->estado(
            $this->campos->map(fn ($c) => ['key' => $c['key'], 'value' => $c['value']])->all()
        );
        $campo = $estadoSalud['indice_prevision'] !== null ? ($this->campos[$estadoSalud['indice_prevision']] ?? null) : null;
        if ($campo !== null) {
            $m = $this->resolver->buscarEn('alternativa_dss', $campo['key'], $campo['value']);
            if ($m === null) {
                // Sin coincidencia en el catálogo: "Fonasa" → FONASA; nombre de una isapre → ISAPRE.
                $m = ['id' => (string) ($estadoSalud['prevision'] === PrevisionSalud::FONASA
                    ? ($dss['fonasa_id'] ?? 31)
                    : ($dss['isapre_id'] ?? 30))];
            }
            if ($m) {
                $prevision = (int) $m['id'];
                $respuestas[] = $this->respuestaCatalogo($prevision, 'true', $dss['prevision_pregunta'] ?? 'Previsión de salud');
            }
        }
        if ($prevision === null) {
            $this->bloquear('RespuestasDss: el formulario no indica el sistema de salud (Isapre o Fonasa); ingréselo en la revisión.');
        }

        // 4) Tramo Fonasa (A-D): sólo con previsión Fonasa.
        $letra = $this->tramoFonasa();
        if ($letra !== null && $prevision === (int) ($dss['isapre_id'] ?? 30)) {
            $this->avisos[] = "RespuestasDss: el formulario indica tramo {$letra}, pero la previsión es Isapre; el tramo no se envía.";
            $letra = null;
        } elseif ($letra !== null) {
            $m = $this->matcher->buscar('alternativa_dss', 'Tramo '.$letra);
            if ($m) {
                $respuestas[] = $this->respuestaCatalogo((int) $m['id'], 'true', $dss['tramo_pregunta'] ?? 'Tramo Fonasa', $letra);
            } else {
                $this->avisos[] = "RespuestasDss: \"Tramo {$letra}\" no está en el catálogo alternativa_dss; el tramo no se envía.";
            }
        } elseif ($prevision === (int) ($dss['fonasa_id'] ?? 31)) {
            $this->bloquear('RespuestasDss: previsión Fonasa sin tramo (A, B, C o D); ingréselo en la revisión.');
        }

        // 5) Preguntas de la declaración de salud
        if ($dss['incluir_preguntas'] ?? true) {
            array_push($respuestas, ...$this->preguntasDss($dss));
        }

        return $respuestas;
    }

    /**
     * Preguntas de la DSS con la respuesta del formulario ("A CARDIOVASCULAR" = "No" → "NO").
     * Las preguntas no leídas van con la respuesta por defecto y se avisa en un solo mensaje.
     */
    private function preguntasDss(array $dss): array
    {
        $porDefecto = mb_strtoupper((string) ($dss['respuesta_por_defecto'] ?? 'NO')) === 'SI' ? 'SI' : 'NO';
        $lista = [];
        $noLeidas = [];
        $usados = [];

        foreach ((array) ($dss['preguntas'] ?? []) as $p) {
            $campo = $this->campoDss((array) ($p['patrones'] ?? []), $usados);
            $respuesta = null;
            if ($campo !== null) {
                $usados[] = $campo['key'];
                $respuesta = $this->siNo($campo['value']);
                if ($respuesta === null) {
                    $this->bloquear("RespuestasDss: la pregunta \"{$campo['key']}\" tiene la respuesta \"{$campo['value']}\"; debe ser Sí o No.");
                }
            }
            if ($respuesta === null) {
                $respuesta = $porDefecto;
                if ($campo === null) {
                    $noLeidas[] = ($p['letra'] ?? null) ? $p['letra'] : (string) $p['id'];
                }
            }
            if ($respuesta === 'SI') {
                $this->avisos[] = 'RespuestasDss: '.(($p['letra'] ?? null) ? "pregunta {$p['letra']}" : "pregunta {$p['id']}").' respondida "SI"; revise el detalle de la declaración de salud.';
            }

            $lista[] = $this->respuesta((int) $p['id'], 'true', (string) $p['pregunta'], $respuesta);
        }

        if ($noLeidas !== []) {
            $this->avisos[] = 'RespuestasDss: no se leyó la respuesta de las preguntas '.implode(', ', $noLeidas).'; se envían con "'.$porDefecto.'".';
        }

        // Preguntas del formulario sin AlternativaID en el catálogo: si vienen en "Sí", avisar.
        foreach ((array) ($dss['sin_alternativa'] ?? []) as $titulo) {
            $c = $this->campoDss(['%'.str_replace(' ', '%', Texto::normalizar($titulo)).'%'], $usados);
            if ($c !== null && $this->siNo($c['value']) === 'SI') {
                $this->avisos[] = "RespuestasDss: \"{$c['key']}\" está respondida \"Sí\", pero esa pregunta no tiene AlternativaID en el catálogo; no se envía.";
            }
        }

        return $lista;
    }

    /**
     * Campo de una pregunta DSS: título sin "›" (las preguntas son campos sueltos: "I TUMORES")
     * que calce con alguno de los patrones. Se omiten los ya usados por otra pregunta.
     */
    private function campoDss(array $patrones, array $usados): ?array
    {
        foreach ($this->campos as $c) {
            if (str_contains($c['key'], '›') || in_array($c['key'], $usados, true)) {
                continue;
            }
            if ($this->calzaAlguno($c['norm'], $patrones)) {
                return $c;
            }
        }

        return null;
    }

    /** "No" / "Sí" / "X" / "Marcado"… → "NO" / "SI"; null si no se reconoce. */
    private function siNo(?string $valor): ?string
    {
        $v = Texto::normalizar((string) $valor);

        return match (true) {
            in_array($v, ['no', 'n', 'no marcado', 'false', '0'], true) => 'NO',
            in_array($v, ['si', 's', 'x', 'marcado', 'selected', 'true', '1', 'yes'], true) => 'SI',
            default => null,
        };
    }

    /**
     * Letra del tramo Fonasa. Acepta el valor escrito ("D", "Tramo D") o una casilla marcada
     * cuyo título termina en la letra ("Tramo Fonasa › D" = ":selected:" / "X" / "Marcado").
     */
    private function tramoFonasa(): ?string
    {
        $marcado = array_map(fn ($v) => Texto::normalizar((string) $v), (array) ($this->cfg['coberturas']['marcado'] ?? ['marcado', 'x', 'si', 'selected']));

        foreach ($this->camposDe('tramo_fonasa', true) as $c) {
            if (preg_match('/^\s*(?:tramo\s*)?([A-D])\s*\.?\s*$/i', $c['value'], $m)) {
                return strtoupper($m[1]);
            }
            $titulo = FormCatalogResolver::ultimaParte($c['key']);
            if (in_array(Texto::normalizar($c['value']), $marcado, true)
                && preg_match('/(?:^|\s)(?:tramo\s*)?([A-D])\s*\.?\s*$/i', $titulo, $m)) {
                return strtoupper($m[1]);
            }
        }

        return null;
    }

    /** Respuesta con pregunta y alternativa tomadas del catálogo alternativa_dss (valor_2 y valor_3). */
    private function respuestaCatalogo(int $id, string $valor, string $pregunta, ?string $alternativa = null): array
    {
        try {
            $fila = $this->repositorio->porId('alternativa_dss', (string) $id);
        } catch (Throwable) {
            $fila = null;
        }
        $texto = $this->texto($fila['valor_3'] ?? null);
        if ($texto === null || str_contains($texto, ':selected:')) {
            $texto = $alternativa ?? $this->texto($fila['key'] ?? null) ?? (string) $id;
        }

        return $this->respuesta($id, $valor, $this->texto($fila['valor_2'] ?? null) ?? $pregunta, $texto);
    }

    private function respuesta(int $id, string $valor, string $pregunta, string $alternativa): array
    {
        return [
            'AlternativaID'          => $id,
            'ValorRespuesta'         => $valor,
            'DescripcionPregunta'    => $pregunta,
            'DescripcionAlternativa' => $alternativa,
        ];
    }

    /**
     * Asegurados dependientes del formulario ("Dependiente 1 › Rut", "Dependiente 1 › Nombre Completo"...).
     * Cada uno genera dos elementos coherentes entre sí (como en los ejemplos de la guía):
     *  - 'asegurado'   → Cotizacion.AseguradosDependientes[] (TipoAseguradoID, Sexo, Edad...).
     *  - 'dependiente' → Dependientes[] ({Persona, Parentesco, EsBeneficiario}).
     *
     * @return array<int, array{asegurado: array, dependiente: array}>
     */
    private function dependientes(CarbonImmutable $fechaCotizacion, ?string $emailTitular, array $beneficiarios): array
    {
        $rutsBeneficiarios = array_filter(array_map(fn ($b) => $b['persona']['rut'] ?? null, $beneficiarios));
        $emailEnDependientes = (bool) ($this->cfg['personas']['email_titular'] ?? true);

        $lista = [];
        foreach ($this->filas('dependientes') as $n => $fila) {
            $etiqueta = "Dependiente {$n}";
            [$nombre, $paterno, $materno] = $this->nombrePersona($fila);
            $nacimiento = $this->fechaNacimiento($fila['fecha_nacimiento'] ?? null, "{$etiqueta}: FechaNacimiento");
            [$rut, $dv] = $this->rut($fila['rut'] ?? null, "{$etiqueta}: Rut");
            $sexo = $this->sexoPersona($fila['sexo'] ?? null, $etiqueta);
            $parentesco = $this->parentescoPersona($fila['parentesco'] ?? null, $etiqueta);
            $sexoObj = $this->tipo($sexo, false);

            if ($nacimiento === null) {
                $this->bloquear("{$etiqueta}: falta la fecha de nacimiento (obligatoria).");
            }

            $lista[] = [
                'asegurado' => [
                    'TipoAseguradoID' => $this->tipoAsegurado($fila),
                    'FechaNacimiento' => $this->iso($nacimiento),
                    'Sexo'            => $sexoObj,
                    'Edad'            => $nacimiento ? (int) $nacimiento->diffInYears($fechaCotizacion, true) : null,
                    'Rut'             => $rut ?? 0,
                    'RutDV'           => $dv,
                    'Nombre'          => $nombre,
                    'ApellidoPaterno' => $paterno,
                    'ApellidoMaterno' => $materno,
                ],
                'dependiente' => [
                    'Persona' => [
                        'Rut'             => $rut ?? 0,
                        'RutDV'           => $dv,
                        'Nombre'          => $nombre,
                        'ApellidoPaterno' => $paterno,
                        'ApellidoMaterno' => $materno,
                        'FechaNacimiento' => $this->iso($nacimiento),
                        'Sexo'            => $sexoObj,
                        'Email'           => $this->email($fila['email'] ?? null, "{$etiqueta}: Email") ?? ($emailEnDependientes ? $emailTitular : null),
                        'Telefono'        => (int) ($this->telefono($fila['telefono'] ?? null) ?? 0),
                        'PersonaID'       => 0,
                    ],
                    'Parentesco' => [
                        'TipoID'      => $this->entero($parentesco['id'] ?? null),
                        'Glosa'       => $parentesco['glosa'] ?? null,
                        'CodigoMigra' => $this->texto($parentesco['fila']['valor_2'] ?? null),
                    ],
                    'EsBeneficiario' => $rut !== null && in_array($rut, $rutsBeneficiarios, true),
                ],
            ];
        }

        return $lista;
    }

    /**
     * Beneficiarios ("6. Beneficiarios › Rut (fila 1)"...) con la estructura de la guía:
     * {porcentaje, persona{...}, parentesco{...}, tieneProductosVigentes}, en camelCase.
     */
    private function beneficiarios(?string $emailTitular): array
    {
        $p = (array) ($this->cfg['personas'] ?? []);
        $emailTitularDefecto = (bool) ($p['email_titular'] ?? true);

        $lista = [];
        $filasBeneficiarios = $this->filas('beneficiarios');
        foreach ($filasBeneficiarios as $n => $fila) {
            $etiqueta = "Beneficiario {$n}";
            [$nombre, $paterno, $materno] = $this->nombrePersona($fila);
            [$rut, $dv] = $this->rut($fila['rut'] ?? null, "{$etiqueta}: Rut");
            $sexo = $this->sexoPersona($fila['sexo'] ?? null, $etiqueta);
            $parentesco = $this->parentescoPersona($fila['parentesco'] ?? null, $etiqueta);
            $porcentaje = $this->porcentajeBeneficiario($fila['porcentaje'] ?? null, $etiqueta, count($filasBeneficiarios) === 1);

            if ($nombre === null || $paterno === null) {
                $this->bloquear("{$etiqueta}: faltan el nombre o el apellido paterno (obligatorios).");
            }

            $lista[] = [
                'porcentaje' => $porcentaje,
                'persona'    => [
                    'nombre'            => $nombre,
                    'apellidoPaterno'   => $paterno,
                    'apellidoMaterno'   => $materno,
                    'rut'               => $rut ?? 0,
                    'rutDV'             => $dv,
                    'estadoCivil'       => null,
                    'fechaNacimiento'   => $this->iso($this->fechaNacimiento($fila['fecha_nacimiento'] ?? null, "{$etiqueta}: FechaNacimiento")),
                    'sexo'              => [
                        'tipoID'      => $this->entero($sexo['id'] ?? null),
                        'glosa'       => $sexo['glosa'] ?? null,
                        'codigoMigra' => $this->texto($sexo['fila']['valor_2'] ?? null),
                    ],
                    'ocupacion'         => null,
                    'email'             => $this->email($fila['email'] ?? null, "{$etiqueta}: Email") ?? ($emailTitularDefecto ? $emailTitular : null),
                    'telefono'          => (int) ($this->telefono($fila['telefono'] ?? null) ?? 0),
                    'actividadRiesgosa' => 0,
                    'autorizaDatos'     => false,
                    'esAutentikar'      => true,
                    'estadoId'          => 0,
                    'tipoPersonaId'     => 0,
                    'personaId'         => 0,
                    'actualizaDatos'    => false,
                    'correlativo'       => 0,
                    'previsionId'       => 0,
                ],
                'parentesco' => [
                    'tipoID'      => $this->entero($parentesco['id'] ?? null),
                    'glosa'       => $parentesco['glosa'] ?? null,
                    'codigoMigra' => $this->texto($parentesco['fila']['valor_2'] ?? null),
                    'familiaID'   => $this->texto($p['parentesco_familia_id'] ?? '467'),
                ],
                'tieneProductosVigentes' => null,
            ];
        }

        return $lista;
    }

    /**
     * Porcentaje de un beneficiario (punto 2.4). La API recibe un entero entre 1 y 100.
     *  - "50", "50%", "50 %", "50,0" → 50.
     *  - Con decimales ("33,33")    → bloqueante: la API no acepta decimales y redondear cambiaría
     *    la suma; el revisor debe dejar enteros que sumen 100 (por ejemplo 34, 33 y 33).
     *  - Vacío con un solo beneficiario → 100 (aviso). Vacío con varios → bloqueante.
     *  - Fuera de 1..100              → bloqueante.
     */
    private function porcentajeBeneficiario(?string $valor, string $etiqueta, bool $unico): ?int
    {
        $n = $this->numero($valor);

        if ($n === null) {
            if ($unico) {
                $this->avisos[] = "{$etiqueta}: el porcentaje no se leyó; al ser el único beneficiario se usó 100.";

                return 100;
            }
            $this->bloquear("{$etiqueta}: falta el porcentaje (entero entre 1 y 100).");

            return null;
        }
        if (is_float($n)) {
            $this->bloquear("{$etiqueta}: el porcentaje \"{$valor}\" tiene decimales; la API recibe enteros. Ajuste los porcentajes para que sumen 100 sin decimales.");

            return (int) round($n);
        }
        if ($n < 1 || $n > 100) {
            $this->bloquear("{$etiqueta}: el porcentaje {$n} debe estar entre 1 y 100.");
        }

        return (int) $n;
    }

    /**
     * Fecha de nacimiento (punto 2.3): formato no reconocido, año de 2 dígitos o fecha futura
     * son errores bloqueantes. El JSON la lleva en ISO 8601 (iso()).
     */
    private function fechaNacimiento(?string $valor, string $dato): ?CarbonImmutable
    {
        $fecha = $this->fecha($valor, $dato, true);
        if ($fecha !== null && $fecha->greaterThan(CarbonImmutable::now()->startOfDay())) {
            $this->bloquear("{$dato}: la fecha {$fecha->format('d/m/Y')} es posterior a hoy.");
        }

        return $fecha;
    }

    /** Nombre y apellidos de una fila: columnas separadas o, si faltan, el nombre completo separado. */
    private function nombrePersona(array $fila): array
    {
        $paterno = $fila['apellido_paterno'] ?? null;
        $materno = $fila['apellido_materno'] ?? null;
        $nombre = $fila['nombre'] ?? null;

        if ($nombre !== null && $paterno === null && $materno === null) {
            return $this->separarNombre($nombre);
        }

        return [$nombre !== null ? trim(str_replace('.', ' ', $nombre)) : null, $paterno, $materno];
    }

    /** Sexo de un beneficiario o dependiente: obligatorio; vacío o no reconocido es un error bloqueante. */
    private function sexoPersona(?string $valor, string $etiqueta): ?array
    {
        if ($valor === null || trim($valor) === '') {
            $this->bloquear("{$etiqueta}: falta el sexo (obligatorio).");

            return null;
        }
        $m = $this->buscarEn('sexo', $valor, "{$etiqueta}: Sexo");
        if ($m === null) {
            $this->bloquear("{$etiqueta}: el sexo \"{$valor}\" no es válido (Femenino o Masculino).");
        }

        return $m;
    }

    /**
     * Parentesco de un beneficiario o dependiente.
     *  - Vacío: error bloqueante (se ingresa a mano).
     *  - Escrito pero no reconocido (ni con la homologación de valor_3): parentesco por defecto
     *    (por_defecto.parentesco_id, 4 "Otro").
     */
    private function parentescoPersona(?string $valor, string $etiqueta): ?array
    {
        if ($valor === null || trim($valor) === '') {
            $this->bloquear("{$etiqueta}: falta el parentesco (obligatorio).");

            return null;
        }
        try {
            $m = $this->matcher->buscar('parentesco', $valor);
        } catch (Throwable) {
            $m = null;
        }

        return $m ?? $this->porDefecto('parentesco', 'parentesco_id', "{$etiqueta}: Parentesco \"{$valor}\"");
    }

    /** Búsqueda en un catálogo con aviso si el valor escrito no se encuentra. */
    private function buscarEn(string $catalogo, ?string $valor, string $dato): ?array
    {
        if ($valor === null || trim($valor) === '') {
            return null;
        }
        try {
            $m = $this->matcher->buscar($catalogo, $valor);
        } catch (Throwable) {
            $m = null;
        }
        if ($m === null) {
            $this->avisos[] = "{$dato}: el valor \"{$valor}\" no se encontró en el catálogo {$catalogo}.";
        }

        return $m;
    }

    /** TipoAseguradoID: columna "tipo asegurado" o, si no viene, a partir del parentesco. 1059 = OTROS. */
    private function tipoAsegurado(array $fila): ?int
    {
        foreach (['tipo_asegurado', 'parentesco'] as $col) {
            if (! empty($fila[$col]) && ($m = $this->matcher->buscar('tipo_asegurado', $fila[$col]))) {
                return (int) $m['id'];
            }
        }

        return isset($fila['parentesco']) || isset($fila['tipo_asegurado']) ? 1059 : null;
    }

    /**
     * Agrupa por fila los campos de una tabla (dependientes / beneficiarios).
     * Reconoce "Dependientes › Nombre (fila 2)" y "Dependiente 2 › Nombre".
     * La columna "%" (porcentaje del beneficiario) no tiene letras: se reconoce aparte.
     *
     * @return array<int, array<string, string>>  [n° fila => [columna => valor]]
     */
    private function filas(string $grupo): array
    {
        $patronesGrupo = (array) ($this->cfg['grupos'][$grupo] ?? []);
        $columnas = (array) ($this->cfg['columnas_grupo'] ?? []);
        $filas = [];

        foreach ($this->campos as $c) {
            if (! $this->calzaAlguno($c['norm'], $patronesGrupo)) {
                continue;
            }
            if (preg_match('/\bfila (\d+)\b/', $c['norm'], $m) || preg_match('/\b(?:dependientes?|asegurados?|cargas?|beneficiarios?)\s+(\d+)\b/', $c['norm'], $m)) {
                $n = (int) $m[1];
            } else {
                continue;
            }

            // Se compara sólo la parte de la columna ("Nombre", "Fecha de nacimiento"...).
            $titulo = FormCatalogResolver::ultimaParte($c['key']);
            $columna = Texto::normalizar($titulo);
            if ($columna === '' && str_contains($titulo, '%')) {
                $filas[$n]['porcentaje'] ??= $c['value'];
                continue;
            }
            foreach ($columnas as $nombre => $patrones) {
                if ($this->calzaAlguno($columna, (array) $patrones) && ! isset($filas[$n][$nombre])) {
                    $filas[$n][$nombre] = $c['value'];
                    break;
                }
            }
        }
        ksort($filas);

        return $filas;
    }

    /* =================================================================
     | Búsqueda de campos
     * ================================================================= */

    /** Primer campo que calza con el dato configurado (respeta el orden de los patrones). */
    private function campo(string $dato): ?array
    {
        return $this->camposDe($dato)[0] ?? null;
    }

    private function valor(string $dato): ?string
    {
        return $this->campo($dato)['value'] ?? null;
    }

    /** @return array<int, array> */
    private function camposDe(string $dato, bool $todos = false): array
    {
        $def = $this->cfg['datos'][$dato] ?? null;
        if (! $def) {
            return [];
        }
        $excluir = (array) ($def['excluir'] ?? []);
        if ($def['titular'] ?? false) {
            $excluir = array_merge($excluir, (array) ($this->cfg['excluir_titular'] ?? []));
        }

        $encontrados = [];
        foreach ((array) $def['patrones'] as $patron) {
            foreach ($this->campos as $c) {
                if (FormCatalogResolver::calza($c['norm'], $patron) && ! $this->calzaAlguno($c['norm'], $excluir)) {
                    if (! $todos) {
                        return [$c];
                    }
                    $encontrados[$c['field']->id ?? spl_object_id($c['field'])] = $c;
                }
            }
        }

        return array_values($encontrados);
    }

    private function calzaAlguno(string $norm, array $patrones): bool
    {
        foreach ($patrones as $p) {
            if (FormCatalogResolver::calza($norm, (string) $p)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Busca el dato en su catálogo. Si el campo ya tiene el ID guardado (form_fields.catalogo_id)
     * para ese mismo catálogo se reutiliza; si no, se busca en ese momento.
     */
    private function catalogo(string $catalogo, string $dato): ?array
    {
        $campo = $this->campo($dato);
        if (! $campo) {
            return null;
        }

        try {
            $m = $this->resolver->buscarEn($catalogo, $campo['key'], $campo['value']);
        } catch (Throwable) {
            $m = null;
        }
        if ($m === null) {
            $this->avisos[] = "\"{$campo['key']}\": el valor \"{$campo['value']}\" no se encontró en el catálogo {$catalogo}.";
        }

        return $m ?: null;
    }

    /**
     * Agente desde el catálogo "agentes" (key = código del agente; valor_1 = AgenteID,
     * valor_2 = RUT, valor_3 = DV). Se prueba, en orden:
     *  1. Campos cuyo título identifica al agente (dato "agente": "Código agente",
     *     "Agente de ventas › Código", etc.).
     *  2. Un campo con título genérico de código (dato "agente_codigo": "Código", "Cód.")
     *     que esté en la sección del agente o justo después de un campo del agente
     *     (dato "agente_contexto": "Agente de Ventas › Nombre Agente").
     * Gana el primer candidato que exista en el catálogo.
     */
    private function agente(): ?array
    {
        $candidatos = array_merge($this->camposDe('agente', true), $this->camposCodigoAgente());

        $vistos = [];
        foreach ($candidatos as $c) {
            $id = $c['field']->id ?? spl_object_id($c['field']);
            if (isset($vistos[$id])) {
                continue;
            }
            $vistos[$id] = true;

            try {
                $m = $this->resolver->buscarEn('agentes', $c['key'], $c['value']);
            } catch (Throwable) {
                $m = null;
            }
            if ($m) {
                return $m;
            }
        }

        if ($candidatos !== []) {
            $c = $candidatos[0];
            $this->avisos[] = "\"{$c['key']}\": el valor \"{$c['value']}\" no se encontró en el catálogo agentes.";
        } else {
            $this->avisos[] = 'No se encontró el código del agente en el formulario.';
        }

        // Agente por defecto (por_defecto.agente_codigo), que debe existir en el catálogo agentes.
        $codigo = trim((string) ($this->cfg['por_defecto']['agente_codigo'] ?? ''));
        if ($codigo !== '') {
            try {
                $m = $this->matcher->buscar('agentes', $codigo);
            } catch (Throwable) {
                $m = null;
            }
            if ($m) {
                $this->avisos[] = "AgenteID: se usó el agente por defecto {$codigo}.";

                return $m;
            }
            $this->avisos[] = "AgenteID: el agente por defecto {$codigo} (por_defecto.agente_codigo) no existe en el catálogo agentes.";
        }

        return null;
    }

    /**
     * Campos "Código" que pertenecen al agente: su propio título trae la sección del agente,
     * o alguno de los 2 campos anteriores de la misma página es del agente.
     *
     * @return array<int, array>
     */
    private function camposCodigoAgente(): array
    {
        $codigo = (array) ($this->cfg['datos']['agente_codigo']['patrones'] ?? []);
        $contexto = (array) ($this->cfg['datos']['agente_contexto']['patrones'] ?? []);
        if ($codigo === [] || $contexto === []) {
            return [];
        }

        $lista = $this->campos->values()->all();
        $encontrados = [];
        foreach ($lista as $i => $c) {
            $titulo = Texto::normalizar(FormCatalogResolver::ultimaParte($c['key']));
            if (! $this->calzaAlguno($titulo, $codigo)) {
                continue;
            }

            $esDelAgente = $this->calzaAlguno($c['norm'], $contexto);
            for ($j = $i - 1; ! $esDelAgente && $j >= max(0, $i - 2); $j--) {
                $previo = $lista[$j];
                if (($previo['field']->page_number ?? null) !== ($c['field']->page_number ?? null)) {
                    break;
                }
                $esDelAgente = $this->calzaAlguno($previo['norm'], $contexto);
            }

            if ($esDelAgente) {
                $encontrados[] = $c;
            }
        }

        return $encontrados;
    }

    private function idCatalogo(string $catalogo, string $dato): ?int
    {
        return $this->entero($this->catalogo($catalogo, $dato)['id'] ?? null);
    }

    /* =================================================================
     | Conversión de valores
     * ================================================================= */

    /**
     * Objeto {TipoID, Glosa}. Glosa en mayúsculas si general.glosa_mayusculas (datos del titular);
     * con $mayusculas = false se deja como está en el catálogo (dependientes, como en la guía).
     */
    private function tipo(?array $m, ?bool $mayusculas = null): array
    {
        // "DESCUENTO_PLANILLA" → "DESCUENTO PLANILLA" (algunas glosas del catálogo usan "_").
        $glosa = isset($m['glosa']) ? str_replace('_', ' ', (string) $m['glosa']) : null;
        if ($glosa !== null && ($mayusculas ?? ($this->cfg['glosa_mayusculas'] ?? true))) {
            $glosa = mb_strtoupper($glosa);
        }

        return ['TipoID' => $this->entero($m['id'] ?? null), 'Glosa' => $glosa];
    }

    /** [cuerpo int, dv string] del RUT escrito. */
    private function rut(?string $valor, string $dato, bool $avisar = true): array
    {
        if ($valor === null) {
            return [null, null];
        }
        $n = Rut::normalize($valor);
        if (strlen($n) < 2) {
            return [null, null];
        }

        $tieneDv = str_contains($valor, '-') || Rut::isValid($n);
        $cuerpo = $tieneDv ? substr($n, 0, -1) : $n;
        $dv = $tieneDv ? substr($n, -1) : Rut::verifier($cuerpo);

        if (! ctype_digit($cuerpo)) {
            $this->bloquear("{$dato}: \"{$valor}\" no es un RUT válido.");

            return [null, null];
        }
        // Integridad del RUT: un dígito verificador incorrecto es un error bloqueante.
        if ($tieneDv && ! Rut::isValid($n) && $avisar) {
            $this->bloquear("{$dato}: el dígito verificador de \"{$valor}\" no es correcto (corresponde ".Rut::verifier($cuerpo).').');
        }
        if (! $tieneDv && $avisar) {
            $this->avisos[] = "{$dato}: \"{$valor}\" no trae dígito verificador; se calculó {$dv}.";
        }

        return [(int) $cuerpo, $dv];
    }

    /** Fecha escrita (dd/mm/aaaa, dd-mm-aa, aaaa-mm-dd, "5 de marzo de 1980") → Carbon. */
    private function fecha(?string $valor, ?string $dato = null, bool $bloquear = false): ?CarbonImmutable
    {
        if ($valor === null || trim($valor) === '') {
            return null;
        }

        try {
            // Mismo reconocimiento que la pantalla (ValidadorFecha): dd/mm/aaaa, aaaa-mm-dd [00:00:00],
            // dd.mm.aaaa, ddmmaaaa y "5 de marzo de 1980".
            $partes = ValidadorFecha::partes($valor);
            if ($partes === null) {
                throw new \InvalidArgumentException;
            }
            [$d, $mes, $a] = $partes;
            if ($a < 100) { // año de 2 dígitos: siglo más cercano sin pasar el año actual
                $a += ($a + 2000 > (int) date('Y')) ? 1900 : 2000;
                // Ambiguo (ej. "02/03/25": ¿1925 o 2025?): en fechas obligatorias se pide el año completo.
                if ($dato && $bloquear) {
                    $this->bloquear("{$dato}: \"{$valor}\" tiene el año con 2 dígitos; escríbala como dd/mm/aaaa.");
                } elseif ($dato) {
                    $this->avisos[] = "{$dato}: \"{$valor}\" tiene el año con 2 dígitos; se interpretó como {$a}.";
                }
            }
            if (! checkdate($mes, $d, $a)) {
                throw new \InvalidArgumentException;
            }

            return CarbonImmutable::create($a, $mes, $d, 0, 0, 0);
        } catch (Throwable) {
            if ($dato) {
                $mensaje = "{$dato}: \"{$valor}\" — ".(ValidadorFecha::error($valor) ?? 'fecha no reconocida: use dd/mm/aaaa.');
                if ($bloquear) {
                    $this->bloquear($mensaje);
                } else {
                    $this->avisos[] = $mensaje;
                }
            }

            return null;
        }
    }

    private function iso(?CarbonImmutable $fecha): ?string
    {
        return $fecha?->format('Y-m-d\T00:00:00');
    }

    /** Número con formato chileno ("1.500.000", "UF 1.200,5", "73 kg") → float|int. */
    private function numero(?string $valor): int|float|null
    {
        if ($valor === null) {
            return null;
        }
        // Cierre de monto chileno ".-" ("$ 22.976.-" → "22.976"): no es un signo negativo.
        $valor = preg_replace('/[.,]\s*-+\s*$/u', '', trim($valor)) ?? $valor;
        // Sin puntos o comas sueltos al final o al inicio ("18.128." → "18.128").
        $v = trim(preg_replace('/[^0-9,.\-]/', '', $valor) ?? '', '.,');
        if ($v === '' || ! preg_match('/\d/', $v)) {
            return null;
        }
        if (str_contains($v, ',')) {
            $v = str_replace(['.', ','], ['', '.'], $v);   // 1.200,50 → 1200.50
        } elseif (preg_match('/^\d{1,3}(\.\d{3})+$/', $v)) {
            $v = str_replace('.', '', $v);                 // 1.500.000 → 1500000
        }
        if (! is_numeric($v)) {
            return null;
        }
        $n = (float) $v;

        return floor($n) == $n ? (int) $n : $n;
    }

    /**
     * Entero escrito en el formulario (punto 2.5). Antes se borraba todo lo que no era dígito
     * ("25.000,50" → 2500050); ahora se lee como número con formato chileno:
     *   "25.000" / "25.000." / "$ 25.000" / "25000" → 25000
     *   "25.000,00"                                  → 25000
     *   "25.000,50" / "25,5"                         → bloqueante: la API recibe un entero
     *   "-5"                                         → bloqueante: no puede ser negativo
     *   texto sin número ("no aplica")               → bloqueante: no es un número
     * Un valor que sólo es "0" se devuelve como 0 (las reglas de la guía deciden si sirve).
     */
    private function enteroLeido(?string $valor, string $dato): ?int
    {
        $n = $this->numeroLeido($valor, $dato);
        if ($n === null) {
            return null;
        }
        if (is_float($n)) {
            $this->bloquear("{$dato}: \"{$valor}\" tiene decimales; la API recibe un número entero.");

            return (int) round($n);
        }

        return $n;
    }

    /** Decimal escrito en el formulario (Prima): mismo lector, admite decimales (máx. 2). */
    private function decimalLeido(?string $valor, string $dato): int|float|null
    {
        $n = $this->numeroLeido($valor, $dato);
        if (is_float($n) && round($n, 2) != $n) {
            $this->avisos[] = "{$dato}: \"{$valor}\" tiene más de 2 decimales; se redondeó a ".number_format($n, 2, ',', '.').'.';

            return round($n, 2);
        }

        return $n;
    }

    /** Número leído con validación de signo y de contenido (ver enteroLeido()). */
    private function numeroLeido(?string $valor, string $dato): int|float|null
    {
        if ($valor === null || trim($valor) === '') {
            return null;
        }
        if (! preg_match('/\d/', $valor)) {
            $this->bloquear("{$dato}: \"{$valor}\" no es un número.");

            return null;
        }
        // Dos números separados ("25.000 / 30.000") o letras mezcladas con dígitos ("25O00").
        $sinMoneda = preg_replace('/\b(uf|clp|pesos?|us\$|usd)\b|\$/iu', '', $valor) ?? $valor;
        if (preg_match('/\d[\s.,]*[^\d\s.,\-]+[\s.,]*\d/u', $sinMoneda) || preg_match('/\d\s+\d/u', trim($sinMoneda))) {
            $this->bloquear("{$dato}: \"{$valor}\" no es un número válido (hay letras o espacios entre los dígitos).");

            return null;
        }
        $n = $this->numero($valor);
        if ($n === null) {
            $this->bloquear("{$dato}: \"{$valor}\" no es un número válido.");

            return null;
        }
        if ($n < 0) {
            $this->bloquear("{$dato}: \"{$valor}\" no puede ser negativo.");

            return null;
        }

        return $n;
    }

    private function textoNumero(int|float $n): string
    {
        return is_int($n) ? (string) $n : rtrim(rtrim(number_format($n, 2, '.', ''), '0'), '.');
    }

    private function entero(mixed $valor): ?int
    {
        if ($valor === null || $valor === '') {
            return null;
        }
        $d = preg_replace('/\D/', '', (string) $valor);

        return $d === '' ? null : (int) $d;
    }

    private function booleano(?string $valor, bool $defecto): bool
    {
        if ($valor === null) {
            return $defecto;
        }

        return in_array(Texto::normalizar($valor), ['si', 'x', 'marcado', 'true', 'acepto'], true);
    }

    /**
     * Teléfono como número (la API lo recibe como long), sin código de país: "+56 9 5400 6016" → 954006016.
     * Con $dato se avisa si no tiene 9 dígitos.
     */
    private function telefono(?string $valor, ?string $dato = null): ?int
    {
        if ($valor === null) {
            return null;
        }
        $d = preg_replace('/\D/', '', $valor) ?? '';
        if (str_starts_with($d, '56') && strlen($d) === 11) {
            $d = substr($d, 2); // sin código de país
        }
        if ($d === '') {
            return null;
        }
        if ($dato !== null && strlen($d) !== 9) {
            $this->bloquear("{$dato}: \"{$valor}\" debe tener 9 dígitos (ej. 912345678).");
        }

        return (int) $d;
    }

    private function email(?string $valor, string $dato = 'DatosContacto.Email'): ?string
    {
        if ($valor === null) {
            return null;
        }
        // Sin espacios ni caracteres invisibles del OCR.
        $e = mb_strtolower(preg_replace('/\s+/u', '', self::limpiarOcr($valor)) ?? '');
        if ($e === '') {
            return null;
        }
        if (! filter_var($e, FILTER_VALIDATE_EMAIL)) {
            $this->bloquear("{$dato}: \"{$e}\" no es un correo válido; corríjalo en la revisión.");
        }

        return $e;
    }

    /** Entero que puede ser negativo (ActividadRiesgosa = -1). */
    private function enteroConSigno(mixed $valor): ?int
    {
        return is_numeric($valor) ? (int) $valor : null;
    }

    /** Texto o null (los códigos del catálogo vienen como texto: "00000016", "2"). */
    private function texto(mixed $valor): ?string
    {
        $t = trim((string) $valor);

        return $t === '' ? null : $t;
    }
}
