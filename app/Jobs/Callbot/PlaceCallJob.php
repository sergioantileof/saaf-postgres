<?php

namespace App\Jobs\Callbot;

use App\Enums\CallCaseStatus;
use App\Exceptions\Callbot\CallbotException;
use App\Exceptions\Callbot\TwilioException;
use App\Models\CallCase;
use App\Services\Callbot\CallCaseService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Realiza una llamada para un caso.
 * IMPORTANTE: $tries = 1 para no marcar dos veces al mismo cliente si el job se reintenta.
 * Los reintentos de negocio los gestiona el despachador mediante next_attempt_at.
 */
class PlaceCallJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;

    public int $timeout = 60;

    public function __construct(public int $callCaseId) {}

    public function handle(CallCaseService $cases): void
    {
        $case = CallCase::with('script')->find($this->callCaseId);

        if (! $case || $case->status !== CallCaseStatus::Queued) {
            return; // Caso eliminado o modificado manualmente mientras esperaba
        }

        try {
            $call = $cases->dial($case);
            Log::info('[Callbot] Llamada solicitada', ['case' => $case->uuid, 'call' => $call->uuid, 'sid' => $call->twilio_call_sid]);
        } catch (CallbotException $e) {
            // Validación de negocio (horario, límites, guion): el caso ya quedó reprogramado
            Log::info('[Callbot] Llamada no realizada', ['case' => $case->uuid, 'reason' => $e->getMessage()]);
        } catch (TwilioException $e) {
            // La llamada quedó registrada como fallida y se generará su conclusión "sin contacto"
            Log::warning('[Callbot] Twilio rechazó la llamada', ['case' => $case->uuid, 'error' => $e->getMessage()]);
        } catch (Throwable $e) {
            Log::error('[Callbot] Error inesperado al llamar', ['case' => $case->uuid, 'error' => $e->getMessage()]);
            $cases->releaseCase($case->fresh(), 'Error inesperado: '.$e->getMessage(), now()->addHour());
        }
    }
}
