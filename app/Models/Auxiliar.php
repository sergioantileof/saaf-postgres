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

    public function estado()
    {
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

}
