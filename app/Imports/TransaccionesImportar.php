<?php

namespace App\Imports;

use Exception;
use App\Class\SubNominaClass;
use App\Models\Deuda;
use App\Models\Cobro;
use App\Models\AgendaProceso;
use App\Helpers\Texto;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class TransaccionesImportar
{

    public $lineas_procesadas = 1;
    public $userId;
    public $agendaId;
    public $emailUser;
    public $archivo;
    public $periodo;
    public $cobroId;
    public $subnominaId;
    public $empresaId;
    public $disk;
    public $descarga;
    public $rutaBusquedaS3;
    public $rutaDescarga;
    public $rutaArchivoLocal;
    public $storageLocal;
    public $categoriaAgenda;
    public $categoriaNomina;
    public $numero_de_lineas = 9999999;

    public function __construct($agendaId, $emailUser, $archivo, $periodo, $cobroId, $userId)
    {
        $this->categoriaAgenda = 'base transacciones';
        $this->categoriaNomina = 'base transacciones';
        $this->empresaId = 1;
        $this->agendaId = $agendaId;
        $this->emailUser = $emailUser;
        $this->archivo = $archivo;
        $this->periodo = $periodo;
        $this->cobroId = $cobroId;
        $this->userId = $userId;
        $this->storageLocal = Storage::disk('public'); 

        AgendaProceso::updateAgenda($this->agendaId, 16, 'Proceso iniciado', 'inicio', $this->categoriaAgenda);

        $this->disco();
        
    }

    public function disco()
    {
        AgendaProceso::updateAgenda($this->agendaId, 16, 'Accediendo al disco', 'acceso disco', $this->categoriaAgenda);

        $cobro = Cobro::find($this->cobroId);
        $driver = $cobro->importar;
        $key = $cobro->disco_key;
        $clave = $cobro->disco_clave;
        $region = $cobro->disco_region;
        $nombre = $cobro->disco_nombre;
        $url = $cobro->disco_url;
        $ruta = $cobro->disco_ruta;

        $disk = Storage::class;

        if( $driver == 'sftp' ){

                $disk = Storage::build([
                    'driver' => $driver,
                    'host' => $url,
                    'username' => $nombre,
                    'password' => $clave,
                    'port' => 9222,
                    'root' => '',//$rutaS3
                    'timeout' => 30,
                ]);

            }elseif( $driver == 's3' ){

                $disk = Storage::build([
                    'driver' => $driver,
                    'key' => $key,
                    'secret' => $clave,
                    'region' => $region,
                    'bucket' => $nombre,
                    'url' => $url
                ]);

            }

        $this->disk = $disk;
        $this->rutaDescarga = $ruta;
        $this->rutaBusquedaS3 = $ruta . $this->archivo;
        $this->rutaArchivoLocal = $ruta . $this->archivo;
    }

    public function descargarArchivo()
    {
        ini_set('memory_limit', '4096M');

        AgendaProceso::updateAgenda($this->agendaId, 16, 'Inicia descarga de archivo', 'descarga archivo', $this->categoriaAgenda);

        try{
        
            $existe = $this->disk->exists($this->rutaBusquedaS3);

            if($existe)
            {
                $stream = $this->disk->readStream($this->rutaBusquedaS3);
                $this->descarga = $this->storageLocal->writeStream($this->rutaBusquedaS3, $stream);

                if($this->descarga)
                {
                    $archivo = $this->storageLocal->path($this->rutaBusquedaS3);
                    $lineas = file($archivo);
                    $this->numero_de_lineas = count($lineas);

                    AgendaProceso::updateAgenda($this->agendaId, 16, 'Descarga realizada con éxito', 'descarga archivo', $this->categoriaAgenda);
                }else{
                    AgendaProceso::updateAgenda($this->agendaId, 16, 'No se puedo realizar la descarga', 'descarga archivo', $this->categoriaAgenda);
                }
                fclose($stream);

            }else
            {

                AgendaProceso::updateAgenda($this->agendaId, 17, 'No existe el archivo: ' . $this->rutaBusquedaS3, 'descarga archivo', $this->categoriaAgenda);
                exit;

            }


        }catch(Exception $e)
        {
            Log::info($e->getMessage());
        }

        return true;
    }

    public function largoInsert(): int 
    {
        return 1000;
    }

    public function largoRegistroAvance(): int 
    {
        return 10000;
    }

    public function generarImportacion()
    {
        ini_set('memory_limit', '4096M');

        $est = $this->descargarArchivo();

        if($est)
        {
            $this->subnominaId = SubNominaClass::generarSubNomina($this->agendaId, $this->cobroId, $this->empresaId, $this->periodo, $this->userId, $this->archivo, $this->categoriaAgenda);
        }

        if($this->descarga && $est)
        {
            AgendaProceso::updateAgenda($this->agendaId, 16, 'Inicia proceso de lectura del archivo', 'lectura archivo', $this->categoriaAgenda);

            $archivo = $this->storageLocal->path($this->rutaBusquedaS3);

            $manejo_del_archivo = fopen($archivo, "r");
            
            $matrizInsert01 = [];

            if($manejo_del_archivo)
            {
            
                AgendaProceso::updateAgenda($this->agendaId, 16, 'Inicia iteración de filas del archivo', 'iteración archivo', $this->categoriaAgenda);

                try{

                    while(($linea = fgets($manejo_del_archivo)) !== false)
                    {

                        if($this->lineas_procesadas > 1 && $this->lineas_procesadas < $this->numero_de_lineas )
                        {

                            $agrupador_1 = substr($linea, 0, 2);
                            $identificador = trim(substr($linea, 2, 22));
                            $codigo_respuesta_1 = trim(substr($linea, 24, 22));
                            $poliza = trim(substr($linea, 46, 19));
                            $cuenta = Texto::truncarCaracteres(trim(substr($linea, 65, 19)), 'XXXXXX', 6, 6);
                            $fecha_emision = trim(substr($linea, 84, 8));
                            $hora_1 = trim(substr($linea, 92, 6));
                            $fecha_cargo = trim(substr($linea, 98, 8));
                            $agrupador_2 = trim(substr($linea, 106, 1));
                            $observacion = trim(substr($linea, 107, 40));
                            $disponible_8 = trim(substr($linea, 147, 23));
                            $numero_2 = trim(substr($linea, 170, 12));
                            $disponible_1 = trim(substr($linea, 182, 50));
                            $razon_social = trim(substr($linea, 232, 40));
                            $rut = trim(substr($linea, 272, 10));
                            $agrupador_3 = trim(substr($linea, 282, 4));
                            $grupo = trim(substr($linea, 286, 15));
                            $tramo = trim(substr($linea, 301, 3));
                            $disponible_2 = trim(substr($linea, 304, 14));
                            $numero_3 = trim(substr($linea, 318, 3));
                            $neto = trim(substr($linea, 321, 10));
                            $netoDecimal = trim(substr($linea, 331, 2));//No se guarda
                            $disponible_3 = trim(substr($linea, 333, 3));
                            $afecto = trim(substr($linea, 336, 10));
                            $afectoDedimal = trim(substr($linea, 346, 2));//No se guarda
                            $numero_documento = trim(substr($linea, 348, 6));
                            $disponible_4 = trim(substr($linea, 354, 12));
                            $disponible_5 = trim(substr($linea, 366, 12));
                            $disponible_6 = trim(substr($linea, 378, 19));
                            $exento = trim(substr($linea, 397, 10));
                            $exentoDecimal = trim(substr($linea, 407, 2));//No se guarda
                            $disponible_7 = trim(substr($linea, 409, 28));
                            $total = trim(substr($linea, 437, 10));
                            $totalDecimal = trim(substr($linea, 447, 2));//No se guarda
                            $decimal_2 = trim(substr($linea, 449, 12));
                            $rut_2 = NULL;
                            $dv_2 = NULL;
                            $key = $agrupador_1 . '-'. $identificador . '-' . $poliza . '-' . $fecha_cargo . '-' . $neto . '-' . $total;

                            $matrizInsert01[] = 
                            [
                                'key' => $key,
                                'agrupador_1' => $agrupador_1,
                                'identificador' => $identificador,
                                'codigo_respuesta_1' => $codigo_respuesta_1,
                                'poliza' => $poliza,
                                'cuenta' => $cuenta,
                                'fecha_emision' => ($fecha_emision == '') ? NULL : $fecha_emision,
                                'hora_1' => $hora_1,
                                'fecha_cargo' => $fecha_cargo,
                                'agrupador_2' => $agrupador_2,
                                'observacion' => $observacion,
                                'disponible_8' => $disponible_8,
                                'numero_2' => ($numero_2 == '') ? NULL : $numero_2,
                                'disponible_1' => $disponible_1,
                                'razon_social' => mb_convert_encoding($razon_social, 'UTF-8', 'ISO-8859-1'),
                                'rut' => ($rut == '') ? NULL : $rut,
                                'agrupador_3' => $agrupador_3,
                                'grupo' => $grupo,
                                'tramo' => $tramo,
                                'disponible_2' => $disponible_2,
                                'numero_3' => $numero_3,
                                'neto' => $neto,
                                'disponible_3' => $disponible_3,
                                'afecto' => $afecto,
                                'numero_documento' => ($numero_documento == '') ? NULL : $numero_documento,
                                'disponible_4' => $disponible_4,
                                'disponible_5' => $disponible_5,
                                'disponible_6' => $disponible_6,
                                'exento' => $exento,
                                'disponible_7' => $disponible_7,
                                'total' => $total,
                                'decimal_2' => $decimal_2,
                                'rut_2' => $rut_2,
                                'dv_2' => $dv_2,
                                'periodo' => $this->periodo,
                                'categoria' => $this->categoriaNomina,
                                'subnomina_id' => $this->subnominaId,
                                'cobro_id' => $this->cobroId,
                                'empresa_id' => $this->empresaId,
                                'cliente_id' => NULL,
                                'estado_id' => 4,
                                'user_id' => $this->userId
                            ];
                        }

                        //Deuda::insert($matrizInsert01);
                        
                        if($this->lineas_procesadas % $this->largoInsert() == 0)
                        {
                            if(!empty($matrizInsert01))
                            {
                                try{
                                    
                                    Deuda::insert($matrizInsert01);
                                    unset($matrizInsert01);

                                }catch(Exception $e)
                                {

                                    Log::info($e->getMessage());
                                
                                }

                            }
                        }

                        if($this->lineas_procesadas % $this->largoRegistroAvance() == 0)
                        {
                            
                            AgendaProceso::updateAgenda($this->agendaId, 16, 'Filas procesadas: ' . number_format($this->lineas_procesadas, 0, ",", "."), 'iteración archivo', $this->categoriaAgenda);
                            
                        }

                        $this->lineas_procesadas++;

                    }

                }catch(Exception $e)
                {

                    Log::info($e->getMessage());

                }

                
                if(!empty($matrizInsert01))
                {
                    Deuda::insert($matrizInsert01);
                    unset($matrizInsert01);
                }

                fclose($manejo_del_archivo);
                
                SubNominaClass::actualizaSubNomina($this->agendaId, $this->subnominaId, $this->cobroId, $this->periodo, $this->categoriaAgenda);

                $msj  = 'Proceso finalizado con éxito.';
                $msj .= '<br>';
                $msj .= '<br>';
                $msj .= 'Se procesaron: ' .  number_format($this->lineas_procesadas, 0, ",", ".") . ' líneas.';

                AgendaProceso::updateAgenda($this->agendaId, 7, $msj, 'iteración archivo', $this->categoriaAgenda);

                unlink($archivo);

            }else
            {
                AgendaProceso::updateAgenda($this->agendaId, 17, 'No se pudo abrir el archivo', 'iteración archivo', $this->categoriaAgenda);
            }

        }else
        {

            AgendaProceso::updateAgenda($this->agendaId, 17, 'No se pudo ejecutar la lectura dado que falló la descarga', 'iteración archivo', $this->categoriaAgenda);
            return false;
        }

        return true;
    }
}
