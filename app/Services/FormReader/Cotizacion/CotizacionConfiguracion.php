<?php

namespace App\Services\FormReader\Cotizacion;

use App\Class\TipoDato;
use App\Models\Configuracion;
use App\Models\ProcesoSeleccionado;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Parámetros del JSON "Cotización" guardados en la tabla configuraciones.
 *
 * Reemplaza a config/form_reader_cotizacion.php. Sigue el esquema de la plataforma:
 * el proceso 50 ("proceso para aplicar lectura de ocr") se asocia a una nómina en
 * proceso_seleccionados, y sus parámetros quedan en configuraciones con
 *   proceso_id = 50, cobro_id = la nómina asociada, empresa_id = la de esa asociación,
 *   grupo     = 'form_reader_cotizacion'
 *   subgrupo  = fijos | por_defecto | general | dss | datos | datos_excluir | datos_titular | grupos | columnas_grupo
 *   atributo  = nombre del parámetro (por ejemplo IdOrigenCotizacion, titular_rut)
 *   tipo_dato = number | text | boolean | textArray (lista separada por comas, sin espacios alrededor)
 *
 * Nómina: la asociación activa (estado_id = 1) del proceso 50 en proceso_seleccionados.
 * Si hay más de una, se prefiere la de la empresa de los catálogos del OCR
 * (form_reader_catalogos.empresa_id) o la del usuario autenticado; si aún quedan varias,
 * la primera (menor id), con un aviso en el log.
 *
 * Si falta una fila se usa el valor por defecto de este archivo (defaults()) y se deja un
 * aviso en el log. Las filas se crean con: php artisan form-reader:cotizacion-configurar
 */
class CotizacionConfiguracion
{
    public const GRUPO = 'form_reader_cotizacion';

    /** procesos.id del "proceso para aplicar lectura de ocr". */
    public const PROCESO_ID = 50;

    /** Configuración ya armada por empresa durante la solicitud actual. */
    private static array $cache = [];

    /**
     * Configuración con la misma estructura que tenía config/form_reader_cotizacion.php.
     */
    public function cargar(?int $cobroId = null): array
    {
        $defaults = self::defaults();

        try {
            $nomina = $this->nomina($cobroId);
            if ($nomina === null) {
                Log::warning('FormReader cotización: el proceso '.self::PROCESO_ID.' no está asociado a ninguna nómina activa en proceso_seleccionados; se usan los valores por defecto.');

                return $defaults;
            }

            [$cobroId, $empresaId] = $nomina;
            $clave = $empresaId.'-'.$cobroId;
            if (isset(self::$cache[$clave])) {
                return self::$cache[$clave];
            }

            $filas = Configuracion::withoutGlobalScopes()
                ->where('grupo', self::GRUPO)
                ->where('proceso_id', self::PROCESO_ID)
                ->where('cobro_id', $cobroId)
                ->where('empresa_id', $empresaId)
                ->orderBy('id')
                ->get(['subgrupo', 'atributo', 'tipo_dato', 'valor']);

            if ($filas->isEmpty()) {
                Log::warning('FormReader cotización: la nómina no tiene la configuración del proceso '.self::PROCESO_ID.'; se usan los valores por defecto. Ejecute php artisan form-reader:cotizacion-configurar', ['cobro_id' => $cobroId, 'empresa_id' => $empresaId]);

                return self::$cache[$clave] = $defaults;
            }

            // [subgrupo][atributo] => valor tipado. (No se usa Configuracion::getConfiguraciones()
            // porque indexa sólo por atributo, y aquí un mismo atributo existe en varios subgrupos.)
            $bd = [];
            foreach ($filas as $fila) {
                $bd[$fila->subgrupo][$fila->atributo] = $this->tipar($fila->valor, (string) $fila->tipo_dato);
            }

            return self::$cache[$clave] = $this->armar($bd, $defaults, $cobroId);
        } catch (Throwable $e) {
            Log::error('FormReader cotización: error al leer la configuración; se usan los valores por defecto. '.$e->getMessage());

            return $defaults;
        }
    }

