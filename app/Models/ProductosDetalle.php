<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductosDetalle extends Model
{

    protected $table = 'productos_detalles';

    protected $fillable = [
        'producto_id',
        'titulo',
        'descripcion',
        'created_at',
        'updated_at',
    ];

    public function producto()
    {
        return $this->hasOne(Producto::class, "producto_id", "id");
    }

    //Relación uno a muchos
    public function productosPlanesDetalles()
    {
        return $this->hasMany(ProductosPlanesDetalle::class, "producto_detalle_id", "id");
    }    
}
