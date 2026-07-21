<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AuditoriasDetalle extends Model
{
    use HasFactory;

    protected $fillable = [
        'clave',
        'valor',
        'observacion',
        'sentido',
        'auditoria_concepto_id',
        'auditoria_id',
        'estado_id',
        'cobro_id',
        'user_id',
        'created_at',
        'updated_at',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {

            static::addGlobalScope('empresa', function (Builder $builder) {
                $builder->where('empresa_id', '=', Auth::user()->empresa_id);
            });

            static::creating(function (Model $model) {
                $model->empresa_id = Auth::user()->empresa_id;
            });
            
        }
    }    

    public function auditoria_concepto(){
        return $this->hasOne(Auditoria::class, "id", "auditoria_concepto_id");
    }    

    public function auditoria(){
        return $this->hasOne(Auditoria::class, "id", "auditoria_id");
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
}
