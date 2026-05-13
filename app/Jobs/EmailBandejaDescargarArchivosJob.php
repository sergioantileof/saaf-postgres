<?php

namespace App\Jobs;

use App\Class\DiscoAlmacenamiento;
use App\Events\Requerimiento\NuevoRequerimientoEvent;
use App\Models\Disco;
use App\Models\EmailArchivo;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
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

    public function __construct(string $mensajeId, int $empresaId, int $cobroId, string $discoRuta, int $idEmail, int $idDiscoDescarga, string $usuario, string $token)
    {

        $this->mensajeId = $mensajeId;
        $this->empresaId = $empresaId;
        $this->cobroId = $cobroId;
        $this->discoRuta = $discoRuta;
        $this->idEmail = $idEmail;
        $this->idDiscoDescarga = $idDiscoDescarga;
        $this->usuario = $usuario;
        $this->token = $token;


    }

    public function handle(): void
    {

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

            if( in_array(strtolower($extension), $matrizExtensiones) )
            {

                    $diskPublic->put($directorio.$nombreArchivo, base64_decode($contentBytes));
                    //$est = $disk->put($discoRuta.$nombreArchivo, $diskPublic->get($directorio.$nombreArchivo), 'public');
                    $est = $disk->put($directorio.$nombreArchivo, base64_decode($contentBytes), 'public');                    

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
                }
        }    


        NuevoRequerimientoEvent::dispatch();

    }
}
