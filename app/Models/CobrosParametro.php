<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CobrosParametro extends Model
{
    protected $fillable = [
        'cobro_id',
        'aprobacion_importacion',
        'observacion_importacion',
        'created_at',
        'updated_at',
    ];

    public function nomina()
    {
        return $this->hasOne(Cobro::class, "id", "cobro_id");
    }
}
