<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class EmailArchivo extends Model
{

    protected $table = 'email_archivos';

    protected $fillable = [
        'uid',
        'mensaje_id',
        'ruta',
        'nombre',
        'extension',
        'type',
        'size',
        'origen',
        'enviar',
        'enviado',
        'email_id',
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
                $builder->where('email_archivos.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }

    public function email(){
        return $this->hasOne(Email::class, "id", "email_id");
    }

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }
    
    public function nomina(){
        return $this->hasOne(Cobro::class, "id", "cobro_id");
    }

    public function empresa() {
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }    
    
    public static function createEmailArchivo($uid, $mensajeId, $ruta, $nombre, $extension, $type, $size, $emailId, $empresaId, $cobroId, $origen = 'email', $enviar = '0', $enviado = '0')
    {
        $nuevoId = 0;
        $estadoId = 1;//Activo
        $archivo = EmailArchivo::where("email_archivos.nombre", "=", $nombre)->where("email_archivos.mensaje_id", "=", $mensajeId)->where("email_archivos.uid", "=", $uid)->first();

            if( empty($archivo) )
            {
                $nuevoArchivo = EmailArchivo::create([
                    'uid' => $uid,
                    'mensaje_id' => $mensajeId,
                    'ruta' => $ruta,
                    'nombre' => $nombre,
                    'extension' => $extension,
                    'type' => $type,
                    'size' => $size,
                    'origen' => $origen,
                    'enviar' => $enviar,
                    'enviado' => $enviado,
                    'email_id' => $emailId,
                    'estado_id' => $estadoId,
                    'empresa_id' => $empresaId,
                    'cobro_id' => $cobroId,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                $nuevoId = $nuevoArchivo->id;
            }elseif( !empty($archivo) ){

                $nuevoId = $archivo->id;
            
            }
            
        return $nuevoId;
    }

    public static function updateEmailArchivoEnviado($id, $enviado)
    {
        $nuevoArchivo = EmailArchivo::where("id", "=", $id)->update(['enviado' => $enviado, 'updated_at' => now()]);
        return $nuevoArchivo;
    }

    public static function updateInfoEmailArchivo($id, $matriz)
    {
        $nuevoArchivo = EmailArchivo::where("id", "=", $id)->update($matriz);
        return $nuevoArchivo;
    }
}
