<?php

namespace App\Services\FormReader\Cotizacion;

use App\Jobs\FormReader\EnviarEmisionPolizaJob;
use App\Models\Boveda;
use App\Models\FormCotizacionEnvio;
use App\Models\FormDocument;
use Carbon\CarbonInterface;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Envío del JSON Cotización a la API Emisión Póliza (Venta/Ingresar – Protección Familiar).
 *
 *   POST {url base}Cotizacion/guardar-partner
 *   Content-Type: application/json · Authorization: Bearer {token}
 *   Respuesta: código HTTP + ReasonPhrase. 2xx = recibido y procesado; 4xx = error de
 *   validación del contrato/datos; 5xx = error interno.
 *
 * Parámetros en configuraciones (grupo form_reader_cotizacion, subgrupo api):
 *   habilitado, boveda_id, recurso, esquema_auth, timeout, connect_timeout, modo (sincrono|cola),
 *   reintentos, espera_reintentos (minutos), reintento_inmediato,
 *   enviar_con_errores (false: con errores bloqueantes no se envía).
 *
 * Reintentos (punto 4.1): un envío con error 5xx o sin conexión se reintenta automáticamente
 * hasta 1 + api.reintentos intentos, esperando api.espera_reintentos minutos antes de cada uno.
 * Cada intento queda registrado con su número (intento / max_intentos) y la hora del siguiente
 * (proximo_reintento_at). Los rechazos 4xx no se reintentan: hay que corregir los datos.
 *
 * Trazabilidad (punto 4.2): cada registro guarda el tipo de error (timeout, DNS, SSL, 4xx, 5xx...),
 * la lista de errores que informa la API en el cuerpo de la respuesta (detalle_errores) y la
 * duración de la llamada.
 * Credenciales en la tabla bovedas (registro api.boveda_id):
 *   url_externa = URL base (https://www12.chilena.cl/Corporate/Web/PF/ApiPartnerPF/api/)
 *   secret_key  = token que entrega el proveedor de la API (se guarda cifrado).
 *
 * El JSON se arma de nuevo en el momento del envío (incluye las últimas correcciones).
 * IdentificadorExterno = UUID del documento: reenviar el mismo documento es un reintento de la
 * misma venta para la API, no una venta nueva.
 *
 * Datos personales y de salud: el JSON y el token nunca se escriben en el log (guía, sección 6).
 * El JSON enviado queda en form_cotizacion_envios.payload para auditoría.
 */
class EmisionPolizaApi
{
    /** Máximo de caracteres de la respuesta que se guardan. */
    private const MAX_RESPUESTA = 4000;

    /** Intento en curso (lo fija enviar(); lo usa registrar()). */
    private int $intento = 1;

    public function __construct(
        private readonly CotizacionJsonBuilder $builder,
        private readonly CotizacionConfiguracion $configuracion,
    ) {
    }

    /** Parámetros del subgrupo api (con sus valores por defecto). */
    public function parametros(): array
    {
        return (array) ($this->configuracion->cargar()['api'] ?? CotizacionConfiguracion::defaults()['api']);
    }

    public function habilitada(): bool
    {
        return (bool) ($this->parametros()['habilitado'] ?? false);
    }

    /**
     * Envío al cerrar la última revisión (o reenvío manual desde la pantalla).
     * Según api.modo envía en ese momento ("sincrono") o deja el envío en la cola ("cola").
     * En modo sincrono, si falla por 5xx o conexión, programa reintentos en la cola.
     *
     * @return array{estado: string, mensaje: string, envio: ?FormCotizacionEnvio}
     *         estado: enviado | rechazado | error | omitido | en_cola | deshabilitado
     */
    public function despachar(FormDocument $document, ?int $userId, string $origen = FormCotizacionEnvio::ORIGEN_REVISION): array
    {
        $p = $this->parametros();
        if (! ($p['habilitado'] ?? false)) {
            $mensaje = 'El envío a la API Emisión Póliza está deshabilitado (configuraciones: api.habilitado).';
            // Queda registrado para el seguimiento: el documento se finalizó pero no se envió.
            $envio = $this->registrar($document, mb_strtoupper((string) $document->uuid), $origen, $userId,
                FormCotizacionEnvio::OMITIDO, mensaje: $mensaje, tipoError: FormCotizacionEnvio::TIPO_CONFIGURACION);

            return ['estado' => 'deshabilitado', 'mensaje' => $mensaje, 'envio' => $envio];
        }

        if (($p['modo'] ?? 'sincrono') === 'cola') {
            EnviarEmisionPolizaJob::dispatch($document->id, $userId, $origen, 1);

            return ['estado' => 'en_cola', 'mensaje' => 'La cotización quedó en cola para enviarse a la API Emisión Póliza.', 'envio' => null];
        }

        // Envío manual o al cerrar la revisión: comienza una secuencia nueva (intento 1).
        $envio = $this->enviar($document, $userId, $origen, false, 1);
        $mensaje = $this->mensaje($envio);

        if ($envio->reintentable()) {
            $cuando = $this->programarReintento($envio, $document, $userId);
            $mensaje .= $cuando !== null
                ? ' '.($envio->textoReintento() ?? 'Se reintentará automáticamente a las '.$cuando->format('H:i')).'.'
                : ' No hay reintentos automáticos configurados (api.reintentos = 0): use "Reenviar".';
        }

        return ['estado' => $envio->estado, 'mensaje' => $mensaje, 'envio' => $envio];
    }

    /** Intentos totales de una secuencia: el primero + api.reintentos. */
    public function maximoIntentos(): int
    {
        return 1 + max(0, (int) ($this->parametros()['reintentos'] ?? 0));
    }

    /**
     * Programa el siguiente reintento automático de un envío fallido (5xx o sin conexión).
     * Deja en el registro la hora del reintento (proximo_reintento_at). Devuelve esa hora, o null
     * si ya se agotaron los intentos o no hay reintentos configurados (lo anota en el mensaje).
     */
    public function programarReintento(FormCotizacionEnvio $envio, FormDocument $document, ?int $userId): ?CarbonInterface
    {
        try {
            $intento = max(1, (int) ($envio->intento ?? 1));
            $maximo = $this->maximoIntentos();
            if ($intento >= $maximo) {
                if ($maximo > 1) {
                    $this->guardarEnEnvio($envio, [
                        'mensaje' => mb_substr(trim((string) $envio->mensaje).' · Se agotaron los '.$maximo.' intentos automáticos.', 0, 500),
                    ]);
                }

                return null;
            }

            $cuando = now()->addMinutes($this->esperaMinutos($intento + 1));
            $this->guardarEnEnvio($envio, ['proximo_reintento_at' => $cuando]);

            EnviarEmisionPolizaJob::dispatch($document->id, $userId, FormCotizacionEnvio::ORIGEN_REINTENTO, $intento + 1, $envio->id)
                ->delay($cuando);

            return $cuando;
        } catch (Throwable $e) {
            Log::error('[FormReader] API Emisión Póliza: no se pudo programar el reintento', ['document_id' => $document->id, 'error' => $e->getMessage()]);

            return null;
        }
    }

    /** Actualiza el registro del envío; sin la migración de trazabilidad sólo queda en memoria. */
    private function guardarEnEnvio(FormCotizacionEnvio $envio, array $datos): void
    {
        $envio->forceFill($datos);
        if (! $envio->exists) {
            return;
        }
        try {
            $envio->save();
        } catch (Throwable $e) {
            Log::warning('[FormReader] API Emisión Póliza: no se pudo actualizar el registro del envío', ['envio' => $envio->id, 'error' => $e->getMessage()]);
        }
    }

    /**
     * Minutos de espera antes del intento N (N >= 2), desde api.espera_reintentos
     * (["2","10","30","60"]: el intento 2 espera 2, el 3 espera 10...). El último valor se repite.
     */
    public function esperaMinutos(int $intento): int
    {
        $lista = array_values(array_filter(array_map('intval', (array) ($this->parametros()['espera_reintentos'] ?? [])), fn ($m) => $m > 0));
        if ($lista === []) {
            $lista = [2, 10, 30, 60];
        }

        return $lista[min(max(0, $intento - 2), count($lista) - 1)];
    }

    /**
     * Arma el JSON con los datos actuales del documento, lo envía y registra el resultado.
     * No lanza excepciones por errores de la API o de red: quedan en el registro devuelto.
     */
    public function enviar(FormDocument $document, ?int $userId, string $origen, bool $forzar = false, int $intento = 1): FormCotizacionEnvio
    {
        $guid = mb_strtoupper((string) $document->uuid);
        $p = $this->parametros();
        // Número de intento de la secuencia (para la trazabilidad de cada registro).
        $this->intento = max(1, $intento);

        // Evita dos envíos simultáneos del mismo documento (doble clic, job + pantalla).
        // (Si el driver de caché no soporta bloqueos, se envía sin bloqueo.)
        try {
            $lock = Cache::lock('form-reader:emision-poliza-envio:'.$document->id, max(60, (int) ($p['timeout'] ?? 30) + 15));
            $bloqueado = $lock->get();
        } catch (Throwable) {
            $lock = null;
            $bloqueado = true;
        }
        if (! $bloqueado) {
            return $this->registrar($document, $guid, $origen, $userId, FormCotizacionEnvio::OMITIDO,
                mensaje: 'Ya hay un envío en curso para este documento.', tipoError: FormCotizacionEnvio::TIPO_INTERNO);
        }

        try {
            // 1) JSON actualizado (mismo armado que la descarga "JSON Personalizado").
            try {
                $armado = $this->builder->armar($document);
                $cotizacion = $armado['json'];
            } catch (Throwable $e) {
                Log::error('[FormReader] API Emisión Póliza: no se pudo armar el JSON', ['document_id' => $document->id, 'error' => $e->getMessage()]);

                return $this->registrar($document, $guid, $origen, $userId, FormCotizacionEnvio::ERROR,
                    mensaje: 'No se pudo armar el JSON de cotización: '.mb_substr($e->getMessage(), 0, 300), tipoError: FormCotizacionEnvio::TIPO_INTERNO);
            }

            $errores = (array) ($cotizacion['Errores'] ?? []);
            $bloqueantes = (array) ($armado['bloqueantes'] ?? []);
            // La API no recibe nuestros avisos: "Errores" va en null, como en los ejemplos de la guía.
            // (Se asigna sobre la clave existente: el orden de las propiedades no cambia.)
            $payload = $cotizacion;
            $payload['Errores'] = null;
            $cuerpo = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION | JSON_THROW_ON_ERROR);

            // Errores bloqueantes (datos obligatorios vacíos o inválidos): no se envía hasta corregirlos.
            // Los avisos (valores por defecto aplicados, etc.) no impiden el envío.
            if ($bloqueantes !== [] && ! ($p['enviar_con_errores'] ?? false) && ! $forzar) {
                $detalle = implode(' | ', array_slice($bloqueantes, 0, 3)).(count($bloqueantes) > 3 ? ' | …' : '');

                return $this->registrar($document, $guid, $origen, $userId, FormCotizacionEnvio::OMITIDO,
                    mensaje: 'No se envió: '.count($bloqueantes).' error(es) bloqueante(s). '.$detalle,
                    payload: $cuerpo, erroresJson: count($errores),
                    tipoError: FormCotizacionEnvio::TIPO_DATOS, detalle: array_slice($bloqueantes, 0, 50));
            }

            // 2) Credenciales (bovedas).
            [$url, $token, $problema] = $this->credenciales($p);
            if ($problema !== null) {
                Log::warning('[FormReader] API Emisión Póliza: '.$problema, ['document_id' => $document->id]);
                return $this->registrar($document, $guid, $origen, $userId, FormCotizacionEnvio::OMITIDO, mensaje: $problema, payload: $cuerpo, erroresJson: count($errores),
                    tipoError: FormCotizacionEnvio::TIPO_CONFIGURACION);
            }

            // 3) POST. Sin conexión se repite una vez en el acto (api.reintento_inmediato) antes de
            //    dejarlo a los reintentos programados. Mismo IdentificadorExterno: es la misma venta.
            $inicio = microtime(true);
            $vueltas = ($p['reintento_inmediato'] ?? true) ? 2 : 1;
            $respuesta = null;
            for ($vuelta = 1; $vuelta <= $vueltas; $vuelta++) {
                try {
                    $respuesta = Http::withHeaders(['Accept' => 'application/json'])
                        ->withToken($token, (string) ($p['esquema_auth'] ?? 'Bearer'))
                        ->timeout(max(5, (int) ($p['timeout'] ?? 30)))
                        ->connectTimeout(max(2, (int) ($p['connect_timeout'] ?? 10)))
                        ->withBody($cuerpo, 'application/json')
                        ->post($url);
                    break;
                } catch (ConnectionException $e) {
                    $tipo = self::tipoConexion($e->getMessage());
                    // Un timeout de respuesta pudo llegar a la API: no se repite en el acto.
                    if ($vuelta < $vueltas && $tipo !== FormCotizacionEnvio::TIPO_TIMEOUT) {
                        Log::info('[FormReader] API Emisión Póliza: sin conexión, se repite en 2 s', ['document_id' => $document->id, 'tipo' => $tipo]);
                        sleep(2);
                        continue;
                    }
                    Log::warning('[FormReader] API Emisión Póliza: sin conexión', ['document_id' => $document->id, 'tipo' => $tipo, 'error' => $e->getMessage()]);

                    return $this->registrar($document, $guid, $origen, $userId, FormCotizacionEnvio::ERROR,
                        mensaje: (FormCotizacionEnvio::TIPOS_ERROR[$tipo] ?? 'Sin conexión').': '.mb_substr($e->getMessage(), 0, 300),
                        payload: $cuerpo, erroresJson: count($errores), duracion: $this->ms($inicio), tipoError: $tipo);
                }
            }

            $status = $respuesta->status();
            $estado = match (true) {
                $respuesta->successful()  => FormCotizacionEnvio::ENVIADO,
                $respuesta->clientError() => FormCotizacionEnvio::RECHAZADO,
                default                   => FormCotizacionEnvio::ERROR,
            };

            $nivel = $estado === FormCotizacionEnvio::ENVIADO ? 'info' : 'warning';
            Log::{$nivel}('[FormReader] API Emisión Póliza: respuesta '.$status, ['document_id' => $document->id, 'guid' => $guid]);

            $body = (string) $respuesta->body();
            $detalle = $estado === FormCotizacionEnvio::ENVIADO ? [] : self::erroresRespuesta($body);
            $mensaje = $this->motivo($respuesta->reason(), $body);
            if ($detalle !== [] && $mensaje !== null && ! str_contains($mensaje, $detalle[0])) {
                $mensaje .= ' · '.$detalle[0].(count($detalle) > 1 ? ' (+'.(count($detalle) - 1).')' : '');
            } elseif ($detalle !== [] && $mensaje === null) {
                $mensaje = implode(' | ', array_slice($detalle, 0, 3));
            }

            return $this->registrar($document, $guid, $origen, $userId, $estado,
                http: $status,
                mensaje: $mensaje,
                respuesta: mb_substr($body, 0, self::MAX_RESPUESTA),
                payload: $cuerpo, erroresJson: count($errores), duracion: $this->ms($inicio),
                tipoError: match ($estado) {
                    FormCotizacionEnvio::ENVIADO   => null,
                    FormCotizacionEnvio::RECHAZADO => FormCotizacionEnvio::TIPO_VALIDACION,
                    default                        => FormCotizacionEnvio::TIPO_SERVIDOR,
                },
                detalle: $detalle);
        } catch (Throwable $e) {
            Log::error('[FormReader] API Emisión Póliza: error inesperado', ['document_id' => $document->id, 'error' => $e->getMessage()]);

            return $this->registrar($document, $guid, $origen, $userId, FormCotizacionEnvio::ERROR,
                mensaje: 'Error inesperado al enviar: '.mb_substr($e->getMessage(), 0, 300), tipoError: FormCotizacionEnvio::TIPO_INTERNO);
        } finally {
            try {
                $lock?->release();
            } catch (Throwable) {
                // el bloqueo expira solo
            }
        }
    }

    /** Texto para el usuario a partir del resultado. */
    public function mensaje(FormCotizacionEnvio $envio): string
    {
        $detalle = $envio->mensaje ? ': '.$envio->mensaje : '.';

        return match ($envio->estado) {
            FormCotizacionEnvio::ENVIADO   => 'Cotización enviada a la API Emisión Póliza (HTTP '.$envio->http_status.').',
            FormCotizacionEnvio::RECHAZADO => 'La API Emisión Póliza rechazó la cotización (HTTP '.$envio->http_status.')'.$detalle,
            FormCotizacionEnvio::ERROR     => 'No se pudo enviar la cotización a la API Emisión Póliza'.$detalle,
            default                        => 'La cotización no se envió a la API Emisión Póliza'.$detalle,
        };
    }

    /**
     * Estado de la configuración, para la pantalla de seguimiento. Nunca devuelve el token.
     *
     * @return array{habilitado: bool, modo: string, reintentos: int, enviar_con_errores: bool, boveda_id: ?int, url: ?string, problema: ?string}
     */
    public function diagnostico(): array
    {
        $p = $this->parametros();
        try {
            [$url, , $problema] = $this->credenciales($p);
        } catch (Throwable $e) {
            [$url, $problema] = [null, 'No se pudo revisar la configuración: '.mb_substr($e->getMessage(), 0, 200)];
        }

        return [
            'habilitado'         => (bool) ($p['habilitado'] ?? false),
            'modo'               => (string) ($p['modo'] ?? 'sincrono'),
            'reintentos'         => (int) ($p['reintentos'] ?? 0),
            'espera_reintentos'  => $this->maximoIntentos() > 1
                ? implode(', ', array_map(fn ($i) => $this->esperaMinutos($i), range(2, $this->maximoIntentos()))).' min'
                : '—',
            'connect_timeout'    => max(2, (int) ($p['connect_timeout'] ?? 10)),
            'timeout'            => max(5, (int) ($p['timeout'] ?? 30)),
            'enviar_con_errores' => (bool) ($p['enviar_con_errores'] ?? false),
            'boveda_id'          => ($p['boveda_id'] ?? null) !== null ? (int) $p['boveda_id'] : null,
            'url'                => $url,
            'problema'           => $problema,
        ];
    }

    /* ---------------------------------------------------------------- */

    /**
     * URL completa y token desde bovedas. El recurso se agrega a url_externa salvo que ésta ya
     * sea la URL completa.
     *
     * @return array{0: ?string, 1: ?string, 2: ?string}  [url, token, problema]
     */
    private function credenciales(array $p): array
    {
        $bovedaId = (int) ($p['boveda_id'] ?? 0);
        if ($bovedaId <= 0) {
            return [null, null, 'Falta configurar api.boveda_id (registro de bovedas con la URL y el token de la API Emisión Póliza).'];
        }

        try {
            $boveda = Boveda::getBovedaById($bovedaId);
        } catch (Throwable $e) {
            // secret_key que no se puede descifrar (APP_KEY distinta) u otro error de lectura.
            return [null, null, "No se pudo leer la bóveda {$bovedaId}: ".mb_substr($e->getMessage(), 0, 200)];
        }
        if (empty($boveda)) {
            return [null, null, "La bóveda {$bovedaId} (api.boveda_id) no existe."];
        }

        $base = trim((string) ($boveda['url_externa'] ?? ''));
        $token = trim((string) ($boveda['secret_key'] ?? ''));
        if ($base === '' || ! filter_var($base, FILTER_VALIDATE_URL)) {
            return [null, null, "La bóveda {$bovedaId} no tiene una URL válida en url_externa."];
        }
        if ($token === '') {
            return [null, null, "La bóveda {$bovedaId} no tiene token (secret_key)."];
        }

        $recurso = trim((string) ($p['recurso'] ?? 'Cotizacion/guardar-partner'), '/');
        $url = ($recurso === '' || str_ends_with(rtrim(mb_strtolower($base), '/'), mb_strtolower($recurso)))
            ? $base
            : rtrim($base, '/').'/'.$recurso;

        return [$url, $token, null];
    }

    /** ReasonPhrase; si el cuerpo trae un mensaje corto (texto o {"message": ...}), se agrega. */
    private function motivo(?string $reason, string $body): ?string
    {
        $detalle = null;
        $json = json_decode($body, true);
        if (is_array($json)) {
            foreach (['message', 'Message', 'mensaje', 'Mensaje', 'title', 'detail', 'error'] as $k) {
                if (isset($json[$k]) && is_string($json[$k])) {
                    $detalle = $json[$k];
                    break;
                }
            }
        } elseif (is_string($json)) {
            $detalle = $json;
        } elseif (trim($body) !== '' && mb_strlen(trim($body)) <= 300 && ! str_contains($body, '<')) {
            $detalle = trim($body);
        }

        $texto = trim(implode(' – ', array_filter([$reason, $detalle])));

        return $texto === '' ? null : mb_substr($texto, 0, 500);
    }

    /**
     * Errores que la API informa en el cuerpo de la respuesta (punto 4.2), como lista de textos
     * "Campo: mensaje". Reconoce los formatos habituales, porque la guía no fija uno:
     *  - ProblemDetails de .NET: {"title": ..., "errors": {"Titular.Rut": ["El RUT es inválido"]}};
     *  - listas: {"Errores": ["..."]}, {"errors": [{"field": "...", "message": "..."}]};
     *  - lista en la raíz: ["...", "..."];
     *  - anidados en data / result / resultado.
     * Máximo 50 errores de 300 caracteres. Nunca lanza excepciones.
     *
     * @return array<int, string>
     */
    public static function erroresRespuesta(?string $body): array
    {
        try {
            $json = json_decode((string) $body, true);
            if (! is_array($json)) {
                return [];
            }
            $lista = [];
            self::juntarErrores($json, $lista, 0);

            return array_slice(array_values(array_unique(array_filter($lista))), 0, 50);
        } catch (Throwable) {
            return [];
        }
    }

    private static function juntarErrores(array $json, array &$lista, int $nivel): void
    {
        if ($nivel > 3) {
            return;
        }
        // Lista en la raíz: ["error 1", {"campo": ..., "mensaje": ...}]
        if (array_is_list($json)) {
            foreach ($json as $item) {
                if (($t = self::textoError($item)) !== null) {
                    $lista[] = $t;
                }
            }

            return;
        }

        foreach (['errors', 'Errors', 'errores', 'Errores', 'validationErrors', 'ValidationErrors', 'details', 'Details',
            'detalle', 'Detalle', 'mensajes', 'Mensajes', 'messages', 'Messages'] as $k) {
            if (! isset($json[$k]) || ! is_array($json[$k])) {
                continue;
            }
            foreach ($json[$k] as $campo => $item) {
                $texto = self::textoError($item);
                if ($texto === null) {
                    continue;
                }
                // ProblemDetails: la clave es el campo ("Titular.Rut").
                $lista[] = is_string($campo) && $campo !== '' && ! str_starts_with($texto, $campo) ? "{$campo}: {$texto}" : $texto;
            }
        }

        foreach (['data', 'Data', 'result', 'Result', 'resultado', 'Resultado', 'response', 'Response'] as $k) {
            if (isset($json[$k]) && is_array($json[$k])) {
                self::juntarErrores($json[$k], $lista, $nivel + 1);
            }
        }
    }

    /** Texto de un error: string, lista de strings u objeto {campo, mensaje}. */
    private static function textoError(mixed $item): ?string
    {
        if (is_string($item) || is_numeric($item)) {
            $t = trim((string) $item);

            return $t === '' ? null : mb_substr($t, 0, 300);
        }
        if (! is_array($item)) {
            return null;
        }
        if (array_is_list($item)) {
            $partes = array_filter(array_map(fn ($x) => is_scalar($x) ? trim((string) $x) : null, $item));

            return $partes === [] ? null : mb_substr(implode(' / ', $partes), 0, 300);
        }

        $campo = null;
        foreach (['field', 'Field', 'campo', 'Campo', 'propertyName', 'PropertyName', 'property', 'path', 'key', 'Key', 'codigo', 'Codigo', 'code', 'Code'] as $k) {
            if (isset($item[$k]) && is_scalar($item[$k]) && trim((string) $item[$k]) !== '') {
                $campo = trim((string) $item[$k]);
                break;
            }
        }
        $mensaje = null;
        foreach (['message', 'Message', 'mensaje', 'Mensaje', 'errorMessage', 'ErrorMessage', 'descripcion', 'Descripcion',
            'description', 'Description', 'detail', 'Detail', 'error', 'Error', 'glosa', 'Glosa'] as $k) {
            if (isset($item[$k]) && is_scalar($item[$k]) && trim((string) $item[$k]) !== '') {
                $mensaje = trim((string) $item[$k]);
                break;
            }
        }
        if ($mensaje === null) {
            $mensaje = mb_substr((string) json_encode($item, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), 0, 300);
        }

        return mb_substr($campo !== null ? "{$campo}: {$mensaje}" : $mensaje, 0, 300);
    }

    /** Tipo de error de una ConnectionException (texto de cURL). */
    public static function tipoConexion(string $mensaje): string
    {
        $m = mb_strtolower($mensaje);

        return match (true) {
            str_contains($m, 'curl error 28') || str_contains($m, 'timed out') || str_contains($m, 'timeout') => FormCotizacionEnvio::TIPO_TIMEOUT,
            str_contains($m, 'curl error 6:') || str_contains($m, 'could not resolve')                          => FormCotizacionEnvio::TIPO_DNS,
            str_contains($m, 'curl error 35') || str_contains($m, 'curl error 51') || str_contains($m, 'curl error 60')
                || str_contains($m, 'ssl') || str_contains($m, 'certificate')                                      => FormCotizacionEnvio::TIPO_SSL,
            default                                                                                               => FormCotizacionEnvio::TIPO_CONEXION,
        };
    }

    private function registrar(
        FormDocument $document,
        string $guid,
        string $origen,
        ?int $userId,
        string $estado,
        ?int $http = null,
        ?string $mensaje = null,
        ?string $respuesta = null,
        ?string $payload = null,
        int $erroresJson = 0,
        ?int $duracion = null,
        ?string $tipoError = null,
        array $detalle = [],
    ): FormCotizacionEnvio {
        $trazabilidad = [
            'intento'         => $this->intento,
            'max_intentos'    => $this->maximoIntentos(),
            'tipo_error'      => $tipoError,
            'detalle_errores' => $detalle !== [] ? array_values($detalle) : null,
        ];
        $datos = [
            'form_document_id'      => $document->id,
            'identificador_externo' => $guid,
            'origen'                => $origen,
            'estado'                => $estado,
            'http_status'           => $http,
            'mensaje'               => $mensaje !== null ? mb_substr($mensaje, 0, 500) : null,
            'respuesta'             => $respuesta,
            'payload'               => $payload,
            'errores_json'          => $erroresJson,
            'duracion_ms'           => $duracion,
            'user_id'               => $userId,
        ];

        try {
            return FormCotizacionEnvio::create($datos + $trazabilidad);
        } catch (Throwable $e) {
            // Sin la migración de trazabilidad (columnas intento, tipo_error...): se guarda lo básico.
            try {
                $envio = FormCotizacionEnvio::create($datos);
                Log::warning('[FormReader] API Emisión Póliza: falta la migración 2026_12_26_000100 (trazabilidad); el envío se registró sin intento ni detalle.', ['document_id' => $document->id]);

                return $envio->forceFill($trazabilidad)->syncOriginal();
            } catch (Throwable) {
                // sigue al registro de abajo
            }
            // Sin la tabla (migración pendiente) el resultado igual se informa al usuario.
            Log::error('[FormReader] API Emisión Póliza: no se pudo registrar el envío', ['document_id' => $document->id, 'estado' => $estado, 'error' => $e->getMessage()]);

            return new FormCotizacionEnvio($datos + $trazabilidad);
        }
    }

    private function ms(float $inicio): int
    {
        return (int) round((microtime(true) - $inicio) * 1000);
    }
}
