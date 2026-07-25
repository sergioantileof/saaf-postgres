<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Reporte extends Model
{
    use HasFactory;

    protected $table = 'reportes';

    protected $fillable = [
        'modulo',
        'titulo',
        'tabla',
        'campos',
        'parametro1',
       	'operador1',
        'tipo_dato1',
        'parametro2',
        'operador2',
        'tipo_dato2',
        'parametro3',
        'operador3',
        'tipo_dato3',
        'parametro4',
        'operador4',
        'tipo_dato4',
        'parametro5',
        'operador5',
        'tipo_dato5',
        'sql',
        'variables',
        'user_id',
        'cobro_id',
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
                $builder->where('reportes.empresa_id', '=', $empresaId);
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
