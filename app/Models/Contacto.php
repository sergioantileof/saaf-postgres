<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Contacto extends Model
{
    use HasFactory;

    protected $table = 'contactos';

    protected $fillable = [
        'valor',
        'codigo',
        'nombre',
        'destino',
        'tipo',
        'comuna',
        'ciudad',
        'observacion',
        'nuevo',
        'estado_id',
        'cliente_id',
        'cobro_id',
        'empresa_id',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('contactos.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }
        
    // uno a muchos intervo
    public function cliente() {
        return $this->hasOne(Cliente::class, "id", "cliente_id");
    }

    public function estado() {
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function empresa() {
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }
        
    public static function createContacto($codigo, $nombre, $valor, $destino, $tipo, $clienteId, $estadoId, $empresaId, $cobroId, $observacion = NULL, $nuevo = '1')
    {
        $id = 0;
        $existeContacto = Contacto::where("codigo", "=", $codigo)->where("valor", "=", $valor)->where("tipo", "=", $tipo)->where("cliente_id", "=", $clienteId)->first();

        if(empty($existeContacto))
        {
            $contacto = Contacto::create([
                    'codigo' => $codigo,
                    'nombre' => strtolower($nombre),
                    'valor' => strtolower($valor),
                    'destino' => $destino,
                    'tipo' => $tipo,
                    'observacion' => $observacion,
                    'nuevo' => $nuevo,
                    'estado_id' => $estadoId,
                    'cliente_id' => $clienteId,
                    'empresa_id' => $empresaId,
                    'cobro_id' => $cobroId,
                    'created_at' => now(),
                    'updated_at' => now()
            ]);

            $id = $contacto->id;
        }else{
            $id = $existeContacto->id;
        }

        return $id;
    }

    public static function updateContactoEmail($valor, $estadoId, $observacion)
    {

        $contactos = Contacto::where("tipo", "=", "email")->where("valor", "=", $valor)->get();

        foreach($contactos as $contacto)
        {
            $id = $contacto->id;
            Contacto::where("id", "=", $id)->update(['observacion' => $observacion, 'estado_id' => $estadoId, 'updated_at' => now()]);

        }
           
        return true;
    }
}
