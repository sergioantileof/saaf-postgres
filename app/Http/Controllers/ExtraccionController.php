<?php

namespace App\Http\Controllers;

use App\Class\DiscoAlmacenamiento;
use App\Models\AgendaProceso;
use App\Models\Cobro;
use App\Models\Disco;
use App\Models\Email;
use App\Models\EmailArchivo;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ExtraccionController extends Controller
{
    public function extraeDatosSFTP(int $cobro_id)
    {
        $fecha = date("Y-m-d");
        $fecha = "2024-10-25";
        
        $cobros = Cobro::where('id', $cobro_id)->first();

        if( $cobros->importar == 'sftp' )
        {

            $disk = Storage::build([
                'driver' => $cobros->importar,
                'host' => $cobros->disco_url,
                'username' => $cobros->disco_nombre,
                'password' => $cobros->disco_clave,
                'port' => 9222,
                'root' => '',
                'timeout' => 30,
            ]);

        }elseif( $cobros->importar == 's3' ){

            $disk = Storage::build([
                'driver' => $cobros->importar,
                'key' => $cobros->disco_key,
                'secret' => $cobros->disco_clave,
                'region' => $cobros->disco_region,
                'bucket' => $cobros->disco_nombre,
                'url' => $cobros->disco_url
            ]);

        }

        list($a1, $m1, $d1) = explode("-", $fecha);
        //$discoSftp = Storage::disk('sftp');
        $discoRaiz = Storage::disk('raiz');

        $rutaExtraccion = str_replace(array("[Y]", "[M]", "[D]"), array($a1, $m1, $d1), $cobros->disco_ruta).'/';
        $rutaAlmacenamiento = 'archivos/imagenes/cobro_'.$cobro_id.'/';

        $existeRutaExtraccion = $disk->exists($rutaExtraccion);
        $existeRutaAlmacenamiento = $discoRaiz->exists($rutaAlmacenamiento);

        if( ($existeRutaExtraccion == true) && ($existeRutaAlmacenamiento == true) )
        {

            $archivos = $disk->files($rutaExtraccion);
            
            foreach($archivos as $archivo)
            {
                $nombre = trim(str_replace($rutaExtraccion, "", $archivo));
                $discoRaiz->put($rutaAlmacenamiento.$nombre, $disk->get($archivo));

                echo $archivo . " => " .$nombre. '<br />';
            }

        }


    }

    public function extraeRequerimientosEmails(int $IdAgenda, string|null $fecha, int|null $bandejaId, string|null $matriz)
    {
        AgendaProceso::updateAgenda($IdAgenda, 16, 'Proceso iniciado');

        // $matrizExtension = ["gif", "jpg", "jpeg", "png"];

        ini_set('max_execution_time', 360);
        ini_set('memory_limit', '2024M');

        $matriz = json_decode($matriz, true);

        $fechaInicio = $matriz["fechaInicio"];
        $fechaFin = $matriz["fechaFin"];

        $contarEmails = 0;
        $discoId = 1;
        $disco = Disco::find($discoId);
        $almacenamiento = new DiscoAlmacenamiento($disco);
        $disk = $almacenamiento->getDisco();

        AgendaProceso::updateAgenda($IdAgenda, 16, 'Disco de almacenamiento seleccionado');

        $rutaOrigen = $disco->ruta;
        $ruta = 'salida/requerimientos/';
        $dirFechaName = $ruta.$fechaFin;
        $existeDirFecha = $disk->exists($dirFechaName);

        $emailsUsers = Email::with("user")
                        ->select("emails.user_id")
                        ->whereBetween("emails.fecha", [$fechaInicio . " 00:00:00", $fechaFin . " 23:59:59"])
                        ->where("emails.email_bandeja_id", "=", $bandejaId)
                        ->where("emails.origen", "=", "email")
                        ->where("emails.tipo", "=", "email")
                        ->distinct("emails.user_id")
                        ->get();

        //Si existen usuarios en el filtro de datos
        if($emailsUsers->count() > 0)
        {
            //Si no existe el directorio, se crea
            if($existeDirFecha === false)
            {
                
                $cr = $disk->makeDirectory($dirFechaName);

                if($cr)
                {
                    AgendaProceso::updateAgenda($IdAgenda, 16, 'Directorio  ' . $dirFechaName . ' creado exitosamente');                    
                }

            //Si existe se elimina y se vuelve a crear para vaciar
            }else
            {
                $el = $disk->deleteDirectory($dirFechaName);
                if($el)
                {
                    AgendaProceso::updateAgenda($IdAgenda, 16, 'Se aliminó el directorio ' . $dirFechaName . ' exitosamente');                    
                }else
                {
                    AgendaProceso::updateAgenda($IdAgenda, 16, 'No se pudo aliminar el directorio ' . $dirFechaName);
                }

                $cr = $disk->makeDirectory($dirFechaName);

                if($cr)
                {
                    AgendaProceso::updateAgenda($IdAgenda, 16, 'Directorio  ' . $dirFechaName . ' creado exitosamente');                    
                }
            }

            foreach($emailsUsers as $emailUser){


                $userId = $emailUser->user_id;
                $userName = $emailUser->user->name;
                $userLastName = $emailUser->user->lastname;
                $dirUserName = $userId.'_'.$userName.'_'.$userLastName;
                $dirUser = $dirFechaName.'/'.$dirUserName;

                AgendaProceso::updateAgenda($IdAgenda, 16, 'Procesando usuario: ' . ucwords($userName) . ' '. ucwords($userLastName));


                $emails = Email::leftJoin("requerimiento_subcategorias", "requerimiento_subcategorias.id", "=", "emails.requerimiento_subcategoria_id")
                            ->select("emails.*", "requerimiento_subcategorias.exportable")
                            ->where("emails.user_id", "=", $userId)
                            ->whereBetween("emails.fecha", [$fechaInicio . " 00:00:00", $fechaFin . " 23:59:59"])
                            ->where("emails.email_bandeja_id", "=", $bandejaId)
                            ->where("emails.origen", "=", "email")
                            ->where("emails.tipo", "=", "email")
                            ->where("emails.estado_id", "=", 4)
                            ->where("requerimiento_subcategorias.exportable", "=", '1')
                            ->get();
    
                if(!empty($emails))
                {

                    $existeDirFechaUser = $disk->exists($dirUser);

                    //Si no existe el directorio del usuario en la fecha, se crea
                    if($existeDirFechaUser === false)
                    {
                        $disk->makeDirectory($dirUser);
                    }

                    foreach($emails as $email)
                    {

                        try{

                            $exportable = $email->exportable;
                            if( $exportable === "1")
                            {

                                $idEmail = $email->id;
                                $asunto = $email->asunto;
                                $solicitudes = $email->solicitudes;
                                $dirUserIdEmail = $dirUser.'/'.$idEmail.'_'.$solicitudes;
                                
                                Log::info("Email ID: " . $idEmail);

                                $existeDirFechaUser = $disk->exists($dirUserIdEmail);

                                //Genero el PDF con el contenido del emails
                                PdfController::generarEmailPDF($idEmail, $disk, $disco);
                                //PdfController::generarEmailHTML($idEmail, $disk, $disco);

                                //Si no existe el directorio del usuario en la fecha, se crea
                                if($existeDirFechaUser === false)
                                {
                                    $disk->makeDirectory($dirUserIdEmail);
                                }

                                $archivos = EmailArchivo::where("email_id", "=", $idEmail)->get();

                                    foreach($archivos as $archivo)
                                    {
                                        $idArchivo = $archivo->id;
                                        $nombre = $archivo->nombre;
                                        // $size = $archivo->size;
                                        // $extension = $archivo->extension;

                                        $rutaGuardarArchivo = $dirUserIdEmail.'/'.$nombre;
                                        
                                        $disk->put($rutaGuardarArchivo, $disk->get($rutaOrigen.$nombre));
                                    }

                                $contarEmails++;

                            }

                        }catch(\Exception $e){
                    
                            $mensaje = $e->getMessage().PHP_EOL.$e->getLine().PHP_EOL.$e->getFile().PHP_EOL.$e->getTraceAsString();

                            Log::info("Error Email ID: " . $idEmail);
                            Log::info("Mensaje: " . $mensaje);
                            AgendaProceso::updateAgenda($IdAgenda, 17, 'Error: ' . $mensaje);

                        }

                    }
                
                }
            }

            AgendaProceso::updateAgenda($IdAgenda, 7, 'Procesando finalizado, se procesaron ' . $contarEmails . ' registros.');

        }else{

            AgendaProceso::updateAgenda($IdAgenda, 7, 'Procesando finalizado, no existen registros para procesar.');

        }
        
    }
}