    /**
     * Nóminas activas asociadas al proceso OCR: [[cobro_id, empresa_id], ...] ordenadas por id.
     *
     * @return array<int, array{0:int, 1:int}>
     */
    public static function nominasAsociadas(): array
    {
        return ProcesoSeleccionado::withoutGlobalScopes()
            ->where('proceso_id', self::PROCESO_ID)
            ->where('estado_id', 1)
            ->orderBy('id')
            ->get(['cobro_id', 'empresa_id'])
            ->map(fn ($ps) => [(int) $ps->cobro_id, (int) $ps->empresa_id])
            ->unique(fn ($n) => $n[0].'-'.$n[1])
            ->values()
            ->all();
    }

    /** Limpia la caché de la solicitud (por ejemplo, después de editar la configuración). */
    public static function olvidar(): void
    {
        self::$cache = [];
    }

    /**
     * Filas para la tabla configuraciones a partir de una configuración con la estructura
     * de config/form_reader_cotizacion.php (sirve para migrar los valores actuales).
     *
     * @return array<int, array{subgrupo:string, tipo_dato:string, titulo:string, atributo:string, valor:?string, valor_posible:?string}>
     */
    public static function filas(?array $cfg = null): array
    {
        $cfg = self::mezclar(self::defaults(), $cfg ?? []);
        $filas = [];
        $agregar = function (string $subgrupo, string $atributo, string $tipo, string $titulo, $valor, ?string $posible = null) use (&$filas) {
            $filas[] = [
                'subgrupo' => $subgrupo,
                'tipo_dato' => $tipo,
                'titulo' => mb_substr($titulo, 0, 60),
                'atributo' => $atributo,
                'valor' => self::serializar($valor, $tipo),
                'valor_posible' => $posible ?? ($tipo === 'boolean' ? 'true,false' : null),
            ];
        };

        // Valores fijos del modelo
        $agregar('fijos', 'IdOrigenCotizacion', 'number', 'Id origen cotización (1035 = Venta_OCR)', $cfg['fijos']['IdOrigenCotizacion']);
        $agregar('fijos', 'ActividadRiesgosa', 'number', 'Actividad riesgosa (el modelo sólo acepta -1)', $cfg['fijos']['ActividadRiesgosa']);
        $agregar('fijos', 'ConsentimientoSegundaPoliza', 'boolean', 'Consentimiento segunda póliza (si no viene)', $cfg['fijos']['ConsentimientoSegundaPoliza']);
        $agregar('fijos', 'FotoTitular', 'text', 'Foto titular', $cfg['fijos']['FotoTitular']);
        $agregar('fijos', 'FotoFrente', 'text', 'Foto frente cédula', $cfg['fijos']['FotoFrente']);
        $agregar('fijos', 'FotoDorso', 'text', 'Foto dorso cédula', $cfg['fijos']['FotoDorso']);

        // Valores por defecto cuando el formulario no trae el dato (vacío = se informa en Errores)
        $agregar('por_defecto', 'TipoVentaID', 'number', 'Tipo venta por defecto (ej. 1004 nueva contratación)', $cfg['por_defecto']['TipoVentaID']);
        $agregar('por_defecto', 'TipoFlujoID', 'number', 'Tipo flujo por defecto (ej. 1011 tradicional presencial)', $cfg['por_defecto']['TipoFlujoID']);
        $agregar('por_defecto', 'TipoPlanID', 'number', 'Tipo plan por defecto (ej. 648 tradicional)', $cfg['por_defecto']['TipoPlanID']);
        $agregar('por_defecto', 'IdOperaciones', 'number', 'Id operaciones por defecto', $cfg['por_defecto']['IdOperaciones']);

        // Generales
        $agregar('general', 'glosa_mayusculas', 'boolean', 'Glosas de los objetos {TipoID, Glosa} en mayúsculas', $cfg['glosa_mayusculas']);
        $agregar('general', 'incluir_beneficiarios', 'boolean', 'Incluir beneficiarios en el JSON', $cfg['incluir_beneficiarios']);
        $agregar('general', 'excluir_titular', 'textArray', 'Títulos que no son del titular (patrones)', $cfg['excluir_titular']);
        $agregar('general', 'obligatorios', 'textArray', 'Datos obligatorios (se informan en Errores)', $cfg['obligatorios']);
        $agregar('general', 'paterno_posicion', 'text', 'Nombre completo: posición del apellido paterno', $cfg['paterno_posicion'], 'ultima,penultima');

        // Declaración de salud (DSS)
        $agregar('dss', 'prevision_pregunta', 'text', 'DSS: pregunta de previsión', $cfg['dss']['prevision_pregunta']);
        $agregar('dss', 'tramo_pregunta', 'text', 'DSS: pregunta de tramo Fonasa', $cfg['dss']['tramo_pregunta']);
        $agregar('dss', 'marcado', 'text', 'DSS: texto de alternativa marcada', $cfg['dss']['marcado']);
        $agregar('dss', 'isapre_id', 'number', 'DSS: id alternativa ISAPRE (previsión no encontrada)', $cfg['dss']['isapre_id']);
        foreach (['peso' => 'peso', 'estatura' => 'estatura'] as $clave => $nombre) {
            $agregar('dss', $clave.'_id', 'number', "DSS: id alternativa de {$nombre}", $cfg['dss'][$clave]['id']);
            $agregar('dss', $clave.'_pregunta', 'text', "DSS: pregunta de {$nombre}", $cfg['dss'][$clave]['pregunta']);
            $agregar('dss', $clave.'_alternativa', 'text', "DSS: descripción de la alternativa de {$nombre}", $cfg['dss'][$clave]['alternativa']);
        }

        // Datos del formulario: patrones, exclusiones y si pertenecen al titular
        foreach ($cfg['datos'] as $dato => $def) {
            $agregar('datos', $dato, 'textArray', 'Patrones: '.str_replace('_', ' ', $dato), $def['patrones'] ?? []);
            if (! empty($def['excluir'])) {
                $agregar('datos_excluir', $dato, 'textArray', 'Excluir: '.str_replace('_', ' ', $dato), $def['excluir']);
            }
            $agregar('datos_titular', $dato, 'boolean', 'Es dato del titular: '.str_replace('_', ' ', $dato), (bool) ($def['titular'] ?? false));
        }

        // Dependientes y beneficiarios
        foreach ($cfg['grupos'] as $grupo => $patrones) {
            $agregar('grupos', $grupo, 'textArray', 'Títulos del grupo: '.$grupo, $patrones);
        }
        foreach ($cfg['columnas_grupo'] as $columna => $patrones) {
            $agregar('columnas_grupo', $columna, 'textArray', 'Columna de grupo: '.str_replace('_', ' ', $columna), $patrones);
        }

        return $filas;
    }

