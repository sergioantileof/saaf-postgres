<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;

class SuraHealthController extends Controller
{
    /**
     * Healthcheck de la API de Sura.
     *
     * No usa el trait CreateTokenApi ni token real.
     * Solo valida que el endpoint responda (aunque sea 401/403),
     * y valida el certificado TLS (ver SEGURIDAD_CA_BUNDLE).
     */
    public function persona(): JsonResponse
    {
        $start = microtime(true);

        // RUT/DV de prueba configurados en config/services.php y .env
        $rut = config('services.sura_health.rut');
        $dv  = config('services.sura_health.dv');

        if (empty($rut) || empty($dv)) {
            $time = round((microtime(true) - $start) * 1000, 2);

            return response()->json([
                'status'     => 'ERROR SURA',
                'latency_ms' => $time,
                'message'    => 'Configura SURA_HEALTH_RUT y SURA_HEALTH_DV en el .env',
            ], 500);
        }

        // Subscription Key (por ahora desde .env, luego la refinamos)
        $subscriptionKey = config('services.sura_health.subscription_key');

        $url = 'https://hub.segurossura.cl/'
            . 'sura-transversales/persona/api/Empresa/'
            . $rut . '/' . $dv . '?api-version=1.0';

        try {
            $response = Http::withOptions([
                // SEGURIDAD: se valida el certificado TLS. Si el servidor no reconoce la CA,
                // configure SEGURIDAD_CA_BUNDLE con la ruta del archivo .pem (no desactivar la validación).
                'verify'  => config('seguridad.ca_bundle') ?: true,
                'timeout' => 10,
            ])->withHeaders([
                'Accept'                    => 'application/json',
                'Ocp-Apim-Subscription-Key' => $subscriptionKey,
            ])->get($url);

            $time   = round((microtime(true) - $start) * 1000, 2);
            $status = $response->status();

            // Consideramos "UP" cualquier HTTP < 500 (200, 401, 403, etc.)
            if ($status < 500) {
                return response()->json([
                    'status'             => 'OK SURA',
                    'latency_ms'         => $time,
                    'upstream_http_code' => $status,
                ], 200);
            }

            // 5xx lo marcamos como caída
            return response()->json([
                'status'             => 'ERROR SURA',
                'latency_ms'         => $time,
                'upstream_http_code' => $status,
            ], 500);
        } catch (\Throwable $e) {
            $time = round((microtime(true) - $start) * 1000, 2);

            // SEGURIDAD: el detalle queda en el log, no en la respuesta pública.
            \Illuminate\Support\Facades\Log::error('Health Sura: '.$e->getMessage());

            return response()->json([
                'status'     => 'ERROR SURA',
                'latency_ms' => $time,
            ], 500);
        }
    }
}
