<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Suscripcion extends Model
{
    use HasFactory;

    protected $table = 'suscripciones'; 

    protected $fillable = [
        'cliente_medio_pago_id',
        'email_user',
        'proveedor',
        'codigo_autorizacion',
        'tipo_tarjeta',
        'numero_tarjeta',
        'codigo_respuesta',
        'usuario',
        'usuario_proveedor',
        'token',
        'user_id',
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
                $builder->where('suscripciones.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }

    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }

    public function medio_pago(){
        return $this->hasOne(MedioPago::class, "id", "medio_pago_id");
    }

    public function nomina(){
        return $this->hasOne(Cobro::class, "id", "cobro_id");
    }

    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function clienteMedioPago(){
        return $this->belongsTo(ClienteMedioPago::class, "id", "cliente_medio_pago_id");
    }    

}
