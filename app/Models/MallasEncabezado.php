<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MallasEncabezado extends Model
{
    protected $fillable = [
        'titulo',
        'estado_id',
	    'created_at',
	    'updated_at',
    ];

    public function estado()
    {
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function mallasDetalles()
    {
        return $this->hasMany(MallasDetalle::class, "malla_encabezado_id", "id");
    }
}
