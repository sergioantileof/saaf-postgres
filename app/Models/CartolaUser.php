<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class CartolaUser extends Model
{
    use HasFactory;

    protected $table = 'cartola_users';

    protected $fillable = [
        'metodo',
        'cartola_id',
        'user_id',
        'empresa_id',
        'created_at',
        'updated_at'
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('cartola_users.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }

    //Relación uno a uno
    public function user(){
        return $this->hasOne(User::class, 'id', 'user_id');
    }

    public function empresa(){
        return $this->hasOne(Empresa::class, 'id', 'empresa_id');
    }

    public function cartola(){
        return $this->hasOne(Cartola::class, 'id', 'cartola_id');
    }

}
