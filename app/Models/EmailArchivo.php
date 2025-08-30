<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailArchivo extends Model
{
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
        'updated_at'
    ];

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
