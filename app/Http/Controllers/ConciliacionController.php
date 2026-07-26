<?php

namespace App\Http\Controllers;

use App\Helpers\CajaHelpers;
use App\Helpers\ExcelHelpers;
use App\Helpers\Rut;
use App\Models\Bitacora;
use App\Models\BitacoraProceso;
use App\Models\BitacoraTipo;
use App\Models\Caja;
use App\Models\Cartola;
use App\Models\ComprobanteDetalle;
use App\Models\ComprobanteEncabezado;
use App\Models\Credito;
use App\Models\Debito;
use App\Models\Deuda;
use App\Models\GlosaHistorico;
use App\Models\Rendicion;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

class ConciliacionController extends Controller
{

    public function conciliacionAutomaticaGlosa($fecha_cartola)
    {
       
        set_time_limit(300000);

        Log::channel('conciliacion')->info("[".date("Y-m-d H:i:s", time())."] : Proceso GLOSA iniciado con éxito.");

        //$ctas_ctes = ["0-000-6222130-5", "0-000-6222126-7", "0-000-6221254-3"];
        //$cartolas = Cartola::whereIn("cartolas.cta_cte", ["0-000-6222130-5", "0-000-6222126-7", "0-000-6221254-3"])->get();
        $cartolas = Cartola::all();
        //$fecha_cartola = "2024-08-02";
        $estado_id_filtro_credito = [4, 6];
        $estado_id_filtro_deuda = 1;
        $estado_id_credito = 11;
        $estado_id_debito = 11;

        $excel = new Spreadsheet();
        $excel->getProperties()->setCreator("K-LEU SpA")->setLastModifiedBy("K-LEU SpA")->setTitle("Excel detalle de nóminas")
                ->setSubject("Detalle de nómina ")->setDescription("Detalle de nómina");
        $hoja = $excel->getActiveSheet();
        $hoja->setTitle("Detalle");

        //Títulos del Excel
        $hoja->setCellValue(ExcelHelpers::columnaFila(0, 1), "ID CRÉDITO"); 
        $hoja->setCellValue(ExcelHelpers::columnaFila(1, 1), "FECHA CARTOLA");
        $hoja->setCellValue(ExcelHelpers::columnaFila(2, 1), "FECHA");  
        $hoja->setCellValue(ExcelHelpers::columnaFila(3, 1), "SUCURSAL");   
        $hoja->setCellValue(ExcelHelpers::columnaFila(4, 1), "RUT");   
        $hoja->setCellValue(ExcelHelpers::columnaFila(5, 1), "GLOSA");   
        $hoja->setCellValue(ExcelHelpers::columnaFila(6, 1), "MONTO");   
        $hoja->setCellValue(ExcelHelpers::columnaFila(7, 1), "DEBITOS");   
        $hoja->setCellValue(ExcelHelpers::columnaFila(8, 1), "ESTADO PROCESO"); 
        $hoja->setCellValue(ExcelHelpers::columnaFila(9, 1), "CTA CTE");
        $hoja->setCellValue(ExcelHelpers::columnaFila(10, 1), "ID TERCERO");
        $hoja->setCellValue(ExcelHelpers::columnaFila(11, 1), "NOMBRE");
        $hoja->setCellValue(ExcelHelpers::columnaFila(12, 1), "DOCUMENTO");
        $hoja->setCellValue(ExcelHelpers::columnaFila(13, 1), "CÓDIGO SECTOR");
        $hoja->setCellValue(ExcelHelpers::columnaFila(14, 1), "OFICINA VENTA");
        $hoja->setCellValue(ExcelHelpers::columnaFila(15, 1), "ID ACUERDO");
        $hoja->setCellValue(ExcelHelpers::columnaFila(16, 1), "RECAUDADOR");
        $hoja->setCellValue(ExcelHelpers::columnaFila(17, 1), "MECANISMO");
        $hoja->setCellValue(ExcelHelpers::columnaFila(18, 1), "CLASIFICACION");
        $hoja->setCellValue(ExcelHelpers::columnaFila(19, 1), "DIFERENCIA");
        $hoja->setCellValue(ExcelHelpers::columnaFila(20, 1), "GLOSA ID");
        $hoja->setCellValue(ExcelHelpers::columnaFila(21, 1), "GLOSA ACCIÓN");
        $hoja->setCellValue(ExcelHelpers::columnaFila(22, 1), "GLOSA PÓLIZA");
        $hoja->setCellValue(ExcelHelpers::columnaFila(23, 1), "GLOSA CONTRATO");
        $hoja->setCellValue(ExcelHelpers::columnaFila(24, 1), "PROCESO CALCE");
        $hoja->setCellValue(ExcelHelpers::columnaFila(25, 1), "IDS");
        $hoja->setCellValue(ExcelHelpers::columnaFila(26, 1), "DIFERENCIA $");
        $hoja->setCellValue(ExcelHelpers::columnaFila(27, 1), "DIFERENCIA %");

        $fila = 2;
        foreach($cartolas as $cartola)
        {
            $cartola_banco = ucwords($cartola->banco->abreviado);
            $cartola_cargo_abono = $cartola->cargo_abono;
            $cartola_cta_cte = $cartola->cta_cte;
            $cartola_retroactivo = ($cartola->retroactivo > 0) ? $cartola->retroactivo * -1 : 0;
            $user_id = $cartola->user_id;
            $empresa_id = $cartola->empresa_id;
            $cobro_id = $cartola->cobro_id;
            $cartola_tolerancia_porcentaje = $cartola->tolerancia_porcentaje;
            $cartola_tolerancia_pesos = $cartola->tolerancia_pesos;
            $cartola_columna_filtro = "poliza";
            $periodo = date("Y-m-01",strtotime($fecha_cartola."$cartola_retroactivo months"));
            $cartola_user_cajero_id = $cartola->user_cajero_id;
            $caja_id = CajaHelpers::getCodigoCaja($cartola_user_cajero_id);

            $creditos = Credito::leftJoin("glosa_historicos", "creditos.descripcion_movimiento", "=", "glosa_historicos.glosa")
                                    ->select("creditos.*", "glosa_historicos.poliza", "glosa_historicos.contrato", "glosa_historicos.accion")
                                    ->where("creditos.cta_cte", "=", $cartola_cta_cte)
                                    ->where("creditos.fecha_cartola", "=", $fecha_cartola)
                                    ->whereIn("creditos.estado_id", $estado_id_filtro_credito)
                                    ->where("creditos.cargo_abono", "=", "A")
                                    ->whereExists(function ($query) {
                                        $query->from("glosa_historicos")->whereColumn("glosa_historicos.glosa", "creditos.descripcion_movimiento");
                                    })
                                    ->get();

            foreach ($creditos as $i => $credito) {
                
                $credito_id = $credito->id;
                $credito_rut = $credito->rut;
                $credito_dv = $credito->dv;
                $credito_glosa = $credito->descripcion_movimiento;
                $credito_monto = $credito->monto;
                $credito_clasificacion = $credito->clasificacion;
                $credito_fecha_cartola = $credito->fecha_cartola;
                $credito_fecha = $credito->fecha;
                $credito_sucursal = $credito->sucursal;

                $debitos = NULL;
                $estado_proceso = NULL;
                $poliza = NULL;
                $razon_social = NULL;
                $documento = NULL;
                $agrupador_1 = NULL;
                $agrupador_2 = NULL;
                $disponible_1 = NULL;
                $disponible_2 = NULL;
                $disponible_3 = NULL;
                $diferencia = 0;
                $diferencia_porcentaje = 0;
                $glosa_id = NULL;
                $glosa_accion = $credito->accion;
                $glosa_poliza = $credito->poliza;
                $glosa_contrato = $credito->contrato;
                $proceso_calce = NULL;
                $debito_monto = NULL;
                $debito_id = NULL;

                $encabezado_id = NULL;
                $compId1 = NULL;
                $compId2 = NULL;
                $clasificacion = "automático glosa";
                $estado_tolerancia_porcentaje = false;
                $estado_tolerancia_pesos = false;

                if(!empty($credito_rut))
                {

                    $deudas = Deuda::where("deudas.".$cartola_columna_filtro, "=", $glosa_contrato)
                                            ->where("deudas.periodo", ">=", $periodo)
                                            ->where("deudas.cobro_id", "=", $cobro_id)
                                            ->where("deudas.total", ">", 0)
                                            ->where("deudas.estado_id", "=", $estado_id_filtro_deuda)
                                            ->orderBy("deudas.id", "ASC")
                                            ->get();
                    /*
                    $deudasSQL = Deuda::where("deudas.".$cartola_columna_filtro, "=", $glosa_contrato)
                                            ->where("deudas.periodo", ">=", $periodo)
                                            ->where("deudas.cobro_id", "=", $cobro_id)
                                            ->where("deudas.total", ">", 0)
                                            ->where("deudas.estado_id", "=", $estado_id_filtro_deuda)
                                            ->orderBy("deudas.id", "ASC")
                                            ->latest()
                                            ->toSql();

                    Log::channel('conciliacion')->info($deudas->count()." | ".$deudasSQL);
                    */
                    if( $deudas->count() >= 1 && $deudas[0]->total ==  $credito_monto)
                    {
                        $debito_id = $deudas[0]->id;
                        $estado_proceso = "automático cuadra";
                        $poliza = $deudas[0]->poliza;
                        $razon_social = $deudas[0]->razon_social;
                        $documento = $deudas[0]->folio_documento;
                        $agrupador_1 = $deudas[0]->agrupador_1;
                        $agrupador_2 = $deudas[0]->agrupador_2;
                        $disponible_1 = $deudas[0]->disponible_1;
                        $disponible_2 = $deudas[0]->disponible_2;
                        $disponible_3 = strtolower($deudas[0]->disponible_3);
                        $debito_monto = $deudas[0]->total;
                        $diferencia = $credito_monto - $debito_monto;
                        $proceso_calce = "glosa";
                        $estado_tolerancia_pesos = true;

                    }elseif( $deudas->count() >= 1 && $deudas[0]->total <>  $credito_monto)
                    {
                        $debito_id = $deudas[0]->id;
                        $estado_proceso = "automático no cuadra";
                        $poliza = $deudas[0]->poliza;
                        $razon_social = $deudas[0]->razon_social;
                        $documento = $deudas[0]->folio_documento;
                        $agrupador_1 = $deudas[0]->agrupador_1;
                        $agrupador_2 = $deudas[0]->agrupador_2;
                        $disponible_1 = $deudas[0]->disponible_1;
                        $disponible_2 = $deudas[0]->disponible_2;
                        $disponible_3 = strtolower($deudas[0]->disponible_3);
                        $debito_monto = $deudas[0]->total;
                        $diferencia = ($credito_monto - $debito_monto);
                        $diferencia_porcentaje = (($diferencia / $debito_monto)*100); 
                        $proceso_calce = "glosa";
                        if( ($cartola_tolerancia_pesos > 0) && (abs($diferencia) <= $cartola_tolerancia_pesos) )
                        {
                            $estado_tolerancia_pesos = true;
                        }
                        if( ($cartola_tolerancia_porcentaje > 0) && (abs($diferencia_porcentaje) <= $cartola_tolerancia_porcentaje) )
                        {
                            $estado_tolerancia_porcentaje = true;
                        }

                    }

                    //foreach($deudas as $deuda)
                    //{
                    //    $debitos .= "ID: " . $deuda->id ." TOTAL: ". $deuda->total.",";
                    //}//FIN: foreach($deudas as $deuda)
                
                    //PROCESO DE CONCILIACIÓN AUTOMÁTICA

                    if( $deudas->count() > 0 && (($estado_tolerancia_pesos == true) || ($estado_tolerancia_porcentaje == true) ) )
                    {
                        try{
                            $datosEncabezado = [
                                'fecha' => now(),
                                'total_comprobante' => $credito_monto,
                                'total_debito' => $debito_monto,
                                'total_credito' => $credito_monto,
                                'total_diferencia' => $diferencia,
                                'rut_pagador' => $credito_rut,
                                'dv_pagador' => $credito_dv,
                                'nombre_pagador' => $credito_glosa,
                                'medio_pago' => $credito_clasificacion,
                                'clasificacion' => $clasificacion,
                                'caja_id' => $caja_id,
                                'user_id' => $user_id,
                                'empresa_id' => $empresa_id
                            ];
                            $encabezado_id = ComprobanteEncabezado::createComprobanteEncabezado($datosEncabezado);

                            //Creo el registro del crédito
                            $datosDetalle1 = [
                                'deuda_id' => NULL,
                                'credito_id' => $credito_id,
                                'fecha' => $credito_fecha,
                                'total_debito' => NULL,
                                'total_credito' => $credito_monto,
                                'total_diferencia' => $diferencia,
                                'documento' => $documento,
                                'tipo_documento' => $disponible_3,
                                'encabezado_id' => $encabezado_id,
                                'caja_id' => $caja_id,
                                'user_id' => $user_id,
                                'empresa_id' => $empresa_id 
                            ];
                            $compId1 = ComprobanteDetalle::createComprobanteDetalle($datosDetalle1);
                            
                            Credito::updateEstadoSla($credito_id, $estado_id_credito, $credito_fecha);

                            //Creo el registro del débito
                            $datosDetalle2 = [
                                'deuda_id' => $debito_id,
                                'credito_id' => NULL,
                                'fecha' => $credito_fecha,
                                'total_debito' => $debito_monto,
                                'total_credito' => NULL,
                                'total_diferencia' => $diferencia,
                                'documento' => $documento,
                                'tipo_documento' => $disponible_3,
                                'encabezado_id' => $encabezado_id,
                                'caja_id' => $caja_id,
                                'user_id' => $user_id,
                                'empresa_id' => $empresa_id 
                            ];
                            $compId2 = ComprobanteDetalle::createComprobanteDetalle($datosDetalle2);

                            Debito::updateEstadoConciliacion($debito_id, $estado_id_debito, $credito_monto);

                            //INICIO Generar registro de bitácora
                            $bitacoraTipo = BitacoraTipo::where("clasificacion", "=", "conciliacion-automatica")->where("cobro_id", "=", $cobro_id)->first();
                            $datoBitacora = [
                                'bitacora_tipo_id' => $bitacoraTipo->id,
                                'categoria' => $bitacoraTipo->descripcion,
                                'fecha' => now(),
                                'glosa' => 'Glosa: '. $credito_glosa .' Fecha: ' .$credito_fecha . ' Monto: $' . number_format($credito_monto, 0, ',', '.') . ' ID: ' . $credito_id,
                                'parametro1' => $credito_glosa,
                                'parametro2' => $credito_fecha,
                                'parametro3' => $credito_monto,
                                'parametro4' => NULL,
                                'rut' => $credito_rut,
                                'texto' => NULL,
                                'clasificacion' => 'proceso',
                                'modulo' =>'conciliacion',
                                'modulo_id' => $encabezado_id,
                                'modulo_type' => 'App\Models\ComprobanteEncabezado',
                                'cobro_id' => $cobro_id,
                                'empresa_id' => $empresa_id,
                            ];
                            Bitacora::createBitacora($datoBitacora);
                            //FIN Generar registro de bitácora


                        }catch(Exception $e){
                            Log::channel('conciliacion')->info("[".date("Y-m-d H:i:s", time())."] : ERROR: ".$e);
                        }
                    }


                }//FIN: if(!empty($credito_rut))

                $hoja->setCellValue(ExcelHelpers::columnaFila(0, $fila), $credito_id);
                $hoja->setCellValue(ExcelHelpers::columnaFila(1, $fila), $credito_fecha_cartola);
                $hoja->setCellValue(ExcelHelpers::columnaFila(2, $fila), $credito_fecha);
                $hoja->setCellValue(ExcelHelpers::columnaFila(3, $fila), $credito_sucursal); 
                $hoja->setCellValue(ExcelHelpers::columnaFila(4, $fila), $credito_rut);
                $hoja->setCellValue(ExcelHelpers::columnaFila(5, $fila), $credito_glosa);
                $hoja->setCellValue(ExcelHelpers::columnaFila(6, $fila), $credito_monto);
                $hoja->setCellValue(ExcelHelpers::columnaFila(7, $fila), $debitos);
                $hoja->setCellValue(ExcelHelpers::columnaFila(8, $fila), $estado_proceso);
                $hoja->setCellValue(ExcelHelpers::columnaFila(9, $fila), $cartola_cta_cte);
                $hoja->setCellValue(ExcelHelpers::columnaFila(10, $fila), $poliza);
                $hoja->setCellValue(ExcelHelpers::columnaFila(11, $fila), $razon_social);
                $hoja->setCellValue(ExcelHelpers::columnaFila(12, $fila), $documento);
                $hoja->setCellValue(ExcelHelpers::columnaFila(13, $fila), $agrupador_1);
                $hoja->setCellValue(ExcelHelpers::columnaFila(14, $fila), $agrupador_2);
                $hoja->setCellValue(ExcelHelpers::columnaFila(15, $fila), $disponible_1);
                $hoja->setCellValue(ExcelHelpers::columnaFila(16, $fila), $disponible_2);
                $hoja->setCellValue(ExcelHelpers::columnaFila(17, $fila), $disponible_3);
                $hoja->setCellValue(ExcelHelpers::columnaFila(18, $fila), $credito_clasificacion);
                $hoja->setCellValue(ExcelHelpers::columnaFila(19, $fila), $diferencia);
                $hoja->setCellValue(ExcelHelpers::columnaFila(20, $fila), $glosa_id);
                $hoja->setCellValue(ExcelHelpers::columnaFila(21, $fila), $glosa_accion);
                $hoja->setCellValue(ExcelHelpers::columnaFila(22, $fila), $glosa_poliza);
                $hoja->setCellValue(ExcelHelpers::columnaFila(23, $fila), $glosa_contrato);
                $hoja->setCellValue(ExcelHelpers::columnaFila(24, $fila), $proceso_calce);
                $hoja->setCellValue(ExcelHelpers::columnaFila(25, $fila), "ENC: ". $encabezado_id . " - COM1: ". $compId1 . " - COM2: " . $compId2);
                $hoja->setCellValue(ExcelHelpers::columnaFila(26, $fila), $diferencia);
                $hoja->setCellValue(ExcelHelpers::columnaFila(27, $fila), $diferencia_porcentaje);

            $fila++;
            }//FIN CRÉDITOS DE LA CARTOLA


            Log::channel('conciliacion')->info("[".date("Y-m-d H:i:s", time())."] : Cartola ".$cartola_cta_cte." GLOSA procesada con éxito.");
        }//FIN CARTOLAS

        $writer = IOFactory::createWriter($excel, 'Xlsx');
        $writer->save(storage_path("app/public/archivo_salida_glosa_".time().".xlsx"));

        Log::channel('conciliacion')->info("[".date("Y-m-d H:i:s", time())."] : Proceso GLOSA finalizado con éxito.");

            $datoBitacoraProceso = [
                'categoria' => 'conciliación automática glosa',
                'fecha' => now(),
                'glosa' => 'Proceso de conciliación automática: Banco ' . $cartola_banco . ' Cuenta '. $cartola_cta_cte,
                'parametro1' => $cartola_banco,
                'parametro2' => $cartola_cta_cte,
                'parametro3' => $cartola_cargo_abono,
                'parametro4' => NULL,
                'texto' => 'Proceso de conciliación automática: Banco ' . $cartola_banco . ' Cuenta '. $cartola_cta_cte,
                'modulo' =>'conciliación',
                'cobro_id' => $cobro_id,
                'empresa_id' => $empresa_id,
            ];
            BitacoraProceso::createBitacoraProceso($datoBitacoraProceso);

        return 1;

    }

