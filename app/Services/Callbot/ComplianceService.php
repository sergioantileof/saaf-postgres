<?php

namespace App\Services\Callbot;

use App\Models\Call;
use App\Models\CallCase;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Reglas de cumplimiento para cobranza extrajudicial telefónica
 * (Ley 19.496 art. 37, modificado por Ley 21.320). Todos los límites son configurables
 * en config/callbot.php -> dispatch. Valida con tu área legal los valores definitivos.
 *
 *  - Solo lunes a sábado entre 08:00 y 20:00, excluyendo feriados.
 *  - Máximo un contacto telefónico efectivo por deudor por semana calendario.
 *  - Sin llamadas a deudores en cobranza judicial o procedimiento concursal (legal_hold).
 */
class ComplianceService
{
    protected function now(): CarbonInterface
    {
        return Carbon::now(config('callbot.dispatch.timezone'));
    }

    /**
     * Indica si en este momento se permite llamar (día, horario y feriado).
     * Devuelve null si está permitido o el motivo si no.
     */
    public function windowBlockReason(?CarbonInterface $at = null): ?string
    {
        $at = ($at ?? $this->now())->copy()->setTimezone(config('callbot.dispatch.timezone'));

        if (! in_array($at->dayOfWeekIso, config('callbot.dispatch.allowed_weekdays'), true)) {
            return 'Día no hábil para cobranza (domingo u otro día no permitido).';
        }

        if ($this->isHoliday($at)) {
            return 'Feriado: no se permiten llamados de cobranza.';
        }

        [$start, $end] = $this->windowBounds($at);

        if ($at->lt($start) || $at->gte($end)) {
            return sprintf('Fuera del horario permitido (%s a %s).', $start->format('H:i'), $end->format('H:i'));
        }

        return null;
    }

    public function isWithinCallingWindow(?CarbonInterface $at = null): bool
    {
        return $this->windowBlockReason($at) === null;
    }

    /**
     * Valida las reglas propias del deudor.
     *
     * @return array{reason: string|null, retry_at: CarbonInterface|null, suspend: bool}
     */
    public function caseCheck(CallCase $case): array
    {
        if ($case->legal_hold) {
            return ['reason' => 'Deudor en cobranza judicial o procedimiento concursal.', 'retry_at' => null, 'suspend' => true];
        }

        if (! preg_match('/^\+[1-9]\d{7,14}$/', (string) $case->phone)) {
            return ['reason' => 'Número de teléfono con formato inválido (se espera E.164).', 'retry_at' => null, 'suspend' => true];
        }

        $now = $this->now();
        $weekStart = $now->copy()->startOfWeek(CarbonInterface::MONDAY);
        $weekEnd = $now->copy()->endOfWeek(CarbonInterface::SUNDAY);

        // Contactos efectivos de la semana con el mismo RUT (en cualquier caso/deuda)
        $contactsThisWeek = $this->callsForRut($case->debtor_rut)
            ->whereNotNull('calls.answered_at')
            ->where(fn ($q) => $q->whereNull('calls.answered_by')->orWhere('calls.answered_by', 'not like', 'machine%'))
            ->whereBetween('calls.answered_at', [$weekStart->copy()->setTimezone(config('app.timezone')), $weekEnd->copy()->setTimezone(config('app.timezone'))])
            ->count();

        if ($contactsThisWeek >= config('callbot.dispatch.max_contacts_per_week')) {
            return [
                'reason' => 'Ya se realizó el contacto telefónico permitido esta semana.',
                'retry_at' => $this->nextWindowStart($weekEnd->copy()->addSecond()),
                'suspend' => false,
            ];
        }

        // Intentos de hoy (contestados o no)
        $attemptsToday = $this->callsForRut($case->debtor_rut)
            ->whereBetween('calls.created_at', [$now->copy()->startOfDay()->setTimezone(config('app.timezone')), $now->copy()->endOfDay()->setTimezone(config('app.timezone'))])
            ->count();

        if ($attemptsToday >= config('callbot.dispatch.max_attempts_per_day')) {
            return [
                'reason' => 'Se alcanzó el máximo de intentos diarios para este deudor.',
                'retry_at' => $this->nextWindowStart($now->copy()->addDay()->startOfDay()),
                'suspend' => false,
            ];
        }

        return ['reason' => null, 'retry_at' => null, 'suspend' => false];
    }

    /** Primer instante permitido a partir de $from (salta domingos, feriados y fuera de horario) */
    public function nextWindowStart(CarbonInterface $from): CarbonInterface
    {
        $cursor = $from->copy()->setTimezone(config('callbot.dispatch.timezone'));

        for ($i = 0; $i < 30; $i++) {
            [$start, $end] = $this->windowBounds($cursor);

            if ($cursor->lt($start)) {
                $cursor = $start;
            }

            if ($cursor->lt($end) && $this->isWithinCallingWindow($cursor)) {
                return $cursor;
            }

            $cursor = $cursor->copy()->addDay()->startOfDay();
        }

        return $cursor; // Respaldo: nunca debería llegar aquí
    }

    /** Consulta la tabla de feriados configurada (con caché por día) */
    public function isHoliday(CarbonInterface $date): bool
    {
        $day = $date->toDateString();

        try {
            return Cache::remember("callbot:holiday:{$day}", now()->addHours(6), function () use ($day) {
                return DB::table(config('callbot.holidays.table'))
                    ->whereDate(config('callbot.holidays.date_column'), $day)
                    ->exists();
            });
        } catch (Throwable $e) {
            // Si la tabla no está disponible se bloquea por precaución (no se llama)
            Log::error('[Callbot] No se pudo consultar la tabla de feriados', ['error' => $e->getMessage()]);

            return true;
        }
    }

    /** @return array{0: CarbonInterface, 1: CarbonInterface} */
    protected function windowBounds(CarbonInterface $day): array
    {
        [$sh, $sm] = array_map('intval', explode(':', config('callbot.dispatch.window_start')));
        [$eh, $em] = array_map('intval', explode(':', config('callbot.dispatch.window_end')));

        return [
            $day->copy()->setTime($sh, $sm),
            $day->copy()->setTime($eh, $em),
        ];
    }

    protected function callsForRut(string $rut)
    {
        return Call::query()
            ->join('call_cases', 'call_cases.id', '=', 'calls.call_case_id')
            ->where('call_cases.debtor_rut', $rut);
    }
}
