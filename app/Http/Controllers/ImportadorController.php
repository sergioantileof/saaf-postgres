<?php

namespace App\Http\Controllers;

use Exception;
use App\Class\ActualizacionEstadosDeudasClass;
use App\Class\HelpersClass;
use App\Class\NotificacionesClass;
use Illuminate\Http\Request;
use App\Class\AsignacionCarteraClass;
use App\Class\ClienteClass;
use App\Class\BrevoComunicacion;
use App\Class\DebitoClass;
use App\Class\OrigenHistoricoClass;
use App\Class\PolizaClass;
use App\Class\SubNominaClass;
use App\Helpers\CartolaHelpers;
use App\Helpers\ExcelHelpers;
use App\Helpers\ExcepcionHelpers;
use App\Helpers\Fechas;
use App\Helpers\Rut;
use App\Imports\ContactosImportar;
use App\Imports\Deuda3Importar;
use App\Imports\DeudaImportar;
use App\Imports\DeudaMultipleImportarMain;
use App\Imports\DeudaTxtAnchoFijoImportar;
use App\Imports\RendicionTxtAnchoFijoImportar;
use App\Imports\DeudaTxtImportar;
use App\Imports\Mandatos\UniversoMandatosImportar;
use App\Imports\Mandatos\UniversoMandatosImportarBancoChile;
use App\Imports\RendicionTxtImportar;
use App\Imports\RespuestaRecaudacionImportar;
use App\Jobs\CargaArchivoDebitoFtp;
use App\Models\Importador;
use App\Models\Cobro;
use App\Models\RendicionRecaudador;
use App\Models\EnvioEmail;
use App\Models\EnvioEmailSeguimiento;
use App\Models\AgendaProceso;
use App\Models\Bitacora;
use App\Models\BitacoraProceso;
use App\Models\BitacoraTipo;
use App\Models\Cartola;
use App\Models\CartolaUser;
use App\Models\Cliente;
use App\Models\ColumnaNomina;
use App\Models\Configuracion;
use App\Models\ConfiguracionesGlobal;
use App\Models\Contacto;
use App\Models\Credito;
use App\Models\Deuda;
use App\Models\Disco;
use App\Models\Poliza;
use App\Models\Proceso;
use App\Models\ProcesoSeleccionado;
use App\Models\ProcesoUser;
use App\Models\Rendicion;
use App\Models\RendicionEncabezado;
use App\Models\Subnomina;
use App\Models\User;
use App\Models\UserAcceso;
use App\Models\UserCodigo;
use App\Models\UserRendicion;
use App\Services\Importador\CreaRequerimientoFormulario;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use App\Traits\DiscoConexion;

class ImportadorController extends Controller
{
    use DiscoConexion;

    public function importarContactosWSM(int $IdAgenda, string $archivo, int $cobro_id)
    {

        AgendaProceso::updateAgenda($IdAgenda, 16, 'Proceso iniciado');

        $DominiosOmitidos = ["@metlife.cl", "@howdenpatagonia.cl", "@metlifeexternos.cl", "@volvek.cl"];

        $cobros = Cobro::where('id', $cobro_id)->first();

        $disco = Disco::where('proceso_id', "=", 5)->first();

        if( $disco->driver == 'sftp'){
    
            $disk = Storage::build([
                'driver' => $disco->driver,
                'host' => $disco->url,
                'username' => $disco->nombre,
                'password' => Crypt::decryptString($disco->clave),
                'port' => $disco->puerto,
                'root' => $disco->ruta,
                'timeout' => $disco->tiempo,
            ]);
    
        }elseif( $disco->driver == 's3'){
    
            $disk = Storage::build([
                'driver' => $disco->driver,
                'key' => $disco->key,
                'secret' => Crypt::decryptString($disco->clave),
                'region' => $disco->region,
                'bucket' => $disco->nombre,
                'url' => $disco->url
            ]);
    
        }

        $rutaS3 = $disco->ruta;
        $archivoS3 = $archivo;
        $rutaBusquedaS3 = $rutaS3.'/'.$archivoS3;
        $rutaDescarga = 'cobro_'.$cobro_id.'/';
        $archivoSalida = str_replace(".xlsx", "_Modificado.xlsx", $archivo);

        $descarga = Storage::disk('public')->put($rutaDescarga.$archivo, $disk->get($rutaBusquedaS3));
        $importar = Storage::disk('public')->path($rutaDescarga.$archivo);

        //Importo el archivo y guardo los datos en la colección $datos
        $datos = Excel::toCollection(new DeudaImportar, $importar);

        AgendaProceso::updateAgenda($IdAgenda, 16, 'Importando datos');

        $styleHead = [
                        'font' => [ 'bold' => true ],
                        'fill' => [ 'fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '73cafc'] ],
                    ];
        $styleAllBordes = [
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                                'color' => ['rgb' => '000000'],
                            ],
                        ],
                    ];

        $excel = new Spreadsheet();
        $excel->getProperties()->setCreator("K-LEU SpA")->setLastModifiedBy("K-LEU SpA")->setTitle("Excel Contactos")
                                                        ->setSubject("Contactos")->setDescription("Contactos");
        
        $hoja1 = $excel->getActiveSheet();
        $hoja1->setTitle("Contactos");

        //Se imprimen los títulos de la nómina
        $hoja1->setCellValue(ExcelHelpers::columnaFila(0, 1), "POLIZA");//A
        $hoja1->setCellValue(ExcelHelpers::columnaFila(1, 1), "CORREDOR");//A
        $hoja1->setCellValue(ExcelHelpers::columnaFila(2, 1), "NOMBRECORREDOR");//B
        $hoja1->setCellValue(ExcelHelpers::columnaFila(3, 1), "EMAIL");//C
        $hoja1->setCellValue(ExcelHelpers::columnaFila(4, 1), "RUTCONTRATANTE");//D
        $hoja1->setCellValue(ExcelHelpers::columnaFila(5, 1), "NOMBRECONTRATANTE");//E
        $hoja1->setCellValue(ExcelHelpers::columnaFila(6, 1), "VIGENTE");//F
        $hoja1->setCellValue(ExcelHelpers::columnaFila(7, 1), "DIRECCION");//G
        $hoja1->setCellValue(ExcelHelpers::columnaFila(8, 1), "CIUDAD");//H
        $hoja1->setCellValue(ExcelHelpers::columnaFila(9, 1), "TELEFONO");//I
        $hoja1->setCellValue(ExcelHelpers::columnaFila(10, 1), "NOMBRECONTACTO");//K
        $hoja1->setCellValue(ExcelHelpers::columnaFila(11, 1), "AQUIEN");//L
        $hoja1->setCellValue(ExcelHelpers::columnaFila(12, 1), "CANALDEVENTA");//M
        $hoja1->setCellValue(ExcelHelpers::columnaFila(13, 1), "ORIGEN");//N
        $hoja1->setCellValue(ExcelHelpers::columnaFila(14, 1), "EXISTECLIENTE");//O
        $hoja1->setCellValue(ExcelHelpers::columnaFila(15, 1), "EXISTEEMAIL");//P

        $filaExcel = 2;

        foreach($datos[0] as $f => $fila){

            if($f > 0)
            {
                $POLIZA = $fila[0];
                $CORREDOR = $fila[1];
                $NOMBRECORREDOR = $fila[2];
                $EMAILDESTCOBRANZA = $fila[3];
                $RUTCONTRATANTE = $fila[4];
                $NOMBRECONTRATANTE = $fila[5];
                $EMAILCONTRATANTE = $fila[6];
                $VIGENTE = $fila[7];
                $DIRECCION = $fila[8];
                $CIUDAD = $fila[9];
                $TELEFONO = $fila[10];
                $NOMBRECONTACTO = $fila[11];
                $AQUIEN = $fila[12];
                $CANALVENTA = $fila[13];

                $EmailsCobranzas = explode(";", $EMAILDESTCOBRANZA);
                $EmailsContratantes = explode(";", $EMAILCONTRATANTE);

                $EXISTECLIENTE = Cliente::where("clientes.rut", "=", $RUTCONTRATANTE)->count();

                foreach ($EmailsCobranzas as $i => $EmailCobranza){
                    $Posicion = strpos($EmailCobranza, "@");
                    $Dominio = substr(trim($EmailCobranza), $Posicion);
                    $DominioExiste = in_array($Dominio, $DominiosOmitidos);
                    if($DominioExiste == false){
                        $EXISTEEMAILCOB = Contacto::where("contactos.codigo", "=", $POLIZA)->where("contactos.valor", "=", trim($EmailCobranza))->count();
                        $hoja1->setCellValue(ExcelHelpers::columnaFila(0, $filaExcel), trim($POLIZA));
                        $hoja1->setCellValue(ExcelHelpers::columnaFila(1, $filaExcel), $CORREDOR);
                        $hoja1->setCellValue(ExcelHelpers::columnaFila(2, $filaExcel), $NOMBRECORREDOR);
                        $hoja1->setCellValue(ExcelHelpers::columnaFila(3, $filaExcel), trim($EmailCobranza));
                        $hoja1->setCellValue(ExcelHelpers::columnaFila(4, $filaExcel), $RUTCONTRATANTE);
                        $hoja1->setCellValue(ExcelHelpers::columnaFila(5, $filaExcel), $NOMBRECONTRATANTE);
                        $hoja1->setCellValue(ExcelHelpers::columnaFila(6, $filaExcel), $VIGENTE);
                        $hoja1->setCellValue(ExcelHelpers::columnaFila(7, $filaExcel), $DIRECCION);
                        $hoja1->setCellValue(ExcelHelpers::columnaFila(8, $filaExcel), $CIUDAD);
                        $hoja1->setCellValue(ExcelHelpers::columnaFila(9, $filaExcel), $TELEFONO);
                        $hoja1->setCellValue(ExcelHelpers::columnaFila(10, $filaExcel), $NOMBRECONTACTO);
                        $hoja1->setCellValue(ExcelHelpers::columnaFila(11, $filaExcel), $AQUIEN);
                        $hoja1->setCellValue(ExcelHelpers::columnaFila(12, $filaExcel), $CANALVENTA);
                        $hoja1->setCellValue(ExcelHelpers::columnaFila(13, $filaExcel), 'Cobranza');
                        $hoja1->setCellValue(ExcelHelpers::columnaFila(14, $filaExcel), $EXISTECLIENTE);
                        $hoja1->setCellValue(ExcelHelpers::columnaFila(15, $filaExcel), $EXISTEEMAILCOB);
                        $filaExcel++;
                        $EXISTEEMAILCOB = NULL;
                    }
                }

                foreach ($EmailsContratantes as $i => $EmailContratante){
                    $Posicion = strpos($EmailContratante, "@");
                    $Dominio = substr(trim($EmailContratante), $Posicion);
                    $DominioExiste = in_array($Dominio, $DominiosOmitidos);
                    if($DominioExiste == false){
                        $EXISTEEMAILCON = Contacto::where("contactos.codigo", "=", $POLIZA)->where("contactos.valor", "=", trim($EmailContratante))->count();
                        $hoja1->setCellValue(ExcelHelpers::columnaFila(0, $filaExcel), trim($POLIZA));
                        $hoja1->setCellValue(ExcelHelpers::columnaFila(1, $filaExcel), $CORREDOR);
                        $hoja1->setCellValue(ExcelHelpers::columnaFila(2, $filaExcel), $NOMBRECORREDOR);
                        $hoja1->setCellValue(ExcelHelpers::columnaFila(3, $filaExcel), trim($EmailContratante));
                        $hoja1->setCellValue(ExcelHelpers::columnaFila(4, $filaExcel), $RUTCONTRATANTE);
                        $hoja1->setCellValue(ExcelHelpers::columnaFila(5, $filaExcel), $NOMBRECONTRATANTE);
                        $hoja1->setCellValue(ExcelHelpers::columnaFila(6, $filaExcel), $VIGENTE);
                        $hoja1->setCellValue(ExcelHelpers::columnaFila(7, $filaExcel), $DIRECCION);
                        $hoja1->setCellValue(ExcelHelpers::columnaFila(8, $filaExcel), $CIUDAD);
                        $hoja1->setCellValue(ExcelHelpers::columnaFila(9, $filaExcel), $TELEFONO);
                        $hoja1->setCellValue(ExcelHelpers::columnaFila(10, $filaExcel), $NOMBRECONTACTO);
                        $hoja1->setCellValue(ExcelHelpers::columnaFila(11, $filaExcel), $AQUIEN);
                        $hoja1->setCellValue(ExcelHelpers::columnaFila(12, $filaExcel), $CANALVENTA);
                        $hoja1->setCellValue(ExcelHelpers::columnaFila(13, $filaExcel), 'Contratante');
                        $hoja1->setCellValue(ExcelHelpers::columnaFila(14, $filaExcel), $EXISTECLIENTE);
                        $hoja1->setCellValue(ExcelHelpers::columnaFila(15, $filaExcel), $EXISTEEMAILCON);
                        $filaExcel++;
                        $EXISTEEMAILCON = NULL;
                    }
                }
            }
        }

