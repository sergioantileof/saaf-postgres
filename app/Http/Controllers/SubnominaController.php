<?php

namespace App\Http\Controllers;

use App\Class\HelpersClass;
use App\Helpers\ExcepcionHelpers;
use App\Helpers\Rut;
use App\Models\Subnomina;
use App\Models\Cobro;
use App\Models\DeudaAuditoria;
use App\Models\EnvioEmail;
use App\Models\EnvioEmailSeguimiento;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\DeudaImportar;
use App\Models\Configuracion;
use App\Models\AgendaProceso;
use App\Models\ApisAcceso;
use App\Models\ApisConsumo;
use App\Models\ApisRut;
use App\Models\Bitacora;
use App\Models\BitacoraTipo;
use App\Models\Cliente;
use App\Models\Debito;
use App\Models\Deuda;
use App\Models\Documento;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use App\Traits\CreateTokenApi;
use App\Traits\DiscoConexion;
use App\Support\ArchivoSeguro;

class SubnominaController extends Controller
{

    use CreateTokenApi;
    use DiscoConexion;

    protected $ExternaUrl = "https://hub.segurossura.cl/";
    protected $EndPoint = "sura-transversales/persona/api/personas/";
    protected $SubscriptionKey = "";

    public function index($id)
    {
        $cobro = Cobro::where('id', $id)->first();
        return view('web.subnominas.index')->with('cobro_id', $id)->with('empresa_id', $cobro->empresa_id);
    }

    public function activas()
    {
        return view('web.subnominas.activas');
    }

    public function procesos($idSubnomina, $idNomina)
    {
        return view('web.subnominas.procesos', compact('idSubnomina', 'idNomina'));
    }

    public function debitos($id)
    {
        $subnomina = Subnomina::find($id);
        return view('web.subnominas.debitos')->with('subnomina_id', $id)->with('cobro_id', $subnomina->cobro_id);
    }

    public function sinenvios($id)
    {
        $subnomina = Subnomina::find($id);

        return view('web.subnominas.sinenvios')->with('subnomina_id', $id)->with('cobro_id', $subnomina->cobro_id);
    }

    public function debitoDetalle($id)
    {
        $debito = Debito::find($id);
        $subnomina = Subnomina::find($debito->subnomina_id);

        return view('web.subnominas.debito-detalle')
                    ->with('subnomina_id', $subnomina->id)
                    ->with('cobro_id', $subnomina->cobro_id)
                    ->with('rut', $debito->rut)
                    ->with('contrato', $debito->contrato)
                    ->with('periodo', $debito->periodo);
    }

    public function archivos()
    {
        $user = Auth::user();
        return view('web.subnominas.archivos')->with('empresa_id', $user->empresa_id);
    }

    public function comparacion($id)
    {
        $subnominas = Subnomina::where('id', $id)->first();
        $cobro_id = $subnominas->cobro_id;
        $empresa_id = $subnominas->empresa_id;
        
        $cobro = Cobro::where('id', $cobro_id)->first();
        
        $deuda_auditorias = DeudaAuditoria::where("subnomina_id", $id)->get();

        return view('web.subnominas.comparacion')
                                ->with('deuda_auditorias', $deuda_auditorias)
                                ->with('cobro_id', $cobro_id)
                                ->with('subnomina_id', $id);
    }

    public function respuestaEmail($id)
    {

        $cobro = Cobro::where('id', $id)->select('id', 'empresa_id')->first();
        return view('web.subnominas.respuesta-email')->with('empresa_id', $cobro->empresa_id)->with('cobro_id', $cobro->id);

    }

