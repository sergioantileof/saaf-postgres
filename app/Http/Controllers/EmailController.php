<?php

namespace App\Http\Controllers;

use App\Class\DiscoAlmacenamiento;
use App\Events\Requerimiento\NuevoRequerimientoEvent;
use App\Helpers\Fechas;
use App\Helpers\MailEntrada;
use App\Helpers\ExcepcionHelpers;
use App\Models\Bitacora;
use App\Models\BitacoraTipo;
use App\Models\ConfiguracionesBandeja;
use App\Models\Disco;
use App\Models\Email;
use App\Models\EmailBandeja;
use App\Models\EmailArchivo;
use App\Models\EmailMail;
use App\Models\ProcesoUser;
use App\Models\RequerimientoSubcategoria;
use Webklex\PHPIMAP\ClientManager;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EmailController extends Controller
{
    
    public function leeEmailBandeja($fecha)
    {
        $feriados = Fechas::getFeriados();
        $EmailBandejas = EmailBandeja::all();

        foreach ($EmailBandejas as $EmailBandeja) {

            $email_bandeja_id = $EmailBandeja->id;
            $servidor = $EmailBandeja->servidor;
            $bandeja = $EmailBandeja->bandeja;
            $usuario = $EmailBandeja->usuario;
            $password = $EmailBandeja->password;
            $sla_tipo = $EmailBandeja->sla_tipo;
            $sla_valor = $EmailBandeja->sla_valor;
            $cobro_id = $EmailBandeja->cobro_id;
            $empresa_id = $EmailBandeja->empresa_id;

            $imap = new MailEntrada($servidor, $usuario, $password);
            $emails = $imap->getMensajesDesedeFecha($bandeja, $fecha);
            
            if( !empty($emails) )
            {
                foreach($emails as $index)
                {
                    $header1 = $imap->email($index);
                    $header = $imap->header($index);
                    $body = $imap->message($index, "1.2");
                    $estructura = $imap->mensajeEstructura($index);

                    //$subject = $header->subject;
                    $subject = Str::limit(\App\Support\Rfc2047::decode($header->subject ?? ''), 255, NULL); 
                    $in_reply_to = NULL;

                    if(isset($header->in_reply_to))
                    {
                        $in_reply_to = $header->in_reply_to; 
                    }

                    $message_id = $header->message_id;
                    $to_mailbox = $header->to[0]->mailbox;
                    $to_host = $header->to[0]->host;
                    $from_mailbox = $header->from[0]->mailbox;
                    $from_host = $header->from[0]->host;
                    $udate = $header->udate;
                    $msgno = $header->Msgno;
                    $size = $header1[0]->size;
                    $answered = $header1[0]->answered;//1 = respondido
                    $seen = $header1[0]->seen;//1 = leído
                    $adjuntos = NULL;
            
                    if( !empty($estructura->ifdisposition) == 1 )
                    {
                        for($i = 1 ; $i < count($estructura->parts) ; $i++)
                        {
                            $tipo_archivo = $estructura->parts[$i]->disposition;
                            $nombre_archivo = $estructura->parts[$i]->description;
                            $codificacion_archivo = $estructura->parts[$i]->encoding;
                            $adjuntos .= $nombre_archivo.", ";
                        }
                    }
                    if(empty($body))
                    {
                        $body = $imap->message($index, "1");
                    }

                    if(($in_reply_to) && ($bandeja == 'INBOX.Sent'))
                    {
                        $email = Email::where("emails.mensaje_id", "like", '%'.$in_reply_to.'%')
                                                        ->whereNull("emails.respondido_fecha")
                                                        ->first();

                        if( !empty($email) )
                        {

                            $fecha_fin = date("Y-m-d H:i:s", $udate);
                            if($sla_tipo == 'días')
                            {
                                $sla = Fechas::getDiasHabiles($email->fecha, $fecha_fin, $feriados);
                            }elseif($sla_tipo == 'horas'){
                                $sla = Fechas::getHorasHabiles($email->fecha, $fecha_fin, $feriados);
                            }
                            $sla_estado = ($sla <= $sla_valor) ? 'cumple' : 'no cumple';
                            
                            Email::where("emails.id", $email->id)->update([
                                'leido' => 1,
                                'respondido' => 1,
                                'respondido_fecha' => $fecha_fin,
                                'respondido_mensaje_id' => $message_id,
                                'respondido_cuerpo' => $body,
                                'sla' => $sla,
                                'sla_estado' => $sla_estado,
                                'updated_at' => now(),
                            ]);
                        }

                    }

                    $email = Email::where("emails.mensaje_id", "=", $message_id)->where("emails.email_bandeja_id", "=", $email_bandeja_id)->first();

                    if( empty($email) )
                    {
                        Email::create([
                            'email' => $usuario,
                            'email_bandeja_id' => $email_bandeja_id,
                            'mensaje_id' => $message_id, 
                            'asunto' => $subject,
                            'to' => $to_mailbox.'@'.$to_host,
                            'to_usuario' => $to_mailbox,
                            'to_host' => $to_host,
                            'from' => $from_mailbox.'@'.$from_host,
                            'from_usuario' => $from_mailbox,
                            'from_host' => $from_host,
                            'cuerpo' => $body,
                            'fecha' => date("Y-m-d H:i:s", $udate),
                            'uid' => $msgno,
                            'size' => $size,
                            'leido' => $seen,
                            'respondido' => $answered,
                            'respondido_fecha' => NULL,
                            'respondido_mensaje_id' => NULL,
                            'respondido_cuerpo' => NULL,
                            'adjuntos' => $adjuntos,
                            'empresa_id' => $empresa_id, 
                            'cobro_id' => $cobro_id, 
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                    
                }
            }//FIN: if( !empty($emails) )
    
        }//FIN: foreach ($EmailBandejas as $EmailBandeja)

    }

    public function leerBandejasIMAP($fechaProceso)
    {

        ini_set('max_execution_time', 360);
        ini_set('memory_limit', '2024M');

        try {

            /*
            $discoId = 1;
            $disco = Disco::find($discoId);

            if( $disco->driver == 'sftp'){
    
                $disk = Storage::build([
                    'driver' => $disco->driver,
                    'host' => $disco->url,
                    'username' => $disco->nombre,
                    'password' => $disco->clave,
                    'port' => 9222,
                    'root' => '',
                    'timeout' => 30,
                ]);
    
            }elseif( $disco->driver == 's3'){
    
                $disk = Storage::build([
                    'driver' => $disco->driver,
                    'key' => $disco->key,
                    'secret' => $disco->clave,
                    'region' => $disco->region,
                    'bucket' => $disco->nombre,
                    'url' => $disco->url
                ]);
    
            }

            $directorios = $disk->files($disco->ruta);
            */

            $frases = [];
            $subcategorias = RequerimientoSubcategoria::all();
        
            foreach($subcategorias as $subcategoria)
            {
                $palabras = $subcategoria->palabras_claves;
                $idSub = $subcategoria->id;
                $idCat = $subcategoria->requerimiento_categoria_id;
        
                if(!empty($palabras))
                {
                    $dividirPalabras = explode(',', $palabras);
                    foreach($dividirPalabras as $dividirPalabra)
                    {
                        $frases[strtolower($dividirPalabra)]['key'] = strtolower($dividirPalabra);
                        $frases[strtolower($dividirPalabra)]['idSub'] = $idSub;
                        $frases[strtolower($dividirPalabra)]['idCat'] = $idCat;
                    }
                }
            }

            //Obtengo los feriados guardados en la base de datos
            $feriados = Fechas::getFeriados();
            $fechaFiltro = $fechaProceso;
            $rutaDescarga = public_path().'/archivos/emails/';
            $matrizExtensiones = ["xlsx", "xls", "csv", "pdf", "gif", "jpg", "jpeg", "tiff", "png", "txt", "doc", "docx"];
            $defaultEstadoId = 4;//Pendiente
            $default_user_id = 1;
            $matrizUsers = [];

            $bandejas = EmailBandeja::where("email_bandejas.estado_id", "=", 1)->get();

            foreach($bandejas as $bandeja)
            {
                $sla_tipo = $bandeja->sla_tipo;
                $sla_valor = $bandeja->sla_valor;
                $usuario = $bandeja->usuario;
                $bandeja_id = $bandeja->id;
            
                $cliente = new ClientManager();
                $client = $cliente->make([
                    'host'          => $bandeja->servidor,
                    'port'          => $bandeja->puerto,
                    'encryption'    => $bandeja->encriptacion,
                    'validate_cert' => true,
                    'username'      => $bandeja->usuario,
                    'password'      => $bandeja->password,
                    'protocol'      => $bandeja->protocolo
                ]);
            
                $client->connect();
                $folder = $client->getFolder($bandeja->bandeja);
                $messages = $folder->query()->since("$fechaFiltro")->get();
                //$messages = $folder->query()->text('Your single-use code')->get();
                //$messages->leaveUnread();

                //código 1 = requerimientos
                $procesoUsers = ProcesoUser::where("proceso_id", "=", 1)->where("estado_id", "=", 1)->get();

                if($procesoUsers->count() > 0)
                {
                    foreach($procesoUsers as $procesoUser)
                    {
                        array_push($matrizUsers, $procesoUser->user_id);
                    }
                }else{
                    array_push($matrizUsers, $default_user_id);
                }
                
                foreach($messages as $message){
            
                    $header = $message->getAttributes();
                    $attachments = $message->getAttachments();

                        $id_rand = array_rand($matrizUsers);
                        $userId = $matrizUsers[$id_rand];
                        $msgn = $header['msgn'];
                        $mensajeId = ( isset($header['message_id']) ) ? $header['message_id'] : NULL; 
                        //$asunto = $message->getSubject();
                        $asunto  = Str::limit(\App\Support\Rfc2047::decode($message->getSubject() ?? ''), 255, NULL); 
                        $cuerpoHTML = $message->getHTMLBody();
                        $cuerpoTEXT = $message->getTEXTBody(); 
                        if(!empty($cuerpoHTML))
                        {
                            $cuerpo = $cuerpoHTML;
                        }else{
                            $cuerpo = $cuerpoTEXT;
                        }
                        $fecha = \Carbon\Carbon::parse($header['date'])->setTimezone('America/Santiago')->toDateTimeString();
                        $uid = $header['uid'];
                        $size = NULL;
                        $leido = 0;
                        $empresaId = $bandeja->empresa_id;
                        $cobroId = $bandeja->cobro_id;
                        $respuesta_a = ( isset($header['in_reply_to']) ) ? str_replace(array("<", ">"), array("", ""), $header['in_reply_to']) : NULL;
                        $estadoId = ($respuesta_a) ? 20 : $defaultEstadoId;//20 respondido

                        $existeEmail = Email::where("emails.mensaje_id", "=", $mensajeId)->where("emails.email_bandeja_id", "=", $bandeja_id)->first();

                        if( empty($existeEmail) )
                        {

                            $idEmail = Email::createEmailHeader($usuario, $bandeja_id, $mensajeId, $asunto, $cuerpo, $fecha, $uid, $size, $leido, $empresaId, $cobroId, $userId, $msgn, $estadoId);
                            
                            //INICIO Generar registro de bitácora
                            $bitacoraTipo = BitacoraTipo::where("clasificacion", "=", "requerimiento-nuevo")->where("cobro_id", "=", $cobroId)->first();
                            $datoBitacora = [
                                'bitacora_tipo_id' => $bitacoraTipo->id,
                                'categoria' => $bitacoraTipo->descripcion,
                                'fecha' => $fecha,
                                'glosa' => $asunto . " ID Requerimiento: " . $idEmail,
                                'parametro1' => $idEmail,
                                'parametro2' => $respuesta_a,
                                'parametro3' => $uid,
                                'parametro4' => NULL,
                                'rut' => NULL,
                                'texto' => $asunto . " ID Requerimiento: " . $idEmail,
                                'clasificacion' => 'email',
                                'modulo' =>'requerimiento',
                                'modulo_id' => $idEmail,
                                'modulo_type' => 'App\Models\Emails',
                                'cobro_id' => $cobroId,
                                'empresa_id' => '1'
                            ];
                            Bitacora::createBitacora($datoBitacora);
                            //FIN Generar registro de bitácora

                            //Se realiza iteración de la matriz de palabras claves en búsqueda de coincidencias en Asunto y Cuerpo
                            foreach ($frases as $key => $valor)
                            {
                                $coincidenciaSubcategoriaAsunto = str_contains(strtolower($asunto), $key);
                                $coincidenciaSubcategoriaCuerpo = str_contains(strtolower($cuerpoHTML), $key);
                                
                                if(($coincidenciaSubcategoriaAsunto > 0) || ($coincidenciaSubcategoriaCuerpo > 0))
                                {
                                    $subcategoriaId = $valor['idSub'];
                                    Email::updateSubcategoria($subcategoriaId, $idEmail);
                                }
                            }

                            //Update de respuesta
                            if( ($respuesta_a) )
                            {
                                Email::updateEmailHeader($sla_tipo, $sla_valor, $respuesta_a, $mensajeId, $cuerpo, $fecha, $feriados, $estadoId);
                                    //INICIO Generar registro de bitácora
                                    $bitacoraTipo = BitacoraTipo::where("clasificacion", "=", "requerimiento-respuesta")->where("cobro_id", "=", $cobroId)->first();
                                    $datoBitacora = [
                                        'bitacora_tipo_id' => $bitacoraTipo->id,
                                        'categoria' => $bitacoraTipo->descripcion,
                                        'fecha' => $fecha,
                                        'glosa' => $asunto . " ID Requerimiento: " . $idEmail,
                                        'parametro1' => $idEmail,
                                        'parametro2' => $respuesta_a,
                                        'parametro3' => $uid,
                                        'parametro4' => NULL,
                                        'rut' => NULL,
                                        'texto' => $asunto . " ID Requerimiento: " . $idEmail,
                                        'clasificacion' => 'email',
                                        'modulo' =>'requerimiento',
                                        'modulo_id' => $idEmail,
                                        'modulo_type' => 'App\Models\Emails',
                                        'cobro_id' => $cobroId,
                                        'empresa_id' => '1'
                                    ];
                                    Bitacora::createBitacora($datoBitacora);
                                    //FIN Generar registro de bitácora
                    
                            }
                    
                            if( isset($header['from']) )
                            {
                                //Insertar los datos del FROM
                                for($f = 0 ; $f < $header['from']->count() ; $f++)
                                {
                                    $tipo = 'from';
                                    $nombre = $header['from'][$f]->personal;
                                    $usuario = $header['from'][$f]->mailbox;
                                    $host = $header['from'][$f]->host;
                                    $mail = $header['from'][$f]->mail;
                                    EmailMail::createEmailMail($tipo, $uid, $mensajeId, $nombre, $usuario, $host, $mail, $idEmail, $empresaId, $cobroId);
                                }

                            }
                            
                            if( isset($header['to']) )
                            {
                                //Insertar los datos del TO
                                for($t = 0 ; $t < $header['to']->count() ; $t++)
                                {
                                    $tipo = 'to';
                                    $nombre = $header['to'][$t]->personal;
                                    $usuario = $header['to'][$t]->mailbox;
                                    $host = $header['to'][$t]->host;
                                    $mail = $header['to'][$t]->mail;
                                    EmailMail::createEmailMail($tipo, $uid, $mensajeId, $nombre, $usuario, $host, $mail, $idEmail, $empresaId, $cobroId);
                                }
                            }
                    
                            if( isset($header['cc']) )
                            {
                                //Insertar los datos del CC
                                for($c = 0 ; $c < $header['cc']->count() ; $c++)
                                {
                                    $tipo = 'cc';
                                    $nombre = $header['cc'][$c]->personal;
                                    $usuario = $header['cc'][$c]->mailbox;
                                    $host = $header['cc'][$c]->host;
                                    $mail = $header['cc'][$c]->mail;
                                    EmailMail::createEmailMail($tipo, $uid, $mensajeId, $nombre, $usuario, $host, $mail, $idEmail, $empresaId, $cobroId);
                                }
                            }
                    
                            //Insertar los datos de los archivos adjuntos
                            foreach ($attachments as $attachment) {
                                $attributes = $attachment->getAttributes();
                                $name = $attributes["name"];
                                $content_type = $attributes["content_type"];
                                $size = $attributes["size"];
                                $extension = substr($name, strripos($name, ".")+1, 10);
                                //$nombreArchivo = $uid.'_'.$name;
                                $nombreArchivo = $idEmail.'_'.$name;
                    
                                    if( in_array(strtolower($extension), $matrizExtensiones) )
                                    {
                                        $attachment->save($rutaDescarga, $nombreArchivo);


                                        
                                        $ruta = $rutaDescarga;
                                        $nombre = $nombreArchivo;
                                        $extension = $extension;
                                        $type = $attributes["content_type"];
                                        $size = filesize($rutaDescarga.$nombreArchivo);
                                        EmailArchivo::createEmailArchivo($uid, $mensajeId, $ruta, $nombre, $extension, $type, $size, $idEmail, $empresaId, $cobroId);
                                    }
                            }

                        }

                }
            }

            return true;

        }catch(Exception $e) {

            $asunto = 'Lectura Bandejas Email IMAP ';
            $proceso = 'Lectura Bandejas Email IMAP';
            $fecha = date("Y-m-d H:i:s");
            $mensaje = 'Excepción: ' . $e->getMessage();
            $estado = 'Excepción';
           
            return true;
        }

    }

    public function leerBandejasIMAP2($fechaProceso)
    {

        Log::build(['driver' => 'single', 'path' => storage_path('logs/imap.log')])->info("Inicio: " . NOW());

        ini_set('max_execution_time', 180);
        ini_set('memory_limit', '5024M');

        try {

            $configs = ConfiguracionesBandeja::getAllConfiguraciones();

            $bandejas = EmailBandeja::where("email_bandejas.estado_id", "=", 1)->where("email_bandejas.tipo", "=", "email")->get();
 
            if($bandejas->count() > 0)
            {

                $diskPublic = Storage::disk('raiz');

                $frases = [];
                $subcategorias = RequerimientoSubcategoria::all();
            
                foreach($subcategorias as $subcategoria)
                {
                    $palabras = $subcategoria->palabras_claves;
                    $idSub = $subcategoria->id;
                    $idCat = $subcategoria->requerimiento_categoria_id;
            
                    if(!empty($palabras))
                    {
                        $dividirPalabras = explode(',', $palabras);
                        foreach($dividirPalabras as $dividirPalabra)
                        {
                            $frases[strtolower($dividirPalabra)]['key'] = strtolower($dividirPalabra);
                            $frases[strtolower($dividirPalabra)]['idSub'] = $idSub;
                            $frases[strtolower($dividirPalabra)]['idCat'] = $idCat;
                        }
                    }
                }

                //Obtengo los feriados guardados en la base de datos
                $feriados = Fechas::getFeriados();
                $fechaFiltro = $fechaProceso;
                $directorio = '/archivos/emails/';
                $rutaDescarga = public_path().$directorio;
                $matrizExtensiones = ["xlsx", "xls", "csv", "pdf", "gif", "jpg", "jpeg", "tiff", "png", "txt", "doc", "docx", "zip", "msg", "undefined", "ndefined"];
                $defaultEstadoId = 4;//Pendiente
                $default_user_id = 1;
                $matrizUsers = [];

                foreach($bandejas as $bandeja)
                {
                    $sla_tipo = $bandeja->sla_tipo;
                    $sla_valor = $bandeja->sla_valor;
                    $usuario = $bandeja->usuario;
                    $bandeja_id = $bandeja->id;
                    $emailFolder = $bandeja->bandeja;

                    $linksDescargas = ( isset($configs[$bandeja_id]['linksDescargas']['valor']) && !empty($configs[$bandeja_id]['linksDescargas']['valor'])) ? $configs[$bandeja_id]['linksDescargas']['valor'] : [];
                    $idDiscoDescarga = ( isset($configs[$bandeja_id]['idDiscoDescarga']['valor']) && !empty($configs[$bandeja_id]['idDiscoDescarga']['valor'])) ? $configs[$bandeja_id]['idDiscoDescarga']['valor'] : NULL;
                    $idDiscoVisualizacion = ( isset($configs[$bandeja_id]['idDiscoVisualizacion']['valor']) && !empty($configs[$bandeja_id]['idDiscoVisualizacion']['valor'])) ? $configs[$bandeja_id]['idDiscoVisualizacion']['valor'] : NULL;
                    $nombreBuzon = ( isset($configs[$bandeja_id]['nombreBuzon']['valor']) && !empty($configs[$bandeja_id]['nombreBuzon']['valor'])) ? $configs[$bandeja_id]['nombreBuzon']['valor'] : 'INBOX';   
                

                    if(empty($idDiscoDescarga))
                    {
                        Log::info("Error: no está definido el ID del disco para descarga, favor realiza la configuración");
                        return false;                        
                    }

                    $disco = Disco::where("discos.id", "=", $idDiscoDescarga)->first();

                    if(empty($disco))
                    {
                        Log::info("Error: el disco con ID $idDiscoDescarga no está definido en la tabla, favor realiza la configuración");
                        return false;                        
                    }

                    $almacenamiento = new DiscoAlmacenamiento($disco);
                    $disk = $almacenamiento->getDisco();

                    // Log::error('[IMAP] INICIO bandeja_id=' . $bandeja_id . ' usuario=' . $usuario . ' folder=' . $emailFolder . ' host=' . $bandeja->servidor . ' puerto=' . $bandeja->puerto . ' protocolo=' . $bandeja->protocolo . ' encryption=' . $bandeja->encriptacion . ' fechaFiltro=' . $fechaFiltro);
                    
                    $cliente = new ClientManager();
                    
                    $conexion = [];
                    $conexion['host']          = $bandeja->servidor;
                    $conexion['port']          = $bandeja->puerto;
                    $conexion['encryption']    = $bandeja->encriptacion;
                    $conexion['validate_cert'] = true;
                    $conexion['username']      = $bandeja->usuario;
                    $conexion['password']      = $bandeja->password;
                    $conexion['protocol']      = $bandeja->protocolo;
                    
                    $client = $cliente->make($conexion);
                    
                    // Log::error('[IMAP] Antes connect bandeja_id=' . $bandeja_id);
                    
                    $client->connect();
                    
                    // Log::error('[IMAP] Antes getFolder bandeja_id=' . $bandeja_id . ' folder=' . $emailFolder);
                    
                    $folder = $client->getFolder($emailFolder);

                    //$messages = $folder->query()->since("$fechaFiltro")->get();

                    $procesoUsers = ProcesoUser::where("proceso_id", "=", 1)->where("email_bandeja_id", "=", $bandeja_id)->where("estado_id", "=", 1)->get();

                    if($procesoUsers->count() > 0)
                    {
                        foreach($procesoUsers as $procesoUser)
                        {
                            array_push($matrizUsers, $procesoUser->user_id);
                        }
                    }else{
                        array_push($matrizUsers, $default_user_id);
                    }
                    
                    // Log::error('[IMAP] Antes chunked bandeja_id=' . $bandeja_id . ' fechaFiltro=' . $fechaFiltro);

                    //dd($folder->query()->since("$fechaFiltro")->get());

                    $folder->query()->since("$fechaFiltro")->chunked(function($messages, $chunk) use($matrizUsers, $bandeja, $defaultEstadoId, $usuario, $bandeja_id, $frases, $sla_tipo, $sla_valor, $feriados, $matrizExtensiones, $rutaDescarga, $disk, $diskPublic, $disco, $directorio, $linksDescargas)
                    {

                        // Log::error('[IMAP] En chunk bandeja_id=' . $bandeja_id . ' chunk=' . $chunk . ' total=' . (is_countable($messages) ? count($messages) : -1));

                        $messages->each(function($message) use($matrizUsers, $bandeja, $defaultEstadoId, $usuario, $bandeja_id, $frases, $sla_tipo, $sla_valor, $feriados, $matrizExtensiones, $rutaDescarga, $disk, $disco, $diskPublic, $directorio, $linksDescargas)
                        {
                            
                            // Log::error('[IMAP] Antes getAttributes bandeja_id=' . $bandeja_id);

                            $header = $message->getAttributes();
                            $uidLog = $header['uid'] ?? 'NA';
                            $msgnLog = $header['msgn'] ?? 'NA';
                            $mensajeIdLog = $header['message_id'] ?? 'NA';
                            
                            // Log::error('[IMAP] Despues getAttributes bandeja_id=' . $bandeja_id . ' uid=' . $uidLog . ' msgn=' . $msgnLog . ' mensaje_id=' . $mensajeIdLog);
                            // Log::error('[IMAP] Antes getAttachments bandeja_id=' . $bandeja_id . ' uid=' . $uidLog);

                            $attachments = $message->getAttachments();

                            $id_rand = array_rand($matrizUsers);
                            $userId = $matrizUsers[$id_rand];
                            $msgn = $header['msgn'];
                            $mensajeId = ( isset($header['message_id']) ) ? $header['message_id'] : NULL; 
                            
                            //$asunto = Str::limit($message->getSubject(), 255, NULL);
                            // Log::error('[IMAP] Antes getSubject bandeja_id=' . $bandeja_id . ' uid=' . $uidLog);

                            $asunto = Str::limit(\App\Support\Rfc2047::decode($message->getSubject() ?? ''), 255, NULL);
                            
                            // Log::error('[IMAP] Antes getHTMLBody bandeja_id=' . $bandeja_id . ' uid=' . $uidLog);
                            
                            $cuerpoHTML = $message->getHTMLBody();
                            
                            // Log::error('[IMAP] Antes getTEXTBody bandeja_id=' . $bandeja_id . ' uid=' . $uidLog);
                            
                            $cuerpoTEXT = $message->getTEXTBody();
                            if(!empty($cuerpoHTML))
                            {
                                $cuerpo = $cuerpoHTML;
                            }else{
                                $cuerpo = $cuerpoTEXT;
                            }

                            $existenLinks = 0;

                            foreach($linksDescargas as $link)
                            {
                                if(str_contains($cuerpo, $link))
                                {
                                    $existenLinks++;
                                }
                            }

                            //Nuevos atributos
                            $links = ($existenLinks === 0) ? "0" : "1";
                            $solicitudes = ($existenLinks === 0) ? 1 : $existenLinks;

                            $fecha = \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $header['date'])->addHours(-3);
                            $uid = $header['uid'];
                            $size = NULL;
                            $leido = 0;
                            $empresaId = $bandeja->empresa_id;
                            $cobroId = $bandeja->cobro_id;
                            $respuesta_a = ( isset($header['in_reply_to']) ) ? str_replace(array("<", ">"), array("", ""), $header['in_reply_to']) : NULL;
                            $estadoId = ($respuesta_a) ? 20 : $defaultEstadoId;//20 respondido

                            // Log::error('[DB] Antes existeEmail bandeja_id=' . $bandeja_id . ' uid=' . $uid . ' mensaje_id=' . $mensajeId);
                            $existeEmail = Email::where("emails.mensaje_id", "=", $mensajeId)->where("emails.email_bandeja_id", "=", $bandeja_id)->first();

                            if( empty($existeEmail) )
                            {

                                $idEmail = Email::createEmailHeader($usuario, $bandeja_id, $mensajeId, $asunto, $cuerpo, $fecha, $uid, $size, $leido, $empresaId, $cobroId, $userId, $msgn, $estadoId, $solicitudes, $links);
                                
                                //INICIO Generar registro de bitácora
                                $bitacoraTipo = BitacoraTipo::where("clasificacion", "=", "requerimiento-nuevo")->where("cobro_id", "=", $cobroId)->first();
                                $datoBitacora = [
                                    'bitacora_tipo_id' => $bitacoraTipo->id,
                                    'categoria' => $bitacoraTipo->descripcion,
                                    'fecha' => $fecha,
                                    'glosa' => Str::limit($asunto, 200, NULL) . " ID Requerimiento: " . $idEmail,
                                    'parametro1' => $idEmail,
                                    'parametro2' => $respuesta_a,
                                    'parametro3' => $uid,
                                    'parametro4' => NULL,
                                    'rut' => NULL,
                                    'texto' => $asunto . " ID Requerimiento: " . $idEmail,
                                    'clasificacion' => 'email',
                                    'modulo' =>'requerimiento',
                                    'modulo_id' => $idEmail,
                                    'modulo_type' => 'App\Models\Emails',
                                    'cobro_id' => $cobroId,
                                    'empresa_id' => '1'
                                ];
                                Bitacora::createBitacora($datoBitacora);
                                //FIN Generar registro de bitácora

                                //Se realiza iteración de la matriz de palabras claves en búsqueda de coincidencias en Asunto y Cuerpo
                                foreach ($frases as $key => $valor)
                                {
                                    $coincidenciaSubcategoriaAsunto = str_contains(strtolower($asunto), $key);
                                    $coincidenciaSubcategoriaCuerpo = str_contains(strtolower($cuerpoHTML), $key);
                                    
                                    if(($coincidenciaSubcategoriaAsunto > 0) || ($coincidenciaSubcategoriaCuerpo > 0))
                                    {
                                        $subcategoriaId = $valor['idSub'];
                                        Email::updateSubcategoria($subcategoriaId, $idEmail);
                                    }
                                }

                                //Update de respuesta
                                if( ($respuesta_a) )
                                {
                                    Email::updateEmailHeader($sla_tipo, $sla_valor, $respuesta_a, $mensajeId, $cuerpo, $fecha, $feriados, $estadoId);
                                        //INICIO Generar registro de bitácora
                                        $bitacoraTipo = BitacoraTipo::where("clasificacion", "=", "requerimiento-respuesta")->where("cobro_id", "=", $cobroId)->first();
                                        $datoBitacora = [
                                            'bitacora_tipo_id' => $bitacoraTipo->id,
                                            'categoria' => $bitacoraTipo->descripcion,
                                            'fecha' => $fecha,
                                            'glosa' => $asunto . " ID Requerimiento: " . $idEmail,
                                            'parametro1' => $idEmail,
                                            'parametro2' => $respuesta_a,
                                            'parametro3' => $uid,
                                            'parametro4' => NULL,
                                            'rut' => NULL,
                                            'texto' => $asunto . " ID Requerimiento: " . $idEmail,
                                            'clasificacion' => 'email',
                                            'modulo' =>'requerimiento',
                                            'modulo_id' => $idEmail,
                                            'modulo_type' => 'App\Models\Emails',
                                            'cobro_id' => $cobroId,
                                            'empresa_id' => '1'
                                        ];
                                        Bitacora::createBitacora($datoBitacora);
                                        //FIN Generar registro de bitácora
                        
                                }
                        
                                if( isset($header['from']) )
                                {
                                    //Insertar los datos del FROM
                                    for($f = 0 ; $f < $header['from']->count() ; $f++)
                                    {
                                        $tipo = 'from';
                                        $nombre = $header['from'][$f]->personal;
                                        $usuario = $header['from'][$f]->mailbox;
                                        $host = $header['from'][$f]->host;
                                        $mail = $header['from'][$f]->mail;
                                        EmailMail::createEmailMail($tipo, $uid, $mensajeId, $nombre, $usuario, $host, $mail, $idEmail, $empresaId, $cobroId);
                                    }

                                }
                                
                                if( isset($header['to']) )
                                {
                                    //Insertar los datos del TO
                                    for($t = 0 ; $t < $header['to']->count() ; $t++)
                                    {
                                        $tipo = 'to';
                                        $nombre = $header['to'][$t]->personal;
                                        $usuario = $header['to'][$t]->mailbox;
                                        $host = $header['to'][$t]->host;
                                        $mail = $header['to'][$t]->mail;
                                        EmailMail::createEmailMail($tipo, $uid, $mensajeId, $nombre, $usuario, $host, $mail, $idEmail, $empresaId, $cobroId);
                                    }
                                }
                        
                                if( isset($header['cc']) )
                                {
                                    //Insertar los datos del CC
                                    for($c = 0 ; $c < $header['cc']->count() ; $c++)
                                    {
                                        $tipo = 'cc';
                                        $nombre = $header['cc'][$c]->personal;
                                        $usuario = $header['cc'][$c]->mailbox;
                                        $host = $header['cc'][$c]->host;
                                        $mail = $header['cc'][$c]->mail;
                                        EmailMail::createEmailMail($tipo, $uid, $mensajeId, $nombre, $usuario, $host, $mail, $idEmail, $empresaId, $cobroId);
                                    }
                                }
                        
                                //Insertar los datos de los archivos adjuntos
                                foreach ($attachments as $attachment)
                                {
                                    $attributes = $attachment->getAttributes();
                                    $name = $attributes["name"];
                                    $content_type = $attributes["content_type"];
                                    $size = $attributes["size"];
                                    $extension = substr($name, strripos($name, ".")+1, 10);
                                    $nombreArchivo = $idEmail.'_'.\App\Support\Rfc2047::decode($name);
                        
                                        if( in_array(strtolower($extension), $matrizExtensiones) )
                                        {
                                            $attachment->save($rutaDescarga, $nombreArchivo);

                                            $est = $disk->put($disco->ruta.$nombreArchivo, $diskPublic->get($directorio.$nombreArchivo), 'public');

                                            if($est)
                                            {
                                                $ruta = $disco->ruta.$nombreArchivo;
                                                $nombre = $nombreArchivo;
                                                $extension = $extension;
                                                $type = $content_type;
                                                $size = filesize($rutaDescarga.$nombreArchivo);
                                                EmailArchivo::createEmailArchivo($uid, $mensajeId, $ruta, $nombre, $extension, $type, $size, $idEmail, $empresaId, $cobroId);
                                                //unlink($rutaDescarga.$nombreArchivo);
                                            }
                                        }
                                }


                            }
                        });

                    }, $chunk_size = 10, $start_chunk = 1);

                }

                NuevoRequerimientoEvent::dispatch();
                
                Log::build(['driver' => 'single', 'path' => storage_path('logs/imap.log')])->info("Fin: " . NOW());

                return true;
            
            }

        }catch(Exception $e)
        {
            $mensaje = ExcepcionHelpers::getExcepcion($e);
            Log::error($mensaje);
            Log::build(['driver' => 'single', 'path' => storage_path('logs/imap.log')])->info("Fin Error: " . NOW());
        }
    }
}