<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Despacho de documentos físicos de una nómina (ruta /digitacion/formularios/generarDespacho).
 *
 * @property int         $id
 * @property string      $uuid
 * @property int         $user_id
 * @property int|null    $cobro_id
 * @property int         $cantidad_documentos
 * @property string|null $codigo_barra  Número único impreso como código de barras en el PDF.
 */
class FormDespacho extends Model
{
    protected $table = 'form_despacho';

    protected $fillable = ['uuid', 'user_id', 'cobro_id', 'cantidad_documentos', 'codigo_barra'];

    protected $casts = [
        'cantidad_documentos' => 'integer',
    ];

    /** Usuario que generó el despacho. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** Nómina del despacho (sin el filtro de nóminas del usuario: el acceso se valida en el componente). */
    public function nomina(): BelongsTo
    {
        return $this->belongsTo(Cobro::class, 'cobro_id')->withoutGlobalScopes();
    }
}
