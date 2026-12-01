<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Archivo tomado por la importación batch desde SFTP / S3.
 */
class FormImportFile extends Model
{
    public const PENDIENTE = 'pendiente';
    public const IMPORTADO = 'importado';
    public const DUPLICADO = 'duplicado';
    public const INVALIDO  = 'invalido';
    public const ERROR     = 'error';

    /** Estados que se pueden reintentar manualmente desde la pantalla de importaciones. */
    public const REINTENTABLES = [self::ERROR, self::INVALIDO, self::DUPLICADO];

    public static function labels(): array
    {
        return [
            self::PENDIENTE => 'Pendiente',
            self::IMPORTADO => 'Importado',
            self::DUPLICADO => 'Duplicado',
            self::INVALIDO  => 'Inválido',
            self::ERROR     => 'Error',
        ];
    }

    public function label(): string
    {
        return self::labels()[$this->status] ?? $this->status;
    }

    public function badgeClass(): string
    {
        return 'fr-badge '.match ($this->status) {
            self::PENDIENTE => 'fr-badge-info',
            self::IMPORTADO => 'fr-badge-success',
            self::DUPLICADO => 'fr-badge-secondary',
            self::INVALIDO  => 'fr-badge-warning',
            default         => 'fr-badge-danger',
        };
    }

    /**
     * Una importación "pendiente" sin avance hace más de stale_after_minutes se considera
     * atascada (por ejemplo, el worker se detuvo) y también se puede reintentar.
     */
    public function isStuck(): bool
    {
        return $this->status === self::PENDIENTE
            && $this->updated_at?->lt(now()->subMinutes((int) config('form_reader.batch_import.stale_after_minutes', 120)));
    }

    public function canRetry(): bool
    {
        return in_array($this->status, self::REINTENTABLES, true) || $this->isStuck();
    }

    protected $fillable = [
        'form_batch_id', 'form_document_id', 'source_name', 'disk', 'source_path', 'relative_path',
        'claimed_path', 'final_path', 'size_bytes', 'status', 'message', 'attempts',
    ];

    public function batch(): BelongsTo
    {
        return $this->belongsTo(FormBatch::class, 'form_batch_id');
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(FormDocument::class, 'form_document_id');
    }

    /** Configuración del origen al que pertenece (o null si se quitó de la config). */
    public function sourceConfig(): ?array
    {
        return collect(config('form_reader.batch_import.sources', []))
            ->firstWhere('name', $this->source_name);
    }
}
