<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class GraficoColumna extends Model
{
    use HasFactory;

    protected $table = 'grafico_columnas';

    public $fillable = [
        'modulo',
        'grafico_id',
        'columna_id',
        'titulo',
        'indice',
        'categoria',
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
                $builder->where('grafico_columnas.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }
        
    //Relación uno a uno    
    public function grafico(){
        return $this->hasOne(Grafico::class, "id", "grafico_id");
    }

    public function columna(){
        return $this->hasOne(Columna::class, "id", "columna_id");
    }    

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    } 

    public static function getColunaGrafico(int $Id, string $Modulo)
    {
        $sql = GraficoColumna::leftJoin('columnas', 'columnas.id', 'grafico_columnas.columna_id')
                                ->select(
                                    'grafico_columnas.id',
                                    'grafico_columnas.modulo',
                                    'grafico_columnas.grafico_id',
                                    'grafico_columnas.columna_id',
                                    'grafico_columnas.titulo',
                                    'grafico_columnas.indice',
                                    'grafico_columnas.categoria',
                                    'grafico_columnas.estado_id',
                                    'columnas.nombre',
                                    'columnas.nulo',
                                    'columnas.tipo_dato'
                                )
                                ->where('grafico_columnas.grafico_id', $Id)
                                ->where('grafico_columnas.modulo', $Modulo)
                                ->where('grafico_columnas.estado_id', 1)//1=activo
                                ->orderBy("grafico_columnas.id", "ASC")
                                ->get();
        return $sql;
    }

}
