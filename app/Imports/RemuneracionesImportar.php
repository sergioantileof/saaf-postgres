<?php

namespace App\Imports;

use Exception;
use App\Models\SaldoRemuneracionNomina;
use App\Models\SaldoRemuneracionEmpresa;
use App\Models\SaldoRemuneracionPersona;
use App\Models\Cobro;
use App\Models\AgendaProceso;
use App\Helpers\Rut;
use App\Models\Rendicion;
use App\Models\RendicionEncabezado;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class RemuneracionesImportar
{

    public $lineas_procesadas = 0;
    public $lineas_procesadas0109 = 0;
    public $lineas_procesadas0508 = 0;
    public $lineas_procesadas0607 = 0;

    public $agendaId;
    public $emailUser;
    public $archivo;
    public $periodo;
    public $cobroId;

    public $disk;
    public $descarga;
    public $rutaBusquedaS3;
    public $rutaDescarga;
    public $rutaArchivoLocal;
    public $storageLocal;
    public $categoriaAgenda;
    public $estadoIdRendEncab = 1;
    public $userId;
    public $proceso;
    public $categoria;
    public $rendicionEncabezadoId;
    public $rendicionRecaudadorId;

    public function __construct($agendaId, $emailUser, $archivo, $periodo, $cobroId, $userId)
    {
        $this->categoriaAgenda = 'remuneraciones';
        $this->agendaId = $agendaId;
        $this->emailUser = $emailUser;
        $this->archivo = $archivo;
        $this->periodo = $periodo;
        $this->cobroId = $cobroId;
        $this->storageLocal = Storage::disk('public'); 
        $this->userId = $userId;
        $this->proceso = "recaudador: " . $this->categoriaAgenda;
        $this->categoria = "rendición: " . $this->categoriaAgenda;
        $this->rendicionRecaudadorId = 5;

        AgendaProceso::updateAgenda($this->agendaId, 16, 'Proceso iniciado', 'inicio', $this->categoriaAgenda);

        $this->disco();
        $this->descargarArchivo();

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
        $ruta = 'rendiciones/';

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
        ini_set('memory_limit', '3024M');

        AgendaProceso::updateAgenda($this->agendaId, 16, 'Inicia descarga de archivo', 'descarga archivo', $this->categoriaAgenda);

        try{
        
            //$this->descarga =  $this->storageLocal->put($this->rutaDescarga, $this->disk->get($this->rutaBusquedaS3));
            $stream = $this->disk->readStream($this->rutaBusquedaS3);
            $this->descarga = $this->storageLocal->writeStream($this->rutaBusquedaS3, $stream);
            fclose($stream);

            if($this->descarga)
            {
                AgendaProceso::updateAgenda($this->agendaId, 16, 'Descarga realizada con éxito', 'descarga archivo', $this->categoriaAgenda);
            }else{
                AgendaProceso::updateAgenda($this->agendaId, 16, 'No se puedo realizar la descarga', 'descarga archivo', $this->categoriaAgenda);
            }

        }catch(Exception $e)
        {
            Log::info($e->getMessage());
        }

    }

    public function largoInsert(): int 
    {
        return 1000;
    }

    public function largoRegistroAvance(): int 
    {
        return 100000;
    }

    public function generaRendicionEncabezado()
    {

        AgendaProceso::updateAgenda($this->agendaId, 16, 'Generación encabezado de rendición', 'rendición', $this->categoriaAgenda);

        $rendicionEncabezado = RendicionEncabezado::where("archivo", "=", $this->archivo)
                                                ->where("proceso", "=", $this->proceso)
                                                ->where("categoria", "=", $this->categoria)
                                                ->first();
        if(empty($rendicionEncabezado))
        {
            $matrizCreate['rendicion_recaudador_id'] = $this->rendicionRecaudadorId;
            $matrizCreate['archivo'] = $this->archivo;
            $matrizCreate['proceso'] = $this->proceso;
            $matrizCreate['categoria'] = $this->categoria;
            $matrizCreate['fecha'] = $this->periodo;
            $matrizCreate['total'] = '0';
            $matrizCreate['cantidad'] = '0';
            $matrizCreate['fecha_carga'] = now();
            $matrizCreate['estado_id'] = $this->estadoIdRendEncab;
            $matrizCreate['user_id'] = $this->userId;
            $matrizCreate['created_at'] = now();
            $matrizCreate['updated_at'] = now();
            $rendiEncab = RendicionEncabezado::createRendicionEncabezado($matrizCreate);
        
            $this->rendicionEncabezadoId = $rendiEncab->id;
        
        }else
        {
            $this->rendicionEncabezadoId = $rendicionEncabezado->id;
        }

    }

    public function actualizarRendicionEncabezado()
    {

        AgendaProceso::updateAgenda($this->agendaId, 16, 'Actualización encabezado de rendición', 'rendición', $this->categoriaAgenda);

        $rendEncab = Rendicion::select(DB::Raw("COUNT(*) as cantidad"), DB::Raw("COALESCE(SUM(rendiciones.monto), 0) as total"))
            ->where("rendiciones.rendicion_encabezado_id", "=", $this->rendicionEncabezadoId)
            ->first();

        //Actualizo la rendición
        $matrizUpdate['total'] = $rendEncab->total;
        $matrizUpdate['cantidad'] = $rendEncab->cantidad;
        $matrizUpdate['updated_at'] = now();

        if($rendEncab->total > 0 && $rendEncab->cantidad > 0)
        {
            RendicionEncabezado::updateRendicionEncabezado($this->rendicionEncabezadoId, $matrizUpdate);
        }
    }    

    public function generarRendicionDetalle()
    {

        $this->generaRendicionEncabezado();

        AgendaProceso::updateAgenda($this->agendaId, 16, 'Inicia carga de rendición', 'rendición', $this->categoriaAgenda);

        $personas = SaldoRemuneracionPersona::where("archivo", "=", $this->archivo)->get();

        foreach($personas as $persona)
        {
            $tipo_registro = $persona->tipo_registro;
            $transaccion_codigo = $persona->transaccion_codigo;
            $codigo_entrega = $persona->identificador_ifr;
            $omitir = $persona->digito_verificador;
            $cta_cte = $persona->numero_cuenta_receptor;
            $monto = $persona->monto;
            $rut = $persona->rut_receptor;
            $dv = $persona->dv_receptor;
            $nro_deposito = $persona->nombre_receptor;
            $codigo_personal = $persona->codigo_opcional_entrada;
            $codigo_banco_destino = $persona->indicador_registro_addenda;
            $transaccion_codigo_2 = $persona->identificador_unico_entrada;
            $fecha = $persona->fecha;
            $key = $tipo_registro.'-'.$transaccion_codigo.'-'.$cta_cte.'-'.$monto.'-'.$rut.'-'.$dv.'-'.$transaccion_codigo_2;

            Rendicion::insert([
                'key' => $key,
                'tipo_registro' => $tipo_registro,
                'transaccion_codigo' => $transaccion_codigo,
                'codigo_entrega' => $codigo_entrega,
                //'omitir' => $omitir,
                'cta_cte' => $cta_cte,
                'monto' => $monto,
                'rut' => $rut,
                'dv' => $dv,
                'nro_deposito' => $nro_deposito,
                'codigo_personal' => $codigo_personal,
                'codigo_banco_destino' => $codigo_banco_destino,
                'transaccion_codigo_2' => $transaccion_codigo_2,
                'archivo' => $this->archivo,
                'pago_fecha' => $fecha,
                'rendicion_encabezado_id' => $this->rendicionEncabezadoId,
                'rendicion_recaudador_id' => $this->rendicionRecaudadorId,
                'encabezado_id' => NULL,
                'estado_id' => 4,
                'user_id' => $this->userId,
                'created_at' => NOW(),
                'updated_at' => NOW(),
            ]);
        }

        $this->actualizarRendicionEncabezado();

        AgendaProceso::updateAgenda($this->agendaId, 16, 'Finaliza carga de rendición', 'rendición', $this->categoriaAgenda);

    }

    public function generarImportacion()
    {
        ini_set('memory_limit', '4096M');

        if($this->descarga)
        {
            AgendaProceso::updateAgenda($this->agendaId, 16, 'Inicia proceso de lectura del archivo', 'lectura archivo', $this->categoriaAgenda);

            $archivo = $this->storageLocal->path($this->rutaBusquedaS3);

            $manejo_del_archivo = fopen($archivo, "r");
            
            $matrizInsert0109 = [];
            $matrizInsert0508 = [];
            $matrizInsert0607 = [];

            if($manejo_del_archivo)
            {
            
                AgendaProceso::updateAgenda($this->agendaId, 16, 'Inicia iteración de filas del archivo', 'iteración archivo', $this->categoriaAgenda);

                try{

                    while(($linea = fgets($manejo_del_archivo)) !== false)
                    {

                        $tipoRegistro = substr($linea, 0, 1);

                        if($tipoRegistro == '1' || $tipoRegistro == '99')
                        {
                            $tipo_registro = substr($linea, 0, 1);
                            $codigo_de_prioridad = substr($linea, 1, 2);
                            $destino = substr($linea, 3, 10);
                            $origen = substr($linea, 13, 10);
                            $fecha_de_creacion_del_archivo = substr($linea, 23, 6);
                            $hora_de_creacion_del_archivo = substr($linea, 29, 4);
                            $modificador_del_identificador_de_archivo = substr($linea, 33, 1);
                            $tamaño_del_registro = substr($linea, 34, 3);
                            $registros_por_bloque = substr($linea, 37, 2);
                            $codigo_del_formato = substr($linea, 39, 1);
                            $nombre_del_destino = substr($linea, 40, 23);
                            $nombre_del_origen = substr($linea, 63, 23);
                            $codigo_de_referencia = substr($linea, 86, 8);

                            $matrizInsert0109[] = [
                                'tipo_registro' => $tipo_registro,
                                'codigo_prioridad' => $codigo_de_prioridad,
                                'destino' => trim($destino),
                                'origen' => trim($origen),
                                'fecha_creacion_archivo' => $fecha_de_creacion_del_archivo,
                                'hora_creacion_archivo' => $hora_de_creacion_del_archivo,
                                'modificador_identificador_archivo' => $modificador_del_identificador_de_archivo,
                                'tamano_registro' => $tamaño_del_registro,
                                'registros_por_bloque' => $registros_por_bloque,
                                'codigo_formato' => $codigo_del_formato,
                                'nombre_destino' => trim($nombre_del_destino),
                                'nombre_origen' => trim($nombre_del_origen),
                                'codigo_referencia' => trim($codigo_de_referencia),
                                'archivo' => $this->archivo,
                                'created_at' => NOW(),
                                'updated_at' => NOW()
                            ];
                            
                            $this->lineas_procesadas0109++;

                        }

                        if($tipoRegistro == '5' || $tipoRegistro == '88')
                        {

                            $tipo_registro = substr($linea, 0, 1);
                            $codigo_de_clase_de_servicio = substr($linea, 1, 3);
                            $nombre_de_la_empresa_originadora = substr($linea, 4, 16);
                            $numero_de_cuenta_del_originador = substr($linea, 20, 20);
                            $rutEmpresaOriginadora = ltrim(substr($linea, 40, 10), "0");
                            $rutEmpresaOriginadoraLargo = strlen($rutEmpresaOriginadora);
                            $rut_de_la_empresa_originadora = substr($rutEmpresaOriginadora, 0, ($rutEmpresaOriginadoraLargo-1));
                            $dv_de_la_empresa_originadora = substr($rutEmpresaOriginadora, ($rutEmpresaOriginadoraLargo-1), 1);
                            $clase_estandar_de_entrada = substr($linea, 50, 3);
                            $descripcion_de_la_operacion = substr($linea, 53, 10);
                            $fecha_descriptiva = (trim(substr($linea, 63, 6)) == '' || trim(substr($linea, 63, 6)) == '000000') ? NULL : trim(substr($linea, 63, 6));
                            $fecha_efectiva = (trim(substr($linea, 69, 6)) == '' || trim(substr($linea, 63, 6)) == '000000') ? NULL : trim(substr($linea, 69, 6));
                            $fecha_de_settlement = substr($linea, 75, 3);
                            $estatus_de_la_ifo = substr($linea, 78, 1);
                            $identificador_de_la_ifo = substr($linea, 79, 8);
                            $numero_de_lote = substr($linea, 87, 7);

                            $matrizInsert0508[] = [
                                'tipo_registro' => $tipo_registro,
                                'codigo_clase_servicio' => $codigo_de_clase_de_servicio,
                                'nombre_empresa_originadora' => trim($nombre_de_la_empresa_originadora),
                                'numero_cuenta_originador' => trim($numero_de_cuenta_del_originador),
                                'rut_empresa_originadora' => $rut_de_la_empresa_originadora,
                                'dv_empresa_originadora' => $dv_de_la_empresa_originadora,
                                'clase_estandar_entrada' => $clase_estandar_de_entrada,
                                'descripcion_operacion' => $descripcion_de_la_operacion,
                                'fecha_descriptiva' => $fecha_descriptiva,
                                'fecha_efectiva' => $fecha_efectiva,
                                'fecha_settlement' => $fecha_de_settlement,
                                'estatus_ifo' => $estatus_de_la_ifo,
                                'identificador_ifo' => $identificador_de_la_ifo,
                                'codigo_referencia' => $codigo_de_referencia,
                                'numero_de_lote' => $numero_de_lote,
                                'archivo' => $this->archivo,
                                'created_at' => NOW(),
                                'updated_at' => NOW()
                            ];

                            $this->lineas_procesadas0508++;
                        }

                        if($tipoRegistro == '6' || $tipoRegistro == '77')
                        {

                            $tipo_registro = substr($linea, 0, 1);
                            $codigo_de_transaccion = substr($linea, 1, 2);
                            $identificador_de_la_ifr = substr($linea, 3, 8);
                            $digito_verificador = substr($linea, 11, 1);
                            $numero_de_cuenta_del_receptor = substr($linea, 12, 17);
                            $monto = substr($linea, 29, 10);
                            $rutReceptor = ltrim(substr($linea, 39, 15), "0");
                                $rutReceptorLargo = strlen($rutReceptor);
                                $rut_del_receptor = substr($rutReceptor, 0, ($rutReceptorLargo-1));
                                $dv_del_receptor = substr($rutReceptor, ($rutReceptorLargo-1), 1);
                            $nombre_del_receptor = substr($linea, 54, 22);
                            $codigo_opcional_de_la_entrada = substr($linea, 76, 2);
                            $indicador_de_registro_addenda = substr($linea, 78, 1);
                            $identificador_unico_de_la_entrada = substr($linea, 79, 15);

                            $matrizInsert0607[] = [
                                'tipo_registro' => $tipo_registro,
                                'codigo_transaccion' => $codigo_de_transaccion,
                                'identificador_ifr' => $identificador_de_la_ifr,
                                'digito_verificador' => $digito_verificador,
                                'numero_cuenta_receptor' => $numero_de_cuenta_del_receptor,
                                'monto' => $monto,
                                'rut_receptor' => $rut_del_receptor,
                                'dv_receptor' => $dv_del_receptor,
                                'nombre_receptor' => trim($nombre_del_receptor),
                                'codigo_opcional_entrada' => trim($codigo_opcional_de_la_entrada),
                                'indicador_registro_addenda' => $indicador_de_registro_addenda,
                                'identificador_unico_entrada' => $identificador_unico_de_la_entrada,
                                'rut_empresa_originadora' => $rut_de_la_empresa_originadora,
                                'dv_empresa_originadora' => $dv_de_la_empresa_originadora,
                                'nombre_empresa_originadora' => trim($nombre_de_la_empresa_originadora),
                                'codigo_referencia' => $codigo_de_referencia,
                                'numero_de_lote' => $numero_de_lote,
                                'archivo' => $this->archivo,
                                'fecha' => $this->periodo,
                                'created_at' => NOW(),
                                'updated_at' => NOW()
                            ];

                            $this->lineas_procesadas0607++;
                            
                        }

                        if($this->lineas_procesadas0109 % 1000 == 0)
                        {
                            if(!empty($matrizInsert0109))
                            {
                                try{
                                    
                                    SaldoRemuneracionNomina::insert($matrizInsert0109);
                                    unset($matrizInsert0109);

                                }catch(Exception $e)
                                {

                                    Log::info($e->getMessage());
                                
                                }

                            }
                        }

                        if($this->lineas_procesadas0508 % 1000 == 0)
                        {
                            if(!empty($matrizInsert0508))
                            {
                                try{
                                    
                                    SaldoRemuneracionEmpresa::insert($matrizInsert0508);
                                    unset($matrizInsert0508);

                                }catch(Exception $e)
                                {

                                    Log::info($e->getMessage());
                                
                                }

                            }
                        }

                        if($this->lineas_procesadas0607 % 1000 == 0)
                        {
                            if(!empty($matrizInsert0607))
                            {
                                try{
                                    
                                    SaldoRemuneracionPersona::insert($matrizInsert0607);
                                    unset($matrizInsert0607);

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

                if(!empty($matrizInsert0109))
                {
                    SaldoRemuneracionNomina::insert($matrizInsert0109);
                    unset($matrizInsert0109);
                }

                if(!empty($matrizInsert0508))
                {
                    SaldoRemuneracionEmpresa::insert($matrizInsert0508);
                    unset($matrizInsert0508);
                }

                if(!empty($matrizInsert0607))
                {
                    SaldoRemuneracionPersona::insert($matrizInsert0607);
                    unset($matrizInsert0607);
                }

                fclose($manejo_del_archivo);
                
                
                $this->generarRendicionDetalle();


                $msj  = 'Proceso finalizado con éxito.';
                $msj .= '<br>';
                $msj .= '<br>';
                $msj .= 'Se procesaron: ' .  number_format($this->lineas_procesadas, 0, ",", ".") . ' líneas.';
                $msj .= '<br>';
                $msj .= 'Se procesaron: ' .  number_format($this->lineas_procesadas0109, 0, ",", ".") . ' registros Tipo 01.';
                $msj .= '<br>';
                $msj .= 'Se procesaron: ' .  number_format($this->lineas_procesadas0508, 0, ",", ".") . ' registros Tipo 05.';  
                $msj .= '<br>';
                $msj .= 'Se procesaron: ' .  number_format($this->lineas_procesadas0607, 0, ",", ".") . ' registros Tipo 06.';                                

                AgendaProceso::updateAgenda($this->agendaId, 7, $msj, 'iteración archivo', $this->categoriaAgenda);

                unlink($archivo);

            }else
            {
                AgendaProceso::updateAgenda($this->agendaId, 17, 'No se pudo abrir el archivo', 'iteración archivo', $this->categoriaAgenda);
            }

        }else
        {

            AgendaProceso::updateAgenda($this->agendaId, 17, 'No se pudo ejecutar la lectura dado que falló la descarga', 'iteración archivo', $this->categoriaAgenda);

        }

        return true;
    }
}
