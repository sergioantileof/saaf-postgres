<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductosPlan extends Model
{
    
    protected $table = 'productos_planes'; 

    protected $fillable = [
        'titulo',
        'slug',
        'descripcion',
        'created_at',
        'updated_at',
    ];

    //Relación uno a muchos
    public function productosPlanesDetalles()
    {
        return $this->hasMany(ProductosPlanesDetalle::class, "producto_plan_id", "id");
    }
}
