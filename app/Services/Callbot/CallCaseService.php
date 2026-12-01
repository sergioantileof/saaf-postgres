<?php

namespace App\Services\Callbot;

use App\Enums\CallCaseStatus;
use App\Enums\CallOutcome;
use App\Enums\CallStatus;
use App\Exceptions\Callbot\CallbotException;
use App\Exceptions\Callbot\TwilioException;
use App\Jobs\Callbot\ConcludeCallJob;
use App\Models\Call;
use App\Models\CallCase;
use App\Models\CallScript;
use App\Enums\ScriptMode;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Ciclo de vida del caso y de cada intento de llamada.
 */
class CallCaseService
{
    public function __construct(
        protected TwilioClient $twilio,
        protected ScriptRenderer $renderer,
        protected ComplianceService $compliance,
    ) {}

    /* =====================================================================
     |  Marcar
     * ===================================================================== */

    /**
     * Crea el registro de la llamada y la solicita a Twilio.
     *
     * @throws CallbotException si el caso no puede llamarse
     */
    public function dial(CallCase $case): Call
    {
        // Revalidación justo antes de marcar (el estado pudo cambiar desde el despacho)
        if ($reason = $this->compliance->windowBlockReason()) {
            $this->releaseCase($case, $reason, $this->compliance->nextWindowStart(now()));
            throw new CallbotException($reason);
        }

        $check = $this->compliance->caseCheck($case);
        if ($check['reason']) {
            $check['suspend']
                ? $case->update(['status' => CallCaseStatus::Suspended, 'notes' => $check['reason']])
                : $this->releaseCase($case, $check['reason'], $check['retry_at']);

            throw new CallbotException($check['reason']);
        }

        $script = $case->script ?? CallScript::active()->orderBy('id')->first();

        if (! $script) {
            $this->releaseCase($case, 'No hay guion activo asignado.', now()->addHour());
            throw new CallbotException('No existe un guion activo para el caso '.$case->uuid);
        }

        // 1) Registro local de la llamada
        $call = DB::transaction(function () use ($case, $script) {
            $call = Call::create([
                'call_case_id' => $case->id,
                'call_script_id' => $script->id,
                'mode' => $script->mode ?? ScriptMode::from(config('callbot.bot.default_mode')),
                'status' => CallStatus::Queued,
                'from_number' => config('callbot.twilio.from_number'),
                'to_number' => $case->phone,
                'rendered_script' => $this->renderer->renderBody($script, $case),
            ]);

            $case->forceFill([
                'status' => CallCaseStatus::InProgress,
                'attempts' => $case->attempts + 1,
                'last_attempt_at' => now(),
                'call_script_id' => $case->call_script_id ?? $script->id,
            ])->save();

            return $call;
        });

        // 2) Solicitud a Twilio (fuera de la transacción: es una llamada de red)
        $flow = app(CallFlowService::class);

        try {
            $response = $this->twilio->createCall(
                $case->phone,
                $flow->webhookUrl('callbot.twilio.voice', $call),
                $flow->webhookUrl('callbot.twilio.status', $call),
                $flow->webhookUrl('callbot.twilio.recording', $call),
            );

            $call->update([
                'twilio_call_sid' => $response['sid'] ?? null,
                'status' => CallStatus::fromTwilio($response['status'] ?? 'queued'),
                'started_at' => now(),
            ]);
        } catch (TwilioException $e) {
            $call->update([
                'status' => CallStatus::Failed,
                'error_code' => (string) ($e->context['twilio_code'] ?? ''),
                'error_message' => $e->getMessage(),
                'ended_at' => now(),
            ]);

            // Error 21211/21614 = número inválido o no es móvil
            if (in_array((int) ($e->context['twilio_code'] ?? 0), [21211, 21214, 21614], true)) {
                $case->update(['status' => CallCaseStatus::InvalidNumber, 'last_outcome' => CallOutcome::WrongNumber->value]);
            }

            ConcludeCallJob::dispatch($call->id);

            throw $e;
        }

        return $call;
    }

