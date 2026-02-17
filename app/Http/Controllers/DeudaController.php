<?php

namespace App\Http\Controllers;

use App\Class\BrevoComunicacion;
use App\Models\Deuda;
use App\Models\Cliente;
use App\Models\Cobro;
use App\Models\Contacto;
use App\Models\ColumnaNomina;
use App\Models\Documento;
use App\Models\Bitacora;
use App\Models\EnvioEmail;
use App\Models\EnvioEmailSeguimiento;
use App\Models\AgendaProceso;
use App\Models\BitacoraTipo;
use App\Models\User;
use App\Models\BitacoraProceso;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ExcelEmpresaExportar;
use App\Helpers\Columnas;
use App\Jobs\AgendaEnvioEmailEmpleador;
use App\Models\Agrupador;
use App\Models\App;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Exception;

class DeudaController extends Controller
{
    public function archivoShow($id)
    {
        $cobro = Cobro::where('id', $id)->first();

        $empresa_id = $cobro->empresa_id;

        $clientes = Cliente::where('empresa_id', $empresa_id)->where('cobro_id', $id)->get()->count();

        $contactos = Contacto::where('empresa_id', $empresa_id)->where('cobro_id', $id)->get()->count();

        $deudas = Deuda::where('cobro_id', $id)->get()->count();

        return view('web.deudas.emailshow')
                        ->with('cobro', $cobro)
                        ->with('deudas', $deudas)
                        ->with('contactos', $contactos)
                        ->with('clientes', $clientes)
                        ->with('cobro_id', $id)
                        ->with('empresa_id', $empresa_id);
    }

    public function index($id)
    {
        $corredor =  NULL;
        $cobro = Cobro::where('id', $id)->first();
        $columnaEstados = Agrupador::where("modulo", "=", "tabla_deuda_estados")->orderBy("titulo", "asc")->get();
        $periodo = Deuda::select("deudas.periodo")->distinct("deudas.periodo")->where("deudas.cobro_id", "=", $id)->first();
        return view('web.deudas.index')->with('cobro', $cobro)->with('corredor', $corredor)->with('columnaEstados', $columnaEstados)->with('periodo', $periodo);

    }

    public function imagenes($id)
    {
        return view('web.deudas.imagenes')->with('deudaId', $id);
    }

    public function indexDashboard($id, $corredor)
    {
        $cobro = Cobro::where('id', $id)->first();
        $columnaEstados = Agrupador::where("modulo", "=", "tabla_deuda_estados")->orderBy("titulo", "asc")->get();
        $periodo = Deuda::select("deudas.periodo")->distinct("deudas.periodo")->where("deudas.cobro_id", "=", $id)->first();
        return view('web.deudas.index')->with('cobro', $cobro)->with('corredor', $corredor)->with('columnaEstados', $columnaEstados)->with('periodo', $periodo);
    }

    public function show($id)
    {
        $matrizCampos = [];
        $matrizTitulos = [];
        $deuda = Deuda::find($id);
        $cobro_id = $deuda->cobro_id;
        $origen = ['base', 'actualizar', 'digitacion'];
        $disk = NULL;

        $columnas = ColumnaNomina::getColunaNominaActivo($cobro_id, "entrada", $origen);

        foreach($columnas as $columna)
        {
            array_push($matrizCampos, $columna->nombre);
            array_push($matrizTitulos, $columna->titulo);
        }
        array_push($matrizTitulos, "imagen_1");

        $detalle = Deuda::select($matrizCampos)->where("deudas.id", "=", $id)->first();

        $cobro = Cobro::where('id', $cobro_id)->first();
        if( $cobro->importar == 'sftp' && !empty($cobro->importar) && !empty($cobro->disco_url) && !empty($cobro->disco_nombre) && !empty($cobro->disco_clave) ){

            $disk = Storage::build([
                'driver' => $cobro->importar,
                'host' => $cobro->disco_url,
                'username' => $cobro->disco_nombre,
                'password' => $cobro->disco_clave,
                'port' => 9222,
                'root' => '',//$rutaS3
                'timeout' => 30,
            ]);

        }elseif( $cobro->importar == 's3' && !empty($cobro->importar) && !empty($cobro->disco_url) && !empty($cobro->disco_nombre) && !empty($cobro->disco_clave) && !empty($cobro->disco_key)){
            
            $disk = Storage::build([
                'driver' => $cobro->importar,
                'key' => $cobro->disco_key,
                'secret' => $cobro->disco_clave,
                'region' => $cobro->disco_region,
                'bucket' => $cobro->disco_nombre,
                'url' => $cobro->disco_url
            ]);
        
        }

        return view('web.deudas.show')
                            ->with('deuda', $deuda)
                            ->with('detalle', $detalle)
                            ->with('matrizCampos', $matrizCampos)
                            ->with('matrizTitulos', $matrizTitulos)
                            ->with('cobro_id', $cobro_id)
                            ->with('disk', $disk)
                            ->with('idDeuda', $id);
    }

