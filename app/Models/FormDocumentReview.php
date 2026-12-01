<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Una revisión cerrada de un documento (paso del flujo de revisiones).
 */
class FormDocumentReview extends Model
{
    public const CERRADA = 'cerrada';
    public const ANULADA = 'anulada';

    protected $fillable = [
        'form_document_id', 'numero', 'de', 'user_id', 'estado', 'campos_modificados',
        'alertas_pendientes', 'comentario', 'final', 'cerrada_at',
    ];

    protected function casts(): array
    {
        return ['final' => 'boolean', 'cerrada_at' => 'datetime'];
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(FormDocument::class, 'form_document_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
