<?php

namespace App\Services\FormReader\Cotizacion;

use App\Jobs\FormReader\EnviarEmisionPolizaJob;
use App\Models\Boveda;
use App\Models\FormCotizacionEnvio;
use App\Models\FormDocument;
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
 *   habilitado, boveda_id, recurso, esquema_auth, timeout, modo (sincrono|cola), reintentos,
 *   enviar_con_errores (false: con errores bloqueantes no se envía).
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
                FormCotizacionEnvio::OMITIDO, mensaje: $mensaje);

            return ['estado' => 'deshabilitado', 'mensaje' => $mensaje, 'envio' => $envio];
        }

        if (($p['modo'] ?? 'sincrono') === 'cola') {
            EnviarEmisionPolizaJob::dispatch($document->id, $userId, $origen);

            return ['estado' => 'en_cola', 'mensaje' => 'La cotización quedó en cola para enviarse a la API Emisión Póliza.', 'envio' => null];
        }

        $envio = $this->enviar($document, $userId, $origen);

        if ($envio->reintentable() && (int) ($p['reintentos'] ?? 0) > 0) {
            EnviarEmisionPolizaJob::dispatch($document->id, $userId, FormCotizacionEnvio::ORIGEN_REINTENTO)
                ->delay(now()->addMinutes(2));

            return ['estado' => $envio->estado, 'mensaje' => $this->mensaje($envio).' Se reintentará automáticamente en segundo plano.', 'envio' => $envio];
        }

        return ['estado' => $envio->estado, 'mensaje' => $this->mensaje($envio), 'envio' => $envio];
    }

    /**
     * Arma el JSON con los datos actuales del documento, lo envía y registra el resultado.
     * No lanza excepciones por errores de la API o de red: quedan en el registro devuelto.
     */
    public function enviar(FormDocument $document, ?int $userId, string $origen, bool $forzar = false): FormCotizacionEnvio
    {
        $guid = mb_strtoupper((string) $document->uuid);
        $p = $this->parametros();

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
                mensaje: 'Ya hay un envío en curso para este documento.');
        }

        try {
            // 1) JSON actualizado (mismo armado que la descarga "JSON Personalizado").
            try {
                $armado = $this->builder->armar($document);
                $cotizacion = $armado['json'];
            } catch (Throwable $e) {
                Log::error('[FormReader] API Emisión Póliza: no se pudo armar el JSON', ['document_id' => $document->id, 'error' => $e->getMessage()]);

                return $this->registrar($document, $guid, $origen, $userId, FormCotizacionEnvio::ERROR,
                    mensaje: 'No se pudo armar el JSON de cotización: '.mb_substr($e->getMessage(), 0, 300));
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
                    payload: $cuerpo, erroresJson: count($errores));
            }

            // 2) Credenciales (bovedas).
            [$url, $token, $problema] = $this->credenciales($p);
            if ($problema !== null) {
                Log::warning('[FormReader] API Emisión Póliza: '.$problema, ['document_id' => $document->id]);
                return $this->registrar($document, $guid, $origen, $userId, FormCotizacionEnvio::OMITIDO, mensaje: $problema, payload: $cuerpo, erroresJson: count($errores));
            }

            // 3) POST.
            $inicio = microtime(true);
            try {
                $respuesta = Http::withHeaders(['Accept' => 'application/json'])
                    ->withToken($token, (string) ($p['esquema_auth'] ?? 'Bearer'))
                    ->timeout(max(5, (int) ($p['timeout'] ?? 30)))
                    ->connectTimeout(10)
                    ->withBody($cuerpo, 'application/json')
                    ->post($url);
            } catch (ConnectionException $e) {
                Log::warning('[FormReader] API Emisión Póliza: sin conexión', ['document_id' => $document->id, 'error' => $e->getMessage()]);

                return $this->registrar($document, $guid, $origen, $userId, FormCotizacionEnvio::ERROR,
                    mensaje: 'Sin conexión con la API Emisión Póliza: '.mb_substr($e->getMessage(), 0, 300),
                    payload: $cuerpo, erroresJson: count($errores), duracion: $this->ms($inicio));
            }

            $status = $respuesta->status();
            $estado = match (true) {
                $respuesta->successful()  => FormCotizacionEnvio::ENVIADO,
                $respuesta->clientError() => FormCotizacionEnvio::RECHAZADO,
                default                   => FormCotizacionEnvio::ERROR,
            };

            $nivel = $estado === FormCotizacionEnvio::ENVIADO ? 'info' : 'warning';
            Log::{$nivel}('[FormReader] API Emisión Póliza: respuesta '.$status, ['document_id' => $document->id, 'guid' => $guid]);

            return $this->registrar($document, $guid, $origen, $userId, $estado,
                http: $status,
                mensaje: $this->motivo($respuesta->reason(), (string) $respuesta->body()),
                respuesta: mb_substr((string) $respuesta->body(), 0, self::MAX_RESPUESTA),
                payload: $cuerpo, erroresJson: count($errores), duracion: $this->ms($inicio));
        } catch (Throwable $e) {
            Log::error('[FormReader] API Emisión Póliza: error inesperado', ['document_id' => $document->id, 'error' => $e->getMessage()]);

            return $this->registrar($document, $guid, $origen, $userId, FormCotizacionEnvio::ERROR,
                mensaje: 'Error inesperado al enviar: '.mb_substr($e->getMessage(), 0, 300));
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
    ): FormCotizacionEnvio {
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
            return FormCotizacionEnvio::create($datos);
        } catch (Throwable $e) {
            // Sin la tabla (migración pendiente) el resultado igual se informa al usuario.
            Log::error('[FormReader] API Emisión Póliza: no se pudo registrar el envío', ['document_id' => $document->id, 'estado' => $estado, 'error' => $e->getMessage()]);

            return new FormCotizacionEnvio($datos);
        }
    }

    private function ms(float $inicio): int
    {
        return (int) round((microtime(true) - $inicio) * 1000);
    }
}
