<?php

namespace App\Jobs\Callbot;

use App\Models\Call;
use App\Services\Callbot\CallConclusionService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Genera la conclusión del llamado con Claude una vez que la llamada terminó.
 * Reintenta ante fallas temporales de la API; si se agotan, guarda una conclusión de respaldo.
 */
class ConcludeCallJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 4;

    public int $timeout = 120;

    /** Espera creciente entre reintentos (segundos) */
    public function backoff(): array
    {
        return [30, 120, 600];
    }

    public function __construct(public int $callId) {}

    public function handle(CallConclusionService $service): void
    {
        $call = Call::find($this->callId);

        if (! $call || $call->concluded) {
            return;
        }

        try {
            $service->conclude($call);
        } catch (Throwable $e) {
            Log::warning('[Callbot] No se pudo concluir la llamada, se reintentará', [
                'call' => $call->uuid, 'attempt' => $this->attempts(), 'error' => $e->getMessage(),
            ]);

            throw $e; // Deja que la cola aplique el backoff
        }
    }

    /** Se ejecuta cuando se agotan los reintentos */
    public function failed(?Throwable $e): void
    {
        try {
            $call = Call::find($this->callId);

            if ($call && ! $call->concluded) {
                app(CallConclusionService::class)->fallback($call, $e?->getMessage() ?? 'desconocido');
            }
        } catch (Throwable $inner) {
            Log::critical('[Callbot] Falló incluso la conclusión de respaldo', [
                'call_id' => $this->callId, 'error' => $inner->getMessage(),
            ]);
        }
    }
}
