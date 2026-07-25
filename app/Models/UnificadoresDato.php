<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class UnificadoresDato extends Model
{

    protected $table = 'unificadores_datos';

    protected $fillable = [
	    'fecha',
	    'ciclo',
	    'codigo',
	    'archivo',
	    'atributo_01',
	    'atributo_02',
	    'atributo_03',
	    'atributo_04',
	    'atributo_05',
	    'atributo_06',
	    'atributo_07',
	    'atributo_08',
	    'atributo_09',
	    'atributo_10',
	    'atributo_11',
	    'atributo_12',
	    'atributo_13',
	    'atributo_14',
	    'atributo_15',
	    'atributo_16',
	    'atributo_17',
	    'atributo_18',
	    'atributo_19',
	    'atributo_20',
	    'atributo_21',
	    'atributo_22',
	    'atributo_23',
	    'atributo_24',
	    'atributo_25',
	    'atributo_26',
	    'atributo_27',
	    'atributo_28',
	    'atributo_29',
	    'atributo_30',
	    'atributo_31',
	    'atributo_32',
	    'atributo_33',
	    'atributo_34',
	    'atributo_35',
	    'atributo_36',
	    'atributo_37',
	    'atributo_38',
	    'atributo_39',
	    'atributo_40',
	    'atributo_41',
	    'atributo_42',
	    'atributo_43',
	    'atributo_44',
	    'atributo_45',
	    'atributo_46',
	    'atributo_47',
	    'atributo_48',
	    'atributo_49',
	    'atributo_50',
	    'atributo_51',
	    'atributo_52',
	    'atributo_53',
	    'atributo_54',
	    'atributo_55',
	    'atributo_56',
	    'atributo_57',
	    'atributo_58',
	    'atributo_59',
	    'atributo_60',
	    'atributo_61',
	    'atributo_62',
	    'atributo_63',
	    'atributo_64',
	    'atributo_65',
	    'atributo_66',
	    'atributo_67',
	    'atributo_68',
	    'atributo_69',
	    'atributo_70',
        'empresa_id',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('unificadores_datos.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }
        
    //Relaciones uno a uno
    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }
}