    /* =====================================================================
     |  Webhooks de Twilio
     * ===================================================================== */

    /** Webhook de cambio de estado */
    public function handleStatusCallback(Call $call, array $payload): void
    {
        $status = CallStatus::fromTwilio($payload['CallStatus'] ?? null);

        // No retroceder un estado final (los webhooks pueden llegar desordenados)
        if ($call->status->isFinal() && ! $status->isFinal()) {
            return;
        }

        $attributes = ['status' => $status];

        if (! empty($payload['CallSid']) && ! $call->twilio_call_sid) {
            $attributes['twilio_call_sid'] = $payload['CallSid'];
        }
        if ($status === CallStatus::InProgress && ! $call->answered_at) {
            $attributes['answered_at'] = now();
        }
        if (! empty($payload['AnsweredBy'])) {
            $attributes['answered_by'] = $payload['AnsweredBy'];
        }
        if (! empty($payload['ErrorCode'])) {
            $attributes['error_code'] = (string) $payload['ErrorCode'];
            $attributes['error_message'] = $payload['ErrorMessage'] ?? null;
        }
        if ($status->isFinal()) {
            $attributes['ended_at'] = now();
            $attributes['duration_seconds'] = isset($payload['CallDuration']) ? (int) $payload['CallDuration'] : null;
        }

        $call->update($attributes);

        if ($status->isFinal() && ! $call->concluded) {
            // Se espera unos segundos para que lleguen los últimos webhooks de Gather
            ConcludeCallJob::dispatch($call->id)->delay(now()->addSeconds(10));
        }
    }

    /** Webhook de grabación finalizada */
    public function handleRecording(Call $call, array $payload): void
    {
        $url = $payload['RecordingUrl'] ?? null;

        $call->update([
            'recording_sid' => $payload['RecordingSid'] ?? null,
            'recording_url' => $url ? $url.'.mp3' : null,
            'recording_duration' => isset($payload['RecordingDuration']) ? (int) $payload['RecordingDuration'] : null,
        ]);
    }

    /* =====================================================================
     |  Resultado
     * ===================================================================== */

    /** Actualiza el caso según el resultado del llamado */
    public function applyOutcome(CallCase $case, CallOutcome $outcome, Call $call): void
    {
        $next = $outcome->nextCaseStatus();

        // El número inválido detectado por Twilio prevalece
        if ($case->status === CallCaseStatus::InvalidNumber) {
            $next = CallCaseStatus::InvalidNumber;
        }

        $attributes = ['status' => $next, 'last_outcome' => $outcome->value, 'next_attempt_at' => null];

        if ($next === CallCaseStatus::Retry) {
            if ($case->attempts >= config('callbot.dispatch.max_attempts_per_case')) {
                $attributes['status'] = CallCaseStatus::Exhausted;
            } else {
                $base = now()->addHours(config('callbot.dispatch.retry_after_hours'));

                // Si hubo contacto efectivo esta semana, el siguiente intento es la próxima semana
                if ($call->wasAnsweredByHuman()) {
                    $base = Carbon::now(config('callbot.dispatch.timezone'))->endOfWeek()->addSecond();
                }

                $attributes['next_attempt_at'] = $this->compliance->nextWindowStart($base)->setTimezone(config('app.timezone'));
            }
        }

        $case->update($attributes);
    }

    /** Devuelve el caso a la cola con una fecha de próximo intento */
    public function releaseCase(CallCase $case, string $reason, $retryAt = null): void
    {
        $case->update([
            'status' => CallCaseStatus::Retry,
            'next_attempt_at' => $retryAt ? Carbon::parse($retryAt)->setTimezone(config('app.timezone')) : now()->addHour(),
        ]);

        Log::info('[Callbot] Caso reprogramado', ['case' => $case->uuid, 'reason' => $reason]);
    }

