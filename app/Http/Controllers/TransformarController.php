<?php

namespace App\Http\Controllers;

use App\Models\Cobro;
use App\Models\Deuda;
use App\Models\Subnomina;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use \ConvertApi\ConvertApi;
use Exception;

class TransformarController extends Controller
{
    public function almacenarDatosSFTP($cobro_id)
    {
        $fecha = date("Y-m-d");
        $fecha = "2024-10-25";

        $archivoDAT = "INDEX.DAT";//175058,175058.tif,1,1
        $contenidoDAT = NULL;

        $subnomina = Subnomina::where('periodo', "=", $fecha)->where('cobro_id', "=", $cobro_id)->first();
        $cobro = Cobro::find($cobro_id);
        $detalles = Deuda::where('subnomina_id', "=", $subnomina->id)->where('cobro_id', "=", $cobro_id)->get();


        if( $cobro->importar == 'sftp' )
        {

            $disk = Storage::build([
                'driver' => $cobro->importar,
                'host' => $cobro->disco_url,
                'username' => $cobro->disco_nombre,
                'password' => $cobro->disco_clave,
                'port' => 9222,
                'root' => '',
                'timeout' => 30,
            ]);

        }elseif( $cobro->importar == 's3' ){

            $disk = Storage::build([
                'driver' => $cobro->importar,
                'key' => $cobro->disco_key,
                'secret' => $cobro->disco_clave,
                'region' => $cobro->disco_region,
                'bucket' => $cobro->disco_nombre,
                'url' => $cobro->disco_url
            ]);

        }

        list($a1, $m1, $d1) = explode("-", $fecha);
        $discoRaiz = Storage::disk('raiz');

        $rutaExtraccion = 'archivos/imagenes/cobro_'.$cobro_id.'/';
        $rutaAlmacenamiento  = str_replace(array("[Y]", "[M]", "[D]", "entrada"), array($a1, $m1, $d1, "salida"), $cobro->disco_ruta).'/';

        $existeRutaExtraccion = $discoRaiz->exists($rutaExtraccion);
        $existeRutaAlmacenamiento = $disk->exists($rutaAlmacenamiento);

        if( ($existeRutaAlmacenamiento == false) )
        {
            $disk->makeDirectory($rutaAlmacenamiento);
        }

        $existeRutaAlmacenamiento = $disk->exists($rutaAlmacenamiento);

        if( ($existeRutaExtraccion == true) && ($existeRutaAlmacenamiento == true) )
        {
            
            foreach($detalles as $detalle)
            {

                $id = $detalle->id;
                $rut = $detalle->rut;
                $folio_documento = $detalle->folio_documento;
                $rutaRut = $rutaAlmacenamiento.$rut;
                $existeRutaAlmacenamientoRut = $disk->exists($rutaRut);
                $imagen_1 = trim($detalle->imagen_1);
                $imagen_2 = trim($detalle->imagen_2);
                $imagen_3 = trim($detalle->imagen_3);
                $imagen_4 = trim($detalle->imagen_4);
                $existeImagen_1 = $discoRaiz->exists($rutaExtraccion.$imagen_1.'.jpg');
                $existeImagen_2 = $discoRaiz->exists($rutaExtraccion.$imagen_2.'.jpg');
                $existeImagen_3 = $discoRaiz->exists($rutaExtraccion.$imagen_3.'.jpg');
                $existeImagen_4 = $discoRaiz->exists($rutaExtraccion.$imagen_4.'.jpg');


                $contenidoDAT .= $folio_documento . "," . $folio_documento . ".tiff,1,1\n";  

                if( ($existeRutaAlmacenamientoRut == false) )
                {
                    $disk->makeDirectory($rutaRut);
                }

                $existeRutaAlmacenamientoRut = $disk->exists($rutaRut);

                if( ($existeRutaAlmacenamientoRut == true) )
                {
                    if($existeImagen_1)
                    {
                        $guardar1 = $rutaRut.'/'.$imagen_1.'.jpg';
                        $origen1 = $rutaExtraccion.$imagen_1.'.jpg';
                        $disk->put($guardar1, $discoRaiz->get($origen1));
                    }

                    if($existeImagen_2)
                    {
                        $guardar2 = $rutaRut.'/'.$imagen_2.'.jpg';
                        $origen2 = $rutaExtraccion.$imagen_2.'.jpg';
                        $disk->put($guardar2, $discoRaiz->get($origen2));
                    }

                    if($existeImagen_3)
                    {
                        $guardar3 = $rutaRut.'/'.$imagen_3.'.jpg';
                        $origen3 = $rutaExtraccion.$imagen_3.'.jpg';
                        $disk->put($guardar3, $discoRaiz->get($origen3));
                    }

                    if($existeImagen_4)
                    {
                        $guardar4 = $rutaRut.'/'.$imagen_4.'.jpg';
                        $origen4 = $rutaExtraccion.$imagen_4.'.jpg';
                        $disk->put($guardar4, $discoRaiz->get($origen4));
                    }

                }

            }

            $fh = fopen(public_path($archivoDAT), 'w') or die("Se produjo un error al crear el archivo");
            fwrite($fh, $contenidoDAT) or die("No se pudo escribir en el archivo");
            fclose($fh);

        }


    }

