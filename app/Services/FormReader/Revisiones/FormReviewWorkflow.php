<?php

namespace App\Services\FormReader\Revisiones;

use App\Enums\FormDocumentStatus;
use App\Models\FormDocument;
use App\Models\FormDocumentReview;
use App\Models\FormField;
use App\Services\FormReader\Exceptions\FormReaderException;
use Illuminate\Support\Facades\DB;

/**
 * Flujo de revisiones de un documento (1..n revisiones).
 *
 *  Transcrito / Requiere revisión ──(cierra rev. 1)──▶ En revisión ──(cierra rev. 2..n-1)──▶ En revisión
 *                                                                  └─(cierra rev. n)──────▶ Revisado (bloqueado)
 *
 * Cada cierre queda registrado en form_document_reviews (quién, cuándo, cuántos campos
 * modificó y comentario). Al cerrar la última, el documento sólo se puede visualizar.
 */
class FormReviewWorkflow
{
    /**
     * Cierra la revisión en curso. Debe llamarse DESPUÉS de guardar los cambios del revisor.
     *
     * @throws FormReaderException si el documento está bloqueado o el usuario ya revisó
     */
    public function cerrarRevision(FormDocument $document, ?int $userId, ?string $comentario = null): FormDocumentReview
    {
        return DB::transaction(function () use ($document, $userId, $comentario) {
            // Bloqueo de fila: evita que dos revisores cierren el mismo paso a la vez.
            $doc = FormDocument::whereKey($document->id)->lockForUpdate()->firstOrFail();

            if ($doc->estaBloqueado()) {
                throw new FormReaderException('El documento ya completó todas sus revisiones.');
            }
            if ($motivo = $this->motivoNoPuedeRevisar($doc, $userId)) {
                throw new FormReaderException($motivo);
            }

            $requeridas = $doc->revisionesRequeridas();
            $numero = (int) $doc->revisiones_cerradas + 1;
            $final = $numero >= $requeridas;

            $anterior = $doc->reviews()->reorder('numero', 'desc')->first();

            $review = FormDocumentReview::create([
                'form_document_id'   => $doc->id,
                'numero'             => $numero,
                'de'                 => $requeridas,
                'user_id'            => $userId,
                'estado'             => FormDocumentReview::CERRADA,
                'campos_modificados' => $this->camposModificados($doc, $userId, $anterior?->cerrada_at),
                'alertas_pendientes' => (int) $doc->low_confidence_count,
                'comentario'         => $comentario !== null && trim($comentario) !== '' ? trim($comentario) : null,
                'final'              => $final,
                'cerrada_at'         => now(),
            ]);

            $doc->forceFill([
                'revisiones_cerradas'   => $numero,
                'revisiones_requeridas' => $requeridas, // fija el total vigente
                'status'                => $final ? FormDocumentStatus::Revisado : FormDocumentStatus::EnRevision,
                'reviewed_by'           => $userId,
                'reviewed_at'           => now(),
            ])->save();

            $document->setRawAttributes($doc->getAttributes(), true);

            return $review;
        });
    }

    /**
     * Cambia la cantidad de revisiones requeridas. Debe ser mayor que las ya cerradas
     * (para terminar antes, se cierra la revisión en curso como última).
     */
    public function cambiarRequeridas(FormDocument $document, int $cantidad): void
    {
        if ($document->estaBloqueado()) {
            throw new FormReaderException('El documento ya completó todas sus revisiones.');
        }

        $max = max(1, (int) config('form_reader.revisiones.maximo', 6));
        $min = (int) $document->revisiones_cerradas + 1;
        if ($cantidad < $min || $cantidad > $max) {
            throw new FormReaderException("La cantidad de revisiones debe estar entre {$min} y {$max}.");
        }

        $document->forceFill(['revisiones_requeridas' => $cantidad])->save();
    }

    /**
     * Anula las revisiones vigentes (al volver a leer el documento con Claude los datos cambian).
     */
    public function reiniciar(FormDocument $document): void
    {
        DB::transaction(function () use ($document) {
            FormDocumentReview::where('form_document_id', $document->id)
                ->where('estado', FormDocumentReview::CERRADA)
                ->update(['estado' => FormDocumentReview::ANULADA, 'updated_at' => now()]);

            $document->forceFill(['revisiones_cerradas' => 0, 'reviewed_by' => null, 'reviewed_at' => null])->save();
        });
    }

    /**
     * Reabre un documento finalizado (uso administrativo: comando form-reader:revision-reabrir).
     * Anula la última revisión cerrada y deja el documento en la revisión n nuevamente.
     */
    public function reabrir(FormDocument $document): void
    {
        DB::transaction(function () use ($document) {
            $ultima = $document->reviews()->reorder('numero', 'desc')->first();
            if (! $ultima) {
                throw new FormReaderException('El documento no tiene revisiones cerradas.');
            }
            $ultima->update(['estado' => FormDocumentReview::ANULADA]);

            $cerradas = max(0, (int) $document->revisiones_cerradas - 1);
            $document->forceFill([
                'revisiones_cerradas' => $cerradas,
                'status'              => $cerradas > 0 ? FormDocumentStatus::EnRevision
                    : ($document->low_confidence_count > 0 ? FormDocumentStatus::RequiereRevision : FormDocumentStatus::Transcrito),
            ])->save();
        });
    }

    /** null si el usuario puede cerrar la revisión en curso; si no, el motivo. */
    public function motivoNoPuedeRevisar(FormDocument $document, ?int $userId): ?string
    {
        if ($document->estaBloqueado()) {
            return 'El documento ya completó todas sus revisiones.';
        }
        if (! $document->status->hasData()) {
            return 'El documento aún no tiene datos transcritos.';
        }
        if (config('form_reader.revisiones.revisor_distinto', true) && $userId
            && $document->reviews()->where('user_id', $userId)->exists()) {
            return 'Usted ya realizó una revisión de este documento; la siguiente debe hacerla otra persona.';
        }

        return null;
    }

    /** Campos que el revisor modificó desde que se cerró la revisión anterior. */
    private function camposModificados(FormDocument $document, ?int $userId, $desde): int
    {
        return FormField::where('form_document_id', $document->id)
            ->when($userId, fn ($q) => $q->where('edited_by', $userId))
            ->when($desde, fn ($q) => $q->where('edited_at', '>', $desde))
            ->whereNotNull('edited_at')
            ->count();
    }
}
