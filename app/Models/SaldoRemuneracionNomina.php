<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class SaldoRemuneracionNomina extends Model
{
    use HasFactory;

    protected $table = 'saldo_remuneracion_nominas';

    protected $fillable = [
        'tipo_registro',
        'codigo_prioridad',
        'destino',
        'origen',
        'fecha_creacion_archivo',
        'hora_creacion_archivo',
        'modificador_identificador_archivo',
        'tamano_registro',
        'registros_por_bloque',
        'codigo_formato',
        'nombre_destino',
        'nombre_origen',
        'codigo_referencia',
        'archivo_carga',
        'created_at',
        'updated_at',
        'empresa_id',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('saldo_remuneracion_nominas.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }

    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }

}
