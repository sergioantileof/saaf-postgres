<?php

namespace App\Models;

use App\Enums\FormBatchStatus;
use App\Services\FormReader\FormStorage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

/**
 * Lote de carga: agrupa los documentos subidos en una misma operación
 * (un archivo suelto o una carpeta completa).
 */
class FormBatch extends Model
{
    use Prunable;

    protected $fillable = [
        'uuid', 'name', 'source', 'status', 'total_documents', 'processed_documents',
        'failed_documents', 'bus_batch_id', 'json_path', 'user_id', 'submitted_at', 'finished_at',
    ];

    protected function casts(): array
    {
        return [
            'status'       => FormBatchStatus::class,
            'submitted_at' => 'datetime',
            'finished_at'  => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (FormBatch $batch) {
            $batch->uuid ??= (string) Str::uuid();
        });
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function documents(): HasMany
    {
        return $this->hasMany(FormDocument::class);
    }

    /** Archivos tomados por la importación batch (SFTP / S3) para este lote. */
    public function importFiles(): HasMany
    {
        return $this->hasMany(FormImportFile::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Lotes en borrador abandonados se eliminan con `php artisan model:prune`.
     */
    public function prunable(): Builder
    {
        return static::query()
            ->where('status', FormBatchStatus::Borrador)
            ->where('updated_at', '<', now()->subHours(config('form_reader.ui.draft_ttl_hours', 24)));
    }

    /**
     * Antes de eliminar el registro se borran los archivos del disco remoto.
     */
    protected function pruning(): void
    {
        try {
            app(FormStorage::class)->deleteBatchFiles($this);
        } catch (Throwable $e) {
            Log::warning('[FormReader] No se pudieron borrar archivos del lote '.$this->uuid, [
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Recalcula contadores y estado del lote a partir de sus documentos.
     */
    public function refreshProgress(): void
    {
        // toBase(): devuelve el estado como string (sin el cast a enum).
        $counts = $this->documents()->toBase()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $total     = (int) $counts->sum();
        $failed    = (int) ($counts['error'] ?? 0);
        $pending   = (int) (($counts['pendiente'] ?? 0) + ($counts['procesando'] ?? 0));
        $processed = $total - $pending;

        // En la importación batch, los archivos aún no copiados también cuentan como pendientes
        // (si no, el lote se marcaría "completado" antes de importar todos los archivos).
        if ($this->source === 'batch_import') {
            $pending += $this->importFiles()->where('status', FormImportFile::PENDIENTE)
                ->whereNull('form_document_id')->count();
        }

        $status = match (true) {
            $this->status === FormBatchStatus::Borrador => FormBatchStatus::Borrador,
            $pending > 0 && $processed > 0              => FormBatchStatus::Procesando,
            $pending > 0                                => FormBatchStatus::EnCola,
            $failed > 0                                 => FormBatchStatus::CompletadoConErrores,
            default                                     => FormBatchStatus::Completado,
        };

        $this->forceFill([
            'total_documents'     => $total,
            'processed_documents' => $processed,
            'failed_documents'    => $failed,
            'status'              => $status,
            'finished_at'         => $pending === 0 && $status !== FormBatchStatus::Borrador ? ($this->finished_at ?? now()) : null,
        ])->save();
    }
}
