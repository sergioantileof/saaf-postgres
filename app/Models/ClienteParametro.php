<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClienteParametro extends Model
{
    use HasFactory;

    protected $fillable = [
        'cliente_id',
        'rut',
        'codigo',
        'dia_aviso',
        'metodo_envio',
        'generar_comprobante',
        'generar_nomina_asegurado',
        'generar_comprobante_pago',
        'formato_planilla',
        'fila_inicio',
        'columna_inicio',
        'estado_id',
        'cobro_id',
        'user_id',
        'created_at',
        'updated_at'
    ];

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function nomina(){
        return $this->hasOne(Cobro::class, "id", "cobro_id");
    }

    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }
}