    public function conciliacionAutomaticaRut($fecha_cartola)
    {
       
        set_time_limit(300000);
        Log::channel('conciliacion')->info("[".date("Y-m-d H:i:s", time())."] : Proceso RUT iniciado con éxito.");

        //$ctas_ctes = ["0-000-6222130-5", "0-000-6222126-7", "0-000-6221254-3"];
        //$cartolas = Cartola::whereIn("cartolas.cta_cte", ["0-000-6222130-5", "0-000-6222126-7", "0-000-6221254-3"])->get();
        $cartolas = Cartola::all();
        //$fecha_cartola = "2024-08-02";
        $estado_id_filtro_credito = [4, 6];
        $estado_id_filtro_deuda = 1;
        $estado_id_credito = 11;
        $estado_id_debito = 11;

        $excel = new Spreadsheet();
        $excel->getProperties()->setCreator("K-LEU SpA")->setLastModifiedBy("K-LEU SpA")->setTitle("Excel detalle de nóminas")
                ->setSubject("Detalle de nómina ")->setDescription("Detalle de nómina");
        $hoja = $excel->getActiveSheet();
        $hoja->setTitle("Detalle");

        //Títulos del Excel
        $hoja->setCellValue(ExcelHelpers::columnaFila(0, 1), "ID CRÉDITO"); 
        $hoja->setCellValue(ExcelHelpers::columnaFila(1, 1), "FECHA CARTOLA");
        $hoja->setCellValue(ExcelHelpers::columnaFila(2, 1), "FECHA");  
        $hoja->setCellValue(ExcelHelpers::columnaFila(3, 1), "SUCURSAL");   
        $hoja->setCellValue(ExcelHelpers::columnaFila(4, 1), "RUT");   
        $hoja->setCellValue(ExcelHelpers::columnaFila(5, 1), "GLOSA");   
        $hoja->setCellValue(ExcelHelpers::columnaFila(6, 1), "MONTO");   
        $hoja->setCellValue(ExcelHelpers::columnaFila(7, 1), "DEBITOS");   
        $hoja->setCellValue(ExcelHelpers::columnaFila(8, 1), "ESTADO PROCESO"); 
        $hoja->setCellValue(ExcelHelpers::columnaFila(9, 1), "CTA CTE");
        $hoja->setCellValue(ExcelHelpers::columnaFila(10, 1), "ID TERCERO");
        $hoja->setCellValue(ExcelHelpers::columnaFila(11, 1), "NOMBRE");
        $hoja->setCellValue(ExcelHelpers::columnaFila(12, 1), "DOCUMENTO");
        $hoja->setCellValue(ExcelHelpers::columnaFila(13, 1), "CÓDIGO SECTOR");
        $hoja->setCellValue(ExcelHelpers::columnaFila(14, 1), "OFICINA VENTA");
        $hoja->setCellValue(ExcelHelpers::columnaFila(15, 1), "ID ACUERDO");
        $hoja->setCellValue(ExcelHelpers::columnaFila(16, 1), "RECAUDADOR");
        $hoja->setCellValue(ExcelHelpers::columnaFila(17, 1), "MECANISMO");
        $hoja->setCellValue(ExcelHelpers::columnaFila(18, 1), "CLASIFICACION");
        $hoja->setCellValue(ExcelHelpers::columnaFila(19, 1), "DIFERENCIA");
        $hoja->setCellValue(ExcelHelpers::columnaFila(20, 1), "GLOSA ID");
        $hoja->setCellValue(ExcelHelpers::columnaFila(21, 1), "GLOSA ACCIÓN");
        $hoja->setCellValue(ExcelHelpers::columnaFila(22, 1), "GLOSA PÓLIZA");
        $hoja->setCellValue(ExcelHelpers::columnaFila(23, 1), "GLOSA CONTRATO");
        $hoja->setCellValue(ExcelHelpers::columnaFila(24, 1), "PROCESO CALCE");
        $hoja->setCellValue(ExcelHelpers::columnaFila(25, 1), "IDS");
        $hoja->setCellValue(ExcelHelpers::columnaFila(26, 1), "DIFERENCIA $");
        $hoja->setCellValue(ExcelHelpers::columnaFila(27, 1), "DIFERENCIA %");

        $fila = 2;
        foreach($cartolas as $cartola)
        {
            $cartola_banco = ucwords($cartola->banco->abreviado);
            $cartola_cargo_abono = $cartola->cargo_abono;
            $cartola_cta_cte = $cartola->cta_cte;
            $cartola_retroactivo = ($cartola->retroactivo > 0) ? $cartola->retroactivo * -1 : 0;
            $user_id = $cartola->user_id;
            $empresa_id = $cartola->empresa_id;
            $cobro_id = $cartola->cobro_id;
            $cartola_tolerancia_porcentaje = $cartola->tolerancia_porcentaje;
            $cartola_tolerancia_pesos = $cartola->tolerancia_pesos;
            $cartola_user_cajero_id = $cartola->user_cajero_id;
            $periodo = date("Y-m-01",strtotime($fecha_cartola."$cartola_retroactivo months"));
            $caja_id = CajaHelpers::getCodigoCaja($cartola_user_cajero_id);

            $creditos = Credito::where("creditos.cta_cte", "=", $cartola_cta_cte)
                                    ->where("creditos.fecha_cartola", "=", $fecha_cartola)
                                    ->whereIn("creditos.estado_id", $estado_id_filtro_credito)
                                    ->where("creditos.cargo_abono", "=", "A")
                                    ->whereExists(function ($query) {
                                        $query->from("deudas")->whereColumn("deudas.rut", "creditos.rut");
                                    })
                                    ->get();

            foreach ($creditos as $i => $credito) {
                
                $credito_id = $credito->id;
                $credito_rut = $credito->rut;
                $credito_dv = $credito->dv;
                $credito_glosa = $credito->descripcion_movimiento;
                $credito_monto = $credito->monto;
                $credito_clasificacion = $credito->clasificacion;
                $credito_fecha_cartola = $credito->fecha_cartola;
                $credito_fecha = $credito->fecha;
                $credito_sucursal = $credito->sucursal;

                $debitos = NULL;
                $estado_proceso = NULL;
                $poliza = NULL;
                $razon_social = NULL;
                $documento = NULL;
                $agrupador_1 = NULL;
                $agrupador_2 = NULL;
                $disponible_1 = NULL;
                $disponible_2 = NULL;
                $disponible_3 = NULL;
                $diferencia = 0;
                $diferencia_porcentaje = 0;
                $glosa_id = NULL;
                $glosa_accion = NULL;
                $glosa_poliza = NULL;
                $glosa_contrato = NULL;
                $proceso_calce = NULL;
                $debito_monto = NULL;
                $debito_id = NULL;

                $encabezado_id = NULL;
                $compId1 = NULL;
                $compId2 = NULL;
                $clasificacion = "automático rut";
                $estado_tolerancia_porcentaje = false;
                $estado_tolerancia_pesos = false;

                if(!empty($credito_rut))
                {

                    $deudas = Deuda::where("deudas.rut", "=", $credito->rut)
                                            ->where("deudas.periodo", ">=", $periodo)
                                            ->where("deudas.cobro_id", "=", $cobro_id)
                                            ->where("deudas.total", ">", 0)
                                            ->where("deudas.estado_id", "=", $estado_id_filtro_deuda)
                                            ->get();

                    if( $deudas->count() == 1 && $deudas[0]->total ==  $credito_monto)
                    {
                        $debito_id = $deudas[0]->id;
                        $estado_proceso = "automático cuadra";
                        $poliza = $deudas[0]->poliza;
                        $razon_social = $deudas[0]->razon_social;
                        $documento = $deudas[0]->folio_documento;
                        $agrupador_1 = $deudas[0]->agrupador_1;
                        $agrupador_2 = $deudas[0]->agrupador_2;
                        $disponible_1 = $deudas[0]->disponible_1;
                        $disponible_2 = $deudas[0]->disponible_2;
                        $disponible_3 = strtolower($deudas[0]->disponible_3);
                        $debito_monto = $deudas[0]->total;
                        $diferencia = $credito_monto - $debito_monto;
                        $proceso_calce = "rut";
                        $estado_tolerancia_pesos = true;

                    }elseif( $deudas->count() == 1 && $deudas[0]->total <>  $credito_monto)
                    {
                        $debito_id = $deudas[0]->id;
                        $estado_proceso = "automático no cuadra";
                        $poliza = $deudas[0]->poliza;
                        $razon_social = $deudas[0]->razon_social;
                        $documento = $deudas[0]->folio_documento;
                        $agrupador_1 = $deudas[0]->agrupador_1;
                        $agrupador_2 = $deudas[0]->agrupador_2;
                        $disponible_1 = $deudas[0]->disponible_1;
                        $disponible_2 = $deudas[0]->disponible_2;
                        $disponible_3 = strtolower($deudas[0]->disponible_3);
                        $debito_monto = $deudas[0]->total;
                        $diferencia = ($credito_monto - $debito_monto);
                        $diferencia_porcentaje = (($diferencia / $credito_monto)*100); 
                        $proceso_calce = "rut";
                        if( ($cartola_tolerancia_pesos > 0) && (abs($diferencia) <= $cartola_tolerancia_pesos) )
                        {
                            $estado_tolerancia_pesos = true;
                        }
                        if( ($cartola_tolerancia_porcentaje > 0) && (abs($diferencia_porcentaje) <= $cartola_tolerancia_porcentaje) )
                        {
                            $estado_tolerancia_porcentaje = true;
                        }

                    }

                    //foreach($deudas as $deuda)
                    //{
                    //    $debitos .= "ID: " . $deuda->id ." TOTAL: ". $deuda->total.",";
                    //}//FIN: foreach($deudas as $deuda)
                
                    //PROCESO DE CONCILIACIÓN AUTOMÁTICA

                    if( $deudas->count() > 0 && (($estado_tolerancia_pesos == true) || ($estado_tolerancia_porcentaje == true) ) )
                    {
                        try{
                            $datosEncabezado = [
                                'fecha' => now(),
                                'total_comprobante' => $credito_monto,
                                'total_debito' => $debito_monto,
                                'total_credito' => $credito_monto,
                                'total_diferencia' => $diferencia,
                                'rut_pagador' => $credito_rut,
                                'dv_pagador' => $credito_dv,
                                'nombre_pagador' => $credito_glosa,
                                'medio_pago' => $credito_clasificacion,
                                'clasificacion' => $clasificacion,
                                'caja_id' => $caja_id,
                                'user_id' => $user_id,
                                'empresa_id' => $empresa_id
                            ];
                            $encabezado_id = ComprobanteEncabezado::createComprobanteEncabezado($datosEncabezado);

                            //Creo el registro del crédito
                            $datosDetalle1 = [
                                'deuda_id' => NULL,
                                'credito_id' => $credito_id,
                                'fecha' => $credito_fecha,
                                'total_debito' => NULL,
                                'total_credito' => $credito_monto,
                                'total_diferencia' => $diferencia,
                                'documento' => $documento,
                                'tipo_documento' => $disponible_3,
                                'encabezado_id' => $encabezado_id,
                                'caja_id' => $caja_id,
                                'user_id' => $user_id,
                                'empresa_id' => $empresa_id 
                            ];
                            $compId1 = ComprobanteDetalle::createComprobanteDetalle($datosDetalle1);
                            
                            Credito::updateEstadoSla($credito_id, $estado_id_credito, $credito_fecha);

                            //Creo el registro del débito
                            $datosDetalle2 = [
                                'deuda_id' => $debito_id,
                                'credito_id' => NULL,
                                'fecha' => $credito_fecha,
                                'total_debito' => $debito_monto,
                                'total_credito' => NULL,
                                'total_diferencia' => $diferencia,
                                'documento' => $documento,
                                'tipo_documento' => $disponible_3,
                                'encabezado_id' => $encabezado_id,
                                'caja_id' => $caja_id,
                                'user_id' => $user_id,
                                'empresa_id' => $empresa_id 
                            ];
                            $compId2 = ComprobanteDetalle::createComprobanteDetalle($datosDetalle2);

                            Debito::updateEstadoConciliacion($debito_id, $estado_id_debito, $credito_monto);

                            //INICIO Generar registro de bitácora
                            $bitacoraTipo = BitacoraTipo::where("clasificacion", "=", "conciliacion-automatica")->where("cobro_id", "=", $cobro_id)->first();
                            $datoBitacora = [
                                'bitacora_tipo_id' => $bitacoraTipo->id,
                                'categoria' => $bitacoraTipo->descripcion,
                                'fecha' => now(),
                                'glosa' => 'Glosa: '. $credito_glosa .' Fecha: ' .$credito_fecha . ' Monto: $' . number_format($credito_monto, 0, ',', '.') . ' ID: ' . $credito_id,
                                'parametro1' => $credito_glosa,
                                'parametro2' => $credito_fecha,
                                'parametro3' => $credito_monto,
                                'parametro4' => NULL,
                                'rut' => $credito_rut,
                                'texto' => NULL,
                                'clasificacion' => 'proceso',
                                'modulo' =>'conciliacion',
                                'modulo_id' => $encabezado_id,
                                'modulo_type' => 'App\Models\ComprobanteEncabezado',
                                'empresa_id' => $empresa_id,
                            ];
                            Bitacora::createBitacora($datoBitacora);
                            //FIN Generar registro de bitácora


                        }catch(Exception $e){
                            Log::channel('conciliacion')->info("[".date("Y-m-d H:i:s", time())."] : ERROR RUT: ".$e);
                        }
                    }


                }//FIN: if(!empty($credito_rut))

                $hoja->setCellValue(ExcelHelpers::columnaFila(0, $fila), $credito_id);
                $hoja->setCellValue(ExcelHelpers::columnaFila(1, $fila), $credito_fecha_cartola);
                $hoja->setCellValue(ExcelHelpers::columnaFila(2, $fila), $credito_fecha);
                $hoja->setCellValue(ExcelHelpers::columnaFila(3, $fila), $credito_sucursal); 
                $hoja->setCellValue(ExcelHelpers::columnaFila(4, $fila), $credito_rut);
                $hoja->setCellValue(ExcelHelpers::columnaFila(5, $fila), $credito_glosa);
                $hoja->setCellValue(ExcelHelpers::columnaFila(6, $fila), $credito_monto);
                $hoja->setCellValue(ExcelHelpers::columnaFila(7, $fila), $debitos);
                $hoja->setCellValue(ExcelHelpers::columnaFila(8, $fila), $estado_proceso);
                $hoja->setCellValue(ExcelHelpers::columnaFila(9, $fila), $cartola_cta_cte);
                $hoja->setCellValue(ExcelHelpers::columnaFila(10, $fila), $poliza);
                $hoja->setCellValue(ExcelHelpers::columnaFila(11, $fila), $razon_social);
                $hoja->setCellValue(ExcelHelpers::columnaFila(12, $fila), $documento);
                $hoja->setCellValue(ExcelHelpers::columnaFila(13, $fila), $agrupador_1);
                $hoja->setCellValue(ExcelHelpers::columnaFila(14, $fila), $agrupador_2);
                $hoja->setCellValue(ExcelHelpers::columnaFila(15, $fila), $disponible_1);
                $hoja->setCellValue(ExcelHelpers::columnaFila(16, $fila), $disponible_2);
                $hoja->setCellValue(ExcelHelpers::columnaFila(17, $fila), $disponible_3);
                $hoja->setCellValue(ExcelHelpers::columnaFila(18, $fila), $credito_clasificacion);
                $hoja->setCellValue(ExcelHelpers::columnaFila(19, $fila), $diferencia);
                $hoja->setCellValue(ExcelHelpers::columnaFila(20, $fila), $glosa_id);
                $hoja->setCellValue(ExcelHelpers::columnaFila(21, $fila), $glosa_accion);
                $hoja->setCellValue(ExcelHelpers::columnaFila(22, $fila), $glosa_poliza);
                $hoja->setCellValue(ExcelHelpers::columnaFila(23, $fila), $glosa_contrato);
                $hoja->setCellValue(ExcelHelpers::columnaFila(24, $fila), $proceso_calce);
                $hoja->setCellValue(ExcelHelpers::columnaFila(25, $fila), "ENC: ". $encabezado_id . " - COM1: ". $compId1 . " - COM2: " . $compId2);
                $hoja->setCellValue(ExcelHelpers::columnaFila(26, $fila), $diferencia);
                $hoja->setCellValue(ExcelHelpers::columnaFila(27, $fila), $diferencia_porcentaje);

            $fila++;
            }//FIN CRÉDITOS DE LA CARTOLA


            Log::channel('conciliacion')->info("[".date("Y-m-d H:i:s", time())."] : Cartola ".$cartola_cta_cte." RUT procesada con éxito.");
        }//FIN CARTOLAS

        $writer = IOFactory::createWriter($excel, 'Xlsx');
        $writer->save(storage_path("app/public/archivo_salida_rut_".time().".xlsx"));

        Log::channel('conciliacion')->info("[".date("Y-m-d H:i:s", time())."] : Proceso RUT finalizado con éxito.");

            $datoBitacoraProceso = [
                'categoria' => 'conciliación automática rut',
                'fecha' => now(),
                'glosa' => 'Proceso de conciliación automática: Banco ' . $cartola_banco . ' Cuenta '. $cartola_cta_cte,
                'parametro1' => $cartola_banco,
                'parametro2' => $cartola_cta_cte,
                'parametro3' => $cartola_cargo_abono,
                'parametro4' => NULL,
                'texto' => 'Proceso de conciliación automática: Banco ' . $cartola_banco . ' Cuenta '. $cartola_cta_cte,
                'modulo' =>'conciliación',
                'cobro_id' => $cobro_id,
                'empresa_id' => $empresa_id,
            ];
            BitacoraProceso::createBitacoraProceso($datoBitacoraProceso);

        return 1;

    }

