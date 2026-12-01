<?php

namespace App\Enums;

/**
 * Resultado de negocio del llamado (lo determina Claude o el sistema).
 */
enum CallOutcome: string
{
    case PaymentPromise = 'payment_promise';      // Compromete fecha/monto de pago
    case AlreadyPaid = 'already_paid';            // Dice que ya pagó
    case PaymentPlanRequest = 'payment_plan';     // Solicita repactación / convenio
    case Dispute = 'dispute';                     // Desconoce o disputa la deuda
    case Refuses = 'refuses';                     // Se niega a pagar
    case CallbackRequest = 'callback_request';    // Pide que lo llamen en otro momento / ejecutivo
    case WrongNumber = 'wrong_number';            // No es el titular
    case NoResponse = 'no_response';              // Contestó pero no respondió nada útil
    case Voicemail = 'voicemail';                 // Contestador automático
    case NoContact = 'no_contact';                // No contestó / ocupado / fallido
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::PaymentPromise => 'Promesa de pago',
            self::AlreadyPaid => 'Indica que ya pagó',
            self::PaymentPlanRequest => 'Solicita convenio',
            self::Dispute => 'Disputa la deuda',
            self::Refuses => 'Se niega a pagar',
            self::CallbackRequest => 'Pide nuevo contacto',
            self::WrongNumber => 'Número equivocado',
            self::NoResponse => 'Sin respuesta útil',
            self::Voicemail => 'Buzón de voz',
            self::NoContact => 'Sin contacto',
            self::Other => 'Otro',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::PaymentPromise, self::AlreadyPaid => 'cb-badge--success',
            self::PaymentPlanRequest, self::CallbackRequest => 'cb-badge--info',
            self::Dispute, self::Refuses, self::WrongNumber => 'cb-badge--danger',
            default => 'cb-badge--muted',
        };
    }

    /**
     * Estado que debe tomar el caso según el resultado.
     * Los resultados sin contacto real dejan el caso para reintento.
     */
    public function nextCaseStatus(): CallCaseStatus
    {
        return match ($this) {
            self::WrongNumber => CallCaseStatus::InvalidNumber,
            self::NoResponse, self::Voicemail, self::NoContact => CallCaseStatus::Retry,
            default => CallCaseStatus::Completed,
        };
    }

    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])->all();
    }
}
