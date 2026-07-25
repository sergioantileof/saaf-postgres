<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ColumnaInforme extends Model
{
    use HasFactory;

    protected $table = 'columna_informes';

    public $fillable = [
        'cobro_id',
        'tipo',
        'titulo',
        'titulo_reporte',
        'ruta_disco',
        'metodo_entrega',
        'formato',
        'separador',
        'disco_id',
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
                $builder->where('columna_informes.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }
    
    public function nomina() {
        return $this->hasOne(Cobro::class, "id", "cobro_id");
    }

    public function disco() {
        return $this->hasOne(Disco::class, "id", "disco_id");
    }

    public function estado() {
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function empresa() {
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }

    //Relación uno a muchos    
    public function hojas(){
        return $this->hasMany(ColumnaInformeHoja::class, "columna_informe_id", "id");
    }

    public function filtros(){
        return $this->hasMany(ColumnaInformeFiltro::class, "columna_informe_id", "id");
    }
    
}