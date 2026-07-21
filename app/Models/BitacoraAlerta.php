<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class BitacoraAlerta extends Model
{
    use HasFactory;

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

    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function deuda(){
        return $this->hasOne(Deuda::class, "id", "deuda_id");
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
