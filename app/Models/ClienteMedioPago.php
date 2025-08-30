<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClienteMedioPago extends Model
{
    use HasFactory;

    protected $fillable = [
        'cliente_id',
        'medio_pago_id',
        'codigo',
        'identificador',
        'dia_cobro',
        'secuencia',
        'comentario',
        'user_id',
        'estado_id',
        'created_at',
        'updated_at',
    ];

    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function medio_pago(){
        return $this->hasOne(MedioPago::class, "id", "medio_pago_id");
    }

    public function cliente(){
        return $this->hasOne(Cliente::class, "id", "cliente_id");
    }

    public function suscripcion(){
        return $this->hasOne(Suscripcion::class, "cliente_medio_pago_id", "id");
    }
    
}
