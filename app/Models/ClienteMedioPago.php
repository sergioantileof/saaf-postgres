<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class ClienteMedioPago extends Model
{
    use HasFactory;

    protected $table = 'cliente_medio_pagos';

    protected $fillable = [
        'cliente_id',
        'medio_pago_id',
        'folio',
        'identificador',
        'dia_cobro',
        'moneda',
        'monto',
        'secuencia',
        'comentario',
        'pagable_id',
        'pagable_type',
        'link',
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
                $builder->where('cliente_medio_pagos.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    } 

    //Relaciomes 1 a 1
    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function medio_pago(){
        return $this->hasOne(MedioPago::class, "id", "medio_pago_id");
    }

    public function cliente(){
        return $this->hasOne(Cliente::class, "id", "cliente_id");
    }

    //Relaciomes 1 a 1 Inverso
    public function suscripcion(){
        return $this->hasOne(Suscripcion::class, "cliente_medio_pago_id", "id");
    }
    
    //Relación polimorfica
    public function pagable(): MorphTo
    {
        return $this->morphTo();
    }

    /* MÉTODOS PARA GENERAR QUERYS*/
    public static function getNuevoFolioMedioPago(int $folioInicio)
    {
        $nuevoFolio = NULL;
        $medioPago = ClienteMedioPago::select(DB::Raw("MAX(folio) as ultimoFolio"))->first();
        $nuevoFolio = ($medioPago->ultimoFolio <= $folioInicio) ? $folioInicio + 1 : $medioPago->ultimoFolio + 1;
        return $nuevoFolio;
    } 

}
