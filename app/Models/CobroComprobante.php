<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class CobroComprobante extends Model
{
    use HasFactory;

    protected $table = 'cobro_comprobantes';

    protected $fillable = [
        'nombre',
        'titulo',
        'subtitulo',
        'titulo_rut',
        'titulo_cliente',
        'titulo_contrato',
        'logo',
        'convenio',
        'titulo_zona_detalle',
        'titulo_zona_pago',
        'titulo_zona_uf_dia',
        'titulo_zona_uf_pesos',
        'titulo_zona_uf_total',
        'titulo_zona_total',
        'texto',
        'categoria',
        'user_id',
        'estado_id',
        'cobro_id',
        'created_at',
        'updated_at',
        'empresa_id',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('cobro_comprobantes.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }
        
    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function nomina(){
        return $this->hasOne(Cobro::class, "id", "cobro_id");
    }

    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }  

}