    public function index()
    {
        $user = Auth::user();
        return view('web.conciliaciones.index')->with('user_id', $user->id)->with('empresa_id', $user->empresa_id);
    }

    public function reporte()
    {
        $user = Auth::user();
        return view('web.conciliaciones.reporte')->with('user_id', $user->id)->with('empresa_id', $user->empresa_id);
    }

    public function resumen()
    {
        $user = Auth::user();
        return view('web.conciliaciones.resumen')->with('user_id', $user->id)->with('empresa_id', $user->empresa_id);
    }

    public function resumenUsuario()
    {
        $user = Auth::user();
        return view('web.conciliaciones.resumen-usuario')->with('user_id', $user->id)->with('empresa_id', $user->empresa_id);
    }

    public function multiple($credito_id)
    {
        if(Session::has('debitos'))
        {
            Session::forget('debitos');
        }
        return view('web.conciliaciones.multiple')
                        ->with('credito_id', $credito_id);
    }

    public function comprobantes()
    {
        $user = Auth::user();
        return view('web.conciliaciones.comprobante')
                        ->with('user_id', $user->id)
                        ->with('empresa_id', $user->empresa_id);
    }

    public function getCreditos(Request $request)
    {

        return response()->json($request->all());

    }

    public static function storeDerivacion(array $datoBitacora, array $datosCredito)
    {

        //Recibir los datos
        $id = 0;

        //Cambio de estado al 5
        $cambio_estado = Credito::updateEstadoCredito($datosCredito);
        
        //Registro en bitácora
        if($cambio_estado)
        {
            $id = Bitacora::createBitacora($datoBitacora);
        }

        return $id;
    }

