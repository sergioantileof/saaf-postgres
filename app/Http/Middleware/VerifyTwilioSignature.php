<?php

namespace App\Http\Middleware;

use App\Services\Callbot\TwilioSignatureValidator;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/**
 * Rechaza cualquier petición a los webhooks que no venga firmada por Twilio.
 */
class VerifyTwilioSignature
{
    public function __construct(protected TwilioSignatureValidator $validator) {}

    public function handle(Request $request, Closure $next): Response
    {
        if (! config('callbot.twilio.validate_signature')) {
            return $next($request);
        }

        if (! $this->validator->isValid($request)) {
            Log::warning('[Callbot] Firma de Twilio inválida', [
                'ip' => $request->ip(),
                'uri' => $request->getRequestUri(),
            ]);

            abort(403, 'Firma inválida');
        }

        return $next($request);
    }
}
