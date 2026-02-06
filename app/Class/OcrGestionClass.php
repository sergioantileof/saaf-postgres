<?php

namespace App\Class;

use App\Helpers\Rut;
use App\Models\OcrResultado;
use App\Traits\DiscoConexion;
use Aws\Textract\TextractClient;
use Illuminate\Support\Facades\Storage;

class OcrGestionClass 
{
    use DiscoConexion;

    public string $region;
    public string $key;
    public string $secret;

    public function __construct()
    {
        $this->region = 'us-east-2';
        $this->key = 'AKIAXCQ7YBGY7FPIEH4N';
        $this->secret = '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';
    }

    public function generarScaneo($discoId, $imagen): string
    {

        $disk = Storage::class;
        $respuestaDisco = $this->getDiscoById($discoId);
        $disk = $respuestaDisco['disk'];
        $rutaDisco = $respuestaDisco['ruta'];
        $estadoDisco = $respuestaDisco['estado'];
        $mensajeDisco = $respuestaDisco['mensaje'];

        if($estadoDisco == 'ok')
        {

            //$existeArchivo = $disk->exists($rutaDisco.$imagen);
            $existeArchivo = true;


            if($existeArchivo)
            {
                
                $archivo = $disk->get($rutaDisco.$imagen);
                $bytes = $archivo;
                //$bytes = file_get_contents($archivo);

                $textractClient = new TextractClient([
                    'version' => 'latest',
                    'region' => $this->region,
                    'credentials' => [
                        'key' => $this->key,
                        'secret' => $this->secret,
                    ],
                ]);

                $result = $textractClient->detectDocumentText([
                    'Document' => [
                        'Bytes' => $bytes,
                    ],
                ]);

                foreach ($result['Blocks'] as $block)
                {
                    if ($block['BlockType'] === 'LINE' || $block['BlockType'] === 'WORD')
                    {
                        OcrResultado::create([
                            'tipo' => 'carnet',
                            'imagen' => $imagen,
                            'block_type' => $block['BlockType'],
                            'confidence' => !isset($block['Confidence']) ? NULL : $block['Confidence'],
                            'text' => !isset($block['Text']) ? NULL : $block['Text'],
                            'geometry_width' => $block['Geometry']['BoundingBox']['Width'],
                            'geometry_height' => $block['Geometry']['BoundingBox']['Height'],
                            'geometry_left' => $block['Geometry']['BoundingBox']['Left'],
                            'geometry_top' => $block['Geometry']['BoundingBox']['Top'],
                            'id_block_type' => $block['Id'],
                            'created_at' => NOW(),
                            'updated_at' => NOW(),
                        ]);
                    }
                }

                return $imagen;

            }else
            {

                return false;

            }

        }else
        {

            return false;
    
        }
    }

