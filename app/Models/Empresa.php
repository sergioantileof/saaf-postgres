<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Empresa extends Model
{
    use HasFactory;

    protected $table = 'empresas';

    protected $fillable = [
        'razon_social',
        'rut',
        'dv',
        'persona',
        'email',
        'telefono',
        'giro',
        'direccion',
        'ciudad',
        'comuna',
        'estado_id',
        'created_at',
        'updated_at'
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $user = Auth::user();
            $tipoPersonaId = $user->tipo_persona_id;
            if($tipoPersonaId <> 1)
            {
                $empresaId = $user->empresa_id;
                static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                    $builder->where('empresas.id', '=', $empresaId);
                });                
            }
        }
    }
        
    //Relaciones uno a uno
    public function suscripcionMedioPago(){
        return $this->hasOne(SuscripcionesMediosPago::class, 'empresa_id', 'id')->where("estado_id", "=", "1");
    }

    //Relación uno a muchos
    public function cobros(){
        return $this->hasMany(Cobro::class);
    }

    public function user(){
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function productoPlan()
    {
        return $this->hasOneThrough(ProductosPlan::class, SuscripcionesMediosPago::class, 
            'empresa_id', //Foreign Key of SuscripcionesMediosPago table
            'id', // Foreign Key of ProductosPlan table
            'id',  // Local Key of Empresa table
            'producto_plan_id' // Local Key of SuscripcionesMediosPago table
        );
    }

    public function medioPago()
    {
        return $this->hasOneThrough(MedioPago::class, SuscripcionesMediosPago::class, 
            'empresa_id', //Foreign Key of SuscripcionesMediosPago table
            'id', // Foreign Key of MedioPago table
            'id',  // Local Key of Empresa table
            'medio_pago_id' // Local Key of SuscripcionesMediosPago table
        );

    }
    
}
