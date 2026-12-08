<?php

namespace App\Services\FormReader\Cotizacion;

use App\Models\FormDocument;
use App\Models\FormField;
use App\Services\FormReader\Catalogos\CatalogoMatcher;
use App\Services\FormReader\Catalogos\CatalogoRepositorio;
use App\Services\FormReader\Catalogos\FormCatalogResolver;
use App\Support\FormReader\Rut;
use App\Support\FormReader\Texto;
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

    /** Observaciones del armado (dato sin coincidencia en catálogo, formato inválido, etc.). */
    private array $avisos = [];

    /** Campo "Indice Empresa" del documento (null en documentos anteriores a ese campo). */
    private ?FormField $campoIndiceEmpresa = null;

    public function __construct(
        private readonly CatalogoMatcher $matcher,
        private readonly FormCatalogResolver $resolver,
        private readonly CotizacionConfiguracion $configuracion,
        private readonly CatalogoRepositorio $repositorio,
    ) {
    }

    public function build(FormDocument $document): array
    {
        // Parámetros desde la tabla configuraciones (antes config/form_reader_cotizacion.php).
        $this->cfg = $this->configuracion->cargar();
        $this->avisos = [];
        $todos = $document->fields()->orderBy('page_number')->orderBy('position')->get();
        // Campo adicional "Indice Empresa" (aunque esté vacío): define ViaCobro.Indice.
        $this->campoIndiceEmpresa = $todos->first(fn (FormField $f) => IndiceEmpresa::esCampo($f->key));
        $this->campos = $todos
            ->reject(fn (FormField $f) => IndiceEmpresa::esCampo($f->key))
            ->map(fn (FormField $f) => [
                'key'   => (string) $f->key,
                'norm'  => Texto::normalizar($f->key),
                'value' => trim((string) $f->value),
                'field' => $f,
            ])
            ->filter(fn ($c) => $c['value'] !== '' && $c['value'] !== '[Firma]')
            ->values();

        $fechaCotizacion = $this->fecha($this->valor('fecha_cotizacion'))
            ?? CarbonImmutable::parse($document->created_at ?? 'now')->startOfDay();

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
        $ocupacion = $this->catalogo('ocupaciones', 'titular_ocupacion');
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
            'IdOperaciones'               => $this->entero($this->valor('id_operaciones')) ?? $this->entero($defecto['IdOperaciones'] ?? null),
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
                'FechaNacimiento'   => $this->iso($this->fecha($this->valor('titular_fecha_nacimiento'), 'Titular.FechaNacimiento')),
                'ActividadRiesgosa' => $this->enteroConSigno($fijos['ActividadRiesgosa'] ?? -1),
                'Sexo'              => $this->tipo($this->catalogo('sexo', 'titular_sexo')),
                'EstadoCivil'       => $this->tipo($this->catalogo('estado_civil', 'titular_estado_civil')),
                'Ocupacion'         => $this->ocupacion($ocupacion),
            ],
            'Cotizacion' => [
                'Capital'                 => $this->entero($this->valor('capital')), // sólo los dígitos: "25.000." → 25000
                'Plan'                    => $plan,
                'AseguradosDependientes'  => array_map(fn ($d) => $d['asegurado'], $dependientes),
                'Prima'                   => $this->numero($this->valor('prima')),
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
        $errores = [];
        foreach (array_unique($obligatorios) as $ruta) {
            if (data_get($json, $ruta) === null || data_get($json, $ruta) === '') {
                $errores[] = "Falta el dato {$ruta}.";
            }
        }
        $errores = array_values(array_unique(array_merge($errores, $this->avisos)));
        $json['Errores'] = $errores ?: null;

        return $json;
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

        foreach (['Cotizacion.Capital', 'Cotizacion.Prima'] as $ruta) {
            $v = data_get($json, $ruta);
            if ($v !== null && $v <= 0) {
                $this->avisos[] = "{$ruta}: debe ser mayor a 0.";
            }
        }

        if (($rut = $json['Titular']['Rut'] ?? null) !== null && $rut < 1000000) {
            $this->avisos[] = 'Titular.Rut: debe ser mayor o igual a 1.000.000.';
        }

        // Beneficiarios: la suma de los porcentajes debe ser 100.
        if ($json['beneficiarios'] !== []) {
            $suma = array_sum(array_map(fn ($b) => (int) ($b['porcentaje'] ?? 0), $json['beneficiarios']));
            if ($suma !== 100) {
                $this->avisos[] = "Beneficiarios: la suma de los porcentajes es {$suma}; debe ser 100.";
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

        return [
            'TipoID'      => $this->entero($catalogo['id'] ?? null),
            'Glosa'       => $glosa !== '' ? $glosa : ($this->tipo($catalogo)['Glosa'] ?? null),
            'CodigoMigra' => $this->texto($catalogo['fila']['valor_2'] ?? null),
        ];
    }

    private function viaCobro(): array
    {
        $tipo = $this->catalogo('tipo_via', 'forma_pago');
        [$rut, $dv, $indice] = $this->empleador();

        return [
            'TipoVia'        => $this->tipo($tipo),
            'Rut'            => $rut,
            'RutDv'          => $dv,
            'BancoID'        => $this->entero($this->valor('banco')) ?? 0, // catálogo de bancos pendiente: sólo si se escribió el código
            'NumeroCuenta'   => $this->valor('numero_cuenta'),
            'Indice'         => $indice,
            'NumeroEmpleado' => $this->entero($this->valor('numero_empleado')) ?? 0,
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
        $indiceEmpresa = $this->indiceEmpresa();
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
                    $this->avisos[] = "ViaCobro: el RUT {$rutTexto} existe en el catálogo via_cobro, pero no con el índice {$indice}.";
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
            $this->avisos[] = "ViaCobro: el RUT {$rutTexto} no está en el catálogo via_cobro; se usan el RUT y el índice escritos.";
        }

        if ($fila !== null) {
            $rut ??= $this->entero(Rut::normalize((string) $fila['key']) ?: null);
            $dv = ($dv !== null && Rut::isValid($rut.$dv)) ? $dv : ($fila['valor_3'] ?? $dv);
            $indice ??= $this->entero($fila['valor_2'] ?? null);
        }

        // Sin índice: 1 por defecto.
        return [$rut, $dv !== null ? (string) $dv : null, $indice ?? 1];
    }

    /**
     * Índice del campo "Indice Empresa": el de la fila de via_cobro elegida en el editor o el
     * número escrito; 1 si el campo está vacío. null si el documento no tiene ese campo.
     */
    private function indiceEmpresa(): ?int
    {
        $campo = $this->campoIndiceEmpresa;
        if ($campo === null) {
            return null;
        }

        try {
            if ($campo->catalogo_id !== null && $campo->catalogo_id !== ''
                && ($fila = app(IndiceEmpresa::class)->filaPorId((string) $campo->catalogo_id))) {
                return (int) $fila['valor_2'];
            }
        } catch (Throwable) {
            // Sin catálogo disponible: se usa el valor escrito.
        }

        $indice = $this->entero($campo->value);
        if ($indice === null) {
            $this->avisos[] = 'ViaCobro.Indice: el campo "'.IndiceEmpresa::KEY.'" está vacío; se usó 1.';

            return 1;
        }

        return $indice;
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

    private function direccion(): array
    {
        $comuna = $this->catalogo('comunas', 'comuna');
        $region = $this->catalogo('regiones', 'region');

        return [
            'Calle'    => $this->valor('calle'),
            'Numero'   => $this->valor('numero'),
            'ComunaID' => $this->entero($comuna['id'] ?? null),
            'Comuna'   => $comuna['glosa'] ?? $this->valor('comuna'),
            'RegionID' => $this->entero($region['id'] ?? null),
            'Region'   => $region['glosa'] ?? $this->valor('region'),
        ];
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

    private function respuestasDss(): array
    {
        $dss = $this->cfg['dss'] ?? [];
        $marcado = $dss['marcado'] ?? ':selected:';
        $respuestas = [];

        // Previsión (FONASA / ISAPRE)
        if (($campo = $this->campo('prevision')) !== null) {
            $m = $this->resolver->buscarEn('alternativa_dss', $campo['key'], $campo['value']);
            if ($m === null && ! str_contains(Texto::normalizar($campo['value']), 'fonasa')) {
                $m = ['id' => (string) ($dss['isapre_id'] ?? 30)]; // nombre de una isapre → ISAPRE
            }
            if ($m) {
                $respuestas[] = $this->respuesta((int) $m['id'], 'true', $dss['prevision_pregunta'] ?? 'Previsión de salud', $marcado);
            }
        }

        // Tramo Fonasa (A-D)
        if (($tramo = $this->valor('tramo_fonasa')) !== null) {
            $letra = strtoupper(trim(preg_replace('/^\s*tramo\s*/i', '', $tramo) ?? ''));
            $m = $this->matcher->buscar('alternativa_dss', 'Tramo '.$letra);
            if ($m) {
                $respuestas[] = $this->respuesta((int) $m['id'], 'true', $dss['tramo_pregunta'] ?? 'Tramo Fonasa', $marcado);
            } else {
                $this->avisos[] = "Tramo Fonasa \"{$tramo}\" no reconocido.";
            }
        }

        // Peso y estatura (IMC): sólo el número.
        foreach (['peso', 'estatura'] as $dato) {
            $valor = $this->numero($this->valor($dato));
            if ($valor !== null && isset($dss[$dato])) {
                $respuestas[] = $this->respuesta((int) $dss[$dato]['id'], $this->textoNumero($valor), $dss[$dato]['pregunta'], $dss[$dato]['alternativa']);
            }
        }

        return $respuestas;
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
            $nacimiento = $this->fecha($fila['fecha_nacimiento'] ?? null, "{$etiqueta}: FechaNacimiento");
            [$rut, $dv] = $this->rut($fila['rut'] ?? null, "{$etiqueta}: Rut", false);
            $sexo = $this->buscarEn('sexo', $fila['sexo'] ?? null, "{$etiqueta}: Sexo");
            $parentesco = $this->buscarEn('parentesco', $fila['parentesco'] ?? null, "{$etiqueta}: Parentesco");
            $sexoObj = $this->tipo($sexo, false);

            if ($nacimiento === null) {
                $this->avisos[] = "{$etiqueta}: falta la fecha de nacimiento (obligatoria).";
            }
            if ($parentesco === null && empty($fila['parentesco'])) {
                $this->avisos[] = "{$etiqueta}: falta la relación o parentesco (obligatorio).";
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
        foreach ($this->filas('beneficiarios') as $n => $fila) {
            $etiqueta = "Beneficiario {$n}";
            [$nombre, $paterno, $materno] = $this->nombrePersona($fila);
            [$rut, $dv] = $this->rut($fila['rut'] ?? null, "{$etiqueta}: Rut", false);
            $sexo = $this->buscarEn('sexo', $fila['sexo'] ?? null, "{$etiqueta}: Sexo");
            $parentesco = $this->buscarEn('parentesco', $fila['parentesco'] ?? null, "{$etiqueta}: Parentesco");
            $porcentaje = $this->numero($fila['porcentaje'] ?? null);

            if ($nombre === null || $paterno === null) {
                $this->avisos[] = "{$etiqueta}: faltan el nombre o el apellido paterno (obligatorios).";
            }
            if ($porcentaje === null || $porcentaje < 1 || $porcentaje > 100) {
                $this->avisos[] = "{$etiqueta}: el porcentaje debe estar entre 1 y 100.";
            }

            $lista[] = [
                'porcentaje' => $porcentaje !== null ? (int) round($porcentaje) : null,
                'persona'    => [
                    'nombre'            => $nombre,
                    'apellidoPaterno'   => $paterno,
                    'apellidoMaterno'   => $materno,
                    'rut'               => $rut ?? 0,
                    'rutDV'             => $dv,
                    'estadoCivil'       => null,
                    'fechaNacimiento'   => $this->iso($this->fecha($fila['fecha_nacimiento'] ?? null, "{$etiqueta}: FechaNacimiento")),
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
            $this->avisos[] = "{$dato}: \"{$valor}\" no es un RUT válido.";

            return [null, null];
        }
        if ($tieneDv && ! Rut::isValid($n) && $avisar) {
            $this->avisos[] = "{$dato}: el dígito verificador de \"{$valor}\" no es correcto.";
        }

        return [(int) $cuerpo, $dv];
    }

    /** Fecha escrita (dd/mm/aaaa, dd-mm-aa, aaaa-mm-dd, "5 de marzo de 1980") → Carbon. */
    private function fecha(?string $valor, ?string $dato = null): ?CarbonImmutable
    {
        if ($valor === null || trim($valor) === '') {
            return null;
        }
        $v = Texto::normalizar($valor);
        $meses = ['enero' => 1, 'febrero' => 2, 'marzo' => 3, 'abril' => 4, 'mayo' => 5, 'junio' => 6, 'julio' => 7,
            'agosto' => 8, 'septiembre' => 9, 'setiembre' => 9, 'octubre' => 10, 'noviembre' => 11, 'diciembre' => 12];

        try {
            // Se acepta la hora en 00:00 que agregan algunos campos de fecha ("2000-03-02 00:00:00").
            $v = preg_replace('/ 0{1,2} 0{1,2}(?: 0{1,2})?$/', '', $v) ?? $v;
            if (preg_match('/^(\d{4}) (\d{1,2}) (\d{1,2})$/', $v, $m)) {
                [$a, $mes, $d] = [(int) $m[1], (int) $m[2], (int) $m[3]];
            } elseif (preg_match('/^(\d{1,2}) (\d{1,2}) (\d{2,4})$/', $v, $m)) {
                [$d, $mes, $a] = [(int) $m[1], (int) $m[2], (int) $m[3]];
            } elseif (preg_match('/^(\d{1,2}) (?:de )?([a-z]+) (?:de |del )?(\d{2,4})$/', $v, $m) && isset($meses[$m[2]])) {
                [$d, $mes, $a] = [(int) $m[1], $meses[$m[2]], (int) $m[3]];
            } else {
                throw new \InvalidArgumentException;
            }
            if ($a < 100) { // año de 2 dígitos: siglo más cercano sin pasar el año actual
                $a += ($a + 2000 > (int) date('Y')) ? 1900 : 2000;
            }
            if (! checkdate($mes, $d, $a)) {
                throw new \InvalidArgumentException;
            }

            return CarbonImmutable::create($a, $mes, $d, 0, 0, 0);
        } catch (Throwable) {
            if ($dato) {
                $this->avisos[] = "{$dato}: la fecha \"{$valor}\" no tiene un formato reconocible.";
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
            $this->avisos[] = "{$dato}: \"{$valor}\" debe tener 9 dígitos (ej. 912345678).";
        }

        return (int) $d;
    }

    private function email(?string $valor, string $dato = 'DatosContacto.Email'): ?string
    {
        if ($valor === null) {
            return null;
        }
        $e = mb_strtolower(preg_replace('/\s+/', '', $valor) ?? '');
        if ($e === '') {
            return null;
        }
        if (! filter_var($e, FILTER_VALIDATE_EMAIL)) {
            $this->avisos[] = "{$dato}: \"{$valor}\" no parece un correo válido.";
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
