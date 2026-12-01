<?php

namespace App\Models;

use App\Support\FormReader\Texto;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Relación: clave del formulario -> campo de la tabla Deuda, con sus reglas de validación.
 */
class FormFieldMapping extends Model
{
    public const EXTRAER = [
        'completo'   => 'Valor completo',
        'rut_numero' => 'RUT sin dígito verificador',
        'rut_dv'     => 'Sólo dígito verificador',
    ];

    protected $fillable = [
        'form_mapping_profile_id', 'deuda_campo_id', 'form_key', 'form_key_normalizada',
        'extraer', 'obligatorio', 'reglas', 'orden',
    ];

    protected function casts(): array
    {
        return ['obligatorio' => 'boolean', 'reglas' => 'array'];
    }

    protected static function booted(): void
    {
        static::saving(function (FormFieldMapping $m) {
            $m->form_key = trim($m->form_key);
            $m->form_key_normalizada = Texto::normalizar($m->form_key);
        });
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(FormMappingProfile::class, 'form_mapping_profile_id');
    }

    public function campo(): BelongsTo
    {
        return $this->belongsTo(DeudaCampo::class, 'deuda_campo_id');
    }
}
