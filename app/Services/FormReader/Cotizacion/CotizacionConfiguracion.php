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
 *   subgrupo  = fijos | por_defecto | general | obligatorios | dss | datos | datos_excluir | datos_titular
 *               | grupos | columnas_grupo | planes | coberturas | personas | api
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

        // Valores por defecto cuando el formulario no trae el dato (vacío = se informa en Errores)
        $agregar('por_defecto', 'TipoVentaID', 'number', 'Tipo venta por defecto (ej. 1004 nueva contratación)', $cfg['por_defecto']['TipoVentaID']);
        $agregar('por_defecto', 'TipoFlujoID', 'number', 'Tipo flujo por defecto (ej. 1011 tradicional presencial)', $cfg['por_defecto']['TipoFlujoID']);
        $agregar('por_defecto', 'TipoPlanID', 'number', 'Tipo plan por defecto (ej. 648 tradicional)', $cfg['por_defecto']['TipoPlanID']);
        $agregar('por_defecto', 'IdOperaciones', 'number', 'Id operaciones por defecto', $cfg['por_defecto']['IdOperaciones']);
        $agregar('por_defecto', 'NumeroDocumento', 'text', 'N° documento del titular si no viene', $cfg['por_defecto']['NumeroDocumento']);
        $agregar('por_defecto', 'agente_codigo', 'text', 'Código del agente si no se reconoce', $cfg['por_defecto']['agente_codigo']);
        $agregar('por_defecto', 'tipo_via_id', 'number', 'TipoVia si no se reconoce (366 planilla)', $cfg['por_defecto']['tipo_via_id']);
        $agregar('por_defecto', 'ocupacion_id', 'number', 'Ocupación si no se reconoce (697)', $cfg['por_defecto']['ocupacion_id']);
        $agregar('por_defecto', 'parentesco_id', 'number', 'Parentesco si no se reconoce (4 Otro)', $cfg['por_defecto']['parentesco_id']);
        $agregar('por_defecto', 'comuna_id', 'number', 'Comuna si no se lee (348 Santiago)', $cfg['por_defecto']['comuna_id']);

        // Generales
        $agregar('general', 'glosa_mayusculas', 'boolean', 'Glosas de los objetos {TipoID, Glosa} en mayúsculas', $cfg['glosa_mayusculas']);
        $agregar('general', 'incluir_beneficiarios', 'boolean', 'Incluir beneficiarios en el JSON', $cfg['incluir_beneficiarios']);
        $agregar('general', 'excluir_titular', 'textArray', 'Títulos que no son del titular (patrones)', $cfg['excluir_titular']);
        $agregar('general', 'obligatorios', 'textArray', 'Datos obligatorios (se informan en Errores)', $cfg['obligatorios']);
        $agregar('general', 'paterno_posicion', 'text', 'Nombre completo: posición del apellido paterno', $cfg['paterno_posicion'], 'ultima,penultima');
        $agregar('general', 'tipo_via_validas', 'textArray', 'ViaCobro.TipoVia.TipoID aceptados por la API', $cfg['tipo_via_validas']);
        $agregar('general', 'planes_con_dps', 'textArray', 'Planes que pueden requerir DPS oncológica', $cfg['planes_con_dps']);
        $agregar('general', 'via_cobro_estricto', 'boolean', 'RUT/índice vía cobro fuera del catálogo = bloqueante', $cfg['via_cobro_estricto']);
        $agregar('general', 'duplicados_bloquean', 'boolean', 'Campos duplicados con valores distintos = bloqueante', $cfg['duplicados_bloquean']);

        // Datos obligatorios de la guía de integración, por sección (cada lista cabe en 255 caracteres).
        foreach ($cfg['obligatorios_guia'] as $seccion => $rutas) {
            $agregar('obligatorios', $seccion, 'textArray', 'Obligatorios API: '.$seccion, $rutas);
        }

        // Parámetros por plan: "TipoFlujoID=1009,TipoPlanID=649,Nombre=PF A Medida,Coberturas=si".
        foreach ($cfg['planes'] as $planId => $p) {
            $agregar('planes', (string) $planId, 'textArray', 'Plan '.$planId.': '.($p['Nombre'] ?? ''), self::planATexto($p));
        }

        // Coberturas seleccionadas (plan modular 241)
        $c = $cfg['coberturas'];
        $agregar('coberturas', 'base', 'textArray', 'Coberturas base/fijas del titular (IDs)', $c['base']);
        $agregar('coberturas', 'titular_id', 'number', 'TipoID del titular en coberturas', $c['titular_id']);
        $agregar('coberturas', 'marcado', 'textArray', 'Valores que indican cobertura marcada', $c['marcado']);
        $agregar('coberturas', 'excluir', 'textArray', 'Campos de cobertura que no se marcan (patrones)', $c['excluir']);
        $agregar('coberturas', 'alias', 'textArray', 'Nombre en el formulario = ID de cobertura', $c['alias']);
        foreach ($c['grupos'] as $tipoId => $patrones) {
            $agregar('coberturas', 'grupo_'.$tipoId, 'textArray', 'Secciones de coberturas del tipo '.$tipoId, $patrones);
            $agregar('coberturas', 'nombre_'.$tipoId, 'text', 'Nombre del tipo de asegurado '.$tipoId, $c['nombres_grupo'][$tipoId] ?? null);
        }

        // Beneficiarios y dependientes
        $agregar('personas', 'email_titular', 'boolean', 'Sin correo propio: usar el del titular', $cfg['personas']['email_titular']);
        $agregar('personas', 'parentesco_familia_id', 'text', 'Beneficiarios: parentesco.familiaID', $cfg['personas']['parentesco_familia_id']);

        // API Emisión Póliza (recurso Cotizacion/guardar-partner). URL base y token en la tabla bovedas.
        $a = $cfg['api'];
        $agregar('api', 'habilitado', 'boolean', 'Enviar la cotización a la API al cerrar la última revisión', $a['habilitado']);
        $agregar('api', 'boveda_id', 'number', 'bovedas.id con URL base (url_externa) y token (secret_key)', $a['boveda_id']);
        $agregar('api', 'recurso', 'text', 'Recurso de la API (se agrega a la URL base)', $a['recurso']);
        $agregar('api', 'esquema_auth', 'text', 'Esquema del header Authorization', $a['esquema_auth']);
        $agregar('api', 'timeout', 'number', 'Segundos de espera de la respuesta', $a['timeout']);
        $agregar('api', 'modo', 'text', 'sincrono: al guardar; cola: en segundo plano', $a['modo'], 'sincrono,cola');
        $agregar('api', 'reintentos', 'number', 'Reintentos en cola ante error 5xx o de conexión', $a['reintentos']);
        $agregar('api', 'espera_reintentos', 'textArray', 'Minutos de espera antes de cada reintento', $a['espera_reintentos']);
        $agregar('api', 'connect_timeout', 'number', 'Segundos de espera para conectar con la API', $a['connect_timeout']);
        $agregar('api', 'reintento_inmediato', 'boolean', 'Repetir una vez en el acto si no hubo conexión', $a['reintento_inmediato']);
        $agregar('api', 'enviar_con_errores', 'boolean', 'Enviar aunque haya errores bloqueantes', $a['enviar_con_errores']);

        // Declaración de salud (DSS)
        $agregar('dss', 'prevision_pregunta', 'text', 'DSS: pregunta de previsión', $cfg['dss']['prevision_pregunta']);
        $agregar('dss', 'tramo_pregunta', 'text', 'DSS: pregunta de tramo Fonasa', $cfg['dss']['tramo_pregunta']);
        $agregar('dss', 'marcado', 'text', 'DSS: texto de alternativa marcada', $cfg['dss']['marcado']);
        $agregar('dss', 'isapre_id', 'number', 'DSS: id alternativa ISAPRE (previsión no encontrada)', $cfg['dss']['isapre_id']);
        $agregar('dss', 'fonasa_id', 'number', 'DSS: id alternativa FONASA (exige tramo)', $cfg['dss']['fonasa_id']);
        $agregar('dss', 'incluir_preguntas', 'boolean', 'DSS: enviar siempre las preguntas de salud (SI/NO)', $cfg['dss']['incluir_preguntas']);
        $agregar('dss', 'respuesta_por_defecto', 'text', 'DSS: respuesta si la pregunta no se leyó', $cfg['dss']['respuesta_por_defecto'], 'NO,SI');
        foreach (['peso' => 'peso', 'estatura' => 'estatura', 'presion' => 'presión arterial'] as $clave => $nombre) {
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
            ],
            'por_defecto' => [
                'TipoVentaID' => null,
                'TipoFlujoID' => null,
                'TipoPlanID' => null,
                'IdOperaciones' => null,
                // Titular.NumeroDocumento si el formulario no trae el número de serie de la cédula.
                'NumeroDocumento' => '0',
                // Valores por defecto cuando el dato no se lee o no está en el catálogo (validación del cliente).
                'agente_codigo' => '5102',   // catálogo agentes (agente de QA)
                'tipo_via_id' => 366,        // DESCUENTO_PLANILLA
                'ocupacion_id' => 697,       // ACTIVIDAD NO ESPECIFICADA
                'parentesco_id' => 4,        // Otro
                'comuna_id' => 348,          // Santiago (Región Metropolitana)
            ],
            'glosa_mayusculas' => true,
            'dss' => [
                'prevision_pregunta' => 'Previsión de salud',
                'tramo_pregunta' => 'Tramo Fonasa',
                'marcado' => ':selected:',
                // Hoja "Alternativa DSS" corregida: 1 = estatura en centímetros, 2 = peso en kilos.
                'estatura' => ['id' => 1, 'pregunta' => 'IMC', 'alternativa' => 'Cm'],
                'peso' => ['id' => 2, 'pregunta' => 'IMC', 'alternativa' => 'Kg'],
                'isapre_id' => 30,
                'fonasa_id' => 31,
                // Presión arterial: el formulario no la pregunta; la API la exige (ejemplos del cliente: 4 "Normal").
                'presion' => ['id' => 4, 'pregunta' => 'Presión Arterial', 'alternativa' => 'Normal'],
                // Preguntas de la Declaración Personal de Salud: se envían SIEMPRE (la API rechaza con
                // "No ingresó las respuestas de la DSS"). AlternativaID del catálogo "Alternativa DSS";
                // ValorRespuesta "true"; DescripcionAlternativa = lo marcado en el formulario ("NO"/"SI").
                // Pregunta: texto de los ejemplos del cliente (algunos superan los 255 caracteres de
                // configuraciones.valor, por eso se definen aquí). Orden = el de los ejemplos.
                'incluir_preguntas' => true,
                'respuesta_por_defecto' => 'NO',   // pregunta que no se leyó en el formulario
                'preguntas' => [
                    ['id' => 7, 'letra' => 'I', 'patrones' => ['%tumores%'],
                        'pregunta' => 'Tumor benigno, nódulos, quistes, pólipos u otro tipo de lesiones benignas'],
                    ['id' => 9, 'letra' => 'A', 'patrones' => ['%cardiovascular%', '%cardiaca%'],
                        'pregunta' => 'Cardiacas, cardiovasculares, cerebrovasculares, aneurisma, hipertensión'],
                    ['id' => 11, 'letra' => 'B', 'patrones' => ['%respiratorio%'],
                        'pregunta' => 'Respiratorias, broncopulmonares, renales, digestivas, urinarias, genitales, del sistema reproductor'],
                    ['id' => 13, 'letra' => 'C', 'patrones' => ['%osteoarticular%'],
                        'pregunta' => 'Reumatológicas, autoinmunes, osteoarticulares, musculares'],
                    ['id' => 15, 'letra' => 'K', 'patrones' => ['%ojos%oido%', '%ojos%'],
                        'pregunta' => 'Dermatológicas, oftalmológicas, de oído, nariz y/o garganta'],
                    ['id' => 17, 'letra' => 'D', 'patrones' => ['%neurologico%'],
                        'pregunta' => 'Neurológicas, psiquiátricas, en tratamiento por consumo de alcohol y/o drogas'],
                    ['id' => 19, 'letra' => 'G', 'patrones' => ['%metabolico%'],
                        'pregunta' => 'Endocrinológicas, metabólicas, resistencia a la insulina, intolerancia a la glucosa, diabetes, colesterol elevado'],
                    ['id' => 21, 'letra' => 'T', 'patrones' => ['%otras%enfermedades%'],
                        'pregunta' => 'En tratamiento, estudio, cirugías, procedimientos, hospitalizaciones pendientes'],
                    ['id' => 23, 'letra' => 'J', 'patrones' => ['%inmunologico%'],
                        'pregunta' => 'Diagnosticado como positivo en enfermedades infecciosas (VIH, venéreas, hepatitis B o C)'],
                    ['id' => 25, 'letra' => 'P', 'patrones' => ['%embarazo%', '%embarazada%'],
                        'pregunta' => 'Se encuentra embarazada'],
                    ['id' => 547, 'letra' => 'R', 'patrones' => ['%covid%'],
                        'pregunta' => '¿Ha sido hospitalizado por diagnóstico de Covid?'],
                    ['id' => 841, 'letra' => 'S', 'patrones' => ['%cancer%'],
                        'pregunta' => '¿Ha o han padecido algún cáncer o tumor maligno (incluye leucemia, linfoma, melanoma, mieloma múltiple) el cual se encuentre actualmente en tratamiento?'],
                    ['id' => 843, 'letra' => 'Q', 'patrones' => ['%oncologica%tratamiento%', '%enfermedad%oncologica%'],
                        'pregunta' => '¿Ha o han padecido alguna enfermedad oncológica por la cual ha recibido tratamiento? Considere que no es obligatoria la declaración de patologías oncológicas, respecto de las cuáles hayan transcurrido cinco años desde la finalización del tratamiento radical sin recaída posterior, en virtud de lo dispuesto en el artículo 8° bis de la Ley N° 21.258'],
                    ['id' => 29, 'letra' => 'U', 'patrones' => ['%deporte%', '%hobby%riesgoso%'],
                        'pregunta' => 'Tú o tus dependientes realizan algún deporte o hobby riesgoso tales como: paracaidismo, parapente, alas delta, bungee, andinismo, surf, automovilismo, motociclismo, uso de moto, bicicleta, scooter eléctrico como transporte, buceo, motonáutica, canopy, navegación a vela, boxeo, artes marciales, hípica, rodeo, piloto, estudiante de piloto, pasajero de línea área no regular.  (No considerar running, pilates, spinning, yoga, zumba, futbol, basquetball, tenis).'],
                    ['id' => 333, 'letra' => null, 'patrones' => ['%actividad%laboral%riesgosa%', '%oficio%riesgoso%', '%laboral%riesgoso%'],
                        'pregunta' => 'Realizas alguna actividad laboral u oficio riesgoso, por ejemplo: bombero, soldador, construcción, refinería, minería, trabajos en altura, transportista, alto voltaje, orden y seguridad con uso de armas, manejo de explosivos, sustancias peligrosas u otros. (No considerar actividades laborales realizadas mayormente en oficina).'],
                ],
                // Letras de la DSS del formulario que no tienen AlternativaID en el catálogo: si vienen
                // en "Sí" se avisa (no se pueden enviar).
                'sin_alternativa' => ['E GASTROINTESTINAL', 'F UROLOGICO', 'H HORMONAL', 'L REPRODUCTOR', 'M DE LA INFANCIA',
                    'N ACCIDENTES', 'Ñ SALUD MENTAL', 'O PROTESIS'],
            ],
            // La guía de integración pide los beneficiarios (la suma de porcentajes debe ser 100).
            'incluir_beneficiarios' => true,
            // Nombre completo del titular: posición del apellido paterno ("ultima" o "penultima").
            // Validación del cliente (20 JSON): el paterno es la penúltima palabra ("TOMAS FREDES AVILA").
            'paterno_posicion' => 'penultima',
            // Medios de cobro que acepta la API (ViaCobro.TipoVia.TipoID).
            'tipo_via_validas' => ['365', '366'],
            // Planes que pueden requerir la DPS oncológica (el formulario no la trae: se avisa).
            'planes_con_dps' => ['252'],
            // Vía de cobro: un RUT de empresa que no está en el catálogo via_cobro, o un índice que ese
            // RUT no tiene, es un error bloqueante (false: sólo aviso, se envía lo escrito).
            'via_cobro_estricto' => true,
            // Campos con el mismo nombre y valores distintos: error bloqueante (false: sólo aviso).
            'duplicados_bloquean' => true,
            // Parámetros por plan de la guía (sección 7): TipoFlujoID y TipoPlanID de los ejemplos,
            // nombre comercial y si lleva CoberturasSeleccionadas (sólo el 241; el resto envía null).
            'planes' => [
                '241' => ['TipoFlujoID' => 1009, 'TipoPlanID' => 649, 'Nombre' => 'PF A Medida', 'Coberturas' => true],
                '106' => ['TipoFlujoID' => 1011, 'TipoPlanID' => 648, 'Nombre' => 'Protección Familiar Dos', 'Coberturas' => false],
                '1' => ['TipoFlujoID' => 1011, 'TipoPlanID' => 648, 'Nombre' => 'Protección Familiar Mujer', 'Coberturas' => false],
                '2' => ['TipoFlujoID' => 1011, 'TipoPlanID' => 648, 'Nombre' => 'Protección Familiar Top', 'Coberturas' => false],
                '252' => ['TipoFlujoID' => 1025, 'TipoPlanID' => 1023, 'Nombre' => 'Oncológico Familiar', 'Coberturas' => false],
            ],
            'coberturas' => [
                // Base/fijas del plan 241 para el titular (guía 4.5).
                'base' => ['1', '2', '3', '37'],
                'titular_id' => 593,
                'marcado' => ['marcado', 'x', 'si', 'selected', 'seleccionado', 'true'],
                'excluir' => ['%usrt%', '%capital%', '%moneda%', '%prima%'],
                // En las secciones de adicionales, "Oncológico" es la cobertura 65 (ejemplo 7.1 de la guía).
                'alias' => ['oncologico=65', 'urgencia dental=98'],
                // Sección del formulario → tipo de asegurado (catálogo tipo_asegurado).
                'grupos' => [
                    593 => ['%cobertura%base%', '%cobertura%adicional%', '%cobertura%opcional%', '%titular%cobertura%'],
                    595 => ['%conyuge%'],
                    594 => ['%hijo%'],
                    1030 => ['%madre%', '%padre%'],
                ],
                'nombres_grupo' => [593 => 'Titular', 595 => 'Cónyuge', 594 => 'Hijos', 1030 => 'Padres'],
            ],
            'personas' => [
                // Beneficiario o dependiente sin correo: se usa el del titular (así vienen los ejemplos).
                'email_titular' => true,
                'parentesco_familia_id' => '467',
            ],
            'api' => [
                'habilitado' => false,
                'boveda_id' => null,
                'recurso' => 'Cotizacion/guardar-partner',
                'esquema_auth' => 'Bearer',
                'timeout' => 30,
                'modo' => 'sincrono',
                'reintentos' => 3,
                // Minutos antes de cada reintento automático (el último valor se repite si hay más reintentos).
                'espera_reintentos' => ['2', '10', '30', '60'],
                // Segundos para establecer la conexión (antes fijo en 10).
                'connect_timeout' => 10,
                // Sin conexión: se repite una vez a los 2 segundos antes de dejarlo para la cola.
                'reintento_inmediato' => true,
                // Con errores bloqueantes no se envía (validación del cliente: "exigir ausencia de errores bloqueantes").
                'enviar_con_errores' => false,
            ],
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
                'titular_ocupacion' => ['patrones' => ['%actividad%laboral%', '%ocupacion%', '%profesion%', '%oficio%'], 'titular' => true],
                'telefono' => ['patrones' => ['%celular%', '%telefono%', '%fono%', '%movil%'], 'titular' => true],
                'email' => ['patrones' => ['%email%', '%e mail%', '%correo%', '%mail%'], 'titular' => true],
                'calle' => ['patrones' => ['%calle%', '%direccion%', '%domicilio%'], 'titular' => true,
                    'excluir' => ['%numero%', '%n', '%nro%', '%comuna%', '%region%', '%ciudad%', '%correo%', '%electronica%']],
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
                'fecha_nacimiento' => ['%fecha%nacimiento%', '%nacimiento%', '%fecha%nac%'],
                'sexo' => ['%sexo%', '%genero%'],
                'tipo_asegurado' => ['%tipo%asegurado%'],
                'parentesco' => ['%parentesco%', '%relacion%', '%vinculo%'],
                'porcentaje' => ['%porcentaje%', '%participacion%'],
                'email' => ['%mail%', '%correo%'],
                'telefono' => ['%telefono%', '%celular%', '%fono%'],
            ],
            'obligatorios' => [
                'Titular.Rut', 'Titular.Nombre', 'Titular.ApellidoPaterno', 'Titular.FechaNacimiento',
                'Titular.Sexo.TipoID', 'Cotizacion.Plan.ID', 'TipoVentaID', 'TipoFlujoID', 'ViaCobro.TipoVia.TipoID',
            ],
            // Campos obligatorios (S) de la guía de integración, sección 4.
            'obligatorios_guia' => [
                'cabecera' => ['IdOrigenCotizacion', 'IdentificadorExterno', 'TipoFlujoID', 'TipoVentaID', 'AgenteID',
                    'RutAgente', 'RutDvAgente', 'FechaCotizacion', 'ViaCobro.TipoVia.TipoID', 'ViaCobro.TipoVia.Glosa'],
                'titular' => ['Titular.Rut', 'Titular.RutDV', 'Titular.NumeroDocumento', 'Titular.Nombre', 'Titular.FechaNacimiento',
                    'Titular.Sexo.TipoID', 'Titular.EstadoCivil.TipoID', 'Titular.Ocupacion.TipoID'],
                'cotizacion' => ['Cotizacion.Capital', 'Cotizacion.Plan.ID', 'Cotizacion.Plan.Nombre', 'Cotizacion.Prima', 'Cotizacion.TipoPlanID'],
                'contacto' => ['Direccion.Calle', 'Direccion.ComunaID', 'Direccion.RegionID', 'DatosContacto.Telefono', 'DatosContacto.Email'],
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
        foreach (['glosa_mayusculas', 'incluir_beneficiarios', 'excluir_titular', 'obligatorios', 'paterno_posicion', 'tipo_via_validas', 'planes_con_dps',
            'via_cobro_estricto', 'duplicados_bloquean'] as $a) {
            $cfg[$a] = $tomar('general', $a, $defaults[$a]);
        }
        $cfg['via_cobro_estricto'] = (bool) $cfg['via_cobro_estricto'];
        $cfg['duplicados_bloquean'] = (bool) $cfg['duplicados_bloquean'];
        $cfg['tipo_via_validas'] = (array) ($cfg['tipo_via_validas'] ?? []);
        $cfg['planes_con_dps'] = (array) ($cfg['planes_con_dps'] ?? []);
        $cfg['glosa_mayusculas'] = (bool) $cfg['glosa_mayusculas'];
        $cfg['incluir_beneficiarios'] = (bool) $cfg['incluir_beneficiarios'];
        $cfg['excluir_titular'] = (array) ($cfg['excluir_titular'] ?? []);
        $cfg['obligatorios'] = (array) ($cfg['obligatorios'] ?? []);

        // Obligatorios de la guía (subgrupo obligatorios, una fila por sección) se suman a general.obligatorios.
        foreach (array_keys($defaults['obligatorios_guia']) as $seccion) {
            $cfg['obligatorios_guia'][$seccion] = (array) $tomar('obligatorios', $seccion, $defaults['obligatorios_guia'][$seccion]);
        }
        foreach (array_diff_key($bd['obligatorios'] ?? [], $defaults['obligatorios_guia']) as $seccion => $rutas) {
            $cfg['obligatorios_guia'][$seccion] = (array) $rutas;   // secciones agregadas por el administrador
        }
        $cfg['obligatorios'] = array_values(array_unique(array_merge($cfg['obligatorios'], ...array_values($cfg['obligatorios_guia']))));

        // Planes: los de la BD (incluidos los que agregue el administrador) sobre los por defecto.
        $planes = [];
        foreach (array_unique(array_merge(array_map('strval', array_keys($defaults['planes'])), array_map('strval', array_keys($bd['planes'] ?? [])))) as $planId) {
            $planes[$planId] = isset($bd['planes'][$planId])
                ? self::planDesdeTexto((array) $bd['planes'][$planId])
                : $tomar('planes', $planId, $defaults['planes'][$planId] ?? []);
        }
        $cfg['planes'] = $planes;

        // Coberturas
        $dc = $defaults['coberturas'];
        $bc = $bd['coberturas'] ?? [];
        foreach (['base', 'marcado', 'excluir', 'alias'] as $a) {
            $cfg['coberturas'][$a] = (array) $tomar('coberturas', $a, $dc[$a]);
        }
        $cfg['coberturas']['titular_id'] = (int) $tomar('coberturas', 'titular_id', $dc['titular_id']);
        $tipos = array_keys($dc['grupos']);
        foreach (array_keys($bc) as $atributo) {
            if (preg_match('/^grupo_(\d+)$/', (string) $atributo, $m)) {
                $tipos[] = (int) $m[1];
            }
        }
        $cfg['coberturas']['grupos'] = [];
        $cfg['coberturas']['nombres_grupo'] = [];
        foreach (array_unique($tipos) as $tipoId) {
            $cfg['coberturas']['grupos'][$tipoId] = (array) $tomar('coberturas', 'grupo_'.$tipoId, $dc['grupos'][$tipoId] ?? []);
            $cfg['coberturas']['nombres_grupo'][$tipoId] = $tomar('coberturas', 'nombre_'.$tipoId, $dc['nombres_grupo'][$tipoId] ?? null);
        }

        foreach (array_keys($defaults['personas']) as $a) {
            $cfg['personas'][$a] = $tomar('personas', $a, $defaults['personas'][$a]);
        }
        foreach (array_keys($defaults['api']) as $a) {
            $cfg['api'][$a] = $tomar('api', $a, $defaults['api'][$a]);
        }
        $cfg['api']['habilitado'] = (bool) $cfg['api']['habilitado'];
        $cfg['api']['enviar_con_errores'] = (bool) $cfg['api']['enviar_con_errores'];
        $cfg['api']['espera_reintentos'] = (array) ($cfg['api']['espera_reintentos'] ?? []);

        foreach (['prevision_pregunta', 'tramo_pregunta', 'marcado', 'isapre_id', 'fonasa_id', 'incluir_preguntas', 'respuesta_por_defecto'] as $a) {
            $cfg['dss'][$a] = $tomar('dss', $a, $defaults['dss'][$a]);
        }
        // Preguntas DSS (textos largos): sólo en el código.
        $cfg['dss']['preguntas'] = $defaults['dss']['preguntas'];
        $cfg['dss']['sin_alternativa'] = $defaults['dss']['sin_alternativa'];
        foreach (['peso', 'estatura', 'presion'] as $m) {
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

    /** ['TipoFlujoID' => 1009, 'Nombre' => 'PF A Medida', 'Coberturas' => true] → ["TipoFlujoID=1009", "Nombre=PF A Medida", "Coberturas=si"]. */
    private static function planATexto(array $plan): array
    {
        $lista = [];
        foreach ($plan as $clave => $valor) {
            $lista[] = $clave.'='.(is_bool($valor) ? ($valor ? 'si' : 'no') : (string) $valor);
        }

        return $lista;
    }

    /** Inverso de planATexto(): números como int y Coberturas como bool. */
    private static function planDesdeTexto(array $lista): array
    {
        $plan = [];
        foreach ($lista as $par) {
            if (! str_contains((string) $par, '=')) {
                continue;
            }
            [$clave, $valor] = array_map('trim', explode('=', (string) $par, 2));
            $plan[$clave] = match (true) {
                $clave === 'Coberturas' => in_array(mb_strtolower($valor), ['si', 'sí', 'true', '1'], true),
                preg_match('/^-?\d+$/', $valor) === 1 => (int) $valor,
                default => $valor,
            };
        }

        return $plan;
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
