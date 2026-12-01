<?php

namespace App\Services\Callbot;

use Illuminate\Http\Request;

/**
 * Valida la cabecera X-Twilio-Signature según el algoritmo documentado por Twilio:
 * HMAC-SHA1( URL completa + (cada parámetro POST ordenado por nombre: nombre.valor), AuthToken ), en Base64.
 */
class TwilioSignatureValidator
{
    public function isValid(Request $request): bool
    {
        $signature = (string) $request->header('X-Twilio-Signature', '');
        $token = (string) config('callbot.twilio.auth_token');

        if ($signature === '' || $token === '') {
            return false;
        }

        $data = $this->publicUrl($request);

        $params = $request->post();
        ksort($params, SORT_STRING);

        foreach ($params as $key => $value) {
            // Twilio no envía arreglos en estos webhooks, pero se normaliza por seguridad
            $data .= $key.(is_array($value) ? implode('', $value) : $value);
        }

        $expected = base64_encode(hash_hmac('sha1', $data, $token, true));

        return hash_equals($expected, $signature);
    }

    /**
     * Reconstruye la URL que Twilio usó para firmar.
     * Si la app está detrás de un proxy/balanceador, el esquema y host reales
     * vienen de CALLBOT_WEBHOOK_BASE_URL (o APP_URL).
     */
    protected function publicUrl(Request $request): string
    {
        $base = config('callbot.twilio.webhook_base_url');

        if (! $base) {
            return $request->fullUrl();
        }

        $parts = parse_url($base);
        $origin = ($parts['scheme'] ?? 'https').'://'.($parts['host'] ?? $request->getHost())
            .(isset($parts['port']) ? ':'.$parts['port'] : '');

        return $origin.$request->getRequestUri();
    }
}