    public function edit($id)
    {
        $matrizCampos = [];
        $matrizTitulos = [];
        $matrizTipoDatos = [];
        $matrizNulos = [];
        $deuda = Deuda::find($id);
        $cobro_id = $deuda->cobro_id;

        $columnas = ColumnaNomina::getColunaNominaActivo($cobro_id, "entrada");

        foreach($columnas as $columna)
        {
            array_push($matrizCampos, $columna->nombre);
            array_push($matrizTitulos, $columna->titulo);
            array_push($matrizTipoDatos, $columna->tipo_dato);
            array_push($matrizNulos, $columna->nulo);
        }

        $detalle = Deuda::select($matrizCampos)->where("deudas.id", "=", $id)->first();

        return view('web.deudas.edit')
                            ->with('deuda', $deuda)
                            ->with('detalle', $detalle)
                            ->with('matrizCampos', $matrizCampos)
                            ->with('matrizTitulos', $matrizTitulos)
                            ->with('matrizTipoDatos', $matrizTipoDatos)
                            ->with('matrizNulos', $matrizNulos);

    }

    public function update(Request $request, Deuda $deuda)
    {
        $request = $request->all();

        $matrizCampos = [];
        $cobro_id = $request['cobro_id'];
        $columnas = ColumnaNomina::getColunaNominaActivo($cobro_id, "entrada");

        foreach($columnas as $columna)
        {
            $matrizCampos[$columna->nombre] = $request[$columna->nombre];
        }

        
        Deuda::where('id', $request['id'])->update($matrizCampos);

        $deuda = $deuda->find($request['id']);

        Session::flash('mensaje', 'Documento actualizada: ' . $deuda->razon_social);
        return redirect()->route('deudas.show', $request['id']);


    }

    public function descargarId($idDeuda, $nombreArchivo)
    {
        $disk = NULL;
        $deuda = Deuda::find($idDeuda);
        $cobro_id = $deuda->cobro_id;
        $cobro = Cobro::find($cobro_id);

        if( $cobro->importar == 'sftp'){

            $disk = Storage::build([
                'driver' => $cobro->importar,
                'host' => $cobro->disco_url,
                'username' => $cobro->disco_nombre,
                'password' => $cobro->disco_clave,
                'port' => 9222,
                'root' => '',
                'timeout' => 30,
            ]);

        }elseif( $cobro->importar == 's3'){

            $disk = Storage::build([
                'driver' => $cobro->importar,
                'key' => $cobro->disco_key,
                'secret' => $cobro->disco_clave,
                'region' => $cobro->disco_region,
                'bucket' => $cobro->disco_nombre,
                'url' => $cobro->disco_url
            ]);

        }
        //return response($disk->temporaryUrl($cobro->imagenes_ruta.'SER96481993.pdf', now()->addHour()));
        return $disk->download($cobro->imagenes_ruta.$nombreArchivo);
    }

    public function descargar($ruta)
    {
        $ruta = str_replace(';', '/', $ruta);
        $rutaDescarga = public_path($ruta);
        $existe = file_exists($rutaDescarga);
        $nombre = basename($rutaDescarga);
        $lugar = strpos($nombre, ".", -5);
        $extension = substr($nombre, $lugar);

        // Header content type
        if($extension == '.pdf')
        {
            header("Content-type: application/pdf");
        
        }elseif($extension == '.jpeg' || $extension == '.jpg')
        {
            header("Content-type: image/jpg");
        
        }elseif($extension == '.png')
        {
            header("Content-type: image/png");
        
        }

        header("Content-Length: " . filesize($rutaDescarga));
        // Send the file to the browser.
        readfile($rutaDescarga);
    }

    public function exportar($id, Deuda $deuda)
    {
        return view('web.deudas.exportar');
    }

    public function importar($id, Deuda $deuda)
    {

        $cobro = Cobro::where('id', $id)->first();
        $columnas = ColumnaNomina::getColunaNomina($id);

        return view('web.deudas.importar')
                        ->with('columnas', $columnas)
                        ->with('cobro', $cobro);

    }

    public function importarResultado($id)
    {

        $cobro = Cobro::where('id', $id)->first();
        $titulo = $cobro->titulo;
        $cobro_id = $cobro->id;
        $empresa_id = $cobro->empresa_id;

        return view('web.deudas.resultado')
                        ->with('cobro_id', $cobro_id)
                        ->with('titulo', $titulo)
                        ->with('empresa_id', $empresa_id);

    }