    /**
     * Valores por defecto (los que tenía config/form_reader_cotizacion.php sin variables .env).
     */
    public static function defaults(): array
    {
        return [
            'fijos' => [
                'IdOrigenCotizacion' => 1035,
                'ActividadRiesgosa' => -1,
                'ConsentimientoSegundaPoliza' => false,
                'FotoTitular' => '0',
                'FotoFrente' => '0',
                'FotoDorso' => '0',
            ],
            'por_defecto' => [
                'TipoVentaID' => null,
                'TipoFlujoID' => null,
                'TipoPlanID' => null,
                'IdOperaciones' => null,
            ],
            'glosa_mayusculas' => true,
            'dss' => [
                'prevision_pregunta' => 'Previsión de salud',
                'tramo_pregunta' => 'Tramo Fonasa',
                'marcado' => ':selected:',
                'peso' => ['id' => 1, 'pregunta' => 'IMC', 'alternativa' => 'Cm'],
                'estatura' => ['id' => 2, 'pregunta' => 'IMC', 'alternativa' => 'Kg'],
                'isapre_id' => 30,
            ],
            'incluir_beneficiarios' => false,
            // Nombre completo del titular: posición del apellido paterno ("ultima" o "penultima").
            'paterno_posicion' => 'ultima',
            'excluir_titular' => ['%dependiente%', '%beneficiario%', '%empleador%', '%empresa%', '%agente%', '%fila%',
                '%conyuge%', '%hijo%', '%carga%', '%asegurado%adicional%', '%grupo%familiar%'],
            'datos' => [
                'titular_rut' => ['patrones' => ['%rut%titular%', '%rut%asegurado%', '%rut%contratante%', 'rut', '%rut%'], 'titular' => true],
                'titular_documento' => ['patrones' => ['%numero%documento%', '%n%documento%', '%numero%serie%', '%serie%', '%documento%'], 'titular' => true],
                'titular_nombres' => ['patrones' => ['%nombres%', 'nombre', '%nombre%'], 'titular' => true, 'excluir' => ['%apellido%', '%completo%']],
                // Nombre y apellidos en un solo campo: se separan si faltan los campos individuales.
                'titular_nombre_completo' => ['patrones' => ['%titular%nombre%completo%', '%asegurado%nombre%completo%', '%nombre%completo%', '%nombres%y%apellidos%'], 'titular' => true, 'excluir' => ['%contratante%']],
                'titular_apellido_paterno' => ['patrones' => ['%apellido%paterno%', '%primer%apellido%'], 'titular' => true],
                'titular_apellido_materno' => ['patrones' => ['%apellido%materno%', '%segundo%apellido%'], 'titular' => true],
                'titular_fecha_nacimiento' => ['patrones' => ['%fecha%nacimiento%', '%nacimiento%'], 'titular' => true],
                'titular_sexo' => ['patrones' => ['%sexo%', '%genero%'], 'titular' => true],
                'titular_estado_civil' => ['patrones' => ['%estado%civil%'], 'titular' => true],
                'titular_ocupacion' => ['patrones' => ['%ocupacion%', '%profesion%', '%oficio%'], 'titular' => true],
                'telefono' => ['patrones' => ['%celular%', '%telefono%', '%fono%', '%movil%'], 'titular' => true],
                'email' => ['patrones' => ['%email%', '%e mail%', '%correo%', '%mail%'], 'titular' => true],
                'calle' => ['patrones' => ['%calle%', '%direccion%', '%domicilio%'], 'titular' => true,
                    'excluir' => ['%numero%', '%n', '%nro%', '%depto%', '%comuna%', '%region%', '%ciudad%', '%correo%', '%electronica%']],
                'numero' => ['patrones' => ['%numero%calle%', '%numero%domicilio%', '%numero%direccion%', '%calle% n', '%domicilio% n', '%direccion% n', '%calle%nro%', 'numero', 'nro', 'n'], 'titular' => true,
                    'excluir' => ['%documento%', '%serie%', '%cuenta%', '%poliza%', '%empleado%', '%agente%', '%telefono%', '%celular%']],
                'comuna' => ['patrones' => ['%comuna%'], 'titular' => true],
                'region' => ['patrones' => ['%region%'], 'titular' => true],
                'capital' => ['patrones' => ['%capital%', '%monto%asegurado%', '%suma%asegurada%']],
                'prima' => ['patrones' => ['%prima%']],
                'plan' => ['patrones' => ['%plan%'], 'excluir' => ['%tipo%']],
                'tipo_plan' => ['patrones' => ['%tipo%de%plan%', '%tipo%plan%']],
                'cobertura' => ['patrones' => ['%cobertura%'], 'excluir' => ['%capital%', '%moneda%', '%prima%', '%tope%']],
                'forma_pago' => ['patrones' => ['%forma%de%pago%', '%via%de%cobro%', '%medio%de%pago%', '%tipo%via%']],
                'rut_empleador' => ['patrones' => ['%rut%empleador%', '%rut%empresa%', '%rut%entidad%pagadora%', '%lugar%cierre%rut%', '%empresa%rut%', '%empleador%rut%']],
                // Índice del empleador en un campo aparte (si no viene como "Rut-Dv/Índice").
                'indice_empleador' => ['patrones' => ['%lugar%cierre%indice%', '%empresa%indice%', '%empleador%indice%', '%indice%empleador%', 'indice']],
                'numero_cuenta' => ['patrones' => ['%numero%cuenta%', '%n%cuenta%', '%nro%cuenta%', '%cuenta%'], 'excluir' => ['%tipo%']],
                'banco' => ['patrones' => ['%banco%']],
                'numero_empleado' => ['patrones' => ['%numero%empleado%', '%n%empleado%', '%codigo%empleado%', '%ficha%']],
                'agente' => ['patrones' => ['%codigo%agente%', '%cod%agente%', '%numero%agente%', '%nro%agente%', '%agente%codigo%', '%vendedor%codigo%', '%codigo%vendedor%', 'agente']],
                // Título genérico de código ("Código") que se toma como código del agente sólo si
                // está en la sección del agente o justo después de un campo del agente.
                'agente_codigo' => ['patrones' => ['codigo', 'cod', 'codigo vendedor', 'nro', 'numero']],
                'agente_contexto' => ['patrones' => ['%agente%', '%vendedor%', '%ejecutivo%venta%', '%corredor%']],
                'id_operaciones' => ['patrones' => ['%id%operaciones%', '%operaciones%']],
                'fecha_cotizacion' => ['patrones' => ['%fecha%cotizacion%', '%fecha%solicitud%', '%fecha%propuesta%', '%fecha%firma%', 'fecha']],
                'tipo_venta' => ['patrones' => ['%tipo%venta%']],
                'tipo_flujo' => ['patrones' => ['%tipo%flujo%']],
                'consentimiento_segunda_poliza' => ['patrones' => ['%consentimiento%segunda%poliza%', '%segunda%poliza%']],
                'prevision' => ['patrones' => ['%prevision%', '%sistema%salud%'], 'excluir' => ['%tramo%']],
                'tramo_fonasa' => ['patrones' => ['%tramo%']],
                'peso' => ['patrones' => ['%peso%']],
                'estatura' => ['patrones' => ['%estatura%', '%altura%', '%talla%']],
            ],
            'grupos' => [
                'dependientes' => ['%dependiente%', '%asegurado%adicional%', '%carga%', '%grupo%familiar%', '%asegurados%'],
                'beneficiarios' => ['%beneficiario%'],
            ],
            'columnas_grupo' => [
                'rut' => ['%rut%'],
                'apellido_paterno' => ['%apellido%paterno%', '%primer%apellido%'],
                'apellido_materno' => ['%apellido%materno%', '%segundo%apellido%'],
                'nombre' => ['%nombres%', '%nombre%'],
                'fecha_nacimiento' => ['%fecha%nacimiento%', '%nacimiento%'],
                'sexo' => ['%sexo%', '%genero%'],
                'tipo_asegurado' => ['%tipo%asegurado%'],
                'parentesco' => ['%parentesco%', '%relacion%', '%vinculo%'],
                'porcentaje' => ['%porcentaje%', '%participacion%'],
            ],
            'obligatorios' => [
                'Titular.Rut', 'Titular.Nombre', 'Titular.ApellidoPaterno', 'Titular.FechaNacimiento',
                'Titular.Sexo.TipoID', 'Cotizacion.Plan.ID', 'TipoVentaID', 'TipoFlujoID', 'ViaCobro.TipoVia.TipoID',
            ],
        ];
    }

