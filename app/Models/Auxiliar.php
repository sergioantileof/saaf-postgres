<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Auxiliar extends Model
{
    use HasFactory;

    protected $table = 'auxiliares';

    protected $fillable = [
    	'id',
        'grupo',
        'titulo',
    	'key',
    	'valor_1',
        'valor_2',
        'valor_3',
    	'valor_4',
        'auxiliaresable_id',
        'auxiliaresable_type',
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
                $builder->where('auxiliares.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }

    public function estado()
    {
        return $this->hasOne(Estado::class, "id", "estado_id");
    }
    
    public function empresa(){
        return $this->hasMany(Empresa::class, 'id', 'empresa_id');
    }    

}
