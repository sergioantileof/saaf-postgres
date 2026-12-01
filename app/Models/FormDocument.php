<?php

namespace App\Models;

use App\Enums\FormDocumentStatus;
use App\Services\FormReader\FormFieldMatcher;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/**
 * Documento (archivo) recibido para lectura.
 */
class FormDocument extends Model
{
    protected $fillable = [
        'uuid', 'form_batch_id', 'original_name', 'relative_path', 'disk', 'storage_path',
        'mime_type', 'extension', 'size_bytes', 'checksum', 'page_count', 'status', 'form_title',
        'min_confidence', 'fields_count', 'low_confidence_count', 'extraction_notes', 'attempts',
        'model', 'input_tokens', 'output_tokens', 'error_message', 'json_path', 'processed_at',
        'reviewed_by', 'reviewed_at', 'revisiones_requeridas', 'revisiones_cerradas',
    ];

    protected function casts(): array
    {
        return [
            'status'         => FormDocumentStatus::class,
            'min_confidence' => 'float',
            'processed_at'   => 'datetime',
            'reviewed_at'    => 'datetime',
            'revisiones_requeridas' => 'integer',
            'revisiones_cerradas'   => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (FormDocument $doc) {
            $doc->uuid ??= (string) Str::uuid();
        });
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    /* ---------------------------------------------------------------- */
    /* Relaciones                                                        */
    /* ---------------------------------------------------------------- */

    public function batch(): BelongsTo
    {
        return $this->belongsTo(FormBatch::class, 'form_batch_id');
    }

    public function pages(): HasMany
    {
        return $this->hasMany(FormDocumentPage::class)->orderBy('page_number');
    }

    public function fields(): HasMany
    {
        return $this->hasMany(FormField::class)->orderBy('page_number')->orderBy('position');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /** Revisiones cerradas (vigentes), en orden. */
    public function reviews(): HasMany
    {
        return $this->hasMany(FormDocumentReview::class)
            ->where('estado', FormDocumentReview::CERRADA)
            ->orderBy('numero');
    }

    /* ---------------------------------------------------------------- */
    /* Flujo de revisiones                                               */
    /* ---------------------------------------------------------------- */

    /** Cantidad de revisiones que necesita el documento para finalizar. */
    public function revisionesRequeridas(): int
    {
        $max = max(1, (int) config('form_reader.revisiones.maximo', 6));

        return max(1, min($max, (int) ($this->revisiones_requeridas ?? config('form_reader.revisiones.por_defecto', 3))));
    }

    /** N° de la revisión en curso (1..n). */
    public function revisionEnCurso(): int
    {
        return min($this->revisionesRequeridas(), (int) $this->revisiones_cerradas + 1);
    }

    /** true cuando se cerró la última revisión: el documento queda sólo para visualizar. */
    public function estaBloqueado(): bool
    {
        return $this->status === FormDocumentStatus::Revisado;
    }

    /* ---------------------------------------------------------------- */
    /* Scopes                                                            */
    /* ---------------------------------------------------------------- */

    /**
     * Búsqueda libre: nombre de archivo, título del formulario o cualquier valor transcrito.
     * whereLike(..., caseSensitive: false) genera ILIKE en Postgres y LIKE en MySQL,
     * por lo que no distingue mayúsculas/minúsculas en ninguno de los dos motores.
     * También busca en el valor normalizado: "15482317" encuentra "15.482.317-K".
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $query;
        }

        $escape = fn (string $v) => str_replace(['\\', '%', '_'], ['\\\\', '\%', '\_'], $v);
        $like = '%'.$escape($term).'%';
        $normalized = app(FormFieldMatcher::class)->normalizePoliza($term);

        return $query->where(function (Builder $q) use ($like, $normalized, $escape) {
            $q->whereLike('original_name', $like, caseSensitive: false)
              ->orWhereLike('form_title', $like, caseSensitive: false)
              ->orWhereHas('fields', function (Builder $f) use ($like, $normalized, $escape) {
                  $f->where(function (Builder $w) use ($like, $normalized, $escape) {
                      $w->whereLike('value', $like, caseSensitive: false);
                      if (strlen($normalized) >= 3) {
                          $w->orWhere('search_value', 'like', '%'.$escape($normalized).'%');
                      }
                  });
              });
        });
    }

    /* ---------------------------------------------------------------- */
    /* Ayudas                                                            */
    /* ---------------------------------------------------------------- */

    /**
     * Recalcula los indicadores de confianza a partir de los campos guardados.
     */
    public function refreshConfidenceStats(): void
    {
        $warning = (float) config('form_reader.confidence.warning');

        // Consulta sin ORDER BY: Postgres no permite ordenar una consulta de agregados sin GROUP BY.
        $stats = FormField::query()->where('form_document_id', $this->id)->toBase()
            ->selectRaw('count(*) as total, min(confidence) as min_conf')
            ->selectRaw('sum(case when confidence < ? and is_edited = false then 1 else 0 end) as low', [$warning])
            ->first();

        $this->forceFill([
            'fields_count'         => (int) ($stats->total ?? 0),
            'min_confidence'       => $stats->min_conf !== null ? (float) $stats->min_conf : null,
            'low_confidence_count' => (int) ($stats->low ?? 0),
        ])->save();
    }

    public function sizeForHumans(): string
    {
        $bytes = (int) $this->size_bytes;
        $units = ['B', 'KB', 'MB', 'GB'];
        $i = 0;
        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }

        return round($bytes, 1).' '.$units[$i];
    }
}
