<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ProcesoUser extends Model
{
    use HasFactory;

    protected $table = 'proceso_users';

    protected $fillable = [
        'proceso_id',
        'email_bandeja_id',
        'user_id',
        'procesousersable_id',
        'procesousersable_type',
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
                $builder->where('proceso_users.empresa_id', '=', $empresaId);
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

    public function proceso(){
        return $this->hasOne(Proceso::class, "id", "proceso_id");
    }
    
    public function email_bandeja(){
        return $this->hasOne(EmailBandeja::class, "id", "email_bandeja_id");
    }    

    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }

    public function procesousersable()
    {
        return $this->morphTo();
    }
        
}
