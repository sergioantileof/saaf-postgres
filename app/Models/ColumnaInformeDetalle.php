<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ColumnaInformeDetalle extends Model
{
    use HasFactory;

    protected $table = 'columna_informe_detalles';

    public $fillable = 
    [
        'cobro_id',
        'columna_id',
        'columnainforme_id',
        'tipo',
        'titulo',
        'accion',
        'accion_nombre',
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
                $builder->where('columna_informe_detalles.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }

    public function nomina() {
        return $this->hasOne(Cobro::class, "id", "cobro_id");
    }

    public function columna() {
        return $this->hasOne(Columna::class, "id", "columna_id");
    }

    public function columnaInforme() {
        return $this->hasOne(ColumnaInforme::class, "id", "columnainforme_id");
    }    

    public function estado() {
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function empresa() {
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }

    public static function getColunmaInformeDetalleTipo(string $tipo, int $cobro_id, ?int $informe_id)
    {
        $sql = ColumnaNomina::leftJoin('columnas', 'columnas.id', 'columna_nominas.columna_id')
                        ->select(
                            'columna_nominas.id',
                            'columna_nominas.columna_id',
                            'columna_nominas.indice',
                            'columna_nominas.titulo as titulo_nomina',
                            'columna_nominas.formato',
                            'columna_nominas.origen',
                            'columna_nominas.valor_fijo',
                            'columna_nominas.ancho',
                            'columna_nominas.grilla',
                            'columna_nominas.key',
                            'columna_nominas.estado_id',
                            'columna_nominas.proceso',
                            'columna_nominas.formateo_entrada',
                            'columna_nominas.formateo_salida',
                            'columna_nominas.formateo_matriz',
                            'columna_nominas.editable',
                            'columnas.titulo as titulo',
                            'columnas.nombre as nombre',
                            'columnas.posicion as posicion',
                            'columnas.nulo',
                            'columnas.tipo_dato',
                            'columnas.largo',
                            'columnas.matriz',
                        )
                        ->where('columna_nominas.cobro_id', $cobro_id)
                        ->where('columna_nominas.tipo', $tipo)
                            ->where('columna_nominas.modulo', 'deudas')
                        ->where('columna_nominas.estado_id', 1)//1=activo
                        //->orderBy('columna_nominas.estado_id', 'asc')
                        ->orderBy('columna_nominas.indice', 'asc')
                        ->get();
        
        /*
        $sql = ColumnaInformeDetalle::leftJoin('columnas', 'columnas.id', 'columna_informe_detalles.columna_id')
                                ->select(
                                    'columna_informe_detalles.id',
                                    'columna_informe_detalles.titulo',
                                    'columna_informe_detalles.accion',
                                    'columna_informe_detalles.accion_nombre',
                                    'columna_informe_detalles.columna_id',
                                    'columnas.nombre as nombre',
                                    'columnas.posicion as posicion',
                                    'columnas.nulo',
                                    'columnas.tipo_dato',
                                    'columnas.largo',
                                    'columnas.matriz',
                                )
                                ->where('columna_informe_detalles.cobro_id', $cobro_id)
                                ->where('columna_informe_detalles.columnainforme_id', $informe_id)
                                ->where('columna_informe_detalles.tipo', $tipo)
                                //->where('columna_nominas.modulo', 'deudas')
                                //->where('columna_nominas.estado_id', 1)//1=activo
                                ->orderBy('columna_informe_detalles.estado_id', 'asc')
                                ->orderBy('columna_informe_detalles.id', 'asc')
                                ->get();
        */
        return $sql;
    }

}