        $excel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
        $excel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
        $excel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
        $excel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
        $excel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
        $excel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
        $excel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
        $excel->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
        $excel->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
        $excel->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);
        $excel->getActiveSheet()->getColumnDimension('K')->setAutoSize(true);
        $excel->getActiveSheet()->getColumnDimension('L')->setAutoSize(true);
        $excel->getActiveSheet()->getColumnDimension('M')->setAutoSize(true);
        $excel->getActiveSheet()->getColumnDimension('N')->setAutoSize(true);
        $excel->getActiveSheet()->getColumnDimension('O')->setAutoSize(true);
        $excel->getActiveSheet()->getColumnDimension('P')->setAutoSize(true);

        //Aplicar estilos
        $columnaFinal = 15;
        $hoja1->getStyle('A1:'.ExcelHelpers::columnaFila($columnaFinal, 1))->applyFromArray($styleHead);
        $hoja1->getStyle('A1:'.ExcelHelpers::columnaFila($columnaFinal, $filaExcel-1))->applyFromArray($styleAllBordes);

        $writer = IOFactory::createWriter($excel, 'Xlsx');

        $rutaGuardado = storage_path("app/public/".$rutaDescarga.$archivoSalida);
        $writer->save($rutaGuardado);

        //$upload = $disk->put($rutaBusquedaS3, Storage::disk('public')->get($rutaGuardado));
        //$rutaGuardado = $rutaBusquedaS3;
        //unlink($rutaGuardado);

        AgendaProceso::updateAgenda($IdAgenda, 7, 'Proceso finalizado con éxito, se procesaron ' . $f . ' registros.\n\nArchivo guardado en ruta: ' . $rutaGuardado);

    }

    public function importarContactos(int $IdAgenda, string $archivo, int $cobro_id, string $matriz)
    {

        $CategoriaAgendaProceso = 'importar contactos';

        AgendaProceso::updateAgenda($IdAgenda, 16, 'Proceso iniciado', 'inicio', $CategoriaAgendaProceso);

        $disk = Storage::class;
        $disco = Disco::where('proceso_id', "=", 5)->first();

        $matriz = json_decode($matriz);

        $agendaId = $IdAgenda;
        $tratamiento = $matriz->tratamiento;
        $indiceRut = $matriz->indice_rut;
        $formatoRut = $matriz->formato_rut;
        $indiceContactos = $matriz->indice_contactos;
        $importarCelulares = $matriz->celulares;
        $importarFijos = $matriz->fijos;
        $importarEmails = $matriz->emails;
        $nivelAlacenamiento = $matriz->nivel_alacenamiento;

        try{

            AgendaProceso::updateAgenda($IdAgenda, 16, 'Seleccionando disco', 'almacenamiento', $CategoriaAgendaProceso);

            if( $disco->driver == 'sftp')
            {
        
                $disk = Storage::build([
                    'driver' => $disco->driver,
                    'host' => $disco->url,
                    'username' => $disco->nombre,
                    'password' => Crypt::decryptString($disco->clave),
                    'port' => $disco->puerto,
                    'root' => $disco->ruta,
                    'timeout' => $disco->tiempo,
                ]);
        
            }elseif( $disco->driver == 's3')
            {
        
                $disk = Storage::build([
                    'driver' => $disco->driver,
                    'key' => $disco->key,
                    'secret' => Crypt::decryptString($disco->clave),
                    'region' => $disco->region,
                    'bucket' => $disco->nombre,
                    'url' => $disco->url
                ]);
        
            }

        }catch(Exception $e)
        {
            
            $msj = 'Disco: ' . ExcepcionHelpers::getExcepcion($e);
            AgendaProceso::updateAgenda($IdAgenda, 17, $msj, 'error', $CategoriaAgendaProceso);

        }

        try{

            $rutaS3 = $disco->ruta;
            $archivoS3 = $archivo;
            $rutaBusquedaS3 = $rutaS3.'/'.$archivoS3;
            $rutaDescarga = 'contactos/'.$cobro_id.'/';

            AgendaProceso::updateAgenda($IdAgenda, 16, 'Inicia descarga de archivo', 'descarga', $CategoriaAgendaProceso);

            $descarga = Storage::disk('public')->put($rutaDescarga.$archivo, $disk->get($rutaBusquedaS3));

            if($descarga)
            {

                AgendaProceso::updateAgenda($IdAgenda, 16, 'Finaliza descarga de archivo', 'descarga', $CategoriaAgendaProceso);

                $importar = Storage::disk('public')->path($rutaDescarga.$archivo);
                //$importar = $disk->path($rutaBusquedaS3);

                $ejecutar = new ContactosImportar($agendaId, $cobro_id, $tratamiento, $indiceRut, $formatoRut, $indiceContactos, $importarCelulares, $importarFijos, $importarEmails, $nivelAlacenamiento, $CategoriaAgendaProceso);
                Excel::import($ejecutar, $importar);
                $Celulares = $ejecutar->getContarCelular();
                $Fijos = $ejecutar->getContarFijo();
                $Emails = $ejecutar->getContarEmail();


                $msj  = 'Proceso finalizado con éxito, se procesaron:';
                $msj .= '<ul>';
                $msj .= '<li>Celulares: ' . $Celulares . '</li>';
                $msj .= '<li>Fijos: ' . $Fijos . '</li>';
                $msj .= '<li>Emails: ' . $Emails . '</li>';
                $msj .= '</ul>';
                
                Storage::disk('public')->delete($rutaDescarga.$archivo);

                AgendaProceso::updateAgenda($IdAgenda, 7, $msj, 'termino', $CategoriaAgendaProceso);

            }else
            {

                AgendaProceso::updateAgenda($IdAgenda, 7, 'No se puedo ejecutar el proceso dado que falló la descarga del archivo', 'termino', $CategoriaAgendaProceso);

            }


        }catch(Exception $e)
        {
            
            $msj = 'Importador: ' . ExcepcionHelpers::getExcepcion($e);
            AgendaProceso::updateAgenda($IdAgenda, 17, $msj, 'error', $CategoriaAgendaProceso);

        }

    }

    public function importarDocumentoColectivo(int $IdAgenda, string $fecha, int $cobro_id)
    {

        $userAgenda = AgendaProceso::getEmailUserAgendaId($IdAgenda);
        $userEmail = $userAgenda["email"];
        $userNombre = $userAgenda["nombre"];
        $userId = $userAgenda["id"];
        $userEmpresaId = $userAgenda["empresa_id"];

        $emailProceso = new BrevoComunicacion();
        $emailProceso->setTemplateHTML(1);
        $emailProceso->setContenidoVariable(['{V1}', '{V2}', '{V3}', '{V4}', '{V5}', '{V6}', '{V7}', '{V8}', '{V9}', '{V10}']);
        $emailProceso->setTags(['PROCESOS']);
        $emailProceso->setAsunto('Lectura documentos colectivo fecha ' . $fecha);
        $emailProceso->setContenidoValores(['Proceso: ', 'Lectura documentos colectivo', 'Fecha: ', $fecha, 'Estado: ', 'Iniciado', 'Fecha: ', date('d-m-Y H:i:s'), 'Cliente: ', env('APP_CLIENTE')]);
        $emailProceso->setTo($userEmail, $userNombre);
        $emailProceso->enviarEmailBrevo();

        AgendaProceso::updateAgenda($IdAgenda, 16, 'Proceso iniciado', 'proceso', 'formularios');

        $ruts = [];
        $rutaFecha = str_replace(['-', '/'], ['', ''], $fecha);
        $rutaLectura = $rutaFecha;
        $discoRutaLocal = 'archivos/formularios/';

        $matrizExtensiones = ["xlsx", "xls", "csv", "pdf", "gif", "jpg", "jpeg", "tiff", "png", "txt", "doc", "docx", "zip", "msg", "undefined", "ndefined"];

        AgendaProceso::updateAgenda($IdAgenda, 16, 'Seleccionando configuraciones', 'proceso', 'formularios');

        //Selecciono la nómina configurada
        $config = Configuracion::getConfiguraciones($cobro_id, [26]);
        $idDiscoAlmacenamiento = (isset($config['idDiscoAlmacenamiento']) && !empty($config['idDiscoAlmacenamiento']['valor'])) ? $config['idDiscoAlmacenamiento']['valor'] : NULL;
        $metodoProcesamiento = (isset($config['metodoProcesamiento']) && !empty($config['metodoProcesamiento']['valor'])) ? $config['metodoProcesamiento']['valor'] : NULL;//digitacion,requerimiento
        $idDiscoDestino = (isset($config['idDiscoDestino']) && !empty($config['idDiscoDestino']['valor'])) ? $config['idDiscoDestino']['valor'] : NULL;
        $usuarioCasillaEmail = (isset($config['usuarioCasillaEmail']) && !empty($config['usuarioCasillaEmail']['valor'])) ? $config['usuarioCasillaEmail']['valor'] : NULL;;
        $idCasillaEmail = (isset($config['idCasillaEmail']) && !empty($config['idCasillaEmail']['valor'])) ? $config['idCasillaEmail']['valor'] : NULL;

        AgendaProceso::updateAgenda($IdAgenda, 16, 'Validando configuraciones', 'proceso', 'formularios');

        if(empty($idDiscoAlmacenamiento) || !is_numeric($idDiscoAlmacenamiento))
        {
            AgendaProceso::updateAgenda($IdAgenda, 17, 'Error: el Id del disco de lectura está vacío para la nómina ' . $cobro_id, 'proceso', 'formularios');
            $emailProceso->setContenidoValores(['Proceso: ', 'Lectura documentos colectivo', 'Fecha: ', $fecha, 'Estado: ', 'Error: el Id del disco de lectura está vacío para la nómina ' . $cobro_id, 'Fecha: ', date('d-m-Y H:i:s'), 'Cliente: ', env('APP_CLIENTE')]);
            $emailProceso->setTo($userEmail, $userNombre);
            $emailProceso->enviarEmailBrevo();
            return false;
        }

        if(empty($metodoProcesamiento))
        {
            AgendaProceso::updateAgenda($IdAgenda, 17, 'Error: el método de procesamiento está vacío para la nómina ' . $cobro_id, 'proceso', 'formularios');            
            $emailProceso->setContenidoValores(['Proceso: ', 'Lectura documentos colectivo', 'Fecha: ', $fecha, 'Estado: ', 'Error: el método de procesamiento está vacío para la nómina ' . $cobro_id, 'Fecha: ', date('d-m-Y H:i:s'), 'Cliente: ', env('APP_CLIENTE')]);
            $emailProceso->setTo($userEmail, $userNombre);
            $emailProceso->enviarEmailBrevo();
            return false;
        }
        
        if(empty($idDiscoDestino) || !is_numeric($idDiscoDestino))
        {
            AgendaProceso::updateAgenda($IdAgenda, 17, 'Error: el Id del disco de destino está vacío para la nómina ' . $cobro_id, 'proceso', 'formularios');            
            $emailProceso->setContenidoValores(['Proceso: ', 'Lectura documentos colectivo', 'Fecha: ', $fecha, 'Estado: ', 'Error: el Id del disco de destino está vacío para la nómina ' . $cobro_id, 'Fecha: ', date('d-m-Y H:i:s'), 'Cliente: ', env('APP_CLIENTE')]);
            $emailProceso->setTo($userEmail, $userNombre);
            $emailProceso->enviarEmailBrevo();
            return false;
        }
        
        if(empty($usuarioCasillaEmail) && ($metodoProcesamiento == 'requerimiento') )
        {
            AgendaProceso::updateAgenda($IdAgenda, 17, 'Error: el método de procesamiento está vacío para la nómina ' . $cobro_id, 'proceso', 'formularios');            
            $emailProceso->setContenidoValores(['Proceso: ', 'Lectura documentos colectivo', 'Fecha: ', $fecha, 'Estado: ', 'Error: el Usuario Casilla Email está vacío pero es requerido dado que se procesa por requerimientos para la nómina ' . $cobro_id, 'Fecha: ', date('d-m-Y H:i:s'), 'Cliente: ', env('APP_CLIENTE')]);
            $emailProceso->setTo($userEmail, $userNombre);
            $emailProceso->enviarEmailBrevo();
            return false;
        }

        if((empty($idCasillaEmail) || !is_numeric($idCasillaEmail)) && ($metodoProcesamiento == 'requerimiento') )
        {
            AgendaProceso::updateAgenda($IdAgenda, 17, 'Error: el Id de la Casilla de Email está vacía para la nómina ' . $cobro_id, 'proceso', 'formularios');            
            $emailProceso->setContenidoValores(['Proceso: ', 'Lectura documentos colectivo', 'Fecha: ', $fecha, 'Estado: ', 'Error: el Id Casilla Email está vacío para la nómina ' . $cobro_id, 'Fecha: ', date('d-m-Y H:i:s'), 'Cliente: ', env('APP_CLIENTE')]);
            $emailProceso->setTo($userEmail, $userNombre);
            $emailProceso->enviarEmailBrevo();
            return false;
        }

        try{

            $disk = Storage::class;
            $diskDestino = Storage::class;

            AgendaProceso::updateAgenda($IdAgenda, 16, 'Seleccionando disco de almacenamiento', 'proceso', 'formularios');            
            $discoId = $idDiscoAlmacenamiento;
            $respuestaDisco = $this->getDiscoByIdAndRuta($discoId);
            $disk = $respuestaDisco['disk'];
            $rutaDisco = $respuestaDisco['ruta'];
            $discoRuta = $rutaDisco;

            AgendaProceso::updateAgenda($IdAgenda, 16, 'Seleccionando disco de destino', 'proceso', 'formularios');            
            $discoDestinoId = $idDiscoDestino;
            $respuestaDiscoDestino = $this->getDiscoById($discoDestinoId);
            $diskDestino = $respuestaDiscoDestino['disk'];
            $rutaDiscoDestino = $respuestaDiscoDestino['ruta'];            

            $documentos = $disk->files($rutaLectura);

            AgendaProceso::updateAgenda($IdAgenda, 16, 'Documentos seleccionados ' . count($documentos), 'proceso', 'formularios');

            $estado = 'por digitar';
            $estadoId = 1;
            $userId = $userId;
            $subnominaId = 1;
            $cobroId = $cobro_id;
            $empresaId = $userEmpresaId;
            $matrizUsers = [];
            $defaultUserId = $userId;
            $defaultEstadoId = 4;
            $usuarioBandeja = $usuarioCasillaEmail;
            $bandejaId = $idCasillaEmail;

            AgendaProceso::updateAgenda($IdAgenda, 16, 'Seleccionando usuarios asociados a bandeja de email ID: ' . $bandejaId, 'proceso', 'formularios');

            //código 1 = requerimientos
            $procesoUsers = ProcesoUser::where("proceso_id", "=", 1)->where("estado_id", "=", 1)->where("email_bandeja_id", "=", $bandejaId)->get();

            if($procesoUsers->count() > 0)
            {
                foreach($procesoUsers as $procesoUser)
                {
                    array_push($matrizUsers, $procesoUser->user_id);
                }
            }else{
                array_push($matrizUsers, $defaultUserId);
            }

            $matrizRuts = [];

            foreach($documentos as $documento)
            {
            
                $archivoRuta = $documento;
                $archivoNombre = str_replace("", "", basename($documento));
                $punto = strpos($archivoNombre, '.', -5);
                $archivoString = str_replace(".", "", substr($archivoNombre, 0, $punto));
                $matrizSeparacion = explode('_', $archivoString);
                $rut = $matrizSeparacion[0];
                $poliza = (isset($matrizSeparacion[1])) ? $matrizSeparacion[1] : NULL;
                $grupo = (isset($matrizSeparacion[2])) ? $matrizSeparacion[2] : NULL;
                $rutDividido = Rut::dividirRut($rut);
                $rutCliente = $rutDividido['rut'];
                $dvCliente = $rutDividido['dv'];
                $key = $rutCliente.$dvCliente.$poliza.$grupo.$archivoString;
                $discoRutaLocalFile = $discoRutaLocal.$archivoNombre;

                $guardar = Storage::disk('raiz')->put($discoRutaLocalFile, $disk->get($documento));

                if($guardar){
                    AgendaProceso::updateAgenda($IdAgenda, 16, 'Archivo descargado: ' . $archivoString . ' asociado a LLave: ' . $rutCliente, 'descargas', 'formularios');
                    $matrizRuts[$rutCliente][] = $discoRutaLocalFile;
                }else{
                    AgendaProceso::updateAgenda($IdAgenda, 16, 'Archivo no descargado: ' . $archivoString . ' asociado a LLave: ' . $rutCliente, 'descargas', 'formularios');
                }

            }

            $CreaRequerimiento = new CreaRequerimientoFormulario($matrizUsers, $matrizExtensiones, $defaultEstadoId, $empresaId, $cobroId, $disk, $discoRuta, $discoRutaLocal, $diskDestino, $rutaDiscoDestino);

            foreach($matrizRuts as $llave => $documentos)
            {

                $archivoRuta = $documentos[0];
                $archivoNombre = str_replace("", "", basename($archivoRuta));
                $punto = strpos($archivoNombre, '.', -5);
                $archivoString = str_replace(".", "", substr($archivoNombre, 0, $punto));
                //list($rut, $poliza, $grupo) = explode('_', $archivoString);
                
                $matrizSeparacion = explode('_', $archivoString);
                $rut = $matrizSeparacion[0];
                $poliza = (isset($matrizSeparacion[1])) ? $matrizSeparacion[1] : NULL;
                $grupo = (isset($matrizSeparacion[2])) ? $matrizSeparacion[2] : NULL;

                $rutDividido = Rut::dividirRut($rut);
                $rutCliente = $rutDividido['rut'];
                $dvCliente = $rutDividido['dv'];
                $key = $rutCliente.$dvCliente.$poliza.$grupo.$archivoString;
                $discoRutaLocalFile = $discoRutaLocal.$archivoNombre;

                //$guardar = Storage::disk('raiz')->put($discoRutaLocalFile, $disk->get($documento));

                AgendaProceso::updateAgenda($IdAgenda, 16, 'Llave procesada: ' . $llave, 'almacenamiento', 'formularios');

                if(!in_array($archivoString, $ruts))
                {
                    array_push($ruts, $archivoString);
                }

                if($metodoProcesamiento == 'requerimiento')
                {
                
                    $asunto = 'requerimiento de documento para ' . $llave;
                    $cuerpo = 'se requiere la digitación del documento para llave: ' . $llave . ', Póliza: ' . $poliza . ', Grupo: ' . $grupo;
                    $CreaRequerimiento->crearRequerimiento($IdAgenda, $key, $asunto, $cuerpo, $discoRutaLocalFile, $documentos, $fecha, $usuarioBandeja, $bandejaId, $userId);
                
                }elseif($metodoProcesamiento == 'digitacion')
                {
                    $CreaRequerimiento->crearDigitacion($IdAgenda, $key, $poliza, $grupo, $fecha, $rutCliente, $dvCliente, $discoRutaLocal, $estado, $estadoId, $userId, $subnominaId);
                }
                      
            }

            AgendaProceso::updateAgenda($IdAgenda, 7, "Proceso finalizado");
            
            $emailProceso->setTemplateHTML(1);
            $emailProceso->setContenidoVariable(['{V1}', '{V2}', '{V3}', '{V4}', '{V5}', '{V6}', '{V7}', '{V8}', '{V9}', '{V10}']);
            $emailProceso->setTags(['PROCESOS']);
            $emailProceso->setAsunto('Lectura documentos colectivo fecha ' . $fecha);
            $emailProceso->setContenidoValores(['Proceso: ', 'Lectura documentos colectivo', 'Fecha: ', $fecha, 'Estado: ', 'Finalizado', 'Fecha: ', date('d-m-Y H:i:s'), 'Cliente: ', env('APP_CLIENTE')]);
            $emailProceso->setTo($userEmail, $userNombre);
            $emailProceso->enviarEmailBrevo();

        }catch(\Exception $e)
        {

            $msj = 'Error: ' . ExcepcionHelpers::getExcepcion($e);

            AgendaProceso::updateAgenda($IdAgenda, 17, $msj, 'error', 'formularios');
            $emailProceso->setContenidoValores(['Proceso: ', 'Lectura documentos colectivo', 'Fecha: ', $fecha, 'Estado: ', $msj, 'Fecha: ', date('d-m-Y H:i:s'), 'Cliente: ', env('APP_CLIENTE')]);
            $emailProceso->setTo($userEmail, $userNombre);
            $emailProceso->enviarEmailBrevo();
            
        }
    }

    public function importarRendicionDepositoHDC(int $IdAgenda, string $email_user, string $fecha_entrega, int $cobro_id, string $periodo, string $categoria, string $proceso, string $archivo, int $user_asigna_id, int $user_id)
    {

        $asunto = 'Importación Rendición HDC ' . ucwords($categoria). ' ' .ucwords($proceso);

        $emailProceso = new BrevoComunicacion();
        $emailProceso->setSender('notificacion@k-leu.cl', 'Notificación Plataforma K-Leu');
        $emailProceso->setReplyTo('notificacion@k-leu.cl', 'Notificación Plataforma K-Leu');
        $emailProceso->setTemplateHTML(1);
        $emailProceso->setContenidoVariable(['{V1}', '{V2}', '{V3}', '{V4}', '{V5}', '{V6}', '{V7}', '{V8}', '{V9}', '{V10}']);
        $emailProceso->setTags(['Procesos']);
        $emailProceso->setAsunto($asunto);

        $msj = 'Ha iniciado carga de rendición: ' . $archivo;

        $emailProceso->setContenidoValores(['Proceso:', $proceso, 'Categoría:', $categoria, 'Mensaje:', $msj, 'Fecha:', date('d-m-Y H:i:s')]);
        $emailProceso->setTo($email_user);
        $emailProceso->enviarEmailBrevo();
        $emailProceso->setTo('sergioantileo@k-leu.cl', 'Sergio Antileo');
        $emailProceso->enviarEmailBrevo();

        AgendaProceso::updateAgenda($IdAgenda, 16);

        $formatearBanco = [
            'BANCO SCOTIABANK' => '014',
            'BANCO CHILE' => '001',
            'BANCO SANTANDER' => '037',
            'BANCO ESTADO' => '012'
        ];

        $matrizDvRut = ["1", "2", "3", "4", "5", "6", "7", "8", "9", "k"];

        $fecha_rendicion = $fecha_entrega;
        $clasificacion = NULL;
        $imagen = NULL;
        $estadoIdRendEncab = 25;//No Iniciado
        $archivoS3 = NULL;

        $cartolas = Cartola::all();

        foreach($cartolas as $cartola)
        {
            $cta_cte = $cartola->cta_cte;
            $ctacte = $cartola->ctacte;
            $formatearCtaCte[$ctacte] = $cta_cte;
        }

        try{

            $guardados = 0;
            $fechaArchivo = date("Y-m-d");
            $cobros = Cobro::where('id', $cobro_id)->first();
            $empresa_id = $cobros->empresa_id;
            $nomina_titulo = $cobros->titulo;
            $estado_id = 4;//estado transitorio
            $user_id = (empty($user_asigna_id)) ? $user_id : $user_asigna_id;//Administrador
            $ruta_archivo = "rendiciones";
            $disco_archivo = $archivo;
            $sumaMonto = 0;     
            $f = 0; 

            $rendicionEncabezado = RendicionEncabezado::where("archivo", "=", $archivo)->where("proceso", "=", $proceso)->where("categoria", "=", $categoria)->first();

                if(empty($rendicionEncabezado))
                {

                    $matrizCreate['archivo'] = $archivo;
                    $matrizCreate['proceso'] = $proceso;
                    $matrizCreate['categoria'] = $categoria;
                    $matrizCreate['fecha'] = $fecha_entrega;

                    $matrizCreate['total'] = '0';
                    $matrizCreate['cantidad'] = '0';

                    $matrizCreate['fecha_carga'] = now();
                    $matrizCreate['estado_id'] = $estadoIdRendEncab;
                    $matrizCreate['user_id'] = $user_asigna_id;
                    $matrizCreate['created_at'] = now();
                    $matrizCreate['updated_at'] = now();

                    $rendiEncab = RendicionEncabezado::createRendicionEncabezado($matrizCreate);
        
                    $rendicionEncabezadoId = $rendiEncab->id;
                
                }else{

                    $rendicionEncabezadoId = $rendicionEncabezado->id;

                }

            if($categoria == 'transferencia')
            {
                $filaInicio = 9;
            
            }elseif($categoria == 'depósito'){
            
                $filaInicio = 9;
            
            }elseif($categoria == 'móvil'){

                $filaInicio = 0;
           
            }
            
            $rutaS3 = $cobros->disco_ruta;
            $archivoS3 = $disco_archivo;
            $rutaBusquedaS3 = $rutaS3.'/'.$ruta_archivo.'/'.$archivoS3;
            $rutaBusquedaS3Dir = $rutaS3.'/'.$ruta_archivo.'/imagenes/'.$fecha_entrega;
            $rutaDescarga = 'cobro_'.$cobro_id.'/'.$archivoS3;
            $descarga = false;
            
            if( $cobros->importar == 'sftp' )
            {

                $disk = Storage::build([
                    'driver' => $cobros->importar,
                    'host' => $cobros->disco_url,
                    'username' => $cobros->disco_nombre,
                    'password' => $cobros->disco_clave,
                    'port' => 9222,
                    'root' => '',//$rutaS3
                    'timeout' => 30,
                ]);

            }elseif( $cobros->importar == 's3' )
            {

                $disk = Storage::build([
                    'driver' => $cobros->importar,
                    'key' => $cobros->disco_key,
                    'secret' => $cobros->disco_clave,
                    'region' => $cobros->disco_region,
                    'bucket' => $cobros->disco_nombre,
                    'url' => $cobros->disco_url
                ]);

            }

            $existe = $disk->exists($rutaBusquedaS3);

            if($existe)
            {
                $descarga = Storage::disk('public')->put($rutaDescarga, $disk->get($rutaBusquedaS3));
                
                    if($descarga == false)
                    {
                        $msj = 'Hubo un problema con la descarga del archivo, favor intentalo nuevamente';
                        
                        $emailProceso->setContenidoValores(['Proceso:', $proceso, 'Categoría:', $categoria, 'Mensaje:', $msj, 'Fecha:', date('d-m-Y H:i:s')]);
                        $emailProceso->setTo($email_user);
                        $emailProceso->enviarEmailBrevo();
                        $emailProceso->setTo('sergioantileo@k-leu.cl', 'Sergio Antileo');
                        $emailProceso->enviarEmailBrevo();

                        AgendaProceso::updateAgenda($IdAgenda, 17, $msj);
                        return true;
   
                    }
         
            }else{

                $msj = 'No existe el archivo para importar, el nombre del archivo debe ser: ';
                $msj .= '<br />';
                $msj .= $archivoS3;
                $msj .= '<br />Ruta: <br />';
                $msj .= $rutaS3;
                
                $emailProceso->setContenidoValores(['Proceso:', $proceso, 'Categoría:', $categoria, 'Mensaje:', $msj, 'Fecha:', date('d-m-Y H:i:s')]);
                $emailProceso->setTo($email_user);
                $emailProceso->enviarEmailBrevo();
                $emailProceso->setTo('sergioantileo@k-leu.cl', 'Sergio Antileo');
                $emailProceso->enviarEmailBrevo();

                AgendaProceso::updateAgenda($IdAgenda, 17, $msj);
                return true;
            }

            $importar = Storage::disk('public')->path($rutaDescarga);

            //Importo el archivo y guardo los datos en la colección $datos
            $datos = Excel::toCollection(new DeudaImportar, $importar);

            //AGREGAR VALIDACIÓN DE FILAS Y COLUMNAS
            
                //Iteración de cada fila del archivo
                foreach($datos[0] as $f => $fila)
                {
                    if( $f > $filaInicio ){

                        $rut = NULL;
                        $dv = NULL;

                        if($categoria == 'móvil'){
                            
                            $banco = $formatearBanco[trim($fila[7])];
                            $cuenta = $fila[8];//1 => "Cuenta"
                            $matrizFechaHora = explode(" ", $fila[5]);
                            $matrizFecha = explode("/", $matrizFechaHora[0]);
                            $fecha = $matrizFecha[2].'-'.$matrizFecha[0].'-'.str_pad($matrizFecha[1], 2, "0", STR_PAD_LEFT); //$fila[2];//2 => "Fecha"
                            $fecha_cartola = $fecha;
                            $fecha1 = $fecha;
                            $nroDeposito = $fila[4];//3 => "N° Deposito"
                            $monto = $fila[6];//4 => "Monto"
                            $tipoDeposito = "Transferencia";//5 => "Tipo Deposito"
                            $clasificacion = "digital";
                            $imagen = $fila[12];

                        }else{
                            
                            $banco = trim(str_ireplace("\u{A0}", "", trim($fila[0])));//0 => "Banco"
                            $cuenta = $fila[1];//1 => "Cuenta"
                            $fecha = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($fila[2]); //$fila[2];//2 => "Fecha"
                            $fecha1 = $fila[2];
                            $fecha_cartola = $fecha;
                            $nroDeposito = $fila[3];//3 => "N° Deposito"
                            $monto = $fila[4];//4 => "Monto"
                            $tipoDeposito = $fila[5];//5 => "Tipo Deposito"

                        }

                        $existeKey = array_key_exists($cuenta, $formatearCtaCte);

                        if( $existeKey )
                        {
                            $cuenta_cartola = $formatearCtaCte[$cuenta];
                        }else{
                            $cuenta_cartola = "No existe cuenta";
                        }

                        if($categoria == 'depósito')
                        {
                            
                            $observacion = $fila[6];//6 => "Observación"
                            $codigoPersonal = NULL;
                            $idCliente = $fila[7];//7 => "ID. Cliente"

                        }elseif($categoria == 'transferencia'){
                            
                            $observacion = $fila[6];//6 => "Observación"
                            $codigoPersonal = $fila[7];//6 => "Numero Entrega / CodPersonal"
                            $idCliente = $fila[8];//7 => "ID. Cliente"
                         
                        }elseif($categoria == 'móvil'){
                            
                            $observacion = "Recaudación, " . $fila[11] . ", " . $fecha . ", " . $fila[1]; //6 => "Observación"
                            $codigoPersonal = $fila[1];//6 => "Numero Entrega / CodPersonal"
                            $idCliente = $fila[0];//7 => "ID. Cliente" o ID MOV RENDICION
                        
                        }

                        if(!empty($observacion))
                        {
                            $matrizObservacion = explode(",", $observacion);
                            $proceso_carga = trim($matrizObservacion[0]);
                            $sucursal = trim($matrizObservacion[1]);
                            $codigo_entrega = trim($matrizObservacion[2]);
                            $codigo_recaudador = trim($matrizObservacion[3]);
                        }else{
                            $proceso_carga = NULL;
                            $sucursal = NULL;
                            $codigo_entrega = NULL;
                            $codigo_recaudador = NULL;
                        }

                        if($categoria == 'móvil'){
                            
                            $proceso_carga = "Recaudación";
                            $sucursal = $fila[11];
                            $codigo_entrega = "9";
                            $codigo_recaudador = $fila[1];
                        
                        }


                        $key = $banco.$cuenta.$fecha1.$nroDeposito.$monto.$tipoDeposito.$observacion.$idCliente.$imagen;

                        $stringRut = str_replace("-", "", $nroDeposito);
                        $largoStringRut = strlen($stringRut);
                        $subStringRut = substr($stringRut, 0, 5);
                        $tipoSubStringRut = is_numeric($subStringRut);
                        

                        if($tipoSubStringRut && (($largoStringRut == 8) || ($largoStringRut == 9))){
                            $rut = substr($stringRut, 0, ($largoStringRut-1));
                            $rut = is_numeric($rut) ? $rut : NULL;
                            $dv = substr($stringRut, ($largoStringRut-1), 1);
                        }

                        $insert = [];
                        $insert['key'] = $key;
                        $insert['codigo_banco'] = $banco;
                        $insert['cta_cte'] = $cuenta;
                        $insert['cta_cte_cartola'] = $cuenta_cartola;
                        $insert['fecha'] = $fecha;
                        $insert['fecha_cartola'] = $fecha_cartola;
                        $insert['fecha_rendicion'] = $fecha_rendicion;
                        $insert['nro_deposito'] = (empty($nroDeposito)) ? '0' : $nroDeposito;
                        $insert['monto'] = $monto;
                        $insert['monto_rendicion'] = $monto;
                        $insert['tipo_deposito'] = $tipoDeposito;
                        $insert['codigo_personal'] = $codigoPersonal;
                        $insert['observacion'] = $observacion;
                        $insert['proceso_carga'] = $proceso_carga;
                        $insert['sucursal'] = $sucursal;
                        $insert['codigo_entrega'] = $proceso.'_'.$fecha_entrega;
                        $insert['codigo_recaudador'] = $codigo_recaudador;
                        $insert['id_cliente'] = $idCliente;
                        $insert['clasificacion'] = $clasificacion;
                        $insert['categoria'] = $categoria;
                        $insert['rut'] = (in_array($dv, $matrizDvRut)) ? $rut : NULL;
                        $insert['dv'] = (in_array($dv, $matrizDvRut)) ? $dv : NULL;
                        $insert['archivo'] = $disco_archivo;
                        $insert['proceso'] = $proceso;
                        $insert['imagen'] = $imagen;
                        $insert['fecha_carga'] = $fechaArchivo;
                        $insert['rendicion_encabezado_id'] = $rendicionEncabezadoId;
                        $insert['estado_id'] = $estado_id;
                        $insert['empresa_id'] = $empresa_id;
                        $insert['user_id'] = $user_id;
                        $insert['created_at'] = NOW();
                        $insert['updated_at'] = NOW();

                        if( !empty($banco) && !empty($cuenta) && !empty($fecha) && !empty($nroDeposito) && !empty($monto) && !empty($tipoDeposito) && !empty($observacion) && !empty($idCliente) ){

                            $existe = Rendicion::where("key", "=", $key)->count();

                            if( $existe == 0 )
                            {

                                $creditos = Credito::select("id")->where("cta_cte", "=", $cuenta_cartola)->where("fecha", "=", $fecha)->where("monto", "=", $monto)->get();
                                $insert['credito_id'] = ($creditos->count() == 1) ? $creditos[0]->id : NULL;
                                $insert['creditos'] = $creditos->count();

                                if($creditos->count() > 1 && !empty($rut))
                                {
                                    $creditos = Credito::select("id")->where("cta_cte", "=", $cuenta_cartola)->where("fecha", "=", $fecha)->where("monto", "=", $monto)->where("rut", "=", $rut)->get();
                                    $insert['credito_id'] = ($creditos->count() == 1) ? $creditos[0]->id : NULL;
                                    $insert['creditos'] = $creditos->count();
                                }

                                $idRend = Rendicion::createRendicion($insert);
                                
                                    if($idRend > 0)
                                    {
                                        $sumaMonto += $monto;
                                        //INICIO Generar registro de bitácora
                                        $bitacoraTipo = BitacoraTipo::where("clasificacion", "=", "carga-rendicion")->where("cobro_id", "=", $cobro_id)->first();
                                        
                                        $fecha = ($proceso == 'domiciliaria') ? $fecha->format("Y-m-d") : $fecha;
                                        $asunto = "Nro Depósito: " . $nroDeposito . " Fecha: " . $fecha . " Monto: " . number_format($monto, 0, ',', '.') . " Cuenta: " . $cuenta;

                                        $datoBitacora = [
                                            'bitacora_tipo_id' => $bitacoraTipo->id,
                                            'categoria' => $bitacoraTipo->descripcion,
                                            'fecha' => now(),
                                            'glosa' => $asunto,
                                            'parametro1' => $fecha_entrega,
                                            'parametro2' => $fecha,
                                            'parametro3' => $monto,
                                            'parametro4' => $cuenta,
                                            'rut' => (is_integer($rut)) ? $rut : NULL,
                                            'texto' => $asunto,
                                            'clasificacion' => 'proceso',
                                            'modulo' => 'deuda',
                                            'modulo_id' => $idRend,
                                            'modulo_type' => 'App\Models\Rendicion',
                                            'cobro_id' => $cobro_id,
                                            'empresa_id' => $empresa_id,
                                        ];
                                        Bitacora::createBitacora($datoBitacora);
                                        //FIN Generar registro de bitácora

                                    }
                                
                                $guardados++;
                            }
                        }

                    }//Fin IF if( $f > 1 )

                }//FIN Iteración de cada fila del archivo

                $totalArchivo = (count($datos[0])-1);

                $totalArchivo = $totalArchivo;
                $totalGuardado = $guardados;
                $totalErrores = ($totalArchivo - $totalGuardado);
                
                $datoBitacoraProceso = [
                    'categoria' => 'recaudación',
                    'fecha' => now(),
                    'glosa' => 'Carga Rendición Archivo: ' . $archivo . ' Fecha: '. $fecha_entrega . ' Total Registros: '. $totalArchivo,
                    'parametro1' => $archivo,
                    'parametro2' => $fecha_entrega,
                    'parametro3' => 'Total: ' . number_format($totalArchivo, 0, ',', '.') . ' | Cargados: '.number_format($totalGuardado, 0, ',', '.') . ' | Errores: ' .number_format($totalErrores, 0, ',', '.'),
                    'parametro4' => NULL,
                    'texto' => 'Carga Rendición Archivo: ' . $archivo . ' Fecha: '. $fecha_entrega . ' Total Registros: '. $totalArchivo,
                    'modulo' =>'créditos',
                    'cobro_id' => $cobro_id,
                    'empresa_id' => $empresa_id,
                ];
                BitacoraProceso::createBitacoraProceso($datoBitacoraProceso);
                
                if(!empty($rendicionEncabezadoId))
                {

                    $rendEncab = Rendicion::select(
                                    DB::Raw("COUNT(*) as cantidad"),
                                    DB::Raw("SUM(rendiciones.monto) as total")
                                )
                                ->where("rendiciones.rendicion_encabezado_id", "=", $rendicionEncabezadoId)
                                ->first();

                    //Actualizo la rendición
                    $matrizUpdate['total'] = $rendEncab->total;
                    $matrizUpdate['cantidad'] = $rendEncab->cantidad;
                    $matrizUpdate['updated_at'] = now();
                    RendicionEncabezado::updateRendicionEncabezado($rendicionEncabezadoId, $matrizUpdate);

                    $existeUserRen = UserRendicion::where('user_id', "=", $user_id)->where('rendicion_id', "=", $rendicionEncabezadoId)->count();

                    if( $existeUserRen === 0)
                    {
                        UserRendicion::create(['user_id' => $user_id,'rendicion_id' => $rendicionEncabezadoId]);
                    }
                }

                $msj = 'Proceso finalizado con éxito';

                $emailProceso->setContenidoValores(['Proceso:', $proceso, 'Categoría:', $categoria, 'Archivo: ', $archivoS3, 'Mensaje:', $msj, 'Fecha:', date('d-m-Y H:i:s')]);
                $emailProceso->setTo($email_user);
                $emailProceso->enviarEmailBrevo();
                $emailProceso->setTo('sergioantileo@k-leu.cl', 'Sergio Antileo');
                $emailProceso->enviarEmailBrevo();

                AgendaProceso::updateAgenda($IdAgenda, 7, $msj);

            }catch(Exception $e){
               
                $msj = 'Excepción 3:  ' . ExcepcionHelpers::getExcepcion($e, ($f+1));
                
                $emailProceso->setContenidoValores(['Proceso:', $proceso, 'Categoría:', $categoria, 'Archivo: ', $archivoS3, 'Mensaje:', $msj, 'Fecha:', date('d-m-Y H:i:s')]);
                $emailProceso->setTo($email_user);
                $emailProceso->enviarEmailBrevo();
                $emailProceso->setTo('sergioantileo@k-leu.cl', 'Sergio Antileo');
                $emailProceso->enviarEmailBrevo();
                AgendaProceso::updateAgenda($IdAgenda, 17, $msj);
            }

            return true;
    }

    public function importarActualizacionNominas(int $cobro_id, int $nomina_nueva_id)
    {

        $asunto = 'Importación Actualización Nóminas Mandatos';
        $proceso = 'Importación Actualización Nóminas Mandatos';
        $mensaje = 'Proceso iniciado';

        $emailProceso = new BrevoComunicacion();
        $emailProceso->setSender('notificacion@k-leu.cl', 'Notificación Plataforma K-Leu');
        $emailProceso->setReplyTo('notificacion@k-leu.cl', 'Notificación Plataforma K-Leu');
        $emailProceso->setTemplateHTML(1);
        $emailProceso->setContenidoVariable(['{V1}', '{V2}', '{V3}', '{V4}', '{V5}', '{V6}', '{V7}', '{V8}', '{V9}', '{V10}']);
        $emailProceso->setTags(['Procesos']);
        $emailProceso->setAsunto($asunto);



        $user = Auth::user();
            $user_id = (!empty($user)) ? $user->id : 1;//1 corresponde a administrador
            $empresa_id = (!empty($user)) ? $user->empresa_id : 1;//1 corresponde a la primera empresa

        $emailProceso->setContenidoValores(['Proceso:', $proceso, 'Mensaje:', $mensaje, 'Fecha:', date('d-m-Y H:i:s')]);
        $emailProceso->setTo($user->email);
        $emailProceso->enviarEmailBrevo();
            

        $feriados = Fechas::getFeriados();

        $nomina = Cobro::find($cobro_id);
            $plazo_sla = $nomina->plazo_sla;

        $estado = "rechazado";
        $periodoActual = date("Y-m-01");
        $fechaHoy = date("Y-m-d");
        $inicio = date("Y-m-d H:i:s", time());
        //Nombre del archivo
        $nombre = "Rechazo_".$fechaHoy.".xlsx";
        $rutaS3 = 'nominas/coaniquem/';
        $rutaGuardar = '/cobro_'.$cobro_id.'/actualizacion/';


        try {

            $existeArchivoImportar = Storage::disk("s3v1")->exists($rutaS3.$nombre);

            if($existeArchivoImportar)
            {

                //Copiar archivo desde S3
                $est = Storage::put($rutaGuardar.$nombre, Storage::disk("s3v1")->get($rutaS3.$nombre));

                $existeArchivoImportar = file_exists($rutaGuardar.$nombre);

                $importar = Storage::path($rutaGuardar.$nombre);
                $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($importar);
                $worksheet = $spreadsheet->getActiveSheet();
                $cantFilas = $worksheet->getHighestRow();//Total de filas
                $arrayContenido = $worksheet->toArray();//$arrayContenido[fila][columna]



                //Selecciono si existe subnomina para el período
                $subnominaActual = Subnomina::where("cobro_id", $nomina_nueva_id)->where("periodo", $periodoActual)->first();
                if( !empty($subnominaActual) )
                {
                    $subnomina_id = $subnominaActual->id;
                }else{
                    //GENERA LA SUBNOMINA
                    $subnomina = Subnomina::create([
                        'periodo' => $periodoActual,
                        'archivo' => $nombre,
                        'cantidad' => NULL,
                        'total' => NULL,
                        'asegurados' => NULL,
                        'empresas' => NULL,
                        'user_id' => $user_id,
                        'cobro_id' => $nomina_nueva_id,
                        'empresa_id' => $empresa_id,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                    $subnomina_id = $subnomina->id;
                }//FIN if( !empty($subnominaActual) )
            


                //código 2 = nueva campañá con asignación dinámica de usuarios
                $proceso = Proceso::find(2);
                $procesoUsers = ProcesoUser::where("proceso_id", "=", 1)->where("estado_id", "=", 1)->get();
                $matrizUsers = [];
                $default_user_id = $proceso->user_id;
                if($procesoUsers->count() > 0)
                {
                    foreach($procesoUsers as $procesoUser)
                    {
                        array_push($matrizUsers, $procesoUser->user_id);
                    }
                }else{
                    array_push($matrizUsers, $default_user_id);
                }



                //Iteración de cada fila del archivo
                for($f = 0 ; $f < count($arrayContenido) ; $f++)
                {
                    $fila = $arrayContenido[$f];
                    
                    //Consulta el número de fila, saltándose la primera por ser el título
                    if( $f > 0 )
                    {

                        $fechaHoraArray = [];
                        $Id = $fila[0];//  0 => "7854802"                          "Id"
                        $FechaDeCarga = $fila[1];//  1 => "8/7/2024 9:11"                    "Fecha de carga"
                        $RutCliente = strtoupper($fila[2]);//  2 => "25.927.995-K"                     "Rut Cliente"
                        $BancoDebitador = $fila[3];//  3 => "BancoEstado"                      "Banco Debitador"
                        $IdentificadorServicio = $fila[4];//  4 => "25927995K"                        "Identificador Servicio"
                        $TipoCuenta = $fila[5];//  5 => "Cuenta Vista"                     "Tipo Cuenta"
                        $NCuenta = $fila[6];//  6 => "25927995"                         "N Cuenta"
                        $Empresa = $fila[7];//  7 => "FUNDACION DE..."                  "Empresa"
                        $EstadoMandato = $fila[8];//  8 => "Rechazado"                        "Estado Mandato"
                        $NumeroDespacho = $fila[9];//  9 => "349682"                           "Número Despacho"
                        $MotivoRechazo = $fila[10];//  10 => "FIRMA DISCONFORME"               "Motivo Rechazo"
                        $FechaCreacionDespacho = $fila[11];//  11 => "2024-08-05 15:28:25.500"         "Fecha Creación Despacho"
                        $FechaSubidaWeb = $fila[12];//  12 => "2024-08-07 09:11:21.240"         "Fecha Subida Web"
                        $FechaEnvioBanco = $fila[13];//  13 => null                              "Fecha Envio Banco"
                        $FechaActivacionRechazo = $fila[14];//  14 => null                              "Fecha Activación/Rechazo"
                        $FechaBitacora = $fila[15];//  15 => "8/14/2024 19:07"                 "Fecha Bitácora"

                        $fechaTimestamp = Fechas::separarFecha($FechaBitacora);
                        $verificaDv = Rut::verificaDv($RutCliente);
                        $RutArray = Rut::dividirRut($RutCliente);
                            $rut = $RutArray['rut'];
                            $dv = $RutArray['dv'];

                        //Actualizar datos del mandato si el rut es válido
                        if($verificaDv)
                        {
                            //Consulto cuántas bitacoras se han registrado
                            $bitacoras = Bitacora::leftJoin("bitacora_tipos", "bitacora_tipos.id", "=", "bitacoras.bitacora_tipo_id")
                                                                    ->where("bitacora_tipos.clasificacion", "=", "actualiza-estado-detalle")
                                                                    ->where("bitacoras.rut", "=", $rut)
                                                                    ->get();

                            $detalle = Deuda::where("rut", "=", $rut)->where("cuenta", "=", $NCuenta)
                                                                    //->where("estado", "=", "en proceso")
                                                                    ->first();

                            //dd($bitacoras->count());

                            if( !empty($detalle) && ( $bitacoras->count() <= 3 ) )
                            {

                                $IdDetalle = $detalle->id;

                                $RutColaborador = $detalle->rut_colaborador;
                                $RutSupervisor = $detalle->rut_supervisor;
                                $EmailSocio = $detalle->email;

                                $datoDebito = [
                                    'estado' => strtolower($EstadoMandato),
                                    'fecha_respuesta' => $fechaTimestamp,
                                    'codigo_respuesta_1' => strtolower($MotivoRechazo),
                                    'updated_at' => now()
                                ];

                                if( $bitacoras->count() == 0 )
                                {

                                    $periodoForm = $detalle->periodo;
                                    $fecha_entrega = $fechaTimestamp;
                                    $dias =  Fechas::getDiasHabiles($periodoForm, $fecha_entrega, $feriados);
                                    $sla = $dias;
                                    $sla_estado = ($dias <= $plazo_sla) ? "cumple" : "no cumple";

                                    $datoDebito = [
                                        'estado' => strtolower($EstadoMandato),
                                        'fecha_respuesta' => $fechaTimestamp,
                                        'codigo_respuesta_1' => strtolower($MotivoRechazo),
                                        'sla' => $sla,
                                        'sla_estado' => $sla_estado,
                                        'updated_at' => now()
                                    ];
                                }

                                $deuda = Deuda::updateDatos($IdDetalle, $datoDebito);

                           
                                if(!empty($deuda))
                                {

                                    //INICIO Generar registro de bitácora
                                    $bitacoraTipo = BitacoraTipo::where("clasificacion", "=", "actualiza-estado-detalle")->where("cobro_id", "=", $cobro_id)->first();
                                    $datoBitacora = [
                                        'bitacora_tipo_id' => $bitacoraTipo->id,
                                        'categoria' => $bitacoraTipo->descripcion,
                                        'fecha' => now(),
                                        'glosa' => 'Rut: ' .$rut.'-'.$dv. ' Estado: ' .$EstadoMandato . ' Fecha: ' .$fechaTimestamp,
                                        'parametro1' => $EstadoMandato,
                                        'parametro2' => $NCuenta,
                                        'parametro3' => $MotivoRechazo,
                                        'parametro4' => NULL,
                                        'rut' => $rut,
                                        'texto' => 'Rut: ' .$rut.'-'.$dv. ' Estado: ' .$EstadoMandato . ' Fecha: ' .$fechaTimestamp,
                                        'clasificacion' => 'proceso',
                                        'modulo' =>'deudas',
                                        'modulo_id' => $IdDetalle,
                                        'modulo_type' => 'App\Models\Deuda',
                                        'empresa_id' => $empresa_id,
                                    ];
                                    Bitacora::createBitacora($datoBitacora);
                                    //FIN Generar registro de bitácor
                                }
                            
                                    //Si el estado es Rechazado se debe generar
                                    if( strtolower($EstadoMandato) == "rechazado")
                                    {
                                        
                                        //Si tiene menos de 3 
                                        if( $bitacoras->count() <= 3 )
                                        {

                                            //Enviamos email al Socio
                                            if( !empty($EmailSocio) )
                                            {
                                                //Mail::mailer('smtp2')->to("s.antileofuentes@gmail.com")->queue(new MandatoEnvioNotificacionSocioMailable("Asunto del correo de notificación mandato SOCIO $IdDetalle"));
                                            }

                                            //Selecciono el emails y datos del Colaborador
                                            $userC = User::where("rut", "=", $RutColaborador)->first();
                                                if(!empty($userC))
                                                {
                                                    $emailC = $userC->email;
                                                    $nombreC = ucwords($userC->name . ' ' . $userC->lastname);
                                                    //Envío de emails a supervisor y 
                                                    //Mail::mailer('smtp2')->to($emailC)->queue(new MandatoEnvioNotificacionMailable("Asunto del correo de notificación mandato COLABORADOR $IdDetalle"));
                                                }

                                            //Selecciono el emails y datos del Supervisor
                                            $userS = User::where("rut", "=", $RutSupervisor)->first();
                                                if(!empty($userS))
                                                {
                                                    $emailS = $userS->email;
                                                    $nombreS = ucwords($userS->name . ' ' . $userS->lastname);
                                                    //Envío de emails a supervisor y 
                                                    //Mail::mailer('smtp2')->to($emailS)->queue(new MandatoEnvioNotificacionMailable("Asunto del correo de notificación mandato SUPERVISOR $IdDetalle"));
                                                }

                                                

                                            //Si es el tercer registro, se genera una insersión en la nómina de campaña
                                            if( $bitacoras->count() == 3 )
                                            {
                                                $insert = [];
                                                $tipo = "entrada";
                                                $columnas = ColumnaNomina::getColunaNominaAll($cobro_id, $tipo);

                                                foreach ($columnas as $columna) {
                                                    $campo = $columna->nombre;
                                                    $valor = $detalle->$campo;
                                                    $insert[$campo] = $valor;
                                                }
                                                
                                                //$insert["fecha_respuesta"] = $detalle->fecha_respuesta;
                                                //$insert["codigo_respuesta_1"] = $detalle->codigo_respuesta_1;
                                                //$insert["poliza"] = $detalle->poliza;
                                                $insert["periodo"] = $periodoActual;
                                                $insert["key"] = $detalle->key . $nomina_nueva_id;
                                                $insert["estado_id"] = 1;
                                                $insert["user_id"] = $detalle->user_id;
                                                $insert["subnomina_id"] = $subnomina_id;
                                                $insert["cobro_id"] = $nomina_nueva_id;
                                                $insert["empresa_id"] = $detalle->empresa_id;
                                                $insert["cliente_id"] = $detalle->cliente_id;
                                                $insert["created_at"] = now();
                                                $insert["updated_at"] = now();

                                                /*
                                                Campañas se manejan con estados:
                                                    pendiente
                                                    asignado
                                                    llamado
                                                */
                                                $insert = array_replace($insert, array("estado" => "pendiente", "periodo" => $periodoActual));

                                                $detalleExiste = Deuda::where("key", "=", $insert["key"])->where("cobro_id", "=", $nomina_nueva_id)->first();
                                                if( empty($detalleExiste) )
                                                {
                                                    $deu = Deuda::create($insert);

                                                    $total = $insert["total"];
                                                    $rut = $insert["rut"];
                                                    $glosa = "Período: " . $periodoActual . " Monto: $" . number_format($total, 0, ',', '.');
                                                    //INICIO Generar registro de bitácora
                                                    $bitacoraTipo = BitacoraTipo::where("clasificacion", "=", "carga-detalle")->where("cobro_id", "=", $cobro_id)->first();
                                                    $datoBitacora = [
                                                        'bitacora_tipo_id' => $bitacoraTipo->id,
                                                        'categoria' => $bitacoraTipo->descripcion,
                                                        'fecha' => now(),
                                                        'glosa' => $glosa,
                                                        'parametro1' => $periodoActual,
                                                        'parametro2' => $total,
                                                        'parametro3' => NULL,
                                                        'parametro4' => NULL,
                                                        'rut' => $rut,
                                                        'texto' => $glosa,
                                                        'clasificacion' => 'proceso',
                                                        'modulo' => 'deuda',
                                                        'modulo_id' => $deu->id,
                                                        'modulo_type' => 'App\Models\Deuda',
                                                        'cobro_id' => $nomina_nueva_id,
                                                        'empresa_id' => $empresa_id,
                                                    ];

                                                    Bitacora::createBitacora($datoBitacora);
                                                    //FIN Generar registro de bitácora
                                                }
                                            }//FIN if( $bitacoras->count() > 0 )

                                        }//FIN if( $bitacoras->count() <= 3 )

                                    }//FIN if( strtolower($EstadoMandato) == "rechazado")

                            }//FIN if( !empty($detalle) )

                        }//FIN if($verificaDv)

                    }//FIN if( $f > 0 )

                }//FIN FOR: for($f = 0 ; $f < count($arrayContenido) ; $f++)

                //GENERA ACTUALIZACIÓN DE LA SUBNOMINA
                $deudaDatos = Deuda::select(
                                        DB::Raw("COUNT(deudas.id) as cantidad"),                        
                                        DB::Raw("ROUND(SUM(deudas.total), 0) as total"),
                                        DB::Raw("COUNT(DISTINCT deudas.rut_2) AS asegurados"),
                                        DB::Raw("COUNT(DISTINCT deudas.rut) AS empresas"),
                                        DB::Raw("COUNT(DISTINCT deudas.poliza) AS polizas")
                                    )
                                ->where('deudas.cobro_id', $nomina_nueva_id)
                                ->where('deudas.periodo', $periodoActual)
                                ->first();

                Subnomina::where('id', $subnomina_id)->update([
                            'cantidad' => $deudaDatos->cantidad,
                            'total' =>  $deudaDatos->total,
                            'asegurados' => $deudaDatos->asegurados,
                            'polizas' => $deudaDatos->polizas,
                            'empresas' => $deudaDatos->empresas,
                            'updated_at' => now()
                        ]);

                        $mensaje = "Proceso ejecutado Cantidad: " . $deudaDatos->cantidad .' '. $deudaDatos->total .' ' . $deudaDatos->asegurados .' ' . $deudaDatos->polizas .' ' . $deudaDatos->empresas;
                        
                        $emailProceso->setContenidoValores(['Proceso:', $proceso, 'Mensaje:', $mensaje, 'Fecha:', date('d-m-Y H:i:s')]);
                        $emailProceso->setTo($user->email);
                        $emailProceso->enviarEmailBrevo();
                        $emailProceso->setTo('jorgearaya@k-leu.cl');
                        $emailProceso->enviarEmailBrevo();

                return true;

            }

        }catch(Exception $e) {

            $mensaje = "Error: ". $e->getMessage();
            
            $emailProceso->setContenidoValores(['Proceso:', $proceso, 'Mensaje:', $mensaje, 'Fecha:', date('d-m-Y H:i:s')]);
            $emailProceso->setTo($user->email);
            $emailProceso->enviarEmailBrevo();
            $emailProceso->setTo('jorgearaya@k-leu.cl');
            $emailProceso->enviarEmailBrevo();

        }

    }

    public function index()
    {
        $user = Auth::user();
        return view('web.importaciones.index')->with('empresa_id', $user->empresa_id);
    }

    public function importar(int $id)
    {
        $cartolas = Cartola::all();
        $importador = Importador::where('id', $id)->first();
        $fechaExportar = Fechas::getDiaBancario();
        $fechaImportar = date("Y-m-d");

        return view('web.importaciones.importar', compact('importador', 'cartolas', 'fechaExportar', 'fechaImportar'));
    }

    public function formImportarDebito()
    {
        $nominas = Cobro::all();
        return view('web.importaciones.importar-debitos')->with('nominas', $nominas);
    }

    public function formImportarBases()
    {
        $nominas = Cobro::all();
        return view('web.importaciones.importar-bases')->with('nominas', $nominas);
    }

    public function agendarImportarDebito(Request $request)
    {
        $request = $request->all();
        $archivo = $request['archivo']; 
        $cobro_id = $request['cobro_id'];
        $periodo = $request['periodo'];
        $fecha_entrega = $request['fecha_entrega'];

        CargaArchivoDebitoFtp::dispatch($archivo, $cobro_id, $periodo, $fecha_entrega);

        $msj = 'El proceso de carga de ha agendado con éxito';
        Session::flash('mensaje', $msj);
        return redirect()->route('importador');
        
    }

    public function formImportarRendicion()
    {
        $nominas = Cobro::all();
        return view('web.importaciones.importar-rendiciones')->with('nominas', $nominas);
    }

    public function importarDebitoMultiHojas(int $IdAgenda, string $email_user, string|null $archivo, int $cobro_id, string $periodo, string|null $fecha_entrega = NULL, string $accion, $matrizConfig = [])
    {


        ini_set('memory_limit', '3024M');

        //Variables globales
        $disk = Storage::class;
        $ClienteApp = config('app.app_cliente');
        $pathLocal = "debitosTemporal/";
        $CategoriaNomina = 'multi archivos';
        $CategoriaAgenda = 'importar débito';
        $Proceso = 'Importación Debitos Multiarchivos';
        $CobroId = $cobro_id;
        $Asunto = "Importación de Debitos Multiarchivos $periodo"; 
        $Tags = ["Debitos"];
        $EmailUsers = [$email_user];
        $AgendaId = $IdAgenda;
        $Titulo = "validaciones";

        $EstadoId = 16;
        $Mensaje = "Proceso iniciado";
        $Contenido = ['Proceso: ', $Proceso, 'Período: ', $periodo, 'Archivo: ', $archivo, 'Mensaje: ', $Mensaje, 'Cliente: ', $ClienteApp];
        NotificacionesClass::enviarNotificacionProceso($CobroId, $Asunto, $Tags, $Contenido, $EmailUsers, $AgendaId, $EstadoId, $Mensaje, $Titulo, $CategoriaAgenda);

        $configuraciones = Configuracion::getConfiguraciones($cobro_id, [4]);
        // $activarNominaRecaudacion = (isset($configuraciones["activarNominaRecaudacion"])) ? $configuraciones["activarNominaRecaudacion"]["valor"] : NULL;
        // $debitoCampoSumaTotal = (isset($configuraciones["debitoCampoSumaTotal"])) ? $configuraciones["debitoCampoSumaTotal"]["valor"] : NULL;
        // $debitoCampoRut = (isset($configuraciones["debitoCampoRut"])) ? $configuraciones["debitoCampoRut"]["valor"] : NULL;
        // $debitoCampoCodigo = (isset($configuraciones["debitoCampoCodigo"])) ? $configuraciones["debitoCampoCodigo"]["valor"] : NULL;
        // $debitoCampoFolio = (isset($configuraciones["debitoCampoFolio"])) ? $configuraciones["debitoCampoFolio"]["valor"] : NULL;
        // $debitoCampoRazonSocial = (isset($configuraciones["debitoCampoRazonSocial"])) ? $configuraciones["debitoCampoRazonSocial"]["valor"] : NULL;
        // $debitoCampoRazonSocial = (isset($configuraciones["debitoCampoRazonSocial"])) ? $configuraciones["debitoCampoRazonSocial"]["valor"] : NULL;

        // $debitoUnicoPorNomina = (isset($configuraciones["debitoUnicoPorNomina"])) ? $configuraciones["debitoUnicoPorNomina"]["valor"] : NULL;
        // $debitoUnicoCampoRut = (isset($configuraciones["debitoUnicoCampoRut"])) ? $configuraciones["debitoUnicoCampoRut"]["valor"] : NULL;
        // $debitoUnicoCampoRazonSocial = (isset($configuraciones["debitoUnicoCampoRazonSocial"])) ? $configuraciones["debitoUnicoCampoRazonSocial"]["valor"] : NULL;  


        // Obtención de Querys
        $procesoBitacora = ProcesoSeleccionado::select('estado_id')->where('proceso_id', '=', 28)->where('cobro_id', '=', $cobro_id)->first();
        $generaBitacora = $procesoBitacora->estado_id;// 1 o 2

        $procesosEjecutar = [];
        $procesos = ProcesoSeleccionado::select('proceso_id')->where('cobro_id', '=', $cobro_id)->where('estado_id', '=', 1)->get();
        foreach($procesos as $proceso)
        {
            $procesosEjecutar[] = $proceso->proceso_id;
        }
        //Selecciono datos de los modelos Cobrp y ColumnaNomina
        $nomina = Cobro::where('id', $CobroId)->first();

        //Si no existe el disco de sale del proceso finalizandolo con error
        if( empty($nomina) )
        {
            $EstadoId = 17;
            $Mensaje = "No existe nóminma con el ID: $CobroId";
            $Contenido = ['Proceso: ', $Proceso, 'Período: ', $periodo, 'Archivo: ', $archivo, 'Mensaje: ', $Mensaje, 'Cliente: ', $ClienteApp];
            NotificacionesClass::enviarNotificacionProceso($CobroId, $Asunto, $Tags, $Contenido, $EmailUsers, $AgendaId, $EstadoId, $Mensaje, $Titulo, $CategoriaAgenda);
            return false;
        }

        $actualizaCartera = $nomina->actualizar_cartera;
        $categoria = $nomina->categoria;
        $empresa_id = $nomina->empresa_id;
        $plazo_vencimiento = $nomina->plazo_vencimiento;
        $tipo_documento = $nomina->tipo_documento;
        $recauda = $nomina->recauda;
        $categoria = $nomina->categoria;

        // Validaciones
        $matrizConfig = (array)$matrizConfig;
        $idDiscoAlmacenamiento = $matrizConfig['idDiscoAlmacenamiento'];
        $rutaAlmacenamiento = $matrizConfig['rutaAlmacenamiento'];
        $filaInicioLectura = $matrizConfig['filaInicioLectura'];
        $columnaInicioLectura = $matrizConfig['columnaInicioLectura'];
        $hojasLectura = $matrizConfig['hojasLectura'];
        $expresionRegularArchivo = $matrizConfig['expresionRegularArchivo']; //'/^Cobranza_\d+_\d+.xlsx+$/';

        //Obtener el Storage
        $diskRespuesta = $this->getDiscoById($idDiscoAlmacenamiento);
        $disk = $diskRespuesta['disk'];
        $rutaDisco = ( (($diskRespuesta['ruta'] === '/' || empty($diskRespuesta['ruta'])) && !empty($rutaAlmacenamiento) ) ) ? $rutaAlmacenamiento : $diskRespuesta['ruta'];
        $rutaFormateada = HelpersClass::generarNombreArchivos($periodo, $rutaDisco);

        //Si no existe el disco de sale del proceso finalizandolo con error
        if($disk == null)
        {
            $EstadoId = 17;
            $Mensaje = "No existe el disco de conexión con el ID: $idDiscoAlmacenamiento";
            $Contenido = ['Proceso: ', $Proceso, 'Período: ', $periodo, 'Archivo: ', $archivo, 'Mensaje: ', $Mensaje, 'Cliente: ', $ClienteApp];
            NotificacionesClass::enviarNotificacionProceso($CobroId, $Asunto, $Tags, $Contenido, $EmailUsers, $AgendaId, $EstadoId, $Mensaje, $Titulo, $CategoriaAgenda);
            return false;
        }

        $existeDirrectorio = $disk->exists($rutaFormateada);

        //Si no existe el directorio definido de sale del proceso finalizándolo con error
        if( !$existeDirrectorio )
        {
            $EstadoId = 17;
            $Mensaje = "No existe el directorio: $rutaFormateada";
            $Contenido = ['Proceso: ', $Proceso, 'Período: ', $periodo, 'Archivo: ', $archivo, 'Mensaje: ', $Mensaje, 'Cliente: ', $ClienteApp];
            NotificacionesClass::enviarNotificacionProceso($CobroId, $Asunto, $Tags, $Contenido, $EmailUsers, $AgendaId, $EstadoId, $Mensaje, $Titulo, $CategoriaAgenda);
            return false;
        }


        //Si no existe el directorio definido de sale del proceso finalizándolo con error
        if( empty($hojasLectura) )
        {
            $EstadoId = 17;
            $Mensaje = "No existen feinidas las hojas del archivo a leer";
            $Contenido = ['Proceso: ', $Proceso, 'Período: ', $periodo, 'Archivo: ', $archivo, 'Mensaje: ', $Mensaje, 'Cliente: ', $ClienteApp];
            NotificacionesClass::enviarNotificacionProceso($CobroId, $Asunto, $Tags, $Contenido, $EmailUsers, $AgendaId, $EstadoId, $Mensaje, $Titulo, $CategoriaAgenda);
            return false;
        }

        $archivo = (empty($archivo)) ? $rutaFormateada : $archivo;
        $subnomina_id = SubNominaClass::generarSubNomina($IdAgenda, $cobro_id, $empresa_id = 1, $periodo, $user_id = 1, $archivo, $CategoriaAgenda);

        //Obtener los archivos del storage
        $archivos = $disk->files($rutaFormateada);

        foreach($hojasLectura as $hoja)
        {
       
            $cantidadArchivos = 0;
            $cantidadGrabados = 0;

            foreach($archivos as $archivo)
            {
                $archivoPath = $archivo; 
                $archivoName = basename($archivo);
                $archivoPatron = preg_match($expresionRegularArchivo, $archivoName);
                $rutaDescarga = $pathLocal . $archivoName;

                //Verifica que el archivo cumpla con los el patrón de nombrre
                if( $archivoPatron )
                {

                    $importar = $disk->path($archivoPath);

                    $descarga = Storage::disk('public')->put($rutaDescarga, $disk->get($archivoPath));

                    if( $descarga )
                    {

                        $importar = Storage::disk('public')->path($rutaDescarga);
        
                        $ejecutar = new DeudaMultipleImportarMain($IdAgenda, $cobro_id, $user_id, $estado_id = 4, $empresa_id, $periodo, $fecha_entrega, $plazo_sla = 10, $CategoriaNomina, $subnomina_id, $CategoriaAgenda, $accion, $generaBitacora, $filaInicioLectura, $columnaInicioLectura, $archivoName);
                        
                        $ejecutar->onlySheets($hoja);
        
                        Excel::import($ejecutar, $importar);
      
                        //Elimina el archivo poara no acumular en el servidor
                        Storage::disk('public')->delete($rutaDescarga);

                    }else
                    {
                        AgendaProceso::updateAgenda($IdAgenda, 16, "Archivo no descargado: $archivo", $CategoriaNomina, $CategoriaAgenda);
                    }

                    $cantidadGrabados++;

                }//FIN if( $archivoPatron )

                $cantidadArchivos++;

            }//FIN foreach($archivos as $archivo)


        }//FIN foreach($hojasLectura as $hoja)

        //Siempre se actualiza la subnomina
        SubNominaClass::actualizaSubNomina($IdAgenda, $subnomina_id, $cobro_id, $periodo, $CategoriaAgenda);

        $totalRegistrosProcesados = Deuda::getTotalBySubNomina($subnomina_id);

        //Si no existen registros insertados en tabla Deuda se dispara un término
        if( $totalRegistrosProcesados === 0 )
        {
            $EstadoId = 7;
            $Mensaje = "Proceso finaliza sin ingresar registros de los archivos de la ruta: $rutaFormateada";
            $Contenido = ['Proceso: ', $Proceso, 'Período: ', $periodo, 'Archivo: ', $archivo, 'Mensaje: ', $Mensaje, 'Cliente: ', $ClienteApp];
            NotificacionesClass::enviarNotificacionProceso($CobroId, $Asunto, $Tags, $Contenido, $EmailUsers, $AgendaId, $EstadoId, $Mensaje, $Titulo, $CategoriaAgenda);
            return false;
        }        


        //Actualiza los campos asignados como base-poliza
        PolizaClass::generarActualizacionCampos($IdAgenda, 'entrada', $cobro_id, $subnomina_id, $CategoriaAgenda);

        //Siempre se evalúa la generación de débitos
        DebitoClass::generarDebitos($IdAgenda, $CobroId, $empresa_id, $subnomina_id, $user_id, $categoria, $tipo_documento, $plazo_vencimiento, $recauda, $CategoriaAgenda, $configuraciones);


        //23 = actualización de cartera de clientes
        if(in_array(23, $procesosEjecutar))
        {
            PolizaClass::generarActualizacionCartera($IdAgenda, $subnomina_id, $actualizaCartera, $categoria, [], $CategoriaAgenda);
        }

        //5 = importar contactos a la plataforma
        if(in_array(5, $procesosEjecutar))
        {
            ContactoController::generaContactoDebitoImportado($IdAgenda, $subnomina_id, $empresa_id, $cobro_id, $CategoriaAgenda);
        }

        //31 = Crear cliente automáticamente con rut
        if(in_array(31, $procesosEjecutar))
        {
            ClienteClass::generarProcesoCrearClientePrimario($IdAgenda, $subnomina_id, $CategoriaAgenda);
        }

        //37 = actualizar información clientes
        if(in_array(37, $procesosEjecutar))
        {
            ClienteClass::generarProcesoActualizarClientes($IdAgenda, $subnomina_id, $CategoriaAgenda);

            if((int)$cobro_id == 26)
            {
                ClienteClass::generarProcesoActualizarClientesNominaEspecial($IdAgenda, $subnomina_id, $CategoriaAgenda);
            }
        }
            
        //32 = crear clientes secundarios en carga débitos
        if(in_array(32, $procesosEjecutar))
        {
            ClienteClass::generarProcesoCrearClienteSecundario($IdAgenda, $subnomina_id, $CategoriaAgenda);
        }

        //33 = Asignar campaña a usuario dinámicamente
        if(in_array(33, $procesosEjecutar))
        {
            AsignacionCarteraClass::generarProcesoAsignacion($IdAgenda, $subnomina_id, $CategoriaAgenda);
        }

        //38 = Actualizar Información clientes API
        if(in_array(38, $procesosEjecutar))
        {
            $matriz = [
                    ["id" => "35", "titulo" => "Sexo", "nombre"  => "disponible_1", "actualizar_campo" => "sexo"],
                    ["id" => "44", "titulo" => "Nombres", "nombre"  => "nombres", "actualizar_campo" => "nombre"],
                    ["id" => "45", "titulo" => "Apellido Paterno", "nombre"  => "apellidos_1", "actualizar_campo" => "apellidoPaterno"],
                    ["id" => "46", "titulo" => "Apellido Materno", "nombre"  => "apellidos_2", "actualizar_campo" => "apellidoMaterno"],
                    ["id"  => "49", "titulo" => "FecNacimiento", "nombre" => "fecha_1", "actualizar_campo" => "fechaNacimiento"]
            ];
            $matrizDatos = $matriz;
            $whereNull = [];

            //Genero Matriz Or Where
            foreach($matrizDatos as $dato)
            {
                $whereNull[] = $dato['nombre'];
            }

            //Seleccionar Datos de tabla Deudas
            $deudas = Deuda::where("deudas.estado_id", "=", "1")->where("deudas.subnomina_id", "=", $subnomina_id)->where(function($query) use ($whereNull){
                    $query->orWhereNull($whereNull);
                })->get();

            foreach($deudas as $deuda)
            {
                $deudaId = $deuda->id;
                $update['estado_id'] = 4;//Pendiente
                Deuda::where("id", "=", $deudaId)->update($update);   
            }
        }

        //39 = Actualizar campos desde Base Histórica
        if(in_array(39, $procesosEjecutar))
        {    
            $tipo = 'entrada';
            $baseHistorica = new OrigenHistoricoClass($IdAgenda, $tipo, $cobro_id, $subnomina_id, $CategoriaAgenda);
            $baseHistorica->generarConsumo();
        }

        //40 = verificar y asignar estado por edad
        if(in_array(40, $procesosEjecutar))
        {    
            $actualizacionEstado = new ActualizacionEstadosDeudasClass($IdAgenda, $cobro_id, $subnomina_id, $CategoriaAgenda);
            $actualizacionEstado->generarConsumo(16);
        }

        // Inicio Generación de bitácora
        AgendaProceso::updateAgenda($IdAgenda, 16, 'Generación bitácora de proceso.', 'bitácora proceso', $CategoriaAgenda);

        $totalArchivo = $cantidadArchivos;
        $totalGuardado = $cantidadGrabados;
        $totalErrores = ($totalArchivo - $totalGuardado);

        $datoBitacoraProceso = [
            'categoria' => 'débitos',
            'fecha' => now(),
            'glosa' => 'Carga Débito: Ruta ' . $rutaFormateada . ' Período '. $periodo . ' Subnómina ID '. $subnomina_id,
            'parametro1' => $rutaFormateada,
            'parametro2' => $periodo,
            'parametro3' => 'Total: ' . number_format($totalArchivo, 0, ',', '.') . ' | Cargados: '.number_format($totalGuardado, 0, ',', '.') . ' | Errores: ' .number_format($totalErrores, 0, ',', '.'),
            'parametro4' => NULL,
            'texto' => 'Carga Débito: Ruta ' . $rutaFormateada . ' Período '. $periodo . ' Subnómina ID '. $subnomina_id,
            'modulo' =>'deudas',
            'cobro_id' => $cobro_id,
            'empresa_id' => $empresa_id,
        ];
        BitacoraProceso::createBitacoraProceso($datoBitacoraProceso);
        // Fin Generación de bitácora

        if($accion == 'ejecutar')
        {
            $msj  = 'Proceso finalizado con éxito';
        }elseif($accion == 'validar'){
            $msj  = 'Proceso de validación finalizado con éxito';
        }
        
        $msj .= "<br /><br />";
        $msj .= "Total Archivos Leídos: " . $totalArchivo;
        
        if($accion == 'ejecutar')
        {
            $msj .= "<br />Total Grabados: " . $totalGuardado;
        }

        $EstadoId = 7;
        $Mensaje = $msj;
        $Contenido = ['Proceso: ', $Proceso, 'Período: ', $periodo, 'Archivo: ', $archivo, 'Mensaje: ', $Mensaje, 'Cliente: ', $ClienteApp];
        NotificacionesClass::enviarNotificacionProceso($CobroId, $Asunto, $Tags, $Contenido, $EmailUsers, $AgendaId, $EstadoId, $Mensaje, $Titulo, $CategoriaAgenda);

        return true;

    }

    public function importarDebito(int $IdAgenda, string $email_user, string|null $archivo, int $cobro_id, string $periodo, string|null $fecha_entrega = NULL, string $accion, $matrizConfig = [])
    {
        ini_set('memory_limit', '3024M');

        $userAgenda = AgendaProceso::getEmailUserAgendaId($IdAgenda);
        // $userEmail = $userAgenda["email"];
        // $userNombre = $userAgenda["nombre"];
        $userId = $userAgenda["id"];
        // $userEmpresaId = $userAgenda["empresa_id"];

        $matrizConfig = (array)$matrizConfig;

        $idDiscoAlmacenamiento = $matrizConfig["idDiscoAlmacenamiento"];
        $rutaAlmacenamiento = $matrizConfig["rutaAlmacenamiento"];
        $filaInicioLectura = $matrizConfig["filaInicioLectura"];
        $columnaInicioLectura = $matrizConfig["columnaInicioLectura"];
        $hojasLectura = $matrizConfig["hojasLectura"];

        //Obtengo los datos del formulario enviado vía POST
        $periodoForm = $periodo;
        $fechaArchivo = date("Y-m-d");
        $estado_id = 1;//estado transitorio
        $user_id = $userId;//Administrador
        $categoriaAgenda = 'importar débito';

        $emailProceso = new BrevoComunicacion();
        $emailProceso->setTemplateHTML(1);
        $emailProceso->setContenidoVariable(['{V1}', '{V2}', '{V3}', '{V4}', '{V5}', '{V6}', '{V7}', '{V8}', '{V9}', '{V10}']);
        $emailProceso->setTags(['Debitos']);
        $emailProceso->setAsunto('Importación de Debitos '.$periodo);

        $matrizMesesNombres = [
            "01" => "enero", "02" => "febrero", "03" => "marzo", "04" => "abril", "05" => "mayo", "06" => "junio",
            "07" => "julio", "08" => "agosto", "09" => "septiembre", "10" => "octubre", "11" => "noviembre", "12" => "diciembre"
        ];
        
        try{

            AgendaProceso::updateAgenda($IdAgenda, 16, 'Proceso iniciado.', 'inicio', $categoriaAgenda);
            $emailProceso->setContenidoValores(['Proceso: ', 'Importación de Debitos', 'Período: ', $periodo, 'Archivo: ', $archivo, 'Estado: ', 'Iniciado', 'Cliente: ', env('APP_CLIENTE')]);
            $emailProceso->setTo($email_user);
            $emailProceso->enviarEmailBrevo();

            $procesoBitacora = ProcesoSeleccionado::select('estado_id')->where('proceso_id', '=', 28)->where('cobro_id', '=', $cobro_id)->first();
            $generaBitacora = $procesoBitacora->estado_id;// 1 o 2

            $procesosEjecutar = [];
            $procesos = ProcesoSeleccionado::select('proceso_id')->where('cobro_id', '=', $cobro_id)->where('estado_id', '=', 1)->get();
            foreach($procesos as $proceso)
            {
                $procesosEjecutar[] = $proceso->proceso_id;
            }

            //Selecciono datos de los modelos Cobrp y ColumnaNomina
            $cobros = Cobro::where('id', $cobro_id)->first();
            $cobro_id = $cobros->id;
            $categoriaNomina = $cobros->categoria;
            $plazo_sla = $cobros->plazo_sla;
            $delimitador = $cobros->importar_delimitador;
            $importar_formato = $cobros->importar_formato;
            $actualizaCartera = $cobros->actualizar_cartera;
            $categoria = $cobros->categoria;
            $empresa_id = $cobros->empresa_id;
            $plazo_vencimiento = $cobros->plazo_vencimiento;
            $tipo_documento = $cobros->tipo_documento;
            $recauda = $cobros->recauda;
            $categoria = $cobros->categoria;


            $configuraciones = Configuracion::getConfiguraciones($cobro_id, [4]);
            $activarNominaRecaudacion = (isset($configuraciones["activarNominaRecaudacion"])) ? $configuraciones["activarNominaRecaudacion"]["valor"] : NULL;
            $debitoCampoSumaTotal = (isset($configuraciones["debitoCampoSumaTotal"])) ? $configuraciones["debitoCampoSumaTotal"]["valor"] : NULL;
            $debitoCampoRut = (isset($configuraciones["debitoCampoRut"])) ? $configuraciones["debitoCampoRut"]["valor"] : NULL;
            $debitoCampoCodigo = (isset($configuraciones["debitoCampoCodigo"])) ? $configuraciones["debitoCampoCodigo"]["valor"] : NULL;
            $debitoCampoFolio = (isset($configuraciones["debitoCampoFolio"])) ? $configuraciones["debitoCampoFolio"]["valor"] : NULL;
            $debitoCampoRazonSocial = (isset($configuraciones["debitoCampoRazonSocial"])) ? $configuraciones["debitoCampoRazonSocial"]["valor"] : NULL;
            $debitoCampoRazonSocial = (isset($configuraciones["debitoCampoRazonSocial"])) ? $configuraciones["debitoCampoRazonSocial"]["valor"] : NULL;

            $debitoUnicoPorNomina = (isset($configuraciones["debitoUnicoPorNomina"])) ? $configuraciones["debitoUnicoPorNomina"]["valor"] : NULL;
            $debitoUnicoCampoRut = (isset($configuraciones["debitoUnicoCampoRut"])) ? $configuraciones["debitoUnicoCampoRut"]["valor"] : NULL;
            $debitoUnicoCampoRazonSocial = (isset($configuraciones["debitoUnicoCampoRazonSocial"])) ? $configuraciones["debitoUnicoCampoRazonSocial"]["valor"] : NULL;            
            


            if(($activarNominaRecaudacion === false) && ($recauda == '1'))
            {
                $msj = 'La nómina está definida como recaudadora, faltan configuraciones en los procesos';
                AgendaProceso::updateAgenda($IdAgenda, 17, $msj, 'error', $categoriaAgenda);
                $emailProceso->setContenidoValores(['Proceso: ', 'Importación de Debitos', 'Período: ', $periodo, 'Archivo: ', $archivo, 'Estado: ', $msj, 'Cliente: ', env('APP_CLIENTE')]);
                $emailProceso->setTo($email_user);
                $emailProceso->enviarEmailBrevo();
                return false;
            }


            if($activarNominaRecaudacion === true && $debitoUnicoPorNomina == false)
            {
                if(empty($debitoCampoSumaTotal) || empty($debitoCampoRut) || empty($debitoCampoCodigo) || empty($debitoCampoFolio) || empty($debitoCampoRazonSocial) )
                {
                    $msj = 'La nómina está configurada para recaudar, faltan configuraciones de campos en los procesos';
                    AgendaProceso::updateAgenda($IdAgenda, 17, $msj, 'error', $categoriaAgenda);
                    $emailProceso->setContenidoValores(['Proceso: ', 'Importación de Debitos', 'Período: ', $periodo, 'Archivo: ', $archivo, 'Estado: ', $msj, 'Cliente: ', env('APP_CLIENTE')]);
                    $emailProceso->setTo($email_user);
                    $emailProceso->enviarEmailBrevo();
                    return false;
                }            
            }

            if($activarNominaRecaudacion === false && $debitoUnicoPorNomina == true)
            {
                if(empty($debitoUnicoCampoRut) || empty($debitoUnicoCampoRazonSocial) )
                {
                    $msj = 'La nómina está configurada como recaudador único, faltan configuraciones de campos en los procesos';
                    AgendaProceso::updateAgenda($IdAgenda, 17, $msj, 'error', $categoriaAgenda);
                    $emailProceso->setContenidoValores(['Proceso: ', 'Importación de Debitos', 'Período: ', $periodo, 'Archivo: ', $archivo, 'Estado: ', $msj, 'Cliente: ', env('APP_CLIENTE')]);
                    $emailProceso->setTo($email_user);
                    $emailProceso->enviarEmailBrevo();
                    return false;
                }            
            }            

            list($a, $m, $d) = explode("-", $periodo);
            list($a1, $m1, $d1) = explode("-", $fechaArchivo);

            $MES_NOMBRE_MAYUSC = strtoupper($matrizMesesNombres[$m]);
            $MES_NOMBRE_MINUSC = $matrizMesesNombres[$m];
            $MES_NOMBRE_PERIODO_MAYUSC = strtoupper($matrizMesesNombres[$m1]);
            $MES_NOMBRE_PERIODO_MINUSC = $matrizMesesNombres[$m1];

            $arrayVariables = ["[AAAA]", "[MM]", "[DD]", "[AAAA-MM-DD]", "[Y]", "[M]", "[D]", "[MES_NOMBRE_MAYUSC]", "[MES_NOMBRE_MINUSC]", "[MES_NOMBRE_PERIODO_MAYUSC]", "[MES_NOMBRE_PERIODO_MINUSC]"];
            $arrayValores = [$a, $m, $d, $periodo, $a1, $m1, $d1, $MES_NOMBRE_MAYUSC, $MES_NOMBRE_MINUSC, $MES_NOMBRE_PERIODO_MAYUSC, $MES_NOMBRE_PERIODO_MINUSC];

            $rutaS3 = str_replace($arrayVariables, $arrayValores, $rutaAlmacenamiento);
            $archivoS3 = str_replace($arrayVariables, $arrayValores, $cobros->disco_archivo);

            if(!empty($archivo))
            {
                $archivo = $archivo;
            }else{
                $archivo = $archivoS3;
            }

            $rutaBusquedaS3 = $rutaS3.'/'.$archivo;
            $rutaDescarga = 'cobro_'.$cobro_id.'/'.$archivo;
            $descarga = false;

            $respuestaDisck = $this->getDiscoById($idDiscoAlmacenamiento);
            $disk = $respuestaDisck['disk'];

            $existe = $disk->exists($rutaBusquedaS3);

            if($existe)
            {
                AgendaProceso::updateAgenda($IdAgenda, 16, 'Inicia descarga del archivo: ' . $archivo, 'descarga archivo', $categoriaAgenda);

                $descarga = Storage::disk('public')->put($rutaDescarga, $disk->get($rutaBusquedaS3));
                //$stream = $disk->readStream($rutaBusquedaS3);
                //$descarga = Storage::disk('public')->writeStream($rutaBusquedaS3, $stream);

                    if($descarga == false)
                    {
                        $msj = 'Hubo un problema con la descarga del archivo, favor intentalo nuevamente';
                        
                        AgendaProceso::updateAgenda($IdAgenda, 17, $msj, 'error', $categoriaAgenda);

                        $emailProceso->setContenidoValores(['Proceso: ', 'Importación de Debitos', 'Período: ', $periodo, 'Archivo: ', $archivo, 'Estado: ', $msj, 'Cliente: ', env('APP_CLIENTE')]);
                        $emailProceso->setTo($email_user);
                        $emailProceso->enviarEmailBrevo();

                        return true;
   
                    }
         
                AgendaProceso::updateAgenda($IdAgenda, 16, 'Descarga del archivo realizada: ' . $descarga, 'descarga archivo', $categoriaAgenda);

            }else
            {

                $msj = 'No existe el archivo para importar, el nombre del archivo debe ser: ';
                $msj .= '<br />';
                $msj .= $archivoS3;
                $msj .= '<br />Ruta: <br />';
                $msj .= $rutaS3;

                AgendaProceso::updateAgenda($IdAgenda, 17, $msj, 'error', $categoriaAgenda);
                $emailProceso->setContenidoValores(['Proceso: ', 'Importación de Debitos', 'Período: ', $periodo, 'Archivo: ', $archivo, 'Estado: ', $msj, 'Cliente: ', env('APP_CLIENTE')]);
                $emailProceso->setTo($email_user);
                $emailProceso->enviarEmailBrevo();

                return true;
            }
    
            $nombre = $archivo;
            $importar = Storage::disk('public')->path($rutaDescarga);

            /*
            $keyTitulosArchivo = [];
            $matrizValTrue = [];
            if( $cobros->importar_formato == 'excel' ){

                AgendaProceso::updateAgenda($IdAgenda, 16, 'Verificando columnas del archivo', 'validación columnas', $categoriaAgenda);

                $datos = Excel::toCollection(new DeudaImportar, $importar);

                foreach ($datos[0][0] as $key => $value) {
                    array_push($keyTitulosArchivo, $key);
                }
                foreach ($matrizValidacion as $matrizVal) {
                    $indice = $matrizVal['indice']-1;
                    $existeKey = array_key_exists($indice, $keyTitulosArchivo);
                    if($existeKey == true)
                    {
                        array_push($matrizValTrue, $matrizVal['indice']);
                    }
                    
                }
                
                if( count($matrizValTrue) != count($matrizValidacion) )
                {
                    $msj = 'Los campos del archivo no son iguales a la configuración de la nómina';

                    $emailProceso->setContenidoValores(['Proceso: ', 'Importación de Debitos', 'Período: ', $periodo, 'Archivo: ', $archivoS3, 'Mensaje: ', $msj, 'Cliente: ', env('APP_CLIENTE')]);
                    $emailProceso->setTo($email_user);
                    $emailProceso->enviarEmailBrevo();
                    AgendaProceso::updateAgenda($IdAgenda, 17, $msj, 'error', $categoriaAgenda);
                    return true;
                    
                }
            }
            */

            $subnomina_id = SubNominaClass::generarSubNomina($IdAgenda, $cobro_id, $empresa_id, $periodoForm, $user_id, $archivo, $categoriaAgenda);

            //variables para seguir una secuencia
            $guardados = 0;
            $totalArchivo = 0;
                
            if( ($importar_formato == 'txt') && ($delimitador == 'punto coma' or $delimitador == 'coma') ){

                AgendaProceso::updateAgenda($IdAgenda, 16, 'Inicia lectura de los datos del archivo', 'lectura archivo', $categoriaAgenda);

                $ejecutar = new DeudaTxtImportar($delimitador, $rutaDescarga = $importar, $cobro_id, $empresa_id, $estado_id, $user_id, $IdAgenda, $periodo, $fecha_entrega, $plazo_sla, $categoriaNomina, $subnomina_id, $categoriaAgenda, $accion, $generaBitacora);
                $ejecutar->generarImportacion();
                $totalArchivo = $ejecutar->getTotalRegistros();
                $totalArchivoGuardados = $ejecutar->getTotalRegistrosGuardados();
                $nombre_archivo = $ejecutar->getLogErrores();

            }elseif( ($importar_formato == 'txt') && ($delimitador == 'ancho fijo') ){

                AgendaProceso::updateAgenda($IdAgenda, 16, 'Inicia lectura de los datos del archivo', 'lectura archivo', $categoriaAgenda);

                $ejecutar = new DeudaTxtAnchoFijoImportar($delimitador, $rutaDescarga = $importar, $cobro_id, $empresa_id, $estado_id, $user_id, $IdAgenda, $periodo, $fecha_entrega, $plazo_sla, $categoriaNomina, $subnomina_id, $categoriaAgenda, $accion, $generaBitacora);
                $ejecutar->generarImportacion2();
                $totalArchivo = $ejecutar->getTotalRegistros();
                $totalArchivoGuardados = $ejecutar->getTotalRegistrosGuardados();
                $nombre_archivo = $ejecutar->getLogErrores();

            }elseif( $cobros->importar_formato == 'excel' || $cobros->importar_formato == 'csv' ){
            
                // RRG: Prueba mejora performance lectura excel 01/12/2025
                //$spreadsheet = IOFactory::load($importar);
                //$totalHojas = $spreadsheet->getSheetCount();                
                $reader = IOFactory::createReaderForFile($importar);
                $worksheetInfo = $reader->listWorksheetInfo($importar);
                $totalHojas = count($worksheetInfo);
                unset($reader);                
                
                if($totalHojas == 1)
                {

                    AgendaProceso::updateAgenda($IdAgenda, 16, 'Inicia lectura de los datos del archivo', 'lectura archivo', $categoriaAgenda);

                    $ejecutar = new Deuda3Importar($IdAgenda, $cobro_id, $user_id, $estado_id, $empresa_id, $periodo, $fecha_entrega, $plazo_sla,$categoriaNomina, $subnomina_id, $categoriaAgenda, $accion, $generaBitacora);
                    Excel::import($ejecutar, $importar);
                    $totalArchivo = $ejecutar->getTotalRegistros();
                    $totalArchivoGuardados = $ejecutar->getTotalRegistrosGuardados();
                    $nombre_archivo = $ejecutar->getLogErrores();

                }elseif($totalHojas > 1)
                {

                    $msj = 'Archivo <strong>' . $archivo . '</strong> tiene más de una hoja, favor revísa el archivo y elimina las hojas adicionales.';
                    AgendaProceso::updateAgenda($IdAgenda, 17, $msj, 'error', $categoriaAgenda);
                    $emailProceso->setContenidoValores(['Proceso: ', 'Importación de Debitos', 'Período: ', $periodo, 'Archivo: ', $archivo, 'Estado: ', $msj, 'Cliente: ', env('APP_CLIENTE')]);
                    $emailProceso->setTo($email_user);
                    $emailProceso->enviarEmailBrevo();

                    return false;

                }
            
            }
   
            $rutaDisco = 'reportes/';

            if(!empty($nombre_archivo))
            {
                $nombreArchivo = basename($nombre_archivo);
                $disk->put($rutaDisco.$nombreArchivo, Storage::disk('public')->get($nombreArchivo));
                Storage::disk('public')->delete($nombreArchivo);
            }

            //Siempre se actualiza la subnomina
            SubNominaClass::actualizaSubNomina($IdAgenda, $subnomina_id, $cobro_id, $periodoForm, $categoriaAgenda);

            //Siempre se evalúa la generación de débitos
            DebitoClass::generarDebitos($IdAgenda, $cobro_id, $empresa_id, $subnomina_id, $user_id, $categoria, $tipo_documento, $plazo_vencimiento, $recauda, $categoriaAgenda, $configuraciones);

            //Actualiza los campos asignados como base-poliza
            PolizaClass::generarActualizacionCampos($IdAgenda, 'entrada', $cobro_id, $subnomina_id, $categoriaAgenda);

            /*
                Genera el proceso de creación de cliente y contacto
                23 = actualización de cartera de clientes
            */
            if(in_array(23, $procesosEjecutar))
            {
                PolizaClass::generarActualizacionCartera($IdAgenda, $subnomina_id, $actualizaCartera, $categoria, [], $categoriaAgenda);
            }

            /*
                Genera el proceso de creación de cliente y contacto
                5 = importar contactos a la plataforma
            */
            if(in_array(5, $procesosEjecutar))
            {
                ContactoController::generaContactoDebitoImportado($IdAgenda, $subnomina_id, $empresa_id, $cobro_id, $categoriaAgenda);
            }

            /*
                31 = Crear cliente automáticamente con rut
            */
            if(in_array(31, $procesosEjecutar))
            {
                ClienteClass::generarProcesoCrearClientePrimario($IdAgenda, $subnomina_id, $categoriaAgenda);
            }

            /*
                37 = actualizar información clientes
            */
            if(in_array(37, $procesosEjecutar))
            {
                ClienteClass::generarProcesoActualizarClientes($IdAgenda, $subnomina_id, $categoriaAgenda);

                if((int)$cobro_id == 26)
                {
                    ClienteClass::generarProcesoActualizarClientesNominaEspecial($IdAgenda, $subnomina_id, $categoriaAgenda);
                }
            }
            
            /*
                32 = crear clientes secundarios en carga débitos
            */
            if(in_array(32, $procesosEjecutar))
            {
                ClienteClass::generarProcesoCrearClienteSecundario($IdAgenda, $subnomina_id, $categoriaAgenda);
            }

            /*
                33 = Asignar campaña a usuario dinámicamente
            */
            if(in_array(33, $procesosEjecutar))
            {
                AsignacionCarteraClass::generarProcesoAsignacion($IdAgenda, $subnomina_id, $categoriaAgenda);
            }


            if(in_array(38, $procesosEjecutar))
            {

                $matriz = [
                        ["id" => "35", "titulo" => "Sexo", "nombre"  => "disponible_1", "actualizar_campo" => "sexo"],
                        ["id" => "44", "titulo" => "Nombres", "nombre"  => "nombres", "actualizar_campo" => "nombre"],
                        ["id" => "45", "titulo" => "Apellido Paterno", "nombre"  => "apellidos_1", "actualizar_campo" => "apellidoPaterno"],
                        ["id" => "46", "titulo" => "Apellido Materno", "nombre"  => "apellidos_2", "actualizar_campo" => "apellidoMaterno"],
                        ["id"  => "49", "titulo" => "FecNacimiento", "nombre" => "fecha_1", "actualizar_campo" => "fechaNacimiento"]
                ];
                $matrizDatos = $matriz;
                $whereNull = [];

                //Genero Matriz Or Where
                foreach($matrizDatos as $dato)
                {
                    $whereNull[] = $dato['nombre'];
                }

                //Seleccionar Datos de tabla Deudas
                $deudas = Deuda::where("deudas.estado_id", "=", "1")
                                ->where("deudas.subnomina_id", "=", $subnomina_id)
                                ->where(function($query) use ($whereNull){
                                    $query->orWhereNull($whereNull);
                                })
                                ->get();
                                
                foreach($deudas as $deuda)
                {
                    $deudaId = $deuda->id;
                    $update['estado_id'] = 4;//Pendiente
                    Deuda::where("id", "=", $deudaId)->update($update);   
                }
            }

            /*
                39 = Actualizar campos desde Base Histórica
            */
            if(in_array(39, $procesosEjecutar))
            {    
                $tipo = 'entrada';
                $baseHistorica = new OrigenHistoricoClass($IdAgenda, $tipo, $cobro_id, $subnomina_id, $categoriaAgenda);
                $baseHistorica->generarConsumo();
            }

            /*
                40 = verificar y asignar estado por edad
            */
            if(in_array(40, $procesosEjecutar))
            {    
                $actualizacionEstado = new ActualizacionEstadosDeudasClass($IdAgenda, $cobro_id, $subnomina_id, $categoriaAgenda);
                $actualizacionEstado->generarConsumo(16);
            }

            $existsFile = Storage::disk('public')->exists($rutaDescarga);

            if($existsFile)
            {
                $deleteFile = Storage::disk('public')->delete($rutaDescarga);
    
                if($deleteFile)
                {
                    AgendaProceso::updateAgenda($IdAgenda, 16, 'Archivo '.$archivo.' eliminado del servidor.', 'eli', $categoriaAgenda); 
                }                
            }

            AgendaProceso::updateAgenda($IdAgenda, 16, 'Generación bitácora de proceso.', 'bitácora proceso', $categoriaAgenda);
            $totalArchivo = $totalArchivo;
            $totalGuardado = $guardados;
            $totalErrores = ($totalArchivo - $totalGuardado);

            $datoBitacoraProceso = [
                'categoria' => 'débitos',
                'fecha' => now(),
                'glosa' => 'Carga Débito: Archivo ' . $nombre . ' Período '. $periodoForm . ' Subnómina ID '. $subnomina_id,
                'parametro1' => $nombre,
                'parametro2' => $periodoForm,
                'parametro3' => 'Total: ' . number_format($totalArchivo, 0, ',', '.') . ' | Cargados: '.number_format($totalGuardado, 0, ',', '.') . ' | Errores: ' .number_format($totalErrores, 0, ',', '.'),
                'parametro4' => NULL,
                'texto' => 'Carga Débito: Archivo ' . $nombre . ' Período '. $periodoForm . ' Subnómina ID '. $subnomina_id,
                'modulo' =>'deudas',
                'cobro_id' => $cobro_id,
                'empresa_id' => $empresa_id,
            ];

            BitacoraProceso::createBitacoraProceso($datoBitacoraProceso);
        
            if($accion == 'ejecutar')
            {
                $msj  = 'Proceso finalizado con éxito';
            }elseif($accion == 'validar'){
                $msj  = 'Proceso de validación finalizado con éxito';
            }
            
            $msj .= "<br /><br />";
            $msj .= "Total Filas Leídas: " . $totalArchivo;
            
            if($accion == 'ejecutar')
            {
                $msj .= "<br />Total Grabados: " . $totalArchivoGuardados;
            }elseif($accion == 'validar' && empty($nombre_archivo) ) 
            {
                $msj .= "<br />No se encontraron errores";
            }elseif($accion == 'validar' && !empty($nombre_archivo) ) 
            {
                $msj .= "<br />Se encontraron errores, descarga y revisa el archivo.";                
            }

            if(!empty($nombre_archivo))
            {
                $msj .= "<br /><br />";
                $msj .= "<p><a class='btn btn-success-light' href='".route('descargas.storage',['idNomina='.$cobro_id, 'archivo='.$nombreArchivo, 'ruta='.$rutaDisco])."' target='_blank'>Descargar: ".$nombreArchivo."</a></p>";
            }
            $emailProceso->setContenidoValores(['Proceso: ', 'Importación de Debitos', 'Período: ', $periodo, 'Archivo: ', $archivo, 'Estado: ', $msj, 'Cliente: ', env('APP_CLIENTE')]);
            $emailProceso->setTo($email_user);
            $emailProceso->enviarEmailBrevo();

            AgendaProceso::updateAgenda($IdAgenda, 7, $msj, 'termino', $categoriaAgenda);

            }catch(Exception $e){
            
                $msj = 'Excepción 3:  ' . ExcepcionHelpers::getExcepcion($e);
                $emailProceso->setContenidoValores(['Proceso: ', 'Importación de Debitos', 'Período: ', $periodo, 'Archivo: ', $archivo, 'Estado: ', $msj, 'Cliente: ', env('APP_CLIENTE')]);
                $emailProceso->setTo($email_user);
                $emailProceso->enviarEmailBrevo();
                AgendaProceso::updateAgenda($IdAgenda, 17, $msj, 'error', $categoriaAgenda);

                return false;

            }

        return true;
    }

    public function importarRendicionDinamica(int $IdAgenda, string $email_user, string|null $archivo, int $cobro_id, string $periodo, string $fecha_entrega, string $accion, int $rendicionRecaudadorId)
    {
        //ini_set('memory_limit', '3024M');

        $userAgenda = AgendaProceso::getEmailUserAgendaId($IdAgenda);
        // $userEmail = $userAgenda["email"];
        // $userNombre = $userAgenda["nombre"];
        $userId = $userAgenda["id"];
        // $userEmpresaId = $userAgenda["empresa_id"];

        $emailProceso = new BrevoComunicacion();
        $emailProceso->setTemplateHTML(1);
        $emailProceso->setContenidoVariable(['{V1}', '{V2}', '{V3}', '{V4}', '{V5}', '{V6}', '{V7}', '{V8}', '{V9}', '{V10}']);
        $emailProceso->setTags(['Debitos']);
        $emailProceso->setAsunto('Importación de Rendiciones '.$fecha_entrega);

        $categoriaAgenda = 'importar rendición dinámica';
        
        try{

            AgendaProceso::updateAgenda($IdAgenda, 16, 'Proceso iniciado.', 'inicio', $categoriaAgenda);
            $emailProceso->setContenidoValores(['Proceso: ', 'Importación de Rendición', 'Período: ', $periodo, 'Archivo: ', $archivo, 'Estado: ', 'Iniciado', 'Cliente: ', env('APP_CLIENTE')]);
            $emailProceso->setTo($email_user);
            $emailProceso->enviarEmailBrevo();

            //Log::build(['driver' => 'single', 'path' => storage_path('logs/importacion.log')])->info('Proceso iniciado.');

            $procesoBitacora = ProcesoSeleccionado::select('estado_id')->where('proceso_id', '=', 29)->where('cobro_id', '=', $cobro_id)->first();
            $generaBitacora = $procesoBitacora->estado_id;// 1 o 2

            $procesosEjecutar = [];
            $procesos = ProcesoSeleccionado::select('proceso_id')
                                            ->where('cobro_id', '=', $cobro_id)
                                            ->where('estado_id', '=', 1)//1=activo
                                            ->get();

            foreach($procesos as $proceso) {
                $procesosEjecutar[] = $proceso->proceso_id;
            }

            //Obtengo los datos del formulario enviado vía POST
            $periodoForm = $periodo;
            $fechaArchivo = date("Y-m-d");
            //Selecciono datos de los modelos Cobrp y ColumnaNomina
            $nomina = Cobro::where('id', $cobro_id)->first();
            $empresa_id = $nomina->empresa_id;
            $rendicionRecaudador = RendicionRecaudador::find($rendicionRecaudadorId);

            $categoriaNomina = "rendición dinámica";
            //$plazo_sla = $cobros->plazo_sla;
            
            $rendicionRecaudadorId = $rendicionRecaudador->id;
            $rendicionRecaudadorTitulo = $rendicionRecaudador->titulo;
            $recaudadorId = $rendicionRecaudador->recaudador_id;
            $delimitador = $rendicionRecaudador->delimitador;
            $formato = $rendicionRecaudador->formato;
            $fila_inicio = $rendicionRecaudador->fila_inicio;
            //$actualizaCartera = $cobros->actualizar_cartera;
            //$categoria = $cobros->categoria;

            $driver = $rendicionRecaudador->disco->driver;
            $key = $rendicionRecaudador->disco->key;
            $clave = $rendicionRecaudador->disco->clave;
            $region = $rendicionRecaudador->disco->region;
            $nombre = $rendicionRecaudador->disco->nombre;
            $url = $rendicionRecaudador->disco->url;
            $ruta = $rendicionRecaudador->disco->ruta;
            $archivoVar = $rendicionRecaudador->archivo;
            $puerto =  $rendicionRecaudador->disco->disco_puerto;
            $tiempo =  $rendicionRecaudador->disco->disco_tiempo;

            $estado_id = 1;//estado transitorio
            $user_id = $userId;//Administrador
            $proceso = "recaudador: $rendicionRecaudadorTitulo";
            $categoria = "rendición: $rendicionRecaudadorId";
            $estadoIdRendEncab = 1;
            $user_asigna_id = $user_id;
            $subnomina_id = 0;

            //$cobro_id = $cobros->id;
            //$empresa_id = $cobros->empresa_id;
            //$plazo_vencimiento = $cobros->plazo_vencimiento;
            //$tipo_documento = $cobros->tipo_documento;
            //$recauda = $cobros->recauda;
            //$categoria = $cobros->categoria;

            list($a, $m, $d) = explode("-", $periodo);
            list($a1, $m1, $d1) = explode("-", $fechaArchivo);
            $arrayVariables = ["[AAAA]", "[MM]", "[DD]", "[AAAA-MM-DD]", "[Y]", "[M]", "[D]"];
            $arrayValores = [$a, $m, $d, $periodo, $a1, $m1, $d1];
            $rutaS3 = str_replace($arrayVariables, $arrayValores, $ruta);
            $archivoS3 = str_replace($arrayVariables, $arrayValores, $archivoVar);

            if(!empty($archivo))
            {
                $archivo = $archivo;
            }else{
                $archivo = $archivoS3;
            }
            $rutaBusquedaS3 = $rutaS3.$archivo;
            $rutaDescarga = 'recaudador_'.$cobro_id.'/'.$archivo;
            $descarga = false;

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
                    'secret' => Crypt::decryptString($clave),
                    'region' => $region,
                    'bucket' => $nombre,
                    'url' => $url
                ]);

            }

            $existe = $disk->exists($rutaBusquedaS3);

            if($existe)
            {
                AgendaProceso::updateAgenda($IdAgenda, 16, 'Inicia descarga del archivo: ' . $archivo, 'descarga archivo', $categoriaAgenda);

                $descarga = Storage::disk('public')->put($rutaDescarga, $disk->get($rutaBusquedaS3));

                    if($descarga == false)
                    {
                        $msj = 'Hubo un problema con la descarga del archivo, favor intentalo nuevamente';
                        
                        AgendaProceso::updateAgenda($IdAgenda, 17, $msj, 'error', $categoriaAgenda);

                        $emailProceso->setContenidoValores(['Proceso: ', 'Importación de Debitos', 'Período: ', $periodo, 'Archivo: ', $archivo, 'Estado: ', $msj, 'Cliente: ', env('APP_CLIENTE')]);
                        $emailProceso->setTo($email_user);
                        $emailProceso->enviarEmailBrevo();

                        return true;
   
                    }
         
                AgendaProceso::updateAgenda($IdAgenda, 16, 'Descarga del archivo realizada: ' . $descarga, 'descarga archivo', $categoriaAgenda);

            }else{

                $msj = 'No existe el archivo para importar, el nombre del archivo debe ser: ';
                $msj .= '<br />';
                $msj .= $archivoS3;
                $msj .= '<br />Ruta: <br />';
                $msj .= $rutaS3;

                AgendaProceso::updateAgenda($IdAgenda, 17, $msj, 'error', $categoriaAgenda);
                $emailProceso->setContenidoValores(['Proceso: ', 'Importación de Debitos', 'Período: ', $periodo, 'Archivo: ', $archivo, 'Estado: ', $msj, 'Cliente: ', env('APP_CLIENTE')]);
                $emailProceso->setTo($email_user);
                $emailProceso->enviarEmailBrevo();

                return true;
            }
    
            $nombre = $archivo;
            //$importar = Storage::disk('public')->path($rutaDescarga);
            $rutaDescarga = Storage::disk('public')->path($rutaDescarga);


            $rendicionEncabezado = RendicionEncabezado::where("archivo", "=", $archivo)
                                                    ->where("proceso", "=", $proceso)
                                                    ->where("categoria", "=", $categoria)
                                                    ->first();
            if(empty($rendicionEncabezado))
            {
                $matrizCreate['rendicion_recaudador_id'] = $rendicionRecaudadorId;                
                $matrizCreate['archivo'] = $archivo;
                $matrizCreate['proceso'] = $proceso;
                $matrizCreate['categoria'] = $categoria;
                $matrizCreate['fecha'] = $fecha_entrega;
                $matrizCreate['total'] = '0';
                $matrizCreate['cantidad'] = '0';
                $matrizCreate['fecha_carga'] = now();
                $matrizCreate['estado_id'] = $estadoIdRendEncab;
                $matrizCreate['user_id'] = $user_asigna_id;
                $matrizCreate['created_at'] = now();
                $matrizCreate['updated_at'] = now();
                $rendiEncab = RendicionEncabezado::createRendicionEncabezado($matrizCreate);
                $rendicionEncabezadoId = $rendiEncab->id;
            }else{
                $rendicionEncabezadoId = $rendicionEncabezado->id;
            }

            /*
            $keyTitulosArchivo = [];
            $matrizValTrue = [];
            if( $cobros->importar_formato == 'excel' ){

                AgendaProceso::updateAgenda($IdAgenda, 16, 'Verificando columnas del archivo', 'validación columnas', $categoriaAgenda);

                $datos = Excel::toCollection(new DeudaImportar, $importar);

                foreach ($datos[0][0] as $key => $value) {
                    array_push($keyTitulosArchivo, $key);
                }
                foreach ($matrizValidacion as $matrizVal) {
                    $indice = $matrizVal['indice']-1;
                    $existeKey = array_key_exists($indice, $keyTitulosArchivo);
                    if($existeKey == true)
                    {
                        array_push($matrizValTrue, $matrizVal['indice']);
                    }
                    
                }
                
                if( count($matrizValTrue) != count($matrizValidacion) )
                {
                    $msj = 'Los campos del archivo no son iguales a la configuración de la nómina';

                    $emailProceso->setContenidoValores(['Proceso: ', 'Importación de Debitos', 'Período: ', $periodo, 'Archivo: ', $archivoS3, 'Mensaje: ', $msj, 'Cliente: ', env('APP_CLIENTE')]);
                    $emailProceso->setTo($email_user);
                    $emailProceso->enviarEmailBrevo();
                    AgendaProceso::updateAgenda($IdAgenda, 17, $msj, 'error', $categoriaAgenda);
                    return true;
                    
                }
            }
            */

            //variables para seguir una secuencia
            $guardados = 0;
            $totalArchivo = 0;
                
            if( ($formato == 'txt') && ($delimitador == 'punto coma' or $delimitador == 'coma') ){
                
                AgendaProceso::updateAgenda($IdAgenda, 16, 'Inicia lectura de los datos del archivo', 'lectura archivo', $categoriaAgenda);
                $ejecutar = new RendicionTxtImportar($delimitador, $rutaDescarga, $cobro_id, $rendicionEncabezadoId, $estado_id, $user_id, $IdAgenda, $periodo, $fecha_entrega, 0 /*$plazo_sla*/, $categoriaNomina, $fila_inicio, $categoriaAgenda, $accion, $generaBitacora, $rendicionRecaudadorId);
                $ejecutar->generarImportacion2();
                $totalArchivo = $ejecutar->getTotalRegistros();
                $totalArchivoGuardados = $ejecutar->getTotalRegistrosGuardados();
                $nombre_archivo = $ejecutar->getLogErrores();

            }elseif( ($formato == 'txt') && ($delimitador == 'ancho fijo') ){

                AgendaProceso::updateAgenda($IdAgenda, 16, 'Inicia lectura de los datos del archivo', 'lectura archivo', $categoriaAgenda);
                $ejecutar = new RendicionTxtAnchoFijoImportar($delimitador, $rutaDescarga, $cobro_id, $rendicionEncabezadoId, $estado_id, $user_id, $IdAgenda, $periodo, $fecha_entrega, 0 /*$plazo_sla*/, $categoriaNomina, $fila_inicio, $categoriaAgenda, $accion, $generaBitacora, $rendicionRecaudadorId);
                $ejecutar->generarImportacion2();
                $totalArchivo = $ejecutar->getTotalRegistros();
                $totalArchivoGuardados = $ejecutar->getTotalRegistrosGuardados();
                $nombre_archivo = $ejecutar->getLogErrores();

            }elseif( $formato == 'excel' || $formato == 'csv' ){
            
                AgendaProceso::updateAgenda($IdAgenda, 16, 'Inicia lectura de los datos del archivo', 'lectura archivo', $categoriaAgenda);
                $ejecutar = new Deuda3Importar($IdAgenda, $cobro_id, $user_id, $estado_id, $rendicionEncabezadoId, $periodo, $fecha_entrega, 0 /*$plazo_sla*/, $categoriaNomina, $fila_inicio, $categoriaAgenda, $accion, $generaBitacora, $rendicionRecaudadorId);
                Excel::import($ejecutar, $rutaDescarga);
                //Excel::queueImport($ejecutar, $importar);
                $totalArchivo = $ejecutar->getTotalRegistros();
                $totalArchivoGuardados = $ejecutar->getTotalRegistrosGuardados();
                $nombre_archivo = $ejecutar->getLogErrores();
            
            }
   
            $rutaDisco = 'reportes/';

            if(!empty($nombre_archivo))
            {
                $nombreArchivo = basename($nombre_archivo);
                $disk->put($rutaDisco.$nombreArchivo, Storage::disk('public')->get($nombreArchivo));
                Storage::disk('public')->delete($nombreArchivo);
            }

            if(!empty($rendicionEncabezadoId))
            {

                $rendEncab = Rendicion::select(
                                DB::Raw("COUNT(*) as cantidad"),
                                DB::Raw("COALESCE(SUM(rendiciones.monto), 0) as total")
                            )
                            ->where("rendiciones.rendicion_encabezado_id", "=", $rendicionEncabezadoId)
                            ->first();

                //Actualizo la rendición
                $matrizUpdate['total'] = $rendEncab->total;
                $matrizUpdate['cantidad'] = $rendEncab->cantidad;
                $matrizUpdate['updated_at'] = now();

                if($rendEncab->total > 0 && $rendEncab->cantidad > 0)
                {
                    RendicionEncabezado::updateRendicionEncabezado($rendicionEncabezadoId, $matrizUpdate);
                }

                $existeUserRen = UserRendicion::where('user_id', "=", $user_id)->where('rendicion_id', "=", $rendicionEncabezadoId)->count();

                if( $existeUserRen === 0)
                {
                    UserRendicion::create(['user_id' => $user_id,'rendicion_id' => $rendicionEncabezadoId]);
                }
            }


            AgendaProceso::updateAgenda($IdAgenda, 16, 'Generación bitácora de proceso.', 'bitácora proceso', $categoriaAgenda);
            $totalArchivo = $totalArchivo;
            $totalGuardado = $guardados;
            $totalErrores = ($totalArchivo - $totalGuardado);

            $datoBitacoraProceso = [
                'categoria' => 'rendición',
                'fecha' => now(),
                'glosa' => 'Carga Rendición Dinámica: Archivo ' . $nombre . ' Período '. $periodoForm . ' Subnómina ID '. $subnomina_id,
                'parametro1' => $nombre,
                'parametro2' => $periodoForm,
                'parametro3' => 'Total: ' . number_format($totalArchivo, 0, ',', '.') . ' | Cargados: '.number_format($totalGuardado, 0, ',', '.') . ' | Errores: ' .number_format($totalErrores, 0, ',', '.'),
                'parametro4' => NULL,
                'texto' => 'Carga Rendición Dinámica' . $nombre . ' Período '. $periodoForm . ' Subnómina ID '. $subnomina_id,
                'modulo' =>'deudas',
                'cobro_id' => $cobro_id,
                'empresa_id' => $empresa_id,
            ];

            BitacoraProceso::createBitacoraProceso($datoBitacoraProceso);
        
            if($accion == 'ejecutar')
            {
                $msj  = 'Proceso finalizado con éxito';
            }elseif($accion == 'validar'){
                $msj  = 'Proceso de validación finalizado con éxito';
            }
            
            $msj .= "<br /><br />";
            $msj .= "Total Filas Leídas: " . $totalArchivo;
            
            if($accion == 'ejecutar')
            {
                $msj .= "<br />Total Grabados: " . $totalArchivoGuardados;
            }elseif($accion == 'validar' && empty($nombre_archivo) ) 
            {
                $msj .= "<br />No se encontraron errores";
            }elseif($accion == 'validar' && !empty($nombre_archivo) ) 
            {
                $msj .= "<br />Se encontraron errores, descarga y revisa el archivo.";                
            }

            if(!empty($nombre_archivo))
            {
                $msj .= "<br /><br />";
                $msj .= "<p><a class='btn btn-success-light' href='".route('descargas.storage',['idNomina='.$cobro_id, 'archivo='.$nombreArchivo, 'ruta='.$rutaDisco])."' target='_blank'>Descargar: ".$nombreArchivo."</a></p>";
            }
            $emailProceso->setContenidoValores(['Proceso: ', 'Importación de Debitos', 'Período: ', $periodo, 'Archivo: ', $archivo, 'Estado: ', $msj, 'Cliente: ', env('APP_CLIENTE')]);
            $emailProceso->setTo($email_user);
            $emailProceso->enviarEmailBrevo();

            AgendaProceso::updateAgenda($IdAgenda, 7, $msj, 'termino', $categoriaAgenda);

        }catch(Exception $e){
            
            $msj = 'Excepción 3:  ' . ExcepcionHelpers::getExcepcion($e);
            $emailProceso->setContenidoValores(['Proceso: ', 'Importación de Debitos', 'Período: ', $periodo, 'Archivo: ', $archivo, 'Estado: ', $msj, 'Cliente: ', env('APP_CLIENTE')]);
            $emailProceso->setTo($email_user);
            $emailProceso->enviarEmailBrevo();
            AgendaProceso::updateAgenda($IdAgenda, 17, $msj, 'error', $categoriaAgenda);
            echo $msj;

        }

        return true;
    }

    public function importarCartolaAutomatica()
    {
        $fechaBanco = Fechas::getDiaBancario();
        $estado = NULL;
        $inicio = date("Y-m-d H:i:s", time());
        $fecha_cartola = date("Y-m-d", time());        
        $fecha_cartola_query = str_replace("-", "", $fecha_cartola);
        
        $emailProceso = new BrevoComunicacion();
        $emailProceso->setTemplateHTML(1);
        $emailProceso->setContenidoVariable(['{V1}', '{V2}', '{V3}', '{V4}', '{V5}', '{V6}', '{V7}', '{V8}', '{V9}', '{V10}']);
        $emailProceso->setTags(['PROCESOS']);
        $emailProceso->setAsunto('Importación de cartolas '.$fecha_cartola);

        $procesoId = 35;//importar cartolas bancarias
        $nominaId = 1;
        $disk = $this->getDisco($procesoId, $nominaId);

        try {

            $contents = $disk->files('gestor-cartolas');
            $cartoasS3 =[];
            $cartolas = Cartola::where("estado_id", "=", 1)->get();
            $crear = true;
            $estado_id = 4;

                for($a = 0 ; $a < count($contents) ; $a++)
                {
                    //strlen($contents[$a]) . " " . $contents[$a] . "<br />";
                    //Santander
                    if(strlen($contents[$a]) == 79){

                        $archivo = substr($contents[$a], 16, 51);

                    //Scotiabank
                    }elseif(strlen($contents[$a]) == 74){

                        $archivo = substr($contents[$a], 16, 46);

                    //Estado
                    }elseif(strlen($contents[$a]) == 72){

                        $archivo = substr($contents[$a], 16, 44);

                    //Chile
                    }elseif(strlen($contents[$a]) == 75){

                        $archivo = substr($contents[$a], 16, 47);

                    }

                    if(!empty($archivo)){
                        $cartoasS3[$archivo] = $contents[$a];
                    }

                }

                //dd($contents, $cartoasS3);

                //Comienza la iteración de cada cartola
                foreach($cartolas as $cartola)
                {

                    $f = 0;
                    $empresa_id = $cartola->empresa_id;
                    $matrizCartolas = [];
                    $cartola_cta_cte = $cartola->cta_cte;
                    $cartola_cargo_abono = $cartola->cargo_abono;
                    $cartola_banco = ucwords($cartola->banco->abreviado);
                    $cobro_id = $cartola->cobro_id;
                    $matrizCartolas[$cartola_cta_cte]['id'] = $cartola->id;
                    $matrizCartolas[$cartola_cta_cte]['cargo_abono'] = explode(",", $cartola->cargo_abono);
                    $cartolaUsers = CartolaUser::where("cartola_id", $cartola->id)->get();

                    if( !empty($cartolaUsers))
                    {
                        foreach($cartolaUsers as $cartolaUser)
                        {
                            $matrizCartolas[$cartola->cta_cte]['distribucion'][] = $cartolaUser->user_id;
                        }
                    }else{
                        $matrizCartolas[$cartola->cta_cte]['distribucion'][] = 1;
                    }

                    //Construyo el nombre del archivo que debe buscar el sistema
                    $archivoCartola = ucwords($cartola->banco->abreviado) . '_'.$cartola->cta_cte.'_CARTOLAHISTORICA_'.$fecha_cartola_query;

                    //Compruebo si el nombre existe en el array que se genera desde los archivos del S3
                    $existe = array_key_exists($archivoCartola, $cartoasS3);

                    if( ($existe) )
                    {
                        $archivoCredito = Credito::where("creditos.cartola_archivo", "=", $cartoasS3[$archivoCartola])->get();

                        if( $archivoCredito->count() == 0 ){

                            $rutaGuardar = '/importacion/'.$cartoasS3[$archivoCartola];
                            //Nombre del archivo
                            $nombre = $cartoasS3[$archivoCartola];

                            //Copiar archivo desde S3
                            $est = Storage::put($rutaGuardar, Storage::disk("s3")->get($cartoasS3[$archivoCartola]));
                            $importar = Storage::path($rutaGuardar);

                            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($importar);
                            $worksheet = $spreadsheet->getActiveSheet();
                            $cantFilas = $worksheet->getHighestRow();//Total de filas
                            $arrayContenido = $worksheet->toArray();//$arrayContenido[fila][columna]

                                //Iteración de cada fila del archivo
                                for($f = 0 ; $f < count($arrayContenido) ; $f++)
                                {
                                    $fila = $arrayContenido[$f];
                                   
                                    if( $f > 0 )
                                    {


                                        //0 => "0-000-6222130-5"
                                        //1 => "81.496.800-6"
                                        //2 => "06/06/2024"
                                        //3 => "10:01"
                                        //4 => "PESOS DE CHILE"
                                        //5 => "0204 B. INSTITUCIONAL"
                                        //6 => "01/06/2024"
                                        //7 => "05/06/2024"
                                        //8 => 7500
                                        //9 => "Depósito con Vales Vista"
                                        //10 => "05/06/2024"
                                        //11 => 1572718
                                        //12 => "000000000"
                                        //13 => "CENTRO EXPRESSO"
                                        //14 => "A"
                    
                                        $cta_cte = ($fila[0] != $cartola_cta_cte) ? $cartola_cta_cte : $fila[0];
                                        $rut_empresa = str_replace(".", "", $fila[1]);
                                        list($d1, $m1, $a1) = explode("/", $fila[2]);
                                        $fecha_cartola = $a1.'-'.$m1.'-'.$d1;
                                        $hora_cartola = $fila[3];
                                        $moneda = strtolower($fila[4]);
                                        $sucursal_1 = strtolower($fila[5]);
                                        list($d2, $m2, $a2) = explode("/", $fila[6]);
                                        $fecha_desde =  $a2.'-'.$m2.'-'.$d2;
                                        list($d3, $m3, $a3) = explode("/", $fila[7]);
                                        $fecha_hasta =  $a3.'-'.$m3.'-'.$d3;
                                        $descripcion_movimiento = $fila[9];
                                        
                                        if( str_contains($fila[10], "/") )
                                        {
                                            list($d4, $m4, $a4) = explode("/", $fila[10]);
                                        }elseif( ( str_contains($fila[10], "-") ) )
                                        {
                                            list($d4, $m4, $a4) = explode("-", $fila[10]);
                                        }
                                        
                                        $fecha = $a4.'-'.$m4.'-'.$d4;
                                        $saldo = $fila[11];
                                        $documento = (!empty($fila[12])) ? $fila[12] : "00000000";
                                        $sucursal = strtolower($fila[13]);
                                        $cargo_abono = $fila[14];

                                        if($cargo_abono == "C" && ($fila[8] > 0) )
                                        {
                                            $monto = $fila[8] * -1;
                                        }else{
                                            $monto = $fila[8];
                                        }

                                        //Separación del Rut
                                        $ruts = Rut::sepataRut($descripcion_movimiento);
                                        $rut = $ruts['rut'];
                                        $dv = $ruts['dv'];

                                        //dd($matrizCartolas);

                                        $cartola_id = $matrizCartolas[$cta_cte]['id'];
                        
                                        $key = $cta_cte.'-'.$rut_empresa.'-'.$monto.'-'.$fecha.'-'.$saldo.'-'.$documento.'-'.$cargo_abono;
                                        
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
                                                'modulo_type' => 'App\Models\Credito',
                                                'empresa_id' => $empresa_id,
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
                                'cobro_id' => $cobro_id,
                                'empresa_id' => $empresa_id,
                            ];
                            BitacoraProceso::createBitacoraProceso($datoBitacoraProceso);

                            $msj = 'Nómina procesada con ' . ($f-1) . ' registro(s) Archivo: '.$nombre;
                            //Log::info($msj);

                            $estado = "Exitoso";

                        }else{

                            $msj = 'ARCHIVO:  ' . $cartoasS3[$archivoCartola] . ' ya fue procesado';
                            $estado = "Ya procesado";
                            //Log::info($msj);
                        }
                        
                    }else{

                        $msj = 'ARCHIVO:  ' . $archivoCartola . ' no existe en el repositorio';
                        $estado = "No existen archivos";
                        //Log::info($msj);

                    }
                }

                $creditos = Credito::leftJoin("cartolas", "cartolas.id", "=", "creditos.cartola_id")
                                    ->leftJoin("bancos", "bancos.id", "=", "cartolas.banco_id")
                                    ->select(
                                        DB::Raw("creditos.fecha_cartola"), 
                                        DB::Raw("creditos.cta_cte"),
                                        DB::Raw("creditos.cartola_id"),
                                        DB::Raw("bancos.abreviado"),
                                        DB::Raw("COUNT(creditos.id) as cantidad"),
                                    )
                                    ->where("fecha", "=", $fechaBanco)
                                    ->groupBy(["creditos.fecha_cartola", "creditos.cta_cte", "creditos.cartola_id", "bancos.abreviado"])
                                    ->orderBy("creditos.cartola_id", "ASC")
                                    ->get();
        
                $emailProceso->setContenidoValores(['Proceso: ', 'Importación de cartolas', 'Fecha Cartola: ', $fecha_cartola, 'Estado: ', 'Finalizado', 'Fecha: ', date('d-m-Y H:i:s'), 'Cliente: ', env('APP_CLIENTE')]);
                $emailProceso->setTo('sergioantileo@k-leu.cl', 'Sergio Antileo');
                $emailProceso->enviarEmailBrevo();
                $emailProceso->setTo('ramonromero@k-leu.cl', 'Ramón Romero');
                $emailProceso->enviarEmailBrevo();

        }catch(Exception $e)
        {

            $estado  =  \App\Helpers\ExcepcionHelpers::getExcepcion($e, $archivo, "Fila: " . ($f+1));
        
            $emailProceso->setContenidoValores(['Proceso: ', 'Importación de cartolas', 'Fecha Cartola: ', $fecha_cartola, 'Estado: ', $estado, 'Fecha: ', date('d-m-Y H:i:s'), 'Cliente: ', env('APP_CLIENTE')]);
            $emailProceso->setTo('sergioantileo@k-leu.cl', 'Sergio Antileo');
            $emailProceso->enviarEmailBrevo();
            $emailProceso->setTo('ramonromero@k-leu.cl', 'Ramón Romero');
            $emailProceso->enviarEmailBrevo();

        }
        
    }

    public function importarCartolaAutomaticaJobs(int $IdAgenda, string $fecha_cartola, string $fecha_cartola_exportar)
    {
        //$fechaBanco = Fechas::getDiaBancario();
        $fechaBanco = $fecha_cartola_exportar;
        $estado = NULL;
        $inicio = date("Y-m-d H:i:s", time());
        $fecha_cartola_query = str_replace("-", "", $fecha_cartola);
        $nombre = NULL;
        $f = NULL;

        $emailProceso = new BrevoComunicacion();
        $emailProceso->setTemplateHTML(1);
        $emailProceso->setContenidoVariable(['{V1}', '{V2}', '{V3}', '{V4}', '{V5}', '{V6}', '{V7}', '{V8}', '{V9}', '{V10}']);
        $emailProceso->setTags(['PROCESOS']);
        $emailProceso->setAsunto('Importación de cartolas '.$fecha_cartola);

        try {

            $procesoId = 35;//importar cartolas bancarias
            $nominaId = 1;
            $respuestaDisco = $this->getDisco($procesoId, $nominaId);
            $disk = $respuestaDisco['disk'];
            $rutaDisco = $respuestaDisco['ruta'];

            $emailProceso->setContenidoValores(['Proceso: ', 'Importación de cartolas', 'Fecha Cartola: ', $fecha_cartola, 'Estado: ', 'Iniciado', 'Fecha: ', date('d-m-Y H:i:s'), 'Cliente: ', env('APP_CLIENTE')]);
            $emailProceso->setTo('sergioantileo@k-leu.cl', 'Sergio Antileo');
            $emailProceso->enviarEmailBrevo();
            $emailProceso->setTo('ramonromero@k-leu.cl', 'Ramón Romero');
            $emailProceso->enviarEmailBrevo();

            AgendaProceso::updateAgenda($IdAgenda, 16, 'Proceso iniciado');

            $contents = $disk->files($rutaDisco);
            $cartoasS3 =[];
            $cartolas = Cartola::where("estado_id", "=", 1)->get();
            $crear = true;
            $estado_id = 4;

                for($a = 0 ; $a < count($contents) ; $a++)
                {
                    //strlen($contents[$a]) . " " . $contents[$a] . "<br />";
                    //Santander
                    if(strlen($contents[$a]) == 79){

                        $archivo = substr($contents[$a], 16, 51);

                    //Scotiabank
                    }elseif(strlen($contents[$a]) == 74){

                        $archivo = substr($contents[$a], 16, 46);

                    //Estado
                    }elseif(strlen($contents[$a]) == 72){

                        $archivo = substr($contents[$a], 16, 44);

                    //Chile
                    }elseif(strlen($contents[$a]) == 75){

                        $archivo = substr($contents[$a], 16, 47);

                    }

                    if(!empty($archivo)){
                        $cartoasS3[$archivo] = $contents[$a];
                    }

                }

                //Comienza la iteración de cada cartola
                foreach($cartolas as $cartola)
                {

                    $f = 0;
                    $empresa_id = $cartola->empresa_id;
                    $matrizCartolas = [];
                    $cartola_cta_cte = $cartola->cta_cte;
                    $cartola_cargo_abono = $cartola->cargo_abono;
                    $cartola_banco = ucwords($cartola->banco->abreviado);
                    $cobro_id = $cartola->cobro_id;
                    $matrizCartolas[$cartola_cta_cte]['id'] = $cartola->id;
                    $matrizCartolas[$cartola_cta_cte]['cargo_abono'] = explode(",", $cartola->cargo_abono);
                    $cartolaUsers = CartolaUser::where("cartola_id", $cartola->id)->get();

                    AgendaProceso::updateAgenda($IdAgenda, 16, 'Procesando cartola: ' . $cartola_cta_cte);

                    if( !empty($cartolaUsers))
                    {
                        foreach($cartolaUsers as $cartolaUser)
                        {
                            $matrizCartolas[$cartola->cta_cte]['distribucion'][] = $cartolaUser->user_id;
                        }
                    }else{
                        $matrizCartolas[$cartola->cta_cte]['distribucion'][] = 1;
                    }

                    //Construyo el nombre del archivo que debe buscar el sistema
                    $archivoCartola = ucwords($cartola->banco->abreviado) . '_'.$cartola->cta_cte.'_CARTOLAHISTORICA_'.$fecha_cartola_query;

                    //Compruebo si el nombre existe en el array que se genera desde los archivos del S3
                    $existe = array_key_exists($archivoCartola, $cartoasS3);

                    if( ($existe) )
                    {
                        //$archivoCredito = Credito::where("creditos.cartola_archivo", "=", $cartoasS3[$archivoCartola])->get();
                        $archivoCredito = 0;

                        //if( $archivoCredito->count() == 0 ){
                        if( $archivoCredito == 0 ){

                            $rutaGuardar = '/importacion/'.$cartoasS3[$archivoCartola];
                            //Nombre del archivo
                            $nombre = $cartoasS3[$archivoCartola];

                            //Copiar archivo desde S3
                            $est = Storage::put($rutaGuardar, $disk->get($cartoasS3[$archivoCartola]));
                            $importar = Storage::path($rutaGuardar);

                            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($importar);
                            $worksheet = $spreadsheet->getActiveSheet();
                            $cantFilas = $worksheet->getHighestRow();//Total de filas
                            $arrayContenido = $worksheet->toArray();//$arrayContenido[fila][columna]

                                //Iteración de cada fila del archivo
                                for($f = 0 ; $f < count($arrayContenido) ; $f++)
                                {
                                    $fila = $arrayContenido[$f];
                                   
                                    if( $f > 0 )
                                    {

                                        $cta_cte = ($fila[0] != $cartola_cta_cte) ? $cartola_cta_cte : $fila[0];
                                        $rut_empresa = str_replace(".", "", $fila[1]);
                                        list($d1, $m1, $a1) = explode("/", $fila[2]);
                                        $fecha_cartola = $a1.'-'.$m1.'-'.$d1;
                                        $hora_cartola = $fila[3];
                                        $moneda = strtolower($fila[4]);
                                        $sucursal_1 = strtolower($fila[5]);
                                        list($d2, $m2, $a2) = explode("/", $fila[6]);
                                        $fecha_desde =  $a2.'-'.$m2.'-'.$d2;
                                        list($d3, $m3, $a3) = explode("/", $fila[7]);
                                        $fecha_hasta =  $a3.'-'.$m3.'-'.$d3;
                                        $descripcion_movimiento = $fila[9];
                                        
                                        if( str_contains($fila[10], "/") )
                                        {
                                            list($d4, $m4, $a4) = explode("/", $fila[10]);
                                        }elseif( ( str_contains($fila[10], "-") ) )
                                        {
                                            list($d4, $m4, $a4) = explode("-", $fila[10]);
                                        }
                                        
                                        $fecha = $a4.'-'.$m4.'-'.$d4;
                                        $saldo = $fila[11];
                                        $documento = (!empty($fila[12])) ? $fila[12] : "00000000";
                                        $sucursal = strtolower($fila[13]);
                                        $cargo_abono = $fila[14];

                                        if($cargo_abono == "C" && ($fila[8] > 0) )
                                        {
                                            $monto = $fila[8] * -1;
                                        }else{
                                            $monto = $fila[8];
                                        }

                                        //Separación del Rut
                                        $ruts = Rut::sepataRut($descripcion_movimiento);
                                        $rut = $ruts['rut'];
                                        $dv = $ruts['dv'];

                                        //dd($matrizCartolas);

                                        $cartola_id = $matrizCartolas[$cta_cte]['id'];
                        
                                        $key = $cta_cte.'-'.$rut_empresa.'-'.$monto.'-'.$fecha.'-'.$saldo.'-'.$documento.'-'.$cargo_abono;
                                        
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
                                                'modulo_type' => 'App\Models\Credito',
                                                'empresa_id' => $empresa_id,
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
                                'cobro_id' => $cobro_id,
                                'empresa_id' => $empresa_id,
                            ];
                            BitacoraProceso::createBitacoraProceso($datoBitacoraProceso);

                            $msj = 'Nómina procesada con ' . ($f-1) . ' registro(s) Archivo: '.$nombre;
                            $estado = "Exitoso";

                            Storage::disk('public')->delete($rutaGuardar);

                        }else{

                            $msj = 'ARCHIVO:  ' . $cartoasS3[$archivoCartola] . ' ya fue procesado';
                            $estado = "Ya procesado: " . $msj;

                        }
                        
                    }else{

                        $msj = 'ARCHIVO:  ' . $archivoCartola . ' no existe en el repositorio';
                        $estado = "No existen archivos: " . $msj ;
                        AgendaProceso::updateAgenda($IdAgenda, 17, $estado);

                    }
                }

                $exportar = new ExportarExcelController();
                $exportar->generarCartolaDelDia($fechaBanco, $IdAgenda);

                AgendaProceso::updateAgenda($IdAgenda, 7, 'Proceso finalizado con éxito');

                $emailProceso->setContenidoValores(['Proceso: ', 'Importación de cartolas', 'Fecha Cartola: ', $fecha_cartola, 'Estado: ', 'Finalizado', 'Fecha: ', date('d-m-Y H:i:s'), 'Cliente: ', env('APP_CLIENTE')]);
                $emailProceso->setTo('sergioantileo@k-leu.cl', 'Sergio Antileo');
                $emailProceso->enviarEmailBrevo();
                $emailProceso->setTo('ramonromero@k-leu.cl', 'Ramón Romero');
                $emailProceso->enviarEmailBrevo();

        }catch(Exception $e)
        {

            $estado  =  \App\Helpers\ExcepcionHelpers::getExcepcion($e, $nombre, "Fila: " . ($f+1));
            AgendaProceso::updateAgenda($IdAgenda, 17, $estado);
            $emailProceso->setContenidoValores(['Proceso: ', 'Importación de cartolas', 'Fecha Cartola: ', $fecha_cartola, 'Estado: ', $estado, 'Fecha: ', date('d-m-Y H:i:s'), 'Cliente: ', env('APP_CLIENTE')]);
            $emailProceso->setTo('sergioantileo@k-leu.cl', 'Sergio Antileo');
            $emailProceso->enviarEmailBrevo();
            $emailProceso->setTo('ramonromero@k-leu.cl', 'Ramón Romero');
            $emailProceso->enviarEmailBrevo();

        }
        
    }

    public function importarCartolaAutomaticaArchivoUnicoJobs(int $IdAgenda, string $fecha_cartola, string|null $archivo)
    {
        $fechaBanco = Fechas::getDiaBancario();
        $estado = NULL;
        $inicio = date("Y-m-d H:i:s", time());
        $fecha_cartola_query = str_replace("-", "", $fecha_cartola);
        $nombre = NULL;
        $f = NULL;

        $emailProceso = new BrevoComunicacion();
        $emailProceso->setTemplateHTML(1);
        $emailProceso->setContenidoVariable(['{V1}', '{V2}', '{V3}', '{V4}', '{V5}', '{V6}', '{V7}', '{V8}', '{V9}', '{V10}']);
        $emailProceso->setTags(['PROCESOS']);
        $emailProceso->setAsunto('Importación de cartolas '.$fecha_cartola);

        try {

            $procesoId = 35;//importar cartolas bancarias
            $nominaId = 1;
            $respuestaDisco = $this->getDisco($procesoId, $nominaId);
            $disk = $respuestaDisco['disk'];
            $rutaDisco = $respuestaDisco['ruta'];

            $emailProceso->setContenidoValores(['Proceso: ', 'Importación de cartolas', 'Fecha Cartola: ', $fecha_cartola, 'Estado: ', 'Iniciado', 'Fecha: ', date('d-m-Y H:i:s'), 'Cliente: ', env('APP_CLIENTE')]);
            $emailProceso->setTo('sergioantileo@k-leu.cl', 'Sergio Antileo');
            $emailProceso->enviarEmailBrevo();
            $emailProceso->setTo('ramonromero@k-leu.cl', 'Ramón Romero');
            $emailProceso->enviarEmailBrevo();

            AgendaProceso::updateAgenda($IdAgenda, 16, 'Proceso iniciado');

            $cartolas = Cartola::where("estado_id", "=", 1)->get();
            $crear = true;
            $estado_id = 4;
            $matrizCartolas = [];

                //Comienza la iteración de cada cartola
                foreach($cartolas as $c => $cartola)
                {
                    $f = 0;
                    $empresa_id = $cartola->empresa_id;
                    $cartola_cta_cte = $cartola->cta_cte;
                    $cartola_cargo_abono = $cartola->cargo_abono;
                    $cartola_banco = ucwords($cartola->banco->abreviado);
                    $cobro_id = $cartola->cobro_id;
                    $matrizCartolas[$cartola_cta_cte]['id'] = $cartola->id;
                    $matrizCartolas[$cartola_cta_cte]['rut_empresa'] = $cartola->empresa->rut;
                    $matrizCartolas[$cartola_cta_cte]['cargo_abono'] = explode(",", $cartola->cargo_abono);
                    $cartolaUsers = CartolaUser::where("cartola_id", $cartola->id)->get();



                    if( $cartolaUsers->count() > 0 )
                    {
                        foreach($cartolaUsers as $cartolaUser)
                        {
                            $matrizCartolas[$cartola->cta_cte]['distribucion'][] = $cartolaUser->user_id;
                        }
    
                    }elseif( $cartolaUsers->count() === 0 ){

                        $matrizCartolas[$cartola->cta_cte]['distribucion'][] = 1;

                    }

                }

                    AgendaProceso::updateAgenda($IdAgenda, 16, 'Procesando cartola: ' . $cartola_cta_cte);

                    //Construyo el nombre del archivo que debe buscar el sistema
                    $archivoCartola = $archivo;

                    //Compruebo si el nombre existe en el array que se genera desde los archivos del S3
                    //$existe = array_key_exists($archivoCartola, $cartoasS3);
                    $existe = 1;

                    if( ($existe) )
                    {
                        //$archivoCredito = Credito::where("creditos.cartola_archivo", "=", $cartoasS3[$archivoCartola])->get();
                        $archivoCredito = 0;

                        //if( $archivoCredito->count() == 0 ){
                        if( $archivoCredito == 0 ){

                            $rutaGuardar = '/importacion/'.$archivoCartola;
                            //Nombre del archivo
                            $nombre = $archivoCartola;

                            //Copiar archivo desde S3
                            $est = Storage::disk('public')->put($rutaGuardar, $disk->get($rutaDisco.$archivoCartola));
                            $importar = Storage::disk('public')->path($rutaGuardar);

                            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($importar);
                            $worksheet = $spreadsheet->getActiveSheet();
                            $cantFilas = $worksheet->getHighestRow();//Total de filas
                            $arrayContenido = $worksheet->toArray();//$arrayContenido[fila][columna]


                            //Iteración de cada fila del archivo
                            for($f = 0 ; $f < count($arrayContenido) ; $f++)
                            {
                                $fila = $arrayContenido[$f];
                                
                                if( $f > 0 )
                                {

                                    $IDBanco = $fila[0];
                                    $NCuenta = $fila[1];
                                    $Referencia = $fila[2];
                                    $ImptTrns = str_replace([",", "."], ["",""], $fila[3]);
                                    $Moneda = $fila[4];
                                    $CdTrns = $fila[5];
                                    $EstadoPago = $fila[6];
                                    $FBanco = $fila[7];
                                    $Estado = $fila[8];
                                    $IDBnfro = $fila[9];
                                    $Origen = $fila[10];
                                    $Data = $fila[11];

                                    //dd($IDBanco, $NCuenta, $Referencia, $ImptTrns, $Moneda, $CdTrns, $EstadoPago, $FBanco, $Estado, $Origen, $Data);


                                    $cta_cte = $NCuenta;
                                    $rut_empresa = $matrizCartolas[$cta_cte]['rut_empresa'];
                                    $fecha_cartola = date("Y-m-d");
                                    $hora_cartola = date("H:i:s");
                                    $moneda = $Moneda;
                                    $sucursal_1 = $Origen;
                                    $fecha_desde =  date("Y-m-d");//\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($Data)
                                    $fecha_hasta =  date("Y-m-d");//\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($Data)
                                    $descripcion_movimiento = $IDBnfro;
                                    list($mes, $dia, $anio) = explode("/", $FBanco);
                                    $fecha = $anio . "-" . $mes . "-" . $dia;
                                    //$fecha = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($FBanco);
                                    $saldo = $ImptTrns;
                                    $documento = (!empty($Referencia)) ? str_pad($Referencia, 12, '0', STR_PAD_LEFT): "000000000000";
                                    $sucursal = $Estado;
                                    $cargo_abono = "A";
                                    $monto = $ImptTrns;

                                    //Separación del Rut
                                    $ruts = Rut::sepataRut($descripcion_movimiento);
                                    $rut = $ruts['rut'];
                                    $dv = $ruts['dv'];

                                    $cartola_id = $matrizCartolas[$cta_cte]['id'];
                    
                                    $key = $cta_cte.'-'.$rut_empresa.'-'.$monto.'-'.$fecha.'-'.$saldo.'-'.$documento.'-'.$cargo_abono;
                                    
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

                                    $existeCredito = Credito::select(DB::Raw("COUNT(creditos.id) as cantidad"))->where("creditos.key", "=", $key)->count();

                                    if( !empty($cartola_id) && ($crear == true) && ($existeCredito == 0) )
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
                                            'modulo_type' => 'App\Models\Credito',
                                            'empresa_id' => $empresa_id,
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
                                'cobro_id' => $cobro_id,
                                'empresa_id' => $empresa_id,
                            ];
                            BitacoraProceso::createBitacoraProceso($datoBitacoraProceso);

                            $msj = 'Nómina procesada con ' . ($f-1) . ' registro(s) Archivo: '.$nombre;
                            $estado = "Exitoso";

                            Storage::disk('public')->delete($rutaGuardar);

                        }else{

                            $msj = 'ARCHIVO:  ' . $archivoCartola. ' ya fue procesado';
                            $estado = "Ya procesado: " . $msj;

                        }
                        
                    }else{

                        $msj = 'ARCHIVO:  ' . $archivoCartola . ' no existe en el repositorio';
                        $estado = "No existen archivos: " . $msj ;
                        AgendaProceso::updateAgenda($IdAgenda, 17, $estado);                        

                    }

                AgendaProceso::updateAgenda($IdAgenda, 7, 'Proceso finalizado con éxito');

                $emailProceso->setContenidoValores(['Proceso: ', 'Importación de cartolas', 'Fecha Cartola: ', $fecha_cartola, 'Estado: ', 'Finalizado', 'Fecha: ', date('d-m-Y H:i:s'), 'Cliente: ', env('APP_CLIENTE')]);
                $emailProceso->setTo('sergioantileo@k-leu.cl', 'Sergio Antileo');
                $emailProceso->enviarEmailBrevo();

        }catch(Exception $e)
        {

            $estado  =  \App\Helpers\ExcepcionHelpers::getExcepcion($e, $nombre, "Fila: " . ($f+1));
            AgendaProceso::updateAgenda($IdAgenda, 17, $estado);

            dd($estado);

            $emailProceso->setContenidoValores(['Proceso: ', 'Importación de cartolas', 'Fecha Cartola: ', $fecha_cartola, 'Estado: ', $estado, 'Fecha: ', date('d-m-Y H:i:s'), 'Cliente: ', env('APP_CLIENTE')]);
            $emailProceso->setTo('sergioantileo@k-leu.cl', 'Sergio Antileo');
            $emailProceso->enviarEmailBrevo();

        }
        
    }

    public function importarProceso(Request $request)
    {
        //Obtengo los datos del formulario enviado vía POST
        $requests = $request->all();
        $fecha_cartola = $requests['fecha_cartola'];
        $fecha_cartola_exportar = $requests['fecha_cartola_exportar'];
        $empresa_id = $requests['empresa_id'];
        $cobro_id = (isset($requests['cobro_id'])) ? $requests['cobro_id'] : 1;
        $user = Auth::user();

        $metodoDeImportacion = ConfiguracionesGlobal::getConfiguracionAtributo("metodoDeImportacion");

        try{

            $Proceso = "cartola-bancaria";
            $UserId = $user->id;
            $EmpresaId = $empresa_id;
            $CobroId = $cobro_id;
            $SubnominaId = NULL;
            $Fecha = date("Y-m-d");
            $Archivo = NULL;
            $Periodo = $fecha_cartola;
            $FechaEntrega = $fecha_cartola_exportar;
            $UserAsignaId = NULL;
            $Parametro1 = $metodoDeImportacion;
            $Parametro2 = NULL;
            $Parametro3 = NULL;
            $Observacion = NULL;
            $Matriz = NULL;
            $Accion = 'ejecutar';
            $Hora = NULL;
            $Estado = 1;
            $Salida = NULL;

            AgendaProceso::createAgenda($Proceso, $UserId, $EmpresaId, $CobroId, $SubnominaId, $Fecha, $Archivo, $Periodo, $FechaEntrega, $UserAsignaId, $Parametro1, $Parametro2, $Parametro3, $Observacion, $Matriz, $Accion, $Hora, $Estado, $Salida);
    
            $msj = 'Se agendó el proceso para actualizar el seguimiento de los correos electrónicos';

        }catch(Exception $e)
        {

            $msj = 'ERROR: ' . $e->getMessage();

        }

        Session::flash('mensaje', $msj);
        return redirect()->route('importador');
    }

    public function respuestaEmail(int $id)
    {

        $importador = Importador::where('id', $id)->first();
        $cobro = Cobro::where('id', $id)->select('id', 'empresa_id')->first();
        $subnominas = Subnomina::where("subnominas.cobro_id", "=", $cobro->id)->orderBy("subnominas.periodo", "DESC")->get();

        return view('web.importaciones.respuesta-email')
                            ->with('empresa_id', $cobro->empresa_id)
                            ->with('cobro_id', $cobro->id)
                            ->with('subnominas', $subnominas)
                            ->with('importador', $importador);

    }

    public function respuestaEmailCargar(Request $request)
    {
        $request = $request->all();
        $user = Auth::user();
        $subnomina = Subnomina::find($request['subnomina_id']);
        $Proceso = "actualizar-tracking-email";
        $UserId = $user->id;
        $EmpresaId = $request['empresa_id'];
        $CobroId = $request['cobro_id'];
        $SubnominaId = $request['subnomina_id'];
        $Fecha = date("Y-m-d");
        $Archivo = $request['archivo'];
        $Periodo = $subnomina->periodo;
        $FechaEntrega = NULL;

        $agenda = AgendaProceso::createAgenda($Proceso, $UserId, $EmpresaId, $CobroId, $SubnominaId, $Fecha, $Archivo, $Periodo, $FechaEntrega);

        $msj = 'Se agendó el proceso para actualizar el seguimiento de los correos electrónicos';
        Session::flash('mensaje', $msj);
        return redirect()->route('subnominas', $CobroId);

    }

    public function respuestaEmailProcesoImportar(int $agenda_id, string $email_user, string $archivo, int $cobro_id, int $subnomina_id, string|null $periodo, int|null $empresa_id)
    {

        AgendaProceso::updateAgenda($agenda_id, 16);
        $asunto = 'Actualización Seguimiento de Emails ';

        $emailProceso = new BrevoComunicacion();
        $emailProceso->setTemplateHTML(1);
        $emailProceso->setContenidoVariable(['{V1}', '{V2}', '{V3}', '{V4}', '{V5}', '{V6}', '{V7}', '{V8}', '{V9}', '{V10}']);
        $emailProceso->setTags(['PROCESOS']);
        $emailProceso->setAsunto($asunto);

        $emailProceso->setContenidoValores(['Proceso: ', 'Importación de respuesta Email', 'Archivo: ', $archivo, 'Estado: ', 'Iniciado', 'Fecha: ', date('d-m-Y H:i:s'), 'Cliente: ', env('APP_CLIENTE')]);
        $emailProceso->setTo('sergioantileo@k-leu.cl', 'Sergio Antileo');
        $emailProceso->enviarEmailBrevo();
        $emailProceso->setTo($email_user);
        $emailProceso->enviarEmailBrevo();

        $cobro = Cobro::find($cobro_id);
        $rutaS3 = "respuesta-emails/";
        $archivoS3 = $archivo;
        $rutaBusquedaS3 = $rutaS3.$archivoS3;
        $rutaDescarga = 'importacion/seguimiento/'.$archivoS3;
        $descarga = false;
        
        try {
        
                $disk = Storage::build([
                                'driver' => $cobro->importar,
                                'key' => $cobro->disco_key,
                                'secret' => $cobro->disco_clave,
                                'region' => $cobro->disco_region,
                                'bucket' => $cobro->disco_nombre,
                                'url' => $cobro->disco_url
                        ]);
            
                $existe = $disk->exists($rutaBusquedaS3);
            
                if($existe)
                {
                    $descarga = Storage::disk('public')->put($rutaDescarga, $disk->get($rutaBusquedaS3));
                        if($descarga == false)
                        {

                            $mensaje = 'Hubo un problema con la descarga del archivo, favor intentalo nuevamente';

                            AgendaProceso::updateAgenda($agenda_id, 17, $mensaje);

                            $emailProceso->setContenidoValores(['Proceso: ', 'Importación de respuesta Email', 'Archivo: ', $archivo, 'Estado: ', $mensaje, 'Fecha: ', date('d-m-Y H:i:s'), 'Cliente: ', env('APP_CLIENTE')]);
                            $emailProceso->setTo('sergioantileo@k-leu.cl', 'Sergio Antileo');
                            $emailProceso->enviarEmailBrevo();
                            $emailProceso->setTo($email_user);
                            $emailProceso->enviarEmailBrevo();

                            return true;

                        }
            
                }else{

                    $mensaje = 'No existe el archivo para importar, el nombre proporcionado es: ' . $archivoS3;

                    AgendaProceso::updateAgenda($agenda_id, 17, $mensaje);

                    $emailProceso->setContenidoValores(['Proceso: ', 'Importación de respuesta Email', 'Archivo: ', $archivo, 'Estado: ', $mensaje, 'Fecha: ', date('d-m-Y H:i:s'), 'Cliente: ', env('APP_CLIENTE')]);
                    $emailProceso->setTo('sergioantileo@k-leu.cl', 'Sergio Antileo');
                    $emailProceso->enviarEmailBrevo();
                    $emailProceso->setTo($email_user);
                    $emailProceso->enviarEmailBrevo();

                    return true;
                }

                $importar = Storage::disk('public')->path($rutaDescarga);

                //Importo el archivo y guardo los datos en la colección $datos
                $datos = Excel::toCollection(new DeudaImportar, $importar);
                $f = 1;
                $contar = 0;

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
                        $asuntoEmail = $fila[2];//sub
                        $remitente = $fila[3];//frm
                        $email = $fila[4];//email
                        $tag = $fila[5];//tag
                        $mensaje_id = $fila[6];//mid
                        $link = $fila[7];//link
                        $guion = strpos($mensaje_id, "-");

                        if( $guion <= 15 )
                        {
                            $envio_email_id = (substr($mensaje_id, 1, strpos($mensaje_id, "-")-1) * 1);
                            $EnvioEmailSeguimiento = EnvioEmailSeguimiento::where("ide", "=", $envio_email_id)->where("evento", "=", $estado)->first();
                            
                        }else{

                            $EnvioEmailSeguimiento = EnvioEmailSeguimiento::where("mensaje_id", "=", $mensaje_id)->where("evento", "=", $estado)->first();
                            $EnvioEmail = EnvioEmail::where("mensaje_id", "=", $mensaje_id)->first();
                            if(!empty($EnvioEmail))
                            {
                                $envio_email_id = $EnvioEmail->id;
                            }else{
                                $envio_email_id = NULL;
                                Log::info($mensaje_id);
                            }

                        }

                            if( empty($EnvioEmailSeguimiento) && !empty($envio_email_id) )
                            {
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
                                    'asunto' => $asuntoEmail,
                                    'link' => $link,
                                    'tag' => $tag,
                                    'tags' => $tag,
                                    'ip_envio' => NULL,
                                    'ip' => NULL,
                                    'navegador' => NULL,
                                    'dispositivo' => NULL,
                                    'cobro_id' => $cobro_id,
                                    'subnomina_id' => $subnomina_id,
                                    'created_at' => now(),
                                    'updated_at' => now()
                                ]);
                                
                                $contar++;
                            }
                        
                    }
                    $f++;
                }

                $matrizID = [];
                $matrizEventos = ["bloqueado", "rebote duro", "rebote suave", "entregado", "aplazado"];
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

                        EnvioEmail::where('id', $envio_email_id)
                        //->whereNull('evento')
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

                    foreach ($seguimientos2 as $seguimiento2) {
                        
                        $envio_email_id2 = $seguimiento2->envio_email_id;
                        $fecha2 = $seguimiento2->fecha;

                        $sql = EnvioEmail::where('id', $envio_email_id2)
                        //->where('evento', '=', 'entregado')
                        ->update([
                            'evento_2' => $matrizEventos2[$e2],
                            'evento_2_fecha' => $fecha2
                        ]);

                    }

                }

                $mensaje = 'Proceso de actualización finalizó con éxito';

                $emailProceso->setContenidoValores(['Proceso: ', 'Importación de respuesta Email', 'Archivo: ', $archivo, 'Estado: ', $mensaje, 'Fecha: ', date('d-m-Y H:i:s'), 'Cliente: ', env('APP_CLIENTE')]);
                $emailProceso->setTo('sergioantileo@k-leu.cl', 'Sergio Antileo');
                $emailProceso->enviarEmailBrevo();
                $emailProceso->setTo($email_user);
                $emailProceso->enviarEmailBrevo();

                AgendaProceso::updateAgenda($agenda_id, 7, $mensaje);

        } catch (Exception $e) {

            $mensaje = 'Excepción: ' . $e->getMessage() . ' Linea: ' . $e->getLine();
            
            $emailProceso->setContenidoValores(['Proceso: ', 'Importación de respuesta Email', 'Archivo: ', $archivo, 'Estado: ', $mensaje, 'Fecha: ', date('d-m-Y H:i:s'), 'Cliente: ', env('APP_CLIENTE')]);
            $emailProceso->setTo('sergioantileo@k-leu.cl', 'Sergio Antileo');
            $emailProceso->enviarEmailBrevo();
            $emailProceso->setTo($email_user);
            $emailProceso->enviarEmailBrevo();

            AgendaProceso::updateAgenda($agenda_id, 17, $mensaje);
        
        }
           
        return true;
    }

    public function importarMasivo()
    {
        $ruta_storage = storage_path("app/");
        $contents = Storage::files("public/cobro_3/");

        for($a = 0 ; $a < count($contents) ; $a++ )
        {
            $existe = file_exists($ruta_storage.$contents[$a]);

            if($existe)
            {
                echo $existe . "<br />";
            }

        }
    }

    public function formUserCodigosFiltros()
    {
        $id = 5;
        $importador = Importador::where('id', $id)->first();
        $cobros = Cobro::all();
        $usuarios = User::orderBy("users.name", "ASC")->get();

        return view('web.importaciones.user-codigos-filtros')
                            ->with('cobros', $cobros)
                            ->with('usuarios', $usuarios)
                            ->with('importador', $importador);

    }

    public function agendarImportarUserCodigosFiltros(Request $request)
    {
        $request = $request->all();

        $Proceso = "cargar-user-accesos-filtros";
        $UserId = $request['user_id'];
        $CobroId = $request['cobro_id'];
        $UserAsignaId = $request['user_id'];
        $nomina = Cobro::find($CobroId);
        $EmpresaId = $nomina->empresa_id;
        $SubnominaId = NULL;
        $Fecha = date("Y-m-d");
        $Archivo = $request['archivo'];
        $Periodo = $Fecha;
        $FechaEntrega = NULL;

        //dd($UserId, $CobroId, $UserAsignaId);

        AgendaProceso::createAgenda($Proceso, $UserId, $EmpresaId, $CobroId, $SubnominaId, $Fecha, $Archivo, $Periodo, $FechaEntrega, $UserAsignaId);

        $msj = 'Se agendó el proceso para cargar los códigos de filtros de usuario';
        Session::flash('mensaje', $msj);
        return redirect()->route('monitor.index');

    }

    public function importarUserCodigosFiltros(int $agenda_id, string $email_user, string $archivo, int $cobro_id, int $user_id)
    {
        $asunto = 'Inportar y asignar códigos para filtros de usuario';

        $emailProceso = new BrevoComunicacion();
        $emailProceso->setTemplateHTML(1);
        $emailProceso->setContenidoVariable(['{V1}', '{V2}', '{V3}', '{V4}', '{V5}', '{V6}', '{V7}', '{V8}', '{V9}', '{V10}']);
        $emailProceso->setTags(['PROCESOS']);
        $emailProceso->setAsunto($asunto);

        $emailProceso->setContenidoValores(['Proceso: ', 'Importación de códigos de usuario', 'Archivo: ', $archivo, 'Estado: ', 'Iniciado', 'Fecha: ', date('d-m-Y H:i:s'), 'Cliente: ', env('APP_CLIENTE')]);
        $emailProceso->setTo($email_user);
        $emailProceso->enviarEmailBrevo();
        $emailProceso->setTo('sergioantileo@k-leu.cl', 'Sergio Antileo');
        $emailProceso->enviarEmailBrevo();

        AgendaProceso::updateAgenda($agenda_id, 16, 'Proceso iniciado');

        $estado_id = 1;
        $cobro = Cobro::find($cobro_id);
        $empresa_id = $cobro->empresa_id;
        $rutaS3 = "user-codigos/";
        $archivoS3 = $archivo;
        $rutaBusquedaS3 = $rutaS3.$archivoS3;
        $rutaDescarga = 'importacion/user-codigos/'.$archivoS3;
        $descarga = false;
        
        try {
        
                $disk = Storage::build([
                                'driver' => $cobro->importar,
                                'key' => $cobro->disco_key,
                                'secret' => $cobro->disco_clave,
                                'region' => $cobro->disco_region,
                                'bucket' => $cobro->disco_nombre,
                                'url' => $cobro->disco_url
                        ]);
            
                $existe = $disk->exists($rutaBusquedaS3);
            
                if($existe)
                {
                    $descarga = Storage::disk('public')->put($rutaDescarga, $disk->get($rutaBusquedaS3));
                        if($descarga == false)
                        {

                            $mensaje = 'Hubo un problema con la descarga del archivo, favor intentalo nuevamente';

                            $emailProceso->setContenidoValores(['Proceso: ', 'Importación de códigos de usuario', 'Archivo: ', $archivo, 'Estado: ', $mensaje, 'Fecha: ', date('d-m-Y H:i:s'), 'Cliente: ', env('APP_CLIENTE')]);
                            $emailProceso->setTo($email_user);
                            $emailProceso->enviarEmailBrevo();
                            $emailProceso->setTo('sergioantileo@k-leu.cl', 'Sergio Antileo');
                            $emailProceso->enviarEmailBrevo();

                            AgendaProceso::updateAgenda($agenda_id, 17, $mensaje);
                            return true;

                        }
            
                }else{

                    $mensaje = 'No existe el archivo para importar';
                    
                    $emailProceso->setContenidoValores(['Proceso: ', 'Importación de códigos de usuario', 'Archivo: ', $archivo, 'Estado: ', $mensaje, 'Fecha: ', date('d-m-Y H:i:s'), 'Cliente: ', env('APP_CLIENTE')]);
                    $emailProceso->setTo($email_user);
                    $emailProceso->enviarEmailBrevo();
                    $emailProceso->setTo('sergioantileo@k-leu.cl', 'Sergio Antileo');
                    $emailProceso->enviarEmailBrevo();

                    AgendaProceso::updateAgenda($agenda_id, 17, $mensaje);

                    return true;
                }

                $importar = Storage::disk('public')->path($rutaDescarga);

                //Importo el archivo y guardo los datos en la colección $datos
                $datos = Excel::toCollection(new DeudaImportar, $importar);
                $f = 1;
                $contar = 0;

                //Iteración de cada fila del archivo
                foreach($datos[0] as $fila)
                {

                    if( $f > 1 )
                    {
                        //0 => "Código"
                        //1 => "User_Id"
                        //2 => "Tipo"
                        $codigo = $fila[0];
                        $user_id = (!isset($fila[1])) ? $user_id : $fila[1];
                        $tipo = (!isset($fila[2])) ? NULL : $fila[2];
                        $estadoId = (!isset($fila[3])) ? NULL : $fila[3];
                        $accion = (!isset($fila[4])) ? NULL : $fila[4];

                        if( !empty($codigo) )
                        {

                            $codigoActual = UserCodigo::where("codigo", "=", $codigo)
                                                            //->where("estado_id", "=", $estadoId)
                                                            ->first();
                            
                            if( empty($codigoActual) && $accion == 'agregar')
                            {
                                $user = User::find($user_id);

                                if(!empty($user->acceso))
                                {
                                    $user_acceso_id = $user->acceso->id;
                                }else{

                                    if(!empty($tipo))
                                    {
                                       $user_acceso_id = UserAcceso::userAccesoCreate($tipo, $user_id, $cobro_id, $estado_id);
                                    }
                                }

                                if(!empty($codigo) && !empty($user_acceso_id) && !empty($user_id) && !empty($empresa_id) && !empty($cobro_id) && !empty($estado_id))
                                {
                                    UserCodigo::userCodigoCreate(NULL, $codigo, $user_acceso_id, $user_id, $empresa_id, $cobro_id, $estado_id);
                                    $contar++;
                                }
                            }elseif( !empty($codigoActual) && $accion == 'modificar'){

                                $idCodigo = $codigoActual->id;
                                UserCodigo::userCodigoUpdate($idCodigo, $estadoId);

                            }
                        }
                    }
                    $f++;
                }

                $mensaje = 'Proceso de asignación finalizó con éxito';
                
                $emailProceso->setContenidoValores(['Proceso: ', 'Importación de códigos de usuario', 'Archivo: ', $archivo, 'Estado: ', $mensaje, 'Fecha: ', date('d-m-Y H:i:s'), 'Cliente: ', env('APP_CLIENTE')]);
                $emailProceso->setTo($email_user);
                $emailProceso->enviarEmailBrevo();
                $emailProceso->setTo('sergioantileo@k-leu.cl', 'Sergio Antileo');
                $emailProceso->enviarEmailBrevo();

                AgendaProceso::updateAgenda($agenda_id, 7, $mensaje);

        } catch (Exception $e) {

            $mensaje = 'El proceso de asignación finalizó con excepción:<br />';
            $mensaje .= ExcepcionHelpers::getExcepcion($e);
            
            $emailProceso->setContenidoValores(['Proceso: ', 'Importación de códigos de usuario', 'Archivo: ', $archivo, 'Estado: ', $mensaje, 'Fecha: ', date('d-m-Y H:i:s'), 'Cliente: ', env('APP_CLIENTE')]);
            $emailProceso->setTo($email_user);
            $emailProceso->enviarEmailBrevo();
            $emailProceso->setTo('sergioantileo@k-leu.cl', 'Sergio Antileo');
            $emailProceso->enviarEmailBrevo();

            AgendaProceso::updateAgenda($agenda_id, 17, $mensaje);
        
        }
           
        return true;
    }

    public function importarPolizas(int $agenda_id, string $email_user, string $archivo, int $cobro_id, int|null $user_id)
    {
        $asunto = 'Inportar y Actualizar Tabla Pólizas';

        $emailProceso = new BrevoComunicacion();
        $emailProceso->setTemplateHTML(1);
        $emailProceso->setContenidoVariable(['{V1}', '{V2}', '{V3}', '{V4}', '{V5}', '{V6}', '{V7}', '{V8}', '{V9}', '{V10}']);
        $emailProceso->setTags(['PROCESOS']);
        $emailProceso->setAsunto($asunto);

        $emailProceso->setContenidoValores(['Proceso: ', $asunto, 'Archivo: ', $archivo, 'Estado: ', 'Iniciado', 'Fecha: ', date('d-m-Y H:i:s'), 'Cliente: ', env('APP_CLIENTE')]);
        $emailProceso->setTo($email_user);
        $emailProceso->enviarEmailBrevo();
        $emailProceso->setTo('sergioantileo@k-leu.cl', 'Sergio Antileo');
        $emailProceso->enviarEmailBrevo();

        AgendaProceso::updateAgenda($agenda_id, 16, 'Proceso iniciado');

        $estado_id = 1;
        $cobro = Cobro::find($cobro_id);
        $empresa_id = $cobro->empresa_id;
        $rutaS3 = "polizas/";
        $archivoS3 = $archivo;
        $rutaBusquedaS3 = $rutaS3.$archivoS3;
        $rutaDescarga = 'importacion/polizas/'.$archivoS3;
        $descarga = false;
        
        try {
        
                $disk = Storage::build([
                                'driver' => $cobro->importar,
                                'key' => $cobro->disco_key,
                                'secret' => $cobro->disco_clave,
                                'region' => $cobro->disco_region,
                                'bucket' => $cobro->disco_nombre,
                                'url' => $cobro->disco_url
                        ]);
            
                $existe = $disk->exists($rutaBusquedaS3);
            
                if($existe)
                {
                    $descarga = Storage::disk('public')->put($rutaDescarga, $disk->get($rutaBusquedaS3));
                        if($descarga == false)
                        {

                            $mensaje = 'Hubo un problema con la descarga del archivo, favor intentalo nuevamente';

                            $emailProceso->setContenidoValores(['Proceso: ', $asunto, 'Archivo: ', $archivo, 'Estado: ', $mensaje, 'Fecha: ', date('d-m-Y H:i:s'), 'Cliente: ', env('APP_CLIENTE')]);
                            $emailProceso->setTo($email_user);
                            $emailProceso->enviarEmailBrevo();
                            $emailProceso->setTo('sergioantileo@k-leu.cl', 'Sergio Antileo');
                            $emailProceso->enviarEmailBrevo();

                            AgendaProceso::updateAgenda($agenda_id, 17, $mensaje);
                            return true;

                        }
            
                }else{

                    $mensaje = 'No existe el archivo para importar';
                    
                    $emailProceso->setContenidoValores(['Proceso: ', $asunto, 'Archivo: ', $archivo, 'Estado: ', $mensaje, 'Fecha: ', date('d-m-Y H:i:s'), 'Cliente: ', env('APP_CLIENTE')]);
                    $emailProceso->setTo($email_user);
                    $emailProceso->enviarEmailBrevo();
                    $emailProceso->setTo('sergioantileo@k-leu.cl', 'Sergio Antileo');
                    $emailProceso->enviarEmailBrevo();

                    AgendaProceso::updateAgenda($agenda_id, 17, $mensaje);

                    return true;
                }

                $importar = Storage::disk('public')->path($rutaDescarga);

                //Importo el archivo y guardo los datos en la colección $datos
                $datos = Excel::toCollection(new DeudaImportar, $importar);
                $f = 1;

                $eliminar = Poliza::where("polizas.cobro_id", "=", $cobro_id)->delete();

                //Iteración de cada fila del archivo
                foreach($datos[0] as $f => $fila)
                {
                    if( $f > 1 )
                    {
                        $POLIZA = $fila[0];	
                        $RUTCONTRATANTE = $fila[1];	
                        $DVCT = $fila[2];	
                        $NOMBRECONTRATANTE = $fila[3];	
                        $DVCR = $fila[4];	
                        $PERIODOCOBRO = $fila[5];	
                        $VIGENTE = $fila[6];	
                        $ESTADO = $fila[7];	
                        $PRIMA_ANT_VENC = $fila[8];	
                        $CONTRAPAGO = $fila[9];	
                        $PRECOBRANZA = $fila[10];	
                        $AUTOCOBRANZA = $fila[11];	
                        $REQUIEREOC = $fila[12];	
                        $DIAFRONTERA = $fila[13];	
                        $TIPOPROCESOCOBRANZA = $fila[14];
                        $FORMAPAGO_POLIZA = $fila[15];
                        $GRUPO_PRINCIPAL = $fila[16];

                        if($CONTRAPAGO == 'Si')
                        {
                            $TIPO_FACTURACION = 'Contra Pago';
                        
                        }elseif($PRECOBRANZA == 'Si')
                        {
                            $TIPO_FACTURACION = 'PreCobranza';

                        }elseif($AUTOCOBRANZA == 'Si')
                        {
                            $TIPO_FACTURACION = 'AutoCobranza';
                        }else{

                            $TIPO_FACTURACION = 'Automática';
                        }

                        $insert['codigo'] = $POLIZA;
                        $insert['contratante_rut'] = $RUTCONTRATANTE;
                        $insert['contratante_dv'] = $DVCT;
                        $insert['contratante_nombre'] = $NOMBRECONTRATANTE;
                        $insert['contratante_holding'] = $NOMBRECONTRATANTE;
                        $insert['intermediario_rut'] = NULL;
                        $insert['intermediario_dv'] = NULL;
                        $insert['intermediario_nombre'] = NULL;
                        $insert['tipo'] = NULL;
                        $insert['poliza_origen'] = $POLIZA;
                        $insert['segmento_1'] = NULL;
                        $insert['segmento_2'] = NULL;
                        $insert['tipo_cobro'] = $PRIMA_ANT_VENC;
                        $insert['tipo_facturacion'] = $TIPO_FACTURACION;
                        $insert['periodicidad'] = $PERIODOCOBRO;
                        $insert['orden_compra'] = $REQUIEREOC;
                        $insert['dia_frontera'] = $DIAFRONTERA;
                        $insert['medio_pago'] = $TIPOPROCESOCOBRANZA;
                        $insert['forma_pago'] = $FORMAPAGO_POLIZA;
                        $insert['vigente'] = $VIGENTE;
                        $insert['estado'] = $ESTADO;
                        $insert['grupo_principal'] = $GRUPO_PRINCIPAL;
                        $insert['cobro_id'] = $cobro_id;
                        $insert['created_at'] = NOW();
                        $insert['updated_at'] = NOW();

                        Poliza::create($insert);
                    }
                }

                $mensaje = 'Proceso de asignación finalizó con éxito, se cargaron ' . ($f-1) . ' registros';
                
                $emailProceso->setContenidoValores(['Proceso: ', 'Importación de códigos de usuario', 'Archivo: ', $archivo, 'Estado: ', $mensaje, 'Fecha: ', date('d-m-Y H:i:s'), 'Cliente: ', env('APP_CLIENTE')]);
                $emailProceso->setTo($email_user);
                $emailProceso->enviarEmailBrevo();
                $emailProceso->setTo('sergioantileo@k-leu.cl', 'Sergio Antileo');
                $emailProceso->enviarEmailBrevo();

                AgendaProceso::updateAgenda($agenda_id, 7, $mensaje);
                
        } catch (Exception $e) {

            $mensaje = 'El proceso de asignación finalizó con excepción:<br />';
            $mensaje .= ExcepcionHelpers::getExcepcion($e);

            $emailProceso->setContenidoValores(['Proceso: ', 'Importación de códigos de usuario', 'Archivo: ', $archivo, 'Estado: ', $mensaje, 'Fecha: ', date('d-m-Y H:i:s'), 'Cliente: ', env('APP_CLIENTE')]);
            $emailProceso->setTo($email_user);
            $emailProceso->enviarEmailBrevo();
            $emailProceso->setTo('sergioantileo@k-leu.cl', 'Sergio Antileo');
            $emailProceso->enviarEmailBrevo();

            AgendaProceso::updateAgenda($agenda_id, 17, $mensaje);
        
        }
           
        return true;
    }

    public function formImportarPolizas()
    {
        $id = 5;
        $importador = Importador::where('id', $id)->first();
        $cobros = Cobro::all();

        return view('web.importaciones.importar-polizas')
                            ->with('cobros', $cobros)
                            ->with('importador', $importador);

    }

    public function agendarImportarPolizas(Request $request)
    {
        $request = $request->all();
        $Fecha = date("Y-m-d");
        $user = Auth::user();
        $Proceso = "importar-polizas";
        $UserId = $user->id;
        $CobroId = $request['cobro_id'];
        $UserAsignaId = NULL;
        $nomina = Cobro::find($CobroId);
        $EmpresaId = $nomina->empresa_id;
        $SubnominaId = NULL;
        $Archivo = $request['archivo'];
        $Periodo = $Fecha;
        $FechaEntrega = NULL;

        AgendaProceso::createAgenda($Proceso, $UserId, $EmpresaId, $CobroId, $SubnominaId, $Fecha, $Archivo, $Periodo, $FechaEntrega, $UserAsignaId);

        $msj = 'Se agendó el proceso para importar Pólizas';
        Session::flash('mensaje', $msj);
        return redirect()->route('monitor.index');

    }

    public function formImportarPolizasGrupos()
    {
        $id = 5;
        $importador = Importador::where('id', $id)->first();
        $cobros = Cobro::all();

        return view('web.importaciones.importar-polizas-grupos')
                            ->with('cobros', $cobros)
                            ->with('importador', $importador);

    }

    public function agendarImportarPolizasGrupos(Request $request)
    {
        $request = $request->all();
        $Fecha = date("Y-m-d");
        $user = Auth::user();
        $Proceso = "importar-polizas-grupos";
        $UserId = $user->id;
        $CobroId = $request['cobro_id'];
        $UserAsignaId = NULL;
        $nomina = Cobro::find($CobroId);
        $EmpresaId = $nomina->empresa_id;
        $SubnominaId = NULL;
        $Archivo = $request['archivo'];
        $Periodo = $Fecha;
        $FechaEntrega = NULL;

        AgendaProceso::createAgenda($Proceso, $UserId, $EmpresaId, $CobroId, $SubnominaId, $Fecha, $Archivo, $Periodo, $FechaEntrega, $UserAsignaId);

        $msj = 'Se agendó el proceso para importar Pólizas';
        Session::flash('mensaje', $msj);
        return redirect()->route('monitor.index');

    }

    public function formImportarFormularios()
    {
        $id = 5;
        $importador = Importador::where('id', $id)->first();
        $cobros = Cobro::all();

        return view('web.importaciones.importar-formularios')
                            ->with('cobros', $cobros)
                            ->with('importador', $importador);

    }

    public function agendarImportarFormularios(Request $request)
    {
        $request = $request->all();
        $Fecha = $request['fecha_entrega'];
        $user = Auth::user();
        $Proceso = "importar-formulario";
        $UserId = $user->id;
        $CobroId = $request['cobro_id'];
        $UserAsignaId = NULL;
        $nomina = Cobro::find($CobroId);
        $EmpresaId = $nomina->empresa_id;
        $SubnominaId = NULL;
        $Archivo = NULL;
        $Periodo = $Fecha;
        $FechaEntrega = $Fecha;

        AgendaProceso::createAgenda($Proceso, $UserId, $EmpresaId, $CobroId, $SubnominaId, $Fecha, $Archivo, $Periodo, $FechaEntrega, $UserAsignaId);

        $msj = 'Se agendó el proceso para importar Formularios';
        Session::flash('mensaje', $msj);
        return redirect()->route('monitor.index');

    }

    public function formImportarContactos()
    {
        $id = 9;
        $importador = Importador::where('id', $id)->first();
        $cobros = Cobro::all();

        return view('web.importaciones.importar-contactos')
                            ->with('cobros', $cobros)
                            ->with('importador', $importador);

    }

    public function agendarImportarContactos(Request $request)
    {

        $request->validate(
            [
            'cobro_id' => ['required'],
            'tratamiento' => ['required'],
            'indice_rut' => ['required', 'integer', 'between:1,15'],
            'formato_rut' => ['required'],
            'indice_contactos' => ['required', 'integer', 'between:1,15'],
            'archivo' => ['required'],
            'celulares' => ['required'],
            'fijos' => ['required'],
            'emails' => ['required'],
            'nivel_alacenamiento' => ['required']
            ],
            [
                'cobro_id.required' => 'Debes seleccionar la nómina',
                'tratamiento.required' => 'Selecciona el tipo de tratamiento que se dará al archivo',
                'indice_rut.required' => 'Indica el número de posición de la columna del Rut',
                'indice_rut.integer' => 'La posición de la columna del Rut debe ser un número',
                'indice_rut.between' => 'La posición de la columna del Rut debe estar entre las columnas 1 y 15',
                'formato_rut.required' => 'Debes seleccionar el formato del Rut',
                'indice_contactos.required' => 'Indica el número de posición de inicio de los contactos',
                'indice_contactos.integer' => 'La posición de la columna de inicio de los contactos debe ser un número',
                'indice_contactos.between' => 'La posición de la columna de inicio de los contactos debe estar entre las columnas 1 y 15',            
                'archivo.required' => 'Ingresa el nombre del archivo, debe contener la extención',
                'celulares.required' => 'Debes seleccionar una alternativa',
                'fijos.required' => 'Debes seleccionar una alternativa',
                'emails.required' => 'Debes seleccionar una alternativa',
                'nivel_alacenamiento.required' => 'Debes seleccionar el nivel de almacenamiento',
            ]
        );

        $CobroId = $request->input('cobro_id');
        $Archivo = $request->input('archivo');
        $Tratamiento = $request->input('tratamiento');
        $IndiceRut = $request->input('indice_rut');
        $FormatoRut = $request->input('formato_rut');
        $IndiceContactos = $request->input('indice_contactos');
        $Celulares = $request->input('celulares');
        $Fijos = $request->input('fijos');
        $Emails = $request->input('emails');
        $nivelAlacenamiento = $request->input('nivel_alacenamiento');

        $MatrizDatos = [
            'tratamiento' => $Tratamiento,
            'indice_rut' => $IndiceRut,
            'formato_rut' => $FormatoRut,
            'indice_contactos' => $IndiceContactos,
            'celulares' => $Celulares,
            'fijos' => $Fijos,
            'emails' => $Emails,
            'nivel_alacenamiento' => $nivelAlacenamiento
        ];

        $Fecha = date("Y-m-d");
        $user = Auth::user();
        $Proceso = "importar-contactos";
        $UserId = $user->id;
        $CobroId = $CobroId;
        $UserAsignaId = NULL;
        $nomina = Cobro::find($CobroId);
        $EmpresaId = $nomina->empresa_id;
        $SubnominaId = NULL;
        $Archivo = $Archivo;
        $Periodo = $Fecha;
        $FechaEntrega = $Fecha;
        $Parametro1 = NULL;
        $Parametro2 = NULL;
        $Parametro3 = NULL;
        $observacion = NULL;
        $Matriz = $MatrizDatos;
        $Accion = 'ejecutar';
        $Hora = NULL;

        AgendaProceso::createAgenda($Proceso, $UserId, $EmpresaId, $CobroId, $SubnominaId, $Fecha, $Archivo, $Periodo, $FechaEntrega, $UserAsignaId, $Parametro1, $Parametro2, $Parametro3, $observacion, $Matriz, $Accion, $Hora);

        $msj = 'Se agendó el proceso para importar Formularios';
        Session::flash('mensaje', $msj);
        return redirect()->route('monitor.index');

    }

    public function formImportarRespuestaRecaudacion()
    {
        return view('web.importaciones.importar-respuesta-recaudacion');
    }

    /* INICIOS */
    public function importarRendicionRecaudador(int $IdAgenda, string $email_user, string $archivo, int $cobro_id, string $periodo, string|null $fecha_entrega = NULL)
    {
        ini_set('memory_limit', '1024M');

        $userAgenda = AgendaProceso::getEmailUserAgendaId($IdAgenda);
        $userEmail = $userAgenda["email"];
        $userNombre = $userAgenda["nombre"];
        $userId = $userAgenda["id"];
        $userEmpresaId = $userAgenda["empresa_id"];

        $emailProceso = new BrevoComunicacion();
        $emailProceso->setTemplateHTML(1);
        $emailProceso->setContenidoVariable(['{V1}', '{V2}', '{V3}', '{V4}', '{V5}', '{V6}', '{V7}', '{V8}', '{V9}', '{V10}']);
        $emailProceso->setTags(['Debitos']);
        $emailProceso->setAsunto('Importación de Debitos '.$periodo);

        $categoriaAgenda = 'importar rendición';
        
        try{

            $disk = Storage::class;
            AgendaProceso::updateAgenda($IdAgenda, 16, 'Proceso iniciado.', 'inicio', $categoriaAgenda);
            $emailProceso->setContenidoValores(['Proceso: ', 'Importación de Debitos', 'Período: ', $periodo, 'Archivo: ', $archivo, 'Estado: ', 'Iniciado', 'Cliente: ', env('APP_CLIENTE')]);
            $emailProceso->setTo($email_user);
            $emailProceso->enviarEmailBrevo();

            Log::build(['driver' => 'single', 'path' => storage_path('logs/importacion_rendicion.log')])->info('Proceso iniciado.');

            $procesosEjecutar = [];
            $procesos = ProcesoSeleccionado::select('proceso_id')
                                            ->where('cobro_id', '=', $cobro_id)
                                            ->where('estado_id', '=', 1)//1=activo
                                            ->get();

            foreach($procesos as $proceso) {
                $procesosEjecutar[] = $proceso->proceso_id;
            }

            //Obtengo los datos del formulario enviado vía POST
            $periodoForm = $periodo;
            $fechaArchivo = date("Y-m-d");
            $rendicionRecaudadorId = $cobro_id;
            //Selecciono datos de los modelos Cobrp y ColumnaNomina
            //$cobros = Cobro::where('id', $cobro_id)->first();
            $rendicionRecaudador = RendicionRecaudador::where('id', $rendicionRecaudadorId)->first();

            $rendicionRecaudadorId = $rendicionRecaudador->id;
            $driver = $rendicionRecaudador->disco->driver;
            $disco_ruta = $rendicionRecaudador->disco->ruta;
            $disco_key = $rendicionRecaudador->disco->key;
            $disco_clave = $rendicionRecaudador->disco->clave;
            $disco_region = $rendicionRecaudador->disco->region;
            $disco_nombre = $rendicionRecaudador->disco->nombre;
            $disco_url = $rendicionRecaudador->disco->url;
            $disco_puerto =  $rendicionRecaudador->disco->disco_puerto;
            $disco_tiempo =  $rendicionRecaudador->disco->disco_tiempo;
            $disco_archivo = $rendicionRecaudador->archivo;
            $fila_inicio = $rendicionRecaudador->fila_inicio;

            //$columnas = ColumnaNomina::getColunaNominaActivo($cobro_id, "entrada");
            //$columnaPoliza = ColumnaNomina::getColunaNominaPoliza($cobro_id, "entrada");

            $categoriaNomina = 'rendiciones';//$rendicionRecaudador->categoria;
            $plazo_sla = 0;//$rendicionRecaudador->plazo_sla;
            $delimitador = $rendicionRecaudador->delimitador;
            $formato = $rendicionRecaudador->formato;
            $actualizaCartera = 'no';//$cobros->actualizar_cartera;
            $categoria = 'rendiciones';//$rendicionRecaudador->categoria;

            $estado_id = 1;//estado transitorio
            $user_id = $userId;//Administrador
            $cobro_id = $rendicionRecaudador->id;
            $empresa_id = $userEmpresaId;//$cobros->empresa_id;
            $plazo_vencimiento = 0;//$cobros->plazo_vencimiento;
            $tipo_documento = 'archivo';//$cobros->tipo_documento;
            $recauda = 'si';//$cobros->recauda;

            $accion = 'ejecutar';
            $generaBitacora = 0;//1 si

            list($a, $m, $d) = explode("-", $periodo);
            list($a1, $m1, $d1) = explode("-", $fechaArchivo);
            $arrayVariables = ["[AAAA]", "[MM]", "[DD]", "[AAAA-MM-DD]", "[Y]", "[M]", "[D]"];
            $arrayValores = [$a, $m, $d, $periodo, $a1, $m1, $d1];
            $rutaS3 = str_replace($arrayVariables, $arrayValores, $disco_ruta);
            $archivoS3 = str_replace($arrayVariables, $arrayValores, $disco_archivo);
            $rutaBusquedaS3 = $rutaS3.'/'.$archivoS3;
            $rutaDescarga = 'recaudador_'.$cobro_id.'/'.$archivoS3;
            $descarga = false;

            if(!empty($archivo))
            {
                $archivo = $archivo;
            }else{
                $archivo = $archivoS3;
            }
            
            if( $driver == 'sftp' ){

                $disk = Storage::build([
                    'driver' => $driver,
                    'host' => $disco_url,
                    'username' => $disco_nombre,
                    'password' => $disco_clave,
                    'port' => $disco_puerto,
                    'root' => '',//$rutaS3
                    'timeout' => $disco_tiempo,
                ]);

            }elseif( $driver == 's3' ){

                $disk = Storage::build([
                    'driver' => $driver,
                    'key' => $disco_key,
                    'secret' => $disco_clave,
                    'region' => $disco_region,
                    'bucket' => $disco_nombre,
                    'url' => $disco_url
                ]);

            }


            $existe = $disk->exists($rutaBusquedaS3);

            if($existe)
            {
                AgendaProceso::updateAgenda($IdAgenda, 16, 'Inicia descarga del archivo: ' . $archivo, 'descarga archivo', $categoriaAgenda);

                $descarga = Storage::disk('public')->put($rutaDescarga, $disk->get($rutaBusquedaS3));

                    if($descarga == false)
                    {
                        $msj = 'Hubo un problema con la descarga del archivo, favor intentalo nuevamente';
                        
                        AgendaProceso::updateAgenda($IdAgenda, 17, $msj, 'error', $categoriaAgenda);

                        $emailProceso->setContenidoValores(['Proceso: ', 'Importación de Debitos', 'Período: ', $periodo, 'Archivo: ', $archivo, 'Estado: ', $msj, 'Cliente: ', env('APP_CLIENTE')]);
                        $emailProceso->setTo($email_user);
                        $emailProceso->enviarEmailBrevo();

                        return true;
   
                    }
         
                AgendaProceso::updateAgenda($IdAgenda, 16, 'Descarga del archivo realizada: ' . $descarga, 'descarga archivo', $categoriaAgenda);

            }else{

                $msj = 'No existe el archivo para importar, el nombre del archivo debe ser: ';
                $msj .= '<br />';
                $msj .= $archivoS3;
                $msj .= '<br />Ruta: <br />';
                $msj .= $rutaS3;

                AgendaProceso::updateAgenda($IdAgenda, 17, $msj, 'error', $categoriaAgenda);
                $emailProceso->setContenidoValores(['Proceso: ', 'Importación de Debitos', 'Período: ', $periodo, 'Archivo: ', $archivo, 'Estado: ', $msj, 'Cliente: ', env('APP_CLIENTE')]);
                $emailProceso->setTo($email_user);
                $emailProceso->enviarEmailBrevo();

                return true;
            }
    
            $nombre = $archivo;
            $importar = Storage::disk('public')->path($rutaDescarga);

            /*
            $keyTitulosArchivo = [];
            $matrizValTrue = [];
            if( $cobros->importar_formato == 'excel' ){

                AgendaProceso::updateAgenda($IdAgenda, 16, 'Verificando columnas del archivo', 'validación columnas', $categoriaAgenda);

                $datos = Excel::toCollection(new DeudaImportar, $importar);

                foreach ($datos[0][0] as $key => $value) {
                    array_push($keyTitulosArchivo, $key);
                }
                foreach ($matrizValidacion as $matrizVal) {
                    $indice = $matrizVal['indice']-1;
                    $existeKey = array_key_exists($indice, $keyTitulosArchivo);
                    if($existeKey == true)
                    {
                        array_push($matrizValTrue, $matrizVal['indice']);
                    }
                    
                }
                
                if( count($matrizValTrue) != count($matrizValidacion) )
                {
                    $msj = 'Los campos del archivo no son iguales a la configuración de la nómina';

                    $emailProceso->setContenidoValores(['Proceso: ', 'Importación de Debitos', 'Período: ', $periodo, 'Archivo: ', $archivoS3, 'Mensaje: ', $msj, 'Cliente: ', env('APP_CLIENTE')]);
                    $emailProceso->setTo($email_user);
                    $emailProceso->enviarEmailBrevo();
                    AgendaProceso::updateAgenda($IdAgenda, 17, $msj, 'error', $categoriaAgenda);
                    return true;
                    
                }
            }
            */

        //$subnomina_id = SubNominaClass::generarSubNomina($IdAgenda, $cobro_id, $empresa_id, $periodoForm, $user_id, $archivo, $categoriaAgenda);

            //variables para seguir una secuencia
            $guardados = 0;
            $totalArchivo = 0;
                
            if( ($formato == 'txt') && ($delimitador == 'punto coma' or $delimitador == 'coma') ){
            
                echo "Importador 1: " . __LINE__ . PHP_EOL;
                /*
                $ejecutar = new DeudaTxtImportar($delimitador, $rutaDescarga, $cobro_id, $empresa_id, $estado_id, $user_id);
                $ejecutar->generarImportacion();
                $totalArchivo = $ejecutar->getTotalRegistros();                
                */

            }elseif( ($formato == 'txt') && ($delimitador == 'ancho fijo') ){

                $ejecutar = new RendicionTxtAnchoFijoImportar($delimitador, $rutaDescarga = $importar, $cobro_id, $empresa_id, $estado_id, $user_id, $IdAgenda, $periodo, $fecha_entrega, $plazo_sla, $categoriaNomina, $fila_inicio, $categoriaAgenda, $accion, $generaBitacora, $rendicionRecaudadorId);
                $ejecutar->generarImportacion2();
                $totalArchivo = $ejecutar->getTotalRegistros();
                
            }elseif( $formato == 'excel' || $formato == 'csv' ){

                echo "Importador 3: " . __LINE__ . PHP_EOL;
                /*
                AgendaProceso::updateAgenda($IdAgenda, 16, 'Inicia lectura de los datos del archivo Excel.', 'lectura archivo', $categoriaAgenda);
                $ejecutar = new Deuda2Importar($IdAgenda, $cobro_id, $user_id, $estado_id, $empresa_id, $periodo, $fecha_entrega, $plazo_sla,$categoriaNomina, $subnomina_id, $categoriaAgenda);
                Excel::import($ejecutar, $importar);
                $totalArchivo = $ejecutar->getTotalRegistros();
                */
            }
   
            //Siempre se actualiza la subnomina
            //SubNominaClass::actualizaSubNomina($IdAgenda, $subnomina_id, $cobro_id, $periodoForm, $categoriaAgenda);


            AgendaProceso::updateAgenda($IdAgenda, 16, 'Generación bitácora de proceso.', 'bitácora proceso', $categoriaAgenda);
            $totalArchivo = $totalArchivo;
            $totalGuardado = $guardados;
            $totalErrores = ($totalArchivo - $totalGuardado);

            $datoBitacoraProceso = [
                'categoria' => 'rendiciones',
                'fecha' => now(),
                'glosa' => 'Carga Rendición Recaudador: Archivo ' . $nombre . ' Período '. $periodoForm . ' Rendición Recaudador ID '. $rendicionRecaudadorId,
                'parametro1' => $nombre,
                'parametro2' => $periodoForm,
                'parametro3' => 'Total: ' . number_format($totalArchivo, 0, ',', '.') . ' | Cargados: '.number_format($totalGuardado, 0, ',', '.') . ' | Errores: ' .number_format($totalErrores, 0, ',', '.'),
                'parametro4' => NULL,
                'texto' => 'Carga Rendición Recaudador: Archivo ' . $nombre . ' Período '. $periodoForm . ' Rendición Recaudador ID '. $rendicionRecaudadorId,
                'modulo' =>'rendiciones',
                'cobro_id' => $cobro_id,
                'empresa_id' => $empresa_id,
            ];
            BitacoraProceso::createBitacoraProceso($datoBitacoraProceso);

            $msj = 'Proceso finalizado con éxito';
            $emailProceso->setContenidoValores(['Proceso: ', 'Importación de Debitos', 'Período: ', $periodo, 'Archivo: ', $archivo, 'Estado: ', $msj, 'Cliente: ', env('APP_CLIENTE')]);
            $emailProceso->setTo($email_user);
            $emailProceso->enviarEmailBrevo();

            AgendaProceso::updateAgenda($IdAgenda, 7, $msj, 'termino', $categoriaAgenda);

        }catch(Exception $e){
            
            $msj = 'Excepción 3:  ' . ExcepcionHelpers::getExcepcion($e);
            $emailProceso->setContenidoValores(['Proceso: ', 'Importación de Debitos', 'Período: ', $periodo, 'Archivo: ', $archivo, 'Estado: ', $msj, 'Cliente: ', env('APP_CLIENTE')]);
            $emailProceso->setTo($email_user);
            //$emailProceso->enviarEmailBrevo();
            
            AgendaProceso::updateAgenda($IdAgenda, 17, $msj, 'error', $categoriaAgenda);

        }

        return true;
    }

    public function importarRespuestaRecaudacion(int $IdAgenda, string $archivo, int $cobro_id, $matriz)
    {

        $CategoriaAgendaProceso = 'importar respuesta recaudación';

        AgendaProceso::updateAgenda($IdAgenda, 16, 'Proceso iniciado', 'inicio', $CategoriaAgendaProceso);

        $disk = Storage::class;
        $disco = Disco::where('proceso_id', "=", 34)->first();

        $matriz = json_decode($matriz);

        $agendaId = $IdAgenda;

        try{

            AgendaProceso::updateAgenda($IdAgenda, 16, 'Seleccionando disco', 'almacenamiento', $CategoriaAgendaProceso);

            if( $disco->driver == 'sftp')
            {
        
                $disk = Storage::build([
                    'driver' => $disco->driver,
                    'host' => $disco->url,
                    'username' => $disco->nombre,
                    'password' => Crypt::decryptString($disco->clave),
                    'port' => $disco->puerto,
                    'root' => $disco->ruta,
                    'timeout' => $disco->tiempo,
                ]);
        
            }elseif( $disco->driver == 's3')
            {
        
                $disk = Storage::build([
                    'driver' => $disco->driver,
                    'key' => $disco->key,
                    'secret' => Crypt::decryptString($disco->clave),
                    'region' => $disco->region,
                    'bucket' => $disco->nombre,
                    'url' => $disco->url
                ]);
        
            }

        }catch(Exception $e)
        {
            
            $msj = 'Disco: ' . ExcepcionHelpers::getExcepcion($e);
            AgendaProceso::updateAgenda($IdAgenda, 17, $msj, 'error', $CategoriaAgendaProceso);

        }

        try{

            $rutaS3 = $disco->ruta;
            $archivoS3 = $archivo;
            $rutaBusquedaS3 = $rutaS3.'/'.$archivoS3;
            $rutaDescarga = 'recaudaciones/'.$cobro_id.'/';

            AgendaProceso::updateAgenda($IdAgenda, 16, 'Inicia descarga de archivo', 'descarga', $CategoriaAgendaProceso);

            $descarga = Storage::disk('public')->put($rutaDescarga.$archivo, $disk->get($rutaBusquedaS3));

            if($descarga)
            {

                AgendaProceso::updateAgenda($IdAgenda, 16, 'Finaliza descarga de archivo', 'descarga', $CategoriaAgendaProceso);

                $importar = Storage::disk('public')->path($rutaDescarga.$archivo);
                //$importar = $disk->path($rutaBusquedaS3);

                $ejecutar = new RespuestaRecaudacionImportar($agendaId, $cobro_id, $CategoriaAgendaProceso);
                Excel::import($ejecutar, $importar);
                $Actualizados = $ejecutar->getContarActualizados();
                $Totales = $ejecutar->getContarTotales();


                $msj  = 'Proceso finalizado con éxito, se procesaron:';
                $msj .= '<ul>';
                $msj .= '<li>Totales: ' . $Totales . '</li>';
                $msj .= '<li>Actualizados: ' . $Actualizados . '</li>';
                $msj .= '</ul>';
                
                Storage::disk('public')->delete($rutaDescarga.$archivo);

                AgendaProceso::updateAgenda($IdAgenda, 7, $msj, 'termino', $CategoriaAgendaProceso);

            }else
            {

                AgendaProceso::updateAgenda($IdAgenda, 7, 'No se puedo ejecutar el proceso dado que falló la descarga del archivo', 'termino', $CategoriaAgendaProceso);

            }


        }catch(Exception $e)
        {
            
            $msj = 'Importador: ' . ExcepcionHelpers::getExcepcion($e);
            AgendaProceso::updateAgenda($IdAgenda, 17, $msj, 'error', $CategoriaAgendaProceso);

        }

    }

    /* UNIFICADORES */
    public function importarUnificadores(int $IdAgenda, string $email_user, string $archivo, int $cobro_id, string $periodo, string|null $fecha_entrega = NULL, string|null $accion)
    {
        ini_set('memory_limit', '3024M');

        $emailProceso = new BrevoComunicacion();
        $emailProceso->setTemplateHTML(1);
        $emailProceso->setContenidoVariable(['{V1}', '{V2}', '{V3}', '{V4}', '{V5}', '{V6}', '{V7}', '{V8}', '{V9}', '{V10}']);
        $emailProceso->setTags(['Debitos']);
        $emailProceso->setAsunto('Importación de Archivos Unificadores '.$periodo);

        $categoriaAgenda = 'importar unificadores';

        $matrizMesesNombres = [
            "01" => "enero",
            "02" => "febrero",
            "03" => "marzo",
            "04" => "abril",
            "05" => "mayo",
            "06" => "junio",
            "07" => "julio",
            "08" => "agosto",
            "09" => "septiembre",
            "10" => "octubre",
            "11" => "noviembre",
            "12" => "diciembre",
        ];
        
        try{

            AgendaProceso::updateAgenda($IdAgenda, 16, 'Proceso iniciado.', 'inicio', $categoriaAgenda);
            $emailProceso->setContenidoValores(['Proceso: ', 'Importación de Archivos Unificadores', 'Período: ', $periodo, 'Archivo: ', $archivo, 'Estado: ', 'Iniciado', 'Cliente: ', env('APP_CLIENTE')]);
            $emailProceso->setTo($email_user);
            $emailProceso->enviarEmailBrevo();


            $procesosEjecutar = [];
            $procesos = ProcesoSeleccionado::select('proceso_id')
                                            ->where('cobro_id', '=', $cobro_id)
                                            ->where('estado_id', '=', 1)//1=activo
                                            ->get();

            foreach($procesos as $proceso)
            {
                $procesosEjecutar[] = $proceso->proceso_id;
            }

            //Obtengo los datos del formulario enviado vía POST
            $periodoForm = $periodo;
            $fechaArchivo = date("Y-m-d");
            //Selecciono datos de los modelos Cobrp y ColumnaNomina
            $cobros = Cobro::where('id', $cobro_id)->first();
            $categoriaNomina = $cobros->categoria;
            $plazo_sla = $cobros->plazo_sla;
            $delimitador = $cobros->importar_delimitador;
            $importar_formato = $cobros->importar_formato;
            $actualizaCartera = $cobros->actualizar_cartera;

            $cobro_id = $cobros->id;
            list($a, $m, $d) = explode("-", $periodo);
            list($a1, $m1, $d1) = explode("-", $fechaArchivo);

            $MES_NOMBRE_MAYUSC = strtoupper($matrizMesesNombres[$m]);
            $MES_NOMBRE_MINUSC = $matrizMesesNombres[$m];
            $MES_NOMBRE_PERIODO_MAYUSC = strtoupper($matrizMesesNombres[$m1]);
            $MES_NOMBRE_PERIODO_MINUSC = $matrizMesesNombres[$m1];

            $arrayVariables = ["[AAAA]", "[MM]", "[DD]", "[AAAA-MM-DD]", "[Y]", "[M]", "[D]", "[MES_NOMBRE_MAYUSC]", "[MES_NOMBRE_MINUSC]", "[MES_NOMBRE_PERIODO_MAYUSC]", "[MES_NOMBRE_PERIODO_MINUSC]"];
            $arrayValores = [$a, $m, $d, $periodo, $a1, $m1, $d1, $MES_NOMBRE_MAYUSC, $MES_NOMBRE_MINUSC, $MES_NOMBRE_PERIODO_MAYUSC, $MES_NOMBRE_PERIODO_MINUSC];

            $rutaS3 = str_replace($arrayVariables, $arrayValores, $cobros->disco_ruta);
            $archivoS3 = str_replace($arrayVariables, $arrayValores, $cobros->disco_archivo);

            if(!empty($archivo))
            {
                $archivo = $archivo;
            }else
            {
                $archivo = $archivoS3;
            }
            $rutaBusquedaS3 = $rutaS3.'/'.$archivo;
            $rutaDescarga = 'cobro_'.$cobro_id.'/'.$archivo;
            $descarga = false;

            if( $cobros->importar == 'sftp' )
            {

                $disk = Storage::build([
                    'driver' => $cobros->importar,
                    'host' => $cobros->disco_url,
                    'username' => $cobros->disco_nombre,
                    'password' => $cobros->disco_clave,
                    'port' => 22,
                    'root' => '',//$rutaS3
                    'timeout' => 30,
                ]);

            }elseif( $cobros->importar == 's3' )
            {

                $disk = Storage::build([
                    'driver' => $cobros->importar,
                    'key' => $cobros->disco_key,
                    'secret' => $cobros->disco_clave,
                    'region' => $cobros->disco_region,
                    'bucket' => $cobros->disco_nombre,
                    'url' => $cobros->disco_url
                ]);

            }

            $existe = $disk->exists($rutaBusquedaS3);

            if($existe)
            {
                AgendaProceso::updateAgenda($IdAgenda, 16, 'Inicia descarga del archivo: ' . $archivo, 'descarga archivo', $categoriaAgenda);

                $descarga = Storage::disk('public')->put($rutaDescarga, $disk->get($rutaBusquedaS3));
                //$stream = $disk->readStream($rutaBusquedaS3);
                //$descarga = Storage::disk('public')->writeStream($rutaBusquedaS3, $stream);

                    if($descarga == false)
                    {
                        $msj = 'Hubo un problema con la descarga del archivo, favor intentalo nuevamente';
                        
                        AgendaProceso::updateAgenda($IdAgenda, 17, $msj, 'error', $categoriaAgenda);

                        $emailProceso->setContenidoValores(['Proceso: ', 'Importación de Debitos', 'Período: ', $periodo, 'Archivo: ', $archivo, 'Estado: ', $msj, 'Cliente: ', env('APP_CLIENTE')]);
                        $emailProceso->setTo($email_user);
                        $emailProceso->enviarEmailBrevo();

                        return true;
   
                    }
         
                AgendaProceso::updateAgenda($IdAgenda, 16, 'Descarga del archivo realizada: ' . $descarga, 'descarga archivo', $categoriaAgenda);

            }else
            {

                $msj = 'No existe el archivo para importar, el nombre del archivo debe ser: ';
                $msj .= '<br />';
                $msj .= $archivoS3;
                $msj .= '<br />Ruta: <br />';
                $msj .= $rutaS3;

                AgendaProceso::updateAgenda($IdAgenda, 17, $msj, 'error', $categoriaAgenda);
                $emailProceso->setContenidoValores(['Proceso: ', 'Importación de Debitos', 'Período: ', $periodo, 'Archivo: ', $archivo, 'Estado: ', $msj, 'Cliente: ', env('APP_CLIENTE')]);
                $emailProceso->setTo($email_user);
                $emailProceso->enviarEmailBrevo();

                return true;
            }
    
            $nombre = $archivo;
            $importar = Storage::disk('public')->path($rutaDescarga);

            /*




            //variables para seguir una secuencia
            $guardados = 0;
            $totalArchivo = 0;
                
            if( ($importar_formato == 'txt') && ($delimitador == 'punto-coma' or $delimitador == 'coma') ){

                AgendaProceso::updateAgenda($IdAgenda, 16, 'Inicia lectura de los datos del archivo', 'lectura archivo', $categoriaAgenda);

                $ejecutar = new DeudaTxtImportar($delimitador, $rutaDescarga = $importar, $cobro_id, $empresa_id, $estado_id, $user_id, $IdAgenda, $periodo, $fecha_entrega, $plazo_sla, $categoriaNomina, $subnomina_id = 1, $categoriaAgenda, $accion, $generaBitacora = 1);

            }elseif( ($importar_formato == 'txt') && ($delimitador == 'ancho-fijo') ){

                AgendaProceso::updateAgenda($IdAgenda, 16, 'Inicia lectura de los datos del archivo', 'lectura archivo', $categoriaAgenda);

                $ejecutar = new DeudaTxtAnchoFijoImportar($delimitador, $rutaDescarga = $importar, $cobro_id, $empresa_id, $estado_id, $user_id, $IdAgenda, $periodo, $fecha_entrega, $plazo_sla, $categoriaNomina, $subnomina_id = 1, $categoriaAgenda, $accion, $generaBitacora = 1);


            }elseif( $cobros->importar_formato == 'excel' || $cobros->importar_formato == 'csv' ){
            
                AgendaProceso::updateAgenda($IdAgenda, 16, 'Inicia lectura de los datos del archivo', 'lectura archivo', $categoriaAgenda);

                $ejecutar = new Deuda3Importar($IdAgenda, $cobro_id, $user_id, $estado_id, $empresa_id, $periodo, $fecha_entrega, $plazo_sla,$categoriaNomina, $subnomina_id = 1, $categoriaAgenda, $accion, $generaBitacora = 1);

            
            }
   
            $rutaDisco = 'reportes/';

            if(!empty($nombre_archivo))
            {
                $nombreArchivo = basename($nombre_archivo);
                $disk->put($rutaDisco.$nombreArchivo, Storage::disk('public')->get($nombreArchivo));
                Storage::disk('public')->delete($nombreArchivo);
            }




 

            AgendaProceso::updateAgenda($IdAgenda, 16, 'Generación bitácora de proceso.', 'bitácora proceso', $categoriaAgenda);
            $totalArchivo = $totalArchivo;
            $totalGuardado = $guardados;
            $totalErrores = ($totalArchivo - $totalGuardado);

            $datoBitacoraProceso = [
                'categoria' => 'débitos',
                'fecha' => now(),
                'glosa' => 'Carga Débito: Archivo ' . $nombre . ' Período '. $periodoForm . ' Subnómina ID ',
                'parametro1' => $nombre,
                'parametro2' => $periodoForm,
                'parametro3' => 'Total: ' . number_format($totalArchivo, 0, ',', '.') . ' | Cargados: '.number_format($totalGuardado, 0, ',', '.') . ' | Errores: ' .number_format($totalErrores, 0, ',', '.'),
                'parametro4' => NULL,
                'texto' => 'Carga Débito: Archivo ' . $nombre . ' Período '. $periodoForm . ' Subnómina ID ',
                'modulo' =>'deudas',
                'cobro_id' => $cobro_id
            ];

            BitacoraProceso::createBitacoraProceso($datoBitacoraProceso);
        

            $totalArchivoGuardados = 0;


            if($accion == 'ejecutar')
            {
                $msj  = 'Proceso finalizado con éxito';
            }elseif($accion == 'validar'){
                $msj  = 'Proceso de validación finalizado con éxito';
            }
            
            $msj .= "<br /><br />";
            $msj .= "Total Filas Leídas: " . $totalArchivo;
            
            if($accion == 'ejecutar')
            {
                $msj .= "<br />Total Grabados: " . $totalArchivoGuardados;
            }elseif($accion == 'validar' && empty($nombre_archivo) ) 
            {
                $msj .= "<br />No se encontraron errores";
            }elseif($accion == 'validar' && !empty($nombre_archivo) ) 
            {
                $msj .= "<br />Se encontraron errores, descarga y revisa el archivo.";                
            }

            if(!empty($nombre_archivo))
            {
                $msj .= "<br /><br />";
                $msj .= "<p><a class='btn btn-success-light' href='".route('descargas.storage',['idNomina='.$cobro_id, 'archivo='.$nombreArchivo, 'ruta='.$rutaDisco])."' target='_blank'>Descargar: ".$nombreArchivo."</a></p>";
            }
            $emailProceso->setContenidoValores(['Proceso: ', 'Importación de Debitos', 'Período: ', $periodo, 'Archivo: ', $archivo, 'Estado: ', $msj, 'Cliente: ', env('APP_CLIENTE')]);
            $emailProceso->setTo($email_user);
            $emailProceso->enviarEmailBrevo();

            AgendaProceso::updateAgenda($IdAgenda, 7, $msj, 'termino', $categoriaAgenda);

            */

        }catch(Exception $e){
            
            $msj = 'Excepción 3:  ' . ExcepcionHelpers::getExcepcion($e);
            $emailProceso->setContenidoValores(['Proceso: ', 'Importación de Debitos', 'Período: ', $periodo, 'Archivo: ', $archivo, 'Estado: ', $msj, 'Cliente: ', env('APP_CLIENTE')]);
            $emailProceso->setTo($email_user);
            $emailProceso->enviarEmailBrevo();
            AgendaProceso::updateAgenda($IdAgenda, 17, $msj, 'error', $categoriaAgenda);

        }

        return true;
    }
    
    /* UNIVERSOS DE MANDATOS */

    public function importarUniversoMandato(int $IdAgenda, string $email_user, string $archivo, string $categoria, string $codigoBanco, int $empresaId)
    {
        ini_set('memory_limit', '3024M');

        $asunto = 'Importación de Universo de Mandatos ' . $categoria . ' - ' . $codigoBanco;

        $emailProceso = new BrevoComunicacion();
        $emailProceso->setTemplateHTML(1);
        $emailProceso->setContenidoVariable(['{V1}', '{V2}', '{V3}', '{V4}', '{V5}', '{V6}', '{V7}', '{V8}', '{V9}', '{V10}']);
        $emailProceso->setTags(['Universos']);
        $emailProceso->setAsunto($asunto);

        $categoriaAgenda = 'importar universos ' . $codigoBanco;

        try{

            AgendaProceso::updateAgenda($IdAgenda, 16, 'Proceso iniciado.', 'inicio', $categoriaAgenda);
            $emailProceso->setContenidoValores(['Proceso: ', $asunto, 'Archivo: ', $archivo, 'Estado: ', 'Iniciado', 'Cliente: ', env('APP_CLIENTE')]);
            $emailProceso->setTo($email_user);
            $emailProceso->enviarEmailBrevo();


            $configGlobales = [];
            $configGlobales = ConfiguracionesGlobal::getConfiguraciones("universo_mandatos", "importar");
            $idDiscoUniversos = (isset($configGlobales["idDiscoUniversos"]["valor"]) ) ? $configGlobales["idDiscoUniversos"]["valor"] : NULL;
            $rutaAlmacenamiento = (isset($configGlobales["rutaAlmacenamiento"]["valor"]) ) ? $configGlobales["rutaAlmacenamiento"]["valor"] : NULL;
        
            $cobroId = 1;
            $delimitador = ";";
            $rutaS3 = $rutaAlmacenamiento;
            $archivoS3 = $rutaAlmacenamiento;
            $rutaBusquedaS3 = $rutaS3.$archivo;
            $rutaDescarga = $rutaS3.$archivo;
            $descarga = false;

            //Obtener el Storage
            $diskRespuesta = $this->getDiscoById($idDiscoUniversos);
            $disk = $diskRespuesta['disk'];
            $rutaDisco = ( (($diskRespuesta['ruta'] === '/' || empty($diskRespuesta['ruta'])) && !empty($rutaAlmacenamiento) ) ) ? $rutaAlmacenamiento : $diskRespuesta['ruta'];

            $existe = $disk->exists($rutaBusquedaS3);

            if($existe)
            {
                AgendaProceso::updateAgenda($IdAgenda, 16, 'Inicia descarga del archivo: ' . $archivo, 'descarga archivo', $categoriaAgenda);

                $descarga = Storage::disk('public')->put($rutaDescarga, $disk->get($rutaBusquedaS3));

                    if($descarga == false)
                    {
                        $msj = 'Hubo un problema con la descarga del archivo, favor intentalo nuevamente';
                        
                        AgendaProceso::updateAgenda($IdAgenda, 17, $msj, 'error', $categoriaAgenda);

                        $emailProceso->setContenidoValores(['Proceso: ', $asunto, 'Archivo: ', $archivo, 'Estado: ', $msj, 'Cliente: ', env('APP_CLIENTE')]);
                        $emailProceso->setTo($email_user);
                        $emailProceso->enviarEmailBrevo();

                        return false;
   
                    }
         
                AgendaProceso::updateAgenda($IdAgenda, 16, 'Descarga del archivo realizada: ' . $descarga, 'descarga archivo', $categoriaAgenda);

            }else{

                $msj = 'No existe el archivo para importar, el nombre del archivo debe ser: ';
                $msj .= '<br />';
                $msj .= $archivoS3;
                $msj .= '<br />Ruta: <br />';
                $msj .= $rutaS3;

                AgendaProceso::updateAgenda($IdAgenda, 17, $msj, 'error', $categoriaAgenda);
                $emailProceso->setContenidoValores(['Proceso: ', $asunto, 'Archivo: ', $archivo, 'Estado: ', $msj, 'Cliente: ', env('APP_CLIENTE')]);
                $emailProceso->setTo($email_user);
                $emailProceso->enviarEmailBrevo();

                return false;
            }
            
            $nombre = $archivo;
            $importar = Storage::disk('public')->path($rutaDescarga);


            if( ($categoria === "transbank") && ($codigoBanco === "000") )
            {

                $ejecutar = new UniversoMandatosImportar($categoria, $codigoBanco, $delimitador, $importar, $IdAgenda, $categoriaAgenda);
                $ejecutar->generarImportacion();

            }elseif( ($categoria === "bancario") && ($codigoBanco === "001") )
            {

                $delimitador = "anchofijo";
                $ejecutar = new UniversoMandatosImportarBancoChile($categoria, $codigoBanco, $delimitador, $importar, $IdAgenda, $categoriaAgenda);
                $ejecutar->generarImportacion();            

            }

            $totalArchivo = $ejecutar->getTotalRegistros();
            $totalArchivoGuardados = $ejecutar->getTotalRegistrosGuardados();
            $totalEliminados = $ejecutar->getTotalEliminados();
            $totalNuevos = $ejecutar->getTotalNuevos();

            if(!empty($rutaDescarga))
            {
                Storage::disk('public')->delete($rutaDescarga);
            }

            AgendaProceso::updateAgenda($IdAgenda, 16, 'Generación bitácora de proceso.', 'bitácora proceso', $categoriaAgenda);
            $totalArchivo = $totalArchivo;
            $totalGuardado = $totalArchivoGuardados;
            $totalErrores = ($totalArchivo - $totalGuardado);

            $datoBitacoraProceso = [
                'categoria' => 'débitos',
                'fecha' => now(),
                'glosa' => 'Carga Universo Mandatos: ' . ucwords($categoria),
                'parametro1' => $nombre,
                'parametro2' => 'Eliminados: ' . $totalEliminados . ' Nuevos: ' . $totalNuevos,
                'parametro3' => 'Total: ' . number_format($totalArchivo, 0, ',', '.') . ' | Cargados: '.number_format($totalGuardado, 0, ',', '.') . ' | Errores: ' .number_format($totalErrores, 0, ',', '.'),
                'parametro4' => NULL,
                'texto' => 'Carga Universo Mandatos: ' . ucwords($categoria),
                'modulo' =>'deudas',
                'cobro_id' => $cobroId,
                'empresa_id' => $empresaId,
            ];

            BitacoraProceso::createBitacoraProceso($datoBitacoraProceso);
        
            $msj  = 'Proceso ha finalizado con éxito<br>';
            $msj .= 'Rregistros procesados ' . $totalArchivo . ', registros grabados ' . $totalGuardado . '<br>';
            $msj .= 'Registros eliminados  ' . $totalEliminados . ', registros nuevos ' . $totalNuevos;
            AgendaProceso::updateAgenda($IdAgenda, 7, $msj, 'termino', $categoriaAgenda);

            return true;

        }catch(Exception $e){
            
            $msj = 'Excepción 3:  ' . ExcepcionHelpers::getExcepcion($e);
            $emailProceso->setContenidoValores(['Proceso: ', $asunto, 'Archivo: ', $archivo, 'Estado: ', $msj, 'Cliente: ', env('APP_CLIENTE')]);
            $emailProceso->setTo($email_user);
            $emailProceso->enviarEmailBrevo();
            AgendaProceso::updateAgenda($IdAgenda, 17, $msj, 'error', $categoriaAgenda);

            return false;

        }
    }
      
}
