<?php

namespace App\Http\Controllers;

use App\Class\BrevoComunicacion;
use App\Class\FormateoSalidaClass;
use App\Class\NotificacionesClass;
use App\Exports\CreditosCartolasExportar;
use App\Exports\CreditosCartolasExportarBancoChile;
use App\Helpers\ExcelHelpers;
use App\Helpers\Fechas;
use App\Helpers\Texto;
use App\Models\BitacoraProceso;
use App\Models\Cartola;
use App\Models\ColumnaNomina;
use App\Models\Credito;
use App\Models\Deuda;
use App\Models\AgendaProceso;
use App\Models\Auxiliar;
use App\Models\Cobro;
use App\Models\ColumnaInforme;
use App\Models\ColumnaInformeHoja;
use App\Models\ConfiguracionesGlobal;
use App\Models\Disco;
use App\Models\EmailArchivo;
use App\Models\Importador;
use App\Models\Indicadore;
use App\Models\PolizaGrupo;
use App\Models\Rendicion;
use App\Models\RendicionEncabezado;
use App\Models\UserCodigo;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use App\Traits\DiscoConexion;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ExportarExcelController extends Controller
{
    use DiscoConexion;

    public function reporteRendicion(int $idEncabezado)
    {

        $encabezado = RendicionEncabezado::find($idEncabezado);
        $proceso = ucwords($encabezado->proceso);

        if( $proceso == 'Móvil'){
            
            $this->reporteRendicionMovil($idEncabezado);

        }elseif( $proceso == 'Domiciliaria'){

            $this->reporteRendicionDomiciliaria($idEncabezado);

        }else{

            $this->reporteRendicionDinamica($idEncabezado);            
        }

        return true;
    }

    public function reporteRendicionMovil(int $idEncabezado)
    {

        $encabezado = RendicionEncabezado::find($idEncabezado);
        $fechaRendicion = Carbon::parse($encabezado->fecha)->format('d-m-Y');
        $proceso = ucwords($encabezado->proceso);
        $archivo = "Recaudación ".$proceso." HDC ".$fechaRendicion.".xlsx";
        $columnaFinal = 13;
        $estadosFiltro = [18, 23];//sin aclarar, duplicado

        $rediciones = Rendicion::leftJoin("estados", "estados.id", "=", "rendiciones.estado_id")
                                ->leftJoin("sucursales", "sucursales.titulo", "=", "rendiciones.sucursal")
                                ->select(
                                    "rendiciones.codigo_banco",
                                    "rendiciones.cta_cte",
                                    "rendiciones.fecha",
                                    "rendiciones.fecha_cartola",
                                    "rendiciones.nro_deposito",
                                    "rendiciones.monto",
                                    "rendiciones.monto_rendicion",
                                    "rendiciones.tipo_deposito",
                                    "rendiciones.observacion",
                                    "rendiciones.codigo_personal",
                                    "rendiciones.id_cliente",
                                    "rendiciones.clasificacion",
                                    "rendiciones.respuesta_1",
                                    "rendiciones.respuesta_2",
                                    "rendiciones.proceso_carga",
                                    "rendiciones.proceso",
                                    "rendiciones.sucursal",
                                    "rendiciones.fecha_rendicion",
                                    "rendiciones.comentario",
                                    "estados.titulo",
                                    "sucursales.codigo as sucursal_codigo",
                                )
                                ->where("rendiciones.rendicion_encabezado_id", "=", $idEncabezado)
                                ->where("rendiciones.tipo_deposito", "=", "transferencia")
                                ->whereNotIn("rendiciones.estado_id", $estadosFiltro)
                                ->orderBy("rendiciones.sucursal", "ASC")
                                ->orderBy("rendiciones.monto", "ASC")
                                ->get()
                                ->toArray();

        $redicionesDep = Rendicion::leftJoin("estados", "estados.id", "=", "rendiciones.estado_id")
                                ->leftJoin("sucursales", "sucursales.titulo", "=", "rendiciones.sucursal")
                                ->select(
                                    "rendiciones.codigo_banco",
                                    "rendiciones.cta_cte",
                                    "rendiciones.fecha",
                                    "rendiciones.fecha_cartola",
                                    "rendiciones.nro_deposito",
                                    "rendiciones.monto",
                                    "rendiciones.monto_rendicion",
                                    "rendiciones.tipo_deposito",
                                    "rendiciones.observacion",
                                    "rendiciones.codigo_personal",
                                    "rendiciones.id_cliente",
                                    "rendiciones.clasificacion",
                                    "rendiciones.respuesta_1",
                                    "rendiciones.respuesta_2",
                                    "rendiciones.proceso_carga",
                                    "rendiciones.proceso",
                                    "rendiciones.sucursal",
                                    "rendiciones.fecha_rendicion",
                                    "rendiciones.comentario",
                                    "estados.titulo",
                                    "sucursales.codigo as sucursal_codigo",
                                )
                                ->where("rendiciones.rendicion_encabezado_id", "=", $idEncabezado)
                                ->where("rendiciones.tipo_deposito", "=", "DEPOSITO")
                                ->whereNotIn("rendiciones.estado_id", $estadosFiltro)
                                ->orderBy("rendiciones.sucursal", "ASC")
                                ->orderBy("rendiciones.monto", "ASC")
                                ->get()
                                ->toArray();

        $redicionesExcep = Rendicion::leftJoin("estados", "estados.id", "=", "rendiciones.estado_id")
                                ->leftJoin("sucursales", "sucursales.titulo", "=", "rendiciones.sucursal")
                                ->select(
                                    "rendiciones.codigo_banco",
                                    "rendiciones.cta_cte",
                                    "rendiciones.fecha",
                                    "rendiciones.fecha_cartola",
                                    "rendiciones.nro_deposito",
                                    "rendiciones.monto",
                                    "rendiciones.monto_rendicion",
                                    "rendiciones.tipo_deposito",
                                    "rendiciones.observacion",
                                    "rendiciones.codigo_personal",
                                    "rendiciones.id_cliente",
                                    "rendiciones.clasificacion",
                                    "rendiciones.respuesta_1",
                                    "rendiciones.respuesta_2",
                                    "rendiciones.proceso_carga",
                                    "rendiciones.proceso",
                                    "rendiciones.sucursal",
                                    "rendiciones.fecha_rendicion",
                                    "rendiciones.comentario",
                                    "estados.titulo",
                                    "sucursales.codigo as sucursal_codigo",
                                )
                                ->where("rendiciones.rendicion_encabezado_id", "=", $idEncabezado)
                                ->whereIn("rendiciones.estado_id", $estadosFiltro)
                                ->orderBy("rendiciones.sucursal", "ASC")
                                ->orderBy("rendiciones.monto", "ASC")
                                ->get()
                                ->toArray();


        $styleCell = [
            'font' => [ 'bold' => false ],
            'fill' => [ 'fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F0FC73'] ],
        ];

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
        $excel->getProperties()->setCreator("K-LEU SpA")->setLastModifiedBy("K-LEU SpA")
                                                        ->setTitle("Excel Detalle Rendiciones")
                                                        ->setSubject("Rendición ID " . $idEncabezado)
                                                        ->setDescription("Rendición ID " . $idEncabezado);
        

        //Transferencias
        /* ########################################################################################################################################################### */                                                        
            $hoja1 = $excel->getActiveSheet();
            $hoja1->setTitle("Transferencias");

            //Se imprimen los títulos de la nómina
            $hoja1->setCellValue(ExcelHelpers::columnaFila(0, 1), "Id Rendición");//A
            $hoja1->setCellValue(ExcelHelpers::columnaFila(1, 1), "Banco");//A
            $hoja1->setCellValue(ExcelHelpers::columnaFila(2, 1), "Cuenta");//B
            $hoja1->setCellValue(ExcelHelpers::columnaFila(3, 1), "Fecha Cartola");//C
            $hoja1->setCellValue(ExcelHelpers::columnaFila(4, 1), "N° Deposito");//D
            $hoja1->setCellValue(ExcelHelpers::columnaFila(5, 1), "Monto");//E
            $hoja1->setCellValue(ExcelHelpers::columnaFila(6, 1), "Tipo Deposito");//F
            $hoja1->setCellValue(ExcelHelpers::columnaFila(7, 1), "Canal");//G
            $hoja1->setCellValue(ExcelHelpers::columnaFila(8, 1), "Oficina");//H
            $hoja1->setCellValue(ExcelHelpers::columnaFila(9, 1), "Entrega");//I
            $hoja1->setCellValue(ExcelHelpers::columnaFila(10, 1), "Observación");//K
            $hoja1->setCellValue(ExcelHelpers::columnaFila(11, 1), "ID. Cliente");//L
            $hoja1->setCellValue(ExcelHelpers::columnaFila(12, 1), "Rendición");//M
            $hoja1->setCellValue(ExcelHelpers::columnaFila(13, 1), "Estado");//N
            $hoja1->setCellValue(ExcelHelpers::columnaFila(14, 1), "Comentario");//O

            $fila = 1;
            //Se imprime el detalle de la query
            for($d = 0 , $fila = ($fila+1); $d < count($rediciones) ; $d++, $fila++ ) {
                
                $trans = strpos(strtolower($rediciones[$d]['comentario']), 'transbank');

                $hoja1->setCellValue(ExcelHelpers::columnaFila(0, $fila), $rediciones[$d]['id_cliente'] );
                $hoja1->setCellValue(ExcelHelpers::columnaFila(1, $fila), $rediciones[$d]['codigo_banco'] );
                $hoja1->setCellValue(ExcelHelpers::columnaFila(2, $fila), $rediciones[$d]['cta_cte'] );
                $hoja1->setCellValue(ExcelHelpers::columnaFila(3, $fila), Carbon::parse($rediciones[$d]['fecha_cartola'])->format('d-m-Y') );
                $hoja1->setCellValue(ExcelHelpers::columnaFila(4, $fila), substr($rediciones[$d]['nro_deposito'], 0, 18) );
                if($trans > 0){
                    $hoja1->setCellValue(ExcelHelpers::columnaFila(5, $fila), $rediciones[$d]['monto_rendicion'] );
                }else{
                    $hoja1->setCellValue(ExcelHelpers::columnaFila(5, $fila), $rediciones[$d]['monto'] );                
                }
                $hoja1->setCellValue(ExcelHelpers::columnaFila(6, $fila), $rediciones[$d]['tipo_deposito'] );
                $hoja1->setCellValue(ExcelHelpers::columnaFila(7, $fila), ucwords($rediciones[$d]['proceso_carga']) . ' ' . ucwords($rediciones[$d]['proceso']) );//G
                $hoja1->setCellValue(ExcelHelpers::columnaFila(8, $fila), $rediciones[$d]['sucursal'] );
                $hoja1->setCellValue(ExcelHelpers::columnaFila(9, $fila), Carbon::parse($rediciones[$d]['fecha_rendicion'])->format('dmY')  );//formatear
                $hoja1->setCellValue(ExcelHelpers::columnaFila(10, $fila), $rediciones[$d]['codigo_personal'] );
                $hoja1->setCellValue(ExcelHelpers::columnaFila(11, $fila), $rediciones[$d]['sucursal_codigo'] );//id_cliente
                $hoja1->setCellValue(ExcelHelpers::columnaFila(12, $fila), strtoupper($rediciones[$d]['clasificacion']) );
                $hoja1->setCellValue(ExcelHelpers::columnaFila(13, $fila), strtoupper($rediciones[$d]['titulo']) );
                $hoja1->setCellValue(ExcelHelpers::columnaFila(14, $fila), strtoupper($rediciones[$d]['comentario']) );

                if($rediciones[$d]['fecha_cartola'] > $rediciones[$d]['fecha_rendicion'])
                {
                    $hoja1->getStyle(ExcelHelpers::columnaFila(0, $fila).":".ExcelHelpers::columnaFila($columnaFinal, $fila))->applyFromArray($styleCell);
                }

                $trans = NULL;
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
            
            //Aplicar estilos
            $columnaFinal = 14;
            $hoja1->getStyle('A1:'.ExcelHelpers::columnaFila($columnaFinal, 1))->applyFromArray($styleHead);
            $hoja1->getStyle('A1:'.ExcelHelpers::columnaFila($columnaFinal, $fila-1))->applyFromArray($styleAllBordes);
        /* ########################################################################################################################################################### */


        //Transferencias V2
        /* ########################################################################################################################################################### */

            $excel->createSheet(1);
            $hoja11 = $excel->setActiveSheetIndex(1);        
            $hoja11->setTitle("Transferencias V2");

            //Se imprimen los títulos de la nómina
            $hoja11->setCellValue(ExcelHelpers::columnaFila(0, 1), "Id Rendición");//A
            $hoja11->setCellValue(ExcelHelpers::columnaFila(1, 1), "Banco");//A
            $hoja11->setCellValue(ExcelHelpers::columnaFila(2, 1), "Cuenta");//B
            $hoja11->setCellValue(ExcelHelpers::columnaFila(3, 1), "Fecha Cartola");//C
            $hoja11->setCellValue(ExcelHelpers::columnaFila(4, 1), "N° Deposito");//D
            $hoja11->setCellValue(ExcelHelpers::columnaFila(5, 1), "Monto");//E
            $hoja11->setCellValue(ExcelHelpers::columnaFila(6, 1), "Tipo Deposito");//F
            $hoja11->setCellValue(ExcelHelpers::columnaFila(7, 1), "Concatenado");//G
            $hoja11->setCellValue(ExcelHelpers::columnaFila(8, 1), "ID. Cliente");//L
            $hoja11->setCellValue(ExcelHelpers::columnaFila(9, 1), "Rendición");//M
            $hoja11->setCellValue(ExcelHelpers::columnaFila(10, 1), "Estado");//N
            $hoja11->setCellValue(ExcelHelpers::columnaFila(11, 1), "Comentario");//O

            $fila = 1;
            //Se imprime el detalle de la query
            for($d = 0 , $fila = ($fila+1); $d < count($rediciones) ; $d++, $fila++ ) {
                
                $trans = strpos(strtolower($rediciones[$d]['comentario']), 'transbank');

                $hoja11->setCellValue(ExcelHelpers::columnaFila(0, $fila), $rediciones[$d]['id_cliente'] );
                $hoja11->setCellValue(ExcelHelpers::columnaFila(1, $fila), $rediciones[$d]['codigo_banco'] );
                $hoja11->setCellValue(ExcelHelpers::columnaFila(2, $fila), $rediciones[$d]['cta_cte'] );
                $hoja11->setCellValue(ExcelHelpers::columnaFila(3, $fila), Carbon::parse($rediciones[$d]['fecha_cartola'])->format('d-m-Y') );
                $hoja11->setCellValue(ExcelHelpers::columnaFila(4, $fila), substr($rediciones[$d]['nro_deposito'], 0, 18) );
                if($trans > 0){
                    $hoja11->setCellValue(ExcelHelpers::columnaFila(5, $fila), $rediciones[$d]['monto_rendicion'] );
                }else{
                    $hoja11->setCellValue(ExcelHelpers::columnaFila(5, $fila), $rediciones[$d]['monto'] );                
                }
                $hoja11->setCellValue(ExcelHelpers::columnaFila(6, $fila), $rediciones[$d]['tipo_deposito'] );
                $hoja11->setCellValue(ExcelHelpers::columnaFila(7, $fila), ucwords($rediciones[$d]['proceso_carga']) . ',' . ucwords($rediciones[$d]['proceso']) . ',' . ucwords($rediciones[$d]['sucursal']) . ',' . Carbon::parse($rediciones[$d]['fecha_rendicion'])->format('dmY') . ',' . $rediciones[$d]['codigo_personal']  );//G
                $hoja11->setCellValue(ExcelHelpers::columnaFila(8, $fila), $rediciones[$d]['sucursal_codigo'] );//id_cliente
                $hoja11->setCellValue(ExcelHelpers::columnaFila(9, $fila), strtoupper($rediciones[$d]['clasificacion']) );
                $hoja11->setCellValue(ExcelHelpers::columnaFila(10, $fila), strtoupper($rediciones[$d]['titulo']) );
                $hoja11->setCellValue(ExcelHelpers::columnaFila(11, $fila), strtoupper($rediciones[$d]['comentario']) );
                if($rediciones[$d]['fecha_cartola'] > $rediciones[$d]['fecha_rendicion'])
                {
                    $hoja11->getStyle(ExcelHelpers::columnaFila(0, $fila).":".ExcelHelpers::columnaFila($columnaFinal, $fila))->applyFromArray($styleCell);
                }

                $trans = NULL;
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
            
            //Aplicar estilos
            $columnaFinal = 11;
            $hoja11->getStyle('A1:'.ExcelHelpers::columnaFila($columnaFinal, 1))->applyFromArray($styleHead);
            $hoja11->getStyle('A1:'.ExcelHelpers::columnaFila($columnaFinal, $fila-1))->applyFromArray($styleAllBordes);        

        /* ########################################################################################################################################################### */

        //Depósitos
        /* ########################################################################################################################################################### */        
            $excel->createSheet(2);
            $hoja2 = $excel->setActiveSheetIndex(2);
            $hoja2->setTitle("Depósitos");

            //Se imprimen los títulos de la nómina
            $hoja2->setCellValue(ExcelHelpers::columnaFila(0, 1), "Id Rendición");//A
            $hoja2->setCellValue(ExcelHelpers::columnaFila(1, 1), "Banco");//A
            $hoja2->setCellValue(ExcelHelpers::columnaFila(2, 1), "Cuenta");//B
            $hoja2->setCellValue(ExcelHelpers::columnaFila(3, 1), "Fecha Cartola");//C
            $hoja2->setCellValue(ExcelHelpers::columnaFila(4, 1), "N° Deposito");//D
            $hoja2->setCellValue(ExcelHelpers::columnaFila(5, 1), "Monto");//E
            $hoja2->setCellValue(ExcelHelpers::columnaFila(6, 1), "Tipo Deposito");//F
            $hoja2->setCellValue(ExcelHelpers::columnaFila(7, 1), "Canal");//G
            $hoja2->setCellValue(ExcelHelpers::columnaFila(8, 1), "Oficina");//H
            $hoja2->setCellValue(ExcelHelpers::columnaFila(9, 1), "Entrega");//I
            $hoja2->setCellValue(ExcelHelpers::columnaFila(10, 1), "Observación");//K
            $hoja2->setCellValue(ExcelHelpers::columnaFila(11, 1), "ID. Cliente");//L
            $hoja2->setCellValue(ExcelHelpers::columnaFila(12, 1), "Rendición");//M
            $hoja2->setCellValue(ExcelHelpers::columnaFila(13, 1), "Estado");//N
            $hoja2->setCellValue(ExcelHelpers::columnaFila(14, 1), "Comentario");//O

            $fila = 1;
            //Se imprime el detalle de la query
            for($d = 0 , $fila = ($fila+1); $d < count($redicionesDep) ; $d++, $fila++ ) {

                $trans = strpos(strtolower($redicionesDep[$d]['comentario']), 'transbank');

                $hoja2->setCellValue(ExcelHelpers::columnaFila(0, $fila), $redicionesDep[$d]['id_cliente'] );
                $hoja2->setCellValue(ExcelHelpers::columnaFila(1, $fila), $redicionesDep[$d]['codigo_banco'] );
                $hoja2->setCellValue(ExcelHelpers::columnaFila(2, $fila), $redicionesDep[$d]['cta_cte'] );
                $hoja2->setCellValue(ExcelHelpers::columnaFila(3, $fila), Carbon::parse($redicionesDep[$d]['fecha_cartola'])->format('d-m-Y') );
                $hoja2->setCellValue(ExcelHelpers::columnaFila(4, $fila), substr($redicionesDep[$d]['nro_deposito'], 0, 18) );
                
                if($trans > 0){
                    $hoja2->setCellValue(ExcelHelpers::columnaFila(5, $fila), $redicionesDep[$d]['monto_rendicion'] );
                }else{
                    $hoja2->setCellValue(ExcelHelpers::columnaFila(5, $fila), $redicionesDep[$d]['monto'] );                
                }

                $hoja2->setCellValue(ExcelHelpers::columnaFila(6, $fila), $redicionesDep[$d]['tipo_deposito'] );
                $hoja2->setCellValue(ExcelHelpers::columnaFila(7, $fila), ucwords($redicionesDep[$d]['proceso_carga']) . ' ' . ucwords($redicionesDep[$d]['proceso']) );//G
                $hoja2->setCellValue(ExcelHelpers::columnaFila(8, $fila), $redicionesDep[$d]['sucursal'] );
                $hoja2->setCellValue(ExcelHelpers::columnaFila(9, $fila), Carbon::parse($redicionesDep[$d]['fecha_rendicion'])->format('dmY')  );//formatear
                $hoja2->setCellValue(ExcelHelpers::columnaFila(10, $fila), $redicionesDep[$d]['codigo_personal'] );
                $hoja2->setCellValue(ExcelHelpers::columnaFila(11, $fila), $redicionesDep[$d]['sucursal_codigo'] );//id_cliente
                $hoja2->setCellValue(ExcelHelpers::columnaFila(12, $fila), strtoupper($redicionesDep[$d]['clasificacion']) );
                $hoja2->setCellValue(ExcelHelpers::columnaFila(13, $fila), strtoupper($redicionesDep[$d]['titulo']) );
                $hoja2->setCellValue(ExcelHelpers::columnaFila(14, $fila), strtoupper($redicionesDep[$d]['comentario']) );

                if($redicionesDep[$d]['fecha_cartola'] > $redicionesDep[$d]['fecha_rendicion'])
                {
                    $hoja2->getStyle(ExcelHelpers::columnaFila(0, $fila).":".ExcelHelpers::columnaFila($columnaFinal, $fila))->applyFromArray($styleCell);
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
            
            //Aplicar estilos
            $columnaFinal = 14;
            $hoja2->getStyle('A1:'.ExcelHelpers::columnaFila($columnaFinal, 1))->applyFromArray($styleHead);
            $hoja2->getStyle('A1:'.ExcelHelpers::columnaFila($columnaFinal, $fila-1))->applyFromArray($styleAllBordes);
        /* ########################################################################################################################################################### */
        

        //Depósitos V2
        /* ########################################################################################################################################################### */
            $excel->createSheet(3);
            $hoja22 = $excel->setActiveSheetIndex(3);
            $hoja22->setTitle("Depósitos V2");

            //Se imprimen los títulos de la nómina
            $hoja22->setCellValue(ExcelHelpers::columnaFila(0, 1), "Id Rendición");//A
            $hoja22->setCellValue(ExcelHelpers::columnaFila(1, 1), "Banco");//A
            $hoja22->setCellValue(ExcelHelpers::columnaFila(2, 1), "Cuenta");//B
            $hoja22->setCellValue(ExcelHelpers::columnaFila(3, 1), "Fecha Cartola");//C
            $hoja22->setCellValue(ExcelHelpers::columnaFila(4, 1), "N° Deposito");//D
            $hoja22->setCellValue(ExcelHelpers::columnaFila(5, 1), "Monto");//E
            $hoja22->setCellValue(ExcelHelpers::columnaFila(6, 1), "Tipo Deposito");//F
            $hoja22->setCellValue(ExcelHelpers::columnaFila(7, 1), "Concatenado");//G
            $hoja22->setCellValue(ExcelHelpers::columnaFila(8, 1), "ID. Cliente");//L
            $hoja22->setCellValue(ExcelHelpers::columnaFila(9, 1), "Rendición");//M
            $hoja22->setCellValue(ExcelHelpers::columnaFila(10, 1), "Estado");//N
            $hoja22->setCellValue(ExcelHelpers::columnaFila(11, 1), "Comentario");//O

            $fila = 1;
            //Se imprime el detalle de la query
            for($d = 0 , $fila = ($fila+1); $d < count($redicionesDep) ; $d++, $fila++ ) {

                $trans = strpos(strtolower($redicionesDep[$d]['comentario']), 'transbank');

                $hoja22->setCellValue(ExcelHelpers::columnaFila(0, $fila), $redicionesDep[$d]['id_cliente'] );
                $hoja22->setCellValue(ExcelHelpers::columnaFila(1, $fila), $redicionesDep[$d]['codigo_banco'] );
                $hoja22->setCellValue(ExcelHelpers::columnaFila(2, $fila), $redicionesDep[$d]['cta_cte'] );
                $hoja22->setCellValue(ExcelHelpers::columnaFila(3, $fila), Carbon::parse($redicionesDep[$d]['fecha_cartola'])->format('d-m-Y') );
                $hoja22->setCellValue(ExcelHelpers::columnaFila(4, $fila), substr($redicionesDep[$d]['nro_deposito'], 0, 18) );
                if($trans > 0){
                    $hoja22->setCellValue(ExcelHelpers::columnaFila(5, $fila), $redicionesDep[$d]['monto_rendicion'] );
                }else{
                    $hoja22->setCellValue(ExcelHelpers::columnaFila(5, $fila), $redicionesDep[$d]['monto'] );                
                }
                $hoja22->setCellValue(ExcelHelpers::columnaFila(6, $fila), $redicionesDep[$d]['tipo_deposito'] );
                $hoja22->setCellValue(ExcelHelpers::columnaFila(7, $fila), ucwords($redicionesDep[$d]['proceso_carga']) . ',' . ucwords($redicionesDep[$d]['proceso']) .','.$redicionesDep[$d]['sucursal'].','.Carbon::parse($redicionesDep[$d]['fecha_rendicion'])->format('dmY').','. $redicionesDep[$d]['codigo_personal']);//G
                $hoja22->setCellValue(ExcelHelpers::columnaFila(8, $fila), $redicionesDep[$d]['sucursal_codigo'] );//id_cliente
                $hoja22->setCellValue(ExcelHelpers::columnaFila(9, $fila), strtoupper($redicionesDep[$d]['clasificacion']) );
                $hoja22->setCellValue(ExcelHelpers::columnaFila(10, $fila), strtoupper($redicionesDep[$d]['titulo']) );
                $hoja22->setCellValue(ExcelHelpers::columnaFila(11, $fila), strtoupper($redicionesDep[$d]['comentario']) );

                if($redicionesDep[$d]['fecha_cartola'] > $redicionesDep[$d]['fecha_rendicion'])
                {
                    $hoja22->getStyle(ExcelHelpers::columnaFila(0, $fila).":".ExcelHelpers::columnaFila($columnaFinal, $fila))->applyFromArray($styleCell);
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
            
            //Aplicar estilos
            $columnaFinal = 11;
            $hoja22->getStyle('A1:'.ExcelHelpers::columnaFila($columnaFinal, 1))->applyFromArray($styleHead);
            $hoja22->getStyle('A1:'.ExcelHelpers::columnaFila($columnaFinal, $fila-1))->applyFromArray($styleAllBordes);        
        /* ########################################################################################################################################################### */        

        if(count($redicionesExcep) > 0)
        {

            $excel->createSheet(4);
            $hoja3 = $excel->setActiveSheetIndex(4);
            $hoja3->setTitle("Incidencias");

            //Se imprimen los títulos de la nómina
            $hoja3->setCellValue(ExcelHelpers::columnaFila(0, 1), "Id Rendición");//A
            $hoja3->setCellValue(ExcelHelpers::columnaFila(1, 1), "Banco");//A
            $hoja3->setCellValue(ExcelHelpers::columnaFila(2, 1), "Cuenta");//B
            $hoja3->setCellValue(ExcelHelpers::columnaFila(3, 1), "Fecha Cartola");//C
            $hoja3->setCellValue(ExcelHelpers::columnaFila(4, 1), "N° Deposito");//D
            $hoja3->setCellValue(ExcelHelpers::columnaFila(5, 1), "Monto");//E
            $hoja3->setCellValue(ExcelHelpers::columnaFila(6, 1), "Tipo Deposito");//F
            $hoja3->setCellValue(ExcelHelpers::columnaFila(7, 1), "Canal");//G
            $hoja3->setCellValue(ExcelHelpers::columnaFila(8, 1), "Oficina");//H
            $hoja3->setCellValue(ExcelHelpers::columnaFila(9, 1), "Entrega");//I
            $hoja3->setCellValue(ExcelHelpers::columnaFila(10, 1), "Observación");//K
            $hoja3->setCellValue(ExcelHelpers::columnaFila(11, 1), "ID. Cliente");//L
            $hoja3->setCellValue(ExcelHelpers::columnaFila(12, 1), "Rendición");//M
            $hoja3->setCellValue(ExcelHelpers::columnaFila(13, 1), "Estado");//N
            $hoja3->setCellValue(ExcelHelpers::columnaFila(14, 1), "Comentario");//O

            $fila = 1;
            //Se imprime el detalle de la query
            for($d = 0 , $fila = ($fila+1); $d < count($redicionesExcep) ; $d++, $fila++ ) {

                $trans = strpos(strtolower($redicionesExcep[$d]['comentario']), 'transbank');

                $hoja3->setCellValue(ExcelHelpers::columnaFila(0, $fila), $redicionesExcep[$d]['id_cliente'] );
                $hoja3->setCellValue(ExcelHelpers::columnaFila(1, $fila), $redicionesExcep[$d]['codigo_banco'] );
                $hoja3->setCellValue(ExcelHelpers::columnaFila(2, $fila), $redicionesExcep[$d]['cta_cte'] );
                $hoja3->setCellValue(ExcelHelpers::columnaFila(3, $fila), Carbon::parse($redicionesExcep[$d]['fecha_cartola'])->format('d-m-Y') );
                $hoja3->setCellValue(ExcelHelpers::columnaFila(4, $fila), substr($redicionesExcep[$d]['nro_deposito'], 0, 18) );
                
                if($trans > 0){
                    $hoja3->setCellValue(ExcelHelpers::columnaFila(5, $fila), $redicionesExcep[$d]['monto_rendicion'] );
                }else{
                    $hoja3->setCellValue(ExcelHelpers::columnaFila(5, $fila), $redicionesExcep[$d]['monto'] );                
                }

                $hoja3->setCellValue(ExcelHelpers::columnaFila(6, $fila), $redicionesExcep[$d]['tipo_deposito'] );
                $hoja3->setCellValue(ExcelHelpers::columnaFila(7, $fila), ucwords($redicionesExcep[$d]['proceso_carga']) . ' ' . ucwords($redicionesExcep[$d]['proceso']) );//G
                $hoja3->setCellValue(ExcelHelpers::columnaFila(8, $fila), $redicionesExcep[$d]['sucursal'] );
                $hoja3->setCellValue(ExcelHelpers::columnaFila(9, $fila), Carbon::parse($redicionesExcep[$d]['fecha_rendicion'])->format('dmY')  );//formatear
                $hoja3->setCellValue(ExcelHelpers::columnaFila(10, $fila), $redicionesExcep[$d]['codigo_personal'] );
                $hoja3->setCellValue(ExcelHelpers::columnaFila(11, $fila), $redicionesExcep[$d]['sucursal_codigo'] );//id_cliente
                $hoja3->setCellValue(ExcelHelpers::columnaFila(12, $fila), strtoupper($redicionesExcep[$d]['clasificacion']) );
                $hoja3->setCellValue(ExcelHelpers::columnaFila(13, $fila), strtoupper($redicionesExcep[$d]['titulo']) );
                $hoja3->setCellValue(ExcelHelpers::columnaFila(14, $fila), strtoupper($redicionesExcep[$d]['comentario']) );

                if($redicionesExcep[$d]['fecha_cartola'] > $redicionesExcep[$d]['fecha_rendicion'])
                {
                    $hoja3->getStyle(ExcelHelpers::columnaFila(0, $fila).":".ExcelHelpers::columnaFila($columnaFinal, $fila))->applyFromArray($styleCell);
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
            
            //Aplicar estilos
            $hoja3->getStyle('A1:'.ExcelHelpers::columnaFila($columnaFinal, 1))->applyFromArray($styleHead);
            $hoja3->getStyle('A1:'.ExcelHelpers::columnaFila($columnaFinal, $fila-1))->applyFromArray($styleAllBordes);

        }

        $this->descargar($excel, $archivo);

    }

    public function reporteRendicionDomiciliaria(int $idEncabezado)
    {

        $encabezado = RendicionEncabezado::find($idEncabezado);
        $fechaRendicion = Carbon::parse($encabezado->fecha)->format('d-m-Y');
        $proceso = ucwords($encabezado->proceso);
        $archivo = "Recaudación ".$proceso." HDC ".$fechaRendicion.".xlsx";

        $rediciones = Rendicion::leftJoin("estados", "estados.id", "=", "rendiciones.estado_id")
                                ->leftJoin("sucursales", "sucursales.titulo", "=", "rendiciones.sucursal")
                                ->select(
                                    "rendiciones.codigo_banco",
                                    "rendiciones.cta_cte",
                                    "rendiciones.fecha",
                                    "rendiciones.fecha_cartola",
                                    "rendiciones.nro_deposito",
                                    "rendiciones.monto",
                                    "rendiciones.monto_rendicion",
                                    "rendiciones.tipo_deposito",
                                    "rendiciones.observacion",
                                    "rendiciones.codigo_personal",
                                    "rendiciones.id_cliente",
                                    "rendiciones.clasificacion",
                                    "rendiciones.respuesta_1",
                                    "rendiciones.respuesta_2",
                                    "rendiciones.proceso_carga",
                                    "rendiciones.proceso",
                                    "rendiciones.sucursal",
                                    "rendiciones.fecha_rendicion",
                                    "rendiciones.comentario",
                                    "estados.titulo",
                                    "sucursales.codigo as sucursal_codigo",
                                )
                                ->where("rendiciones.rendicion_encabezado_id", "=", $idEncabezado)
                                ->orderBy("rendiciones.sucursal", "ASC")
                                ->orderBy("rendiciones.monto", "ASC")
                                ->get()
                                ->toArray();

        $styleCell = [
            'font' => [ 'bold' => false ],
            'fill' => [ 'fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F0FC73'] ],
        ];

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
        $excel->getProperties()->setCreator("K-LEU SpA")->setLastModifiedBy("K-LEU SpA")
                                                        ->setTitle("Excel Detalle Rendiciones")
                                                        ->setSubject("Rendición ID " . $idEncabezado)
                                                        ->setDescription("Rendición ID " . $idEncabezado);
        
        if(strtolower($proceso) == 'domiciliaria')
        {

            $hoja = $excel->getActiveSheet();
            $hoja->setTitle("Detalle Rendición");

            //Se imprimen los títulos de la nómina
            $hoja->setCellValue(ExcelHelpers::columnaFila(0, 1), "Banco");
            $hoja->setCellValue(ExcelHelpers::columnaFila(1, 1), "Cuenta");
            $hoja->setCellValue(ExcelHelpers::columnaFila(2, 1), "Fecha Cartola");
            $hoja->setCellValue(ExcelHelpers::columnaFila(3, 1), "N° Deposito");
            $hoja->setCellValue(ExcelHelpers::columnaFila(4, 1), "Monto");
            $hoja->setCellValue(ExcelHelpers::columnaFila(5, 1), "Tipo Deposito");
            $hoja->setCellValue(ExcelHelpers::columnaFila(6, 1), "Numero Entrega / CodPersonal");
            $hoja->setCellValue(ExcelHelpers::columnaFila(7, 1), "Observación");
            $hoja->setCellValue(ExcelHelpers::columnaFila(8, 1), "ID. Cliente");
            $hoja->setCellValue(ExcelHelpers::columnaFila(9, 1), "Rendición");
            $hoja->setCellValue(ExcelHelpers::columnaFila(10, 1), "Estado");
            $hoja->setCellValue(ExcelHelpers::columnaFila(11, 1), "Respuesta 1");
            $hoja->setCellValue(ExcelHelpers::columnaFila(12, 1), "Respuesta 2");

            $fila = 1;
            //Se imprime el detalle de la query
            for($d = 0 , $fila = ($fila+1); $d < count($rediciones) ; $d++, $fila++ ) {
                
                $hoja->setCellValue(ExcelHelpers::columnaFila(0, $fila), $rediciones[$d]['codigo_banco'] );
                $hoja->setCellValue(ExcelHelpers::columnaFila(1, $fila), $rediciones[$d]['cta_cte'] );
                $hoja->setCellValue(ExcelHelpers::columnaFila(2, $fila), Carbon::parse($rediciones[$d]['fecha_cartola'])->format('d-m-Y') );
                
                if( !empty($rediciones[$d]['respuesta_2']) )
                {
                    $hoja->setCellValue(ExcelHelpers::columnaFila(3, $fila), $rediciones[$d]['respuesta_1'] );
                    $hoja->getStyle(ExcelHelpers::columnaFila(3, $fila))->applyFromArray($styleCell);
                }else{
                    $hoja->setCellValue(ExcelHelpers::columnaFila(3, $fila), $rediciones[$d]['nro_deposito'] );
                }

                $hoja->setCellValue(ExcelHelpers::columnaFila(4, $fila), $rediciones[$d]['monto_rendicion'] );
                $hoja->setCellValue(ExcelHelpers::columnaFila(5, $fila), $rediciones[$d]['tipo_deposito'] );
                $hoja->setCellValue(ExcelHelpers::columnaFila(6, $fila), $rediciones[$d]['observacion'] );
                $hoja->setCellValue(ExcelHelpers::columnaFila(7, $fila), $rediciones[$d]['codigo_personal'] );
                $hoja->setCellValue(ExcelHelpers::columnaFila(8, $fila), $rediciones[$d]['sucursal_codigo'] );//id_cliente
                $hoja->setCellValue(ExcelHelpers::columnaFila(9, $fila), strtoupper($rediciones[$d]['clasificacion']) );
                $hoja->setCellValue(ExcelHelpers::columnaFila(10, $fila), strtoupper($rediciones[$d]['titulo']) );

                $hoja->setCellValue(ExcelHelpers::columnaFila(11, $fila), $rediciones[$d]['respuesta_1'] );
                if( !empty($rediciones[$d]['respuesta_2']) )
                {
                    $hoja->setCellValue(ExcelHelpers::columnaFila(3, $fila), $rediciones[$d]['nro_deposito'] );
                }else{
                    $hoja->setCellValue(ExcelHelpers::columnaFila(12, $fila), $rediciones[$d]['respuesta_2'] );
                }

            }

            //Definición del ancho de las columnas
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

            //Aplicar estilos
            $hoja->getStyle('A1:'.ExcelHelpers::columnaFila(12, 1))->applyFromArray($styleHead);
            $hoja->getStyle('A1:'.ExcelHelpers::columnaFila(12, $fila-1))->applyFromArray($styleAllBordes);

        }//if($proceso == 'domiciliaria')


        /* CREACIÓN DE LA HOJA 2*/
        if(strtolower($proceso) == 'domiciliaria'){

            $excel->createSheet(1);
            $hoja2 = $excel->setActiveSheetIndex(1);
            $hoja2->setTitle("Resumen Corregido");
        
        }elseif(strtolower($proceso) == 'móvil'){

            $hoja2 = $excel->getActiveSheet();
            $hoja2->setTitle("Resumen Corregido");
        }

        //Se imprimen los títulos de la nómina
        $hoja2->setCellValue(ExcelHelpers::columnaFila(0, 1), "Banco");//A
        $hoja2->setCellValue(ExcelHelpers::columnaFila(1, 1), "Cuenta");//B
        $hoja2->setCellValue(ExcelHelpers::columnaFila(2, 1), "Fecha Cartola");//C
        $hoja2->setCellValue(ExcelHelpers::columnaFila(3, 1), "N° Deposito");//D
        $hoja2->setCellValue(ExcelHelpers::columnaFila(4, 1), "Monto");//E
        $hoja2->setCellValue(ExcelHelpers::columnaFila(5, 1), "Tipo Deposito");//F
        $hoja2->setCellValue(ExcelHelpers::columnaFila(6, 1), "Canal");//G
        $hoja2->setCellValue(ExcelHelpers::columnaFila(7, 1), "Oficina");//H
        $hoja2->setCellValue(ExcelHelpers::columnaFila(8, 1), "Entrega");//I

        if($proceso == 'domiciliaria')
        {

            $hoja2->setCellValue(ExcelHelpers::columnaFila(9, 1), "Numero Entrega / CodPersonal");//J
            $hoja2->setCellValue(ExcelHelpers::columnaFila(10, 1), "Observación");//K
            $hoja2->setCellValue(ExcelHelpers::columnaFila(11, 1), "ID. Cliente");//L
            $hoja2->setCellValue(ExcelHelpers::columnaFila(12, 1), "Rendición");//M
            $hoja2->setCellValue(ExcelHelpers::columnaFila(13, 1), "Estado");//N
            $hoja2->setCellValue(ExcelHelpers::columnaFila(14, 1), "Comentario");//O

        }else{
          
            $hoja2->setCellValue(ExcelHelpers::columnaFila(9, 1), "Observación");//K
            $hoja2->setCellValue(ExcelHelpers::columnaFila(10, 1), "ID. Cliente");//L
            $hoja2->setCellValue(ExcelHelpers::columnaFila(11, 1), "Rendición");//M
            $hoja2->setCellValue(ExcelHelpers::columnaFila(12, 1), "Estado");//N
            $hoja2->setCellValue(ExcelHelpers::columnaFila(13, 1), "Comentario");//O

        }

        $fila = 1;
        //Se imprime el detalle de la query
        for($d = 0 , $fila = ($fila+1); $d < count($rediciones) ; $d++, $fila++ ) {
            
            $hoja2->setCellValue(ExcelHelpers::columnaFila(0, $fila), $rediciones[$d]['codigo_banco'] );
            $hoja2->setCellValue(ExcelHelpers::columnaFila(1, $fila), $rediciones[$d]['cta_cte'] );
            $hoja2->setCellValue(ExcelHelpers::columnaFila(2, $fila), Carbon::parse($rediciones[$d]['fecha_cartola'])->format('d-m-Y') );
            $hoja2->setCellValue(ExcelHelpers::columnaFila(3, $fila), substr($rediciones[$d]['nro_deposito'], 0, 18) );
            $hoja2->setCellValue(ExcelHelpers::columnaFila(4, $fila), $rediciones[$d]['monto_rendicion'] );
            $hoja2->setCellValue(ExcelHelpers::columnaFila(5, $fila), $rediciones[$d]['tipo_deposito'] );
            $hoja2->setCellValue(ExcelHelpers::columnaFila(6, $fila), ucwords($rediciones[$d]['proceso_carga']) . ' ' . ucwords($rediciones[$d]['proceso']) );//G
            $hoja2->setCellValue(ExcelHelpers::columnaFila(7, $fila), $rediciones[$d]['sucursal'] );
            $hoja2->setCellValue(ExcelHelpers::columnaFila(8, $fila), Carbon::parse($rediciones[$d]['fecha_rendicion'])->format('dmY')  );//formatear

            if($proceso == 'domiciliaria')
            {
                $hoja2->setCellValue(ExcelHelpers::columnaFila(9, $fila), $rediciones[$d]['observacion'] );
                $hoja2->setCellValue(ExcelHelpers::columnaFila(10, $fila), $rediciones[$d]['codigo_personal'] );
                $hoja2->setCellValue(ExcelHelpers::columnaFila(11, $fila), $rediciones[$d]['sucursal_codigo'] );//id_cliente
                $hoja2->setCellValue(ExcelHelpers::columnaFila(12, $fila), strtoupper($rediciones[$d]['clasificacion']) );
                $hoja2->setCellValue(ExcelHelpers::columnaFila(13, $fila), strtoupper($rediciones[$d]['titulo']) );
                $hoja2->setCellValue(ExcelHelpers::columnaFila(14, $fila), strtoupper($rediciones[$d]['comentario']) );
            }else{
                $hoja2->setCellValue(ExcelHelpers::columnaFila(9, $fila), $rediciones[$d]['codigo_personal'] );
                $hoja2->setCellValue(ExcelHelpers::columnaFila(10, $fila), $rediciones[$d]['sucursal_codigo'] );//id_cliente
                $hoja2->setCellValue(ExcelHelpers::columnaFila(11, $fila), strtoupper($rediciones[$d]['clasificacion']) );
                $hoja2->setCellValue(ExcelHelpers::columnaFila(12, $fila), strtoupper($rediciones[$d]['titulo']) );
                $hoja2->setCellValue(ExcelHelpers::columnaFila(13, $fila), strtoupper($rediciones[$d]['comentario']) );
            }

            if($rediciones[$d]['fecha_cartola'] > $rediciones[$d]['fecha_rendicion'])
            {
                $hoja2->getStyle(ExcelHelpers::columnaFila(0, $fila).":".ExcelHelpers::columnaFila(14, $fila))->applyFromArray($styleCell);
            }

        }

        //Definición del ancho de las columnas
        if(strtolower($proceso) == 'domiciliaria'){
        
            $excel->setActiveSheetIndex(1)->getColumnDimension('A')->setAutoSize(true);
            $excel->setActiveSheetIndex(1)->getColumnDimension('B')->setAutoSize(true);
            $excel->setActiveSheetIndex(1)->getColumnDimension('C')->setAutoSize(true);
            $excel->setActiveSheetIndex(1)->getColumnDimension('D')->setAutoSize(true);
            $excel->setActiveSheetIndex(1)->getColumnDimension('E')->setAutoSize(true);
            $excel->setActiveSheetIndex(1)->getColumnDimension('F')->setAutoSize(true);
            $excel->setActiveSheetIndex(1)->getColumnDimension('G')->setAutoSize(true);
            $excel->setActiveSheetIndex(1)->getColumnDimension('H')->setAutoSize(true);
            $excel->setActiveSheetIndex(1)->getColumnDimension('I')->setAutoSize(true);
            $excel->setActiveSheetIndex(1)->getColumnDimension('J')->setAutoSize(true);
            $excel->setActiveSheetIndex(1)->getColumnDimension('K')->setAutoSize(true);
            $excel->setActiveSheetIndex(1)->getColumnDimension('L')->setAutoSize(true);
            $excel->setActiveSheetIndex(1)->getColumnDimension('M')->setAutoSize(true);
            $excel->setActiveSheetIndex(1)->getColumnDimension('N')->setAutoSize(true);
            $excel->setActiveSheetIndex(1)->getColumnDimension('O')->setAutoSize(true);
        
        }elseif(strtolower($proceso) == 'móvil'){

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
        
        }

        $columnaFinal = ($proceso == 'domiciliaria') ? 14 : 13;

        //Aplicar estilos
        $hoja2->getStyle('A1:'.ExcelHelpers::columnaFila($columnaFinal, 1))->applyFromArray($styleHead);
        $hoja2->getStyle('A1:'.ExcelHelpers::columnaFila($columnaFinal, $fila-1))->applyFromArray($styleAllBordes);

        $this->descargar($excel, $archivo);

    }

    public function reporteRendicionDinamica(int $idEncabezado)
    {

        $columnasWhere = [];
        $columnasTitulos = [];
        $columnasNombres = [];

        $encabezado = RendicionEncabezado::leftJoin("rendicion_recaudadores", "rendicion_recaudadores.id", "=", "rendicion_encabezados.rendicion_recaudador_id")
                                                    ->where("rendicion_encabezados.id", "=", $idEncabezado)
                                                    ->first();
        
        $fechaRendicion = Carbon::parse($encabezado->fecha)->format('d-m-Y');
        $proceso = ucwords($encabezado->proceso);
        $archivo = "Recaudación ".$proceso."_".$fechaRendicion.".xlsx";

        $columnasDetalles = ColumnaNomina::getColumnasNominasRendicionRecaudadorAll($encabezado->rendicion_recaudador_id, $encabezado->cobro_id, 'rendicion', ['base', 'actualizar'], 'rendiciones');


        foreach($columnasDetalles as $columna)
        {
            $columnasWhere[] = "rendiciones.".$columna->nombre;
            $columnasTitulos[] = $columna->titulo;
            $columnasNombres[] = $columna->nombre;
        }

        $columnasWhere[] = "estados.titulo as estado_titulo";
        $columnasTitulos[] = "Estado";
        $columnasNombres[] = "estado_titulo";

        $rediciones = Rendicion::leftJoin("estados", "estados.id", "=", "rendiciones.estado_id")
                                ->select($columnasWhere)
                                ->where("rendiciones.rendicion_encabezado_id", "=", $idEncabezado)
                                ->orderBy("rendiciones.id", "ASC")
                                ->get()
                                ->toArray();

        //dd($rediciones, $columnasTitulos, $columnasNombres);


        $styleCell = [
            'font' => [ 'bold' => false ],
            'fill' => [ 'fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F0FC73'] ],
        ];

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
        $excel->getProperties()->setCreator("K-LEU SpA")->setLastModifiedBy("K-LEU SpA")
                                                        ->setTitle("Excel Detalle Rendiciones")
                                                        ->setSubject("Rendición ID " . $idEncabezado)
                                                        ->setDescription("Rendición ID " . $idEncabezado);
        
            $hoja = $excel->getActiveSheet();
            $hoja->setTitle("Detalle Rendición");


        $fila = 1;

       //Se imprimen los títulos de la nómina
        foreach($columnasTitulos as $c => $columnaTitulo)
        {
            {
                $hoja->setCellValue(ExcelHelpers::columnaFila($c, $fila), $columnaTitulo);
            }            
        }

        //Se imprime el detalle de la query
        for($d = 0 , $fila = ($fila+1); $d < count($rediciones) ; $d++, $fila++ ) {
            foreach($columnasNombres as $c => $columnasNombre)
            {
                $hoja->setCellValue(ExcelHelpers::columnaFila($c, $fila), $rediciones[$d][$columnasNombre]);
            }
        }
        
        //Definición del ancho de las columnas
        foreach($columnasTitulos as $c => $columnaTitulo)
        {
            {
                $excel->getActiveSheet()->getColumnDimension(ExcelHelpers::columna($c))->setAutoSize(true);
            }
        }

        //Aplicar estilos
        $hoja->getStyle('A1:'.ExcelHelpers::columnaFila(12, 1))->applyFromArray($styleHead);
        $hoja->getStyle('A1:'.ExcelHelpers::columnaFila(12, $fila-1))->applyFromArray($styleAllBordes);
     

        $this->descargar($excel, $archivo);

    }

    public function reporteUserCodigosFiltros(string $mostrando, string $tipoAcceso, int $UserId)
    {
        // SEGURIDAD: {tipoAcceso} llega en la URL y se usa como nombre de columna en el SQL.
        abort_unless(in_array($tipoAcceso, ['rut', 'poliza'], true), 404);

        $archivo = "Códigos_Usuario_".$UserId.".xlsx";

        if($mostrando == 'no config')
        {

            $codigos = Deuda::select("deudas.".$tipoAcceso." as campo")
                            ->where("deudas.cobro_id", "=", 1)
                            ->whereNotExists(function ($query) use ($tipoAcceso) {
                                $query->select(DB::raw(1))->from('user_codigos')->whereColumn(DB::raw(\App\Support\SqlCompat::decimal("user_codigos.codigo", 0)), DB::raw(\App\Support\SqlCompat::decimal("deudas.$tipoAcceso", 0)));
                            })
                            ->groupBy("deudas.".$tipoAcceso)
                            ->get()
                            ->toArray();
        
        }elseif($mostrando == 'config')
        {

            $codigos = UserCodigo::where("user_id", "=", $UserId)->get()->toArray();

        }

        $styleCell = [
            'font' => [ 'bold' => false ],
            'fill' => [ 'fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F0FC73'] ],
        ];

        $styleHead = [
            'font' => [ 'bold' => true ],
            'fill' => [ 'fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '73cafc'] ],
        ];

        $styleAllBordes = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ];

        $excel = new Spreadsheet();
        $excel->getProperties()->setCreator("K-LEU SpA")->setLastModifiedBy("K-LEU SpA")->setTitle("Excel Detalle Rendiciones")
                                ->setSubject("Usuario Id: " . $UserId)->setDescription("Usuario Id: " . $UserId);
        
        $hoja = $excel->getActiveSheet();
        $hoja->setTitle("Detalle");

        //Se imprimen los títulos de la nómina
        $hoja->setCellValue(ExcelHelpers::columnaFila(0, 1), "Código");
        $hoja->setCellValue(ExcelHelpers::columnaFila(1, 1), "User Id");
        $hoja->setCellValue(ExcelHelpers::columnaFila(2, 1), "Tipo");
        $hoja->setCellValue(ExcelHelpers::columnaFila(3, 1), "Estado Id");
        $hoja->setCellValue(ExcelHelpers::columnaFila(4, 1), "Acción");

        $fila = 1;
        //Se imprime el detalle de la query
        for($d = 0 , $fila = ($fila+1); $d < count($codigos) ; $d++, $fila++ ) {
            
            if($mostrando == 'no config')
            {

                $hoja->setCellValue(ExcelHelpers::columnaFila(0, $fila), $codigos[$d]['campo']);
                $hoja->setCellValue(ExcelHelpers::columnaFila(1, $fila), $UserId);
                $hoja->setCellValue(ExcelHelpers::columnaFila(2, $fila), $tipoAcceso);
                $hoja->setCellValue(ExcelHelpers::columnaFila(3, $fila), 1);
                $hoja->setCellValue(ExcelHelpers::columnaFila(4, $fila), 'agregar');

            }elseif($mostrando == 'config'){

                $hoja->setCellValue(ExcelHelpers::columnaFila(0, $fila), $codigos[$d]['codigo']);
                $hoja->setCellValue(ExcelHelpers::columnaFila(1, $fila), $codigos[$d]['user_id']);
                $hoja->setCellValue(ExcelHelpers::columnaFila(2, $fila), $tipoAcceso);
                $hoja->setCellValue(ExcelHelpers::columnaFila(3, $fila), $codigos[$d]['estado_id']);
                $hoja->setCellValue(ExcelHelpers::columnaFila(4, $fila), 'modificar');

            }


        }

        //Definición del ancho de las columnas
        $excel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
        $excel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
        $excel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
        $excel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
        $excel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);

        //Aplicar estilos
        //$hoja->getStyle('A1:'.ExcelHelpers::columnaFila(4, 1))->applyFromArray($styleHead);
        //$hoja->getStyle('A1:'.ExcelHelpers::columnaFila(12, $fila-1))->applyFromArray($styleAllBordes);

        $this->descargar($excel, $archivo);
    }

    public function deudas(Request $request)
    {

        $request = $request->all();
        $cobro_id = $request['cobro_id'];
        $corredor = ( !empty($request['corredor']) ) ? str_replace("-", " ", $request['corredor']) : $request['corredor'];
        $periodo = $request['periodo'];
        $operador = $request['operador'];
        $estados = (!empty($request['estados'])) ? $request['estados'] : NULL;
        $archivo = "DetalleNómina".$cobro_id.".xlsx";

        $columnas = ColumnaNomina::getColunaNominaActivo($cobro_id, "entrada", ['base', 'fijo', 'actualizar', 'autollenado', 'digitacion', 'visualizacion']);

        $totalColumnas = $columnas->count();
        $select = NULL;
        $iSe = 1;

        foreach($columnas as $indice => $columna)
        {
            $matrizValidacion[$indice]['titulo'] = $columna->titulo;
            $matrizValidacion[$indice]['nombre'] = $columna->nombre;
            $matrizValidacion[$indice]['largo'] = $columna->largo;
            
            if($iSe == 1){
                $select .= "".$columna->nombre."";
            }else{
                $select .= " ,".$columna->nombre."";                
            }
            $iSe++;
        }
        $select .= " , sla, sla_estado";  

        $matrizValidacion[$totalColumnas]['titulo'] = 'SLA';
        $matrizValidacion[$totalColumnas]['nombre'] = 'sla';
        $matrizValidacion[$totalColumnas]['largo'] = "0";

        $matrizValidacion[($totalColumnas+1)]['titulo'] = 'Estado SLA';
        $matrizValidacion[($totalColumnas+1)]['nombre'] = 'sla_estado';
        $matrizValidacion[($totalColumnas+1)]['largo'] = "0";

        $detalles = Deuda::select(DB::Raw($select))
                                    ->where("deudas.cobro_id", "=", $cobro_id)
                                    ->when(!empty($periodo), fn ($query) => 
                                        $query->where("deudas.periodo", $operador, $periodo)
                                    )
                                    ->when(!empty($corredor), fn ($query) => 
                                        $query->where("deudas.intermediario", "=", $corredor)
                                    )
                                    ->when(!empty($estados), fn ($query) => 
                                        $query->whereIn("deudas.estado", $estados)
                                    )
                                    ->get()
                                    ->toArray();

        $excel = new Spreadsheet();
        $excel->getProperties()->setCreator("K-LEU SpA")->setLastModifiedBy("K-LEU SpA")->setTitle("Excel detalle de nóminas")
                ->setSubject("Detalle de nómina " . $cobro_id)->setDescription("Detalle de nómina " . $cobro_id);

        $hoja = $excel->getActiveSheet();
        $hoja->setTitle("Detalle");

            $fila = 1;
            //Se imprimen los títulos de la nómina
            for($i = 0; $i < count($matrizValidacion) ; $i++)
            {
                $hoja->setCellValue(ExcelHelpers::columnaFila($i, $fila) , $matrizValidacion[$i]['titulo']);    
            }

            //Se imprime el detalle de la query
            for($d = 0 , $fila = ($fila+1); $d < count($detalles) ; $d++, $fila++ ) {
                
                for($i = 0; $i < count($matrizValidacion) ; $i++)
                {
                    $hoja->setCellValue(ExcelHelpers::columnaFila($i, $fila), ucwords($detalles[$d][$matrizValidacion[$i]['nombre']]));    
                }

            }

            $this->descargar($excel, $archivo);


    }
    
    public function descargar(object $excel, string $archivo)
    {
        # Le pasamos la ruta de guardado
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename='.$archivo);
        header('Cache-Control: max-age=0');
        $writer = IOFactory::createWriter($excel, 'Xlsx');
        $writer->save('php://output');
    }

    static function descargarArchivo(string $rutaArchivo, string $titulo)
    {
        return response()->download($rutaArchivo, $titulo);
    }
    
    public function descargaArchivoMail(int $idArchivo)
    {
    
        $discoId = 1;
        $disco = Disco::find($discoId);
        $disk = Storage::class;
    
        if( $disco->driver == 'sftp'){
    
            $disk = Storage::build([
                'driver' => $disco->driver,
                'host' => $disco->url,
                'username' => $disco->nombre,
                'password' => Crypt::decryptString($disco->clave),
                'port' => $disco->puerto,
                'root' => '',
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

        $archivo = EmailArchivo::find($idArchivo);
        $archivoNombre = $archivo->nombre;
        $rutaDescarga = $archivo->ruta;
        $existe = $disk->exists($rutaDescarga.$archivoNombre);
        
        if(!$existe)
        {
            return $disk->download($rutaDescarga.$archivoNombre, $archivoNombre);
        }

        return redirect()->back()->with('mensaje', 'Archivo no encontrado: ' . $rutaDescarga.$archivoNombre);
    }

    public function generarCartolaDelDia(?string $fecha = NULL, ?int $IdAgenda = NULL)
    {

        if(!empty($IdAgenda))
        {
            AgendaProceso::updateAgenda($IdAgenda, 16, 'Inicia proceso de generación de cartolas.', 'Generación cartola día', 'Cartola día');
        }

        $BancoId = 2;
        $cartolas = Cartola::whereNot("cartolas.banco_id", "=", $BancoId)->get();
        $diaLaboral = Fechas::diasLaboral();
        $contar = 0;

        $mensaje = 'Ha iniciado el proceso de generación de cartolas';
        $email_user1 = "sergioantileo@k-leu.cl";
        $email_user2 = "ramonromero@k-leu.cl";

        $emailProceso = new BrevoComunicacion();
        $emailProceso->setTemplateHTML(1);
        $emailProceso->setContenidoVariable(['{V1}', '{V2}', '{V3}', '{V4}', '{V5}', '{V6}', '{V7}', '{V8}', '{V9}', '{V10}']);
        $emailProceso->setTags(['PROCESOS']);
        $emailProceso->setAsunto('Generación de cartolas diarias');

        $emailProceso->setContenidoValores(['Proceso: ', 'Generación de cartolas diarias', 'Fecha Cartola: ', $diaLaboral, 'Estado: ', $mensaje, 'Fecha: ', date('d-m-Y H:i:s'), 'Cliente: ', env('APP_CLIENTE')]);
        $emailProceso->setTo($email_user1);
        $emailProceso->enviarEmailBrevo();
        $emailProceso->setTo($email_user2);
        $emailProceso->enviarEmailBrevo();

        $fecha_actual = (empty($fecha)) ? date("Y-m-d") : $fecha;

        if($diaLaboral)
        {
            $procesoId = 36;//importar cartolas bancarias
            $nominaId = 1;
            $respuestaDisco = $this->getDisco($procesoId, $nominaId);
            $disk = $respuestaDisco['disk'];
            $rutaDisco = $respuestaDisco['ruta'];

            if(!empty($IdAgenda))
            {
                AgendaProceso::updateAgenda($IdAgenda, 16, 'Inicia iteración de cartolas.', 'Generación cartola día', 'Cartola día');
            }

            foreach($cartolas as $cartola)
            {
                if(empty($fecha))
                {
                    $dia = date("N", strtotime($fecha_actual));
                    $resta = ($dia == 1) ? 3 : 1;
                    $fecha = date("Y-m-d", strtotime($fecha_actual."- $resta days"));
                }else
                {
                    $fecha = $fecha;
                }

                $fechaDir = str_replace("-", "", $fecha);
                $cargo_abono = "A";
                $cta_cte =  $cartola->cta_cte;
                $cartola_id =  $cartola->id;
                $cobro_id =  $cartola->cobro_id;
                $empresa_id =  $cartola->empresa_id;
                $archivo = "Cartola_".$cta_cte."_".$fechaDir.".xlsx";
                $directorio = $rutaDisco.$fechaDir."/";

                if(!empty($IdAgenda))
                {
                    AgendaProceso::updateAgenda($IdAgenda, 16, 'Generando cartola para cuenta: ' .$cta_cte, 'Generación cartola día', 'Cartola día');
                }

                $creditos = Credito::where("creditos.fecha", "=", $fecha)->where("creditos.cargo_abono", "=", $cargo_abono)->where("creditos.cta_cte", "=", $cta_cte)->get();

                if( $creditos->count() > 0 )
                {
                    $excel = new CreditosCartolasExportar($creditos);
                    $rutaGuardar = $directorio.$archivo;
                    Excel::store($excel, $rutaGuardar);

                    $est = $disk->put($directorio.$archivo, Storage::disk('public')->get($directorio.$archivo), 'public');

                    if($est)
                    {
                        Storage::disk('public')->delete($directorio.$archivo);
                    }

                    $datoBitacoraProceso = [
                        'categoria' => 'cartolas diaria',
                        'fecha' => now(),
                        'glosa' => 'Cuenta: ' . $cta_cte . ' Fecha: '. $fecha . ' Registros: '. $creditos->count(),
                        'parametro1' => $cta_cte,
                        'parametro2' => $fecha,
                        'parametro3' => $archivo,
                        'parametro4' => $directorio,
                        'texto' => 'Cuenta: ' . $cta_cte . ' Fecha: '. $fecha . ' Registros: '. $creditos->count(),
                        'modulo' =>'cartolas',
                        'cobro_id' => $cobro_id,
                        'empresa_id' => $empresa_id,
                    ];
        
                    BitacoraProceso::createBitacoraProceso($datoBitacoraProceso);

                    $contar++;
                }

                if(!empty($IdAgenda))
                {
                    AgendaProceso::updateAgenda($IdAgenda, 16, 'Fin generación cartola para cuenta: ' .$cta_cte, 'Generación cartola día', 'Cartola día');
                }
            }
        }

        $mensaje = 'Ha finalizado el proceso de generación de cartola diaria, se generaron '.$contar.' cartolas.';

        $emailProceso->setContenidoValores(['Proceso: ', 'Generación de cartolas diarias', 'Fecha Cartola: ', $diaLaboral, 'Estado: ', $mensaje, 'Fecha: ', date('d-m-Y H:i:s'), 'Cliente: ', env('APP_CLIENTE')]);
        $emailProceso->setTo($email_user1);
        $emailProceso->enviarEmailBrevo();
        $emailProceso->setTo($email_user2);
        $emailProceso->enviarEmailBrevo();

        if(!empty($IdAgenda))
        {
            AgendaProceso::updateAgenda($IdAgenda, 16, 'Fin generación de cartolas', 'Generación cartola día', 'Cartola día');
        }

        if($diaLaboral)
        {
            $this->generarCartolaDelDiaBancoChile($fecha, $IdAgenda);
        }

        return $contar;
    }

    public function generarCartolaDelDiaBancoChile(?string $fecha = NULL, ?int $IdAgenda = NULL)
    {

        if(!empty($IdAgenda))
        {
            AgendaProceso::updateAgenda($IdAgenda, 16, 'Inicia proceso de generación de cartolas del banco de chile.', 'Generación cartola día', 'Cartola día banco chile');
        }

        $mensaje = 'Ha iniciado el proceso.';
        $BancoId = 2;
        $cartolas = Cartola::where("cartolas.banco_id", "=", $BancoId)->get();
        $diaLaboral = Fechas::diasLaboral();
        $contar = 0;

        $email_user1 = "sergioantileo@k-leu.cl";
        $email_user2 = "ramonromero@k-leu.cl";

        $emailProceso = new BrevoComunicacion();
        $emailProceso->setTemplateHTML(1);
        $emailProceso->setContenidoVariable(['{V1}', '{V2}', '{V3}', '{V4}', '{V5}', '{V6}', '{V7}', '{V8}', '{V9}', '{V10}']);
        $emailProceso->setTags(['PROCESOS']);
        $emailProceso->setAsunto('Generación de cartolas diarias Banco Chile');

        $emailProceso->setContenidoValores(['Proceso: ', 'Generación de cartolas diarias Banco Chile', 'Fecha Cartola: ', $diaLaboral, 'Estado: ', $mensaje, 'Fecha: ', date('d-m-Y H:i:s'), 'Cliente: ', env('APP_CLIENTE')]);
        $emailProceso->setTo($email_user1);
        $emailProceso->enviarEmailBrevo();
        $emailProceso->setTo($email_user2);
        $emailProceso->enviarEmailBrevo();

        $fecha_actual = (empty($fecha)) ? date("Y-m-d") : $fecha;

        if($diaLaboral)
        {
            $procesoId = 36;//importar cartolas bancarias
            $nominaId = 1;
            $respuestaDisco = $this->getDisco($procesoId, $nominaId);
            $disk = $respuestaDisco['disk'];
            $rutaDisco = $respuestaDisco['ruta'];

            foreach($cartolas as $cartola)
            {
                if(empty($fecha))
                {
                    $dia = date("N", strtotime($fecha_actual));
                    $resta = ($dia == 1) ? 3 : 1;
                    $fecha = date("Y-m-d", strtotime($fecha_actual."- $resta days"));
                }else
                {
                    $fecha = $fecha;
                }
                $fechaDir = str_replace("-", "", $fecha);
                $cargo_abono = "A";
                $cta_cte =  $cartola->cta_cte;
                $cartola_id =  $cartola->id;
                $cobro_id = $cartola->cobro_id;
                $empresa_id = $cartola->empresa_id;
                $archivo = "Cartola_".$cta_cte."_".$fechaDir.".xlsx";
                $directorio = "cartolas-fecha/".$fechaDir."/";

                if(!empty($IdAgenda))
                {
                    AgendaProceso::updateAgenda($IdAgenda, 16, 'Generando cartola para cuenta: ' .$cta_cte, 'Generación cartola día', 'Cartola día banco chile');
                }

                $creditos = Credito::where("creditos.fecha", "=", $fecha)->where("creditos.cargo_abono", "=", $cargo_abono)->where("creditos.cta_cte", "=", $cta_cte)->get();

                if( $creditos->count() > 0 )
                {
                    $titulo = "FUNDACION DE BENEFICENCIA HOGAR DE CRISTO   (081496800-6) cta:".str_replace("-", "", $cta_cte);

                    $excel = new CreditosCartolasExportarBancoChile($creditos, $titulo);
                    $rutaGuardar = $directorio.$archivo;
                    Excel::store($excel, $rutaGuardar);

                    $est = $disk->put($rutaDisco.$archivo, Storage::disk('public')->get($directorio.$archivo), 'public');

                    if($est)
                    {
                        Storage::disk('public')->delete($directorio.$archivo);
                    }                    

                    $datoBitacoraProceso = [
                        'categoria' => 'cartolas diaria',
                        'fecha' => now(),
                        'glosa' => 'Cuenta: ' . $cta_cte . ' Fecha: '. $fecha . ' Registros: '. $creditos->count(),
                        'parametro1' => $cta_cte,
                        'parametro2' => $fecha,
                        'parametro3' => $archivo,
                        'parametro4' => $directorio,
                        'texto' => 'Cuenta: ' . $cta_cte . ' Fecha: '. $fecha . ' Registros: '. $creditos->count(),
                        'modulo' =>'cartolas',
                        'cobro_id' => $cobro_id,
                        'empresa_id' => $empresa_id,
                    ];
        
                    BitacoraProceso::createBitacoraProceso($datoBitacoraProceso);

                    $contar++;
                }

                if(!empty($IdAgenda))
                {
                    AgendaProceso::updateAgenda($IdAgenda, 16, 'Fin generación cartola para cuenta: ' .$cta_cte, 'Generación cartola día', 'Cartola día banco chile');
                }
            }

        }

        $mensaje = 'Ha finalizado el proceso de generación de cartola diaria, se generaron '.$contar.' cartolas.';

        $emailProceso->setContenidoValores(['Proceso: ', 'Generación de cartolas diarias Banco Chile', 'Fecha Cartola: ', $diaLaboral, 'Estado: ', $mensaje, 'Fecha: ', date('d-m-Y H:i:s'), 'Cliente: ', env('APP_CLIENTE')]);
        $emailProceso->setTo($email_user1);
        $emailProceso->enviarEmailBrevo();
        $emailProceso->setTo($email_user2);
        $emailProceso->enviarEmailBrevo();

        if(!empty($IdAgenda))
        {
            AgendaProceso::updateAgenda($IdAgenda, 7, 'Fin generación de cartolas', 'Generación cartola día', 'Cartola día banco chile');
        }

        return $contar;
    }

    public function reporteInformeDeuda(int $IdAgenda, string|null $MatrizWhere, int|null $limitDescarga, int|null $cobro_id, int|null $informeId, int|null $limitIninio = 0)
    {
        ini_set('memory_limit', '5024M');

        AgendaProceso::updateAgenda($IdAgenda, 16, 'Inicia proceso.');

        $limitCantidad = (empty($limitDescarga)) ? 25000 : $limitDescarga;

        $ufs = [];
        $fechaini = date("Y-m-01");
        $fechaIniUf = date('Y-m-d', strtotime('-4 month', strtotime($fechaini)));
        $ufsSelects = Indicadore::where("codigo", "=", "uf")->where("fecha", ">=", $fechaIniUf)->get();
        $informe = ColumnaInforme::find($informeId);
        $informeHojasExcel = ColumnaInformeHoja::where('columna_informe_id', '=', $informeId)->orderBy("posicion", "asc")->get();
        $TablasAuxiliares = Auxiliar::all();
        $informeTitulo = $informe->titulo;
        $informeTipo = $informe->tipo;
        $informeTituloReporte = $informe->titulo_reporte;
        $metodoEntrega = $informe->metodo_entrega;
        $rutaDisco = $informe->ruta_disco;
        $cobro = Cobro::find($cobro_id);
        $Actual = date("Ymd_His");
        $storage = storage_path("app/public/");
        $archivo = $informeTituloReporte."_".$informeId."_".$Actual.".xlsx";
        $contarHojas = 0;
        $matrizBusqueda = [" ", "  ", "á", "é", "í", "ó", "ú", "ñ", "/", "-"];
        $matrizReemplazo = ["_", "_", "a", "e", "i", "o", "u", "n", "", "_"];
        $MatrizWhere = json_decode($MatrizWhere);

        $MatrizWhere[] = ["deudas.cobro_id", "=", $cobro_id];

        foreach($ufsSelects as $ufSelect)
        {
            $fecha = \Carbon\Carbon::parse($ufSelect->fecha)->format("Y-m-d");
            $ufs[$fecha] = round($ufSelect->valor, 2);
        }

        if( $cobro->importar == 'sftp' )
        {

            $disk = Storage::build([
                'driver' => $cobro->importar,
                'host' => $cobro->disco_url,
                'username' => $cobro->disco_nombre,
                'password' => $cobro->disco_clave,
                'port' => 22,
                'root' => '',//$rutaS3
                'timeout' => 30,
            ]);

        }elseif( $cobro->importar == 's3' )
        {

            $disk = Storage::build([
                'driver' => $cobro->importar,
                'key' => $cobro->disco_key,
                'secret' => $cobro->disco_clave,
                'region' => $cobro->disco_region,
                'bucket' => $cobro->disco_nombre,
                'url' => $cobro->disco_url
            ]);

        }

        $matrizTablaAuxiliar = [];

        foreach($TablasAuxiliares as $t => $TablaAuxiliare)
        {
            $KeyAux = strtoupper($TablaAuxiliare->key);
            $matrizTablaAuxiliar[$KeyAux]['valor_1'] = $TablaAuxiliare->valor_1;
            $matrizTablaAuxiliar[$KeyAux]['valor_2'] = $TablaAuxiliare->valor_2;
            $matrizTablaAuxiliar[$KeyAux]['valor_3'] = $TablaAuxiliare->valor_3;
            $matrizTablaAuxiliar[$KeyAux]['valor_4'] = $TablaAuxiliare->valor_4;
        }

        try{

            $detalle = Deuda::select("deudas.poliza")
                                    ->where("deudas.cobro_id", "=", $cobro_id)
                                    ->where($MatrizWhere)
                                    ->first();

            $poliza = (empty($detalle->poliza)) ? NULL : $detalle->poliza;

            $excel = new Spreadsheet();
            $excel->getProperties()->setCreator("K-LEU SpA")->setLastModifiedBy("K-LEU SpA")->setTitle($informeTitulo)->setSubject($informeTitulo)->setDescription($informeTitulo);

            foreach($informeHojasExcel as $key => $HojasExcel)
            {
                $HojaTitulo = $HojasExcel->titulo;
                $HojaFilaInicio = $HojasExcel->fila_inicio;
                $HojaUnion = $HojasExcel->union;
                $HojaUnionVariables = $HojasExcel->union_variables;
                $HojaMatrizCeldasRellenos = (!empty($HojasExcel->relleno_celda)) ? json_decode($HojasExcel->relleno_celda) : NULL;

                AgendaProceso::updateAgenda($IdAgenda, 16, 'Construyendo hoja: ' . $HojaTitulo);

                $columnas = ColumnaNomina::getColunaReporteActivo($cobro_id, $informeId, "reporte", $informeTipo, $HojaTitulo, ['base', 'fijo', 'actualizar', 'autollenado', 'digitacion', 'visualizacion', 'tabla-auxiliar']);
                $totalColumnas = $columnas->count();
                
                if($totalColumnas > 0)
                {

                    if($key == 0)
                    {

                        $hoja = $excel->getActiveSheet();
                    
                    }elseif($key > 0)
                    {
                    
                        $excel->createSheet($key);
                        $hoja = $excel->setActiveSheetIndex($key);
                    
                    }
                    $hoja->setTitle(ucwords($HojaTitulo));

                    $select = NULL;
                    $iSe = 1;

                    $matrizValidacion = [];

                    foreach($columnas as $indice => $columna)
                    {
                        
                        if($columna->origen == 'fijo')
                        {
                            $nombre = str_replace($matrizBusqueda, $matrizReemplazo, $columna->titulo);
                        }elseif($columna->origen == 'tabla-auxiliar')
                        {
                            $nombre = str_replace($matrizBusqueda, $matrizReemplazo, $columna->titulo);                            
                        }else{
                            $nombre = $columna->nombre;
                        }

                        $matrizValidacion[$indice]['titulo'] = trim($columna->titulo);
                        $matrizValidacion[$indice]['nombre'] = trim($nombre);
                        $matrizValidacion[$indice]['largo'] = trim($columna->largo);

                        if($columna->origen == 'tabla-auxiliar')
                        {
                            $matrizValidacion[$indice]['formateo_salida'] = 'Tabla-Auxiliar';
                        }else
                        {
                            $matrizValidacion[$indice]['formateo_salida'] = trim($columna->formateo_salida);
                        }

                        $matrizValidacion[$indice]['formato'] = trim($columna->formato);
                        $matrizValidacion[$indice]['origen'] = trim($columna->origen);
                        $matrizValidacion[$indice]['valor_fijo'] = trim($columna->valor_fijo);
                        $matrizValidacion[$indice]['auxiliar_nombre'] = trim($columna->auxiliar_nombre);
                        $matrizValidacion[$indice]['auxiliar_campo'] = trim($columna->auxiliar_campo);
                        $matrizValidacion[$indice]['valor_matriz'] = trim($columna->valor_matriz);
                        $matrizValidacion[$indice]['ancho_dato'] = trim((string) $columna->ancho_dato);

                        if($iSe == 1)
                        {
                            if($columna->origen == 'fijo' || $columna->origen == 'tabla-auxiliar')
                            {
                                if(empty($columna->valor_fijo))
                                {
                                    if(empty($columna->valor_fijo) || (strtolower($columna->valor_fijo) == 'null' || (strtolower($columna->valor_fijo) == 'nulo')))
                                    {
                                        $select .= "'' as " . $nombre;
                                    }else{
                                        $select .= "'".$columna->valor_fijo."' as " . $nombre . "";
                                    }
                                }else{
                                    $select .= "'".$columna->valor_fijo."' as " . $nombre . "";
                                }
                                if($columna->auxiliar_nombre)
                                {
                                    $select .= "" . $columna->auxiliar_nombre . "";
                                }

                            }else
                            {
                                $select .= "".$columna->nombre."";
                            }
                        }else
                        {
                            if($columna->origen == 'fijo' || $columna->origen == 'tabla-auxiliar')
                            {
                                if(empty($columna->valor_fijo))
                                {
                                    if(empty($columna->valor_fijo) || (strtolower($columna->valor_fijo) == 'null' || (strtolower($columna->valor_fijo) == 'nulo')))
                                    {
                                        $select .= ",'' as " . $nombre;
                                    }else{
                                        $select .= ",'".$columna->valor_fijo."' as " . $nombre . "";
                                    }
                                }else{
                                    $select .= ",'".$columna->valor_fijo."' as " . $nombre . "";
                                }
                                //$select .= ", '".$columna->valor_fijo."' as " . $nombre . "";
                            }else
                            {
                                $select .= ", ".$columna->nombre."";
                            }
                            if($columna->auxiliar_nombre)
                            {
                                $select .= ", " . $columna->auxiliar_nombre . "";
                            }
                        }

                        if($columna->nombre == 'rut')
                        {
                            $select .= " , dv";
                        }elseif($columna->nombre == 'rut_2')
                        {
                            $select .= " , dv_2";
                        }elseif($columna->nombre == 'rut_3')
                        {
                            $select .= " , dv_3";                
                        }

                        $iSe++;
                    }

                    if(!empty($HojaMatrizCeldasRellenos))
                    {
                        foreach($HojaMatrizCeldasRellenos as $celdaRelleno)
                        {
                            $celdaKey = $celdaRelleno->celda;
                            $valorCelda = $celdaRelleno->valor;
                            if(!empty($celdaKey))
                            {
                                $hoja->setCellValue($celdaKey , $valorCelda);                                
                            }
                        }
                    }

                    $fila = $HojaFilaInicio;
                    //Se imprimen los títulos de la nómina
                    for($i = 0; $i < count($matrizValidacion) ; $i++)
                    {
                        $hoja->setCellValue(ExcelHelpers::columnaFila($i, $fila) , $matrizValidacion[$i]['titulo']);    
                    }

                    $autoIncrement = 1;
                    $detalles = [];


                    if($HojaUnion == 0)
                    {
                        $detalles = Deuda::select(DB::Raw($select), 'deudas.id', 'deudas.rut')
                                                ->where("deudas.cobro_id", "=", $cobro_id)
                                                ->where($MatrizWhere)
                                                ->offset($limitIninio)
                                                ->limit($limitCantidad)
                                                ->get()
                                                ->toArray();
                    }elseif($HojaUnion == 1)
                    {

                        if(str_contains($select, 'capital') == false)
                        {
                            $select .= ", poliza_grupos.capital";
                        }

                        $gruposPoliza = PolizaGrupo::where("poliza_grupos.codigo", "=", $poliza)->count();

                        $limitIninio = $limitIninio * (int) $gruposPoliza;
                        $limitCantidad = $limitCantidad * (int) $gruposPoliza;

                        $detalles = Deuda::select(DB::Raw($select), 'deudas.id', 'deudas.rut', 'poliza_grupos.prorrateo_matriz', 'poliza_grupos.codigo', 'poliza_grupos.prima', 'poliza_grupos.capital_tope')
                                                ->leftJoin('polizas', 'polizas.codigo', '=', 'deudas.poliza')
                                                ->rightJoin('poliza_grupos', 'poliza_grupos.poliza_id', '=', 'polizas.id')
                                                ->where("deudas.cobro_id", "=", $cobro_id)
                                                ->where($MatrizWhere)
                                                ->orderBy("deudas.id", "asc")
                                                ->offset($limitIninio)
                                                ->limit($limitCantidad)
                                                ->get()
                                                ->toArray();
                    }

                    //Se imprime el detalle de la query
                    for($d = 0 , $fila = ($fila+1); $d < count($detalles) ; $d++, $fila++ )
                    {
                        for($i = 0; $i < count($matrizValidacion) ; $i++)
                        {
                            $Titulo = $matrizValidacion[$i]['titulo'];
                            $Nombre = $matrizValidacion[$i]['nombre'];
                            $FormateoSalida = $matrizValidacion[$i]['formateo_salida'];
                            $FormatoSalida = $matrizValidacion[$i]['formato'];
                            $AuxiliarNombre = $matrizValidacion[$i]['auxiliar_nombre'];
                            $AuxiliarCampo = $matrizValidacion[$i]['auxiliar_campo'];
                            $ValorFijo = $matrizValidacion[$i]['valor_fijo'];
                            $ValorMatriz = $matrizValidacion[$i]['valor_matriz'];
                            $AnchoDato = $matrizValidacion[$i]['ancho_dato'];

                            if(array_key_exists($Nombre, $detalles[$d]) == 1)
                            {

                                $valor = $detalles[$d][$Nombre];

                                if($Nombre == 'rut')
                                {
                                    $dvNom = 'dv';
                                }elseif($Nombre == 'rut_2')
                                {
                                    $dvNom = 'dv_2';
                                }elseif($Nombre == 'rut_3')
                                {
                                    $dvNom = 'dv_3';
                                }
                            
                                if(strtolower($valor) == "null" || strtolower($valor) == "nulo")
                                {

                                    $valor = "";
                                    $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');

                                }elseif(empty($valor))
                                {

                                    if(!empty($ValorFijo))
                                    {
                                        $valor = $ValorFijo;
                                    }else{
                                        $valor = "";
                                    }

                                    $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');

                                }elseif($FormateoSalida == '9999999-0')
                                {

                                    $valor = $detalles[$d][$Nombre] . '-' . ucwords($detalles[$d][$dvNom]);
                                    $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');

                                }elseif($FormateoSalida == '99999990')
                                {

                                    $valor = $detalles[$d][$Nombre] . ucwords($detalles[$d][$dvNom]);
                                    $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');

                                }elseif($FormateoSalida == 'Mayúscula')
                                {

                                    $valor = strtoupper($detalles[$d][$Nombre]);
                                    $valor = (!empty($AnchoDato) && is_numeric($AnchoDato)) ? mb_substr($valor, 0, $AnchoDato) : $valor;
                                    $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');

                                }elseif($FormateoSalida == 'Minúscula')
                                {

                                    $valor = strtolower($detalles[$d][$Nombre]);
                                    $valor = (!empty($AnchoDato) && is_numeric($AnchoDato)) ? mb_substr($valor, 0, $AnchoDato) : $valor;
                                    $hoja->setCellValue(ExcelHelpers::columnaFila($i, $fila), $valor);

                                }elseif($FormateoSalida == 'Primera-Mayúscula')
                                {

                                    $valor = ucfirst($detalles[$d][$Nombre]);
                                    $valor = (!empty($AnchoDato) && is_numeric($AnchoDato)) ? mb_substr($valor, 0, $AnchoDato) : $valor;
                                    $hoja->setCellValue(ExcelHelpers::columnaFila($i, $fila), $valor);

                                }elseif($FormateoSalida == 'Primeras-Mayúsculas')
                                {

                                    $valor = ucwords($detalles[$d][$Nombre]);
                                    $valor = (!empty($AnchoDato) && is_numeric($AnchoDato)) ? mb_substr($valor, 0, $AnchoDato) : $valor;
                                    $hoja->setCellValue(ExcelHelpers::columnaFila($i, $fila), $valor);


                                }elseif($FormateoSalida == 'DDMMAAAA' || $FormateoSalida == 'AAAAMMDD' || $FormateoSalida == 'AAAA-MM-DD' || $FormateoSalida == 'AAAA/MM/DD' || $FormateoSalida == 'DD-MM-AAAA' || $FormateoSalida == 'DD/MM/AAAA')
                                {

                                    $valor = FormateoSalidaClass::fecha($detalles[$d][$Nombre], $FormateoSalida, $ValorFijo, $FormatoSalida);

                                    if($FormatoSalida == 'texto')
                                    {
                                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');
                                    }else
                                    {
                                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 'd');
                                        $hoja->getStyle(ExcelHelpers::columnaFila($i, $fila))->getNumberFormat()->setFormatCode('dd-mm-yyyy');                                
                                    }

                                }elseif($FormateoSalida == 'AutoIncremento')
                                {

                                    $valor = $autoIncrement;
                                    $hoja->setCellValue(ExcelHelpers::columnaFila($i, $fila), $valor);

                                }elseif($FormateoSalida == '99.999.999')
                                {

                                    $valor = number_format($detalles[$d][$Nombre], 0, ',', '.');
                                    $hoja->setCellValue(ExcelHelpers::columnaFila($i, $fila), $valor);
                                
                                }elseif($FormateoSalida == '9999999999')
                                {

                                    $valor = $detalles[$d][$Nombre];
                                    $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 'n');
                                    $hoja->getStyle(ExcelHelpers::columnaFila($i, $fila))->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER);
                                    
                                }elseif($FormateoSalida == '99,999,999')
                                {

                                    $valor = number_format($detalles[$d][$Nombre], 0, '.', ',');
                                    $hoja->setCellValue(ExcelHelpers::columnaFila($i, $fila), $valor);

                                }elseif($FormateoSalida == 'Decimal')
                                {
                                    $capitalTope = (isset($detalles[$d]["capital_tope"])) ? $detalles[$d]["capital_tope"] : 0;

                                    if(!empty($ValorMatriz))
                                    {
                                        $arrayPolizas = [];
                                        $codigo = $detalles[$d]['codigo'];
                                        $matrizPolizas = explode(":", $ValorMatriz);

                                        foreach($matrizPolizas as $matrizPoliza)
                                        {
                                            $pol = explode("=", $matrizPoliza);
                                            $arrayPolizas[$pol[0]] = $pol[1];
                                        }

                                        if(array_key_exists($codigo, $arrayPolizas) == 1)
                                        {
                                            if($arrayPolizas[$codigo] == 'fijo' || $arrayPolizas[$codigo] == 'fija')
                                            {
                                                $decimal = (empty($ValorFijo)) ? 2 : (int)$ValorFijo;
                                                $valor = number_format($detalles[$d]['prima'], $decimal, '.', '');
                                            }else
                                            {
                                                $decimal = (empty($ValorFijo)) ? 2 : (int)$ValorFijo;
                                                $valor = number_format($detalles[$d][$Nombre], $decimal, '.', '');

                                            }

                                        }else
                                        {
                                            $decimal = (empty($ValorFijo)) ? 2 : (int)$ValorFijo;
                                            $valor = number_format($detalles[$d][$Nombre], $decimal, '.', '');
                                        }

                                        $valor = ($valor > $capitalTope) ? $capitalTope : $valor;
                                            
                                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');

                                    }else
                                    {

                                        if( $capitalTope > 0 )
                                        {
                                            $decimal = (empty($ValorFijo)) ? 2 : (int)$ValorFijo;
                                            $valor = $detalles[$d][$Nombre];
                                            $valor = ($valor > $capitalTope) ? $capitalTope : $valor;
                                            $valor = number_format($valor, $decimal, '.', '');
                                            $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');                                            
                                        }else
                                        {
                                            $decimal = (empty($ValorFijo)) ? 2 : (int)$ValorFijo;
                                            $valor = $detalles[$d][$Nombre];
                                            $valor = number_format($valor, $decimal, '.', '');
                                            $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');
                                        }

                                    }
    
                                }elseif($FormateoSalida == 'ConvertirUF')
                                {

                                    if(($ValorFijo*1) > 0)
                                    {
                                        $fecha = date("Y-m-".$ValorFijo);
                                    
                                    }elseif(($ValorFijo*1) < 0)
                                    {
                                        $fecha = date("Y-m-".abs($ValorFijo));
                                        $fecha = date('Y-m-d', strtotime('-1 month', strtotime($fecha)));

                                    }

                                    $valorUF = (double)$ufs[$fecha];
                                    $valorActual = $detalles[$d][$Nombre];
                                    $valorFinal = number_format($valorActual / $valorUF, 4, '.', ',');
                                    $valor = $valorFinal;
                                    $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');

                                }elseif($FormateoSalida == 'Campo-Calculado')
                                {

                                    $valor = $detalles[$d][$Nombre];
                                    $hoja->setCellValue(ExcelHelpers::columnaFila($i, $fila), $valor);                                
                                
                                }elseif($FormateoSalida == 'Tabla-Auxiliar')
                                {

                                    $KeyAuxVal = strtoupper($detalles[$d][$AuxiliarNombre]);
                                    if(!empty($KeyAuxVal))
                                    {
                                        if(array_key_exists($KeyAuxVal, $matrizTablaAuxiliar) == 1)
                                        {
                                            $valor = $matrizTablaAuxiliar[$KeyAuxVal][$AuxiliarCampo];
                                        }else{
                                            $valor = 'No existe Key';
                                        }

                                    }else{
                                        $valor = 'No existe Key Auxiliar'; 
                                    }

                                    //Log::info($detalles[$d]['id']. ' : ' . $detalles[$d]['rut']. ' => ' .$Titulo . ' => ' . $valor);

                                    $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');

                                }elseif($FormateoSalida == 'MatrizRangoValores')
                                {

                                    $decimal = (empty($ValorFijo)) ? 2 : (int)$ValorFijo;
                                    $prorrateoMatriz = (!empty($detalles[$d]['prorrateo_matriz'])) ? explode(":", $detalles[$d]['prorrateo_matriz']) : NULL;
                                    $arrayRangos = (!empty($ValorMatriz)) ? explode(":", $ValorMatriz) : NULL;
                                    $keyRango = NULL;
                                    $valorPrima = number_format($detalles[$d][$Nombre], $decimal, '.', '');

                                    foreach($arrayRangos as $z => $value)
                                    {
                                        $keyRango = NULL;
                                        $anterior = ($z == 0) ? 0 : $arrayRangos[$z-1];
                                        $actual = $value;
                                        if(($valorPrima > $anterior) && ($valorPrima <= $actual))
                                        {
                                            $keyRango = $z;
                                            break;
                                        }
                                    }
        
                                    if($keyRango != '')
                                    {
                                        $valor = number_format($prorrateoMatriz[$keyRango], $decimal, '.', '');
                                    }else
                                    {
                                        $valor = number_format($prorrateoMatriz[0], $decimal, '.', '');
                                    }

                                    $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');
                                    unset($decimal, $prorrateoMatriz, $arrayRangos, $valorPrima, $keyRango);

                                }elseif($FormateoSalida == 'EvaluaCampoNulo')
                                {

                                    $valor = 'sin información';
                                    $decimal = (empty($ValorFijo)) ? 2 : (int)$ValorFijo;
                                    $campos = explode(":", $ValorMatriz);
                                    $campoCobertura = $ValorMatriz;//capital
                                    
                                    if(array_key_exists($Nombre, $detalles[$d]) && array_key_exists($campoCobertura, $detalles[$d]))
                                    {
                                        
                                        if(empty($detalles[$d][$campoCobertura]))
                                        {
                                        
                                            $valor = number_format($detalles[$d][$Nombre], $decimal, '.', '');//decimal_7

                                        }elseif(!empty($detalles[$d][$campoCobertura]))
                                        {
                                            
                                            $valor = number_format($detalles[$d][$campoCobertura], $decimal, '.', '');//capital
                                        
                                        }else
                                        {
                                            $valor = '';
                                        }

                                    }elseif(!array_key_exists($Nombre, $detalles[$d]))
                                    {
                                    
                                        $valor = "No existe el campo " . $Nombre;
                                    
                                    }elseif(!array_key_exists($campoCobertura, $detalles[$d]))
                                    {
                                        
                                        $valor = "No existe el campo " . $campoCobertura;

                                    }
                                    
                                    $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');

                                }elseif($FormateoSalida == 'Concatenar')
                                {
                                    $matrizSeparadores = ["espacio" => " ", "coma" => ",", "coma-espacio" => ", ", "ninguno" => ""];
                                    $matrizIndices = [];
                                    list($_indices, $_stringSeparador) = explode(":", $ValorMatriz);
                                    $matrizIndices = explode(",", $_indices);

                                    $separador = $matrizSeparadores[$_stringSeparador];
                                    $valor = NULL;

                                    foreach($matrizIndices as $k => $_indice)
                                    {
                                        $indiceFinal = (string)$_indice;
                                        if(array_key_exists($indiceFinal, $detalles[$d]))
                                        {
                                            $valor .= ($k == 0) ? "" : $separador;
                                            $valor .= trim($detalles[$d][$indiceFinal]);
                                        }
                                    }
       
                                    Log::info("Concatenar: " . $ValorMatriz);
                                    Log::info($matrizIndices);

                                    $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');
                                    unset($matrizSeparadores, $matrizIndices, $separador, $ValorMatriz);

                                }else
                                {

                                    if(array_key_exists($Nombre, $detalles[$d]) == 1)
                                    {
                                        $valor = $detalles[$d][$Nombre];
                                    }
                                    if(strtolower($valor) == "null" || strtolower($valor) == "nulo" || empty($valor))
                                    {
                                        $hoja->setCellValue(ExcelHelpers::columnaFila($i, $fila), "");
                                    }else{
                                        
                                        $valor = (!empty($AnchoDato) && is_numeric($AnchoDato)) ? mb_substr($valor, 0, $AnchoDato) : $valor;
                                        $hoja->setCellValue(ExcelHelpers::columnaFila($i, $fila), $valor);
                                    }

                                }
                            }
                        }
                        $autoIncrement++;
                    }
                    
                    //Genero el ancho de las columnas de la hoja
                    for($i = 0; $i < count($matrizValidacion) ; $i++)
                    {
                        $Letra = Texto::letra($i);
                        $excel->getActiveSheet()->getColumnDimension($Letra)->setAutoSize(true);
                    }

                    $contarHojas++;
                }
            }

            if($metodoEntrega == 'guardar')
            {
                
                AgendaProceso::updateAgenda($IdAgenda, 16, 'Escribiendo archivo excel: ' . $archivo);

                $writer = IOFactory::createWriter($excel, 'Xlsx');
                $rutaGuardado = $storage.$archivo;
                $writer->save($rutaGuardado);
                $disk->put($rutaDisco.$archivo, Storage::disk('public')->get($archivo));
                unlink($rutaGuardado);
                
                $msj  = 'Proceso finalizado con éxito, se procesaron '.$contarHojas.' hoja(s).';
                $msj .= "<br /><br />";
                $msj .= "<p><a class='btn btn-success-light' href='".route('descargas.storage',['idNomina='.$cobro_id, 'archivo='.$archivo, 'ruta='.$rutaDisco])."' target='_blank'>Descargar: ".$archivo."</a></p>";
                AgendaProceso::updateAgenda($IdAgenda, 7, $msj);
                
            }elseif($metodoEntrega == 'descarga')
            {
                $this->descargar($excel, $archivo);
            }

        }catch(Exception $e)
        {

            $msj = 'Error: ' . $e->getMessage(). '<br> Line: '.$e->getLine(). '<br> Archivo: '.$e->getFile();
            AgendaProceso::updateAgenda($IdAgenda, 17, $msj);

        }
    }
    
    public function reporteInformeDeudaTxt(int $IdAgenda, string|null $MatrizWhere, int|null $limitDescarga, int|null $cobro_id, int|null $informeId, int|null $limitIninio = 0)
    {
        ini_set('memory_limit', '5024M');

        AgendaProceso::updateAgenda($IdAgenda, 16, 'Inicia proceso.');

        $limitCantidad = (empty($limitDescarga)) ? 25000 : $limitDescarga;

        $ufs = [];
        $fechaini = date("Y-m-01");
        $fechaIniUf = date('Y-m-d', strtotime('-4 month', strtotime($fechaini)));
        $ufsSelects = Indicadore::where("codigo", "=", "uf")->where("fecha", ">=", $fechaIniUf)->get();
        $informe = ColumnaInforme::find($informeId);

        $salidaFormato = $informe->formato;
        $salidaSeparador = (empty($informe->separador)) ? '' : $informe->separador;

        $informeHojasExcel = ColumnaInformeHoja::where('columna_informe_id', '=', $informeId)->orderBy("posicion", "asc")->get();
        $TablasAuxiliares = Auxiliar::all();
        $informeTitulo = $informe->titulo;
        $informeTipo = $informe->tipo;
        $informeTituloReporte = $informe->titulo_reporte;
        $metodoEntrega = $informe->metodo_entrega;
        $rutaDisco = $informe->ruta_disco;
        $cobro = Cobro::find($cobro_id);
        $Actual = date("Ymd_His");
        $storage = storage_path("app/public/");
        //$archivo = $informeTituloReporte."_".$informeId."_".$Actual.".txt";
        $contarHojas = 0;
        $matrizBusqueda = [" ", "  ", "á", "é", "í", "ó", "ú", "ñ", "/", "-"];
        $matrizReemplazo = ["_", "_", "a", "e", "i", "o", "u", "n", "", "_"];
        $MatrizWhere = json_decode($MatrizWhere);

        $MatrizWhere[] = ["deudas.cobro_id", "=", $cobro_id];

        foreach($ufsSelects as $ufSelect)
        {
            $fecha = \Carbon\Carbon::parse($ufSelect->fecha)->format("Y-m-d");
            $ufs[$fecha] = round($ufSelect->valor, 2);
        }

        if( $cobro->importar == 'sftp' )
        {

            $disk = Storage::build([
                'driver' => $cobro->importar,
                'host' => $cobro->disco_url,
                'username' => $cobro->disco_nombre,
                'password' => $cobro->disco_clave,
                'port' => 22,
                'root' => '',//$rutaS3
                'timeout' => 30,
            ]);

        }elseif( $cobro->importar == 's3' )
        {

            $disk = Storage::build([
                'driver' => $cobro->importar,
                'key' => $cobro->disco_key,
                'secret' => $cobro->disco_clave,
                'region' => $cobro->disco_region,
                'bucket' => $cobro->disco_nombre,
                'url' => $cobro->disco_url
            ]);

        }

        $matrizTablaAuxiliar = [];

        foreach($TablasAuxiliares as $t => $TablaAuxiliare)
        {
            $KeyAux = strtoupper($TablaAuxiliare->key);
            $matrizTablaAuxiliar[$KeyAux]['valor_1'] = $TablaAuxiliare->valor_1;
            $matrizTablaAuxiliar[$KeyAux]['valor_2'] = $TablaAuxiliare->valor_2;
            $matrizTablaAuxiliar[$KeyAux]['valor_3'] = $TablaAuxiliare->valor_3;
            $matrizTablaAuxiliar[$KeyAux]['valor_4'] = $TablaAuxiliare->valor_4;
        }

        try{

            $detalle = Deuda::select("deudas.poliza")
                                    ->where("deudas.cobro_id", "=", $cobro_id)
                                    ->where($MatrizWhere)
                                    ->first();

            $poliza = (empty($detalle->poliza)) ? NULL : $detalle->poliza;

            foreach($informeHojasExcel as $key => $HojasExcel)
            {
                
                $contenidoSave = NULL;

                $HojaTitulo = $HojasExcel->titulo;
                $HojaFilaInicio = $HojasExcel->fila_inicio;
                $HojaUnion = $HojasExcel->union;
                $HojaUnionVariables = $HojasExcel->union_variables;
                $HojaMatrizCeldasRellenos = (!empty($HojasExcel->relleno_celda)) ? json_decode($HojasExcel->relleno_celda) : NULL;
                
                $archivo = $informeTituloReporte."_".$informeId."_".$Actual.".txt";

                AgendaProceso::updateAgenda($IdAgenda, 16, 'Construyendo hoja: ' . $HojaTitulo);

                $columnas = ColumnaNomina::getColunaReporteActivo($cobro_id, $informeId, "reporte", $informeTipo, $HojaTitulo, ['base', 'fijo', 'actualizar', 'autollenado', 'digitacion', 'visualizacion', 'tabla-auxiliar']);
                $totalColumnas = $columnas->count();
                
                if($totalColumnas > 0)
                {

                    $select = NULL;
                    $iSe = 1;

                    $matrizValidacion = [];

                    foreach($columnas as $indice => $columna)
                    {
                        
                        if($columna->origen == 'fijo')
                        {
                            $nombre = str_replace($matrizBusqueda, $matrizReemplazo, $columna->titulo);
                        }elseif($columna->origen == 'tabla-auxiliar')
                        {
                            $nombre = str_replace($matrizBusqueda, $matrizReemplazo, $columna->titulo);                            
                        }else{
                            $nombre = $columna->nombre;
                        }

                        $matrizValidacion[$indice]['titulo'] = trim($columna->titulo);
                        $matrizValidacion[$indice]['nombre'] = trim($nombre);
                        $matrizValidacion[$indice]['largo'] = trim($columna->largo);

                        if($columna->origen == 'tabla-auxiliar')
                        {
                            $matrizValidacion[$indice]['formateo_salida'] = 'Tabla-Auxiliar';
                        }else
                        {
                            $matrizValidacion[$indice]['formateo_salida'] = trim($columna->formateo_salida);
                        }

                        $matrizValidacion[$indice]['formato'] = trim($columna->formato);
                        $matrizValidacion[$indice]['origen'] = trim($columna->origen);
                        $matrizValidacion[$indice]['inicio'] = trim($columna->inicio);
                        $matrizValidacion[$indice]['ancho'] = trim($columna->ancho);
                        $matrizValidacion[$indice]['relleno'] = trim($columna->relleno);
                        $matrizValidacion[$indice]['direccion'] = trim($columna->direccion);
                        $matrizValidacion[$indice]['valor_fijo'] = trim($columna->valor_fijo);
                        $matrizValidacion[$indice]['auxiliar_nombre'] = trim($columna->auxiliar_nombre);
                        $matrizValidacion[$indice]['auxiliar_campo'] = trim($columna->auxiliar_campo);
                        $matrizValidacion[$indice]['valor_matriz'] = trim($columna->valor_matriz);
                        
                        if($iSe == 1)
                        {
                            if($columna->origen == 'fijo' || $columna->origen == 'tabla-auxiliar')
                            {
                                if(empty($columna->valor_fijo))
                                {
                                    if(empty($columna->valor_fijo) || (strtolower($columna->valor_fijo) == 'null' || (strtolower($columna->valor_fijo) == 'nulo')))
                                    {
                                        $select .= "'' as " . $nombre;
                                    }else{
                                        $select .= "'".$columna->valor_fijo."' as " . $nombre . "";
                                    }
                                }else{
                                    $select .= "'".$columna->valor_fijo."' as " . $nombre . "";
                                }
                                if($columna->auxiliar_nombre)
                                {
                                    $select .= "" . $columna->auxiliar_nombre . "";
                                }

                            }else
                            {
                                $select .= "".$columna->nombre."";
                            }
                        }else
                        {
                            if($columna->origen == 'fijo' || $columna->origen == 'tabla-auxiliar')
                            {
                                if(empty($columna->valor_fijo))
                                {
                                    if(empty($columna->valor_fijo) || (strtolower($columna->valor_fijo) == 'null' || (strtolower($columna->valor_fijo) == 'nulo')))
                                    {
                                        $select .= ",'' as " . $nombre;
                                    }else{
                                        $select .= ",'".$columna->valor_fijo."' as " . $nombre . "";
                                    }
                                }else{
                                    $select .= ",'".$columna->valor_fijo."' as " . $nombre . "";
                                }
                                //$select .= ", '".$columna->valor_fijo."' as " . $nombre . "";
                            }else
                            {
                                $select .= ", ".$columna->nombre."";
                            }
                            if($columna->auxiliar_nombre)
                            {
                                $select .= ", " . $columna->auxiliar_nombre . "";
                            }
                        }

                        if($columna->nombre == 'rut')
                        {
                            $select .= " , dv";
                        }elseif($columna->nombre == 'rut_2')
                        {
                            $select .= " , dv_2";
                        }elseif($columna->nombre == 'rut_3')
                        {
                            $select .= " , dv_3";                
                        }

                        $iSe++;
                    }

                    if(!empty($HojaMatrizCeldasRellenos))
                    {
                        foreach($HojaMatrizCeldasRellenos as $celdaRelleno)
                        {
                            $celdaKey = $celdaRelleno->celda;
                            $valorCelda = $celdaRelleno->valor;
                            //$hoja->setCellValue($celdaKey , $valorCelda);
                        }
                    }

                    $fila = $HojaFilaInicio;
                    
                    //Si $fila == 0 entonces no se escribirán los títulos
                    if( $fila >= 1)
                    {
                    
                        //Se imprimen los títulos de la nómina
                        for($i = 0; $i < count($matrizValidacion) ; $i++)
                        {
                            $Separador = (($i+1) == count($matrizValidacion)) ? PHP_EOL : $salidaSeparador;
                            $contenidoSave .= $matrizValidacion[$i]['titulo'] . $Separador; 
                        }
                        //$contenidoSave = $contenidoSave . PHP_EOL;

                        file_put_contents($storage.$archivo, $contenidoSave, FILE_APPEND);

                    }

                    $autoIncrement = 1;
                    $detalles = [];

                    if($HojaUnion == 0)
                    {
                        $detalles = Deuda::select(DB::Raw($select))
                                                ->where("deudas.cobro_id", "=", $cobro_id)
                                                ->where($MatrizWhere)
                                                ->offset($limitIninio)
                                                ->limit($limitCantidad)
                                                ->get()
                                                ->toArray();
                    }elseif($HojaUnion == 1)
                    {

                        $gruposPoliza = PolizaGrupo::where("poliza_grupos.codigo", "=", $poliza)->count();

                        $limitIninio = $limitIninio * (int) $gruposPoliza;
                        $limitCantidad = $limitCantidad * (int) $gruposPoliza;

                        $detalles = Deuda::select(DB::Raw($select), 'poliza_grupos.prorrateo_matriz', 'poliza_grupos.codigo', 'poliza_grupos.prima')
                                                ->leftJoin('polizas', 'polizas.codigo', '=', 'deudas.poliza')
                                                ->rightJoin('poliza_grupos', 'poliza_grupos.poliza_id', '=', 'polizas.id')
                                                ->where("deudas.cobro_id", "=", $cobro_id)
                                                ->where($MatrizWhere)
                                                ->orderBy("deudas.id", "asc")
                                                ->offset($limitIninio)
                                                ->limit($limitCantidad)
                                                ->get()
                                                ->toArray();
                    }

                    $contenidoSave = NULL;

                    //Se imprime el detalle de la query
                    for($d = 0 , $fila = ($fila+1); $d < count($detalles) ; $d++, $fila++ )
                    {
                        for($i = 0; $i < count($matrizValidacion) ; $i++)
                        {
                            $Titulo = $matrizValidacion[$i]['titulo'];
                            $Nombre = $matrizValidacion[$i]['nombre'];
                            $Inicio = $matrizValidacion[$i]['inicio'];
                            $Ancho = (empty($matrizValidacion[$i]['ancho'])) ? 10 : $matrizValidacion[$i]['ancho'];
                            $Relleno = (empty($matrizValidacion[$i]['relleno'])) ? '0' : $matrizValidacion[$i]['relleno'];
                            $Direccion = (empty($matrizValidacion[$i]['direccion'])) ? 'izq' : $matrizValidacion[$i]['direccion'];
                            $FormateoSalida = $matrizValidacion[$i]['formateo_salida'];
                            $FormatoSalida = $matrizValidacion[$i]['formato'];
                            $AuxiliarNombre = $matrizValidacion[$i]['auxiliar_nombre'];
                            $AuxiliarCampo = $matrizValidacion[$i]['auxiliar_campo'];
                            $ValorFijo = $matrizValidacion[$i]['valor_fijo'];
                            $ValorMatriz = $matrizValidacion[$i]['valor_matriz'];

                            if(array_key_exists($Nombre, $detalles[$d]) == 1)
                            {

                                $valor = $detalles[$d][$Nombre];

                                if($Nombre == 'rut')
                                {
                                    $dvNom = 'dv';
                                }elseif($Nombre == 'rut_2')
                                {
                                    $dvNom = 'dv_2';
                                }elseif($Nombre == 'rut_3')
                                {
                                    $dvNom = 'dv_3';
                                }
                            
                                if(strtolower($valor) == "null" || strtolower($valor) == "nulo")
                                {

                                    $valor = "";
                                    //$hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');

                                }elseif(empty($valor))
                                {

                                    if(!empty($ValorFijo))
                                    {
                                        $valor = $ValorFijo;
                                    }else{
                                        $valor = "";
                                    }

                                    //$hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');

                                }elseif($FormateoSalida == '9999999-0')
                                {

                                    $valor = $detalles[$d][$Nombre] . '-' . ucwords($detalles[$d][$dvNom]);
                                    //$hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');

                                }elseif($FormateoSalida == '99999990')
                                {

                                    $valor = $detalles[$d][$Nombre] . ucwords($detalles[$d][$dvNom]);
                                    //$hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');

                                }elseif($FormateoSalida == 'Mayúscula')
                                {

                                    $valor = strtoupper($detalles[$d][$Nombre]);
                                    //$hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');

                                }elseif($FormateoSalida == 'Minúscula')
                                {

                                    $valor = strtolower($detalles[$d][$Nombre]);
                                    //$hoja->setCellValue(ExcelHelpers::columnaFila($i, $fila), $valor);

                                }elseif($FormateoSalida == 'Primera-Mayúscula')
                                {

                                    $valor = ucfirst($detalles[$d][$Nombre]);
                                    //$hoja->setCellValue(ExcelHelpers::columnaFila($i, $fila), $valor);

                                }elseif($FormateoSalida == 'Primeras-Mayúsculas')
                                {

                                    $valor = ucwords($detalles[$d][$Nombre]);
                                    //$hoja->setCellValue(ExcelHelpers::columnaFila($i, $fila), $valor);

                                }elseif($FormateoSalida == 'DDMMAAAA')
                                {

                                    if($ValorFijo == '30-d')
                                    {
                                        $valor = \Carbon\Carbon::parse($detalles[$d][$Nombre])->endOfMonth()->format('d-m-Y');
                                    }else
                                    {                                
                                        $valor = \Carbon\Carbon::parse($detalles[$d][$Nombre])->format('dmY');
                                    }

                                    //if($FormatoSalida == 'texto')
                                    //{
                                    //    $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');
                                    //}else
                                    //{
                                    //    $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 'd');
                                    //    $hoja->getStyle(ExcelHelpers::columnaFila($i, $fila))->getNumberFormat()->setFormatCode('ddmmyyyy');
                                    //}
                                }elseif($FormateoSalida == 'AAAAMMDD')
                                {

                                    if($ValorFijo == '30-d')
                                    {
                                        $valor = \Carbon\Carbon::parse($detalles[$d][$Nombre])->endOfMonth()->format('d-m-Y');
                                    }else
                                    {                                
                                        $valor = \Carbon\Carbon::parse($detalles[$d][$Nombre])->format('Ymd');
                                    }

                                    //if($FormatoSalida == 'texto')
                                    //{
                                    //    $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');
                                    //}else
                                    //{
                                    //    $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 'd');
                                    //    $hoja->getStyle(ExcelHelpers::columnaFila($i, $fila))->getNumberFormat()->setFormatCode('yyyymmdd');
                                    //}                                

                                }elseif($FormateoSalida == 'AAAA-MM-DD')
                                {

                                    if($ValorFijo == '30-d')
                                    {
                                        $valor = \Carbon\Carbon::parse($detalles[$d][$Nombre])->endOfMonth()->format('d-m-Y');
                                    }else
                                    {                                
                                        $valor = \Carbon\Carbon::parse($detalles[$d][$Nombre])->format('Y-m-d');
                                    }

                                    //if($FormatoSalida == 'texto')
                                    //{
                                    //    $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');
                                    //}else
                                    //{
                                    //    $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 'd');
                                    //    $hoja->getStyle(ExcelHelpers::columnaFila($i, $fila))->getNumberFormat()->setFormatCode('yyyy-mm-dd');
                                    //}
                                }elseif($FormateoSalida == 'AAAA/MM/DD')
                                {

                                    if($ValorFijo == '30-d')
                                    {
                                        $valor = \Carbon\Carbon::parse($detalles[$d][$Nombre])->endOfMonth()->format('d-m-Y');
                                    }else
                                    {
                                        $valor = \Carbon\Carbon::parse($detalles[$d][$Nombre])->format('Y/m/d');
                                    }
                                    //if($FormatoSalida == 'texto')
                                    //{
                                    //    $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');
                                    //}else
                                    //{
                                    //    $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 'd');
                                    //    $hoja->getStyle(ExcelHelpers::columnaFila($i, $fila))->getNumberFormat()->setFormatCode('yyyy/mm/dd');
                                    //}                                                                                          
                                }elseif($FormateoSalida == 'DD-MM-AAAA')
                                {
                                    
                                    if($ValorFijo == '30-d')
                                    {
                                        $valor = \Carbon\Carbon::parse($detalles[$d][$Nombre])->endOfMonth()->format('d-m-Y');
                                    }else
                                    {
                                        $valor = \Carbon\Carbon::parse($detalles[$d][$Nombre])->format('d-m-Y');

                                    }
                                    //if($FormatoSalida == 'texto')
                                    //{
                                    //    $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');
                                    //}else
                                    //{
                                    //    $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 'd');
                                    //    $hoja->getStyle(ExcelHelpers::columnaFila($i, $fila))->getNumberFormat()->setFormatCode('dd-mm-yyyy');                                
                                    //}
                                }elseif($FormateoSalida == 'DD/MM/AAAA')
                                {

                                    if($ValorFijo == '30-d')
                                    {
                                        $valor = \Carbon\Carbon::parse($detalles[$d][$Nombre])->endOfMonth()->format('d-m-Y');
                                    }else
                                    {                                
                                        $valor = \Carbon\Carbon::parse($detalles[$d][$Nombre])->format('d/m/Y');
                                    }
                                    //if($FormatoSalida == 'texto')
                                    //{
                                    //    $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');
                                    //}else
                                    //{
                                    //    $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 'd');
                                    //    $hoja->getStyle(ExcelHelpers::columnaFila($i, $fila))->getNumberFormat()->setFormatCode('dd/mm/yyyy');
                                    //}                                
                                }elseif($FormateoSalida == 'AutoIncremento')
                                {

                                    $valor = $autoIncrement;
                                    //$hoja->setCellValue(ExcelHelpers::columnaFila($i, $fila), $valor);

                                }elseif($FormateoSalida == '99.999.999')
                                {

                                    $valor = number_format($detalles[$d][$Nombre], 0, ',', '.');
                                    //$hoja->setCellValue(ExcelHelpers::columnaFila($i, $fila), $valor);
                                
                                }elseif($FormateoSalida == '9999999999')
                                {

                                    $valor = $detalles[$d][$Nombre];
                                    //$hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 'n');
                                    //$hoja->getStyle(ExcelHelpers::columnaFila($i, $fila))->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER);
                                    
                                }elseif($FormateoSalida == '99,999,999')
                                {

                                    $valor = number_format($detalles[$d][$Nombre], 0, '.', ',');
                                    //$hoja->setCellValue(ExcelHelpers::columnaFila($i, $fila), $valor);

                                }elseif($FormateoSalida == 'Decimal')
                                {
                                    if(!empty($ValorMatriz))
                                    {
                                        $arrayPolizas = [];
                                        $codigo = $detalles[$d]['codigo'];
                                        $matrizPolizas = explode(":", $ValorMatriz);

                                        foreach($matrizPolizas as $matrizPoliza)
                                        {
                                            $pol = explode("=", $matrizPoliza);
                                            $arrayPolizas[$pol[0]] = $pol[1];
                                        }

                                        if(array_key_exists($codigo, $arrayPolizas) == 1)
                                        {
                                            if($arrayPolizas[$codigo] == 'fijo' || $arrayPolizas[$codigo] == 'fija')
                                            {
                                                $decimal = (empty($ValorFijo)) ? 2 : (int)$ValorFijo;
                                                $valor = number_format($detalles[$d]['prima'], $decimal, '.', '');
                                            }else
                                            {
                                                $decimal = (empty($ValorFijo)) ? 2 : (int)$ValorFijo;
                                                $valor = number_format($detalles[$d][$Nombre], $decimal, '.', '');

                                            }

                                        }else
                                        {
                                            $decimal = (empty($ValorFijo)) ? 2 : (int)$ValorFijo;
                                            $valor = number_format($detalles[$d][$Nombre], $decimal, '.', '');
                                        }
                                            
                                        //$hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');

                                    }else
                                    {

                                        $decimal = (empty($ValorFijo)) ? 2 : (int)$ValorFijo;
                                        $valor = number_format($detalles[$d][$Nombre], $decimal, '.', '');
                                        //$hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');

                                    }
    
                                }elseif($FormateoSalida == 'ConvertirUF')
                                {

                                    if(($ValorFijo*1) > 0)
                                    {
                                        $fecha = date("Y-m-".$ValorFijo);
                                    
                                    }elseif(($ValorFijo*1) < 0)
                                    {
                                        $fecha = date("Y-m-".abs($ValorFijo));
                                        $fecha = date('Y-m-d', strtotime('-1 month', strtotime($fecha)));

                                    }

                                    $valorUF = (double)$ufs[$fecha];
                                    $valorActual = $detalles[$d][$Nombre];
                                    $valorFinal = number_format($valorActual / $valorUF, 4, '.', ',');
                                    $valor = $valorFinal;
                                    //$hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');

                                }elseif($FormateoSalida == 'Campo-Calculado')
                                {

                                    $valor = $detalles[$d][$Nombre];
                                    //$hoja->setCellValue(ExcelHelpers::columnaFila($i, $fila), $valor);                                
                                
                                }elseif($FormateoSalida == 'Tabla-Auxiliar')
                                {
                                    
                                    $KeyAuxVal = strtoupper($detalles[$d][$AuxiliarNombre]);
                                    if(!empty($KeyAuxVal))
                                    {
                                        if(array_key_exists($KeyAuxVal, $matrizTablaAuxiliar) == 1)
                                        {
                                            $valor = $matrizTablaAuxiliar[$KeyAuxVal][$AuxiliarCampo];
                                        }else{
                                            $valor = 'No existe Key';
                                        }

                                    }else{
                                        $valor = 'No existe Key Auxiliar'; 
                                    }

                                    //$hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');

                                }elseif($FormateoSalida == 'MatrizRangoValores')
                                {

                                    $decimal = (empty($ValorFijo)) ? 2 : (int)$ValorFijo;
                                    $prorrateoMatriz = (!empty($detalles[$d]['prorrateo_matriz'])) ? explode(":", $detalles[$d]['prorrateo_matriz']) : NULL;
                                    $arrayRangos = (!empty($ValorMatriz)) ? explode(":", $ValorMatriz) : NULL;
                                    $keyRango = NULL;
                                    $valorPrima = number_format($detalles[$d][$Nombre], $decimal, '.', '');

                                    foreach($arrayRangos as $z => $value)
                                    {
                                        $keyRango = NULL;
                                        $anterior = ($z == 0) ? 0 : $arrayRangos[$z-1];
                                        $actual = $value;
                                        if(($valorPrima > $anterior) && ($valorPrima <= $actual))
                                        {
                                            $keyRango = $z;
                                            break;
                                        }
                                    }
        
                                    if($keyRango != '')
                                    {
                                        $valor = number_format($prorrateoMatriz[$keyRango], $decimal, '.', '');
                                    }else
                                    {
                                        $valor = NULL;
                                    }

                                    //$hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');
                                    unset($decimal, $prorrateoMatriz, $arrayRangos, $valorPrima, $keyRango);

                                }elseif($FormateoSalida == 'EvaluaCampoNulo')
                                {

                                    $valor = NULL;
                                    $decimal = (empty($ValorFijo)) ? 2 : (int)$ValorFijo;
                                    $campos = explode(":", $ValorMatriz);
                                    $campoCobertura = $campos[0];//capital
                                    
                                    if(array_key_exists($Nombre, $detalles[$d]) && array_key_exists($campoCobertura, $detalles[$d]))
                                    {
                                        
                                        if($detalles[$d][$campoCobertura] == 0)
                                        {
                                        
                                            $valorPrima = number_format($detalles[$d][$Nombre], $decimal, '.', '');//decimal_7

                                        }elseif($detalles[$d][$campoCobertura] > 0)
                                        {
                                            
                                            $valorPrima = number_format($detalles[$d][$campoCobertura], $decimal, '.', '');//capital
                                        
                                        }else
                                        {
                                            $valorPrima = '';
                                        }

                                    }elseif(!array_key_exists($Nombre, $detalles[$d]))
                                    {
                                    
                                        $valor = "No existe el campo " . $Nombre;
                                    
                                    }elseif(!array_key_exists($campoCobertura, $detalles[$d]))
                                    {
                                        
                                        $valor = "No existe el campo " . $campoCobertura;

                                    }

                                    //$hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');

                                }elseif($FormateoSalida == 'Concatenar')
                                {
                                    $matrizSeparadores = ["espacio" => " ", "coma" => ",", "coma-espacio" => ", ", "ninguno" => ""];
                                    $matrizIndices = [];
                                    list($_indices, $_stringSeparador) = explode(":", $ValorMatriz);
                                    $matrizIndices = explode(",", $_indices);

                                    $separador = $matrizSeparadores[$_stringSeparador];
                                    $valor = NULL;

                                    foreach($matrizIndices as $k => $_indice)
                                    {
                                        $indiceFinal = (string)$_indice;
                                        if(array_key_exists($indiceFinal, $detalles[$d]))
                                        {
                                            $valor .= ($k == 0) ? "" : $separador;
                                            $valor .= trim($detalles[$d][$indiceFinal]);
                                        }
                                    }
       
                                    //$hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');
                                    unset($matrizSeparadores, $matrizIndices, $separador, $ValorMatriz);

                                }else
                                {

                                    if(array_key_exists($Nombre, $detalles[$d]) == 1)
                                    {
                                        $valor = $detalles[$d][$Nombre];
                                    }
                                    if(strtolower($valor) == "null" || strtolower($valor) == "nulo" || empty($valor))
                                    {
                                        //$hoja->setCellValue(ExcelHelpers::columnaFila($i, $fila), "");
                                    }else{
                                        //$hoja->setCellValue(ExcelHelpers::columnaFila($i, $fila), $valor);
                                    }

                                }

                                if(strtolower($Direccion) == 'izq')
                                {
                                    $valor = Str::padLeft($valor, $Ancho, $Relleno);
                                }elseif(strtolower($Direccion) == 'der')
                                {
                                    $valor = Str::padRight($valor, $Ancho, $Relleno);
                                }else
                                {
                                    $valor = Str::padLeft($valor, $Ancho, $Relleno); 
                                }

                                $Separador = (($i+1) == count($matrizValidacion)) ? PHP_EOL : $salidaSeparador;
                                $contenidoSave .= $valor . $Separador;
                            }
                        }
                        
                        file_put_contents($storage.$archivo, $contenidoSave, FILE_APPEND);

                        $contenidoSave = NULL;
                        $autoIncrement++;
                    }
                    
                    //Genero el ancho de las columnas de la hoja
                    //for($i = 0; $i < count($matrizValidacion) ; $i++)
                    //{
                    //    $Letra = Texto::letra($i);
                    //    $excel->getActiveSheet()->getColumnDimension($Letra)->setAutoSize(true);
                    //}

                    $contarHojas++;
                }
            }

            if($metodoEntrega == 'guardar')
            {
                
                AgendaProceso::updateAgenda($IdAgenda, 16, 'Escribiendo archivo excel: ' . $archivo);

                $rutaGuardado = $storage.$archivo;
                $disk->put($rutaDisco.$archivo, Storage::disk('public')->get($archivo));
                unlink($rutaGuardado);
                
                $msj  = 'Proceso finalizado con éxito, se procesaron '.$contarHojas.' hoja(s).';
                $msj .= "<br /><br />";
                $msj .= "<p><a class='btn btn-success-light' href='".route('descargas.storage',['idNomina='.$cobro_id, 'archivo='.$archivo, 'ruta='.$rutaDisco])."' target='_blank'>Descargar: ".$archivo."</a></p>";
                AgendaProceso::updateAgenda($IdAgenda, 7, $msj);
                
            }elseif($metodoEntrega == 'descarga')
            {
                //$this->descargar($excel, $archivo);
            }

        }catch(Exception $e)
        {

            $msj = 'Error: ' . $e->getMessage(). '<br> Line: '.$e->getLine(). '<br> Archivo: '.$e->getFile();
            AgendaProceso::updateAgenda($IdAgenda, 17, $msj);

        }
    }

    public function reporteInformeDeudaEspecial(int $IdAgenda, string|null $MatrizWhere, int|null $limitDescarga, int|null $cobro_id, int|null $informeId, int|null $limitIninio = 0)
    {
        //ini_set('memory_limit', '3024M');

        AgendaProceso::updateAgenda($IdAgenda, 16, 'Inicia proceso.');

        $limitCantidad = (empty($limitDescarga)) ? 25000 : $limitDescarga;

        $ufs = [];
        $fechaini = date("Y-m-01");
        $fechaIniUf = date('Y-m-d', strtotime('-4 month', strtotime($fechaini)));
        $ufsSelects = Indicadore::where("codigo", "=", "uf")->where("fecha", ">=", $fechaIniUf)->get();
        $informe = ColumnaInforme::find($informeId);
        //$informeHojasExcel = ColumnaInformeHoja::where('columna_informe_id', '=', $informeId)->get();
        $TablasAuxiliares = Auxiliar::all();
        $informeTitulo = $informe->titulo;
        $informeTipo = $informe->tipo;
        $informeTituloReporte = $informe->titulo_reporte;
        $metodoEntrega = $informe->metodo_entrega;
        $rutaDisco = $informe->ruta_disco;
        $cobro = Cobro::find($cobro_id);
        $Actual = date("Ymd_His");
        $storage = storage_path("app/public/");
        $archivo = $informeTituloReporte."_".$informeId."_".$Actual.".xlsx";
        $contarHojas = 0;
        $matrizBusqueda = [" ", "  ", "á", "é", "í", "ó", "ú", "ñ", "/", "-"];
        $matrizReemplazo = ["_", "_", "a", "e", "i", "o", "u", "n", "", "_"];
        $MatrizWhere = json_decode($MatrizWhere);

        $MatrizWhere[] = ["deudas.cobro_id", "=", $cobro_id];

        foreach($ufsSelects as $ufSelect)
        {
            $fecha = \Carbon\Carbon::parse($ufSelect->fecha)->format("Y-m-d");
            $ufs[$fecha] = round($ufSelect->valor, 2);
        }

        if( $cobro->importar == 'sftp' )
        {

            $disk = Storage::build([
                'driver' => $cobro->importar,
                'host' => $cobro->disco_url,
                'username' => $cobro->disco_nombre,
                'password' => $cobro->disco_clave,
                'port' => 22,
                'root' => '',//$rutaS3
                'timeout' => 30,
            ]);

        }elseif( $cobro->importar == 's3' )
        {

            $disk = Storage::build([
                'driver' => $cobro->importar,
                'key' => $cobro->disco_key,
                'secret' => $cobro->disco_clave,
                'region' => $cobro->disco_region,
                'bucket' => $cobro->disco_nombre,
                'url' => $cobro->disco_url
            ]);

        }

        $matrizTablaAuxiliar = [];

        foreach($TablasAuxiliares as $t => $TablaAuxiliare)
        {
            $KeyAux = strtoupper($TablaAuxiliare->key);
            $matrizTablaAuxiliar[$KeyAux]['valor_1'] = $TablaAuxiliare->valor_1;
            $matrizTablaAuxiliar[$KeyAux]['valor_2'] = $TablaAuxiliare->valor_2;
            $matrizTablaAuxiliar[$KeyAux]['valor_3'] = $TablaAuxiliare->valor_3;
            $matrizTablaAuxiliar[$KeyAux]['valor_4'] = $TablaAuxiliare->valor_4;
        }

        try{

            $sexos = [
                'f' => '2',
                'F' => '2',
                'femenino' => '2',
                'm' => '1',
                'M' => '1',
                'masculino' => '1',
                '' => NULL,
                NULL => NULL,             
            ];

            $detalle = Deuda::select("deudas.poliza")->where("deudas.cobro_id", "=", $cobro_id)->where($MatrizWhere)->first();
            $poliza = (empty($detalle->poliza)) ? NULL : $detalle->poliza;
        
            $excel = new Spreadsheet();
            $excel->getProperties()->setCreator("K-LEU SpA")->setLastModifiedBy("K-LEU SpA")->setTitle($informeTitulo)->setSubject($informeTitulo)->setDescription($informeTitulo);

                $HojaFilaInicio = 4;
                $select = NULL;
                $iSe = 1;
                $detalles = [];

                    /****************************************************************************************************************************************************************************************/

                    /* HOJA: DatosGeneral */
                    AgendaProceso::updateAgenda($IdAgenda, 16, 'Construyendo hoja: DatosGeneral');

                    $hoja = $excel->getActiveSheet();
                    $hoja->setTitle(ucwords("DatosGeneral"));

                    $select = [
                                "deudas.id", 
                                "deudas.poliza", 
                                "deudas.agrupador_2", 
                                "deudas.numero_3", 
                                "deudas.periodo",
                                "deudas.rut_2",
                                "deudas.dv_2",
                                "deudas.folio_documento"
                            ];
                    $detalles = Deuda::select($select)->where("deudas.cobro_id", "=", $cobro_id)->where($MatrizWhere)->offset($limitIninio)->limit($limitCantidad)->get()->toArray();

                    $hoja->setCellValue(ExcelHelpers::columnaFila(0, 1) , "'");
                    $hoja->setCellValue(ExcelHelpers::columnaFila(0, 2) , "'");
                    $hoja->setCellValue(ExcelHelpers::columnaFila(0, 3) , "'");

                    $fila = $HojaFilaInicio;
                    //Se imprimen los títulos de la nómina
                    $hoja->setCellValue(ExcelHelpers::columnaFila(0, $fila) , 'Id póliza Matriz');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(1, $fila) , 'Identificador Póliza');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(2, $fila) , 'Inicio del Seguro');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(3, $fila) , 'Fin del Seguro');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(4, $fila) , 'Duración del pago');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(5, $fila) , 'Dimensión del pago');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(6, $fila) , 'Día de vencimiento');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(7, $fila) , 'Número de Mandato/OneClick');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(8, $fila) , 'Número de Operación/Propuesta');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(9, $fila) , 'Número de Crédito');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(10, $fila) , 'Tipo de persona');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(11, $fila) , 'Rut');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(12, $fila) , 'Nombres');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(13, $fila) , 'Apellido Paterno');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(14, $fila) , 'Apellido Materno');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(15, $fila) , 'Sexo');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(16, $fila) , 'Fecha Nacimiento');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(17, $fila) , 'País de Origen');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(18, $fila) , 'País');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(19, $fila) , 'Tipo Dirección');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(20, $fila) , 'Región');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(21, $fila) , 'Ciudad');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(22, $fila) , 'Comuna');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(23, $fila) , 'Avenida');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(24, $fila) , 'NrCalle');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(25, $fila) , 'BlockNumber');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(26, $fila) , 'FloorNumber');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(27, $fila) , 'Correo');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(28, $fila) , 'Celular');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(29, $fila) , 'Tipo_Persona');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(30, $fila) , 'Rut_pag');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(31, $fila) , 'Nombres_pag');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(32, $fila) , 'Apellido_Paterno_pag');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(33, $fila) , 'Apellido_Materno_pag');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(34, $fila) , 'Sexo_pag');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(35, $fila) , 'Fecha Nacimiento_pag');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(36, $fila) , 'País_pag');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(37, $fila) , 'Tipo_Dirección_pag');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(38, $fila) , 'País_pag_2');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(39, $fila) , 'Región_pag');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(40, $fila) , 'Ciudad_pag');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(41, $fila) , 'Comuna_pag');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(42, $fila) , 'Calle_pag');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(43, $fila) , 'NrCalle_pag');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(44, $fila) , 'BlockNumber_pag');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(45, $fila) , 'FloorNumber_pag');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(46, $fila) , 'Correo_pag');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(47, $fila) , 'Celular');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(48, $fila) , 'Recargo/Descuento');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(49, $fila) , 'Monto');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(50, $fila) , 'Dimensión');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(51, $fila) , 'Tasa de intereses');

                    //Se imprime el detalle de la query
                    for($d = 0 , $fila = ($fila+1); $d < count($detalles) ; $d++, $fila++ )
                    {
                        $fechaInicio = \Carbon\Carbon::parse($detalles[$d]['periodo'])->format('d-m-Y');
                        $fechaFin = \Carbon\Carbon::parse($fechaInicio)->endOfMonth()->format('d-m-Y');

                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(0, $fila) , $detalles[$d]['agrupador_2'], 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(1, $fila) , $detalles[$d]['numero_3'], 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(2, $fila) , $fechaInicio /*$detalles[$d]['periodo']*/, 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(3, $fila) , $fechaFin /*$detalles[$d]['periodo']*/, 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(4, $fila) , '1', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(5, $fila) , 'm', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(6, $fila) , '1', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(7, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(8, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(9, $fila) , $detalles[$d]['rut_2'].$detalles[$d]['poliza'], 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(10, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(11, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(12, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(13, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(14, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(15, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(16, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(17, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(18, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(19, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(20, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(21, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(22, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(23, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(24, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(25, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(26, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(27, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(28, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(29, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(30, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(31, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(32, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(33, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(34, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(35, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(36, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(37, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(38, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(39, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(40, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(41, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(42, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(43, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(44, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(45, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(46, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(47, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(48, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(49, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(50, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(51, $fila) , '', 's');
                    }
                    
                    //Se ajustan los anchos de las columnas
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(0))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(1))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(2))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(3))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(4))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(5))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(6))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(7))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(8))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(9))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(10))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(11))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(12))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(13))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(14))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(15))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(16))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(17))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(18))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(19))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(20))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(21))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(22))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(23))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(24))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(25))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(26))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(27))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(28))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(29))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(30))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(31))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(32))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(33))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(34))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(35))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(36))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(37))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(38))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(39))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(40))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(41))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(42))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(43))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(44))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(45))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(46))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(47))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(48))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(49))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(50))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(51))->setAutoSize(true);




                    /****************************************************************************************************************************************************************************************/



                    /* HOJA: Asegurados */
                    AgendaProceso::updateAgenda($IdAgenda, 16, 'Construyendo hoja: Asegurados');

                    $excel->createSheet(1);
                    $hoja = $excel->setActiveSheetIndex(1);
                    $hoja->setTitle(ucwords("Asegurados"));

                    $select = [
                                "deudas.id", 
                                "deudas.poliza", 
                                "deudas.numero_3",
                                "deudas.rut_2",
                                "deudas.dv_2",
                                "deudas.nombres",
                                "deudas.apellidos_1", 
                                "deudas.apellidos_2", 
                                "deudas.disponible_1", 
                                "deudas.fecha_1",
                                "deudas.rut_3", 
                                "deudas.dv_3", 
                                "deudas.nombres_3", 
                                "deudas.apellidos_p_3", 
                                "deudas.apellidos_m_3", 
                                "deudas.disponible_7",
                                "deudas.fecha_4",
                                "deudas.agrupador_1"
                            ];
                    $detalles = Deuda::select($select)->where("deudas.cobro_id", "=", $cobro_id)->where($MatrizWhere)->offset($limitIninio)->limit($limitCantidad)->get()->toArray();

                    $hoja->setCellValue(ExcelHelpers::columnaFila(0, 1) , "'");

                    $fila = 2;
                    //Se imprimen los títulos de la nómina
                    $hoja->setCellValue(ExcelHelpers::columnaFila(0, $fila) , 'Identificador Póliza');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(1, $fila) , 'Rut');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(2, $fila) , 'Tipo de Objeto');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(3, $fila) , 'Nombres');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(4, $fila) , 'ApellidoPaterno');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(5, $fila) , 'ApellidoMaterno');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(6, $fila) , 'Sexo');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(7, $fila) , 'Fecha Nacimiento');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(8, $fila) , 'País Origen');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(9, $fila) , 'Preexistencia');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(10, $fila) , 'ExclusiónPatologías');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(11, $fila) , 'Correo');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(12, $fila) , 'Celular');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(13, $fila) , 'Recargo/Descuento');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(14, $fila) , 'Monto');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(15, $fila) , 'Dimensión');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(16, $fila) , 'Grupo Asegurado');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(17, $fila) , 'Previsión');

                    $fila = ($fila+1);

                    //Se imprime el detalle de la query
                    for($d = 0 , $fil = ($fila+1); $d < count($detalles) ; $d++, $fil++ )
                    {
                        $GrupoAsegurado = NULL;

                        if($detalles[$d]['agrupador_1'] == 'plan 1' || $detalles[$d]['agrupador_1'] == 'plan 3')
                        {
                            $GrupoAsegurado = "Grupo 1 titular";
                        }elseif($detalles[$d]['agrupador_1'] == 'plan 2' || $detalles[$d]['agrupador_1'] == 'plan 4')
                        {
                            $GrupoAsegurado = "Grupo 2 titular";
                        }

                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(0, $fila) , $detalles[$d]['numero_3'], 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(1, $fila) , $detalles[$d]['rut_2'].strtoupper($detalles[$d]['dv_2']), 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(2, $fila) , '20011', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(3, $fila) , strtoupper($detalles[$d]['nombres']), 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(4, $fila) , strtoupper($detalles[$d]['apellidos_1']), 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(5, $fila) , strtoupper($detalles[$d]['apellidos_2']), 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(6, $fila) , $sexos[$detalles[$d]['disponible_1']], 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(7, $fila) , $detalles[$d]['fecha_1'], 'd');
                        $hoja->getStyle(ExcelHelpers::columnaFila(7, $fila))->getNumberFormat()->setFormatCode('dd-mm-yyyy');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(8, $fila) , 'CL', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(9, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(10, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(11, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(12, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(13, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(14, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(15, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(16, $fila) , $GrupoAsegurado, 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(17, $fila) , '', 's');
                        $fila++;

                        if(!empty($detalles[$d]['rut_3']))
                        {
                            $GrupoAsegurado = NULL;

                            if($detalles[$d]['agrupador_1'] == 'plan 1' || $detalles[$d]['agrupador_1'] == 'plan 3')
                            {
                                $GrupoAsegurado = "Grupo 1 conyuge";
                            }elseif($detalles[$d]['agrupador_1'] == 'plan 2' || $detalles[$d]['agrupador_1'] == 'plan 4')
                            {
                                $GrupoAsegurado = "Grupo 2 conyuge";
                            }
                            
                            $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(0, $fila) , $detalles[$d]['numero_3'], 's');
                            $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(1, $fila) , $detalles[$d]['rut_3'].strtoupper($detalles[$d]['dv_3']), 's');
                            $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(2, $fila) , '20022', 's');
                            $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(3, $fila) , strtoupper($detalles[$d]['nombres_3']), 's');
                            $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(4, $fila) , strtoupper($detalles[$d]['apellidos_p_3']), 's');
                            $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(5, $fila) , strtoupper($detalles[$d]['apellidos_m_3']), 's');
                            $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(6, $fila) , $sexos[$detalles[$d]['disponible_7']], 's');
                            $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(7, $fila) , $detalles[$d]['fecha_4'], 'd');
                            $hoja->getStyle(ExcelHelpers::columnaFila(7, $fila))->getNumberFormat()->setFormatCode('dd-mm-yyyy');
                            $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(8, $fila) , 'CL', 's');
                            $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(9, $fila) , '', 's');
                            $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(10, $fila) , '', 's');
                            $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(11, $fila) , '', 's');
                            $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(12, $fila) , '', 's');
                            $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(13, $fila) , '', 's');
                            $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(14, $fila) , '', 's');
                            $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(15, $fila) , '', 's');
                            $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(16, $fila) , $GrupoAsegurado, 's');
                            $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(17, $fila) , '', 's');
                            $fila++;                            
                        }

                    }

                    //Se ajustan los anchos de las columnas
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(0))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(1))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(2))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(3))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(4))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(5))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(6))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(7))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(8))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(9))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(10))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(11))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(12))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(13))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(14))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(15))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(16))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(17))->setAutoSize(true);




                    /****************************************************************************************************************************************************************************************/


                    /* HOJA: Coberturas */
                    AgendaProceso::updateAgenda($IdAgenda, 16, 'Construyendo hoja: Coberturas');

                    $excel->createSheet(2);
                    $hoja = $excel->setActiveSheetIndex(2);
                    $hoja->setTitle(ucwords("Coberturas"));

                    $select = [
                                "deudas.id", 
                                "deudas.poliza", 
                                "deudas.agrupador_1", 
                                "deudas.numero_3", 
                                "deudas.rut_2", 
                                "deudas.dv_2", 
                                "deudas.nombres", 
                                "deudas.apellidos_1", 
                                "deudas.apellidos_2", 
                                "deudas.rut_3", 
                                "deudas.dv_3", 
                                "deudas.nombres_3", 
                                "deudas.apellidos_p_3", 
                                "deudas.apellidos_m_3", 
                                "deudas.disponible_1", 
                                "deudas.fecha_1", 
                                "poliza_grupos.prorrateo_matriz", 
                                "poliza_grupos.plan", 
                                "poliza_grupos.capital", 
                                "poliza_grupos.prima", 
                                "poliza_grupos.cobertura_codigo",
                                "poliza_grupos.subgrupo"
                            ];
                    $gruposPoliza = PolizaGrupo::where("poliza_grupos.codigo", "=", $poliza)->count();
                    $limitIninio = $limitIninio * (int) $gruposPoliza;
                    $limitCantidad = $limitCantidad * (int) $gruposPoliza;
                    $detalles = Deuda::select($select)->leftJoin('polizas', 'polizas.codigo', '=', 'deudas.poliza')
                                                    ->rightJoin('poliza_grupos', 'poliza_grupos.poliza_id', '=', 'polizas.id')
                                                    //->rightJoin('poliza_grupos', function ($join) {
                                                    //        $join->on('poliza_grupos.poliza_id', '=', 'polizas.id')
                                                    //            ->where("deudas.agrupador_1", "=", "poliza_grupos.plan");
                                                    //})
                                                    ->where("deudas.cobro_id", "=", $cobro_id)
                                                    ->where($MatrizWhere)
                                                    ->orderBy("deudas.id", "asc")
                                                    ->offset($limitIninio)
                                                    ->limit($limitCantidad)
                                                    ->get()
                                                    ->toArray();

                    $hoja->setCellValue(ExcelHelpers::columnaFila(0, 1) , "'");

                    $fila = 2;
                    //Se imprimen los títulos de la nómina
                    $hoja->setCellValue(ExcelHelpers::columnaFila(0, $fila) , 'Identificador Póliza');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(1, $fila) , 'Rut');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(2, $fila) , 'Cobertura');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(3, $fila) , 'Tipo de Prima');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(4, $fila) , 'Importe Prima');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(5, $fila) , 'Suma Asegurada');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(6, $fila) , 'Recargo/ Descuento');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(7, $fila) , 'Monto');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(8, $fila) , 'Dimensión');

                    $fila = ($fila+1);
                    //Se imprime el detalle de la query
                    for($d = 0 , $fil = ($fila+1); $d < count($detalles) ; $d++, $fil++ )
                    {

                        if((strtolower($detalles[$d]['plan']) == strtolower($detalles[$d]['agrupador_1'])) && (strtolower($detalles[$d]['subgrupo']) == 'grupo 1 titular' || strtolower($detalles[$d]['subgrupo']) == 'grupo 2 titular') )
                        {
                            
                            $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(0, $fila) , $detalles[$d]['numero_3'], 's');
                            $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(1, $fila) , $detalles[$d]['rut_2'].strtoupper($detalles[$d]['dv_2']), 's');
                            $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(2, $fila) , $detalles[$d]['cobertura_codigo'], 's');
                            $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(3, $fila) , 'V', 's');
                            $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(4, $fila) , round($detalles[$d]['prima'], 4), 's');
                            $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(5, $fila) , round($detalles[$d]['capital'], 2), 's');
                            $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(6, $fila) , '', 's');
                            $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(7, $fila) , '', 's');
                            $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(8, $fila) , '', 's');
                            $fila++;
                        }
                        
                        if((strtolower($detalles[$d]['plan']) == strtolower($detalles[$d]['agrupador_1'])) && !empty($detalles[$d]['rut_3']) && (strtolower($detalles[$d]['subgrupo']) == 'grupo 1 conyuge' || strtolower($detalles[$d]['subgrupo']) == 'grupo 2 conyuge') )
                        {
                            
                            $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(0, $fila) , $detalles[$d]['numero_3'], 's');
                            $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(1, $fila) , $detalles[$d]['rut_3'].strtoupper($detalles[$d]['dv_3']), 's');
                            $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(2, $fila) , $detalles[$d]['cobertura_codigo'], 's');
                            $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(3, $fila) , 'V', 's');
                            $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(4, $fila) , round($detalles[$d]['prima'], 4), 's');
                            $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(5, $fila) , round($detalles[$d]['capital'], 2), 's');
                            $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(6, $fila) , '', 's');
                            $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(7, $fila) , '', 's');
                            $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(8, $fila) , '', 's');
                            $fila++;
                        }                        

                    }

                    //Se ajustan los anchos de las columnas
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(0))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(1))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(2))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(3))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(4))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(5))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(6))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(7))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(8))->setAutoSize(true);




                    /****************************************************************************************************************************************************************************************/

                    /* HOJA: Beneficiarios */
                    AgendaProceso::updateAgenda($IdAgenda, 16, 'Construyendo hoja: Beneficiarios');
                    
                    $excel->createSheet(3);
                    $hoja = $excel->setActiveSheetIndex(3);
                    $hoja->setTitle(ucwords("Beneficiarios"));

                    $select = ["deudas.id", "deudas.poliza"];
                    $detalles = Deuda::select($select)->where("deudas.cobro_id", "=", $cobro_id)->where($MatrizWhere)->offset($limitIninio)->limit($limitCantidad)->get()->toArray();

                    $hoja->setCellValue(ExcelHelpers::columnaFila(0, 1) , "'");

                    $fila = 2;
                    //Se imprimen los títulos de la nómina
                    $hoja->setCellValue(ExcelHelpers::columnaFila(0, $fila) , 'Identificador Póliza');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(1, $fila) , 'Tipo de Persona');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(2, $fila) , 'Rut');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(3, $fila) , 'Nombres');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(4, $fila) , 'ApellidoPaterno');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(5, $fila) , 'ApellidoMaterno');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(6, $fila) , 'Sexo');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(7, $fila) , 'Fecha Nacimiento');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(8, $fila) , 'PrimaCompartida');
                    $hoja->setCellValue(ExcelHelpers::columnaFila(9, $fila) , 'País Origen');

                    
                    
                    //Se imprime el detalle de la query
                    for($d = 0 , $fila = ($fila+1); $d < count($detalles) ; $d++, $fila++ )
                    {
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(0, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(1, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(2, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(3, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(4, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(5, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(6, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(7, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(8, $fila) , '', 's');
                        $hoja->setCellValueExplicit(ExcelHelpers::columnaFila(9, $fila) , '', 's');
                    }

                    //Se ajustan los anchos de las columnas
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(0))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(1))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(2))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(3))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(4))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(5))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(6))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(7))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(8))->setAutoSize(true);
                    $excel->getActiveSheet()->getColumnDimension(Texto::letra(9))->setAutoSize(true);

            if($metodoEntrega == 'guardar')
            {
                
                AgendaProceso::updateAgenda($IdAgenda, 16, 'Escribiendo archivo excel: ' . $archivo);

                $writer = IOFactory::createWriter($excel, 'Xlsx');
                $rutaGuardado = $storage.$archivo;
                $writer->save($rutaGuardado);
                $disk->put($rutaDisco.$archivo, Storage::disk('public')->get($archivo));
                unlink($rutaGuardado);
                
                $msj  = 'Proceso finalizado con éxito, se procesaron 4 hoja(s).';
                $msj .= "<br /><br />";
                $msj .= "<p><a class='btn btn-success-light' href='".route('descargas.storage',['idNomina='.$cobro_id, 'archivo='.$archivo, 'ruta='.$rutaDisco])."' target='_blank'>Descargar: ".$archivo."</a></p>";
                AgendaProceso::updateAgenda($IdAgenda, 7, $msj);
                
            }elseif($metodoEntrega == 'descarga')
            {
                $this->descargar($excel, $archivo);
            }

        }catch(Exception $e)
        {

            $msj = 'Error: ' . $e->getMessage(). '<br> Line: '.$e->getLine(). '<br> Archivo: '.$e->getFile();
            AgendaProceso::updateAgenda($IdAgenda, 17, $msj);

        }
    }

    public function reporteInformeDeudaDefault(int $IdAgenda, string|null $MatrizWhere, int|null $limitDescarga, int|null $cobro_id, int|null $limitIninio = 0)
    {
        ini_set('memory_limit', '5024M');

        AgendaProceso::updateAgenda($IdAgenda, 16, 'Inicia proceso.');

        $limitCantidad = (empty($limitDescarga)) ? 25000 : $limitDescarga;

        $ufs = [];
        $fechaini = date("Y-m-01");
        $fechaIniUf = date('Y-m-d', strtotime('-4 month', strtotime($fechaini)));
        //$ufsSelects = Indicadore::where("codigo", "=", "uf")->where("fecha", ">=", $fechaIniUf)->get();
        //$informe = ColumnaInforme::find($informeId);
        //$informeHojasExcel = ColumnaInformeHoja::where('columna_informe_id', '=', $informeId)->get();
        $TablasAuxiliares = Auxiliar::all();
        //$informeTitulo = $informe->titulo;
        //$informeTipo = $informe->tipo;
        //$informeTituloReporte = $informe->titulo_reporte;
        //$metodoEntrega = $informe->metodo_entrega;
        $rutaDisco = "reportes/";
        $cobro = Cobro::find($cobro_id);
        $Actual = date("Ymd_His");
        $storage = storage_path("app/public/");
        $archivo = "DETALLE_NÓMINA_".$cobro_id."_".$Actual.".xlsx";
        $contarHojas = 0;
        $matrizBusqueda = [" ", "  ", "á", "é", "í", "ó", "ú", "ñ", "/", "-"];
        $matrizReemplazo = ["_", "_", "a", "e", "i", "o", "u", "n", "", "_"];
        $MatrizWhere = json_decode($MatrizWhere);

        $MatrizWhere[] = ["deudas.cobro_id", "=", $cobro_id];

        if( $cobro->importar == 'sftp' )
        {

            $disk = Storage::build([
                'driver' => $cobro->importar,
                'host' => $cobro->disco_url,
                'username' => $cobro->disco_nombre,
                'password' => $cobro->disco_clave,
                'port' => 22,
                'root' => '',//$rutaS3
                'timeout' => 30,
            ]);

        }elseif( $cobro->importar == 's3' )
        {

            $disk = Storage::build([
                'driver' => $cobro->importar,
                'key' => $cobro->disco_key,
                'secret' => $cobro->disco_clave,
                'region' => $cobro->disco_region,
                'bucket' => $cobro->disco_nombre,
                'url' => $cobro->disco_url
            ]);

        }

        $matrizTablaAuxiliar = [];

        foreach($TablasAuxiliares as $t => $TablaAuxiliare)
        {
            $KeyAux = strtoupper($TablaAuxiliare->key);
            $matrizTablaAuxiliar[$KeyAux]['valor_1'] = $TablaAuxiliare->valor_1;
            $matrizTablaAuxiliar[$KeyAux]['valor_2'] = $TablaAuxiliare->valor_2;
            $matrizTablaAuxiliar[$KeyAux]['valor_3'] = $TablaAuxiliare->valor_3;
            $matrizTablaAuxiliar[$KeyAux]['valor_4'] = $TablaAuxiliare->valor_4;
        }

        try{

            $detalle = Deuda::select("deudas.poliza")
                                    ->where("deudas.cobro_id", "=", $cobro_id)
                                    ->where($MatrizWhere)
                                    ->first();

            $poliza = (empty($detalle->poliza)) ? NULL : $detalle->poliza;

            $excel = new Spreadsheet();
            $excel->getProperties()->setCreator("K-LEU SpA")->setLastModifiedBy("K-LEU SpA")->setTitle("Detalle Nómina")->setSubject("Detalle Nómina")->setDescription("Detalle Nómina");

                $HojaTitulo = "Detalle Nómina";
                $HojaFilaInicio = 1;

                AgendaProceso::updateAgenda($IdAgenda, 16, 'Construyendo hoja: ' . $HojaTitulo);

                //$columnas = ColumnaNomina::getColunmaNominaTodoCobroId($cobro_id, "entrada");
                $columnas = ColumnaNomina::getColunmasNominaTodoCobroId($cobro_id, "entrada");
                $totalColumnas = $columnas->count();
                
                if($totalColumnas > 0)
                {

                    $hoja = $excel->getActiveSheet();
                    $hoja->setTitle(ucwords($HojaTitulo));

                    $select = NULL;
                    $iSe = 1;

                    $matrizValidacion = [];

                    foreach($columnas as $indice => $columna)
                    {
                        
                        if($columna->origen == 'fijo')
                        {
                            $nombre = str_replace($matrizBusqueda, $matrizReemplazo, $columna->titulo);
                        }elseif($columna->origen == 'tabla-auxiliar')
                        {
                            $nombre = str_replace($matrizBusqueda, $matrizReemplazo, $columna->titulo);                            
                        }else{
                            $nombre = $columna->nombre;
                        }

                        $matrizValidacion[$indice]['titulo'] = trim($columna->titulo_nomina);
                        $matrizValidacion[$indice]['nombre'] = trim($nombre);
                        $matrizValidacion[$indice]['largo'] = trim($columna->largo);

                        if($columna->origen == 'tabla-auxiliar')
                        {
                            $matrizValidacion[$indice]['formateo_salida'] = 'Tabla-Auxiliar';
                        }else
                        {
                            $matrizValidacion[$indice]['formateo_salida'] = trim($columna->formateo_salida);
                        }

                        $matrizValidacion[$indice]['formato'] = trim($columna->formato);
                        $matrizValidacion[$indice]['origen'] = trim($columna->origen);
                        $matrizValidacion[$indice]['valor_fijo'] = trim($columna->valor_fijo);
                        $matrizValidacion[$indice]['auxiliar_nombre'] = trim($columna->auxiliar_nombre);
                        $matrizValidacion[$indice]['auxiliar_campo'] = trim($columna->auxiliar_campo);
                        $matrizValidacion[$indice]['valor_matriz'] = trim($columna->valor_matriz);
                        
                        if($iSe == 1)
                        {
                            if($columna->origen == 'fijo' || $columna->origen == 'tabla-auxiliar')
                            {
                                if(empty($columna->valor_fijo))
                                {
                                    if(empty($columna->valor_fijo) || (strtolower($columna->valor_fijo) == 'null' || (strtolower($columna->valor_fijo) == 'nulo')))
                                    {
                                        $select .= "'' as " . $nombre;
                                    }else{
                                        $select .= "'".$columna->valor_fijo."' as " . $nombre . "";
                                    }
                                }else{
                                    $select .= "'".$columna->valor_fijo."' as " . $nombre . "";
                                }
                                if($columna->auxiliar_nombre)
                                {
                                    $select .= "" . $columna->auxiliar_nombre . "";
                                }

                            }else
                            {
                                $select .= "".$columna->nombre."";
                            }
                        }else
                        {
                            if($columna->origen == 'fijo' || $columna->origen == 'tabla-auxiliar')
                            {
                                if(empty($columna->valor_fijo))
                                {
                                    if(empty($columna->valor_fijo) || (strtolower($columna->valor_fijo) == 'null' || (strtolower($columna->valor_fijo) == 'nulo')))
                                    {
                                        $select .= ",'' as " . $nombre;
                                    }else{
                                        $select .= ",'".$columna->valor_fijo."' as " . $nombre . "";
                                    }
                                }else{
                                    $select .= ",'".$columna->valor_fijo."' as " . $nombre . "";
                                }

                            }else
                            {
                                $select .= ", ".$columna->nombre."";
                            }
                            if($columna->auxiliar_nombre)
                            {
                                $select .= ", " . $columna->auxiliar_nombre . "";
                            }
                        }

                        if($columna->nombre == 'rut')
                        {
                            $select .= " , dv";
                        }elseif($columna->nombre == 'rut_2')
                        {
                            $select .= " , dv_2";
                        }elseif($columna->nombre == 'rut_3')
                        {
                            $select .= " , dv_3";                
                        }

                        $iSe++;
                    }



                    $fila = $HojaFilaInicio;
                    //Se imprimen los títulos de la nómina
                    for($i = 0; $i < count($matrizValidacion) ; $i++)
                    {
                        $hoja->setCellValue(ExcelHelpers::columnaFila($i, $fila) , $matrizValidacion[$i]['titulo']);    
                    }

                    $autoIncrement = 1;
                    $detalles = [];

                    $detalles = Deuda::select(DB::Raw($select))
                                        ->where("deudas.cobro_id", "=", $cobro_id)
                                        ->where($MatrizWhere)
                                        ->offset($limitIninio)
                                        ->limit($limitCantidad)
                                        ->get()
                                        ->toArray();

                    //Se imprime el detalle de la query
                    for($d = 0 , $fila = ($fila+1); $d < count($detalles) ; $d++, $fila++ )
                    {
                        for($i = 0; $i < count($matrizValidacion) ; $i++)
                        {
                            $Titulo = $matrizValidacion[$i]['titulo'];
                            $Nombre = $matrizValidacion[$i]['nombre'];
                            $FormateoSalida = $matrizValidacion[$i]['formateo_salida'];
                            $FormatoSalida = $matrizValidacion[$i]['formato'];
                            $AuxiliarNombre = $matrizValidacion[$i]['auxiliar_nombre'];
                            $AuxiliarCampo = $matrizValidacion[$i]['auxiliar_campo'];
                            $ValorFijo = $matrizValidacion[$i]['valor_fijo'];
                            $ValorMatriz = $matrizValidacion[$i]['valor_matriz'];

                            if($Nombre == 'rut')
                            {
                                $dvNom = 'dv';
                            }elseif($Nombre == 'rut_2')
                            {
                                $dvNom = 'dv_2';
                            }elseif($Nombre == 'rut_3')
                            {
                                $dvNom = 'dv_3';
                            }

                            if(array_key_exists($Nombre, $detalles[$d]) == 1)
                            {
                                $valor = $detalles[$d][$Nombre];
                            }

                            if(strtolower($valor) == "null" || strtolower($valor) == "nulo"){

                                $valor = "";
                                $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');

                            }elseif(empty($valor)){

                                if(!empty($ValorFijo))
                                {
                                    $valor = $ValorFijo;
                                }else{
                                    $valor = "";
                                }

                                $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');

                            }elseif($FormateoSalida == '9999999-0'){

                                $valor = $detalles[$d][$Nombre] . '-' . ucwords($detalles[$d][$dvNom]);
                                $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');

                            }elseif($FormateoSalida == '99999990'){

                                $valor = $detalles[$d][$Nombre] . ucwords($detalles[$d][$dvNom]);
                                $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');

                            }elseif($FormateoSalida == 'Mayúscula'){

                                $valor = strtoupper($detalles[$d][$Nombre]);
                                $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');

                            }elseif($FormateoSalida == 'Minúscula'){

                                $valor = strtolower($detalles[$d][$Nombre]);
                                $hoja->setCellValue(ExcelHelpers::columnaFila($i, $fila), $valor);

                            }elseif($FormateoSalida == 'Primera-Mayúscula'){

                                $valor = ucfirst($detalles[$d][$Nombre]);
                                $hoja->setCellValue(ExcelHelpers::columnaFila($i, $fila), $valor);

                            }elseif($FormateoSalida == 'Primeras-Mayúsculas'){

                                $valor = ucwords($detalles[$d][$Nombre]);
                                $hoja->setCellValue(ExcelHelpers::columnaFila($i, $fila), $valor);

                            }elseif($FormateoSalida == 'DDMMAAAA'){

                                if($ValorFijo == '30-d')
                                {
                                    $valor = \Carbon\Carbon::parse($detalles[$d][$Nombre])->endOfMonth()->format('d-m-Y');
                                }else
                                {                                
                                    $valor = \Carbon\Carbon::parse($detalles[$d][$Nombre])->format('dmY');
                                }
                                if($FormatoSalida == 'texto')
                                {
                                    $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');
                                }else
                                {
                                    $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 'd');
                                    $hoja->getStyle(ExcelHelpers::columnaFila($i, $fila))->getNumberFormat()->setFormatCode('ddmmyyyy');
                                }
                            }elseif($FormateoSalida == 'AAAAMMDD'){

                                if($ValorFijo == '30-d')
                                {
                                    $valor = \Carbon\Carbon::parse($detalles[$d][$Nombre])->endOfMonth()->format('d-m-Y');
                                }else
                                {                                
                                    $valor = \Carbon\Carbon::parse($detalles[$d][$Nombre])->format('Ymd');
                                }
                                if($FormatoSalida == 'texto')
                                {
                                    $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');
                                }else
                                {
                                    $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 'd');
                                    $hoja->getStyle(ExcelHelpers::columnaFila($i, $fila))->getNumberFormat()->setFormatCode('yyyymmdd');
                                }                                

                            }elseif($FormateoSalida == 'AAAA-MM-DD'){

                                if($ValorFijo == '30-d')
                                {
                                    $valor = \Carbon\Carbon::parse($detalles[$d][$Nombre])->endOfMonth()->format('d-m-Y');
                                }else
                                {                                
                                    $valor = \Carbon\Carbon::parse($detalles[$d][$Nombre])->format('Y-m-d');
                                }
                                if($FormatoSalida == 'texto')
                                {
                                    $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');
                                }else
                                {
                                    $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 'd');
                                    $hoja->getStyle(ExcelHelpers::columnaFila($i, $fila))->getNumberFormat()->setFormatCode('yyyy-mm-dd');
                                }
                            }elseif($FormateoSalida == 'AAAA/MM/DD'){

                                if($ValorFijo == '30-d')
                                {
                                    $valor = \Carbon\Carbon::parse($detalles[$d][$Nombre])->endOfMonth()->format('d-m-Y');
                                }else
                                {
                                    $valor = \Carbon\Carbon::parse($detalles[$d][$Nombre])->format('Y/m/d');
                                }
                                if($FormatoSalida == 'texto')
                                {
                                    $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');
                                }else
                                {
                                    $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 'd');
                                    $hoja->getStyle(ExcelHelpers::columnaFila($i, $fila))->getNumberFormat()->setFormatCode('yyyy/mm/dd');
                                }                                                                                          
                            }elseif($FormateoSalida == 'DD-MM-AAAA'){
                                
                                if($ValorFijo == '30-d')
                                {
                                    $valor = \Carbon\Carbon::parse($detalles[$d][$Nombre])->endOfMonth()->format('d-m-Y');
                                }else
                                {
                                    $valor = \Carbon\Carbon::parse($detalles[$d][$Nombre])->format('d-m-Y');

                                }
                                if($FormatoSalida == 'texto')
                                {
                                    $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');
                                }else
                                {
                                    $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 'd');
                                    $hoja->getStyle(ExcelHelpers::columnaFila($i, $fila))->getNumberFormat()->setFormatCode('dd-mm-yyyy');                                
                                }
                            }elseif($FormateoSalida == 'DD/MM/AAAA'){

                                if($ValorFijo == '30-d')
                                {
                                    $valor = \Carbon\Carbon::parse($detalles[$d][$Nombre])->endOfMonth()->format('d-m-Y');
                                }else
                                {                                
                                    $valor = \Carbon\Carbon::parse($detalles[$d][$Nombre])->format('d/m/Y');
                                }
                                if($FormatoSalida == 'texto')
                                {
                                    $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');
                                }else
                                {
                                    $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 'd');
                                    $hoja->getStyle(ExcelHelpers::columnaFila($i, $fila))->getNumberFormat()->setFormatCode('dd/mm/yyyy');
                                }                                
                            }elseif($FormateoSalida == 'AutoIncremento'){

                                $valor = $autoIncrement;
                                $hoja->setCellValue(ExcelHelpers::columnaFila($i, $fila), $valor);

                            }elseif($FormateoSalida == '99.999.999'){

                                $valor = number_format($detalles[$d][$Nombre], 0, ',', '.');
                                $hoja->setCellValue(ExcelHelpers::columnaFila($i, $fila), $valor);
                            }elseif($FormateoSalida == '9999999999'){

                                $valor = $detalles[$d][$Nombre];
                                $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 'n');
                                $hoja->getStyle(ExcelHelpers::columnaFila($i, $fila))->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER);
                                
                            }elseif($FormateoSalida == '99,999,999'){

                                $valor = number_format($detalles[$d][$Nombre], 0, '.', ',');
                                $hoja->setCellValue(ExcelHelpers::columnaFila($i, $fila), $valor);

                            }elseif($FormateoSalida == 'Decimal'){

                                $decimal = (empty($ValorFijo)) ? 2 : (int)$ValorFijo;
                                $valor = number_format($detalles[$d][$Nombre], $decimal, '.', '');
                                $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');
   
                            }elseif($FormateoSalida == 'ConvertirUF'){

                                if(($ValorFijo*1) > 0)
                                {
                                    $fecha = date("Y-m-".$ValorFijo);
                                
                                }elseif(($ValorFijo*1) < 0)
                                {
                                    $fecha = date("Y-m-".abs($ValorFijo));
                                    $fecha = date('Y-m-d', strtotime('-1 month', strtotime($fecha)));

                                }

                                $valorUF = (double)$ufs[$fecha];
                                $valorActual = $detalles[$d][$Nombre];
                                $valorFinal = number_format($valorActual / $valorUF, 4, '.', ',');
                                $valor = $valorFinal;
                                $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');

                            }elseif($FormateoSalida == 'Campo-Calculado'){

                                $valor = $detalles[$d][$Nombre];
                                $hoja->setCellValue(ExcelHelpers::columnaFila($i, $fila), $valor);                                
                            
                            }elseif($FormateoSalida == 'Tabla-Auxiliar'){
                                
                                $KeyAuxVal = strtoupper($detalles[$d][$AuxiliarNombre]);
                                if(!empty($KeyAuxVal))
                                {
                                    if(array_key_exists($KeyAuxVal, $matrizTablaAuxiliar) == 1)
                                    {
                                        $valor = $matrizTablaAuxiliar[$KeyAuxVal][$AuxiliarCampo];
                                    }else{
                                        $valor = 'No existe Key';
                                    }

                                }else{
                                    $valor = 'No existe Key Auxiliar'; 
                                }

                                $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');

                            }elseif($FormateoSalida == 'MatrizRangoValores'){

                                
                                $prorrateoMatriz = (!empty($detalles[$d]['prorrateo_matriz'])) ? explode(":", $detalles[$d]['prorrateo_matriz']) : NULL;
                                $arrayRangos = (!empty($ValorMatriz)) ? explode(":", $ValorMatriz) : NULL;
                                $keyRango = NULL;
                                $valorPrima = $detalles[$d][$Nombre];

                                foreach($arrayRangos as $z => $value)
                                {
                                    $anterior = ($z == 0) ? 0 : $arrayRangos[$z-1];
                                    $actual = $value;
                                    if(($valorPrima > $anterior) && ($valorPrima <= $actual))
                                    {
                                        $keyRango = $z;
                                    }
                                }
                                $decimal = (empty($ValorFijo)) ? 2 : (int)$ValorFijo;
                                $valor = number_format($prorrateoMatriz[$keyRango], $decimal, '.', '');
                                $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');

                            }else{

                                if(array_key_exists($Nombre, $detalles[$d]) == 1)
                                {
                                    $valor = $detalles[$d][$Nombre];
                                }
                                if(strtolower($valor) == "null" || strtolower($valor) == "nulo" || empty($valor))
                                {
                                    $hoja->setCellValue(ExcelHelpers::columnaFila($i, $fila), "");
                                }else{
                                    $hoja->setCellValue(ExcelHelpers::columnaFila($i, $fila), $valor);
                                }

                            }

                        }
                        $autoIncrement++;
                    }
                    
                    //Genero el ancho de las columnas de la hoja
                    for($i = 0; $i < count($matrizValidacion) ; $i++)
                    {
                        $Letra = Texto::letra($i);
                        $excel->getActiveSheet()->getColumnDimension($Letra)->setAutoSize(true);
                    }

                    $contarHojas++;
                }
                            
            AgendaProceso::updateAgenda($IdAgenda, 16, 'Escribiendo archivo excel: ' . $archivo);

            $writer = IOFactory::createWriter($excel, 'Xlsx');
            $rutaGuardado = $storage.$archivo;
            $writer->save($rutaGuardado);
            $disk->put($rutaDisco.$archivo, Storage::disk('public')->get($archivo));
            unlink($rutaGuardado);
            
            $msj  = 'Proceso finalizado con éxito, se procesaron '.$contarHojas.' hoja(s).';
            $msj .= "<br /><br />";
            $msj .= "<p><a class='btn btn-success-light' href='".route('descargas.storage',['idNomina='.$cobro_id, 'archivo='.$archivo, 'ruta='.$rutaDisco])."' target='_blank'>Descargar: ".$archivo."</a></p>";
            AgendaProceso::updateAgenda($IdAgenda, 7, $msj);
                

        }catch(Exception $e)
        {

            $msj = 'Error: ' . $e->getMessage(). '<br> Line: '.$e->getLine(). '<br> Archivo: '.$e->getFile();
            AgendaProceso::updateAgenda($IdAgenda, 17, $msj);

        }
    }

    public function exportarReporteSeguro(int $IdAgenda, string|null $MatrizWhere)
    {
        ini_set('memory_limit', '2024M');

        AgendaProceso::updateAgenda($IdAgenda, 16, 'Inicia proceso.');

        $disk = Storage::class;

        $idDiscoAlmacenamiento = ConfiguracionesGlobal::getConfiguracionAtributo('idDiscoAlmacenamientoReportes');

        if(empty($idDiscoAlmacenamiento) || !is_numeric($idDiscoAlmacenamiento))
        {
            AgendaProceso::updateAgenda($IdAgenda, 16, 'Error: el Id del disco de almacenamiento está vacío, debes configurarlo.');
            return false;
        }
        
        $respuestaDisco = $this->getDiscoById($idDiscoAlmacenamiento);
        $disk = $respuestaDisco['disk'];
        $rutaDisco = $respuestaDisco['ruta'];

        if(empty($rutaDisco))
        {
            AgendaProceso::updateAgenda($IdAgenda, 16, 'Error: La ruta del disco de almacenamiento está vacío, debes configurarlo.');
            return false;
        }

        $separador = ";";
        $storage = storage_path("app/public/");
        $archivo = "Reporte_Seguro_".$IdAgenda."_".date("YmdHis").".txt";
        $MatrizWhere = json_decode($MatrizWhere);

        $nominas = (isset($MatrizWhere->nominas)) ? $MatrizWhere->nominas : [];
        $polizas = (isset($MatrizWhere->polizas)) ? $MatrizWhere->polizas : [];
        $periodos = (isset($MatrizWhere->periodos)) ? $MatrizWhere->periodos : [];
        $anio = (isset($MatrizWhere->anio)) ? $MatrizWhere->anio : NULL;
        $fechaUf = (isset($MatrizWhere->fecha_uf)) ? $MatrizWhere->fecha_uf : NULL;
        $valorUf = (isset($MatrizWhere->valor_uf)) ? $MatrizWhere->valor_uf : 1;

        $select = [
            "deudas.id", 
            "deudas.periodo", 
            "deudas.poliza",
            "deudas.rut", 
            "deudas.dv", 
            "deudas.rut_2",
            "deudas.dv_2",
            "deudas.nombres", 
            "deudas.apellidos_1", 
            "deudas.apellidos_2",
            "deudas.disponible_1",
            "deudas.fecha_1",
            "deudas.folio_documento",
            "deudas.numero_documento",
            "deudas.cobro_id",

            //Fechas de Vigencias
            "deudas.fecha_2",
            "deudas.fecha_3",
            "deudas.fecha_respuesta",

            "polizas.intermediario_rut",
            "polizas.intermediario_dv",
            "polizas.intermediario_nombre",

            "poliza_grupos.codigo_fecu",
            "poliza_grupos.cobertura_codigo",

            //Importe de Prima
            "deudas.decimal_1",
            "deudas.decimal_6",
            "poliza_grupos.prima",
            "poliza_grupos.prorrateo",
            "poliza_grupos.prorrateo_matriz",
            
            //Suma Asegurada
            "deudas.decimal_1",
            "deudas.decimal_7",            
            "poliza_grupos.capital",
            "poliza_grupos.capital_tope",

            "deudas.agrupador_2",

        ];

        $contenido = NULL;
         
        try{

            AgendaProceso::updateAgenda($IdAgenda, 16, 'Seleccionando información');

            $detalles = Deuda::select($select)
                                    ->leftJoin("polizas", "polizas.codigo", "=", "deudas.poliza")
                                    ->rightJoin("poliza_grupos", "poliza_grupos.poliza_id", "=", "polizas.id")
                                    ->whereIn("deudas.cobro_id", $nominas)
                                    ->when(count($polizas) > 0, fn($query) =>
                                        $query->whereIn("deudas.poliza", $polizas)
                                    )
                                    ->when(count($periodos) > 0, fn($query) =>
                                        $query->whereIn("deudas.periodo", $periodos)
                                    )
                                    ->when(!empty($anio), fn($query) =>
                                        $query->where(DB::Raw(\App\Support\SqlCompat::formatoFecha("deudas.periodo", "YYYY")), "=", $anio)
                                    )
                                    ->orderBy('deudas.poliza', 'asc')
                                    ->orderBy('deudas.rut_2', 'asc')
                                    ->get();

            $totalRegistros = (!empty($detalles)) ? $detalles->count() : 0;
            
            AgendaProceso::updateAgenda($IdAgenda, 16, 'Se seleccionaron ' . $totalRegistros . ' registros');

            $contenido .= 'Periodo'. $separador;
            $contenido .= 'Rut_Partner'. $separador;
            $contenido .= 'DV_Partner'. $separador;
            $contenido .= 'Razon_Social'. $separador;
            $contenido .= 'Tipo_Persona_Contratante'. $separador;
            $contenido .= 'Rut_Contratante'. $separador;
            $contenido .= 'Dv_Contratante'. $separador;
            $contenido .= 'Nombre_Completo_Contratante'. $separador;
            $contenido .= 'Nombres_Contratante'. $separador;
            $contenido .= 'Apellido_Paterno_Contratante'. $separador;
            $contenido .= 'Apellido_Materno_Contratante'. $separador;
            $contenido .= 'País_Origen_Contratante'. $separador;
            $contenido .= 'Nacionalidad_Contratante'. $separador;
            $contenido .= 'Sexo_Contratante'. $separador;
            $contenido .= 'Fecha_Nacimiento_Contratante'. $separador;
            $contenido .= 'Razon_Social_Contratante'. $separador;
            $contenido .= 'Direccion_Contratante'. $separador;
            $contenido .= 'Comuna_Contratante'. $separador;
            $contenido .= 'Mail_Contratante'. $separador;
            $contenido .= 'Rut_Asegurado'. $separador;
            $contenido .= 'Dv_Asegurado'. $separador;
            $contenido .= 'Nombre_Completo_Asegurado'. $separador;
            $contenido .= 'Nombres_Asegurado'. $separador;
            $contenido .= 'Apellido_Paterno_Asegurado'. $separador;
            $contenido .= 'Apellido_Materno_Asegurado'. $separador;
            $contenido .= 'País_Origen_Asegurado'. $separador;
            $contenido .= 'Nacionalidad_Asegurado'. $separador;
            $contenido .= 'Sexo_Asegurado'. $separador;
            $contenido .= 'Fecha_Nacimiento_Asegurado'. $separador;
            $contenido .= 'Razon_Social_Asegurado'. $separador;
            $contenido .= 'Direccion_Asegurado'. $separador;
            $contenido .= 'Comuna_Asegurado'. $separador;
            $contenido .= 'Mail_Asegurado'. $separador;
            $contenido .= 'Rut_Pagador'. $separador;
            $contenido .= 'Dv_Pagador'. $separador;
            $contenido .= 'Nombre_Completo_Pagador'. $separador;
            $contenido .= 'Nombres_Pagador'. $separador;
            $contenido .= 'Apellido_Paterno_Pagador'. $separador;
            $contenido .= 'Apellido_Materno_Pagador'. $separador;
            $contenido .= 'País_Origen_Pagador'. $separador;
            $contenido .= 'Nacionalidad_Pagador'. $separador;
            $contenido .= 'Sexo_Pagador'. $separador;
            $contenido .= 'Fecha_Nacimiento_Pagador'. $separador;
            $contenido .= 'Razon_Social_Pagador'. $separador;
            $contenido .= 'Direccion_Pagador'. $separador;
            $contenido .= 'Comuna_Pagador'. $separador;
            $contenido .= 'Mail_Pagador'. $separador;
            $contenido .= 'Rut_Beneficiario'. $separador;
            $contenido .= 'Dv_Beneficiario'. $separador;
            $contenido .= 'Nombre_Completo_Beneficiario'. $separador;
            $contenido .= 'Nombres_Beneficiario'. $separador;
            $contenido .= 'Apellido_Paterno_Beneficiario'. $separador;
            $contenido .= 'Apellido_Materno_Beneficiario'. $separador;
            $contenido .= 'País_Origen_Beneficiario'. $separador;
            $contenido .= 'Nacionalidad_Beneficiario'. $separador;
            $contenido .= 'Sexo_Beneficiario'. $separador;
            $contenido .= 'Fecha_Nacimiento_Beneficiario'. $separador;
            $contenido .= 'Razon_Social_Beneficiario'. $separador;
            $contenido .= 'Direccion_Beneficiario'. $separador;
            $contenido .= 'Direccion_Beneficiario'. $separador;
            $contenido .= 'Mail_Beneficiario'. $separador;
            $contenido .= 'Numero_Poliza'. $separador;
            $contenido .= 'Numero_Propuesta'. $separador;
            $contenido .= 'Fecha_Inicio _Vigencia'. $separador;
            $contenido .= 'Fecha_Termino_Vigencia'. $separador;
            $contenido .= 'Plan_Tecnico'. $separador;
            $contenido .= 'Tipo_Endoso'. $separador;
            $contenido .= 'Monto_Asegurado'. $separador;
            $contenido .= 'Valor_Prima_Emitida'. $separador;
            $contenido .= 'Moneda_Prima_Emitida'. $separador;
            $contenido .= 'Numero_Cuotas_Prima'. $separador;
            $contenido .= 'Fecha_Pago_Cuota_Prima'. $separador;
            $contenido .= 'Valor_Cuota_Prima'. $separador;
            $contenido .= 'Moneda_Cuota_Prima'. $separador;
            $contenido .= 'Tipo_Producto'. $separador;
            $contenido .= 'Saldo_Insoluto'. $separador;
            $contenido .= 'Numero_Credito'. $separador;
            $contenido .= 'Monto_Inicial_Credito'. $separador;
            $contenido .= 'Numero_Cuota_Paga'. $separador;
            $contenido .= 'Codigo_Cobertura'. $separador;
            $contenido .= 'Ramo_FECU'. $separador;
            $contenido .= PHP_EOL;

            //$contenidoSave = mb_convert_encoding($contenido, 'UTF-8', 'Windows-1252');
            $contenidoSave = $contenido;            
            file_put_contents($storage.$archivo, $contenidoSave, FILE_APPEND);

            $contenido = NULL;

            AgendaProceso::updateAgenda($IdAgenda, 16, 'Inicia escritura del archivo');

            $matrizSexo = ["F" => "F", "f" => "F", "femenino" => "F", "M" => "M", "m" => "M", "masculino" => "M", NULL => NULL, "" => NULL];
                        
            //Importe de Prima
            $var_163 = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 29, 33, 34, 35, 36, 37, 38, 39, 40, 44, 45, 47];//Prorrateo
            $var_157 = [30, 41, 42, 43];//decimal_6
            $var_244 = [31, 32];//prima
            $var_94 = [46, 48];//decimal_1

            //Suma Asegurada
            $var_164 = [1, 2, 5, 9, 10, 11, 12, 13, 25, 27, 28, 30, 31, 32, 42, 43, 44, 45, 47];
            $var_165 = [6, 7, 14, 15, 16, 20, 21, 22, 23, 17, 18, 19, 24, 26, 29];
            $var_094 = [46, 48];

            //Fecha Inicio y Término
            $var_fecha2 = [25, 42, 43, 44];
            $var_periodo = [30];

            $var_fecha3 = [25];
            $var_fechaRespuesta = [30, 42, 43, 44];
            $var_fechaUltimoDia = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 26, 27, 28, 29, 31, 32, 35, 38, 45, 46, 47, 48];

            $var_numeroDocumento = [43,44];
            $var_folioDocumento = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 28, 29, 30, 31, 32, 33, 34, 35, 36, 37, 38, 41, 42, 45, 46, 47, 48, 49];

            $montoAsegurado = 0;

            foreach($detalles as $detalle)
            {
           
                $cobroId = $detalle->cobro_id;
                $periodo = $detalle->periodo;
                $rut_2 = $detalle->rut_2;
                $dv_2 = Str::upper($detalle->dv_2);
                //$poliza = $detalle->poliza;
                $poliza = $detalle->agrupador_2;
                $nombres = Str::ucfirst($detalle->nombres);
                $apellidos_1 = Str::ucfirst($detalle->apellidos_1);
                $apellidos_2 = Str::ucfirst($detalle->apellidos_2);
                $nombreCompleto = $nombres .' '. $apellidos_1.' '.$apellidos_2;
                $disponible_1 = $matrizSexo[$detalle->disponible_1];
                $fecha_1 = $detalle->fecha_1;
                $numero_documento = $detalle->numero_documento;
                $folio_documento = $detalle->folio_documento;
                $intermediario_rut = $detalle->intermediario_rut;
                $intermediario_dv = Str::upper($detalle->intermediario_dv);
                $intermediario_nombre = Str::ucfirst($detalle->intermediario_nombre);
                $codigoCobertura = $detalle->cobertura_codigo;
                $ramoFECU = $detalle->codigo_fecu;

                //Importe de Prima
                $decimal_1 = $detalle->decimal_1;
                $decimal_6 = $detalle->decimal_6;
                $prima = $detalle->prima;
                $prorrateo = $detalle->prorrateo;
            
                //Suma Asegurada
                $decimal_1 = $detalle->decimal_1;
                $decimal_7 = $detalle->decimal_7;
                $capital = $detalle->capital;
                $capital_tope = $detalle->capital_tope;

                $prorrateo_matriz = $detalle->prorrateo_matriz;

                $fecha_2 = $detalle->fecha_2;
                $fecha_3 = $detalle->fecha_3;
                $fecha_respuesta = $detalle->fecha_respuesta;
                $fechaUltimaoDia = \Carbon\Carbon::parse($periodo)->endOfMonth()->format("Y-m-d");

                if(in_array($cobroId, $var_163))
                {
                    $factor_prorrateo = ($prorrateo / 100);
                    $importePrima = $decimal_6 * $factor_prorrateo;//163
                
                }elseif(in_array($cobroId, $var_157))
                {

                    $importePrima = $decimal_6;//157

                }elseif(in_array($cobroId, $var_244))
                {

                    $importePrima = $prima;//244
                    
                }elseif(in_array($cobroId, $var_94))
                {

                    $importePrima = 0.00000000;//94    
                    $prorrateoMatriz = (!empty($prorrateo_matriz)) ? explode(":", $prorrateo_matriz) : NULL;
                    if(!empty($ValorMatriz))
                    {
                        $arrayRangos = (!empty($ValorMatriz)) ? explode(":", $ValorMatriz) : NULL;
                        $keyRango = NULL;
                        $valorPrima = number_format($decimal_1, 2, '.', '');
    
                        foreach($arrayRangos as $z => $value)
                        {
                            $keyRango = NULL;
                            $anterior = ($z == 0) ? 0 : $arrayRangos[$z-1];
                            $actual = $value;
                            if(($valorPrima > $anterior) && ($valorPrima <= $actual))
                            {
                                $keyRango = $z;
                                break;
                            }
                        }
    
                        $importePrima = ($keyRango != '') ? $prorrateoMatriz[$keyRango] : $prorrateoMatriz[0];                        
                    }

                }

                if(in_array($cobroId, $var_164))
                {

                    $montoAsegurado = $decimal_7;//164

                }elseif(in_array($cobroId, $var_165))
                {

                    $montoAsegurado = $capital;//165

                }elseif(in_array($cobroId, $var_094))
                {

                    $montoAsegurado = $decimal_1;//94                    
                
                }

                $montoAsegurado = round($montoAsegurado / $valorUf, 2);
                $importePrima = round($importePrima / $valorUf, 4);

                if(in_array($cobroId, $var_fecha2))
                {
                    $fechInicioVigencia = $fecha_2;

                }elseif(in_array($cobroId, $var_periodo))
                {

                    $fechInicioVigencia = $periodo;                    
                
                }else
                {
                
                    $fechInicioVigencia = $periodo;

                }

                if(in_array($cobroId, $var_fecha3))
                {
                    $fechTerminoVigencia = $fecha_3;

                }elseif(in_array($cobroId, $var_fechaRespuesta))
                {

                    $fechTerminoVigencia = $fecha_respuesta;

                }elseif(in_array($cobroId, $var_fechaUltimoDia))
                {

                    $fechTerminoVigencia = $fechaUltimaoDia;                                        
                }else
                {
                    $fechTerminoVigencia = $periodo;
                }
                
                if(in_array($cobroId, $var_numeroDocumento))
                {
                    $numeroCredito = $numero_documento;

                }elseif(in_array($cobroId, $var_folioDocumento))
                {

                    $numeroCredito = $folio_documento;
                }else{
                    $numeroCredito = NULL;
                }

                $importePrima = round($importePrima, 4);
                $montoAsegurado = round($montoAsegurado, 2);

                $contenido .= $periodo . $separador;//Periodo
                $contenido .= $intermediario_rut . $separador;//Rut_Partner
                $contenido .= $intermediario_dv . $separador;//DV_Partner
                $contenido .= $intermediario_nombre . $separador;//Razon_Social
                $contenido .= 'Persona Natural' . $separador;//Tipo_Persona_Contratante
                $contenido .= $rut_2 . $separador;//Rut_Contratante
                $contenido .= $dv_2 . $separador;//Dv_Contratante
                $contenido .= $nombreCompleto . $separador;//Nombre_Completo_Contratante
                $contenido .= $nombres . $separador;//Nombres_Contratante
                $contenido .= $apellidos_1 . $separador;//Apellido_Paterno_Contratante
                $contenido .= $apellidos_2 . $separador;//Apellido_Materno_Contratante
                $contenido .= 'CL' . $separador;//País_Origen_Contratante
                $contenido .= 'CL' . $separador;//Nacionalidad_Contratante
                $contenido .= $disponible_1 . $separador;//Sexo_Contratante
                $contenido .= $fecha_1 . $separador;//Fecha_Nacimiento_Contratante
                $contenido .= '' . $separador;//Razon_Social_Contratante
                $contenido .= '' . $separador;//Direccion_Contratante
                $contenido .= '' . $separador;//Comuna_Contratante
                $contenido .= '' . $separador;//Mail_Contratante
                $contenido .= $rut_2 . $separador;//Rut_Asegurado
                $contenido .= $dv_2 . $separador;//Dv_Asegurado
                $contenido .= $nombreCompleto . $separador;//Nombre_Completo_Asegurado
                $contenido .= $nombres . $separador;//Nombres_Asegurado
                $contenido .= $apellidos_1 . $separador;//Apellido_Paterno_Asegurado
                $contenido .= $apellidos_2 . $separador;//Apellido_Materno_Asegurado
                $contenido .= 'CL' . $separador;//País_Origen_Asegurado
                $contenido .= 'CL' . $separador;//Nacionalidad_Asegurado
                $contenido .= $disponible_1 . $separador;//Sexo_Asegurado
                $contenido .= $fecha_1 . $separador;//Fecha_Nacimiento_Asegurado
                $contenido .= '' . $separador;//Razon_Social_Asegurado
                $contenido .= '' . $separador;//Direccion_Asegurado
                $contenido .= '' . $separador;//Comuna_Asegurado
                $contenido .= '' . $separador;//Mail_Asegurado
                $contenido .= $rut_2 . $separador;//Rut_Pagador
                $contenido .= $dv_2 . $separador;//Dv_Pagador
                $contenido .= $nombreCompleto . $separador;//Nombre_Completo_Pagador
                $contenido .= $nombres . $separador;//Nombres_Pagador
                $contenido .= $apellidos_1 . $separador;//Apellido_Paterno_Pagador
                $contenido .= $apellidos_2 . $separador;//Apellido_Materno_Pagador
                $contenido .= 'CL' . $separador;//País_Origen_Pagador
                $contenido .= 'CL' . $separador;//Nacionalidad_Pagador
                $contenido .= $disponible_1 . $separador;//Sexo_Pagador
                $contenido .= $fecha_1 . $separador;//Fecha_Nacimiento_Pagador
                $contenido .= '' . $separador;//Razon_Social_Pagador
                $contenido .= '' . $separador;//Direccion_Pagador
                $contenido .= '' . $separador;//Comuna_Pagador
                $contenido .= '' . $separador;//Mail_Pagador
                $contenido .= $rut_2 . $separador;//Rut_Beneficiario
                $contenido .= $dv_2 . $separador;//Dv_Beneficiario
                $contenido .= $nombreCompleto . $separador;//Nombre_Completo_Beneficiario 
                $contenido .= $nombres . $separador;//Nombres_Beneficiario
                $contenido .= $apellidos_1 . $separador;//Apellido_Paterno_Beneficiario
                $contenido .= $apellidos_2 . $separador;//Apellido_Materno_Beneficiario
                $contenido .= 'CL' . $separador;//País_Origen_Beneficiario
                $contenido .= 'CL' . $separador;//Nacionalidad_Beneficiario
                $contenido .= $disponible_1 . $separador;//Sexo_Beneficiario
                $contenido .= $fecha_1 . $separador;//Fecha_Nacimiento_Beneficiario
                $contenido .= '' . $separador;//Razon_Social_Beneficiario
                $contenido .= '' . $separador;//Direccion_Beneficiario
                $contenido .= '' . $separador;//Direccion_Beneficiario
                $contenido .= '' . $separador;//Mail_Beneficiario
                $contenido .= $poliza . $separador;//Numero_Poliza
                $contenido .= $numeroCredito . $separador;//Numero_Propuesta
                $contenido .= $fechInicioVigencia . $separador;//Fecha_Inicio _Vigencia
                $contenido .= $fechTerminoVigencia . $separador;//Fecha_Termino_Vigencia
                $contenido .= '' . $separador;//Plan_Tecnico
                $contenido .= '' . $separador;//Tipo_Endoso
                $contenido .= $montoAsegurado . $separador;//Monto_Asegurado
                $contenido .= $importePrima . $separador;//Valor_Prima_Emitida
                $contenido .= 'UF' . $separador;//Moneda_Prima_Emitida
                $contenido .= '1' . $separador;//Numero_Cuotas_Prima
                $contenido .= '' . $separador;//Fecha_Pago_Cuota_Prima
                $contenido .= $importePrima . $separador;//Valor_Cuota_Prima
                $contenido .= 'UF' . $separador;//Moneda_Cuota_Prima
                $contenido .= 'Vida' . $separador;//Tipo_Producto
                $contenido .= '' . $separador;//Saldo_Insoluto
                $contenido .= $numeroCredito . $separador;//Numero_Credito
                $contenido .= '' . $separador;//Monto_Inicial_Credito
                $contenido .= '' . $separador;//Numero_Cuota_Paga
                $contenido .= $codigoCobertura . $separador;//Codigo_Cobertura
                $contenido .= $ramoFECU . $separador;//Ramo_FECU
                $contenido .= PHP_EOL;//SALTO_DE_LINEA

                //$contenidoSave = mb_convert_encoding($contenido, 'UTF-8', 'Windows-1252');
                $contenidoSave = $contenido;
                file_put_contents($storage.$archivo, $contenidoSave, FILE_APPEND);
                $contenido = NULL;

            }

            $save = $disk->put($rutaDisco.$archivo, Storage::disk('public')->get($archivo));
                    
            unlink($storage.$archivo);
            
            if($save === 1)
            {
                $msj  = 'Proceso finalizado con éxito.';
                $msj .= "<br /><br />";
                $msj .= "Se generó el archivo: " . $rutaDisco . $archivo;
                AgendaProceso::updateAgenda($IdAgenda, 7, $msj);                
            }else{
                $msj  = 'Proceso finalizado pero no se pudo crear el archivo en el el destino de almacenamiento.';
                AgendaProceso::updateAgenda($IdAgenda, 17, $msj);              
            }

        }catch(Exception $e)
        {

            $msj = 'Error: ' . $e->getMessage(). '<br> Line: '.$e->getLine(). '<br> Archivo: '.$e->getFile();
            AgendaProceso::updateAgenda($IdAgenda, 17, $msj);

        }

        ini_set('memory_limit', '2024M');
    }
    
    public function exportarReporteSeguroCmf(int $IdAgenda, string|null $MatrizWhere, int|null $limitDescarga, int|null $cobroId, int|null $informeId, int|null $limitIninio = 0)
    {

        /*

            NÚMERO DE PÓLIZAS CONTRATADAS EN EL PERIODO
            TOTAL DE PÓLIZAS VIGENTES
            NÚMERO DE ÍTEMS CONTRATADOS EN EL PERIODO
            NÚMERO DE ÍTEMS VIGENTES
            MONTO ASEGURADO AL TÉRMINO DEL PERIODO (UF)
            NÚMERO DE PÓLIZAS NO VIGENTES POR RAMO
            NÚMERO DE ASEGURADOS DEL PERIODO POR RAMO
            NÚMERO DE ASEGURADOS POR RAMO


        */

        ini_set('memory_limit', '4024M');

        $agenda = AgendaProceso::with(['user'])->where("id", "=", $IdAgenda)->first();
        $EmailUsers = [$agenda->user->email];

        $categoriaAgenda = 'exportar reporte seguro cmf';
        $ClienteApp = config('app.app_cliente');
        $Proceso = 'Generación de reporte de seguiro CMF';
        $Asunto = "Generación de reporte de seguiro CMF"; 
        $Tags = ["Reporte"];
        $limitCantidad = (empty($limitDescarga)) ? 25000 : $limitDescarga;

        $Titulo = "Inicio";
        $EstadoId = 16;
        $Mensaje = "Inicio del proceso de generación del reporte";
        $Contenido = ['Proceso: ', $Proceso, 'Mensaje: ', $Mensaje, 'Cliente: ', $ClienteApp];
        NotificacionesClass::enviarNotificacionProceso($cobroId, $Asunto, $Tags, $Contenido, $EmailUsers, $IdAgenda, $EstadoId, $Mensaje, $Titulo, $categoriaAgenda);


        $disk = Storage::class;
        $diskPublic= Storage::disk('public');
        $archivo = "Reporte_Segurro_CMF_".$IdAgenda."_".date("YmdHis").".xlsx";
        $MatrizWhere = json_decode($MatrizWhere);

        $nominas = (isset($MatrizWhere->nominas)) ? $MatrizWhere->nominas : [];
        $polizas = (isset($MatrizWhere->polizas)) ? $MatrizWhere->polizas : [];
        $periodos = (isset($MatrizWhere->periodos)) ? $MatrizWhere->periodos : [];
        $anio = (isset($MatrizWhere->anio)) ? $MatrizWhere->anio : NULL;


        $importador = Importador::with(['disco'])->where("ruta_vista", "=", "agenda.reporte.seguros.cmf.form")->first(); 
        $discoId = $importador->disco_id;

        if(empty($discoId))
        {
            $Titulo = "Error en disco conexión";
            $EstadoId = 17;
            $Mensaje = "No existe disco de conexión, crea un disco de conexión y asígnalo en el importador";
            $Contenido = ['Proceso: ', $Proceso, 'Mensaje: ', $Mensaje, 'Cliente: ', $ClienteApp];
            NotificacionesClass::enviarNotificacionProceso($cobroId, $Asunto, $Tags, $Contenido, $EmailUsers, $IdAgenda, $EstadoId, $Mensaje, $Titulo, $categoriaAgenda);
            return false;        
        }

        $respuestaDisco = $this->getDiscoById($discoId);
        $disk = $respuestaDisco['disk'];
        $rutaDisco = $respuestaDisco['ruta'];

        $select = [
            "deudas.id", 
            "deudas.periodo", 
            "deudas.poliza",
            "deudas.rut", 
            "deudas.dv", 
            "deudas.rut_2",
            "deudas.dv_2",
            "deudas.nombres", 
            "deudas.apellidos_1", 
            "deudas.apellidos_2",
            "deudas.disponible_1",
            "deudas.fecha_1",
            "deudas.numero_documento",
            "polizas.intermediario_rut",
            "polizas.intermediario_dv",
            "polizas.intermediario_nombre",

            //Importe de Prima
            "decimal_1",
            "decimal_6",
            "prima",

            //Suma Asegurada
            "capital",
            "decimal_1",
            "decimal_7",     
        ];

        AgendaProceso::updateAgenda($IdAgenda, 16, 'Seleccionando información', 'selección de datos', $categoriaAgenda);

        $detalles = Deuda::select($select)
                                        ->leftJoin("polizas", "polizas.codigo", "=", "deudas.poliza")
                                        ->leftJoin("poliza_grupos", "poliza_grupos.poliza_id", "=", "polizas.id")
                                        ->whereIn("deudas.cobro_id", $nominas)
                                        ->when(count($polizas) > 0, fn($query) =>
                                            $query->whereIn("deudas.poliza", $polizas)
                                        )
                                        ->when(count($periodos) > 0, fn($query) =>
                                            $query->whereIn("deudas.periodo", $periodos)
                                        )
                                        ->when(!empty($anio) && \App\Support\SqlCompat::driver() === 'mysql', fn($query) =>
                                            $query->where(DB::Raw("TO_CHART(deudas.periodo, 'YYYY')"), "=", $anio)
                                        )
                                        ->when(!empty($anio) && \App\Support\SqlCompat::driver() === 'pgsql', fn($query) =>
                                            $query->where(DB::Raw(\App\Support\SqlCompat::formatoFecha("deudas.periodo", "YYYY")), "=", $anio)
                                        )
                                        ->get();

        $totalRegistros = (!empty($detalles)) ? $detalles->count() : 0;
        
        AgendaProceso::updateAgenda($IdAgenda, 16, 'Se seleccionaron ' . $totalRegistros . ' registros', 'selección de datos', $categoriaAgenda);

        $styleCell = [
            'font' => [ 'bold' => false ],
            'fill' => [ 'fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F0FC73'] ],
        ];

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
        $excel->getProperties()->setCreator("K-LEU SpA")->setLastModifiedBy("K-LEU SpA")->setTitle("Excel-Detalle")->setSubject("Nómina-ID-".$cobroId)->setDescription("Nómina-ID-".$cobroId);
        
        $hoja1 = $excel->getActiveSheet();
        $hoja1->setTitle("Detalle");

        //Se imprimen los títulos de la nómina
        $hoja1->setCellValue(ExcelHelpers::columnaFila(0, 1), "Id Rendición");
        $hoja1->setCellValue(ExcelHelpers::columnaFila(1, 1), "Banco");
        $hoja1->setCellValue(ExcelHelpers::columnaFila(2, 1), "Cuenta");
        $hoja1->setCellValue(ExcelHelpers::columnaFila(3, 1), "Fecha Cartola");
        $hoja1->setCellValue(ExcelHelpers::columnaFila(4, 1), "N° Deposito");
        $hoja1->setCellValue(ExcelHelpers::columnaFila(5, 1), "Monto");
        $hoja1->setCellValue(ExcelHelpers::columnaFila(6, 1), "Tipo Deposito");
        $hoja1->setCellValue(ExcelHelpers::columnaFila(7, 1), "Canal");
        $hoja1->setCellValue(ExcelHelpers::columnaFila(8, 1), "Oficina");
        $hoja1->setCellValue(ExcelHelpers::columnaFila(9, 1), "Entrega");
        $hoja1->setCellValue(ExcelHelpers::columnaFila(10, 1), "Observación");
        $hoja1->setCellValue(ExcelHelpers::columnaFila(11, 1), "ID. Cliente");
        $hoja1->setCellValue(ExcelHelpers::columnaFila(12, 1), "Rendición");
        $hoja1->setCellValue(ExcelHelpers::columnaFila(13, 1), "Estado");
        $hoja1->setCellValue(ExcelHelpers::columnaFila(14, 1), "Comentario");

        
        AgendaProceso::updateAgenda($IdAgenda, 16, 'Inicia la construcción del reporte', 'generación excel', $categoriaAgenda);

        $fila = 1;
        //Se imprime el detalle de la query
        for($d = 0 , $fila = ($fila+1); $d < count($detalles) ; $d++, $fila++ ) {
            $hoja1->setCellValue(ExcelHelpers::columnaFila(0, $fila), $detalles[$d]['id_cliente'] );
            $hoja1->setCellValue(ExcelHelpers::columnaFila(1, $fila), $detalles[$d]['codigo_banco'] );
            $hoja1->setCellValue(ExcelHelpers::columnaFila(2, $fila), $detalles[$d]['cta_cte'] );
            $hoja1->setCellValue(ExcelHelpers::columnaFila(3, $fila), Carbon::parse($detalles[$d]['fecha_cartola'])->format('d-m-Y') );
            $hoja1->setCellValue(ExcelHelpers::columnaFila(4, $fila), substr($detalles[$d]['nro_deposito'], 0, 18) );
            $hoja1->setCellValue(ExcelHelpers::columnaFila(6, $fila), $detalles[$d]['tipo_deposito'] );
            $hoja1->setCellValue(ExcelHelpers::columnaFila(7, $fila), ucwords($detalles[$d]['proceso_carga']) . ' ' . ucwords($detalles[$d]['proceso']) );//G
            $hoja1->setCellValue(ExcelHelpers::columnaFila(8, $fila), $detalles[$d]['sucursal'] );
            $hoja1->setCellValue(ExcelHelpers::columnaFila(9, $fila), Carbon::parse($detalles[$d]['fecha_rendicion'])->format('dmY')  );//formatear
            $hoja1->setCellValue(ExcelHelpers::columnaFila(10, $fila), $detalles[$d]['codigo_personal'] );
            $hoja1->setCellValue(ExcelHelpers::columnaFila(11, $fila), $detalles[$d]['sucursal_codigo'] );//id_cliente
            $hoja1->setCellValue(ExcelHelpers::columnaFila(12, $fila), strtoupper($detalles[$d]['clasificacion']) );
            $hoja1->setCellValue(ExcelHelpers::columnaFila(13, $fila), strtoupper($detalles[$d]['titulo']) );
            $hoja1->setCellValue(ExcelHelpers::columnaFila(14, $fila), strtoupper($detalles[$d]['comentario']) );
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
        
        //Aplicar estilos
        $columnaFinal = 14;
        $hoja1->getStyle('A1:'.ExcelHelpers::columnaFila($columnaFinal, 1))->applyFromArray($styleHead);
        $hoja1->getStyle('A1:'.ExcelHelpers::columnaFila($columnaFinal, $fila-1))->applyFromArray($styleAllBordes);

        AgendaProceso::updateAgenda($IdAgenda, 16, 'Finaliza la construcción del reporte', 'generación excel', $categoriaAgenda);

        $writer = IOFactory::createWriter($excel, 'Xlsx');
        $rutaGuardado = $diskPublic->path($archivo);
        $writer->save($rutaGuardado);
        
        $disk->put($rutaDisco.$archivo, $diskPublic->get($archivo));

        $Titulo = "Finalización";
        $EstadoId = 7;
        $Mensaje = "Proceso finalizado con éxito, se genero el archivo <strong>$archivo</strong>, almacenado en la ruta <strong>$rutaDisco</strong>";
        $Contenido = ['Proceso: ', $Proceso, 'Mensaje: ', $Mensaje, 'Cliente: ', $ClienteApp];
        NotificacionesClass::enviarNotificacionProceso($cobroId, $Asunto, $Tags, $Contenido, $EmailUsers, $IdAgenda, $EstadoId, $Mensaje, $Titulo, $categoriaAgenda);
        return true;

    }
    
    public function descargarStorage()
    {
        $cobroId = request()->input('idNomina');
        $archivo = request()->input('archivo');
        $ruta = request()->input('ruta');
        $rutaDescarga = $ruta.$archivo;
        $disk = Storage::class;

        $cobro = Cobro::find($cobroId);

        if( $cobro->importar == 'sftp' ){

            $disk = Storage::build([
                'driver' => $cobro->importar,
                'host' => $cobro->disco_url,
                'username' => $cobro->disco_nombre,
                'password' => $cobro->disco_clave,
                'port' => 22,
                'root' => '',//$rutaS3
                'timeout' => 30,
            ]);

        }elseif( $cobro->importar == 's3' ){

            $disk = Storage::build([
                'driver' => $cobro->importar,
                'key' => $cobro->disco_key,
                'secret' => $cobro->disco_clave,
                'region' => $cobro->disco_region,
                'bucket' => $cobro->disco_nombre,
                'url' => $cobro->disco_url
            ]);

        }

        $existe = $disk->exists($rutaDescarga);

        if($existe)
        {
            return $disk->download($ruta.$archivo);

        }else
        {
            return redirect()->route('monitor.index')->with('mensaje', 'El archivo no se pudo encontrar.');
        }

    }
}
