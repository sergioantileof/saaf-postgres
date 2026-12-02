<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/**
 * Valida la firma de los webhooks de WhatsApp Cloud API (Meta):
 * cabecera X-Hub-Signature-256 = "sha256=" + HMAC-SHA256(cuerpo, App Secret).
 */
class VerificarFirmaWhatsapp
{
    public function handle(Request $request, Closure $next): Response
    {
        $secreto = (string) config('services.whatsapp.app_secret');

        if ($secreto === '') {
            if (config('seguridad.webhooks_estricto')) {
                abort(403);
            }
            Log::warning('Webhook de WhatsApp aceptado sin validar: configure WHATSAPP_APP_SECRET');

            return $next($request);
        }

        $esperada = 'sha256='.hash_hmac('sha256', $request->getContent(), $secreto);
        $recibida = (string) $request->header('X-Hub-Signature-256', '');

        if (! hash_equals($esperada, $recibida)) {
            Log::warning('Webhook de WhatsApp rechazado: firma inválida', ['ip' => $request->ip()]);

            abort(403);
        }

        return $next($request);
    }
}
