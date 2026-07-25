<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Notificacion extends Model
{
    use HasFactory;

    protected $table = 'notificacions';

    protected $fillable = [
	    'id',
	    'fecha',
	    'texto',
	    'canal',
	    'deuda_id',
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
                $builder->where('notificacions.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }

    public function deuda(){
        return $this->hasOne(Deuda::class, "id", "deuda_id");
    }
    
    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }

    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    } 


    // uno a muchos intervo
    // public function user(){
    //     return $this->belongsTo(User::class);
    // }

    // public function deuda(){
    //     return $this->belongsTo(Deuda::class);
    // }
    
}
