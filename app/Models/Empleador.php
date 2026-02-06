<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Empleador extends Model
{
    protected $table = 'empleadores';

    protected $fillable = [
        'razon_social',
        'rut',
        'dv',
        'encargado',
        'email',
        'telefono',
        'estado_id',
        'empresa_id',
        'cobro_id',
        'created_at',
        'updated_at',
    ];

    public function estado()
    {
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function empresa()
    {
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }

    public function nomina()
    {
        return $this->hasOne(Cobro::class, "id", "cobro_id");
    }

    public function clienteMedioPago()
    {
        return $this->morphOne(ClienteMedioPago::class, 'pagable', 'pagable_id');
    }    
}
