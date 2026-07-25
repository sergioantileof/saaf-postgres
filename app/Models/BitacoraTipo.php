<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class BitacoraTipo extends Model
{
    use HasFactory;

    protected $table = 'bitacora_tipos';

    public $timestamps = false;

    protected $listeners = [
        'actualizaTable' => 'mount'
    ];
    
    protected $fillable = [
            'clasificacion',
            'descripcion',
            'modulo',
            'estado_id',
            'cobro_id',
            'empresa_id'
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('bitacora_tipos.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }
        
    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function cobro(){
        return $this->hasOne(Cobro::class, "id", "cobro_id");
    }

    public function empresa(){
        return $this->hasMany(Empresa::class, 'id', 'empresa_id');
    }
    
}
