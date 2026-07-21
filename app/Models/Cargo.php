<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Cargo extends Model
{
    use HasFactory;

    protected $fillable = [
	    'titulo',
        'created_at',
	    'updated_at',
        'empresa_id'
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
}
