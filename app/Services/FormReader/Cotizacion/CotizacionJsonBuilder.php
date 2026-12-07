<?php

namespace App\Services\FormReader\Cotizacion;

use App\Models\FormDocument;
use App\Models\FormField;
use App\Services\FormReader\Catalogos\CatalogoMatcher;
use App\Services\FormReader\Catalogos\FormCatalogResolver;
use App\Support\FormReader\Rut;
use App\Support\FormReader\Texto;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Throwable;
use App\Services\FormReader\Catalogos\IndiceEmpresa;

/**
 * Arma el JSON "Cotización" (estructura del modelo de cotización OCR) a partir de los
 * campos transcritos de un documento y de los catálogos de la tabla auxiliares.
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

        // ---- Titular ----
        [$nombreTitular, $paternoTitular, $maternoTitular] = $this->nombreTitular();
        [$rutTitular, $dvTitular] = $this->rut($this->valor('titular_rut'), 'Titular.Rut');
        $ocupacion = $this->catalogo('ocupaciones', 'titular_ocupacion');

        $json = [
            'IdOrigenCotizacion'          => $fijos['IdOrigenCotizacion'] ?? 1035,
            'IdentificadorExterno'        => mb_strtoupper((string) $document->uuid), // siempre en mayúsculas
            'TipoFlujoID'                 => $this->idCatalogo('tipo_flujo', 'tipo_flujo') ?? $this->entero($defecto['TipoFlujoID'] ?? null),
            'TipoVentaID'                 => $this->idCatalogo('tipo_venta', 'tipo_venta') ?? $this->entero($defecto['TipoVentaID'] ?? null),
            'AgenteID'                    => $this->entero($agente['id'] ?? null),
            'IdOperaciones'               => $this->entero($this->valor('id_operaciones')) ?? $this->entero($defecto['IdOperaciones'] ?? null),
            'RutAgente'                   => $this->entero($agente['fila']['valor_2'] ?? null),
            'RutDvAgente'                 => $agente['fila']['valor_3'] ?? null,
            'FechaCotizacion'             => $this->iso($fechaCotizacion),
            'ConsentimientoSegundaPoliza' => $this->booleano($this->valor('consentimiento_segunda_poliza'), (bool) ($fijos['ConsentimientoSegundaPoliza'] ?? false)),
            'FotoTitular'                 => $fijos['FotoTitular'] ?? '0',
            'FotoFrente'                  => $fijos['FotoFrente'] ?? '0',
            'FotoDorso'                   => $fijos['FotoDorso'] ?? '0',
            'ViaCobro'                    => $this->viaCobro(),
            'Titular'                     => [
                'Rut'               => $rutTitular,
                'RutDV'             => $dvTitular,
                'NumeroDocumento'   => $this->valor('titular_documento'),
                'Nombre'            => $nombreTitular,
                'ApellidoPaterno'   => $paternoTitular,
                'ApellidoMaterno'   => $maternoTitular,
                'FechaNacimiento'   => $this->iso($this->fecha($this->valor('titular_fecha_nacimiento'), 'Titular.FechaNacimiento')),
                'ActividadRiesgosa' => $fijos['ActividadRiesgosa'] ?? -1,
                'Sexo'              => $this->tipo($this->catalogo('sexo', 'titular_sexo')),
                'EstadoCivil'       => $this->tipo($this->catalogo('estado_civil', 'titular_estado_civil')),
                'Ocupacion'         => $this->tipo($ocupacion) + ['CodigoMigra' => $ocupacion['fila']['valor_2'] ?? null],
            ],
            'Cotizacion' => [
                'Capital'                => $this->entero($this->valor('capital')), // sólo los dígitos: "25.000." → 25000
                'Plan'                   => $this->plan(),
                'AseguradosDependientes' => $this->dependientes($fechaCotizacion),
                'Prima'                  => $this->numero($this->valor('prima')),
                'TipoPlanID'             => $this->idCatalogo('tipo_plan', 'tipo_plan') ?? $this->entero($defecto['TipoPlanID'] ?? null),
                'CoberturasSeleccionadas' => $this->coberturas(),
            ],
            'Beneficiarios' => ($this->cfg['incluir_beneficiarios'] ?? false) ? $this->beneficiarios() : [],
            'Dependientes'  => [],
            'Direccion'     => $this->direccion(),
            'RespuestasDss' => $this->respuestasDss(),
            'DpsOncologica' => ['Dependientes' => [], 'EnfermedadesRespuestas' => [], 'SeccionesDps' => []],
            'DatosContacto' => [
                'Telefono' => $this->telefono($this->valor('telefono')),
                'Email'    => $this->email($this->valor('email')),
            ],
            'Errores' => null,
        ];

        // ---- Errores: obligatorios faltantes + avisos ----
        $errores = [];
        foreach ((array) ($this->cfg['obligatorios'] ?? []) as $ruta) {
            if (data_get($json, $ruta) === null || data_get($json, $ruta) === '') {
                $errores[] = "Falta el dato {$ruta}.";
            }
        }
        $errores = array_values(array_unique(array_merge($errores, $this->avisos)));
        $json['Errores'] = $errores ?: null;

        return $json;
    }

    /* =================================================================
     | Secciones
     * ================================================================= */

    /**
     * Nombre y apellidos del titular.
     *
     * Si el formulario los trae en campos separados se usan esos. Lo que falte se completa
     * desde el campo "Nombre Completo" (dato titular_nombre_completo), por ejemplo
     * "1. Asegurable Titular › Nombre Completo" = "VICTORIA PAZ SALAS GONZALEZ.":
     *   - se eliminan los puntos y se separa por espacios;
     *   - apellidos: las dos últimas palabras. Cuál es el paterno lo define el parámetro
     *     general.paterno_posicion ("ultima" o "penultima"); la otra es el materno;
     *   - nombre: las palabras anteriores a los apellidos.
     *   Con 2 palabras: nombre y apellido paterno. Con 1 palabra: sólo nombre.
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

        $completo = $this->valor('titular_nombre_completo');
        if ($completo === null) {
            return [$nombre, $paterno, $materno];
        }

        $limpio = trim(preg_replace('/\s+/u', ' ', str_replace('.', ' ', $completo)) ?? '');
        $partes = $limpio === '' ? [] : explode(' ', $limpio);
        $n = count($partes);

        $dNombre = $dPaterno = $dMaterno = null;
        if ($n >= 3) {
            $ultima = $partes[$n - 1];
            $penultima = $partes[$n - 2];
            $paternoEsUltima = mb_strtolower((string) ($this->cfg['paterno_posicion'] ?? 'ultima')) !== 'penultima';
            $dPaterno = $paternoEsUltima ? $ultima : $penultima;
            $dMaterno = $paternoEsUltima ? $penultima : $ultima;
            $dNombre = implode(' ', array_slice($partes, 0, $n - 2));
        } elseif ($n === 2) {
            [$dNombre, $dPaterno] = $partes;
        } elseif ($n === 1) {
            $dNombre = $partes[0];
        }

        return [$nombre ?? $dNombre, $paterno ?? $dPaterno, $materno ?? $dMaterno];
    }

    private function viaCobro(): array
    {
        $tipo = $this->catalogo('tipo_via', 'forma_pago');
        [$rut, $dv, $indice] = $this->empleador();

        return [
            'TipoVia'        => $this->tipo($tipo),
            'Rut'            => $rut,
            'RutDv'          => $dv,
            'BancoID'        => $this->entero($this->valor('banco')), // catálogo de bancos pendiente: sólo si se escribió el código
            'NumeroCuenta'   => $this->valor('numero_cuenta'),
            'Indice'         => $indice,
            'NumeroEmpleado' => $this->valor('numero_empleado'),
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

    /** Coberturas marcadas o escritas (campos cuyo título calza con "cobertura"). */
    private function coberturas(): array
    {
        $ids = [];
        foreach ($this->camposDe('cobertura', todos: true) as $c) {
            $m = $this->resolver->buscarEn('coberturas', $c['key'], $c['value']);
            if ($m) {
                $ids[$m['id']] = ['Cobertura' => ['Id' => (int) $m['id']]];
            } elseif ($m === null) {
                $this->avisos[] = "Cobertura \"{$c['value']}\" no encontrada en el catálogo.";
            }
        }

        return array_values($ids);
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

    private function dependientes(CarbonImmutable $fechaCotizacion): array
    {
        $lista = [];
        foreach ($this->filas('dependientes') as $n => $fila) {
            $nacimiento = $this->fecha($fila['fecha_nacimiento'] ?? null, "Dependiente {$n}: FechaNacimiento");
            [$rut, $dv] = $this->rut($fila['rut'] ?? null, "Dependiente {$n}: Rut", false);
            $sexo = isset($fila['sexo']) ? $this->matcher->buscar('sexo', $fila['sexo']) : null;

            $lista[] = [
                'TipoAseguradoID' => $this->tipoAsegurado($fila),
                'FechaNacimiento' => $this->iso($nacimiento),
                'Sexo'            => $this->tipo($sexo),
                'Edad'            => $nacimiento ? (int) $nacimiento->diffInYears($fechaCotizacion, true) : null,
                'Rut'             => $rut,
                'RutDV'           => $dv,
                'Nombre'          => $fila['nombre'] ?? null,
                'ApellidoPaterno' => $fila['apellido_paterno'] ?? null,
                'ApellidoMaterno' => $fila['apellido_materno'] ?? null,
            ];
        }

        return $lista;
    }

    private function beneficiarios(): array
    {
        $lista = [];
        foreach ($this->filas('beneficiarios') as $n => $fila) {
            [$rut, $dv] = $this->rut($fila['rut'] ?? null, "Beneficiario {$n}: Rut", false);
            $parentesco = isset($fila['parentesco']) ? $this->matcher->buscar('parentesco', $fila['parentesco']) : null;
            $lista[] = [
                'Rut'             => $rut,
                'RutDV'           => $dv,
                'Nombre'          => $fila['nombre'] ?? null,
                'ApellidoPaterno' => $fila['apellido_paterno'] ?? null,
                'ApellidoMaterno' => $fila['apellido_materno'] ?? null,
                'FechaNacimiento' => $this->iso($this->fecha($fila['fecha_nacimiento'] ?? null)),
                'ParentescoID'    => $this->entero($parentesco['id'] ?? null),
                'Porcentaje'      => $this->numero($fila['porcentaje'] ?? null),
            ];
        }

        return $lista;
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
            $columna = Texto::normalizar(FormCatalogResolver::ultimaParte($c['key']));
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

    /** Objeto {TipoID, Glosa}. */
    private function tipo(?array $m): array
    {
        $glosa = $m['glosa'] ?? null;
        if ($glosa !== null && ($this->cfg['glosa_mayusculas'] ?? true)) {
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

    private function telefono(?string $valor): ?string
    {
        if ($valor === null) {
            return null;
        }
        $d = preg_replace('/\D/', '', $valor) ?? '';
        if (str_starts_with($d, '56') && strlen($d) === 11) {
            $d = substr($d, 2); // sin código de país
        }

        return $d !== '' ? $d : null;
    }

    private function email(?string $valor): ?string
    {
        if ($valor === null) {
            return null;
        }
        $e = mb_strtolower(preg_replace('/\s+/', '', $valor) ?? '');
        if (! filter_var($e, FILTER_VALIDATE_EMAIL)) {
            $this->avisos[] = "DatosContacto.Email: \"{$valor}\" no parece un correo válido.";
        }

        return $e;
    }
}
