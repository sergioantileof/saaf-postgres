<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserAcceso extends Model
{
    use HasFactory;

    protected $table = 'user_accesos';

    protected $fillable = [
        'tipo', //'póliza', 'rut', 'rut_2', 'holding', 'intermediario', 'rut_supervisor', 'rut_colaborador'
        'user_id',
        'cobro_id',
        'estado_id',
        'created_at',
        'updated_at',

    ];

    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }

    public function nomina(){
        return $this->hasOne(Cobro::class, "id", "cobro_id");
    }

    public static function userAccesoCreate(string $tipo, int $user_id, int $nominaId, int $estadoId)
    {

        $userAcceso = UserAcceso::create([
            'tipo' => $tipo,
            'user_id' => $user_id,
            'cobro_id' => $nominaId,
            'estado_id' => $estadoId,
            'created_at' => NOW(),
            'updated_at' => NOW(),
        ]);

        return $userAcceso->id;
    }

    public static function userAccesoUpdate(int $idAcceso, string $tipo, int $estadoId)
    {

        $update['tipo'] = $tipo;
        $update['estado_id'] = $estadoId;
        $update['updated_at'] = NOW();

        $est = UserAcceso::where("id", "=", $idAcceso)->update($update);

        return $est;
    }
}
