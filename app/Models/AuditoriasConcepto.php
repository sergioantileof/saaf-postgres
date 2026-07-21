<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AuditoriasConcepto extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'tipo_valor',
        'valores',
        'valor_default',
        'obligatorio',
        'auditoria_id',
        'estado_id',
        'cobro_id',
        'user_id',
        'created_at',
        'updated_at'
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

    protected function nameObligatorio(): Attribute
    {
        return Attribute::make(
            get: fn() => ($this->obligatorio == '1') ? 'No' : 'Si'
        );
    }
}
