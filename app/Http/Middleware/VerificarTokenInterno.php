<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/**
 * Protege rutas que no usan sesión de usuario pero tampoco deben ser públicas
 * (procesos invocados por cron o monitoreo). El llamador debe enviar el token
 * configurado en SEGURIDAD_TOKEN_INTERNO en la cabecera X-Token-Interno o en ?token=.
 */
class VerificarTokenInterno
{
    public function handle(Request $request, Closure $next): Response
    {
        $esperado = (string) config('seguridad.token_interno');
        $recibido = (string) ($request->header('X-Token-Interno') ?? $request->query('token', ''));

        if ($esperado === '' || $recibido === '' || ! hash_equals($esperado, $recibido)) {
            Log::warning('Acceso rechazado a ruta interna', ['ruta' => $request->path(), 'ip' => $request->ip()]);

            abort(403);
        }

        return $next($request);
    }
}