    public static function storeConciliacionIndividualRendicion(int $debitosId, int $creditosId, int $caja_id, int $idRendicion)
    {

        $estado_id = 11;
        $user = Auth::user();
        $caja_id = $caja_id;
        $credito = Credito::find($creditosId);
        $debito = Debito::find($debitosId);
        
        $empresa_id = $credito->empresa_id;
        $rut = $credito->rut;
        $dv = $credito->dv;
        $nombre_pagador = $credito->descripcion_movimiento;
        $medio_pago = $credito->clasificacion;
        $clasificacion = "manual";
        $cartola_id = $credito->cartola_id;
        $cartola = Cartola::find($cartola_id);
        $cobro_id = $cartola->cobro_id;

        $datosEnc = [
            'rut_pagador' => $rut,
            'dv_pagador' => $dv,
            'nombre_pagador' => $nombre_pagador,
            'medio_pago' => $medio_pago,
            'clasificacion' => $clasificacion,
            'caja_id' => $caja_id,
        ];

        $idEncabezado = ComprobanteEncabezado::createComprobanteEncabezado($datosEnc);

        if( $idEncabezado > 0 )
        {
            $datosDet = [
                'debito_id' => NULL,
                'credito_id' => $credito->id,
                'rendicion_id' => $idRendicion,
                'fecha' => $credito->fecha,
                'total_debito' => NULL,
                'total_credito' => $credito->monto,
                'documento' => $credito->id,
                'tipo_documento' => $credito->clasificacion,
                'encabezado_id' => $idEncabezado,
                'caja_id' => $caja_id
            ];
            $datoCredito = [
                'fecha' => $credito->fecha,
                'credito_id' => $credito->id,
                'estado_id' => $estado_id, 
                'user_id' => $user->id,
            ];
            ComprobanteDetalle::createComprobanteDetalle($datosDet);
            Credito::updateEstadoCredito($datoCredito);


            $datosDet = [
                'debito_id' => $debito->id,
                'credito_id' => $credito->id,
                'rendicion_id' => $idRendicion,
                'fecha' => date("Y-m-d"),
                'total_debito' => $credito->monto,//$debito->total $distribucionDebito[25250]
                'total_credito' => NULL,
                'documento' => $debito->folio_documento,
                'tipo_documento' => $debito->tipo_documento,
                'encabezado_id' => $idEncabezado,
                'caja_id' => $caja_id,
            ];
            $datoDebito = [
                'debito_id' => $debito->id,
                'estado_id' => $estado_id,
                'total_debito' => $credito->monto
            ];
            ComprobanteDetalle::createComprobanteDetalle($datosDet);
            Debito::updateEstadoDebito($datoDebito);

            $rendicion = Rendicion::find($idRendicion);
            Rendicion::updateEstadoRendicion($idRendicion, $estado_id, $user->id);            
            if(empty($rendicion->credito_id))
            {
                Rendicion::updateCreditoIdRendicion($idRendicion, $credito->id);
            }

            $detalles = ComprobanteDetalle::select(
                                            DB::Raw("SUM(total_debito) as total_debito"),
                                            DB::Raw("SUM(total_credito) as total_credito")
                                        )
                                        ->where("encabezado_id", $idEncabezado)
                                        ->first();

            //INICIO Generar registro de bitácora
            $bitacoraTipo = BitacoraTipo::where("clasificacion", "=", "conciliacion-individual")->where("cobro_id", "=", $cobro_id)->first();
            $datoBitacora = [
                'bitacora_tipo_id' => $bitacoraTipo->id,
                'categoria' => $bitacoraTipo->descripcion,
                'fecha' => now(),
                'glosa' => 'Glosa: '. $credito->descripcion_movimiento .' Fecha: ' .$credito->fecha . ' Monto: $' . number_format($credito->monto, 0, ',', '.') . ' ID: ' . $credito->id,
                'parametro1' => $credito->descripcion_movimiento,
                'parametro2' => $credito->fecha,
                'parametro3' => $credito->monto,
                'parametro4' => NULL,
                'rut' => $credito->rut,
                'texto' => NULL,
                'clasificacion' => 'proceso',
                'modulo' =>'conciliacion',
                'modulo_id' => $idEncabezado,
                'modulo_type' => 'App\Models\ComprobanteEncabezado',
                'empresa_id' => $empresa_id,
            ];
            Bitacora::createBitacora($datoBitacora);
            //FIN Generar registro de bitácora

            ComprobanteEncabezado::updateComprobanteEncabezado($idEncabezado, $detalles->total_debito, $detalles->total_credito);
        }

       return $idEncabezado; 
    }

