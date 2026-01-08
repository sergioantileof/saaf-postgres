<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartolasSucursal extends Model
{
    
    protected $table = 'cartolas_sucursales';

    protected $fillable = [
        'cartola_id',
        'sucursal_id',
        'estado_id',
        'created_at',
        'updated_at'
    ];

    public function cartola()
    {
        return $this->hasOne(Cartola::class, "id", "cartola_id");
    }

    public function sucursal()
    {
        return $this->hasOne(Sucursal::class, "id", "sucursal_id");
    }

    public function estado()
    {
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

}