    public function almacenarGeneraTiff($cobro_id)
    {
        $fecha = date("Y-m-d");
        $fecha = "2024-10-25";

        $archivoDAT = "INDEX.TXT";
        $contenidoDAT = NULL;

        try{
        
            $subnomina = Subnomina::where('periodo', "=", $fecha)->where('cobro_id', "=", $cobro_id)->first();
            $cobro = Cobro::find($cobro_id);
            $detalles = Deuda::where('subnomina_id', "=", $subnomina->id)->where('cobro_id', "=", $cobro_id)->limit(5)->get();

            ConvertApi::setApiCredentials('secret_fPxzzYLL6fMxgcaO');

            if( $cobro->importar == 'sftp' )
            {

                $disk = Storage::build([
                    'driver' => $cobro->importar,
                    'host' => $cobro->disco_url,
                    'username' => $cobro->disco_nombre,
                    'password' => $cobro->disco_clave,
                    'port' => 9222,
                    'root' => '',
                    'timeout' => 30,
                ]);

            }elseif( $cobro->importar == 's3' ){

                $disk = Storage::build([
                    'driver' => $cobro->importar,
                    'key' => $cobro->disco_key,
                    'secret' => $cobro->disco_clave,
                    'region' => $cobro->disco_region,
                    'bucket' => $cobro->disco_nombre,
                    'url' => $cobro->disco_url
                ]);

            }

            list($a1, $m1, $d1) = explode("-", $fecha);
            $discoRaiz = Storage::disk('raiz');

            $rutaExtraccionPublic = public_path('archivos/imagenes/cobro_'.$cobro_id.'/');
            $rutaExtraccion = 'archivos/imagenes/cobro_'.$cobro_id.'/';
            $rutaAlmacenamiento  = str_replace(array("[Y]", "[M]", "[D]", "entrada"), array($a1, $m1, $d1, "salida"), $cobro->disco_ruta).'/';

            $existeRutaExtraccion = $discoRaiz->exists($rutaExtraccion);
            $existeRutaAlmacenamiento = $disk->exists($rutaAlmacenamiento);

            if( ($existeRutaAlmacenamiento == false) )
            {
                $disk->makeDirectory($rutaAlmacenamiento);
            }

            $existeRutaAlmacenamiento = $disk->exists($rutaAlmacenamiento);
            
            if( ($existeRutaExtraccion == true) && ($existeRutaAlmacenamiento == true) )
            {
                
                foreach($detalles as $detalle)
                {

                    $folio_documento = $detalle->folio_documento;
                    $imagen_1 = trim($detalle->imagen_1);
                    $existeImagen_1 = $discoRaiz->exists($rutaExtraccion.$imagen_1.'.jpg');

                    $contenidoDAT .= $folio_documento . "," . $folio_documento . ".tiff,1,1\n";  

                    if($existeImagen_1)
                    {
                        $guardar1 = $rutaAlmacenamiento.'/'.$folio_documento.'.tiff';
                        $origen1 = $rutaExtraccion.$imagen_1.'.jpg';

                        $result = ConvertApi::convert('tiff', [
                                'File' => $origen1,
                            ], 'jpg'
                        );
                        
                        $result->saveFiles($rutaExtraccionPublic);

                        $disk->put($guardar1, $discoRaiz->get($origen1));

                    }

                }

                $fh = fopen(public_path($archivoDAT), 'w') or die("Se produjo un error al crear el archivo");
                fwrite($fh, $contenidoDAT) or die("No se pudo escribir en el archivo");
                fclose($fh);

                $disk->put($rutaAlmacenamiento.'/'.$archivoDAT, public_path($archivoDAT));

            }

        }catch(Exception $e){
            
            echo $e->getMessage();

        }

    }
}
