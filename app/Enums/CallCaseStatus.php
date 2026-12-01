<?php

namespace App\Enums;

/**
 * Estados del caso de cobranza telefónica.
 */
enum CallCaseStatus: string
{
    case Pending = 'pending';             // Listo para ser llamado
    case Queued = 'queued';               // Tomado por el despachador
    case InProgress = 'in_progress';      // Llamada en curso
    case Retry = 'retry';                 // Esperando reintento
    case Completed = 'completed';         // Gestión terminada (hubo contacto)
    case Exhausted = 'exhausted';         // Sin contacto tras el máximo de intentos
    case Suspended = 'suspended';         // Cobranza judicial / concursal / pausa manual
    case InvalidNumber = 'invalid_number';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pendiente',
            self::Queued => 'En cola',
            self::InProgress => 'En llamada',
            self::Retry => 'Reintentar',
            self::Completed => 'Gestionado',
            self::Exhausted => 'Intentos agotados',
            self::Suspended => 'Suspendido',
            self::InvalidNumber => 'Número inválido',
            self::Cancelled => 'Cancelado',
        };
    }

    /** Clase CSS del badge (ver partials/styles.blade.php) */
    public function badge(): string
    {
        return match ($this) {
            self::Pending, self::Retry => 'cb-badge--warning',
            self::Queued, self::InProgress => 'cb-badge--info',
            self::Completed => 'cb-badge--success',
            self::Exhausted, self::Cancelled => 'cb-badge--muted',
            self::Suspended, self::InvalidNumber => 'cb-badge--danger',
        };
    }

    /** Estados en los que el despachador puede tomar el caso */
    public static function dialable(): array
    {
        return [self::Pending->value, self::Retry->value];
    }

    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])->all();
    }
}
