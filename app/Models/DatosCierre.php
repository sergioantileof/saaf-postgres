<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class DatosCierre extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'categoria',
        'periodo',
        'estado',
        'motivo',
        'cantidad',
        'total',
        'columnable_id',
        'columnable_type',
        'user_id',
        'estado_id',
        'created_at',
        'updated_at'
    ];

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }

    public static function createDatosCierres($titulo, $categoria, $periodo, $estado, $motivo, $cantidad, $total, $columnableId, $columnableType, $userId, $estadoId)
    {
        $titulo = (!empty($titulo)) ? $titulo : NULL;
        $categoria = (!empty($categoria)) ? $categoria : NULL;
        $periodo = (!empty($periodo)) ? $periodo : NULL;
        $estado = (!empty($estado)) ? $estado : NULL;
        $motivo = (!empty($motivo)) ? $motivo : NULL;
        $cantidad = (!empty($cantidad)) ? $cantidad : NULL;
        $total = (!empty($total)) ? $total : NULL;
        $columnableId = (!empty($columnableId)) ? $columnableId : NULL;
        $columnableType = (!empty($columnableType)) ? $columnableType : NULL;
        $userId = (!empty($userId)) ? $userId : NULL;
        $estadoId = (!empty($estadoId)) ? $estadoId : NULL;

        $datosCierre = DatosCierre::create([
                'titulo' => $titulo,
                'categoria' => $categoria,
                'periodo' => $periodo,
                'estado' => $estado,
                'motivo' => $motivo,
                'cantidad' => $cantidad,
                'total' => $total,
                'columnable_id' => $columnableId,
                'columnable_type' => $columnableType,
                'user_id' => $userId,
                'estado_id' => $estadoId,
                'created_at' => NOW(),
                'updated_at' => NOW()
            ]);

        return $datosCierre->id;
    }

}