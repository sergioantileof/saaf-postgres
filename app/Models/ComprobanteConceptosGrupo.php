<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ComprobanteConceptosGrupo extends Model
{

    public $timestamps = false;

    protected $fillable = 
    [
        'concepto_id',
        'titulo',
        'estado_id'
    ];

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }
}
