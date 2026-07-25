<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class DeudaAuditoria extends Model
{
    use HasFactory;

    protected $table = 'deuda_auditorias';

    protected $fillable = [
        'key',
        'categoria',
        'clasificacion',
        'rut',
        'nombres',
        'poliza',
        'periodo',
        'total_subanterior',
        'total_anterior',
        'total_actual',
        'porcentaje',
        'subnomina_id',
        'cobro_id',
        'empresa_id',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('deuda_auditorias.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }

    public function subnomina()
    {
        return $this->hasOne(Subnomina::class, "id", "subnomina");
    }

    public function nomina()
    {
        return $this->hasOne(Cobro::class, "id", "cobro_id");
    }

    public function empresa() {
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }    
}
