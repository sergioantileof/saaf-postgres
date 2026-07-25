<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Cliente extends Model
{
    use HasFactory;

    protected $table = 'clientes';

    protected $fillable = [
        'nombres',
        'apellidos',
        'apellido_materno',
        'rut',
        'dv',
        'codigo' ,
        'tipo_persona',
        'nuevos_contactos',
        'contacto_cel',
        'contacto_sms',
        'contacto_wsp',
        'contacto_email',
        'sexo_codigo',
        'sexo',
        'fecha_nacimiento',
        'codigo_pais',
        'estado_id',
        'empresa_id',
        'cobro_id',
        'created_at',
        'updated_at',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('clientes.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }
        
    protected function contactoCelular(): Attribute
    {
        return Attribute::make(
            get: fn() => ($this->contacto_cel == '0') ? 'No' : 'Si'
        );
    }

    protected function nombreCompleto(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->nombres . ' ' . $this->apellidos . ' ' . $this->apellido_materno 
        );
    }    
    /*
    protected function contactoSms(): Attribute
    {
        return Attribute::make(
            get: fn() => ($this->contacto_sms == '0') ? 'No' : 'Si'
        );
    }

    protected function contactoWsp(): Attribute
    {
        return Attribute::make(
            get: fn() => ($this->contacto_wsp == '0') ? 'No' : 'Si'
        );
    }
    
    protected function contactoEmail(): Attribute
    {
        return Attribute::make(
            get: fn() => ($this->contacto_email == '0') ? 'No' : 'Si'
        );
    }
    */
    
    public function empresa() {
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }

    public function estado() {
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function nomina() {
        return $this->hasOne(Cobro::class, "id", "cobro_id");
    }

    //Relación uno a muchos
    public function contactos() {
        return $this->hasMany(Contacto::class, "cliente_id", "id");
    }

    //Relación uno a muchos
    public function contactosEmails() {
        return $this->hasMany(Contacto::class, "cliente_id", "id")->where("tipo", "=", "email");
    }

    public function contactosCelulares() {
        return $this->hasMany(Contacto::class, "cliente_id", "id")->where("tipo", "=", "celular");
    }

    //Relación uno a muchos
    public function parametros()
    {
        return $this->hasMany(ClienteParametro::class, "id", "cliente_id");
    }

    public static function createCliente($nombres, $paterno, $materno, $rut, $dv, $codigo, $tipoPersona, $estadoId, $empresaId, $cobroId, $nuevosContactos = '0')
    {
        $id = 0;
        $existeCliente = Cliente::where("rut", "=", $rut)->first();

        if(empty($existeCliente))
        {
            $cliente = Cliente::create([
                    'nombres' => strtolower($nombres),
                    'apellidos' => strtolower($paterno),
                    'apellido_materno' => strtolower($materno),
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
   
    public static function createClienteFull($nombres, $apellidoPaterno, $apellidoMaterno, $rut, $dv, $codigo, $tipoPersona, $estadoId, $empresaId, $cobroId, $nuevosContactos = '0', $contactoCel = '1', $contactoSms = '1', $contactoWsp = '1', $contactoEmail = '1', $sexoCodigo = NULL, $sexo = NULL, $fechaNacimiento = NULL, $codigoPais = NULL)
    {
        $id = 0;
        $existeCliente = Cliente::where("rut", "=", $rut)->first();

        if(empty($existeCliente))
        {
            $cliente = Cliente::create([
                    'nombres' => $nombres,
                    'apellidos' => $apellidoPaterno,
                    'apellido_materno' => $apellidoMaterno,
                    'rut' => $rut,
                    'dv' => $dv,
                    'codigo' => $codigo,
                    'tipo_persona' => $tipoPersona,
                    'nuevos_contactos' => $nuevosContactos,
                    'contacto_cel' => $contactoCel,
                    'contacto_sms' => $contactoSms,
                    'contacto_wsp' => $contactoWsp,
                    'contacto_email' => $contactoEmail,
                    'sexo_codigo' => $sexoCodigo,
                    'sexo' => $sexo,
                    'fecha_nacimiento' => $fechaNacimiento,
                    'codigo_pais' => $codigoPais,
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
