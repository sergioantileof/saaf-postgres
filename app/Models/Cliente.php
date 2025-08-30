<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombres',
        'apellidos',
        'rut',
        'dv',
        'codigo' ,
        'tipo_persona',
        'nuevos_contactos',
        'contacto_cel',
        'contacto_sms',
        'contacto_wsp',
        'contacto_email',
        'estado_id',
        'empresa_id',
        'cobro_id',
        'created_at',
        'updated_at',
    ];

    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function nomina(){
        return $this->hasOne(Cobro::class, "id", "cobro_id");
    }

    //Relación uno a muchos
    public function contactos(){
        return $this->hasMany(Contacto::class, "id", "cliente_id");
    }

    //Relación uno a muchos
    public function parametros(){
        return $this->hasMany(ClienteParametro::class, "id", "cliente_id");
    }

    public static function createCliente($nombres, $apellidos, $rut, $dv, $codigo, $tipoPersona, $estadoId, $empresaId, $cobroId, $nuevosContactos = '0')
    {
        $id = 0;
        $existeCliente = Cliente::where("rut", "=", $rut)->first();

        if(empty($existeCliente))
        {
            $cliente = Cliente::create([
                    'nombres' => strtolower($nombres),
                    'apellidos' => strtolower($apellidos),
                    'rut' => $rut,
                    'dv' => strtolower($dv),
                    'codigo' => $codigo,
                    'tipo_persona' => $tipoPersona,
                    'nuevos_contactos' => $nuevosContactos,
                    'estado_id' => $estadoId,
                    'empresa_id' => $empresaId,
                    'cobro_id' => $cobroId,
                    'created_at' => now(),
                    'updated_at' => now()
            ]);
            $id = $cliente->id;
        }else{
            $id = $existeCliente->id;
        }

        return $id;

    }
   
}
