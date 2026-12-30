<?php

namespace App\Http\Controllers;

use App\Helpers\Columnas;
use App\Helpers\Rut;
use App\Models\Bitacora;
use App\Models\BitacoraTipo;
use App\Models\ClienteMedioPago;
use App\Models\Cobro;
use App\Models\CobroComprobante;
use App\Models\ComprobanteDetalle;
use App\Models\ComprobanteEncabezado;
use App\Models\Credito;
use App\Models\Debito;
use App\Models\Disco;
use App\Models\Documento;
use App\Models\Email;
use App\Models\EmailArchivo;
use App\Models\Indicadore;
use Barryvdh\DomPDF\Facade\Pdf;
use ConvertApi\ConvertApi;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class PdfController extends Controller
{
    public function reporteCaja($caja_id)
    {
        ini_set('memory_limit', '1024M');
        
        $detallesCreditos = ComprobanteDetalle::select(
            "comprobante_detalles.total_credito",
            "comprobante_detalles.documento",
            "comprobante_encabezados.medio_pago",
            "comprobante_encabezados.rut_pagador",
            "creditos.descripcion_movimiento",
            "creditos.fecha",
            "creditos.cta_cte",
        )
        ->leftJoin("comprobante_encabezados", "comprobante_encabezados.id", "comprobante_detalles.encabezado_id")
        ->leftJoin("creditos", "creditos.id", "comprobante_detalles.credito_id")
        ->where("comprobante_detalles.caja_id", $caja_id)
        ->where("comprobante_detalles.estado_id", 11)
        ->whereNotNull("comprobante_detalles.credito_id")
        ->get();

        // isPhpEnabled sólo en plantillas propias: lo usa la numeración de páginas (H-02).
        $pdf = Pdf::setpaper("A4", "portrait")->loadView("web.pdf.caja_pdf", compact("detallesCreditos"))->setOption('isPhpEnabled', true);
        $archivo = "Caja_".$caja_id.".pdf";
        //['print' => 4, 'modify' => 8, 'copy' => 16, 'add' => 32];
        //$pdf->setEncryption("154277277", "celestita", ['copy', 'print']);
        return $pdf->download($archivo);
        //$ruta = storage_path('app/public/PDF/Cajas/Caja_'.$caja_id.'.pdf');
        //$pdf->save($ruta);
        //return $ruta;

    }

    public function generarImagenaPDF($imagen1=NULL, $imagen2=NULL, $imagen3=NULL, $mandato=NULL, $cobro_id=NULL)
    {
        ini_set('memory_limit', '1024M');

        $ruta = public_path('archivos/imagenes/');
        
        //$mandato = 1001107;
        //$mandato = 1001111;
        //$mandato = 1001114;
        //$mandato = 1001130;
        //$mandato = 1001200;
        //$mandato = 1001174;
        $mandato = 1001224;
        $imagen1 = "cobro_1/Mandato_$mandato.jpg";
        $imagen2 = "cobro_1/CIAnverso_$mandato.jpg";
        $imagen3 = "cobro_1/CIReverso_$mandato.jpg";

        $datos = [
            'imagen1' => $imagen1,
            'imagen2' => $imagen2,
            'imagen3' => $imagen3,
        ];

        $archivo = $mandato.".pdf";
        $archivoTiff = $mandato.".tiff";
        $rutaGuardar = $ruta.$archivo;
        $rutaGuardarTiff = $ruta.$archivoTiff;

        $pdf = Pdf::loadView("web.pdf.imagen_a_tiff_pdf", compact("datos"));
        $pdf->save($rutaGuardar);

        
        ConvertApi::setApiCredentials('secret_fPxzzYLL6fMxgcaO');

        $result1 = ConvertApi::convert('tiff', [
            'File' => $rutaGuardar,
            'MultiPage' => true
            ], 
            'pdf'
        );
        $result1->saveFiles($ruta);

        return true;
    }

    public function generarComprobanteCobro($cobro_id, $subnomina_id, $periodo, $imprimirDetalle, $rutFiltro = NULL, $polizaFiltro = NULL)
    {
        ini_set('memory_limit', '1024M');

        $user = Auth::user();
        $tipo = 'salida';
        $categoria = 'empresa';
        $ruta = storage_path('app/public/cobro_'.$cobro_id.'/'.str_replace("-", "", $periodo).'/');
        $campoTitulos = array();
        $agrupa_select = array();
        $agrupa_query = array();
        $existeDirectorio = file_exists($ruta);
        $periodoArch = str_replace(array("/", "-"), "", $periodo);
        
        if(!$existeDirectorio)
        {
            mkdir($ruta, 0755);
        }

        $matrices = Columnas::getMatrizColumnas($cobro_id, $categoria, $tipo);
            $campoTitulos = $matrices['campoTitulos'];
            $agrupa_select = $matrices['agrupa_select'];
            $agrupa_query = $matrices['agrupa_query'];

        $cobroComprobante = CobroComprobante::where("cobro_id", "=", $cobro_id)->where("categoria", "=", "cobro")->first();
            $nombre = $cobroComprobante->nombre;
            $titulo = $cobroComprobante->titulo;
            $subtitulo = $cobroComprobante->subtitulo;
            $titulo_rut = $cobroComprobante->titulo_rut;
            $titulo_cliente = $cobroComprobante->titulo_cliente;
            $titulo_contrato = $cobroComprobante->titulo_contrato;
            $logo = $cobroComprobante->logo;
            $convenio = $cobroComprobante->convenio;
            $titulo_zona_detalle = $cobroComprobante->titulo_zona_detalle;
            $titulo_zona_pago = $cobroComprobante->titulo_zona_pago;
            $titulo_zona_uf_dia = $cobroComprobante->titulo_zona_uf_dia;
            $titulo_zona_uf_pesos = $cobroComprobante->titulo_zona_uf_pesos;
            $titulo_zona_uf_total = $cobroComprobante->titulo_zona_uf_total;
            $titulo_zona_total = $cobroComprobante->titulo_zona_total;
            $texto = $cobroComprobante->texto;

        $indicador = Indicadore::where("codigo", "=", "uf")->where("fecha", "=", date("Y-m-d"))->first();
            $tasaCambioPesos = $indicador->valor;
            $tasaCambioFecha = $indicador->fecha->format("d-m-Y");

        $clientesPeriodos = DB::table('deudas')
                                ->leftJoin("cliente_parametros", function($join) {
                                    $join->on("cliente_parametros.rut", "=", "deudas.rut")
                                            ->on("cliente_parametros.codigo", "=", "deudas.poliza");
                                })
                                ->select(
                                    DB::raw("DISTINCT deudas.poliza AS poliza"),
                                    DB::raw("CAST(deudas.rut AS SIGNED) as rut"),
                                    DB::raw("deudas.dv as dv"),
                                    DB::raw("deudas.razon_social as razon_social")
                                )
                                ->where('cliente_parametros.generar_comprobante', '=', 1)
                                ->where('deudas.cobro_id', '=', $cobro_id)
                                ->where('deudas.subnomina_id', '=', $subnomina_id)
                                ->where('deudas.periodo', '=', $periodo)
                                ->when(!empty($rutFiltro), fn ($query) => 
                                    $query->where("deudas.rut", "=", $rutFiltro)
                                )
                                ->when(!empty($polizaFiltro), fn ($query) => 
                                    $query->where("deudas.poliza", "=", $polizaFiltro)
                                )
                                ->get();
        
        $agrupa_query2 = $agrupa_query;
        array_push($agrupa_query2, "Prima");

        foreach($clientesPeriodos as $i => $clientesPeriodo)
        {
            $rutEmpresa = $clientesPeriodo->rut;
            $polizaEmpresa = $clientesPeriodo->poliza;
            $dvEmpresa = $clientesPeriodo->dv;
            $razonSocialEmpresa = $clientesPeriodo->razon_social;
            
            $deudas = DB::table('deudas')
                            ->select($agrupa_select)
                            ->where('deudas.cobro_id', $cobro_id)
                            ->where('deudas.subnomina_id', $subnomina_id)
                            ->where('deudas.periodo', $periodo)
                            ->where('deudas.poliza', $polizaEmpresa)
                            ->where("deudas.rut", $rutEmpresa)
                            ->groupBy($agrupa_query)
                            ->get();

            $debito = Debito::where("contrato", "=", $polizaEmpresa)->where("rut", "=", $rutEmpresa)->where("periodo", "=", $periodo)->first();

                if( !empty($debito) )
                {
                    $documento = $debito->folio_documento;
                    $rut = number_format($rutEmpresa, 0, ',', '.').'-'. Rut::obtieneDv($rutEmpresa);
                    $cliente = $debito->razon_social;
                    $poliza = $polizaEmpresa;
                    $holding = $debito->razon_social;
                    $intermediario = NULL;
                    $fechaVencimiento = $debito->vencimiento;
                    $primaTotalUf = ($debito->total / $tasaCambioPesos);
                    $primaTotalPesos = $debito->total;
                }else{
                    $documento = NULL;
                    $rut = NULL;
                    $cliente = NULL;
                    $poliza = NULL;
                    $holding = NULL;
                    $intermediario = NULL;
                    $fechaVencimiento = NULL;
                    $primaTotalUf = NULL;
                    $primaTotalPesos = NULL;
                }

                $datos = [
                    'imprimirDetalle' => $imprimirDetalle,
                    'nombre' => $nombre,
                    'titulo' => $titulo,
                    'subtitulo' => $subtitulo,
                    'titulo_rut' => $titulo_rut,
                    'titulo_cliente' => $titulo_cliente,
                    'titulo_contrato' => $titulo_contrato,
                    'convenio' => $convenio,
                    'logo' => $logo,
                    'titulo_zona_detalle' => $titulo_zona_detalle,
                    'titulo_zona_pago' => $titulo_zona_pago,
                    'titulo_zona_uf_dia' => $titulo_zona_uf_dia,
                    'titulo_zona_uf_pesos' => $titulo_zona_uf_pesos,
                    'titulo_zona_uf_total' => $titulo_zona_uf_total,
                    'titulo_zona_total' => $titulo_zona_total,
                    'texto' => $texto,
                    'tasaCambioPesos' => number_format($tasaCambioPesos, 2, ',', '.'),
                    'tasaCambioFecha' => $tasaCambioFecha,
                    'campos' => $agrupa_query2,
                    'titulos' => $campoTitulos,
                    //Personalización cliente
                    'documento' => $documento,
                    'rut' => $rut,
                    'cliente' => $cliente,
                    'poliza' => $poliza,
                    'holding' => $holding,
                    'intermediario' => $intermediario,
                    'fechaVencimiento' => $fechaVencimiento,
                    'primaTotalUf' => number_format($primaTotalUf, 2, ',', '.'),
                    'primaTotalPesos' => number_format($primaTotalPesos, 0, ',', '.'),
                    'deudas' => $deudas
                ];

                $archivo = $nombre."_".$polizaEmpresa."_".$rutEmpresa."_".$periodo.".pdf";
                $rutaGuardar = $ruta.$archivo;

                $pdf = Pdf::loadView("web.pdf.comprobante_cobro_pdf", compact("datos"))->setOption('isPhpEnabled', true); // numeración de páginas (plantilla propia)
                $pdf->save($rutaGuardar);

                $tamano = (filesize($rutaGuardar) / 1024);
                $cantidadDetalle = $deudas->count();

                Documento::insert([
                    'titulo' => $archivo,
                    'extension' => 'pdf',
                    'ruta' => $ruta,
                    'tamano' => $tamano,
                    'cantidad' => $cantidadDetalle,
                    'parametro1' => $polizaEmpresa,
                    'parametro2' => $rutEmpresa,
                    'parametro3' => $periodo,
                    'parametro4' => NULL,
                    'rut' => $rutEmpresa,
                    'modulo' => 'deuda',
                    'modulo_id' => $cobro_id,
                    'modulo_type' => 'App\Models\Deuda',
                    'user_id' => $user->id,
                    'cobro_id' => $cobro_id,
                    'empresa_id' => $user->empresa_id,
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
                    'glosa' => "Período: $periodoArch Cantidad: $cantidadDetalle Archivo: $archivo",
                    'parametro1' => $archivo,
                    'parametro2' => $periodoArch,
                    'parametro3' => $cantidadDetalle,
                    'parametro4' => NULL,
                    'rut' => $rutEmpresa,
                    'texto' => "Período: $periodoArch Cantidad: $cantidadDetalle Archivo: $archivo",
                    'clasificacion' => 'archivo',
                    'modulo' => 'deuda',
                    'modulo_id' => 1,
                    'modulo_type' => 'App\Models\Deuda',
                    'empresa_id' => $user->empresa_id,
                ];
                Bitacora::createBitacora($datoBitacora);
                //FIN Generar registro de bitácora

        }

        return true;
    }

    public function generarComprobantePago($cobro_id, $rutFiltro = NULL, $polizaFiltro = NULL)
    {

        ini_set('memory_limit', '1024M');

        $hoy = date("Y-m-d 00:00:00");
        $nomina = Cobro::find($cobro_id);
        $empresa_id = $nomina->empresa_id;
        $user = Auth::user();
        $user_id = (!empty($user)) ? $user->id : 1;

        $periodo = date("Ym01");
        $ruta = storage_path('app/public/cobro_'.$cobro_id.'/'.$periodo.'/');
        $existeDirectorio = file_exists($ruta);
        
        if(!$existeDirectorio)
        {
            mkdir($ruta, 0755);
        }

        $cobroComprobante = CobroComprobante::where("cobro_id", "=", $cobro_id)->where("categoria", "=", "pago")->first();
            $nombre = $cobroComprobante->nombre;
            $titulo = $cobroComprobante->titulo;
            $subtitulo = $cobroComprobante->subtitulo;
            $titulo_rut = $cobroComprobante->titulo_rut;
            $titulo_cliente = $cobroComprobante->titulo_cliente;
            $titulo_contrato = $cobroComprobante->titulo_contrato;
            $logo = $cobroComprobante->logo;
            $convenio = $cobroComprobante->convenio;
            $titulo_zona_detalle = $cobroComprobante->titulo_zona_detalle;
            $titulo_zona_pago = $cobroComprobante->titulo_zona_pago;
            $titulo_zona_uf_dia = $cobroComprobante->titulo_zona_uf_dia;
            $titulo_zona_uf_pesos = $cobroComprobante->titulo_zona_uf_pesos;
            $titulo_zona_uf_total = $cobroComprobante->titulo_zona_uf_total;
            $titulo_zona_total = $cobroComprobante->titulo_zona_total;
            $texto = $cobroComprobante->texto;

        $encabezados = ComprobanteEncabezado::where("created_at", ">=", $hoy)->limit(20)->get();

            foreach($encabezados as $i => $encabezado)
            {

                $matrizCreditos = [];
                $matrizDebitos = [];
                $encabezadoId = $encabezado->id;
                $rutEmpresa = $encabezado->rut_pagador;
                $dvEmpresa = $encabezado->dv_pagador;
                $razonSocialEmpresa = $encabezado->nombre_pagador;
                $encabezadoTotal = $encabezado->total_comprobante;

                $comprobanteDetalles = ComprobanteDetalle::where("encabezado_id", "=", $encabezadoId)->get();

                foreach($comprobanteDetalles as $i => $comprobanteDetalle)
                {
                    $creditoId = $comprobanteDetalle->credito_id;
                    $debitoId = $comprobanteDetalle->debito_id;

                    if( ($creditoId > 0) && empty($debitoId) )
                    {
                        array_push($matrizCreditos, $creditoId);
                    }

                    if( ($creditoId > 0) && ($debitoId > 0) )
                    {
                        array_push($matrizDebitos, $debitoId);
                    }

                }

                $debitos = Debito::whereIn("id", $matrizDebitos)->get();
                $creditos = Credito::whereIn("id", $matrizCreditos)->get();

                    $documento = NULL;
                    $rut = number_format($rutEmpresa, 0, ',', '.').'-'. Rut::obtieneDv($rutEmpresa);
                    $cliente = $debitos[0]->razon_social;
                    $poliza = $debitos[0]->contrato;
                    $holding = NULL;
                    $intermediario = NULL;
                    $fechaVencimiento = NULL;
                    $primaTotalUf = NULL;
                    $primaTotalPesos = number_format($encabezadoTotal, 0, ',', '.');

                    $datos = [
                        'imprimirDetalle' => 1,
                        'nombre' => $nombre,
                        'titulo' => $titulo,
                        'subtitulo' => $subtitulo,
                        'titulo_rut' => $titulo_rut,
                        'titulo_cliente' => $titulo_cliente,
                        'titulo_contrato' => $titulo_contrato,
                        'convenio' => $convenio,
                        'logo' => $logo,
                        'titulo_zona_detalle' => $titulo_zona_detalle,
                        'titulo_zona_pago' => $titulo_zona_pago,
                        'titulo_zona_uf_dia' => $titulo_zona_uf_dia,
                        'titulo_zona_uf_pesos' => $titulo_zona_uf_pesos,
                        'titulo_zona_uf_total' => $titulo_zona_uf_total,
                        'titulo_zona_total' => $titulo_zona_total,
                        'texto' => $texto,
                        'tasaCambioPesos' => NULL,
                        'tasaCambioFecha' => NULL,
                        'campos' => NULL,
                        'titulos' => NULL,
                        //Personalización cliente
                        'documento' => $documento,
                        'rut' => $rut,
                        'cliente' => $cliente,
                        'poliza' => $poliza,
                        'holding' => $holding,
                        'intermediario' => $intermediario,
                        'fechaVencimiento' => $fechaVencimiento,
                        'primaTotalUf' => NULL,
                        'primaTotalPesos' => NULL,
                        'debitos' => $debitos,
                        'creditos' => $creditos
                    ];

                    //$archivo = $nombre."_".$encabezadoId."_".$rutEmpresa."_".$fechaArchivo.".pdf";
                    $archivo = $nombre."_".$encabezadoId."_".$rutEmpresa.".pdf";
                    $rutaGuardar = $ruta.$archivo;

                    $pdf = Pdf::loadView("web.pdf.comprobante_pago_pdf", compact("datos"))->setOption('isPhpEnabled', true); // numeración de páginas (plantilla propia)
                    $pdf->save($rutaGuardar);

                    $existeArchivo = file_exists($rutaGuardar) ;

                    if($existeArchivo)
                    {
                        $tamano = (filesize($rutaGuardar) / 1024);
                        $datosDocumento = [
                            'titulo' => $archivo,
                            'extension' => 'pdf',
                            'ruta' => $ruta,
                            'tamano' => $tamano,
                            'cantidad' => $debitos->count(),
                            'parametro1' => $poliza,
                            'parametro2' => $rut,
                            'parametro3' => $periodo,
                            'parametro4' => 'Cantidad Créditos: '.$creditos->count(),
                            'rut' => $rutEmpresa,
                            'modulo' => 'comprobante',
                            'modulo_id' => $encabezadoId,
                            'modulo_type' => 'App\Models\ComprobanteEncabezado',
                            'user_id' => $user_id,
                            'cobro_id' => $cobro_id,
                            'empresa_id' => $empresa_id
                        ];
                        Documento::createDocumento($datosDocumento);
                    }
            }

        return true;
    }

    public static function generarEmailPDF($idEmail, $disk, $disco)
    {

        $email = Email::find($idEmail);

        $subruta = 'archivos/emails/';
        $ruta = public_path($subruta);
        $nombreArchivo = $email->id . '_detalle_email.pdf';
        $rutaDescarga = $ruta.$nombreArchivo;
        $rutaCarga = $subruta.$nombreArchivo;
        $cuerpo = empty($email->cuerpo) ? NULL : ($email->cuerpo);
        $asunto = empty($email->asunto) ? NULL : $email->asunto;

        try
        {

            $datos = ['cuerpo' => $cuerpo, 'asunto' => $asunto];
            $pdf = Pdf::loadView("web.pdf.requerimiento_email_pdf", $datos);
            //$pdf->setPaper('A4', 'landscape');
            $pdf->setPaper(array(0,0,792.00, 1224.00), 'landscape'); 
            $pdf->setOption(['dpi' => 180]);//landscape / portrait
            $pdf->setOption('margin-top', 3);
            $pdf->setOption('margin-bottom', 3);
            $pdf->setOption('isRemoteEnabled', true);
            $pdf->setOption('isHtml5ParserEnabled', true);
            // SEGURIDAD (H-02): el cuerpo viene de correos externos: nunca ejecutar PHP ni JavaScript.
            $pdf->setOption('isPhpEnabled', false);
            $pdf->setOption('isJavascriptEnabled', false);
            $pdf->save($rutaDescarga);

            $est = $disk->put($disco->ruta.$nombreArchivo, Storage::disk('raiz')->get($rutaCarga), 'public');
            Email::where("id", "=", $idEmail)->update(["pdf_email" => "2"]);

            $uid = $email->uid;
            $mensajeId = $email->mensaje_id;
            $idEmail = $email->id;
            $empresaId = $email->empresa_id;
            $cobroId = $email->cobro_id;
            $ruta = $disco->ruta;
            $extension = pathinfo($rutaDescarga, PATHINFO_EXTENSION);
            $type = mime_content_type($rutaDescarga);
            $size = filesize($rutaDescarga);
        
            unlink($rutaDescarga);

            $archivoExiste = EmailArchivo::where("nombre", "=", $nombreArchivo)->where("email_id", "=", $idEmail)->count();
        
                if( $archivoExiste === 0)
                {
                    EmailArchivo::createEmailArchivo($uid, $mensajeId, $ruta, $nombreArchivo, $extension, $type, $size, $idEmail, $empresaId, $cobroId);
                }

        }catch(Exception $e)
        {
    
            $mensaje = $e->getMessage().PHP_EOL.$e->getLine().PHP_EOL.$e->getFile().PHP_EOL.$e->getTraceAsString();

            Log::info("Error Email ID: " . $idEmail);
            Log::info("Mensaje: " . $mensaje);
            
        }

        return $rutaDescarga;
    }

    public static function generarEmailHTML($idEmail, $disk, $disco)
    {

        $email = Email::find($idEmail);

        $subruta = 'archivos/emails/';
        $ruta = public_path($subruta);
        $nombreArchivo = $email->id . '_detalle_email.html';
        $rutaDescarga = $ruta.$nombreArchivo;
        $rutaCarga = $subruta.$nombreArchivo;
        $cuerpo = empty($email->cuerpo) ? NULL : ($email->cuerpo);
        $asunto = empty($email->asunto) ? NULL : $email->asunto;

        try
        {

            try{

                $contenido = iconv("UTF-8", "ISO-8859-1", $cuerpo);

            }catch(Exception $e1)
            {
                $contenido = utf8_decode($cuerpo);

            }

            $disk->put($disco->ruta.$nombreArchivo, $contenido, 'public');

            Email::where("id", "=", $idEmail)->update(["pdf_email" => "2"]);

            $uid = $email->uid;
            $mensajeId = $email->mensaje_id;
            $idEmail = $email->id;
            $empresaId = $email->empresa_id;
            $cobroId = $email->cobro_id;
            $ruta = $disco->ruta;
            $extension = pathinfo($rutaDescarga, PATHINFO_EXTENSION);
            $type = mime_content_type($rutaDescarga);
            $size = filesize($rutaDescarga);
        
            unlink($rutaDescarga);

            $archivoExiste = EmailArchivo::where("nombre", "=", $nombreArchivo)->where("email_id", "=", $idEmail)->count();
        
                if( $archivoExiste === 0)
                {
                    EmailArchivo::createEmailArchivo($uid, $mensajeId, $ruta, $nombreArchivo, $extension, $type, $size, $idEmail, $empresaId, $cobroId);
                }

        }catch(Exception $e)
        {
    
            $mensaje = $e->getMessage();

            Log::info("Error Email ID: " . $idEmail);
            Log::info("Mensaje: " . $mensaje);
            
        }

        return $rutaDescarga;

    }    

    public function generarComprobantePDFDescuentoPlanilla($medioPagoClienteId, $disk, $ruta)
    {

        $medioPagoCliente = ClienteMedioPago::with(['user', 'estado', 'medio_pago', 'cliente', 'suscripcion', 'pagable'])->where("id", "=", $medioPagoClienteId)->first();

        $rutaDescarga = Storage::disk('raiz')->path($ruta);

        $appCliente = config('app.cliente');
        $rutPersona = number_format($medioPagoCliente->cliente->rut, 0, ',', '.') . '-' . strtoupper($medioPagoCliente->cliente->dv);
        $paterno = $medioPagoCliente->cliente->apellidos;
        $materno = $medioPagoCliente->cliente->apellido_materno;
        $nombres = $medioPagoCliente->cliente->nombres;
        $fechaNacimiento = $medioPagoCliente->cliente->fecha_nacimiento;
        $montoDescuento = number_format($medioPagoCliente->monto, 0, ',', '.');
        $codigoContrato = NULL;
        $rutEmpresa = number_format($medioPagoCliente->pagable->rut, 0, ',', '.') . '-' . strtoupper($medioPagoCliente->pagable->dv);
        $razonSocial = $medioPagoCliente->pagable->razon_social;
        $emailEmpresa = $medioPagoCliente->pagable->email;
        $logo = config('app.logo_cliente');

        $datos = [
            'cliente' => $appCliente,
            'rutPersona' => $rutPersona,
            'paterno' => $paterno,
            'materno' => $materno,
            'nombres' => $nombres,
            'fechaNacimiento' => $fechaNacimiento,
            'montoDescuento' => $montoDescuento,
            'codigoContrato' => $codigoContrato,
            'rutEmpresa' => $rutEmpresa,
            'razonSocial' => $razonSocial,
            'emailEmpresa' => $emailEmpresa,
            'logo' => $logo,
        ];

        $pdf = Pdf::loadView("web.pdf.comprobante_descuento_planilla", compact("datos"))->setPaper('letter', 'portrait')->setOption(['dpi' => 180])->setOption('isPhpEnabled', true); // numeración de páginas (plantilla propia)//landscape / portrait
        $pdf->save(storage_path("app/public/".$ruta));

    } 
}