    public function exportarShow($id)
    {

            $tipo = 'salida';
            $cobro = Cobro::where('id', $id)->first();
            $campoTitulos = array();
            $agrupa_select = array();
    
            // Almaceno el archivo
            $ruta_storage = storage_path();
            $dir_apppublic = '/app/public/';
            $dir_cobro = 'cobro_'.$cobro->id.'/';
            $nombre = $cobro->titulo;
            $rutaGuardar = $ruta_storage.$dir_apppublic.$dir_cobro.$nombre.'.txt';

            $datos = NULL;

            $ColumnaInformeDetalles = ColumnaNomina::leftJoin('columnas', 'columnas.id', 'columna_nominas.columna_id')
                                                            ->select(
                                                                'columna_nominas.indice',
                                                                'columna_nominas.titulo',
                                                                'columna_nominas.formato',
                                                                'columna_nominas.origen',
                                                                'columna_nominas.valor_fijo',
                                                                'columna_nominas.ancho',
                                                                'columna_nominas.key',
                                                                'columnas.nombre'
                                                            )
                                                            ->where('cobro_id', $cobro->id)
                                                            ->where('tipo', $tipo)
                                                            ->where('estado_id', 1)
                                                            ->get();
    
            foreach ($ColumnaInformeDetalles as $ColumnaInformeDetalle) {
                
                if( !empty($ColumnaInformeDetalle->formato) )
                {
                    
                        $string = str_replace(array('[valor]', '[largo]'), array($ColumnaInformeDetalle->nombre, $ColumnaInformeDetalle->ancho), $ColumnaInformeDetalle->formato) . " as " . $ColumnaInformeDetalle->nombre;
                        array_push($agrupa_select, DB::Raw($string));
                        array_push($campoTitulos, $ColumnaInformeDetalle->nombre);
    
                }else{

                    if( $ColumnaInformeDetalle->nombre == 'default' )
                    {

                        $string =  "'".$ColumnaInformeDetalle->valor_fijo . "' as " . $ColumnaInformeDetalle->titulo;
                        array_push($agrupa_select, DB::Raw($string));
                        array_push($campoTitulos, $ColumnaInformeDetalle->titulo);

                    }else{

                        array_push($agrupa_select, $ColumnaInformeDetalle->nombre);
                        array_push($campoTitulos, $ColumnaInformeDetalle->nombre);

                    }

                }
                
            }
    
            $deudas = DB::table('deudas')->select($agrupa_select)->where('cobro_id', $id)->limit(1500)->get();

            foreach ($deudas as $deuda) {

                for($i = 0 ; $i < count($campoTitulos) ; $i++)
                { 

                    $campo = $campoTitulos[$i];
                    $datos .= $deuda->$campo;

                }
                
                $datos .= PHP_EOL;

            }
            
            file_put_contents($rutaGuardar, $datos, LOCK_EX);//FILE_APPEND

            return view('web.cobros.resumen')
                                ->with('cobro', $cobro)
                                ->with('deudas', $deudas)
                                ->with('campoTitulos', $campoTitulos);
    


    }