    public static function storeConciliacionIndividual(array $debitosId, array $creditosId, int $caja_id, array $conceptoIngreso, string $rutPagador, array $conceptos, array $conceptoIngresoCredito)
    {

        $debitosIds = array_keys($debitosId);
        $user = Auth::user();
        $idsCreditos = $creditosId;
        $idsDebitos = $debitosIds;
        $caja_id = $caja_id;
        $creditos = Credito::whereIn("creditos.id", $idsCreditos)->get();
        $debitos = Debito::whereIn("debitos.id", $idsDebitos)->get();
        
        $rut = $rutPagador;
        $dv = Rut::obtieneDv($rutPagador);
        $nombre_pagador = $creditos[0]->descripcion_movimiento;
        $medio_pago = $creditos[0]->clasificacion;
        $clasificacion = "manual";
        $cartola_id = $creditos[0]->cartola_id;
        $cartola = Cartola::find($cartola_id);
        $cobro_id = $cartola->cobro_id;
        $empresa_id = $cartola->empresa_id;

        $datosEnc = [
            'rut_pagador' => $rut,
            'dv_pagador' => $dv,
            'nombre_pagador' => $nombre_pagador,
            'medio_pago' => $medio_pago,//('tarjeta crédito','tarjeta débito','efectivo','transferencia','vale vista','depósito documento','depósito efectivo','génerico')
            'clasificacion' => $clasificacion,
            'caja_id' => $caja_id,
        ];

        try{

            DB::transaction(function() use($datosEnc, $creditos, $debitos, $debitosId, $conceptos, $conceptoIngreso, $conceptoIngresoCredito, $caja_id, $cobro_id, $user, $empresa_id)
            {

                $idEncabezado = ComprobanteEncabezado::createComprobanteEncabezado($datosEnc);

                if( $idEncabezado > 0 )
                {
                    foreach($creditos as $credito)
                    {
                        $datosDet = [
                            'debito_id' => NULL,
                            'credito_id' => $credito->id,
                            'fecha' => $credito->fecha,
                            'total_debito' => NULL,
                            'total_credito' => $credito->monto,
                            'documento' => $credito->id,
                            'tipo_documento' => $credito->clasificacion,
                            'concepto_id' => (int)$conceptoIngresoCredito[$credito->id],
                            'encabezado_id' => $idEncabezado,
                            'caja_id' => $caja_id
                        ];
                        $datoCredito = [
                            'fecha' => $credito->fecha,
                            'credito_id' => $credito->id,
                            'estado_id' => 11,//Ingresado
                            'user_id' => $user->id,
                        ];
                        ComprobanteDetalle::createComprobanteDetalle($datosDet);
                        Credito::updateEstadoCredito($datoCredito);

                    }

                    foreach($debitos as $debito)
                    {
                        $datosDet = [
                            'debito_id' => $debito->id,
                            'credito_id' => $credito->id,
                            'fecha' => $debito->periodo,
                            'total_debito' => $debitosId[$debito->id],//$debito->total $distribucionDebito[25250]
                            'total_credito' => NULL,
                            'documento' => $debito->folio_documento,
                            'tipo_documento' => $conceptos[$conceptoIngreso[$debito->id]]["codigo"],
                            'concepto_id' => (int)$conceptoIngreso[$debito->id],
                            'encabezado_id' => $idEncabezado,
                            'caja_id' => $caja_id,
                        ];
                        $datoDebito = [
                            'debito_id' => $debito->id,
                            'total_debito' => $debitosId[$debito->id],
                            'estado_id' => 11//Ingresado
                        ];
                        ComprobanteDetalle::createComprobanteDetalle($datosDet);
                        Debito::updateEstadoDebito($datoDebito);
                    }

                    $detalles = ComprobanteDetalle::select(
                                                    DB::Raw("SUM(total_debito) as total_debito"),
                                                    DB::Raw("SUM(total_credito) as total_credito")
                                                )
                                                ->where("encabezado_id", $idEncabezado)
                                                ->first();

                    //INICIO Generar registro de bitácora
                    $bitacoraTipo = BitacoraTipo::where("clasificacion", "=", "conciliacion-individual")->where("cobro_id", "=", $cobro_id)->first();
                    $datoBitacora = [
                        'bitacora_tipo_id' => $bitacoraTipo->id,
                        'categoria' => $bitacoraTipo->descripcion,
                        'fecha' => now(),
                        'glosa' => 'Glosa: '. $credito->descripcion_movimiento .' Fecha: ' .$credito->fecha . ' Monto: $' . number_format($credito->monto, 0, ',', '.') . ' ID: ' . $credito->id,
                        'parametro1' => $credito->descripcion_movimiento,
                        'parametro2' => $credito->fecha,
                        'parametro3' => $credito->monto,
                        'parametro4' => NULL,
                        'rut' => $credito->rut,
                        'texto' => NULL,
                        'clasificacion' => 'proceso',
                        'modulo' =>'conciliacion',
                        'modulo_id' => $idEncabezado,
                        'modulo_type' => 'App\Models\ComprobanteEncabezado',
                        'empresa_id' => $empresa_id,
                    ];
                    Bitacora::createBitacora($datoBitacora);
                    //FIN Generar registro de bitácora

                    ComprobanteEncabezado::updateComprobanteEncabezado($idEncabezado, $detalles->total_debito, $detalles->total_credito);
                }
            
                return $idEncabezado;

            });

        }catch(\Exception $e)
        {

            return "ERROR: " . $e;

        }

    }