    public function obtenerScaneo($imagen, $tipo): array
    {

        $matrizMeses = [
            'ENERO' => '01', 'FEBRERO' => '02', 'MARZO' => '03', 'ABRIL' => '04', 'MAYO' => '05', 'JUNIO' => '06', 'JULIO' => '07', 'AGOSTO' => '08', 'SEPTIEMBRE' => '09',
            'OCTUBRE' => '10', 'NOVIEMBRE' => '11', 'DICIEMBRE' => '12', 'ENE' => '01', 'FEB' => '02', 'MAR' => '03', 'ABR' => '04', 'MAY' => '05', 'JUN' => '06',
            'JUL' => '07', 'AGO' => '08', 'SEP' => '09', 'OCT' => '10', 'NOV' => '11', 'DIC' => '12'        
        ];

        $scanersLines = OcrResultado::select("ocr_resultados.text")
                                        ->where("ocr_resultados.imagen", "=", $imagen)
                                        ->where("ocr_resultados.block_type", "=", "LINE")
                                        ->where("ocr_resultados.tipo", "=", $tipo)
                                        ->get();

        $scanersWords = OcrResultado::select("ocr_resultados.text")
                                        ->where("ocr_resultados.imagen", "=", $imagen)
                                        ->where("ocr_resultados.block_type", "=", "WORD")
                                        ->where("ocr_resultados.tipo", "=", $tipo)
                                        ->get();

        $arrayScanersWords = [];
        $arrayScanersLines = [];
        $arraySalida = [];

        if(!empty($scanersLines) && !empty($scanersWords))
        {

            foreach($scanersLines as $l => $scanerL)
            {
                $arrayScanersLines[$l] = $scanerL->text;
            }

            foreach($scanersWords as $i => $scaner)
            {
                $arrayScanersWords[$i] = $scaner->text;
            }

            /* ####### NOMBRES ###### */
            $posicionNombres = array_search('NOMBRES', $arrayScanersLines);
            $nombres = $arrayScanersLines[$posicionNombres+1];


            /* ####### APELLIDOS ###### */        
            $posicionApellido = array_search('APELLIDOS', $arrayScanersWords);
            $paterno = $arrayScanersWords[$posicionApellido+1];
            $materno = $arrayScanersWords[$posicionApellido+2];


            /* ####### RUN ###### */
            $posicionRun = array_search('RUN', $arrayScanersWords);
            $run = $arrayScanersWords[$posicionRun+1];
            $rutDv = Rut::dividirRut($run);
            $rut = $rutDv['rut'];
            $dv = $rutDv['dv'];
        

            /* ####### SEXO ###### */
            $posicionSexo = array_search('SEXO', $arrayScanersWords);
            $sexo = $arrayScanersWords[$posicionSexo+2];


            /* ####### FECHA NACIMIENTO  ###### */
            $posicionFechaNacimiento = array_search('NACIMIENTO', $arrayScanersWords);
            $fechaNacimientoDia = $arrayScanersWords[$posicionFechaNacimiento+3];
            $fechaNacimientoMes = $arrayScanersWords[$posicionFechaNacimiento+4];
            $fechaNacimientoAnio = $arrayScanersWords[$posicionFechaNacimiento+5];

            if(strlen($fechaNacimientoDia) == 2 && array_key_exists($fechaNacimientoMes, $matrizMeses) && strlen($fechaNacimientoAnio) == 4)
            {
                $dia = $fechaNacimientoDia;
                $mes = $matrizMeses[$fechaNacimientoMes];;
                $anio = $fechaNacimientoAnio;
            }else
            {
                $posicionFechaNacimiento = array_search('NACIMIENTO', $arrayScanersWords);
                $fechaNacimientoDia = $arrayScanersWords[$posicionFechaNacimiento+4];
                $fechaNacimientoMes = $arrayScanersWords[$posicionFechaNacimiento+5];
                $fechaNacimientoAnio = $arrayScanersWords[$posicionFechaNacimiento+6];

                if(strlen($fechaNacimientoDia) == 2 && array_key_exists($fechaNacimientoMes, $matrizMeses) && strlen($fechaNacimientoAnio) == 4)
                {
                    $dia = $fechaNacimientoDia;
                    $mes = $matrizMeses[$fechaNacimientoMes];
                    $anio = $fechaNacimientoAnio;
                }else
                {
                    $dia = NULL;
                    $mes = NULL;
                    $anio = NULL;
                }
            }
            $fechaNacimiento = $anio . '-' .  $mes . '-' .  $dia;     
            

            /* ####### NUMERO DOCUMENTO ###### */
            $posicionNumeroDocumento = array_search('DOCUMENTO', $arrayScanersWords);
            $numeroDocumento = str_replace(".", "", $arrayScanersWords[$posicionNumeroDocumento+4]);
            if(strlen($numeroDocumento) <> 9)
            {
                $posicionNumeroDocumento = array_search('DOCUMENTO', $arrayScanersWords);
                $numeroDocumento = str_replace(".", "", $arrayScanersWords[$posicionNumeroDocumento+5]);
            }


            /* ####### FECHA VENCIMIENTO  ###### */
            $posicionFechaVencimiento = array_search('VENCIMIENTO', $arrayScanersWords);
            $fechaVencimientoDia = $arrayScanersWords[$posicionFechaVencimiento+4];
            $fechaVencimientoMes = $arrayScanersWords[$posicionFechaVencimiento+5];
            $fechaVencimientoAnio = $arrayScanersWords[$posicionFechaVencimiento+6];

            if(strlen($fechaVencimientoDia) == 2 && array_key_exists($fechaVencimientoMes, $matrizMeses) && strlen($fechaVencimientoAnio) == 4)
            {
                $diaV = $fechaVencimientoDia;
                $mesV = $matrizMeses[$fechaVencimientoMes];
                $anioV = $fechaVencimientoAnio;
            }else
            {
                $posicionFechaNacimiento = array_search('VENCIMIENTO', $arrayScanersWords);
                $fechaVencimientoDia = $arrayScanersWords[$posicionFechaNacimiento+5];
                $fechaVencimientoMes = $arrayScanersWords[$posicionFechaNacimiento+6];
                $fechaVencimientoAnio = $arrayScanersWords[$posicionFechaNacimiento+7];

                if(strlen($fechaVencimientoDia) == 2 && array_key_exists($fechaVencimientoMes, $matrizMeses) && strlen($fechaVencimientoAnio) == 4)
                {
                    $diaV = $fechaVencimientoDia;
                    $mesV = $matrizMeses[$fechaVencimientoMes];
                    $anioV = $fechaVencimientoAnio;
                }else
                {
                    $diaV = NULL;
                    $mesV = NULL;
                    $anioV = NULL;
                }
            }
            $fechaVencimiento = $anioV . '-' .  $mesV . '-' .  $diaV;     


            /*  ##################   MATRIZ DE SALIDA ########################  */
            $arraySalida = [
                'run' => $rut,
                'dv' => $dv, 
                'nombres' => $nombres, 
                'paterno' => $paterno, 
                'materno' => $materno, 
                'sexo' => $sexo, 
                'fechaNacimiento' => $fechaNacimiento, 
                'numeroDocumento' => $numeroDocumento,
                'fechaVencimiento' => $fechaVencimiento
            ];

        }
        
        return $arraySalida;
    }
}