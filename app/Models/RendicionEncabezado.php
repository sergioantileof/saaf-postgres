<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RendicionEncabezado extends Model
{
    use HasFactory;

    protected $fillable = [
        'rendicion_recaudador_id',
        'archivo',
        'proceso',
        'categoria',
        'fecha',
        'total',
        'cantidad',
        'comentario',
        'fecha_carga',
        'fecha_cierre',
        'sla',
        'estado_id',
        'user_id',
        'created_at',
        'updated_at',
    ];

    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public static function createRendicionEncabezado(array $matriz)
    {
        $encab = RendicionEncabezado::create($matriz);
        return $encab;
    }

    public static function updateRendicionEncabezado(int $idRendicion, array $matriz)
    {
        $est = RendicionEncabezado::where('id', $idRendicion)->update($matriz);
        return $est;
    }
}