    public function generarArchivoEmpleador($IdAgenda, $cobro_id, $subnomina_id, $periodo, $user_id)
    {

        $emailProceso = new BrevoComunicacion();
        $emailProceso->setSender('notificacion@k-leu.cl', 'Notificación Plataforma K-Leu');
        $emailProceso->setReplyTo('notificacion@k-leu.cl', 'Notificación Plataforma K-Leu');
        $emailProceso->setTemplateHTML(1);
        $emailProceso->setContenidoVariable(['{V1}', '{V2}', '{V3}', '{V4}', '{V5}', '{V6}', '{V7}', '{V8}', '{V9}', '{V10}']);
        $emailProceso->setTags(['Procesos']);

        $user = User::find($user_id); 
        $tipo = 'salida';
        $cobro = Cobro::where('id', $cobro_id)->first();
        $empresa_id = $cobro->empresa_id;
        $categoria_empresa = 'empresa';
        $categoria_cliente = 'cliente';
        $periodoArch = str_replace(array("/", "-"), "", $periodo);
        $Categoria = 'generación archivo empleador';

        AgendaProceso::updateAgenda($IdAgenda, 16, 'Proceso iniciado', 'inicio', $Categoria);

        $asunto = 'Generación archivo débitos ' . date("Y-m-d H:i:s");
        $proceso = 'Generación archivo débitos';
        $fecha = date("Y-m-d H:i:s");
        $mensaje ='Ha iniciado el proceso de generación de archivos de débito';
        $estado = NULL;
        
        $emailProceso->setAsunto($asunto);
        $emailProceso->setContenidoValores(['Proceso:', $proceso, 'Mensaje:', $mensaje, 'Fecha:', date('d-m-Y H:i:s')]);
        $emailProceso->setTo($user->email);
        $emailProceso->enviarEmailBrevo();

        $campoTitulos = array();
        $agrupa_select = array();
        $agrupa_query = array();

        // Almaceno el archivo
        $ruta_storage = storage_path('app/public/');
        $dir_cobro = 'cobro_'.$cobro->id.'/'.$periodoArch.'/';

        $string = NULL;
        $contador = 1;
        $poliza = NULL;
        $rut = NULL;
        $cantidadDetalle = NULL;

        try {

            $columna = Columnas::getColumnasArchivo($cobro->id, $categoria_empresa, $tipo);

            $agrupa_select = $columna['agrupa_select'];
            $agrupa_query = $columna['agrupa_query'];
            $campoTitulos = $columna['campoTitulos'];


            AgendaProceso::updateAgenda($IdAgenda, 16, 'Seleccionando base de clientes', 'selección de datos', $Categoria);

            $clientesPeriodos = DB::table('deudas')
                            ->leftJoin("clientes", "clientes.rut", "deudas.rut")
                            ->leftJoin('cliente_parametros', function ($join) {
                                $join->on('cliente_parametros.cliente_id', '=', 'clientes.id')->on('cliente_parametros.codigo', '=', 'deudas.poliza');
                            })
                            ->select(
                                DB::raw("DISTINCT deudas.poliza AS poliza"),
                                DB::raw("CAST(deudas.rut AS SIGNED) AS rut"),
                                DB::raw("clientes.id AS cliente_id"),
                                DB::raw("COALESCE(cliente_parametros.generar_comprobante, 0) AS envio_pdf"),
                                DB::raw("COALESCE(cliente_parametros.generar_nomina_asegurado, 1) AS envio_excel"),
                                DB::raw("
                                (SELECT 
                                        COUNT(columna_nominas.id) 
                                    FROM columna_nominas 
                                    WHERE columna_nominas.cobro_id = deudas.cobro_id
                                    AND columna_nominas.tipo = 'salida' 
                                    AND columna_nominas.categoria = 'cliente'
                                    AND columna_nominas.columnable_id = clientes.id 
                                    AND columna_nominas.estado_id = 1
                                ) as columnanominas
                                ")
                            )
                            ->where('deudas.cobro_id', $cobro_id)
                            ->where('deudas.subnomina_id', $subnomina_id)
                            ->where('deudas.periodo', $periodo)
                            ->get();

            
            AgendaProceso::updateAgenda($IdAgenda, 16, 'Generando archivos...', 'generación', $Categoria);

            foreach ($clientesPeriodos as $clientePeriodo) {

                $poliza = $clientePeriodo->poliza;
                $rut = $clientePeriodo->rut;
                $cliente_id = $clientePeriodo->cliente_id;
                $envio_pdf = $clientePeriodo->envio_pdf;
                $envio_excel = $clientePeriodo->envio_excel;
                $columnanominas = $clientePeriodo->columnanominas;
                
                $titulo = 'Debitos_'.$poliza.'_'.$rut.'_'.$periodoArch.'.xlsx';
                
                if( $columnanominas > 0 )
                {
                    $columnaCli = Columnas::getColumnasArchivo($cobro->id, $categoria_cliente, $tipo, $cliente_id);
                    $agrupa_select = $columnaCli['agrupa_select'];
                    $agrupa_query = $columnaCli['agrupa_query'];
                    $campoTitulos = $columnaCli['campoTitulos'];
                }
                

                $deudas = DB::table('deudas')
                        ->select($agrupa_select)
                        ->where('deudas.cobro_id', $cobro_id)
                        ->where('deudas.subnomina_id', $subnomina_id)
                        ->where('deudas.periodo', $periodo)
                        ->where('deudas.poliza', $poliza)
                        ->where("deudas.rut", $rut)
                        ->groupBy($agrupa_query)
                        ->get();

                $cantidadDetalle = $deudas->count();

                if( ($cantidadDetalle > 0) && ($envio_excel == 1) )
                {

                    $deudas = json_decode( json_encode($deudas), true);
                    array_unshift($deudas, $campoTitulos);
        
                    $export = new ExcelEmpresaExportar([$deudas], "Debitos $periodoArch");
        
                    Excel::store($export, $dir_cobro.$titulo, 'public');
                    
                    $existeArchivo = file_exists($ruta_storage.$dir_cobro.$titulo) ;
        
                    if( $existeArchivo )
                    {
                        
                        $tamano = (filesize($ruta_storage.$dir_cobro.$titulo) / 1024);

                        Documento::insert([
                            'titulo' => $titulo,
                            'extension' => 'xlsx',
                            'ruta' => $ruta_storage.$dir_cobro,
                            'tamano' => $tamano,
                            'cantidad' => $cantidadDetalle,
                            'parametro1' => $poliza,
                            'parametro2' => $rut,
                            'parametro3' => $periodo,
                            'parametro4' => NULL,
                            'rut' => $rut,
                            'modulo' => 'deuda',
                            'modulo_id' => $cobro_id,
                            'modulo_type' => 'App\Models\Deuda',
                            'user_id' => $user->id,
                            'cobro_id' => $cobro_id,
                            'empresa_id' => $empresa_id,
                            'deuda_id' => NULL,
                            'created_at' => NOW(),
                            'updated_at' => NOW()
                        ]);

                        //INICIO Generar registro de bitácora
                        $bitacoraTipo = BitacoraTipo::where("clasificacion", "=", "generar-archivo-debito")->where("cobro_id", "=", $cobro_id)->first();
                        $datoBitacora = [
                            'bitacora_tipo_id' => $bitacoraTipo->id,
                            'categoria' => $bitacoraTipo->descripcion,
                            'fecha' => now(),
                            'glosa' => "Período: $periodoArch Cantidad: $cantidadDetalle Archivo: $titulo",
                            'parametro1' => $titulo,
                            'parametro2' => $periodoArch,
                            'parametro3' => $cantidadDetalle,
                            'parametro4' => NULL,
                            'rut' => $rut,
                            'texto' => "Período: $periodoArch Cantidad: $cantidadDetalle Archivo: $titulo",
                            'clasificacion' => 'archivo',
                            'modulo' => 'deuda',
                            'modulo_id' => 1,
                            'modulo_type' => 'App\Models\Deuda',
                        ];
                        Bitacora::createBitacora($datoBitacora);
                        //FIN Generar registro de bitácora

                    }
                }
                
                if( ($cantidadDetalle > 0) && ($envio_pdf == 1) )
                {
                    $pdf = new PdfController();
                    $pdf->generarComprobanteCobro($cobro_id, $subnomina_id, $periodo, 1, $rut, $poliza);
                }
            } 

            $registros = $clientesPeriodos->count();

            $datoBitacoraProceso = [
                'categoria' => 'generar archivo',
                'fecha' => now(),
                'glosa' => 'Generación Archivo Empleador: Período ' . $periodoArch . ' Registros '. $registros,
                'parametro1' => $periodoArch,
                'parametro2' => $registros,
                'parametro3' => 'Total: ' . number_format($registros, 0, ',', '.'),
                'parametro4' => NULL,
                'texto' => 'Generación Archivo Empleador: Período ' . $periodoArch . ' Registros '. $registros,
                'modulo' =>'deudas',
                'cobro_id' => $cobro_id
            ];

            BitacoraProceso::createBitacoraProceso($datoBitacoraProceso);
            
            $asunto = 'Generación archivo débitos ' . date("Y-m-d H:i:s");
            $proceso = 'Generación archivo débitos';
            $fecha = date("Y-m-d H:i:s");
            $mensaje ='Proceso finalizado con éxito, se generaron ' . $registros . ' documentos.';
            $estado = NULL;

            AgendaProceso::updateAgenda($IdAgenda, 7, $mensaje, 'termino', $Categoria);

            $emailProceso->setAsunto($asunto);
            $emailProceso->setContenidoValores(['Proceso:', $proceso, 'Mensaje:', $mensaje, 'Fecha:', date('d-m-Y H:i:s')]);
            $emailProceso->setTo($user->email);
            $emailProceso->enviarEmailBrevo();

            return $registros;

        } catch (Exception $e) {

            AgendaProceso::updateAgenda($IdAgenda, 17, 'Proceso fallido: '.$e->getMessage() . ' Línea: ' . $e->getLine() . ' File: ' . $e->getFile(), 'error', $Categoria);

            $asunto = 'Generación archivo débitos ' . date("Y-m-d H:i:s");
            $proceso = 'Generación archivo débitos';
            $fecha = date("Y-m-d H:i:s");
            $mensaje ='Se ha generado una excepción en el proceso: '.$e->getMessage();
            $estado = NULL;

            $emailProceso->setAsunto($asunto);
            $emailProceso->setContenidoValores(['Proceso:', $proceso, 'Línea:',  $e->getLine(), 'File:',  $e->getFile(), 'Mensaje:', $mensaje, 'Fecha:', date('d-m-Y H:i:s')]);
            $emailProceso->setTo($user->email);
            $emailProceso->enviarEmailBrevo();

            return false;
       }


    }

    public function archivoGenerar(Request $request)
    {

        $user = Auth::user();
        $request = $request->all();
        $Proceso = "genera-archivo-debito";
        $UserId = $user->id;
        $EmpresaId = $user->empresa_id;
        $CobroId = $request['cobro_id'];
        $SubnominaId = $request['subnomina_id'];
        $Fecha = date("Y-m-d");
        $Archivo = NULL;
        $Periodo = $request['periodo'];
        $FechaEntrega = NULL;

        $agenda = AgendaProceso::createAgenda($Proceso, $UserId, $EmpresaId, $CobroId, $SubnominaId, $Fecha, $Archivo, $Periodo, $FechaEntrega);

        $msj = 'Se agendó correctamente la ejecución del proceso, ID del proceso: '. $agenda->id;
        Session::flash('mensaje', $msj);
        return redirect()->route('subnominas', $CobroId);

    }

    public function emailProcesar($IdAgenda, $masivo, $cobroId, $periodo)
    {

        $agendaProceso = AgendaProceso::find($IdAgenda);

        $Categoria = 'envío email empleador';

        AgendaProceso::updateAgenda($IdAgenda, 16, 'Proceso iniciado', 'inicio', $Categoria);

        $user = $agendaProceso->user;
        $userId = $user->id; 

        $cobro_id = $cobroId;
        $periodo = $periodo;
        $dia = date("d");

        AgendaProceso::updateAgenda($IdAgenda, 16, 'Seleccionando configuración de email remitente', 'remitente', $Categoria);

        $apps = App::where("key", "=", "envio-email-planillas-excel")->first();
        if(!empty($apps))
        {
            $matrizInfoAdicional = json_decode($apps->valor);
        }else{
            $matrizInfoAdicional = [];
        }

        $senderEmail = (empty($matrizInfoAdicional->senderEmail)) ? NULL : $matrizInfoAdicional->senderEmail;
        $senderName = (empty($matrizInfoAdicional->senderName)) ? NULL : $matrizInfoAdicional->senderName;
        $replyToEmail = (empty($matrizInfoAdicional->replyToEmail)) ? NULL : $matrizInfoAdicional->replyToEmail;
        $replyToName = (empty($matrizInfoAdicional->replyToName)) ? NULL : $matrizInfoAdicional->replyToName;
        $templateHTML = (empty($matrizInfoAdicional->templateHTML)) ? NULL : $matrizInfoAdicional->templateHTML;
        $tags = (empty($matrizInfoAdicional->tags)) ? NULL : explode(",", $matrizInfoAdicional->tags);
        $asunto = (empty($matrizInfoAdicional->asunto)) ? NULL : $matrizInfoAdicional->asunto;

        AgendaProceso::updateAgenda($IdAgenda, 16, 'Validaciones de configuración de email remitente', 'remitente', $Categoria);

        if(empty($senderEmail))
        {

            return AgendaProceso::updateAgenda($IdAgenda, 17, 'Falta configurar el Email del Remitente', 'termino', $Categoria);

        }elseif(empty($senderName))
        {

            return AgendaProceso::updateAgenda($IdAgenda, 17, 'Falta configurar el Nombre del Remitente', 'termino', $Categoria);

        }elseif(empty($replyToEmail))
        {

            return AgendaProceso::updateAgenda($IdAgenda, 17, 'Falta configurar el Email para responder', 'termino', $Categoria);

        }elseif(empty($replyToName))
        {

            return AgendaProceso::updateAgenda($IdAgenda, 17, 'Falta configurar el Nombre del Email para responder', 'termino', $Categoria);

        }else
        {

            try{

                $matrizConfirg = [
                    'senderEmail' => $senderEmail,
                    'senderName' => $senderName,
                    'replyToEmail' => $replyToEmail,
                    'replyToName' => $replyToName,
                    'templateHTML' => $templateHTML,
                    'tags' => $tags,
                    'asunto' => $asunto
                ];

                $cobro = Cobro::where('id', $cobro_id)->first();
                $empresa_id = $cobro->empresa_id;
                $periodoArch = str_replace(array("/", "-"), "", $periodo);

                // Almaceno el archivo
                $ruta_storage = storage_path('app/public/');
                $dir_cobro = 'cobro_'.$cobro->id.'/'.$periodoArch.'/';

                AgendaProceso::updateAgenda($IdAgenda, 16, 'Selecionando base de cliente para el período.', 'envio', $Categoria);

                $clientesPeriodos = Deuda::
                        leftJoin("clientes", "clientes.rut", "deudas.rut")
                        ->leftJoin('cliente_parametros', function ($join) {
                            $join->on('cliente_parametros.cliente_id', '=', 'clientes.id')->on('cliente_parametros.codigo', '=', 'deudas.poliza');
                        })
                        ->select(
                            DB::raw("DISTINCT deudas.poliza AS poliza"),
                            DB::raw("deudas.rut as rut"),
                            DB::raw("deudas.razon_social as razon_social"),
                            DB::raw("clientes.id as cliente_id"),
                            DB::raw("COALESCE(cliente_parametros.dia_aviso, 0) as dia_aviso"),
                            DB::raw("COALESCE(cliente_parametros.generar_comprobante, 0) as envio_pdf"),
                            DB::raw("COALESCE(cliente_parametros.generar_nomina_asegurado, 1) as envio_excel"),
                            DB::raw("
                                    (SELECT 
                                            COUNT(contactos.id) 
                                        FROM contactos 
                                        WHERE contactos.codigo = poliza 
                                        AND contactos.cliente_id = cliente_id 
                                        AND contactos.estado_id = 1
                                    ) as contactos
                                    ")
                        )
                        ->where('deudas.cobro_id', "=", $cobro_id)
                        ->where('deudas.periodo', "=", $periodo)
                        ->when($masivo, fn($query) => 
                            $query->whereNull("cliente_parametros.dia_aviso")
                        )
                        ->when(!$masivo, fn($query, $dia) => 
                            $query->where("cliente_parametros.dia_aviso", "=", $dia)
                        )
                        ->having("contactos", ">", "0")
                        ->get();

                $registros = $clientesPeriodos->count();

                $ciclos = 500;
                $cant = 250;
                $bloques = [];

                for($i = 1 ; $i <= $ciclos ; $i++)
                {
                    $bloques[] = $i*$cant;
                }
                $minuto = 0;
                $minutoSuma = 2;
                $contador = 0;

                if($registros > 0)
                {
                    AgendaProceso::updateAgenda($IdAgenda, 16, 'Selecionando base de cliente para el período.', 'envio', $Categoria);

                    foreach ($clientesPeriodos as $clientePeriodo) {

                        $archivos = [];
                        $titulos = [];
                        $poliza = $clientePeriodo->poliza;
                        $rut = $clientePeriodo->rut;
                        $cliente_id = $clientePeriodo->cliente_id;
                        
                        $envio_pdf = $clientePeriodo->envio_pdf;
                        $envio_excel = $clientePeriodo->envio_excel;

                        $contactos = $clientePeriodo->contactos;

                        $documentos = Documento::where("rut", "=", $rut)->where("parametro1", "=", $poliza)->where("parametro3", "=", $periodo)->get();
                        
                        foreach($documentos as $documento)
                        {
                            $titulo = $documento->titulo;
                            $ruta = $documento->ruta;
                            $existeArchivo = file_exists($ruta.$titulo);

                            if($existeArchivo)
                            {
                                $archivos[] = $ruta.$titulo;
                                $titulos[] = $titulo;
                            }

                        }

                        if( $documentos->count() > 0 )
                        {

                            $contactos = Contacto::select("contactos.nombre", "contactos.valor", "contactos.destino", "contactos.codigo")
                                                    ->where('contactos.cobro_id', $cobro_id)
                                                    ->where('contactos.cliente_id', $cliente_id)
                                                    ->where('contactos.codigo', $poliza)
                                                    ->where('contactos.tipo', "email")
                                                    ->where('contactos.estado_id', 1)
                                                    ->get();

                            foreach($contactos as $contacto)
                            {
                                $email = $contacto->valor;
                                $parametro1 = $titulos[0];
                                $parametro2 = $periodoArch;
                                $parametro3 = $contacto->valor;
                                $parametro4 = $poliza;

                                $enviado = EnvioEmail::where('envio_emails.email', $email)
                                                        ->where('envio_emails.parametro2', $periodoArch)
                                                        ->where('envio_emails.parametro4', $poliza)
                                                        ->where('envio_emails.rut', $rut)
                                                        ->where('envio_emails.categoria', 'envío débito')
                                                        ->get()
                                                        ->count();

                                if( $enviado == 0 )
                                {

                                    $envio = EnvioEmail::create([
                                        'categoria' => 'envío débito',
                                        'canal' => 'email',
                                        'periodo' => $periodoArch,
                                        'email' => $email,
                                        'asunto' => str_replace(['{poliza}', '{periodo}'], [$poliza, $periodo], $matrizConfirg['asunto']),
                                        'fecha' => now(),
                                        'cuerpo' => 'info',
                                        'parametro1' => $parametro1,
                                        'parametro2' => $parametro2,
                                        'parametro3' => $parametro3,
                                        'parametro4' => $parametro4,
                                        'emails' => $email,
                                        'rut' => $rut,
                                        'mensaje_id' => NULL,
                                        'tipo_envio' => 'masivo',
                                        'evento' => 'enviado',
                                        'evento_fecha' => now(),
                                        'modulo' => 'deuda',
                                        'modulo_id' => $cobro_id,
                                        'modulo_type' => 'App\Models\Deuda',
                                        'user_id' => $userId,
                                        'cobro_id' => $cobro_id,
                                        'empresa_id' => $empresa_id,
                                        'deuda_id' => 1,
                                        'created_at' => now(),
                                        'updated_at' => now()
                                    ]);

                                        $id_envio = $envio->id;
                                        $existe = in_array($contador, $bloques);
                                        $minuto = ($existe == true) ? $minuto+$minutoSuma : $minuto; 
                                        AgendaEnvioEmailEmpleador::dispatch($poliza, $periodo, $archivos, $titulos, $id_envio, $email, $matrizConfirg)
                                                                    ->delay(Carbon::now()->addMinutes($minuto));
                                        $contador++;

                                        //INICIO Generar registro de bitácora
                                        $bitacoraTipo = BitacoraTipo::where("clasificacion", "=", "envio-archivo-debito")->where("cobro_id", "=", $cobro_id)->first();
                                        $datoBitacora = [
                                            'bitacora_tipo_id' => $bitacoraTipo->id,
                                            'categoria' => $bitacoraTipo->descripcion,
                                            'fecha' => now(),
                                            'glosa' => "Período: $periodoArch A: $contacto->valor Archivo: $titulos[0]",
                                            'parametro1' => $titulos[0],
                                            'parametro2' => $periodoArch,
                                            'parametro3' => $contacto->valor,
                                            'parametro4' => NULL,
                                            'rut' => $rut,
                                            'texto' => "Período: $periodoArch A: $contacto->valor Archivo: $titulos[0]",
                                            'clasificacion' => 'email',
                                            'modulo' => 'deuda',
                                            'modulo_id' => $cobro_id,
                                            'modulo_type' => 'App\Models\Deuda',
                                        ];
                                        Bitacora::createBitacora($datoBitacora);
                                        //FIN Generar registro de bitácora

                                }
                            }

                        }

                    }

                }else
                {
                    AgendaProceso::updateAgenda($IdAgenda, 16, 'No se encontraron registros para procesar en el período.', 'envio', $Categoria);
                }

                $datoBitacoraProceso = [
                    'categoria' => 'envío archivo email',
                    'fecha' => now(),
                    'glosa' => 'Envío de Archivo a Empleador: Período ' . $periodoArch . ' Registros '. $registros,
                    'parametro1' => $periodoArch,
                    'parametro2' => $registros,
                    'parametro3' => 'Total: ' . number_format($registros, 0, ',', '.'),
                    'parametro4' => NULL,
                    'texto' => 'Generación Archivo Empleador: Período ' . $periodoArch . ' Registros '. $registros,
                    'modulo' =>'deudas',
                    'cobro_id' => $cobro_id
                ];

                BitacoraProceso::createBitacoraProceso($datoBitacoraProceso);

                AgendaProceso::updateAgenda($IdAgenda, 7, 'Proceso finalizado con éxito.', 'termino', $Categoria);

            }catch(Exception $e)
            {
                AgendaProceso::updateAgenda($IdAgenda, 17, 'Proceso fallido: '.$e->getMessage() . '<br>Línea: ' . $e->getLine() . '<br>File: ' . $e->getFile(), 'error', $Categoria);
            }

            return true;

        }

    }

    public function reenvioEmailSubnomina($id)
    {

        $documento = Documento::find($id);
        $user = Auth::user();
        $ruta = $documento->ruta;
        $titulo = $documento->titulo;
        $rut = $documento->rut;
        $cobro_id = $documento->cobro_id;
        $empresa_id = $documento->empresa_id;
        $poliza = $documento->parametro1;//"340014374"
        $parametro2 = $documento->parametro2;//"76013119"
        $periodoArch = $documento->parametro3;//"2024-08-01"

        $apps = App::where("key", "=", "envio-email-planillas-excel")->first();
        if(!empty($apps))
        {
            $matrizInfoAdicional = json_decode($apps->valor);
        }else{
            $matrizInfoAdicional = [];
        }

        $senderEmail = (empty($matrizInfoAdicional->senderEmail)) ? NULL : $matrizInfoAdicional->senderEmail;
        $senderName = (empty($matrizInfoAdicional->senderName)) ? NULL : $matrizInfoAdicional->senderName;
        $replyToEmail = (empty($matrizInfoAdicional->replyToEmail)) ? NULL : $matrizInfoAdicional->replyToEmail;
        $replyToName = (empty($matrizInfoAdicional->replyToName)) ? NULL : $matrizInfoAdicional->replyToName;
        $templateHTML = (empty($matrizInfoAdicional->templateHTML)) ? NULL : $matrizInfoAdicional->templateHTML;
        $tags = (empty($matrizInfoAdicional->tags)) ? NULL : explode(",", $matrizInfoAdicional->tags);
        $asunto = (empty($matrizInfoAdicional->asunto)) ? NULL : $matrizInfoAdicional->asunto;

        $matrizConfirg = [
            'senderEmail' => $senderEmail,
            'senderName' => $senderName,
            'replyToEmail' => $replyToEmail,
            'replyToName' => $replyToName,
            'templateHTML' => $templateHTML,
            'tags' => $tags,
            'asunto' => $asunto
            ];

        $contactos = Contacto::select(
                                    "contactos.nombre",
                                    "contactos.valor",
                                    "contactos.destino",
                                    "contactos.codigo"
                                    )
                                ->where('contactos.cobro_id', $cobro_id)
                                ->where('contactos.codigo', $poliza)
                                ->where('contactos.tipo', "email")
                                ->where('contactos.estado_id', 1)
                                ->get();

        foreach($contactos as $contacto) {

            $archivo = $ruta.$titulo;
            $email = $contacto->valor;
            
            $parametro1 = $titulo;
            $parametro2 = $periodoArch;
            $parametro3 = $contacto->valor;
            $parametro4 = $poliza;
            $enviado = 0;//Omite la validación, siempre reenvía
            /*
            $enviado = EnvioEmail::where('envio_emails.email', $email)
                                    ->where('envio_emails.parametro2', $periodoArch)
                                    ->where('envio_emails.parametro4', $poliza)
                                    ->where('envio_emails.rut', $rut)
                                    ->where('envio_emails.categoria', 'envío débito')
                                    ->get()
                                    ->count();
            */
            if( $enviado == 0 )
            {

                $envio = EnvioEmail::create([
                    'categoria' => 'envío débito',
                    'periodo' => $periodoArch,
                    'email' => $email,
                    'asunto' => 'Nómina MetLife Seguro Póliza ' . $poliza,
                    'fecha' => now(),
                    'cuerpo' => 'info',
                    'parametro1' => $parametro1,
                    'parametro2' => $parametro2,
                    'parametro3' => $parametro3,
                    'parametro4' => $parametro4,
                    'emails' => $email,
                    'rut' => $rut,
                    'mensaje_id' => NULL,
                    'tipo_envio' => 'manual',
                    'evento' => 'enviado',
                    'evento_fecha' => now(),
                    'modulo' => 'deuda',
                    'modulo_id' => $cobro_id,
                    'modulo_type' => 'App\Models\Deuda',
                    'user_id' => $user->id,
                    'cobro_id' => $cobro_id,
                    'empresa_id' => $empresa_id,
                    'deuda_id' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);

                    $id_envio = $envio->id;
                    AgendaEnvioEmailEmpleador::dispatch($poliza, $periodoArch, [$archivo], [$titulo], $id_envio, $email, $matrizConfirg);

                        $glosa = "Envío de archivo débito: período $periodoArch a $contacto->valor archivo $titulo";
                        $parametro1 = $titulo;
                        $parametro2 = $periodoArch;
                        $parametro3 = $contacto->valor;
                        $parametro4 = NULL;
                        $texto = "Envío de archivo débito: período $periodoArch a $contacto->valor archivo $titulo";

                        //INICIO Generar registro de bitácora
                        $bitacoraTipo = BitacoraTipo::where("clasificacion", "=", "envio-archivo-debito")->where("cobro_id", "=", $cobro_id)->first();
                        $datoBitacora = [
                            'bitacora_tipo_id' => $bitacoraTipo->id,
                            'categoria' => $bitacoraTipo->descripcion,
                            'fecha' => now(),
                            'glosa' => "Período: $periodoArch A: $contacto->valor Archivo: $titulo",
                            'parametro1' => $titulo,
                            'parametro2' => $periodoArch,
                            'parametro3' => $contacto->valor,
                            'parametro4' => NULL,
                            'rut' => $rut,
                            'texto' => "Período: $periodoArch A: $contacto->valor Archivo: $titulo",
                            'clasificacion' => 'email',
                            'modulo' => 'deuda',
                            'modulo_id' => $cobro_id,
                            'modulo_type' => 'App\Models\Deuda',
                        ];
                        Bitacora::createBitacora($datoBitacora);
                        //FIN Generar registro de bitácora
            }
        }
        
        return 1;
    }

    public function emailLectura($id, $email)
    {
    
        EnvioEmailSeguimiento::insert([
            'envio_email_id' => $id,
            'email' => $email,
            'ip' => '10.1.21.212',
            'navegador' => 'algo',
            'dispositivo' => 'algo más',
            'created_at' => now(),
            'updated_at' => now()
        ]);

    }

    public function createMandatoBancario($idDeuda)
    {
        return view('web.deudas.create-mandato-bancario')->with('idDeuda', $idDeuda);
    }
}