    public function respuestaEmailCargar(Request $request)
    {

        set_time_limit(10000);
       

        //Valido el archivo enviado, en caso que no cumpla lo devuelve a la página de carga
        $request->validate([
            'archivo' => 'required|mimes:csv,xlsx,txt',
        ]);
        
        //Obtengo los datos del formulario enviado vía POST
        $requests = $request->all();
        $cobro_id = $requests['cobro_id'];
        $empresa_id = $requests['empresa_id'];

        // Almaceno el archivo
        $ruta_storage = storage_path('app/public/importacion/');
        $file = $request->file('archivo');
        $nombre = ArchivoSeguro::nombre($file); // SEGURIDAD: nombre saneado (sin rutas ni extensiones ejecutables)
        $rutaGuardar = '/public/importacion/'.$nombre;
        $importar = Storage::disk('local')->put($rutaGuardar, File::get($file));

        //Importo el archivo y guardo los datos en la colección $datos
        $datos = Excel::toCollection(new DeudaImportar, $file);
        $f = 1;
       
        //Iteración de cada fila del archivo
        foreach($datos[0] as $fila)
        {

            if( $f > 1 )
            {
                
                //0 => "Abierto"
                //1 => "12-07-2024 21:24:39"
                //2 => "Nómina MetLife Seguro Póliza 130000650 periodo 2024-07-01"
                //3 => "metlife@serviex.cl"
                //4 => "jasna.roldan@gmail.com"
                //5 => "Ninguno"
                //6 => "<242-130000650-2024-07-01@antileo.cl>"
                //7 => "NA"
                
                $estado = strtolower($fila[0]);//st_text
                //$fecha = Carbon::instance(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($fila[1]));//ts
                list($fecha, $hora) = explode(" ", $fila[1]);
                list($dia, $mes, $anio) = explode("-", $fecha);
                $fecha = $anio .'-'.$mes.'-'.$dia.' '.$hora;//ts
                $asunto = $fila[2];//sub
                $remitente = $fila[3];//frm
                $email = $fila[4];//email
                $tag = $fila[5];//tag
                $mensaje_id = $fila[6];//mid
                $link = $fila[7];//link
                $envio_email_id = (substr($mensaje_id, 1, strpos($mensaje_id, "-")-1) * 1);

                EnvioEmailSeguimiento::create([
                    'envio_email_id' => $envio_email_id,
                    'email' => $email,
                    'mensaje_id' => $mensaje_id,
                    'evento' => $estado,
                    'ide' => $envio_email_id,
                    'fecha' => $fecha,
                    'ts' => NULL,
                    'ts_evento' => NULL,
                    'ts_epoch' => NULL,
                    'asunto' => $asunto,
                    'link' => $link,
                    'tag' => $tag,
                    'tags' => $tag,
                    'ip_envio' => NULL,
                    'ip' => NULL,
                    'navegador' => NULL,
                    'dispositivo' => NULL,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }

            $f++; 
        }


        $matrizID = [];
        $matrizEventos = ["bloqueado", "rebote duro", "rebote suave", "entregado"];
        $matrizEventos2 = [ "primera apertura", "abierto", "loaded by proxy"];

        for($e = 0 ; $e < count($matrizEventos) ; $e++)
        {
            $seguimientos = DB::select("
                                        SELECT 
                                            envio_email_seguimientos.mensaje_id,
                                            envio_email_seguimientos.fecha,
                                            envio_email_seguimientos.envio_email_id,
                                            COUNT(envio_email_seguimientos.id) as cantidad
                                        FROM envio_email_seguimientos
                                        WHERE envio_email_seguimientos.evento = '".$matrizEventos[$e]."'
                                        GROUP BY envio_email_seguimientos.mensaje_id, envio_email_seguimientos.fecha, envio_email_seguimientos.envio_email_id
                                        ");

            foreach ($seguimientos as $seguimiento) {
                
                $envio_email_id = $seguimiento->envio_email_id;
                $fecha = $seguimiento->fecha;

                EnvioEmail::where('id', $envio_email_id)->whereNull('evento')
                ->update([
                    'evento' => $matrizEventos[$e],
                    'evento_fecha' => $fecha
                ]);

            }

        }
        DB::enableQueryLog();
        for($e2 = 0 ; $e2 < count($matrizEventos2) ; $e2++)
        {
            $seguimientos2 = DB::select("
                                        SELECT 
                                            envio_email_seguimientos.mensaje_id,
                                            envio_email_seguimientos.fecha,
                                            envio_email_seguimientos.envio_email_id,
                                            COUNT(envio_email_seguimientos.id) as cantidad
                                        FROM envio_email_seguimientos
                                        WHERE envio_email_seguimientos.evento = '".$matrizEventos2[$e2]."'
                                        GROUP BY envio_email_seguimientos.mensaje_id, envio_email_seguimientos.fecha, envio_email_seguimientos.envio_email_id
                                        ");

            //dd($seguimientos2);

            foreach ($seguimientos2 as $seguimiento2) {
                
                $envio_email_id2 = $seguimiento2->envio_email_id;
                $fecha2 = $seguimiento2->fecha;

                $sql = EnvioEmail::where('id', $envio_email_id2)->where('evento', '=', 'entregado')
                ->update([
                    'evento_2' => $matrizEventos2[$e2],
                    'evento_2_fecha' => $fecha2
                ]);

            }

        }

        $msj = 'Nómina procesada con ' . ($f-1) . ' registro(s)';
        Session::flash('mensaje', $msj);
        return redirect()->route('subnominas', $cobro_id);
    }

    public function descarga(int $id)
    {

        $documento = Documento::find($id);
        $existeArchivo = false;
        $rutaArchivo = $documento->ruta.$documento->titulo;
        $id = $documento->id;
        $Archivo = $documento->titulo;
        $poliza = $documento->parametro1;
        $rut = $documento->parametro2;
        $periodoArch = $documento->parametro3;
        $rut = $documento->rut;
        $storage = $documento->storage;
        $cobroId = $documento->cobro_id;
        $empresa_id = $documento->empresa_id;
        $urlPrevia = URL::previous();

        if( $storage == 'disco' )
        {

            $procesoId = [16];
            $configuraciones = Configuracion::getConfiguraciones($cobroId, $procesoId);

            $idDiscoAlmacenamientoServer = (isset($configuraciones['idDiscoAlmacenamientoServer']['valor'])) ? $configuraciones['idDiscoAlmacenamientoServer']['valor'] : NULL;
            $rutaAlmacenamientoServer = (isset($configuraciones['rutaAlmacenamientoServer']['valor'])) ? $configuraciones['rutaAlmacenamientoServer']['valor'] : NULL;
            $diskServer = Storage::class;

            //Obtener el Storage
            $diskServerRespuesta = $this->getDiscoById($idDiscoAlmacenamientoServer);
            $diskServer = $diskServerRespuesta['disk'];

            //Si no existe el disco de sale del proceso finalizandolo con error
            if($diskServer == null)
            {
                return redirect($urlPrevia)->with('mensaje', 'No está configurado el disco de almacenamiento de archivos')->with('alerta', 'danger');
            }
            
            $existeArchivo = $diskServer->exists($rutaArchivo);

            if(!$existeArchivo)
            {
                return redirect($urlPrevia)->with('mensaje', 'No existe el archivo: ' . $rutaArchivo)->with('alerta', 'danger');
            }

        }else{

            $existe = file_exists($rutaArchivo);
           
            if(!$existe)
            {
                return redirect($urlPrevia)->with('mensaje', 'No existe el archivo: ' . $documento->titulo . ', contacta al equipo de soporte.')->with('alerta', 'danger');
            }

        }

        //INICIO Generar registro de bitácora
        $bitacoraTipo = BitacoraTipo::where("clasificacion", "=", "descarga-archivo-debito")->where("cobro_id", "=", $cobroId)->first();
        $datoBitacora = [
            'bitacora_tipo_id' => $bitacoraTipo->id,
            'categoria' => $bitacoraTipo->descripcion,
            'fecha' => now(),
            'glosa' => "Archivo: $Archivo Período: $periodoArch Fecha Descarga: ".date("Y-m-d H:i:s"),
            'parametro1' => $poliza,
            'parametro2' => $rut,
            'parametro3' => $Archivo,
            'parametro4' => $periodoArch,
            'rut' => $rut,
            'texto' => "Archivo: $Archivo Período: $periodoArch Fecha Descarga: ".date("Y-m-d H:i:s"),
            'clasificacion' => 'descarga',
            'modulo' => 'deuda',
            'modulo_id' => $id,
            'modulo_type' => 'App\Models\Documento',
            'empresa_id' => $empresa_id,
        ];
        Bitacora::createBitacora($datoBitacora);
        //FIN Generar registro de bitácora

        if($existeArchivo && $storage == 'disco')
        {
        
            return $diskServer->download($rutaArchivo);
        
        }else
        {
            return ExportarExcelController::descargarArchivo($rutaArchivo, $documento->titulo);
        }
    }

    public function reenviar($id)
    {
        $reenvio = new DeudaController;
        $reenvio->reenvioEmailSubnomina($id);
        $msj = 'El reenvío de la nómina se ejecutó con éxito.';
        Session::flash('mensaje', $msj);
        return redirect()->route('subnominas.archivos');

    }

    public function eliminarSubnominaProceso($IdAgenda, $idSubnomina, $accion)
    {

        try{

            $limite = 5000;
            $suma = 0;
            $bloques = 0;
            
            $categoriaAgenda = "elimina subnómina";

            AgendaProceso::updateAgenda($IdAgenda, 16, 'Inicia proceso de eliminación.', 'inicio proceso', $categoriaAgenda);

            $idSubnomina = (int) $idSubnomina;
            $subnomina = Subnomina::find($idSubnomina);

            if(!empty($subnomina))
            {

                $totalNominasDetalles = $subnomina->nominasDetalles->count();

                if(($totalNominasDetalles > 0) && ( ($accion == "1") || ($accion == "2") ) )
                {

                    $arrayIds = [];

                    AgendaProceso::updateAgenda($IdAgenda, 16, 'Seleccionando registros importados.', 'proceso', $categoriaAgenda);

                    $total = $subnomina->nominasDetalles->count();
                    $bloques = intval($total / $limite);
                    $totalBloques = $bloques * $limite;
                    $diferencia = $total - $totalBloques;

                    foreach($subnomina->nominasDetalles as $i => $nominaDetalle)
                    {
                        if($i == 0)
                        {
                            AgendaProceso::updateAgenda($IdAgenda, 16, 'Inicia iteración de registros.', 'proceso', $categoriaAgenda);
                        }

                        $arrayIds[] = $nominaDetalle->id;

                        if((count($arrayIds) == $limite) || ((count($arrayIds) == $diferencia) && (($i+1) == $total)))
                        {
                            Deuda::whereIn("deudas.id", $arrayIds)->delete();
                            $suma = $i+1;
                            AgendaProceso::updateAgenda($IdAgenda, 16, "Se han procesaron " . number_format($suma, 0, ',', '.') ." de " . number_format($total, 0, ',', '.'), 'proceso', $categoriaAgenda);
                            $arrayIds = NULL;
                        }

                    }

                    AgendaProceso::updateAgenda($IdAgenda, 16, 'Se eliminan ' . number_format($totalNominasDetalles, 0, ',', '.') . ' registros.', 'proceso', $categoriaAgenda);


                    /************** PROCESAMIENTO SI EXISTEN DEBITOS *************************/
                    $totalDebitosDetalles = $subnomina->debitosDetalles->count();

                    if(($totalDebitosDetalles > 0) && ( ($accion == "1") || ($accion == "2") ) )
                    {
                        foreach($subnomina->debitosDetalles as $i => $debitoDetalle)
                        {
                            if($i == 0)
                            {
                                AgendaProceso::updateAgenda($IdAgenda, 16, 'Inicia iteración de registros de débitos.', 'proceso', $categoriaAgenda);
                            }

                            $arrayDebIds[] = $debitoDetalle->id;

                            if((count($arrayDebIds) == $limite) || ((count($arrayDebIds) == $diferencia) && (($i+1) == $total)))
                            {
                                Debito::whereIn("debitos.id", $arrayDebIds)->delete();
                                $suma = $i+1;
                                AgendaProceso::updateAgenda($IdAgenda, 16, "Se han procesado Debitos " . number_format($suma, 0, ',', '.') ." de " . number_format($total, 0, ',', '.'), 'proceso', $categoriaAgenda);
                                $arrayDebIds = NULL;
                            }
                        }
                    }

                    unset($total);
                    unset($bloques);
                    unset($totalBloques);
                    unset($diferencia);
                }else
                {
                
                    AgendaProceso::updateAgenda($IdAgenda, 16, 'No existen registros importados para eliminar.', 'proceso', $categoriaAgenda);
                
                }

                //Si está definido la eliminación de los 2 niveles
                if($accion == "2")
                {
                    AgendaProceso::updateAgenda($IdAgenda, 16, 'Eliminando subnómina.', 'proceso', $categoriaAgenda);
                    $subnomina->delete();
                    AgendaProceso::updateAgenda($IdAgenda, 16, 'Se elimina subnómina.', 'proceso', $categoriaAgenda);
                }else
                {
                    Subnomina::where("id", "=", $idSubnomina)->update(['cantidad' => NULL, 'total' => NULL, 'asegurados' => NULL, 'polizas' => NULL, 'empresas' => NULL, 'updated_at' => NOW()]);
                }

            }else
            {
                
                AgendaProceso::updateAgenda($IdAgenda, 7, 'No existe subnómina para eliminar.', 'proceso', $categoriaAgenda);
                return false;

            }

            AgendaProceso::updateAgenda($IdAgenda, 7, 'Proceso finalizado con éxito.', 'término', $categoriaAgenda);
            return true;
        
        }catch(\Exception $e)
        {
            $msj = 'Excepción: ' . ExcepcionHelpers::getExcepcion($e);
            AgendaProceso::updateAgenda($IdAgenda, 17, $msj, 'error', $categoriaAgenda);
            return false;

        }
        
    }

    public function poblarDatosSubnominaProceso($cliente, $nombreApi)
    {
        
        try{
        
            $matriz = [
                    ["id" => "35", "titulo" => "Sexo", "nombre"  => "disponible_1", "actualizar_campo" => "sexo"],
                    ["id" => "44", "titulo" => "Nombres", "nombre"  => "nombres", "actualizar_campo" => "nombre"],
                    ["id" => "45", "titulo" => "Apellido Paterno", "nombre"  => "apellidos_1", "actualizar_campo" => "apellidoPaterno"],
                    ["id" => "46", "titulo" => "Apellido Materno", "nombre"  => "apellidos_2", "actualizar_campo" => "apellidoMaterno"],
                    ["id"  => "49", "titulo" => "FecNacimiento", "nombre" => "fecha_1", "actualizar_campo" => "fechaNacimiento"]
            ];

            $apiAcceso = ApisAcceso::where("cliente", "=", $cliente)->where("nombre", "=", $nombreApi)->first();
            $limit = (empty($apiAcceso)) ? 120 : $apiAcceso->limit;
            //$limit = 50;

            $token = $this->getToken($cliente, $nombreApi);

            //$idSubnomina = (int) $idSubnomina;
            //$subnomina = Subnomina::find($idSubnomina);
            $subnomina = true;

            //$matrizDatos = json_decode($matriz);
            $matrizDatos = $matriz;

            //if(!empty($subnomina))
            if($subnomina)                
            {

                $whereNull = [];

                //Genero Matriz Or Where
                foreach($matrizDatos as $dato)
                {
                    $whereNull[] = $dato['nombre'];
                }

                //Seleccionar Datos de tabla Deudas en estado 4, estado cambiado en ImportadorController método importarDebito línea 1740
                $deudas = Deuda::where("deudas.estado_id", "=", "4")
                                //->where("deudas.subnomina_id", "=", $idSubnomina)
                                ->where(function($query) use ($whereNull){
                                    $query->orWhereNull($whereNull);
                                })
                                ->orderBy("deudas.cobro_id", "ASC")
                                ->orderBy("deudas.id", "ASC")
                                ->limit($limit)
                                ->get();

                //Recorre los registros del resultado de la Query y Consumo la API
                foreach($deudas as $deuda)
                {

                    $deudaId = $deuda->id;
                    $rut = $deuda->rut_2;
                    $dv = $deuda->dv_2;
                    $cobroId = $deuda->cobro_id;

                    //Consumir API
                    $ApiExternaUrl = $this->ExternaUrl . $this->EndPoint. "/$rut/$dv";

                    //Si el Rut y el  Dv no son vacíos continúa a consumir la API
                    if(!empty($rut) && $dv != '')
                    {

                        $response = Http::withHeaders(
                        [
                            'Accept' => 'application/json',
                            'debug' => true,
                            'verifiy_host' => false,
                            'Api-Version' => '1.0',
                            'Cache-Control' => 'no-cache',
                            'Authorization' => 'Bearer ' . $token,
                            'Ocp-Apim-Subscription-Key' => $this->SubscriptionKey
                        ])
                        ->get($ApiExternaUrl);

                        //Recibo resultado de la API
                        $datos = $response->json();

                        //Recibo el status de la petición
                        $status = $response->status();                        
                        
                        //Convierto los resultados de Json a Matriz
                        //$resultadosDatosApis = json_decode($datos);
                        $resultadosDatosApis = $datos;

                        //dd($status, $resultadosDatosApis);

                        //Si la respuesta es exitosa ejecuto los siguientes procesos
                        if($status == 200)
                        {
                            //Registro el consumo de la API para control los volúmenes
                            $cliente = 'sura';
                            $nombre = 'api personas';
                            $codigo_1 = $rut;
                            $codigo_2 = $dv;
                            $codigo_3 = 'poblar base';
                            $endpoint = $ApiExternaUrl;
                            $fecha = NOW();
                            $resultado_estado = $status;
                            $resultado_texto = json_encode($datos);

                            ApisConsumo::create([
                                'cliente' => $cliente,
                                'nombre' => $nombre,
                                'codigo_1' => $codigo_1,
                                'codigo_2' => $codigo_2,
                                'codigo_3' => $codigo_3,
                                'endpoint' => $endpoint,
                                'fecha' => $fecha,
                                'resultado_estado' => $resultado_estado,
                                'resultado_texto' => $resultado_texto,
                            ]);

                            //Recorro los campos para construir el array UPDATE para actualizar los valores
                            $update = [];


                            $existeFechaNacimiento = array_key_exists('fechaNacimiento', $resultadosDatosApis);

                            if($existeFechaNacimiento)
                            {
                                foreach($matrizDatos as $matrizDato)
                                {
                                    $id = $matrizDato['id'];
                                    $titulo = $matrizDato['titulo'];
                                    $nombre = $matrizDato['nombre'];
                                    $actualizar_campo = $matrizDato['actualizar_campo'];

                                    if($actualizar_campo == 'sexo')
                                    {
                                        $update[$nombre] = ($resultadosDatosApis[$actualizar_campo] == '1') ? 'M' : 'F';
                                    }else
                                    {
                                        $update[$nombre] = $resultadosDatosApis[$actualizar_campo];
                                    }
                                }

                                //Genero la actualización
                                if(!empty($update))
                                {
                                    $update['estado_id'] = 7;//Finalizado

                                    Deuda::where("id", "=", $deudaId)->update($update);
                                    //ApisRut::where("rut", "=", $rut)->update(['estado' => '1', 'fecha' => NOW()]);

                                    $nombres = $resultadosDatosApis['nombre'];
                                    $apellidoPaterno = $resultadosDatosApis['apellidoPaterno'];
                                    $apellidoMaterno = $resultadosDatosApis['apellidoMaterno'];
                                    $rut =  $rut;
                                    $dv =  $dv;
                                    $codigo =  NULL;
                                    $tipoPersona =  'natural';
                                    $estadoId =  1;
                                    $empresaId =  1;//Hacer que sea bariable
                                    $cobroId =  $cobroId;
                                    $nuevosContactos = '0';
                                    $contactoCel = '1';
                                    $contactoSms = '1';
                                    $contactoWsp = '1';
                                    $contactoEmail = '1';
                                    $sexoCodigo =  $resultadosDatosApis['sexo'];
                                    $sexo =  ($sexoCodigo == "1") ? "M" : "F";
                                    $fechaNacimiento =  $resultadosDatosApis['fechaNacimiento'];
                                    $codigoPais =  "CL";

                                    Cliente::createClienteFull($nombres, $apellidoPaterno, $apellidoMaterno, $rut, $dv, $codigo, $tipoPersona, $estadoId, $empresaId, $cobroId, $nuevosContactos, $contactoCel, $contactoSms, $contactoWsp, $contactoEmail, $sexoCodigo, $sexo, $fechaNacimiento, $codigoPais);
                                }

                            }else
                            {
                                Deuda::where("id", "=", $deudaId)->update(['estado_id' => '17']);
                                //ApisRut::where("rut", "=", $rut)->update(['estado' => '2', 'fecha' => NOW()]);
                            }



                        }else
                        {
                            //Registro el consumo de la API para control los volúmenes
                            $cliente = 'sura';
                            $nombre = 'api personas';
                            $codigo_1 = $rut;
                            $codigo_2 = $dv;
                            $codigo_3 = 'poblar base';
                            $endpoint = $ApiExternaUrl;
                            $fecha = NOW();
                            $resultado_estado = $status;
                            $resultado_texto = json_encode($datos);

                            ApisConsumo::create([
                                'cliente' => $cliente,
                                'nombre' => $nombre,
                                'codigo_1' => $codigo_1,
                                'codigo_2' => $codigo_2,
                                'codigo_3' => $codigo_3,
                                'endpoint' => $endpoint,
                                'fecha' => $fecha,
                                'resultado_estado' => $resultado_estado,
                                'resultado_texto' => $resultado_texto,
                            ]);

                        }

                    }//FIN: Si el Rut y el  Dv no son vacíos continúa a consumir la API

                }//Fin Foreach - Recorre los registros del resultado de la Query y Consumo la API
                
            }else
            {
                
                Log::build(['driver' => 'single', 'path' => storage_path('logs/apiSuraMsg_'.date('Ymd').'.log')])->info('poblarDatosSubnominaProceso: no existe Subnómina para procesar');
                return false;

            }

            Log::build(['driver' => 'single', 'path' => storage_path('logs/apiSuraMsg_'.date('Ymd').'.log')])->info('poblarDatosSubnominaProceso: fin de ejecución');
            return true;
        
        }catch(\Exception $e)
        {
            $msj = 'Excepción: ' . ExcepcionHelpers::getExcepcion($e);
            Log::build(['driver' => 'single', 'path' => storage_path('logs/apiSuraMsg_'.date('Ymd').'.log')])->info('poblarDatosSubnominaProceso: ' . $msj);
            return false;

        }
        
    } 

    public function poblarDatosSubnominaEspecialProceso($cliente, $nombreApi)
    {
        
        try{
        
            $matriz = [
                    ["id" => "41", "titulo" => "Sexo", "nombre"  => "disponible_7", "actualizar_campo" => "sexo"],
                    ["id" => "77", "titulo" => "Nombres", "nombre"  => "nombres_3", "actualizar_campo" => "nombre"],
                    ["id" => "78", "titulo" => "Apellido Paterno", "nombre"  => "apellidos_p_3", "actualizar_campo" => "apellidoPaterno"],
                    ["id" => "79", "titulo" => "Apellido Materno", "nombre"  => "apellidos_m_3", "actualizar_campo" => "apellidoMaterno"],
                    ["id"  => "91", "titulo" => "FecNacimiento", "nombre" => "fecha_4", "actualizar_campo" => "fechaNacimiento"]
            ];

            //$apiAcceso = ApisAcceso::where("cliente", "=", $cliente)->where("nombre", "=", $nombreApi)->first();
            $limit = 100;
            //$limit = 50;

            $token = $this->getToken($cliente, $nombreApi);

            //$idSubnomina = (int) $idSubnomina;
            //$subnomina = Subnomina::find($idSubnomina);
            $subnomina = true;

            //$matrizDatos = json_decode($matriz);
            $matrizDatos = $matriz;

            //if(!empty($subnomina))
            if($subnomina)                
            {

                $whereNull = [];

                //Genero Matriz Or Where
                foreach($matrizDatos as $dato)
                {
                    $whereNull[] = $dato['nombre'];
                }

                //Seleccionar Datos de tabla Deudas en estado 4, estado cambiado en ImportadorController método importarDebito línea 1740
                $deudas = Deuda::where("deudas.cobro_id", "=", 26)
                                ->whereNotNull("deudas.rut_3")
                                ->where(function($query) use ($whereNull){
                                    $query->orWhereNull($whereNull);
                                })
                                ->orderBy("deudas.cobro_id", "ASC")
                                ->orderBy("deudas.id", "ASC")
                                ->limit($limit)
                                ->get();

                //Recorre los registros del resultado de la Query y Consumo la API
                foreach($deudas as $deuda)
                {

                    $deudaId = $deuda->id;
                    $rut = $deuda->rut_3;
                    $dv = Rut::calcularDigitoVerificador($rut);
                    $cobroId = $deuda->cobro_id;

                    //Consumir API
                    $ApiExternaUrl = $this->ExternaUrl . $this->EndPoint. "/$rut/$dv";

                    //Si el Rut y el  Dv no son vacíos continúa a consumir la API
                    if(!empty($rut) && $dv != '')
                    {

                        $response = Http::withHeaders(
                        [
                            'Accept' => 'application/json',
                            'debug' => true,
                            'verifiy_host' => false,
                            'Api-Version' => '1.0',
                            'Cache-Control' => 'no-cache',
                            'Authorization' => 'Bearer ' . $token,
                            'Ocp-Apim-Subscription-Key' => $this->SubscriptionKey
                        ])
                        ->get($ApiExternaUrl);

                        //Recibo resultado de la API
                        $datos = $response->json();

                        //Recibo el status de la petición
                        $status = $response->status();                        
                        
                        //Convierto los resultados de Json a Matriz
                        //$resultadosDatosApis = json_decode($datos);
                        $resultadosDatosApis = $datos;

                        //dd($status, $resultadosDatosApis);

                        //Si la respuesta es exitosa ejecuto los siguientes procesos
                        if($status == 200)
                        {
                            //Registro el consumo de la API para control los volúmenes
                            $cliente = 'sura';
                            $nombre = 'api personas';
                            $codigo_1 = $rut;
                            $codigo_2 = $dv;
                            $codigo_3 = 'poblar base especial';
                            $endpoint = $ApiExternaUrl;
                            $fecha = NOW();
                            $resultado_estado = $status;
                            $resultado_texto = json_encode($datos);

                            ApisConsumo::create([
                                'cliente' => $cliente,
                                'nombre' => $nombre,
                                'codigo_1' => $codigo_1,
                                'codigo_2' => $codigo_2,
                                'codigo_3' => $codigo_3,
                                'endpoint' => $endpoint,
                                'fecha' => $fecha,
                                'resultado_estado' => $resultado_estado,
                                'resultado_texto' => $resultado_texto,
                            ]);

                            //Recorro los campos para construir el array UPDATE para actualizar los valores
                            $update = [];


                            $existeFechaNacimiento = array_key_exists('fechaNacimiento', $resultadosDatosApis);

                            if($existeFechaNacimiento)
                            {
                                foreach($matrizDatos as $matrizDato)
                                {
                                    $id = $matrizDato['id'];
                                    $titulo = $matrizDato['titulo'];
                                    $nombre = $matrizDato['nombre'];
                                    $actualizar_campo = $matrizDato['actualizar_campo'];

                                    if($actualizar_campo == 'sexo')
                                    {
                                        $update[$nombre] = ($resultadosDatosApis[$actualizar_campo] == '1') ? 'M' : 'F';
                                    }else
                                    {
                                        $update[$nombre] = $resultadosDatosApis[$actualizar_campo];
                                    }
                                }

                                //Genero la actualización
                                if(!empty($update))
                                {
                                    $update['estado_id'] = 7;//Finalizado

                                    Deuda::where("id", "=", $deudaId)->update($update);
                                    //ApisRut::where("rut", "=", $rut)->update(['estado' => '1', 'fecha' => NOW()]);

                                    $nombres = $resultadosDatosApis['nombre'];
                                    $apellidoPaterno = $resultadosDatosApis['apellidoPaterno'];
                                    $apellidoMaterno = $resultadosDatosApis['apellidoMaterno'];
                                    $rut =  $rut;
                                    $dv =  $dv;
                                    $codigo =  NULL;
                                    $tipoPersona =  'natural';
                                    $estadoId =  1;
                                    $empresaId =  1;//Hacer que sea bariable
                                    $cobroId =  $cobroId;
                                    $nuevosContactos = '0';
                                    $contactoCel = '1';
                                    $contactoSms = '1';
                                    $contactoWsp = '1';
                                    $contactoEmail = '1';
                                    $sexoCodigo =  $resultadosDatosApis['sexo'];
                                    $sexo =  ($sexoCodigo == "1") ? "M" : "F";
                                    $fechaNacimiento =  $resultadosDatosApis['fechaNacimiento'];
                                    $codigoPais =  "CL";

                                    Cliente::createClienteFull($nombres, $apellidoPaterno, $apellidoMaterno, $rut, $dv, $codigo, $tipoPersona, $estadoId, $empresaId, $cobroId, $nuevosContactos, $contactoCel, $contactoSms, $contactoWsp, $contactoEmail, $sexoCodigo, $sexo, $fechaNacimiento, $codigoPais);
                                }

                            }else
                            {
                                Deuda::where("id", "=", $deudaId)->update(['estado_id' => '17']);
                                //ApisRut::where("rut", "=", $rut)->update(['estado' => '2', 'fecha' => NOW()]);
                            }



                        }else
                        {
                            //Registro el consumo de la API para control los volúmenes
                            $cliente = 'sura';
                            $nombre = 'api personas';
                            $codigo_1 = $rut;
                            $codigo_2 = $dv;
                            $codigo_3 = 'poblar base';
                            $endpoint = $ApiExternaUrl;
                            $fecha = NOW();
                            $resultado_estado = $status;
                            $resultado_texto = json_encode($datos);

                            ApisConsumo::create([
                                'cliente' => $cliente,
                                'nombre' => $nombre,
                                'codigo_1' => $codigo_1,
                                'codigo_2' => $codigo_2,
                                'codigo_3' => $codigo_3,
                                'endpoint' => $endpoint,
                                'fecha' => $fecha,
                                'resultado_estado' => $resultado_estado,
                                'resultado_texto' => $resultado_texto,
                            ]);

                        }

                    }//FIN: Si el Rut y el  Dv no son vacíos continúa a consumir la API

                }//Fin Foreach - Recorre los registros del resultado de la Query y Consumo la API
                
            }else
            {
                
                Log::build(['driver' => 'single', 'path' => storage_path('logs/apiSuraMsg_'.date('Ymd').'.log')])->info('poblarDatosSubnominaProceso: no existe Subnómina para procesar');
                return false;

            }

            Log::build(['driver' => 'single', 'path' => storage_path('logs/apiSuraMsg_'.date('Ymd').'.log')])->info('poblarDatosSubnominaProceso: fin de ejecución');
            return true;
        
        }catch(\Exception $e)
        {
            $msj = 'Excepción: ' . ExcepcionHelpers::getExcepcion($e);
            Log::build(['driver' => 'single', 'path' => storage_path('logs/apiSuraMsg_'.date('Ymd').'.log')])->info('poblarDatosSubnominaProceso: ' . $msj);
            return false;

        }
        
    }     
    
    public function poblarDatosEspecial($cliente, $nombreApi, $offset = 0, $origen = NULL)
    {
        
        try{

            $apiAcceso = ApisAcceso::where("cliente", "=", $cliente)->where("nombre", "=", $nombreApi)->first();
            $limit = (empty($apiAcceso)) ? 120 : $apiAcceso->limit;
            $i = 1;
            $cliente = "sura";
            $nombreApi = "api personas";

            $token = $this->getToken($cliente, $nombreApi);

            $apisRuts = ApisRut::where("estado", "=", "0")->where("id", ">=", $offset)->limit($limit)->get();

            foreach($apisRuts as $apiRut)
            {
            
                $id = $apiRut->id;
                $rut = $apiRut->rut;
                $dv = (!empty($apiRut->dv)) ? $apiRut->dv :  Rut::calcularDigitoVerificador($rut);

                //Si el Rut y el  Dv no son vacíos continúa a consumir la API
                if(!empty($rut) && $dv != '')
                {

                    //Consumir API
                    $ApiExternaUrl = $this->ExternaUrl . $this->EndPoint. "$rut/$dv";

                    $response = Http::withHeaders(
                    [
                        'Accept' => 'application/json',
                        'debug' => true,
                        'verifiy_host' => false,
                        'Api-Version' => '1.0',
                        'Cache-Control' => 'no-cache',
                        'Authorization' => 'Bearer ' . $token,
                        'Ocp-Apim-Subscription-Key' => $this->SubscriptionKey
                    ])
                    ->get($ApiExternaUrl);

                    //Recibo resultado de la API
                    $datos = $response->json();

                    //Recibo el status de la petición
                    $status = $response->status();            
                    
                    $resultadosDatosApis = $datos;
                    
                    //Si la respuesta es exitosa ejecuto los siguientes procesos
                    if($status == 200)
                    {
                        //Registro el consumo de la API para control los volúmenes
                        $cliente = 'sura';
                        $nombre = 'api personas';
                        $codigo_1 = $rut;
                        $codigo_2 = $dv;
                        $codigo_3 = $origen;
                        $endpoint = $ApiExternaUrl;
                        $fecha = NOW();
                        $resultado_estado = $status;
                        $resultado_texto = json_encode($datos);

                        ApisConsumo::create([
                            'cliente' => $cliente,
                            'nombre' => $nombre,
                            'codigo_1' => $codigo_1,
                            'codigo_2' => $codigo_2,
                            'codigo_3' => $codigo_3,
                            'endpoint' => $endpoint,
                            'fecha' => $fecha,
                            'resultado_estado' => $resultado_estado,
                            'resultado_texto' => $resultado_texto,
                        ]);

                        $existeFechaNacimiento = array_key_exists('fechaNacimiento', $resultadosDatosApis);

                        if($existeFechaNacimiento)
                        {
                            $nombres = $resultadosDatosApis['nombre'];
                            $apellidoPaterno = $resultadosDatosApis['apellidoPaterno'];
                            $apellidoMaterno = $resultadosDatosApis['apellidoMaterno'];
                            $rut =  $rut;
                            $dv =  $dv;
                            $codigo =  NULL;
                            $tipoPersona =  'natural';
                            $estadoId =  1;
                            $empresaId =  1;//Hacer que sea bariable
                            $cobroId =  1;
                            $nuevosContactos = '0';
                            $contactoCel = '1';
                            $contactoSms = '1';
                            $contactoWsp = '1';
                            $contactoEmail = '1';
                            $sexoCodigo =  $resultadosDatosApis['sexo'];
                            $sexo =  ($sexoCodigo == "1") ? "M" : "F";
                            $fechaNacimiento =  $resultadosDatosApis['fechaNacimiento'];
                            $codigoPais =  "CL";
                            Cliente::createClienteFull($nombres, $apellidoPaterno, $apellidoMaterno, $rut, $dv, $codigo, $tipoPersona, $estadoId, $empresaId, $cobroId, $nuevosContactos, $contactoCel, $contactoSms, $contactoWsp, $contactoEmail, $sexoCodigo, $sexo, $fechaNacimiento, $codigoPais);
                            ApisRut::where("id", "=", $id)->update(['estado' => '1', 'fecha' => NOW()]);

                        }else
                        {
                            ApisRut::where("id", "=", $id)->update(['estado' => '2', 'fecha' => NOW()]);
                        }

                    }elseif($status == 500)
                    {
                        //Registro el consumo de la API para control los volúmenes
                        $cliente = 'sura';
                        $nombre = 'api personas';
                        $codigo_1 = $rut;
                        $codigo_2 = $dv;
                        $codigo_3 = $origen;
                        $endpoint = $ApiExternaUrl;
                        $fecha = NOW();
                        $resultado_estado = $status;
                        $resultado_texto = json_encode($datos);

                        ApisConsumo::create([
                            'cliente' => $cliente,
                            'nombre' => $nombre,
                            'codigo_1' => $codigo_1,
                            'codigo_2' => $codigo_2,
                            'codigo_3' => $codigo_3,
                            'endpoint' => $endpoint,
                            'fecha' => $fecha,
                            'resultado_estado' => $resultado_estado,
                            'resultado_texto' => $resultado_texto,
                        ]);

                        ApisRut::where("id", "=", $id)->update(['estado' => '2', 'fecha' => NOW()]);
                        
                    }else
                    {
                        //Registro el consumo de la API para control los volúmenes
                        $cliente = 'sura';
                        $nombre = 'api personas';
                        $codigo_1 = $rut;
                        $codigo_2 = $dv;
                        $codigo_3 = $origen;
                        $endpoint = $ApiExternaUrl;
                        $fecha = NOW();
                        $resultado_estado = $status;
                        $resultado_texto = json_encode($datos);

                        ApisConsumo::create([
                            'cliente' => $cliente,
                            'nombre' => $nombre,
                            'codigo_1' => $codigo_1,
                            'codigo_2' => $codigo_2,
                            'codigo_3' => $codigo_3,
                            'endpoint' => $endpoint,
                            'fecha' => $fecha,
                            'resultado_estado' => $resultado_estado,
                            'resultado_texto' => $resultado_texto,
                        ]);

                    }

                }//FIN: Si el Rut y el  Dv no son vacíos continúa a consumir la API

                $i++;
            }                

        
        }catch(\Exception $e)
        {
            $msj = 'Excepción: ' . ExcepcionHelpers::getExcepcion($e);
            Log::info($msj);
            return false;

        }
        
    }      
}