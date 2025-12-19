<?php

namespace App\Http\Controllers;

use App\Class\BrevoComunicacion;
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
use App\Models\Disco;
use App\Models\EmailArchivo;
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

class ExportarExcelController extends Controller
{
    use DiscoConexion;

    public function reporteRendicion($idEncabezado)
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

    public function reporteRendicionMovil($idEncabezado)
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




        $excel->createSheet(1);
        $hoja2 = $excel->setActiveSheetIndex(1);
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
        $hoja2->getStyle('A1:'.ExcelHelpers::columnaFila($columnaFinal, 1))->applyFromArray($styleHead);
        $hoja2->getStyle('A1:'.ExcelHelpers::columnaFila($columnaFinal, $fila-1))->applyFromArray($styleAllBordes);


        if(count($redicionesExcep) > 0)
        {

            $excel->createSheet(2);
            $hoja3 = $excel->setActiveSheetIndex(2);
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

    public function reporteRendicionDomiciliaria($idEncabezado)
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

    public function reporteRendicionDinamica($idEncabezado)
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

    public function reporteUserCodigosFiltros($mostrando, $tipoAcceso, $UserId)
    {

        $archivo = "Códigos_Usuario_".$UserId.".xlsx";

        if($mostrando == 'no config')
        {

            $codigos = Deuda::select("deudas.".$tipoAcceso." as campo")
                            ->where("deudas.cobro_id", "=", 1)
                            ->whereNotExists(function ($query) use ($tipoAcceso) {
                                $query->from("user_codigos")->whereColumn("user_codigos.codigo", "deudas.".$tipoAcceso);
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
    
    public function descargar($excel, $archivo)
    {
        # Le pasamos la ruta de guardado
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename='.$archivo);
        header('Cache-Control: max-age=0');
        $writer = IOFactory::createWriter($excel, 'Xlsx');
        $writer->save('php://output');
    }

    static function descargarArchivo($rutaArchivo, $titulo)
    {
        return response()->download($rutaArchivo, $titulo);
    }
    
    public function descargaArchivoMail($idArchivo)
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
        $existe = $disk->exists($rutaDescarga);

        return $disk->download($rutaDescarga, $archivoNombre);
    }

    public function generarCartolaDelDia($fecha = NULL)
    {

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
                $archivo = "Cartola_".$cta_cte."_".$fechaDir.".xlsx";
                $directorio = $rutaDisco.$fechaDir."/";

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
                        'cobro_id' => $cobro_id
                    ];
        
                    BitacoraProceso::createBitacoraProceso($datoBitacoraProceso);

                    $contar++;
                }
            }
        }

        $mensaje = 'Ha finalizado el proceso de generación de cartola diaria, se generaron '.$contar.' cartolas.';

        $emailProceso->setContenidoValores(['Proceso: ', 'Generación de cartolas diarias', 'Fecha Cartola: ', $diaLaboral, 'Estado: ', $mensaje, 'Fecha: ', date('d-m-Y H:i:s'), 'Cliente: ', env('APP_CLIENTE')]);
        $emailProceso->setTo($email_user1);
        $emailProceso->enviarEmailBrevo();
        $emailProceso->setTo($email_user2);
        $emailProceso->enviarEmailBrevo();

        if($diaLaboral)
        {
            $this->generarCartolaDelDiaBancoChile($fecha);
        }

        return $contar;
    }

    public function generarCartolaDelDiaBancoChile($fecha = NULL)
    {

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
                $cobro_id =  $cartola->cobro_id;
                $archivo = "Cartola_".$cta_cte."_".$fechaDir.".xlsx";
                $directorio = "cartolas-fecha/".$fechaDir."/";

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
                        'cobro_id' => $cobro_id
                    ];
        
                    BitacoraProceso::createBitacoraProceso($datoBitacoraProceso);

                    $contar++;
                }
            }

        }

        $mensaje = 'Ha finalizado el proceso de generación de cartola diaria, se generaron '.$contar.' cartolas.';

        $emailProceso->setContenidoValores(['Proceso: ', 'Generación de cartolas diarias Banco Chile', 'Fecha Cartola: ', $diaLaboral, 'Estado: ', $mensaje, 'Fecha: ', date('d-m-Y H:i:s'), 'Cliente: ', env('APP_CLIENTE')]);
        $emailProceso->setTo($email_user1);
        $emailProceso->enviarEmailBrevo();
        $emailProceso->setTo($email_user2);
        $emailProceso->enviarEmailBrevo();

        return $contar;
    }

    public function reporteInformeDeuda($IdAgenda, $MatrizWhere, $limitDescarga, $cobro_id, $informeId, $limitIninio = 0)
    {
        ini_set('memory_limit', '5024M');

        AgendaProceso::updateAgenda($IdAgenda, 16, 'Inicia proceso.');

        $limitCantidad = (empty($limitDescarga)) ? 25000 : $limitDescarga;

        $ufs = [];
        $fechaini = date("Y-m-01");
        $fechaIniUf = date('Y-m-d', strtotime('-4 month', strtotime($fechaini)));
        $ufsSelects = Indicadore::where("codigo", "=", "uf")->where("fecha", ">=", $fechaIniUf)->get();
        $informe = ColumnaInforme::find($informeId);
        $informeHojasExcel = ColumnaInformeHoja::where('columna_informe_id', '=', $informeId)->get();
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
                            $hoja->setCellValue($celdaKey , $valorCelda);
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

                        $detalles = Deuda::select(DB::Raw($select), 'poliza_grupos.prorrateo_matriz')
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
                                $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');

                            }elseif($FormateoSalida == 'Minúscula')
                            {

                                $valor = strtolower($detalles[$d][$Nombre]);
                                $hoja->setCellValue(ExcelHelpers::columnaFila($i, $fila), $valor);

                            }elseif($FormateoSalida == 'Primera-Mayúscula')
                            {

                                $valor = ucfirst($detalles[$d][$Nombre]);
                                $hoja->setCellValue(ExcelHelpers::columnaFila($i, $fila), $valor);

                            }elseif($FormateoSalida == 'Primeras-Mayúsculas')
                            {

                                $valor = ucwords($detalles[$d][$Nombre]);
                                $hoja->setCellValue(ExcelHelpers::columnaFila($i, $fila), $valor);

                            }elseif($FormateoSalida == 'DDMMAAAA')
                            {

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
                            }elseif($FormateoSalida == 'AAAAMMDD')
                            {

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

                            }elseif($FormateoSalida == 'AAAA-MM-DD')
                            {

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
                            }elseif($FormateoSalida == 'AAAA/MM/DD')
                            {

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
                            }elseif($FormateoSalida == 'DD-MM-AAAA')
                            {
                                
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
                            }elseif($FormateoSalida == 'DD/MM/AAAA')
                            {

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

                                $decimal = (empty($ValorFijo)) ? 2 : (int)$ValorFijo;
                                $valor = number_format($detalles[$d][$Nombre], $decimal, '.', '');
                                $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');
   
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
                                    $valor = NULL;
                                }

                                $hoja->setCellValueExplicit(ExcelHelpers::columnaFila($i, $fila), $valor, 's');
                                unset($decimal, $prorrateoMatriz, $arrayRangos, $valorPrima, $keyRango);
                                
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

    public function reporteInformeDeudaDefault($IdAgenda, $MatrizWhere, $limitDescarga, $cobro_id, $limitIninio = 0)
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
