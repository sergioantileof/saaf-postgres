<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class ComprobanteConcepto extends Model
{

    protected $table = 'comprobante_conceptos';
        
    public $timestamps = false;

    protected $fillable = 
    [
        'codigo',
        'titulo',
        'estado_id',
        'cuenta_contable',
        'cuenta_origen',
        'empresa_id',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope('default_order', function (Builder $builder) {
            $builder->orderBy('comprobante_conceptos.cuenta_origen', 'asc')->orderBy('comprobante_conceptos.codigo', 'asc');
        });

        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('comprobante_conceptos.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }
    
    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }

}
