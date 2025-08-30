<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EnvioEmail extends Model
{
    use HasFactory;

    protected $fillable = [
        'categoria',
        'canal',
        'periodo',
        'email',
        'asunto',
        'fecha',
        'cuerpo',
        'parametro1',
        'parametro2',
        'parametro3',
        'parametro4',
        'emails',
        'rut',
        'mensaje_id',
        'tipo_envio',
        'evento',
        'evento_fecha',
        'evento_2',
        'evento_2_fecha',
        'proveedor',
        'modulo',
        'modulo_id',
        'modulo_type',
        'user_id',
        'cobro_id',
        'empresa_id',
        'deuda_id',
        'created_at',
        'updated_at'
    ];

    public function nomina(){
        return $this->hasOne(Cobro::class, "id", "cobro_id");
    }

    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }

    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }
}
