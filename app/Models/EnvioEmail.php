<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class EnvioEmail extends Model
{
    use HasFactory;

    protected $table = 'envio_emails';

    protected $fillable = [
        'categoria',
        'canal',
        'periodo',
        'email',
        'asunto',
        'fecha',
        'cuerpo',
        'parametro1',
        'parametro2',
        'parametro3',
        'parametro4',
        'emails',
        'rut',
        'mensaje_id',
        'tipo_envio',
        'evento',
        'evento_fecha',
        'evento_2',
        'evento_2_fecha',
        'proveedor',
        'modulo',
        'modulo_id',
        'modulo_type',
        'comunicacion_id',
        'comunicacion_ciclo_id',
        'user_id',
        'cobro_id',
        'empresa_id',
        'deuda_id',
        'created_at',
        'updated_at'
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('envio_emails.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }
        
    public function nomina(){
        return $this->hasOne(Cobro::class, "id", "cobro_id");
    }

    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }

    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }

    public function clienteRutEmail(){
        return $this->hasOne(Cliente::class, "rut", "rut")->where("contacto_email", "=", "1");
    }

    public function clienteRutSms(){
        return $this->hasOne(Cliente::class, "rut", "rut")->where("contacto_sms", "=", "1");
    }
    
    public function clienteRutWsp(){
        return $this->hasOne(Cliente::class, "rut", "rut")->where("contacto_wsp", "=", "1");
    } 
    
    public function deuda(){
        return $this->hasOne(Deuda::class, "id", "deuda_id");
    }    
}
