<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Reserva de edición de un formulario: quién lo tiene tomado y hasta cuándo.
 * Ver App\Services\FormReader\Revisiones\ReservaFormulario.
 */
class FormDocumentReserva extends Model
{
    protected $table = 'form_document_reservas';

    protected $fillable = ['form_document_id', 'user_id', 'token', 'tomado_at', 'actividad_at', 'expira_at'];

    protected function casts(): array
    {
        return [
            'tomado_at' => 'datetime',
            'actividad_at' => 'datetime',
            'expira_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function documento(): BelongsTo
    {
        return $this->belongsTo(FormDocument::class, 'form_document_id');
    }

    /** true si todavía no vence. */
    public function vigente(): bool
    {
        return $this->expira_at !== null && $this->expira_at->isFuture();
    }
}
