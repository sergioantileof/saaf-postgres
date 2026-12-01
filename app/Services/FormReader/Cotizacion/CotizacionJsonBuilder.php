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

/**
 * Arma el JSON "Cotización" (estructura del modelo de cotización OCR) a partir de los
 * campos transcritos de un documento y de los catálogos de la tabla auxiliares.
 *
 * Reglas configurables en config/form_reader_cotizacion.php. Los datos que no se
 * encuentran quedan en null y, si son obligatorios, se informan en "Errores".
 */
class CotizacionJsonBuilder
{
    /** @var Collection<int, array{key:string, norm:string, value:string, field:FormField}> */
    private Collection $campos;

    private array $cfg;

    /** Observaciones del armado (dato sin coincidencia en catálogo, formato inválido, etc.). */
    private array $avisos = [];

    public function __construct(
        private readonly CatalogoMatcher $matcher,
        private readonly FormCatalogResolver $resolver,
    ) {
    }

    public function build(FormDocument $document): array
    {
        $this->cfg = (array) config('form_reader_cotizacion');
        $this->avisos = [];
        $this->campos = $document->fields()->orderBy('page_number')->orderBy('position')->get()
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

        // ---- Agente ----
        $agente = $this->catalogo('agentes', 'agente');

        // ---- Titular ----
        [$rutTitular, $dvTitular] = $this->rut($this->valor('titular_rut'), 'Titular.Rut');
        $ocupacion = $this->catalogo('ocupaciones', 'titular_ocupacion');

        $json = [
            'IdOrigenCotizacion'          => $fijos['IdOrigenCotizacion'] ?? 1035,
            'IdentificadorExterno'        => (string) $document->uuid,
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
                'Nombre'            => $this->valor('titular_nombres'),
                'ApellidoPaterno'   => $this->valor('titular_apellido_paterno'),
                'ApellidoMaterno'   => $this->valor('titular_apellido_materno'),
                'FechaNacimiento'   => $this->iso($this->fecha($this->valor('titular_fecha_nacimiento'), 'Titular.FechaNacimiento')),
                'ActividadRiesgosa' => $fijos['ActividadRiesgosa'] ?? -1,
                'Sexo'              => $this->tipo($this->catalogo('sexo', 'titular_sexo')),
                'EstadoCivil'       => $this->tipo($this->catalogo('estado_civil', 'titular_estado_civil')),
                'Ocupacion'         => $this->tipo($ocupacion) + ['CodigoMigra' => $ocupacion['fila']['valor_2'] ?? null],
            ],
            'Cotizacion' => [
                'Capital'                => $this->numero($this->valor('capital')),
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

    private function viaCobro(): array
    {
        $tipo = $this->catalogo('tipo_via', 'forma_pago');
        $empleador = $this->catalogo('via_cobro', 'rut_empleador');

        // RUT del empleador: el del catálogo (más confiable) o el transcrito.
        [$rut, $dv] = $empleador
            ? [$this->entero($empleador['fila']['key']), $empleador['fila']['valor_3'] ?? null]
            : $this->rut($this->valor('rut_empleador'), 'ViaCobro.Rut', false);

        return [
            'TipoVia'        => $this->tipo($tipo),
            'Rut'            => $rut,
            'RutDv'          => $dv,
            'BancoID'        => $this->entero($this->valor('banco')), // catálogo de bancos pendiente: sólo si se escribió el código
            'NumeroCuenta'   => $this->valor('numero_cuenta'),
            'Indice'         => $this->entero($empleador['fila']['valor_2'] ?? null),
            'NumeroEmpleado' => $this->valor('numero_empleado'),
        ];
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
        $v = preg_replace('/[^0-9,.\-]/', '', $valor) ?? '';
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
