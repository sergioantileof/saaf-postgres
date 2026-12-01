<?php

namespace App\Enums;

/**
 * Estado técnico de un intento de llamada (refleja los estados de Twilio).
 */
enum CallStatus: string
{
    case Queued = 'queued';
    case Initiated = 'initiated';
    case Ringing = 'ringing';
    case InProgress = 'in-progress';
    case Completed = 'completed';
    case Busy = 'busy';
    case NoAnswer = 'no-answer';
    case Failed = 'failed';
    case Canceled = 'canceled';

    public function label(): string
    {
        return match ($this) {
            self::Queued => 'En cola',
            self::Initiated => 'Iniciada',
            self::Ringing => 'Sonando',
            self::InProgress => 'En curso',
            self::Completed => 'Finalizada',
            self::Busy => 'Ocupado',
            self::NoAnswer => 'No contesta',
            self::Failed => 'Fallida',
            self::Canceled => 'Cancelada',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Completed => 'cb-badge--success',
            self::Queued, self::Initiated, self::Ringing, self::InProgress => 'cb-badge--info',
            self::Busy, self::NoAnswer => 'cb-badge--warning',
            self::Failed, self::Canceled => 'cb-badge--danger',
        };
    }

    public function isFinal(): bool
    {
        return in_array($this, [self::Completed, self::Busy, self::NoAnswer, self::Failed, self::Canceled], true);
    }

    /** Estados que cuentan como llamada "viva" para el límite de concurrencia */
    public static function active(): array
    {
        return [self::Queued->value, self::Initiated->value, self::Ringing->value, self::InProgress->value];
    }

    /** Convierte el estado recibido desde Twilio de forma segura */
    public static function fromTwilio(?string $value): self
    {
        return self::tryFrom((string) $value) ?? self::Failed;
    }
}
