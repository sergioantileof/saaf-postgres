<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ComprobanteConcepto extends Model
{
        
    public $timestamps = false;

    protected $fillable = 
    [
        'codigo',
        'titulo',
        'estado_id'
    ];

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }
    

}
