<?php

namespace App\Enums;

/**
 * Estados del ciclo de vida de un documento leído.
 */
enum FormDocumentStatus: string
{
    case Pendiente        = 'pendiente';         // cargado, esperando en cola
    case Procesando       = 'procesando';        // el job está trabajando
    case Transcrito       = 'transcrito';        // lectura OK, todos los campos sobre el umbral
    case RequiereRevision = 'requiere_revision'; // hay campos con baja confianza
    case EnRevision       = 'en_revision';       // flujo de revisiones iniciado (1..n-1 cerradas)
    case Revisado         = 'revisado';          // se cerró la última revisión: bloqueado
    case Error            = 'error';             // falló después de todos los reintentos

    public function label(): string
    {
        return match ($this) {
            self::Pendiente        => 'Pendiente',
            self::Procesando       => 'Procesando',
            self::Transcrito       => 'Transcrito',
            self::RequiereRevision => 'Requiere revisión',
            self::EnRevision       => 'En revisión',
            self::Revisado         => 'Revisado',
            self::Error            => 'Error',
        };
    }

    /** Clase CSS del badge (estilo "soft" de la plataforma). */
    public function badgeClass(): string
    {
        return match ($this) {
            self::Pendiente        => 'fr-badge fr-badge-secondary',
            self::Procesando       => 'fr-badge fr-badge-info',
            self::Transcrito       => 'fr-badge fr-badge-primary',
            self::RequiereRevision => 'fr-badge fr-badge-warning',
            self::EnRevision       => 'fr-badge fr-badge-info',
            self::Revisado         => 'fr-badge fr-badge-success',
            self::Error            => 'fr-badge fr-badge-danger',
        };
    }

    /** Estados en los que el documento todavía no termina de procesarse. */
    public function isInProgress(): bool
    {
        return in_array($this, [self::Pendiente, self::Procesando], true);
    }

    /** Estados en los que existen datos transcritos para mostrar / exponer. */
    public function hasData(): bool
    {
        return in_array($this, [self::Transcrito, self::RequiereRevision, self::EnRevision, self::Revisado], true);
    }

    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])->all();
    }
}
