<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class KpiSeguimiento extends Model
{
    use HasFactory;

    protected $table = 'kpi_seguimientos';

    public $fillable = [    
        'periodo',
        'resultado',
        'kpi_id',
        'kpi_meta_id',
        'created_at',
        'updated_at',
        'empresa_id',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('kpi_seguimientos.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }

    public function kpi(){
        return $this->hasOne(Kpi::class, "id", "kpi_id");
    }

    public function kpiMeta(){
        return $this->hasOne(KpiMeta::class, "id", "kpi_meta_id");
    }    

    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }

}
