<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class DatosCierre extends Model
{
    use HasFactory;

    protected $table = 'datos_cierres';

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
        'updated_at',
        'empresa_id',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('datos_cierres.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }

    //Relación uno a uno
    public function empresa(){
        return $this->hasMany(Empresa::class, 'id', 'empresa_id');
    }
        
    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }

    public static function createDatosCierres(string $titulo, string $categoria, string $periodo, string $estado, ?string $motivo, int $cantidad, int $total, int $columnableId, string $columnableType, int $userId, int $estadoId)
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