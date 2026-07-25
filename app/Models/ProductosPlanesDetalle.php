<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductosPlanesDetalle extends Model
{
    
    protected $table = 'productos_planes_detalles';

    protected $fillable = [
        'producto_plan_id',
        'producto_detalle_id',
        'valor',
        'descripcion',
        'created_at',
        'updated_at',
    ];

    public function productoPlan()
    {
        return $this->hasOne(ProductosPlan::class, "id", "producto_plan_id");
    }

    public function productoDetalle()
    {
        return $this->hasOne(ProductosDetalle::class, "id", "producto_detalle_id");
    }
}