    public static function storeConciliacionGestionar(array $creditosId, array $datos)
    {

        $user = Auth::user();
        $creditos = Credito::whereIn("creditos.id", $creditosId)->get();
        
        $gestionaId = $datos['id'];
        $gestionaAccion = $datos['accion'];
        $gestionaRut = (!empty($datos['rut'])) ? $datos['rut'] : NULL;
        $gestionaPoliza = $datos['poliza'];
        $gestionaContrato = $datos['contrato'];
        $gestionaAgrupa = $datos['agrupa'];
        $gestionaNomina = $datos['nomina'];
        $gestionaAgrupaCampos = $datos['agrupa_campo'];
        $gestionaDeriva = $datos['deriva'];
        $gestionaDerivaUserId = ( isset($datos['deriva_user_id']) ) ? $datos['deriva_user_id'] : $user->id;
        $gestionaObservacion = $datos['observacion'];
        $gestionaEstadoId = $datos['estado_id'];

            foreach($creditos as $credito)
            {
                $dv = $credito->dv;
                $cartola_id = $credito->cartola_id;
                $glosa = $credito->descripcion_movimiento;
                $cartola = Cartola::find($cartola_id);
                $cobro_id = $cartola->cobro_id;
                $empresa_id = $cartola->empresa_id;
                $existeGlosa = GlosaHistorico::where("glosa", "=", $glosa)->get();

                if( $existeGlosa->count() == 0 )
                {
                    $datoGlosa = [
                        'glosa' => strtolower($glosa),
                        'accion' => $gestionaAccion,
                        'rut' => $gestionaRut, 
                        'dv' => $dv,  
                        'poliza' => $gestionaPoliza, 
                        'contrato' => $gestionaContrato, 
                        'agrupa' => $gestionaAgrupa, 
                        'cobro_ids' => $gestionaNomina, 
                        'cobro_agrupa' => $gestionaAgrupaCampos, 
                        'deriva' => $gestionaDeriva, 
                        'deriva_user_id' => $gestionaDerivaUserId, 
                        'cartola_id' => $cartola_id, 
                        'user_id' => $user->id, 
                        'empresa_id' => $user->empresa_id, 
                        'created_at' => now(), 
                        'updated_at' => now()
                    ];
                    $est = GlosaHistorico::createGlosaHistorico($datoGlosa);

                    $datoCredito = [
                        'fecha' => $credito->fecha,
                        'credito_id' => $credito->id,
                        'estado_id' => $gestionaEstadoId,
                        'user_id' => $user->id,
                    ];
                    //$cambio_estado = Credito::updateEstadoCredito($datoCredito);
                
                    //INICIO Generar registro de bitácora
                    $bitacoraTipo = BitacoraTipo::where("clasificacion", "=", "registro-glosa")->where("cobro_id", "=", $cobro_id)->first();
                    $datoBitacora = [
                        'bitacora_tipo_id' => $bitacoraTipo->id,
                        'categoria' => $bitacoraTipo->descripcion,                       
                        'fecha' => now(),
                        'glosa' => 'Glosa: '. $credito->descripcion_movimiento,
                        'parametro1' => $gestionaPoliza,
                        'parametro2' => $credito->fecha,
                        'parametro3' => $credito->monto,
                        'parametro4' => $gestionaContrato,
                        'rut' => $credito->rut,
                        'texto' => $gestionaObservacion,
                        'clasificacion' => 'proceso',
                        'modulo' =>'conciliacion',
                        'modulo_id' => $credito->id,
                        'modulo_type' => 'App\Models\Credito',
                        'empresa_id' => $empresa_id,
                    ];
                    Bitacora::createBitacora($datoBitacora);
                    //FIN Generar registro de bitácora


                    
                }elseif( $existeGlosa->count() == 1 ){

                    $datoGlosa = [
                        'id' => $gestionaId,
                        'accion' => $gestionaAccion,
                        'rut' => $gestionaRut, 
                        'dv' => $dv,  
                        'poliza' => $gestionaPoliza, 
                        'contrato' => $gestionaContrato, 
                        'agrupa' => $gestionaAgrupa, 
                        'cobro_ids' => $gestionaNomina, 
                        'cobro_agrupa' => $gestionaAgrupaCampos, 
                        'deriva' => $gestionaDeriva, 
                        'deriva_user_id' => $gestionaDerivaUserId
                    ];
                    $est = GlosaHistorico::updateGlosaHistorico($datoGlosa);

                }
            }

       return count($creditosId);

    }

