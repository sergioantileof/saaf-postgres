<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class BitacoraAlerta extends Model
{
    use HasFactory;

    protected $table = 'bitacora_alertas';

    protected $fillable = [
        'accion',
        'fecha',
        'rut',
        'celular',
        'email',
        'parametro1',
        'parametro2',
        'texto',
        'deuda_id',
        'user_id',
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
                $builder->where('bitacora_alertas.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }

    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function deuda(){
        return $this->hasOne(Deuda::class, "id", "deuda_id");
    }

    public function empresa(){
        return $this->hasMany(Empresa::class, 'id', 'empresa_id');
    }
        
    public static function createBitacoraAlerta(array $matriz)
    {
        $bitacoraAlerta = BitacoraAlerta::create($matriz);
        return $bitacoraAlerta->id;

    }

    public static function updateBitacoraAlerta(int $idAlerta, array $matriz)
    {
        $bitacoraAlerta = BitacoraAlerta::where("id", "=", $idAlerta)->update($matriz);
        return $bitacoraAlerta;

    }
    

}
