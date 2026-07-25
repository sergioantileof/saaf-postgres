<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class CobroComunicacion extends Model
{
    use HasFactory;

    protected $table = 'cobro_comunicaciones';

    protected $fillable = [
        'cobro_id',
        'template_id',
        'tipo',
        'evento',
        'secuencia',
        'tiempo',
        'observacion',
        'texto',
        'estado_id',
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
                $builder->where('cobro_comunicaciones.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }

    public function nomina(){
        return $this->hasOne(Cobro::class, "id", "cobro_id");
    }

    public function template(){
        return $this->hasOne(Template::class, "id", "template_id");
    }

    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }    

}
