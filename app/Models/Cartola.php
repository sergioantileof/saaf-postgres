<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Cartola extends Model
{
    use HasFactory;

    protected $table = 'cartolas';

    protected $fillable = [
        'banco_id',
        'cta_cte',
        'ctacte',
        'cargo_abono',
        'frecuencia',
        'distribucion',
        'moneda',
        'ejecucion',
        'formato',
        'descripcion',
        'tolerancia_porcentaje',
        'tolerancia_pesos',
        'retroactivo',
        'estado_id',
        'user_id',
        'cobro_id',
        'user_cajero_id',
        'empresa_id',
        'created_at',
        'updated_at',
        'campo_documento',
        'campo_fecha',
        'campo_sucursal',
        'campo_glosa',
        'campo_cargo',
        'campo_abono',
        'campo_saldo',        
    ];

    //Relación uno a muchos
    public function bancos(){
        return $this->hasMany(Banco::class, 'id', 'banco_id');
    }

    public function banco(){
        return $this->hasOne(Banco::class, 'id', 'banco_id');
    }

    public function estado(){
        return $this->hasOne(Estado::class, 'id', 'estado_id');
    }

    public function user() {
        return $this->hasOne(User::class, "id", "user_id");
    }   

    public function empresa(){
        return $this->hasOne(Empresa::class, 'id', 'empresa_id');
    }    

    public function nomina(){
        return $this->hasOne(Cobro::class, "id", "cobro_id");
    }

    protected static function booted()
    {
        $user = Auth::user();
        static::addGlobalScope('filtroUsers', function($query) use ($user){
            if(!empty($user))
            {
                $userCartolas = $user->cartolas;
                if(!empty($userCartolas) && $user->tipo_persona_id != 1)
                {
                    $cartolasFiltros = [];
                    foreach ($userCartolas as $userCartola) {
                        $cartolasFiltros[] = $userCartola->cartola_id;
                    }
                    $query->whereIn('cartolas.id', $cartolasFiltros);
                }
            }
        });
        
        if(Auth::check()) {
            $empresaId = $user->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('cartolas.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }

    }
}
