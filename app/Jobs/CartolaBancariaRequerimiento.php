<?php

namespace App\Jobs;

use App\Class\BrevoComunicacion;
use App\Helpers\CartolaHelpers;
use App\Helpers\Rut;
use App\Http\Controllers\ExportarExcelController;
use App\Models\AgendaProceso;
use App\Models\Bitacora;
use App\Models\BitacoraProceso;
use App\Models\BitacoraTipo;
use App\Models\Cartola;
use App\Models\CartolaUser;
use App\Models\Credito;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Traits\DiscoConexion;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class CartolaBancariaRequerimiento implements ShouldQueue
{
    use Queueable;
    use DiscoConexion;

    public bool $cartolaBancaria;
    public int $filaNroCuenta;
    public int $columnaNroCuenta;
    public int $filaNroLecturaDatos;
    public int $columnaNroLecturaDatos;
    public bool $eliminarDecimal;
    public string $extensionArchivoProcesar;
    public string $archivoContenedorCartola;

    public int $filaInicio;
    public int $columnaInicio;
    public array $camposLecturaArchivo;

    public int $filaCta;
    public int $columnaCta;

    /**
     * Create a new job instance.
     */
    public function __construct(bool $cartolaBancaria, int $filaNroCuenta, int $columnaNroCuenta, int $filaNroLecturaDatos, int $columnaNroLecturaDatos, bool $eliminarDecimal, string $extensionArchivoProcesar, string $archivoContenedorCartola)
    {
    
        $this->cartolaBancaria = $cartolaBancaria;
        $this->filaNroCuenta = $filaNroCuenta;
        $this->columnaNroCuenta = $columnaNroCuenta;
        $this->filaNroLecturaDatos = $filaNroLecturaDatos;
        $this->columnaNroLecturaDatos = $columnaNroLecturaDatos;
        $this->eliminarDecimal = $eliminarDecimal;
        $this->extensionArchivoProcesar = $extensionArchivoProcesar;
        $this->archivoContenedorCartola = $archivoContenedorCartola;

        $filaConfig = 14;
        $columnaConfig = 2;
        $filaCta = 4;
        $columnaCta = 2;

        $this->filaInicio = $filaConfig - 1;
        $this->columnaInicio = $columnaConfig - 1;
        $this->filaCta = $filaCta - 1;
        $this->columnaCta = $columnaCta - 1;

    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {

        $Proceso = 'cartola-bancaria-requerimiento';
        $UserId = 1;
        $EmpresaId = 1;
        $CobroId = 1;
        $SubnominaId = NULL;
        $Fecha = date("Y-m-d", time());
        $Archivo = $this->archivoContenedorCartola;
        $Periodo = $Fecha;
        $FechaEntrega = $Fecha;
        $Parametro1 = NULL;
        $Parametro2 = NULL;
        $Parametro3 = NULL;
        $Matriz = [];
        $Salida = '';

        $agenda = AgendaProceso::createAgenda($Proceso, $UserId, $EmpresaId, $CobroId, $SubnominaId, $Fecha, $Archivo, $Periodo, $FechaEntrega, NULL, $Parametro1, $Parametro2, $Parametro3, NULL, $Matriz, 'ejecutar', NULL, 1, $Salida);

        $IdAgenda = $agenda->id;
        $fecha_cartola = $Fecha;
        $fecha_cartola_exportar = $Fecha;
        $disk = Storage::disk('public');
        $existeArchivo = file_exists($this->archivoContenedorCartola);

        $emailProceso = new BrevoComunicacion();
        $emailProceso->setTemplateHTML(1);
        $emailProceso->setContenidoVariable(['{V1}', '{V2}', '{V3}', '{V4}', '{V5}', '{V6}', '{V7}', '{V8}', '{V9}', '{V10}']);
        $emailProceso->setTags(['PROCESOS']);
        $emailProceso->setAsunto('Importación de cartolas '.$fecha_cartola);

        if($existeArchivo)
        {
            //$fechaBanco = Fechas::getDiaBancario();
            $fechaBanco = $fecha_cartola_exportar;
            $estado = NULL;
            $inicio = date("Y-m-d H:i:s", time());
            $fecha_cartola_query = str_replace("-", "", $fecha_cartola);
            $nombre = NULL;
            $f = NULL;

            try {

                $procesoId = 35;//importar cartolas bancarias
                $nominaId = 1;
                $respuestaDisco = $this->getDisco($procesoId, $nominaId);
                $disk = $respuestaDisco['disk'];

                $emailProceso->setContenidoValores(['Proceso: ', 'Importación de cartolas', 'Fecha Cartola: ', $fecha_cartola, 'Estado: ', 'Iniciado', 'Fecha: ', date('d-m-Y H:i:s'), 'Cliente: ', env('APP_CLIENTE')]);
                $emailProceso->setTo('sergioantileo@k-leu.cl', 'Sergio Antileo');
                $emailProceso->enviarEmailBrevo();
                // $emailProceso->setTo('ramonromero@k-leu.cl', 'Ramón Romero');
                // $emailProceso->enviarEmailBrevo();

                AgendaProceso::updateAgenda($IdAgenda, 16, 'Proceso iniciado');

                $archivoCartola = $this->archivoContenedorCartola; 
                //$contents = $disk->get($archivoCartola);
                
                $cartolas = Cartola::where("estado_id", "=", 1)->get();
                $matrizCartolas = [];
                $crear = true;
                $estado_id = 4;

                $importar = $disk->path($archivoCartola);

                    foreach($cartolas as $cartola)
                    {
                        $empresa_id = $cartola->empresa_id;
                        $cartola_cargo_abono = $cartola->cargo_abono;
                        $cartola_banco = ucwords($cartola->banco->abreviado);
                        $cobro_id = $cartola->cobro_id;
                        $cartola_cta_cte = $cartola->cta_cte;
                        $matrizCartolas[$cartola_cta_cte]['id'] = $cartola->id;
                        $matrizCartolas[$cartola_cta_cte]['cta'] = $cartola_cta_cte;
                        $matrizCartolas[$cartola_cta_cte]['cargo_abono'] = explode(",", $cartola->cargo_abono);

                        $matrizCartolas[$cartola_cta_cte]['campo_documento'] = (!empty($cartola->campo_documento)) ? $cartola->campo_documento - 1 : NULL;
                        $matrizCartolas[$cartola_cta_cte]['campo_fecha'] = (!empty($cartola->campo_fecha)) ? $cartola->campo_fecha - 1 : NULL;
                        $matrizCartolas[$cartola_cta_cte]['campo_sucursal'] = (!empty($cartola->campo_sucursal)) ? $cartola->campo_sucursal - 1 : NULL;
                        $matrizCartolas[$cartola_cta_cte]['campo_glosa'] = (!empty($cartola->campo_glosa)) ? $cartola->campo_glosa - 1 : NULL;
                        $matrizCartolas[$cartola_cta_cte]['campo_cargo'] = (!empty($cartola->campo_cargo)) ? $cartola->campo_cargo - 1 : NULL;
                        $matrizCartolas[$cartola_cta_cte]['campo_abono'] = (!empty($cartola->campo_abono)) ? $cartola->campo_abono - 1 : NULL;
                        $matrizCartolas[$cartola_cta_cte]['campo_saldo'] = (!empty($cartola->campo_saldo)) ? $cartola->campo_saldo - 1 : NULL;

                        $cartolaUsers = CartolaUser::where("cartola_id", $cartola->id)->get();

                        if(!empty($cartolaUsers))
                        {
                            foreach($cartolaUsers as $cartolaUser)
                            {
                                $matrizCartolas[$cartola->cta_cte]['distribucion'][] = $cartolaUser->user_id;
                            }

                        }else{
                            $matrizCartolas[$cartola->cta_cte]['distribucion'][] = 1;
                        }
                    }

                    //Comienza la iteración de cada cartola
                    $f = 0;

                    AgendaProceso::updateAgenda($IdAgenda, 16, 'Procesando cartola: ' . $cartola_cta_cte);

                    $cartola_banco = NULL;
                    $archivoCredito = 0;

                    if( $archivoCredito === 0 ){

                        //Nombre del archivo
                        $nombre = basename($this->archivoContenedorCartola);
                        $importar = $this->archivoContenedorCartola;//$disk->path($archivoCartola);
                        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($importar);
                        $worksheet = $spreadsheet->getActiveSheet();
                        $cantFilas = $worksheet->getHighestRow();//Total de filas
                        $arrayContenido = $worksheet->toArray();//$arrayContenido[fila][columna]

                        $nroCuentaFile = trim($arrayContenido[$this->filaCta][$this->columnaCta]);

                            //Iteración de cada fila del archivo
                            for($f = $this->filaInicio ; $f < count($arrayContenido) ; $f++)
                            {
                                
                                $fila = $arrayContenido = mb_convert_encoding($arrayContenido[$f], 'UTF-8', 'ISO-8859-1'); 

                                if( $f > 0 )
                                {

                                    $campo_documento = $matrizCartolas[$nroCuentaFile]['campo_documento'];
                                    $campo_fecha = $matrizCartolas[$nroCuentaFile]['campo_fecha'];
                                    $campo_sucursal = $matrizCartolas[$nroCuentaFile]['campo_sucursal'];
                                    $campo_glosa = $matrizCartolas[$nroCuentaFile]['campo_glosa'];
                                    $campo_cargo = $matrizCartolas[$nroCuentaFile]['campo_cargo'];
                                    $campo_abono = $matrizCartolas[$nroCuentaFile]['campo_abono'];
                                    $campo_saldo = $matrizCartolas[$nroCuentaFile]['campo_saldo'];

                                    $fechaMatriz = explode("/", $fila[$campo_fecha]);
                                    $fecha = $fechaMatriz[2] . "-" . $fechaMatriz[1] . "-" . $fechaMatriz[0];
                                    $cta_cte = $nroCuentaFile;
                                    $rut_empresa = "81496800-6";

                                    $fecha_cartola = $fecha;
                                    $hora_cartola = date("H:i:s");
                                    $moneda = "CLP";
                                    $sucursal_1 = $fila[$campo_sucursal];
                                    $fecha_desde =  $fecha;
                                    $fecha_hasta =  $fecha;
                                    $descripcion_movimiento = $fila[$campo_glosa];
                                    
                                    $saldo = (!empty(trim($fila[$campo_saldo]))) ? trim($fila[$campo_saldo]) : 0;
                                    $documento = (!empty(trim($fila[$campo_documento]))) ? trim($fila[$campo_documento]) : "00000000";
                                    $sucursal = strtolower($fila[$campo_sucursal]);
                                    $cargo_abono = ($fila[$campo_abono] > 0) ? "A" : "C";

                                    if($cargo_abono == "C" && ($fila[$campo_cargo] > 0) )
                                    {
                                        
                                        $monto = $fila[$campo_cargo] * -1;

                                    }else{
                                        
                                        $monto = $fila[$campo_abono];

                                    }

                                    $monto = ($monto/100);

                                    //Separación del Rut
                                    $ruts = Rut::sepataRut($descripcion_movimiento);
                                    $rut = $ruts['rut'];
                                    $dv = $ruts['dv'];

                                    //dd($matrizCartolas);
                                    $fecha = (string)$fecha;

                                    $cartola_id = $matrizCartolas[$cta_cte]['id'];
                    
                                    $key = $cta_cte.'-'.$rut_empresa.'-'.$monto.'-'.$fecha.'-'.$saldo.'-'.$documento.'-'.$cargo_abono.'-'.substr($descripcion_movimiento, 1, 20);
                                    
                                    $id_rand = array_rand($matrizCartolas[$cta_cte]['distribucion']);
                                    $user_id = $matrizCartolas[$cta_cte]['distribucion'][$id_rand];
                
                                    $clasificacion = CartolaHelpers::MedioPagloGlosa($descripcion_movimiento);

                                    if( in_array($cargo_abono, $matrizCartolas[$cta_cte]['cargo_abono']) )
                                    {
                                        $crear = true;
                
                                    }else{
                                        $crear = false;
                                    }
                
                                    $insert = [
                                        'key' => $key,
                                        'rut' => $rut,
                                        'dv' => $dv,
                                        'cta_cte' => $cta_cte,
                                        'rut_empresa' => $rut_empresa,
                                        'fecha_cartola' => $fecha_cartola,
                                        'hora_cartola' => $hora_cartola,
                                        'moneda' => $moneda,
                                        'sucursal_1' => $sucursal_1,
                                        'fecha_desde' => $fecha_desde,
                                        'fecha_hasta' => $fecha_hasta,
                                        'monto' => $monto,
                                        'descripcion_movimiento' => $descripcion_movimiento,
                                        'fecha' => $fecha,
                                        'saldo' => $saldo,
                                        'documento' => $documento,
                                        'sucursal' => $sucursal,
                                        'cargo_abono' => $cargo_abono,
                                        'clasificacion' => $clasificacion,
                                        'cartola_archivo' => $nombre,
                                        'estado_id' => $estado_id,
                                        'cartola_id' => $cartola_id,
                                        'user_id' => $user_id,
                                        'empresa_id' => $empresa_id,
                                        'created_at' => NOW(),
                                        'updated_at' => NOW(),
                                    ];

                                    $existeCredito = Credito::select(DB::Raw("COUNT(creditos.id) as cantidad"))->where("creditos.key", "=", $key)->first();

                                    if( !empty($cartola_id) && ($crear == true) && ($existeCredito->cantidad == 0) )
                                    {
                                        $creditoR = Credito::create($insert);
                                        $credito_id = $creditoR->id;
                                        
                                        //INICIO Generar registro de bitácora
                                        $bitacoraTipo = BitacoraTipo::where("clasificacion", "=", "carga-creditos")->where("cobro_id", "=", $cobro_id)->first();
                                        $datoBitacora = [
                                            'bitacora_tipo_id' => $bitacoraTipo->id,
                                            'categoria' => $bitacoraTipo->descripcion,
                                            'fecha' => now(),
                                            'glosa' => 'Glosa: '.$descripcion_movimiento .' Fecha: ' .$fecha . ' Monto: $' .number_format($monto, 0, ',', '.') . ' ID: ' . $credito_id,
                                            'parametro1' => $descripcion_movimiento,
                                            'parametro2' => $fecha,
                                            'parametro3' => $monto,
                                            'parametro4' => NULL,
                                            'rut' => $rut,
                                            'texto' => 'Glosa: '.$descripcion_movimiento .' Fecha: ' .$fecha . ' Monto: $' .number_format($monto, 0, ',', '.') . ' ID: ' . $credito_id,
                                            'clasificacion' => 'proceso',
                                            'modulo' =>'créditos',
                                            'modulo_id' => $credito_id,
                                            'modulo_type' => 'App\Models\Credito'
                                        ];
                                        Bitacora::createBitacora($datoBitacora);
                                        //FIN Generar registro de bitácora
                                    }

                                }
                                
                            }//FIN for
                
                        $datoBitacoraProceso = [
                            'categoria' => 'cartola',
                            'fecha' => now(),
                            'glosa' => 'Carga Cartola: Banco ' . $cartola_banco . ' Cuenta '. $cartola_cta_cte,
                            'parametro1' => $cartola_banco,
                            'parametro2' => $cartola_cta_cte,
                            'parametro3' => $cartola_cargo_abono,
                            'parametro4' => NULL,
                            'texto' => 'Carga Cartola: Banco ' . $cartola_banco . ' Cuenta '. $cartola_cta_cte,
                            'modulo' =>'cartola',
                            'cobro_id' => $cobro_id
                        ];
                        BitacoraProceso::createBitacoraProceso($datoBitacoraProceso);

                        $msj = 'Nómina procesada con ' . ($f-1) . ' registro(s) Archivo: '.$nombre;
                        $estado = "Exitoso";

                        //Storage::disk('public')->delete($rutaGuardar);

                    }else{

                        $msj = 'ARCHIVO:  ' . $archivoCartola . ' ya fue procesado';
                        $estado = "Ya procesado: " . $msj;

                    }             

                    $exportar = new ExportarExcelController();
                    $exportar->generarCartolaDelDia($fechaBanco, $IdAgenda);

                    AgendaProceso::updateAgenda($IdAgenda, 7, 'Proceso finalizado con éxito');

                    $emailProceso->setContenidoValores(['Proceso: ', 'Importación de cartolas', 'Fecha Cartola: ', $fecha_cartola, 'Estado: ', 'Finalizado', 'Fecha: ', date('d-m-Y H:i:s'), 'Cliente: ', env('APP_CLIENTE')]);
                    $emailProceso->setTo('sergioantileo@k-leu.cl', 'Sergio Antileo');
                    $emailProceso->enviarEmailBrevo();
                    // $emailProceso->setTo('ramonromero@k-leu.cl', 'Ramón Romero');
                    // $emailProceso->enviarEmailBrevo();

            }catch(Exception $e)
            {

                $estado  =  \App\Helpers\ExcepcionHelpers::getExcepcion($e, $nombre, "Fila: " . ($f+1));

                Log::info($estado);

                AgendaProceso::updateAgenda($IdAgenda, 17, $estado);
                $emailProceso->setContenidoValores(['Proceso: ', 'Importación de cartolas', 'Fecha Cartola: ', $fecha_cartola, 'Estado: ', $estado, 'Fecha: ', date('d-m-Y H:i:s'), 'Cliente: ', env('APP_CLIENTE')]);
                $emailProceso->setTo('sergioantileo@k-leu.cl', 'Sergio Antileo');
                $emailProceso->enviarEmailBrevo();
                // $emailProceso->setTo('ramonromero@k-leu.cl', 'Ramón Romero');
                // $emailProceso->enviarEmailBrevo();

            }

        }else{

            $estado = 'Proceso finalizado con error, no se encontró el archivo ' . $this->archivoContenedorCartola;
            AgendaProceso::updateAgenda($IdAgenda, 17, $estado);
            $emailProceso->setContenidoValores(['Proceso: ', 'Importación de cartolas', 'Fecha Cartola: ', $fecha_cartola, 'Estado: ', $estado, 'Fecha: ', date('d-m-Y H:i:s'), 'Cliente: ', env('APP_CLIENTE')]);
            $emailProceso->setTo('sergioantileo@k-leu.cl', 'Sergio Antileo');
            $emailProceso->enviarEmailBrevo();

        }
        
    }    
}
