<?php

namespace App\Jobs;

use ZipArchive;
use App\Class\DiscoAlmacenamiento;
use App\Events\Requerimiento\NuevoRequerimientoEvent;
use App\Models\Disco;
use App\Models\EmailArchivo;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class EmailBandejaDescargarArchivosJob implements ShouldQueue
{
    use Queueable;

    public string $mensajeId;
    public int $empresaId;
    public int $cobroId;
    public string $discoRuta;
    public int $idEmail; 
    public int $idDiscoDescarga; 
    public string $usuario;
    public string $token;
    public object $disk;
    public array $configuraciones;

    public function __construct(string $mensajeId, int $empresaId, int $cobroId, string $discoRuta, int $idEmail, int $idDiscoDescarga, string $usuario, string $token, array $configuraciones)
    {

        $this->mensajeId = $mensajeId;
        $this->empresaId = $empresaId;
        $this->cobroId = $cobroId;
        $this->discoRuta = $discoRuta;
        $this->idEmail = $idEmail;
        $this->idDiscoDescarga = $idDiscoDescarga;
        $this->usuario = $usuario;
        $this->token = $token;
        $this->configuraciones = $configuraciones;


    }

    public function handle(): void
    {

        $configuraciones = $this->configuraciones;

        $disco = Disco::where("discos.id", "=", $this->idDiscoDescarga)->first();
        $almacenamiento = new DiscoAlmacenamiento($disco);
        $disk = $almacenamiento->getDisco();

        $uid = 0;
        $mensajeId = $this->mensajeId;
        $empresaId = $this->empresaId;
        $cobroId = $this->cobroId;
        $discoRuta = $this->discoRuta;
        $idEmail = $this->idEmail; 
        $usuario = $this->usuario;
        $token = $this->token;
        
        $matrizExtensiones = ["xlsx", "xls", "csv", "pdf", "gif", "jpg", "jpeg", "tiff", "png", "txt", "doc", "docx", "zip", "msg", "undefined", "ndefined"];
        $directorio = '/archivos/emails/';
        $diskPublic = Storage::disk('public'); 
        $rutaDescarga = $diskPublic->path($directorio);

        $response = Http::withHeaders(['Accept' => 'application/json', 'Authorization' => 'Bearer ' . $token])->get("https://graph.microsoft.com/beta/users/$usuario/messages/$mensajeId/attachments");
        $archivos = $response->json();

        foreach($archivos['value'] as $archivo)
        {
            
            $id = $archivo["id"];// => "AAMkADZkYTAxOGE1LTQyNTEtNDU1Yi1iYzA4LWQ3MjFiMDU3MTFlZgBGAAAAAABOt_IoTdF5Rocqq1aoXrHrBwAcBpGf3xQJSLxRhp047Jk4AAAAAAEMAAAcBpGf3xQJSLxRhp047Jk4AADN-oVXAAABEgAQAECz ▶"
            $lastModifiedDateTime = $archivo["lastModifiedDateTime"];// => "2026-05-08T22:29:47Z"
            $name = $archivo["name"];// => "FORMULARIO DE INCORPORACION (CÉSAR BARRA ROA).pdf"
            $contentType = $archivo["contentType"];// => "application/pdf"
            $size = $archivo["size"];// => 1971628
            $isInline = $archivo["isInline"];// => false
            $contentId = $archivo["contentId"];// => "F3185A9B5D36F14E992DF2A521B86743@LAMP152.PROD.OUTLOOK.COM"
            $contentLocation = $archivo["contentLocation"];// => null
            $contentBytes = $archivo["contentBytes"];//

            $extension = substr($name, strripos($name, ".")+1, 10);
            $nombreArchivo = $idEmail.'_'.\App\Support\Rfc2047::decode($name);

            // if( in_array(strtolower($extension), $matrizExtensiones) )
            // {

            //         $diskPublic->put($directorio.$nombreArchivo, base64_decode($contentBytes));
            //         //$est = $disk->put($discoRuta.$nombreArchivo, $diskPublic->get($directorio.$nombreArchivo), 'public');
            //         $est = $disk->put($directorio.$nombreArchivo, base64_decode($contentBytes), 'public');                    

            //         if($est)
            //         {
            //             $ruta = $discoRuta.$nombreArchivo;
            //             $nombre = $nombreArchivo;
            //             $extension = $extension;
            //             $type = $contentType;
            //             $size = filesize($rutaDescarga.$nombreArchivo);
            //             EmailArchivo::createEmailArchivo($uid, $mensajeId, $ruta, $nombre, $extension, $type, $size, $idEmail, $empresaId, $cobroId);
            //             $diskPublic->delete($rutaDescarga.$nombreArchivo);
            //         }
            // }

            if( in_array(strtolower($extension), $matrizExtensiones) )
            {

                //$diskPublic->put($directorio.$nombreArchivo, base64_decode($contentBytes));
                $est = $disk->put($directorio.$nombreArchivo, base64_decode($contentBytes), 'public'); 

                if($extension === 'zip')
                {

                    $est = $disk->put($disco->ruta.$nombreArchivo, $diskPublic->get($directorio.$nombreArchivo), 'public');

                    if($est)
                    {
                        $ruta = $discoRuta.$nombreArchivo;
                        $nombre = $nombreArchivo;
                        $extension = $extension;
                        $type = $contentType;
                        $size = filesize($rutaDescarga.$nombreArchivo);
                        EmailArchivo::createEmailArchivo($uid, $mensajeId, $ruta, $nombre, $extension, $type, $size, $idEmail, $empresaId, $cobroId);
                        $diskPublic->delete($rutaDescarga.$nombreArchivo);
                    }

                    $rutaDestino = storage_path('app/public/');
                    $rutaDirZip = $rutaDestino . "zip/";

                    //verifica que exista la carpeta "zip"
                    $existeDirZip = is_dir($rutaDirZip);
                    
                    if(!$existeDirZip)
                    {
                        mkdir($rutaDirZip, 0777, true);
                    }

                    $zip = new ZipArchive;
                    $rutaZip = $diskPublic->path($directorio.$nombreArchivo);

                    if ($zip->open($rutaZip) === TRUE)
                    {

                        $rutaExtraccion = $rutaDirZip.pathinfo($rutaZip, PATHINFO_FILENAME);
                        $existeDirExtraccion = is_dir($rutaExtraccion);

                        if(!$existeDirExtraccion)
                        {
                            mkdir($rutaExtraccion, 0777, true);
                        }

                        // Extraer el contenido
                        $archivos = $zip->extractTo($rutaExtraccion);

                        $zip->close();       

                        $archivosZips = scandir($rutaExtraccion);

                        foreach($archivosZips as $archivoZip)
                        {
                            
                            $existeFileZip = file_exists($rutaExtraccion."/".$archivoZip);
                            $esFileZip = is_file($rutaExtraccion."/".$archivoZip);
                            $nombreArchivo = $idEmail.'_'.\App\Support\Rfc2047::decode(basename($rutaExtraccion."/".$archivoZip));

                            if($existeFileZip && $esFileZip)
                            {
                                
                                $est = $disk->put($disco->ruta.$nombreArchivo, file_get_contents($rutaExtraccion."/".$archivoZip), 'public');

                                if($est)
                                {
                                    $ruta = $disco->ruta.$nombreArchivo;
                                    $nombre = $nombreArchivo;
                                    $extension = substr($nombre, strripos($nombre, ".")+1, 10);
                                    $type = $contentType;
                                    $size = filesize($rutaExtraccion."/".$archivoZip);
                                    EmailArchivo::createEmailArchivo($uid, $mensajeId, $ruta, $nombre, $extension, $type, $size, $idEmail, $empresaId, $cobroId);
                                    //unlink($rutaExtraccion."/".$archivoZip);
                                }

                                if($configuraciones['cartolaBancaria'] === true)
                                {
                                    if(strtolower($configuraciones['extensionArchivoProcesar']) === strtolower($extension))
                                    {
                                        Log::info("Ejecutar Job de importación desde API Bandejas");

                                        $cartolaBancaria = $configuraciones['cartolaBancaria'];
                                        $filaNroCuenta = $configuraciones['filaNroCuenta'];
                                        $columnaNroCuenta = $configuraciones['columnaNroCuenta'];
                                        $filaNroLecturaDatos = $configuraciones['filaNroLecturaDatos'];
                                        $columnaNroLecturaDatos = $configuraciones['columnaNroLecturaDatos'];
                                        $eliminarDecimal = $configuraciones['eliminarDecimal'];
                                        $extensionArchivoProcesar = $configuraciones['extensionArchivoProcesar'];
                                        $archivoContenedorCartola = $rutaExtraccion."/".$archivoZip; //$disco->ruta.$nombreArchivo;

                                        CartolaBancariaRequerimiento::dispatch($cartolaBancaria, $filaNroCuenta, $columnaNroCuenta, $filaNroLecturaDatos, $columnaNroLecturaDatos, $eliminarDecimal, $extensionArchivoProcesar, $archivoContenedorCartola);
                                    }
                                }

                            }
                        }

                    }
                    
                    if(isset($fileZipDelete) && file_exists($fileZipDelete))
                    {
                        unlink($fileZipDelete);                                                
                    }

                }else
                {

                        $est = $disk->put($disco->ruta.$nombreArchivo, $diskPublic->get($directorio.$nombreArchivo), 'public');

                        if($est)
                        {
                            $ruta = $disco->ruta.$nombreArchivo;
                            $nombre = $nombreArchivo;
                            $extension = $extension;
                            $type = $contentType;
                            $size = filesize($rutaDescarga.$nombreArchivo);
                            EmailArchivo::createEmailArchivo($uid, $mensajeId, $ruta, $nombre, $extension, $type, $size, $idEmail, $empresaId, $cobroId);
                            unlink($rutaDescarga.$nombreArchivo);
                        }
                }
        
            }

        }    

        NuevoRequerimientoEvent::dispatch();

    }
}
