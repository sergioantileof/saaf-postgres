<?php

namespace App\Services\Callbot;

use App\Exceptions\Callbot\TwilioException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Cliente mínimo de la API REST de Twilio usando el cliente HTTP de Laravel.
 * No requiere el SDK oficial (twilio/sdk).
 */
class TwilioClient
{
    public function __construct(
        protected ?string $accountSid = null,
        protected ?string $authToken = null,
    ) {
        $this->accountSid ??= config('callbot.twilio.account_sid');
        $this->authToken ??= config('callbot.twilio.auth_token');
    }

    /**
     * Inicia una llamada saliente.
     *
     * @param  string  $to           Número destino E.164
     * @param  string  $voiceUrl     Webhook que devuelve el TwiML cuando contestan
     * @param  string  $statusUrl    Webhook de cambios de estado
     * @param  string|null  $recordingUrl  Webhook de grabación finalizada
     * @return array   Respuesta JSON de Twilio (incluye 'sid' y 'status')
     *
     * @throws TwilioException
     */
    public function createCall(string $to, string $voiceUrl, string $statusUrl, ?string $recordingUrl = null): array
    {
        $this->ensureConfigured();

        $params = [
            'To' => $to,
            'From' => config('callbot.twilio.from_number'),
            'Url' => $voiceUrl,
            'Method' => 'POST',
            'StatusCallback' => $statusUrl,
            'StatusCallbackMethod' => 'POST',
            // Twilio exige repetir el parámetro por cada evento
            'StatusCallbackEvent' => ['initiated', 'ringing', 'answered', 'completed'],
            'Timeout' => config('callbot.twilio.ring_timeout', 30),
        ];

        if ($machineDetection = config('callbot.twilio.machine_detection')) {
            $params['MachineDetection'] = $machineDetection;
        }

        if (config('callbot.twilio.record_calls') && $recordingUrl) {
            $params['Record'] = 'true';
            $params['RecordingStatusCallback'] = $recordingUrl;
            $params['RecordingStatusCallbackMethod'] = 'POST';
            $params['RecordingStatusCallbackEvent'] = 'completed';
        }

        return $this->post("/Accounts/{$this->accountSid}/Calls.json", $params);
    }

    /**
     * Fuerza el término de una llamada en curso.
     *
     * @throws TwilioException
     */
    public function hangup(string $callSid): array
    {
        $this->ensureConfigured();

        return $this->post("/Accounts/{$this->accountSid}/Calls/{$callSid}.json", ['Status' => 'completed']);
    }

    /**
     * Ejecuta un POST form-urlencoded contra Twilio y maneja los errores.
     */
    protected function post(string $path, array $params): array
    {
        $url = rtrim(config('callbot.twilio.base_url'), '/').$path;

        try {
            $response = Http::withBasicAuth($this->accountSid, $this->authToken)
                ->timeout(config('callbot.twilio.timeout', 15))
                ->acceptJson()
                ->withBody($this->encodeParams($params), 'application/x-www-form-urlencoded')
                ->post($url);
        } catch (ConnectionException $e) {
            Log::error('[Callbot][Twilio] Error de conexión', ['url' => $url, 'error' => $e->getMessage()]);
            throw TwilioException::withContext('No fue posible conectar con Twilio: '.$e->getMessage(), [], $e);
        } catch (Throwable $e) {
            Log::error('[Callbot][Twilio] Error inesperado', ['url' => $url, 'error' => $e->getMessage()]);
            throw TwilioException::withContext('Error inesperado al llamar a Twilio', [], $e);
        }

        if ($response->failed()) {
            $body = $response->json() ?? ['raw' => $response->body()];
            Log::warning('[Callbot][Twilio] Respuesta de error', ['status' => $response->status(), 'body' => $body]);

            throw TwilioException::withContext(
                sprintf('Twilio respondió %d: %s', $response->status(), $body['message'] ?? 'sin detalle'),
                ['twilio_code' => $body['code'] ?? null, 'http_status' => $response->status()]
            );
        }

        return $response->json() ?? [];
    }

    /**
     * Codifica los parámetros repitiendo las claves con arreglos (Key=a&Key=b),
     * formato que Twilio espera y que http_build_query no genera por defecto.
     */
    protected function encodeParams(array $params): string
    {
        $pairs = [];

        foreach ($params as $key => $value) {
            foreach ((array) $value as $item) {
                $pairs[] = rawurlencode($key).'='.rawurlencode((string) $item);
            }
        }

        return implode('&', $pairs);
    }

    protected function ensureConfigured(): void
    {
        if (blank($this->accountSid) || blank($this->authToken) || blank(config('callbot.twilio.from_number'))) {
            throw new TwilioException('Faltan credenciales de Twilio (TWILIO_ACCOUNT_SID, TWILIO_AUTH_TOKEN, TWILIO_FROM_NUMBER).');
        }
    }
}
