<?php

namespace App\Http\Controllers;

use App\Helpers\ExcepcionHelpers;
use App\Models\Subnomina;
use App\Models\Cobro;
use App\Models\DeudaAuditoria;
use App\Models\EnvioEmail;
use App\Models\EnvioEmailSeguimiento;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\DeudaImportar;
use App\Models\AgendaProceso;
use App\Models\Bitacora;
use App\Models\BitacoraTipo;
use App\Models\Contacto;
use App\Models\Debito;
use App\Models\Deuda;
use App\Models\Documento;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;

class SubnominaController extends Controller
{

    public function index($id)
    {
        $cobro = Cobro::where('id', $id)->first();
        return view('web.subnominas.index')->with('cobro_id', $id)->with('empresa_id', $cobro->empresa_id);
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
        $nombre = $file->getClientOriginalName();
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

    public function descarga($id)
    {
        $documento = Documento::find($id);
        $rutaArchivo = $documento->ruta.$documento->titulo;

        $id = $documento->id;
        $cobro_id = $documento->cobro_id;
        $Archivo = $documento->titulo;
        $poliza = $documento->parametro1;
        $rut = $documento->parametro2;
        $periodoArch = $documento->parametro3;
        $rut = $documento->rut;

            //INICIO Generar registro de bitácora
            $bitacoraTipo = BitacoraTipo::where("clasificacion", "=", "descarga-archivo-debito")->where("cobro_id", "=", $cobro_id)->first();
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
            ];
            Bitacora::createBitacora($datoBitacora);
            //FIN Generar registro de bitácora

       return ExportarExcel::descargarArchivo($rutaArchivo, $documento->titulo);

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
            
            $categoriaAgenda = "elimina subnómina";

            AgendaProceso::updateAgenda($IdAgenda, 16, 'Inicia proceso de eliminación.', 'inicio proceso', $categoriaAgenda);

            $idSubnomina = (int) $idSubnomina;
            $subnomina = Subnomina::find($idSubnomina);

            if(!empty($subnomina))
            {

                $totalNominasDetalles = $subnomina->nominasDetalles->count();

                if(($totalNominasDetalles > 0) && ( ($accion == "1") || ($accion == "2") ) )
                {

                    AgendaProceso::updateAgenda($IdAgenda, 16, 'Eliminando registros importados.', 'proceso', $categoriaAgenda);

                    foreach($subnomina->nominasDetalles as $nominaDetalle)
                    {
                        $nominaDetalle->delete();
                    }

                    AgendaProceso::updateAgenda($IdAgenda, 16, 'Se eliminan ' . number_format($totalNominasDetalles, 0, ',', '.') . ' registros.', 'proceso', $categoriaAgenda);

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
}