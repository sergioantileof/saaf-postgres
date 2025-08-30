<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailMail extends Model
{
    use HasFactory;

    protected $fillable = [
        'tipo',
        'uid',
        'mensaje_id',
        'nombre',
        'usuario',
        'host',
        'mail',
        'email_id',
        'estado_id',
        'empresa_id',
        'cobro_id',
        'created_at', 
        'updated_at', 
    ];

    public static function createEmailMail($tipo, $uid, $mensajeId, $nombre, $usuario, $host, $mail, $emailId, $empresaId, $cobroId)
    {
        $nuevoId = 0;
        $estadoId = 1;//Activo
        $emailMail = EmailMail::where("email_mails.mail", "=", $mail)->where("email_mails.mensaje_id", "=", $mensajeId)->where("email_mails.uid", "=", $uid)->first();

            if( empty($emailMail) )
            {
                $nuevoMail = EmailMail::create([
                    'tipo' => $tipo,
                    'uid' => $uid,
                    'mensaje_id' => $mensajeId,
                    'nombre' => $nombre,
                    'usuario' => $usuario,
                    'host' => $host,
                    'mail' => $mail,
                    'email_id' => $emailId,
                    'estado_id' => $estadoId,
                    'empresa_id' => $empresaId,
                    'cobro_id' => $cobroId,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                $nuevoId = $nuevoMail->id;
            }elseif( !empty($emailMail) ){
            
                $nuevoId = $emailMail->id;
            
            }
            
        return $nuevoId;
    }
}
