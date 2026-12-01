<?php

namespace App\Jobs\Callbot;

use App\Enums\CallCaseStatus;
use App\Enums\CallStatus;
use App\Models\Call;
use App\Models\CallCase;
use App\Services\Callbot\CallCaseService;
use App\Services\Callbot\ComplianceService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Proceso en segundo plano ejecutado por el scheduler.
 * Toma los casos pendientes respetando horario legal, límites por deudor y concurrencia,
 * y encola un PlaceCallJob por cada uno.
 */
class DispatchPendingCallsJob implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable;

    public int $tries = 1;

    public int $timeout = 120;

    /** Evita dos despachadores simultáneos */
    public int $uniqueFor = 300;

    public function handle(CallCaseService $cases, ComplianceService $compliance): void
    {
        try {
            $reaped = $cases->reapStaleCalls();
            if ($reaped > 0) {
                Log::info("[Callbot] {$reaped} llamadas expiradas fueron cerradas");
            }

            if ($reason = $compliance->windowBlockReason()) {
                Log::debug('[Callbot] Despacho omitido: '.$reason);

                return;
            }

            $active = Call::whereIn('status', CallStatus::active())->count();
            $slots = min(
                config('callbot.dispatch.max_concurrent_calls') - $active,
                config('callbot.dispatch.batch_size')
            );

            if ($slots <= 0) {
                return;
            }

            $candidates = CallCase::query()
                ->dialable()
                ->orderByDesc('priority')
                ->orderBy('next_attempt_at')
                ->orderBy('id')
                ->limit($slots * 3) // margen por los casos que no pasen las validaciones
                ->get();

            $dispatched = 0;

            foreach ($candidates as $case) {
                if ($dispatched >= $slots) {
                    break;
                }

                try {
                    $check = $compliance->caseCheck($case);

                    if ($check['reason']) {
                        $check['suspend']
                            ? $case->update(['status' => CallCaseStatus::Suspended, 'notes' => $check['reason']])
                            : $case->update(['next_attempt_at' => $check['retry_at']?->setTimezone(config('app.timezone'))]);

                        continue;
                    }

                    // Reserva atómica: solo un proceso puede pasar el caso a "en cola"
                    $reserved = CallCase::query()
                        ->whereKey($case->id)
                        ->whereIn('status', CallCaseStatus::dialable())
                        ->update(['status' => CallCaseStatus::Queued->value, 'updated_at' => now()]);

                    if ($reserved === 1) {
                        PlaceCallJob::dispatch($case->id);
                        $dispatched++;
                    }
                } catch (Throwable $e) {
                    Log::error('[Callbot] Error evaluando caso', ['case' => $case->uuid, 'error' => $e->getMessage()]);
                }
            }

            if ($dispatched > 0) {
                Log::info("[Callbot] {$dispatched} llamadas encoladas");
            }
        } catch (Throwable $e) {
            Log::error('[Callbot] Error en el despachador', ['error' => $e->getMessage()]);
            throw $e;
        }
    }
}
