<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ClienteParametro extends Model
{
    use HasFactory;

    protected $table = 'cliente_parametros';

    protected $fillable = [
        'cliente_id',
        'rut',
        'codigo',
        'dia_aviso',
        'metodo_envio',
        'generar_comprobante',
        'generar_nomina_asegurado',
        'generar_comprobante_pago',
        'formato_planilla',
        'fila_inicio',
        'columna_inicio',
        'estado_id',
        'cobro_id',
        'user_id',
        'created_at',
        'updated_at',
        'empresa_id',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('cliente_parametros.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    } 

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function nomina(){
        return $this->hasOne(Cobro::class, "id", "cobro_id");
    }

    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }

    public function empresa(){
        return $this->hasOne(Empresa::class, 'id', 'empresa_id');
    }    
}