    /**
     * Llamadas "colgadas" sin webhook final (por ejemplo, si el servidor estuvo caído):
     * se marcan como fallidas para liberar cupos de concurrencia.
     */
    public function reapStaleCalls(): int
    {
        $limit = now()->subMinutes(config('callbot.dispatch.stale_call_minutes'));
        $count = 0;

        Call::query()
            ->whereIn('status', CallStatus::active())
            ->where('created_at', '<', $limit)
            ->each(function (Call $call) use (&$count) {
                try {
                    $call->update([
                        'status' => CallStatus::Failed,
                        'error_message' => 'Sin respuesta de Twilio (llamada expirada).',
                        'ended_at' => now(),
                    ]);
                    ConcludeCallJob::dispatch($call->id);
                    $count++;
                } catch (Throwable $e) {
                    Log::error('[Callbot] No se pudo cerrar llamada expirada', ['call' => $call->uuid, 'error' => $e->getMessage()]);
                }
            });

        return $count;
    }

    /* =====================================================================
     |  Importación desde la tabla de deudores existente
     * ===================================================================== */

    /**
     * Crea casos para los deudores morosos que aún no tienen un caso abierto.
     *
     * @return array{created: int, skipped: int, errors: int}
     */
    public function importFromDebtors(?int $scriptId = null, bool $dryRun = false): array
    {
        $cfg = config('callbot.debtors');
        $col = $cfg['columns'];
        $stats = ['created' => 0, 'skipped' => 0, 'errors' => 0];

        $openStatuses = [
            CallCaseStatus::Pending->value, CallCaseStatus::Queued->value,
            CallCaseStatus::InProgress->value, CallCaseStatus::Retry->value,
        ];

        DB::table($cfg['table'])
            ->whereNotNull($col['phone'])
            ->where($col['amount_due'], '>', 0)
            ->whereDate($col['due_date'], '<=', now()->subDays($cfg['min_days_overdue'])->toDateString())
            ->orderBy($col['id'])
            ->chunk(500, function ($rows) use ($col, $scriptId, $dryRun, $openStatuses, &$stats) {
                foreach ($rows as $row) {
                    try {
                        $debtorId = $row->{$col['id']};

                        $alreadyOpen = CallCase::query()
                            ->where('debtor_id', $debtorId)
                            ->whereIn('status', $openStatuses)
                            ->exists();

                        $phone = $this->normalizePhone((string) $row->{$col['phone']});

                        if ($alreadyOpen || ! $phone) {
                            $stats['skipped']++;
                            continue;
                        }

                        if (! $dryRun) {
                            CallCase::create([
                                'call_script_id' => $scriptId,
                                'debtor_id' => $debtorId,
                                'debtor_name' => (string) $row->{$col['name']},
                                'debtor_rut' => (string) $row->{$col['rut']},
                                'phone' => $phone,
                                'amount_due' => $row->{$col['amount_due']},
                                'due_date' => $row->{$col['due_date']},
                                'document_ref' => $col['document_ref'] ? ($row->{$col['document_ref']} ?? null) : null,
                                'legal_hold' => $col['legal_hold'] ? (bool) ($row->{$col['legal_hold']} ?? false) : false,
                                'status' => CallCaseStatus::Pending,
                            ]);
                        }

                        $stats['created']++;
                    } catch (Throwable $e) {
                        $stats['errors']++;
                        Log::error('[Callbot] Error importando deudor', ['row' => (array) $row, 'error' => $e->getMessage()]);
                    }
                }
            });

        return $stats;
    }

    /**
     * Normaliza celulares chilenos a E.164 (+569XXXXXXXX). Devuelve null si no es válido.
     * Acepta: 912345678, 56912345678, +56 9 1234 5678, 09-1234-5678.
     */
    public function normalizePhone(string $raw): ?string
    {
        $digits = preg_replace('/\D/', '', $raw);

        if (str_starts_with($digits, '56')) {
            $digits = substr($digits, 2);
        }
        $digits = ltrim($digits, '0');

        return preg_match('/^9\d{8}$/', $digits) ? '+56'.$digits : null;
    }
}
