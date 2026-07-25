<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class UserCodigo extends Model
{
    use HasFactory;

    protected $table = 'user_codigos';

    protected $fillable = [
        'rut',
        'codigo',
        'user_acceso_id',
        'user_id',
        'empresa_id',
        'cobro_id',
        'estado_id',
        'created_at',
        'updated_at'
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('user_codigos.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }

    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }

    public function cobro(){
        return $this->hasOne(Cobro::class, "id", "cobro_id");
    }

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    //public function user(){
    //    return $this->hasOne(User::class, "id", "user_id");
    //}

    //Relación uno a muchos
    public function codigos(){
        return $this->hasMany(UserCodigo::class, "id", "user_acceso_id");
    }

    public function user(){
        return $this->belongsTo(User::class, "id", "user_id");
    }

    public static function userCodigoCreate(?int $rut, string $codigo, int $userAccesoId, int $user_id, int $empresa_id, int $nominaId, int $estadoId)
    {

        $uc = UserCodigo::create([
            'rut' => $rut,
            'codigo' => $codigo,
            'user_acceso_id' => $userAccesoId,
            'user_id' => $user_id,
            'empresa_id' => $empresa_id,
            'cobro_id' => $nominaId,
            'estado_id' => $estadoId,
            'created_at' => NOW(),
            'updated_at' => NOW()
        ]);

        return $uc->id; 
    }

    public static function userCodigoUpdate(int $idCodigo, int $estadoId)
    {

        $update['estado_id'] = $estadoId;
        $update['updated_at'] = NOW();

        $est = UserCodigo::where("id", "=", $idCodigo)->update($update);

        return $est; 
    }

}