    public static function storeConciliacionMasivo(array $creditosId, int $caja_id, string $ctas_cte)
    {

        $user = Auth::user();

        $filtros = ['cta_cte' => $ctas_cte];
        $creditos = Credito::getCreditosMasivos($creditosId, $filtros);
        $user_id = $user->id;
        $empresa_id = $user->empresa_id;
        $user_nombre = ucwords($user->name) . ' ' . ucwords($user->lastname);

            foreach($creditos as $credito)
            {

                $credito_id = $credito->id;
                $credito_fecha = $credito->fecha;
                $credito_clasificacion = $credito->clasificacion;
                $rut = $credito->rut;
                $dv = $credito->dv;
                $nombre_pagador = $credito->descripcion_movimiento;
                $monto = $credito->monto;
                $fecha = $credito->fecha;
                $medio_pago = $credito->clasificacion;
                $debito_id = $credito->debito_id;
                $total = $credito->total;
                $folio_documento = $credito->folio_documento;
                $tipo_documento = $credito->tipo_documento;
                $deuda_periodo = $credito->periodo;
                $clasificacion = 'masivo';
                $cartola_id = $credito->cartola_id;
                $cartola = Cartola::find($cartola_id);
                $cobro_id = $cartola->cobro_id;

                if($monto == $total)
                {
                
                    $datosEnc = [
                        'fecha' => now(),
                        'total_comprobante' => $monto,
                        'rut_pagador' => $rut,//NO NULL
                        'dv_pagador' => $dv,//NULL
                        'nombre_pagador' => $nombre_pagador,//NULL
                        'total_debito' => $total,
                        'total_credito' => $monto,
                        'total_diferencia' => ($total - $monto),
                        'medio_pago' => $medio_pago,//NO NULL ('tarjeta crédito','tarjeta débito','efectivo','transferencia','vale vista','depósito documento','depósito efectivo','génerico')
                        'clasificacion' => $clasificacion,
                        'caja_id' => $caja_id,//NO NULL
                        'user_id' => $user_id,
                        'empresa_id' => $empresa_id
                    ];
                    $idEncabezado = ComprobanteEncabezado::createComprobanteEncabezado($datosEnc);

                    $datosCred = [
                        'debito_id' => NULL,
                        'credito_id' => $credito_id,
                        'fecha' => $credito_fecha,
                        'total_debito' => NULL,
                        'total_credito' => $monto,
                        //'total_diferencia' => $diferencia,
                        'documento' => $credito_id,
                        'tipo_documento' => $credito_clasificacion,
                        'encabezado_id' => $idEncabezado,
                        'caja_id' => $caja_id,
                        'user_id' => $user_id,
                        'empresa_id' => $empresa_id 
                    ];

                    $datoCredito = [
                        'fecha' => $fecha,
                        'credito_id' => $credito_id,
                        'estado_id' => 11,//Ingresado
                        'user_id' => $user_id,
                    ];
                    $idDetalle = ComprobanteDetalle::createComprobanteDetalle($datosCred);
                    $cambio_estado = Credito::updateEstadoCredito($datoCredito);


                    $datosDeb = [
                        'debito_id' => $debito_id,
                        'credito_id' => $credito_id,
                        'fecha' => $deuda_periodo,
                        'total_debito' => $total,
                        'total_credito' => NULL,
                        //'total_diferencia' => $diferencia,
                        'documento' => $folio_documento,
                        'tipo_documento' => $tipo_documento,
                        'encabezado_id' => $idEncabezado,
                        'caja_id' => $caja_id,
                        'user_id' => $user_id,
                        'empresa_id' => $empresa_id 
                    ];
                    $datoDebito = [
                        'debito_id' => $debito_id,
                        'total_debito' => $total,
                        'estado_id' => 11//Ingresado
                    ];
                    
                    ComprobanteDetalle::createComprobanteDetalle($datosDeb);
                    Debito::updateEstadoDebito($datoDebito);
                
                    //INICIO Generar registro de bitácora
                    $bitacoraTipo = BitacoraTipo::where("clasificacion", "=", "conciliacion-masiva")->where("cobro_id", "=", $cobro_id)->first();
                    $datoBitacora = [
                        'bitacora_tipo_id' => $bitacoraTipo->id,
                        'categoria' => $bitacoraTipo->descripcion,                       
                        'fecha' => now(),
                        'glosa' => 'Glosa: '. $nombre_pagador .' Fecha: ' .$fecha . ' Monto: $' . number_format($monto, 0, ',', '.') . ' ID: ' . $credito_id,
                        'parametro1' => $nombre_pagador,
                        'parametro2' => $fecha,
                        'parametro3' => $monto,
                        'parametro4' => $folio_documento,
                        'rut' => $rut,
                        'texto' => 'Glosa: '. $nombre_pagador .' Fecha: ' .$fecha . ' Monto: $' . number_format($monto, 0, ',', '.') . ' ID: ' . $credito_id,
                        'clasificacion' => 'proceso',
                        'modulo' =>'conciliacion',
                        'modulo_id' => $idEncabezado,
                        'modulo_type' => 'App\Models\ComprobanteEncabezado',
                        'empresa_id' => $empresa_id,
                    ];
                    Bitacora::createBitacora($datoBitacora);
                    //FIN Generar registro de bitácora


                }

            }

       return $creditos;

    }

