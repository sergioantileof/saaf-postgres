<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BitacoraTipo extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $listeners = [
        'actualizaTable' => 'mount'
    ];
    
    protected $fillable = [
            'clasificacion',
            'descripcion',
            'modulo',
            'estado_id',
            'cobro_id',
            'empresa_id'
    ];

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function cobro(){
        return $this->hasOne(Cobro::class, "id", "cobro_id");
    }

}