    // ------------------------------------------------------------------ internos

    /**
     * Nómina (cobro_id) y empresa cuya configuración se usa (ver descripción de la clase).
     *
     * @return array{0:int, 1:int}|null
     */
    private function nomina(?int $cobroId): ?array
    {
        $nominas = self::nominasAsociadas();
        if ($cobroId !== null) {
            $nominas = array_values(array_filter($nominas, fn ($n) => $n[0] === $cobroId));
        }
        if ($nominas === []) {
            return null;
        }

        $empresa = (int) (config('form_reader_catalogos.empresa_id') ?: Auth::user()?->empresa_id);
        if ($empresa && count($nominas) > 1) {
            $deEmpresa = array_values(array_filter($nominas, fn ($n) => $n[1] === $empresa));
            $nominas = $deEmpresa ?: $nominas;
        }

        if (count($nominas) > 1) {
            Log::info('FormReader cotización: el proceso '.self::PROCESO_ID.' está asociado a varias nóminas; se usa la primera', ['cobro_id' => $nominas[0][0], 'nominas' => array_column($nominas, 0)]);
        }

        return $nominas[0];
    }

    /** Arma la estructura final: valores de la BD sobre los valores por defecto. */
    private function armar(array $bd, array $defaults, int $cobroId): array
    {
        $cfg = $defaults;
        $faltantes = [];

        $tomar = function (string $subgrupo, string $atributo, $porDefecto) use ($bd, &$faltantes) {
            if (isset($bd[$subgrupo]) && array_key_exists($atributo, $bd[$subgrupo])) {
                return $bd[$subgrupo][$atributo];
            }
            $faltantes[] = $subgrupo.'.'.$atributo;

            return $porDefecto;
        };

        foreach (array_keys($defaults['fijos']) as $a) {
            $cfg['fijos'][$a] = $tomar('fijos', $a, $defaults['fijos'][$a]);
        }
        foreach (array_keys($defaults['por_defecto']) as $a) {
            $cfg['por_defecto'][$a] = $tomar('por_defecto', $a, $defaults['por_defecto'][$a]);
        }
        foreach (['glosa_mayusculas', 'incluir_beneficiarios', 'excluir_titular', 'obligatorios', 'paterno_posicion'] as $a) {
            $cfg[$a] = $tomar('general', $a, $defaults[$a]);
        }
        $cfg['glosa_mayusculas'] = (bool) $cfg['glosa_mayusculas'];
        $cfg['incluir_beneficiarios'] = (bool) $cfg['incluir_beneficiarios'];
        $cfg['excluir_titular'] = (array) ($cfg['excluir_titular'] ?? []);
        $cfg['obligatorios'] = (array) ($cfg['obligatorios'] ?? []);

        foreach (['prevision_pregunta', 'tramo_pregunta', 'marcado', 'isapre_id'] as $a) {
            $cfg['dss'][$a] = $tomar('dss', $a, $defaults['dss'][$a]);
        }
        foreach (['peso', 'estatura'] as $m) {
            foreach (['id', 'pregunta', 'alternativa'] as $a) {
                $cfg['dss'][$m][$a] = $tomar('dss', $m.'_'.$a, $defaults['dss'][$m][$a]);
            }
        }

        // Datos: los de la BD (incluidos los nuevos que agregue el administrador) y, si falta alguno, el por defecto.
        $datos = [];
        $nombres = array_unique(array_merge(array_keys($defaults['datos']), array_keys($bd['datos'] ?? [])));
        foreach ($nombres as $dato) {
            $def = $defaults['datos'][$dato] ?? ['patrones' => []];
            $datos[$dato] = [
                'patrones' => (array) $tomar('datos', $dato, $def['patrones'] ?? []),
                'excluir' => (array) ($bd['datos_excluir'][$dato] ?? ($def['excluir'] ?? [])),
                'titular' => (bool) ($bd['datos_titular'][$dato] ?? ($def['titular'] ?? false)),
            ];
        }
        $cfg['datos'] = $datos;

        foreach (['grupos', 'columnas_grupo'] as $sub) {
            $nombres = array_unique(array_merge(array_keys($defaults[$sub]), array_keys($bd[$sub] ?? [])));
            foreach ($nombres as $n) {
                $cfg[$sub][$n] = (array) $tomar($sub, $n, $defaults[$sub][$n] ?? []);
            }
        }

        if ($faltantes !== []) {
            Log::warning('FormReader cotización: parámetros sin fila en configuraciones; se usa el valor por defecto', [
                'cobro_id' => $cobroId,
                'faltantes' => $faltantes,
            ]);
        }

        return $cfg;
    }

