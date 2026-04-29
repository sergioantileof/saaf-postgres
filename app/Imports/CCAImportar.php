<?php

namespace App\Imports;

use Exception;
use App\Models\SaldoCca;
use App\Models\Cobro;
use App\Models\AgendaProceso;
use App\Models\Rendicion;
use App\Models\RendicionEncabezado;
use App\Models\RendicionRecaudador;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class CCAImportar
{

    public $lineas_procesadas = 0;
    public $lineas_procesadas01 = 0;
    public $lineas_procesadas02 = 0;
    public $lineas_procesadasPOL = 0;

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
    public $estadoId;
    public $estadoIdRendEncab = 1;
    public $userId;
    public $proceso;
    public $categoria;
    public $rendicionEncabezadoId;
    public $rendicionRecaudadorId;
    public $rendicionRecaudador;
    public $ejecutarRendicion;
    public $contarRendicionGuardada = 0;

    public function __construct($agendaId, $emailUser, $archivo, $periodo, $cobroId, $userId, $rendicionRecaudadorId, $ejecutarRendicion)
    {
        $this->ejecutarRendicion = $ejecutarRendicion;
        $this->categoriaAgenda = 'reporte cca';
        $this->estadoId = 4;//Pendiente
        $this->agendaId = $agendaId;
        $this->emailUser = $emailUser;
        $this->archivo = $archivo;
        $this->periodo = $periodo;
        $this->cobroId = $cobroId;
        $this->storageLocal = Storage::disk('public'); 
        $this->userId = $userId;
        $this->proceso = "recaudador: " . $this->categoriaAgenda;
        $this->categoria = "rendición: " . $this->categoriaAgenda;
        $this->rendicionRecaudadorId = $rendicionRecaudadorId;
        $this->rendicionRecaudador = RendicionRecaudador::find($rendicionRecaudadorId);

        AgendaProceso::updateAgenda($this->agendaId, 16, 'Proceso iniciado', 'inicio', $this->categoriaAgenda);

        $this->disco();
        //$this->truncateTables();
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
        ini_set('memory_limit', '4096M');

        AgendaProceso::updateAgenda($this->agendaId, 16, 'Inicia descarga de archivo', 'descarga archivo', $this->categoriaAgenda);

        try{
        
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
            AgendaProceso::updateAgenda($this->agendaId, 17, 'Descarga: ' . $e->getMessage(), 'descarga archivo', $this->categoriaAgenda);
        }

    }

    public function largoInsert(): int 
    {
        return 1500;
    }

    public function largoRegistroAvance(): int 
    {
        return 5000;
    }

    public function generaRendicionEncabezado()
    {
        if($this->rendicionRecaudador->genera_rendicion == 'manual' && $this->ejecutarRendicion == true)
        {

            AgendaProceso::updateAgenda($this->agendaId, 16, 'Generación encabezado de rendición', 'rendición', $this->categoriaAgenda);

            $this->archivo = "Carga Recaudador " . $this->rendicionRecaudadorId . " Periodo " . $this->periodo;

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
    }

    public function generarRendicionDetalle()
    {

        if($this->rendicionRecaudador->genera_rendicion == 'manual' && $this->ejecutarRendicion == true)
        {
            $this->generaRendicionEncabezado();

            AgendaProceso::updateAgenda($this->agendaId, 16, 'Inicia carga de rendición', 'rendición', $this->categoriaAgenda);

            $datos = SaldoCca::select(
                                    "saldo_ccas.*", 
                                    DB::Raw("(SELECT COUNT(*) FROM saldo_ccas AS sc WHERE sc.ntrace = saldo_ccas.ntrace AND sc.tipotx IN('RE', 'RV')) AS cantidad")
                                )
                                ->where("saldo_ccas.periodo", "=", $this->periodo)
                                ->where("saldo_ccas.codrsp", "=", "000")
                                ->where("saldo_ccas.tipotx", "=", "AP")
                                ->where("saldo_ccas.estado_id", "=", 1)
                                ->having("cantidad", "=", 0)
                                ->get();

            foreach($datos as $dato)
            {
                $idSaldoCCA = $dato->id;
                $fechacomp = $dato->fechacomp;
                $horacomp = $dato->horacomp;
                $tipotx = $dato->tipotx;
                $fechagen = $dato->fechagen;
                $horagen = $dato->horagen;
                $nsecuencia = $dato->nsecuencia;
                $tipomsg = $dato->tipomsg;
                $codtrans = $dato->codtrans;
                $monto = $dato->monto;
                $timestampcca = $dato->timestampcca;
                $ntrace = $dato->ntrace;
                $fechaifo = $dato->fechaifo;
                $horaifo = $dato->horaifo;
                $codaut = $dato->codaut;
                $codrsp = $dato->codrsp;
                $bcoori = $dato->bcoori;
                $ctaori = $dato->ctaori;
                $rutgirador = $dato->rutgirador;
                $dvgirador = $dato->dvgirador;
                $nomgirador = $dato->nomgirador;
                $bcodest = $dato->bcodest;
                $ctadest = $dato->ctadest;
                $rutdestina = $dato->rutdestina;
                $dvdestina = $dato->dvdestina;
                $nomdestina = $dato->nomdestina;
                $refer = $dato->refer;
                $indtefmasiva = $dato->indtefmasiva;
                $noperacion = $dato->noperacion;
                $archivo = $dato->archivo;

                $key = $tipotx.'-'.$tipomsg.'-'.$monto.'-'.$ntrace.'-'.$rutgirador.'-'.$rutdestina.'-'.$fechaifo.'-'.$codaut;
                $key_cuadratura = $tipotx.'-'.$monto.'-'.$rutgirador.'-'.$fechaifo.'-'.$codaut;

                Rendicion::insert(
                    [
                        'key' => $key,
                        'key_cuadratura' => $key_cuadratura,
                        'codigo_banco' => $bcoori,
                        'cta_cte' => $ctaori,
                        'cta_cte_cartola' => $ctadest,
                        'fecha' => $fechaifo,
                        'fecha_cartola' => $fechaifo,
                        'fecha_rendicion' => $fechacomp,
                        'nro_deposito' => NULL,
                        'monto' => $monto,
                        'monto_rendicion' => NULL,
                        'tipo_deposito' => NULL,
                        'tipo_registro' => $tipotx,
                        'codigo_personal' => $tipomsg,
                        'observacion' => $refer,
                        'proceso_carga' => NULL,
                        'sucursal' => NULL,
                        'codigo_entrega' => NULL,
                        'codigo_recaudador' => NULL,
                        'id_cliente' => NULL,
                        'respuesta_1' => NULL,
                        'respuesta_2' => NULL,
                        'clasificacion' => NULL,
                        'categoria' => $this->categoria,
                        'creditos' => NULL,
                        'credito_id' => NULL,
                        'nombre' => $nomgirador,
                        'rut' => $rutgirador,
                        'dv' => $dvgirador,
                        'nombre_2' => $nomdestina,
                        'rut_2' => $rutdestina,
                        'dv_2' => $dvdestina,
                        'contrato' => NULL,
                        'archivo' => $archivo,
                        'comentario' => NULL,
                        'proceso' => $this->proceso,
                        'imagen' => NULL,
                        'fecha_carga' => NULL,
                        'fecha_conciliacion' => NULL,
                        'sla' => NULL,
                        'dividida' => NULL,
                        'codigo_banco_destino' => NULL,
                        'codigo_autorizacion' => $codaut,
                        'estado' => NULL,
                        'fecha_expira' => NULL,
                        'fecha_validada' => $timestampcca,
                        'pago_hora' => $horaifo,
                        'pago_fecha' => $fechaifo,
                        'recaudador_codigo' => $nsecuencia,
                        'recaudador_orden_id' => NULL,
                        'transaccion_codigo' => $codtrans,
                        'transaccion_codigo_2' => $noperacion,
                        'transaccion_id' => NULL,
                        'uuid' => $ntrace,
                        'archivo' => $this->archivo,
                        'rendicion_encabezado_id' => $this->rendicionEncabezadoId,
                        'rendicion_recaudador_id' => $this->rendicionRecaudadorId,
                        'encabezado_id' => NULL,
                        'estado_id' => $this->estadoId,
                        'user_id' => $this->userId,
                        'created_at' => NOW(),
                        'updated_at' => NOW(),
                    ]
                );

                SaldoCca::where("id", "=", $idSaldoCCA)->update(['estado_id' => 7]);

                $this->contarRendicionGuardada++;
            }

            $this->actualizarRendicionEncabezado();

            //AgendaProceso::updateAgenda($this->agendaId, 16, 'Finaliza carga de rendición, se procesaron '.$this->contarRendicionGuardada.' registros', 'rendición', $this->categoriaAgenda);

        }
    }

    public function actualizarRendicionEncabezado()
    {
        if($this->rendicionRecaudador->genera_rendicion == 'manual' && $this->ejecutarRendicion == true)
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

            AgendaProceso::updateAgenda($this->agendaId, 7, 'Finaliza carga de rendición, se procesaron '.$this->contarRendicionGuardada.' registros', 'rendición', $this->categoriaAgenda);
        }
    }  

    public function generarImportacion()
    {
        ini_set('memory_limit', '4096M');

        if($this->descarga)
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

                        if($this->lineas_procesadas > 0)
                        {

                            $partesFila = explode("|", $linea);
                            $fechacomp = $partesFila[0];
                            $horacomp = $partesFila[1];
                            $tipotx = $partesFila[2];
                            $fechagen = $partesFila[3];
                            $horagen = $partesFila[4];
                            $nsecuencia = $partesFila[5];
                            $tipomsg = $partesFila[6];
                            $codtrans = $partesFila[7];
                            $monto = ($partesFila[8]/100);
                            $timestampcca = $partesFila[9];
                            $ntrace = $partesFila[10];
                            $fechaifo = $partesFila[11];
                            $horaifo = $partesFila[12];
                            $codaut = $partesFila[13];
                            $codrsp = $partesFila[14];
                            $bcoori = $partesFila[15];
                            $ctaori = $partesFila[16];
                            
                            $rutG = ltrim($partesFila[17], "0");
                            $largoRutG = strlen($rutG);
                            $rutgirador = substr($rutG, 0, ($largoRutG-1));
                            $dvgirador = strtolower(substr($rutG, ($largoRutG-1), 1));
                            
                            $nomgirador = strtolower(trim($partesFila[18]));
                            $bcodest = $partesFila[19];
                            $ctadest = $partesFila[20];
                        
                            $rutD = $partesFila[21];
                            $largoRutD = strlen($rutD);
                            $rutdestina = substr($rutD, 0, ($largoRutD-1));
                            $dvdestina = strtolower(substr($rutD, ($largoRutD-1), 1));

                            $nomdestina = strtolower(trim($partesFila[22]));
                            $refer = strtolower(trim($partesFila[23]));
                            $indtefmasiva = strtolower($partesFila[24]);
                            $noperacion = trim($partesFila[25]);

                            $clasificacion = ($bcoori == '0732') ? 'debito' : 'credito';

                            $matrizInsert01[] = [
                                'fechacomp' => $fechacomp,
                                'horacomp' => $horacomp,
                                'tipotx' => $tipotx,
                                'fechagen' => $fechagen,
                                'horagen' => $horagen,
                                'nsecuencia' => $nsecuencia,
                                'tipomsg' => $tipomsg,
                                'codtrans' => $codtrans,
                                'monto' => $monto,
                                'timestampcca' => $timestampcca,
                                'ntrace' => $ntrace,
                                'fechaifo' => $fechaifo,
                                'horaifo' => $horaifo,
                                'codaut' => $codaut,
                                'codrsp' => $codrsp,
                                'bcoori' => $bcoori,
                                'ctaori' => $ctaori,
                                'rutgirador' => $rutgirador,
                                'dvgirador' => $dvgirador,
                                'nomgirador' => $nomgirador,
                                'bcodest' => $bcodest,
                                'ctadest' => $ctadest,
                                'rutdestina' => $rutdestina,
                                'dvdestina' => $dvdestina,
                                'nomdestina' => $nomdestina,
                                'refer' => $refer,
                                'indtefmasiva' => $indtefmasiva,
                                'noperacion' => $noperacion,
                                'fecha' => date("Y-m-d"),
                                'periodo' => $this->periodo,
                                'archivo' => $this->archivo,
                                'clasificacion' => $clasificacion,
                                'estado_id' => 1,
                                'created_at' => NOW(),
                                'updated_at' => NOW()
                            ];

                            if($this->lineas_procesadas % $this->largoInsert() == 0)
                            {
                                if(!empty($matrizInsert01))
                                {
                                    try{
                                        
                                        SaldoCca::insert($matrizInsert01);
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

                        }

                        $this->lineas_procesadas++;
                    }

                }catch(Exception $e)
                {

                    Log::info($e->getMessage());

                }

                if(!empty($matrizInsert01))
                {
                    SaldoCca::insert($matrizInsert01);
                    unset($matrizInsert01);
                }

                fclose($manejo_del_archivo);

                $this->generarRendicionDetalle();
                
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

        }

        return true;
    }
}