    public static function storeCierreCaja(int $caja_id, int $user_id, $forzarCierre)
    {

        $resumen = ComprobanteEncabezado::select(
                                    DB::Raw("SUM(total_debito) as total_debito"),
                                    DB::Raw("SUM(total_credito) as total_credito"),
                                    DB::Raw("COUNT(id) as cantidad"),
                                )
                                ->where("user_id", $user_id)
                                ->where("caja_id", $caja_id)
                                ->first();

        $total_debito = $resumen->total_debito;
        $total_credito = $resumen->total_credito;
        $cantidad = $resumen->cantidad;

        $e = Caja::cierreCaja($caja_id, $total_debito, $total_credito, $cantidad, $forzarCierre, $user_id);

        return $e;

    }

    public static function storeReversaComprobante($id_encabezado)
    {
        $estado = false;

        $estado_id = 14;//reversado
        $estado_deb = 1;//activo
        $estado_cred = 4;//pendiente

        try {

            $encabezado = ComprobanteEncabezado::find($id_encabezado);
            $empresa_id = $encabezado->empresa_id;

            $detalles = ComprobanteDetalle::where("encabezado_id", "=", $id_encabezado)->get();

            ComprobanteEncabezado::where('id', $id_encabezado)->update(['estado_id' => $estado_id, 'updated_at' => now()]);
            
            foreach ($detalles as $detalle) {

                ComprobanteDetalle::where('id', $detalle->id)->update(['estado_id' => $estado_id, 'updated_at' => now()]);

                    if(!empty($detalle->debito_id))
                    {
                        
                        Debito::where('id', $detalle->debito_id)->update(['estado_id' => $estado_deb, 'updated_at' => now()]);

                    }
                    if(!empty($detalle->credito_id))
                    {

                        Credito::where('id', $detalle->credito_id)->update(['estado_id' => $estado_cred, 'updated_at' => now()]);
                    
                    }
                    if(!empty($detalle->rendicion_id))
                    {

                        Rendicion::where('id', $detalle->rendicion_id)->update(['estado_id' => $estado_cred, 'credito_id' => NULL, 'encabezado_id' => NULL, 'updated_at' => now()]);

                    }
    
            }

                $datoBitacora = [
                    'categoria' => 'reversa conciliación',
                    'fecha' => now(),
                    'glosa' => 'ID Comprobante: '. $encabezado->id .' Rut: ' .$encabezado->rut_pagador . ' Nombre: ' . $encabezado->nombre_pagador,
                    'parametro1' => $encabezado->nombre_pagador,
                    'parametro2' => $encabezado->rut_pagador,
                    'parametro3' => $encabezado->total_debito,
                    'parametro4' => $encabezado->total_credito,
                    'rut' => $encabezado->rut_pagador,
                    'texto' => 'ID Comprobante: '. $encabezado->id .' Rut: ' .$encabezado->rut_pagador . ' Nombre: ' . $encabezado->nombre_pagador,
                    'clasificacion' => 'proceso',
                    'modulo' =>'conciliacion',
                    'modulo_id' => $encabezado->id,
                    'modulo_type' => 'App\Models\ComprobanteEncabezado',
                    'empresa_id' => $empresa_id,
                ];
                                
            Bitacora::createBitacora($datoBitacora);

            $estado = true;

        } catch(Exception $e) {
            
            $estado =  $e->getMessage();

        }

        return $estado;
    }

    public static function debitos()
    {
        return view('web.conciliaciones.debitos');
    }

    public static function debitosComprobantes()
    {
        return view('web.conciliaciones.debitos-comprobantes');
    }    
}