    /**
     * Valores de $sobre sobre $base. Las listas se reemplazan completas (array_replace_recursive
     * las mezclaba posición por posición y dejaba patrones sobrantes de la base).
     */
    private static function mezclar(array $base, array $sobre): array
    {
        foreach ($sobre as $clave => $valor) {
            $esMapa = fn ($a) => is_array($a) && $a !== [] && ! array_is_list($a);
            $base[$clave] = ($esMapa($valor) && $esMapa($base[$clave] ?? null))
                ? self::mezclar($base[$clave], $valor)
                : $valor;
        }

        return $base;
    }

    /** Convierte el texto de la BD al tipo indicado. */
    private function tipar(?string $valor, string $tipo)
    {
        if ($tipo === 'textArray') {
            $lista = array_map('trim', explode(',', (string) $valor));

            return array_values(array_filter($lista, fn ($v) => $v !== ''));
        }

        // number/text/boolean/date: mismo criterio que el resto de la plataforma.
        return TipoDato::getDatoTipado($valor, $tipo);
    }

    /** Valor para la columna configuraciones.valor (varchar 255). */
    private static function serializar($valor, string $tipo): ?string
    {
        if ($valor === null || $valor === '') {
            return null;
        }

        if ($tipo === 'textArray') {
            foreach ((array) $valor as $v) {
                if (str_contains((string) $v, ',')) {
                    throw new \InvalidArgumentException("El patrón \"{$v}\" contiene una coma; la lista se guarda separada por comas.");
                }
            }
        }

        return match ($tipo) {
            'boolean' => $valor ? 'true' : 'false',
            'textArray' => implode(',', array_map(fn ($v) => trim((string) $v), (array) $valor)),
            default => (string) $valor,
        };
    }
}
