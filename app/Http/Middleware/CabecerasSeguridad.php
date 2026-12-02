<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/**
 * Agrega cabeceras HTTP de seguridad a todas las respuestas web.
 *
 * - X-Frame-Options: evita que la plataforma se cargue dentro de iframes de otros sitios (clickjacking).
 * - X-Content-Type-Options: el navegador no "adivina" el tipo de un archivo (p. ej. un .txt como script).
 * - Referrer-Policy: no envía la URL completa (con parámetros) a sitios externos.
 * - Permissions-Policy: desactiva cámara, micrófono y geolocalización si no se usan.
 * - Strict-Transport-Security: opcional (SEGURIDAD_HSTS=true) cuando todo el sitio es HTTPS.
 * - Content-Security-Policy-Report-Only: opcional; informa sin bloquear para afinar una CSP.
 *
 * Se configura en config/seguridad.php. No reemplaza cabeceras que ya haya puesto el controlador.
 */
class CabecerasSeguridad
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        try {
            $config = (array) config('seguridad.cabeceras', []);
            if (! ($config['habilitadas'] ?? true)) {
                return $response;
            }

            $cabeceras = [
                'X-Content-Type-Options' => 'nosniff',
                'Referrer-Policy' => 'strict-origin-when-cross-origin',
                'Permissions-Policy' => 'camera=(), microphone=(), geolocation=()',
            ];

            if (! empty($config['frame_options'])) {
                $cabeceras['X-Frame-Options'] = (string) $config['frame_options'];
            }
            if (! empty($config['hsts']) && $request->isSecure()) {
                $cabeceras['Strict-Transport-Security'] = 'max-age=31536000; includeSubDomains';
            }
            if (! empty($config['csp_report_only'])) {
                $cabeceras['Content-Security-Policy-Report-Only'] = (string) $config['csp_report_only'];
            }

            foreach ($cabeceras as $nombre => $valor) {
                if (! $response->headers->has($nombre)) {
                    $response->headers->set($nombre, $valor);
                }
            }
        } catch (\Throwable $e) {
            // Nunca interrumpir la respuesta por un problema al agregar cabeceras.
            Log::warning('CabecerasSeguridad: '.$e->getMessage());
        }

        return $response;
    }
}
