<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/**
 * Valida que los webhooks de Brevo traigan el token compartido.
 * En Brevo, configurar la URL del webhook con ?token=<BREVO_WEBHOOK_TOKEN>.
 */
class VerificarWebhookBrevo
{
    public function handle(Request $request, Closure $next): Response
    {
        $esperado = (string) config('services.brevo.webhook_token');

        if ($esperado === '') {
            if (config('seguridad.webhooks_estricto')) {
                abort(403);
            }
            Log::warning('Webhook de Brevo aceptado sin validar: configure BREVO_WEBHOOK_TOKEN', ['ruta' => $request->path()]);

            return $next($request);
        }

        $recibido = (string) ($request->query('token') ?? $request->header('X-Webhook-Token', ''));

        if (! hash_equals($esperado, $recibido)) {
            Log::warning('Webhook de Brevo rechazado: token inválido', ['ruta' => $request->path(), 'ip' => $request->ip()]);

            abort(403);
        }

        return $next($request);
    }
}
