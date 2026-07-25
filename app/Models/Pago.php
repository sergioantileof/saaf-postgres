<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Pago extends Model
{
    use HasFactory;

    protected $table = 'pagos';

    protected $fillable = [
        'persona',
        'medio_pago',
        'total',
        'rut',
        'contrato',
        'documento',
        'periodo',
        'token',
        'tarjeta',
        'tipo_tarjeta',
        'user_id',
        'empresa_id',
        'cobro_id',
        'estado_id',
        'created_at',
        'updated_at',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('pagos.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }    
}
