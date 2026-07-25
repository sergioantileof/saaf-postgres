<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class SuscripcionesMediosPago extends Model
{

    protected $table = 'suscripciones_medios_pagos';

    protected $fillable = [
        'periodicidad',
        'moneda',
        'monto',
        'dia_cobro',
        'fecha_inicio',
        'producto_plan_id',
        'medio_pago_id',
        'user_id',
        'empresa_id',
        'estado_id',
        'created_at',
        'updated_at',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('suscripciones_medios_pagos.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }    

    public function productoPlan(){
        return $this->hasOne(ProductosPlan::class, "id", "producto_plan_id");
    }

    public function medioPago(){
        return $this->hasOne(MedioPago::class, "id", "medio_pago_id");
    }

    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }

    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    //Relaciones de uno a muchos
    public function productosPlanesDetalles(){
        return $this->hasMany(ProductosPlanesDetalle::class, "producto_plan_id", "producto_plan_id");
    }   

    public function productosPlanesDetallesConfigurables(){
        return $this->hasMany(ProductosPlanesDetalle::class, "producto_plan_id", "producto_plan_id")->where("configurable", "=", "1");
    }       

    protected function periodicidadNombre(): Attribute
    {
        $Matriz = [1 => "mensual", 3 => "trimestral", 6 => "semestral", 12 => "anual"];

        return Attribute::make(
            get: fn() => ucwords($Matriz[$this->periodicidad])
        );
    }    
}
