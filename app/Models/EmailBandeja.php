<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class EmailBandeja extends Model
{
    use HasFactory;

    protected $table = 'email_bandejas';

    protected $fillable = [
        'titulo',
        'servidor',
        'puerto',
        'encriptacion',
        'protocolo',
        'bandeja',
        'usuario',
        'password',
        'smtp',
        'visible',
        'sla_tipo',
        'sla_valor',
        'label_parametro_1',
        'label_parametro_2',
        'label_parametro_3',
        'label_parametro_4',
        'label_parametro_5',
        'label_parametro_6',
        'label_parametro_7',
        'label_parametro_8',
        'cobro_id',
        'estado_id',
        'empresa_id',
    ];

    protected static function booted()
    {
        $user = Auth::user();
        static::addGlobalScope('filtroUsers', function($query) use ($user){
            if(!empty($user))
            {
                $userBandejas = $user->bandejas;
                if(!empty($userBandejas) && $user->tipo_persona_id != 1)
                {
                    $bandejaFiltros = [];
                    foreach ($userBandejas as $userBandeja) {
                        $bandejaFiltros[] = $userBandeja->bandeja_id;
                    }
                    $query->whereIn('email_bandejas.id', $bandejaFiltros);
                }
            }
        });

        if(Auth::check()) {
            $empresaId = $user->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('email_bandejas.empresa_id', '=', $empresaId);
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

    public function empresa() {
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }    

}
