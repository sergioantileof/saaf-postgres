<?php

namespace App\Class;

use App\Models\AgendaProceso;
use App\Models\Bitacora;
use App\Models\BitacoraTipo;
use App\Models\Cliente;
use App\Models\Debito;
use App\Models\Deuda;
use App\Helpers\Rut;
use Illuminate\Support\Facades\DB;

class DebitoClass 
{

    static public function  generarDebitos(int $IdAgenda, int $cobroId, int $empresaId, int $subnominaId, int $userId, string $categoria, string $tipoDocumento, string $plazoVencimiento, int $recauda, string $categoriaAgenda, array $configuraciones)
    {

        $activarNominaRecaudacion = (isset($configuraciones["activarNominaRecaudacion"])) ? $configuraciones["activarNominaRecaudacion"]["valor"] : NULL;
        $debitoCampoSumaTotal = (isset($configuraciones["debitoCampoSumaTotal"])) ? $configuraciones["debitoCampoSumaTotal"]["valor"] : NULL;
        $debitoCampoRut = (isset($configuraciones["debitoCampoRut"])) ? $configuraciones["debitoCampoRut"]["valor"] : NULL;
        $debitoCampoCodigo = (isset($configuraciones["debitoCampoCodigo"])) ? $configuraciones["debitoCampoCodigo"]["valor"] : NULL;
        $debitoCampoFolio = (isset($configuraciones["debitoCampoFolio"])) ? $configuraciones["debitoCampoFolio"]["valor"] : NULL;
        $debitoCampoRazonSocial = (isset($configuraciones["debitoCampoRazonSocial"])) ? $configuraciones["debitoCampoRazonSocial"]["valor"] : NULL;
        $debitoUnicoPorNomina = (isset($configuraciones["debitoUnicoPorNomina"])) ? $configuraciones["debitoUnicoPorNomina"]["valor"] : NULL;
        $debitoUnicoCampoRut = (isset($configuraciones["debitoUnicoCampoRut"])) ? $configuraciones["debitoUnicoCampoRut"]["valor"] : NULL;
        $debitoUnicoCampoRazonSocial = (isset($configuraciones["debitoUnicoCampoRazonSocial"])) ? $configuraciones["debitoUnicoCampoRazonSocial"]["valor"] : NULL;

        $contar = 0;

        if( ((int)$recauda === 1) && ($activarNominaRecaudacion === true))
        {
            AgendaProceso::updateAgenda($IdAgenda, 16, 'Inicia evaluación de generación de débitos.', 'débitos', $categoriaAgenda);


            if($debitoUnicoPorNomina === false && $activarNominaRecaudacion === true )
            {
                
                $select[] = "deudas.$debitoCampoRut as rut";
                $select[] = "deudas.$debitoCampoCodigo as poliza";
                $select[] = "deudas.$debitoCampoRazonSocial as razon_social";
                $select[] = "deudas.$debitoCampoFolio as folio_documento";
                $select[] = "deudas.periodo as periodo";
                $select[] = "deudas.cliente_id as cliente_id";
                $select[] = DB::Raw("ROUND(".\App\Support\SqlCompat::decimal("SUM(deudas.$debitoCampoSumaTotal)").", 0) as total");
                $select[] = DB::Raw("(deudas.periodo + INTERVAL '$plazoVencimiento days') as vencimiento");

                $group[] = "deudas.$debitoCampoRut";
                $group[] = "deudas.$debitoCampoCodigo";
                $group[] = "deudas.$debitoCampoRazonSocial";
                $group[] = "deudas.$debitoCampoFolio";
                $group[] = "deudas.periodo";   
                $group[] = "deudas.cliente_id";

                $debitos = Deuda::select($select)
                        ->where('deudas.subnomina_id', '=', $subnominaId)
                        ->where('deudas.created_at', '>=', date("Y-m-d 00:00:00"))
                        ->groupBy($group)
                        ->get();

            }elseif($debitoUnicoPorNomina === true && $activarNominaRecaudacion === true )
            {
                $select[] = "deudas.periodo as periodo";
                $select[] = "deudas.cliente_id as cliente_id";
                $select[] = DB::Raw("ROUND(".\App\Support\SqlCompat::decimal("SUM(deudas.$debitoCampoSumaTotal)").", 0) as total");
                $select[] = DB::Raw("(deudas.periodo + INTERVAL '$plazoVencimiento days') as vencimiento");

                $debitos = Deuda::select($select)
                        ->where('deudas.subnomina_id', '=', $subnominaId)
                        ->where('deudas.created_at', '>=', date("Y-m-d 00:00:00"))
                        ->groupBy(["periodo", "cliente_id"])
                        ->get();
            }

            $totalDebitos = $debitos->count();
            $matriz = [];

            if($totalDebitos > 0){

                AgendaProceso::updateAgenda($IdAgenda, 16, 'Inicia proceso de generación de débitos.', 'débitos', $categoriaAgenda);
                foreach($debitos as $debito)
                {
                    
                    if($debitoUnicoPorNomina === false)
                    {
                        $clienteId = $debito->cliente_id;

                        if(empty($clienteId))
                        {
                            $nombres = $debito->razon_social;
                            $apellidoPaterno = NULL; 
                            $apellidoMaterno = NULL;
                            $rut = $debito->rut;
                            $dv = Rut::obtieneDv($rut);
                            $codigo = $debito->rut;
                            $tipoPersona = ($rut >= 50000000) ? "juridico" : "natural"; 
                            $estadoId = 1;
                            $nuevosContactos = '0';
                            $contactoCel = '1';
                            $contactoSms = '1';
                            $contactoWsp = '1';
                            $contactoEmail = '1';

                            $clienteId = Cliente::createClienteFull($nombres, $apellidoPaterno, $apellidoMaterno, $rut, $dv, $codigo, $tipoPersona, $estadoId, $empresaId, $cobroId, $nuevosContactos, $contactoCel, $contactoSms, $contactoWsp, $contactoEmail);    

                        }

                        $folio_documento = ($debito->folio_documento == 0) ? (substr(str_replace(["-","/"], ["",""], $debito->periodo), 0, 6).$debito->poliza): $debito->folio_documento;

                        $matriz = [
                            'periodo' => $debito->periodo,
                            'vencimiento' => $debito->vencimiento,
                            'contrato' => str_replace(["-","/",".",","], ["","","",""], $debito->poliza),
                            'rut' => $debito->rut,
                            'razon_social' => $debito->razon_social,
                            'tipo_documento' => $tipoDocumento,
                            'folio_documento' => preg_replace('/[^0-9]/', '', $folio_documento),
                            'total' => $debito->total,
                            'abono' => 0,
                            'categoria' =>$categoria,
                            'user_id' => $userId,
                            'subnomina_id' => $subnominaId,
                            'cobro_id' => $cobroId,
                            'empresa_id' => $empresaId,
                            'cliente_id' => $clienteId
                        ];

                    }elseif($debitoUnicoPorNomina === true)
                    {

                        $cliente = Cliente::select("id")->where("rut", "=", $debitoUnicoCampoRut)->first();

                        $folio_documento = str_replace(["-","/"], ["",""], $debito->periodo) . $debitoUnicoCampoRut; 

                        $matriz = [
                            'periodo' => $debito->periodo,
                            'vencimiento' => $debito->vencimiento,
                            'contrato' => $debitoUnicoCampoRut,
                            'rut' => $debitoUnicoCampoRut,
                            'razon_social' => $debitoUnicoCampoRazonSocial,
                            'tipo_documento' => $tipoDocumento,
                            'folio_documento' => $folio_documento,
                            'total' => $debito->total,
                            'abono' => 0,
                            'categoria' =>$categoria,
                            'user_id' => $userId,
                            'subnomina_id' => $subnominaId,
                            'cobro_id' => $cobroId,
                            'empresa_id' => $empresaId,
                            'cliente_id' => $cliente->id
                        ];

                    }

                    if(!empty($matriz))
                    {
                        
                        $deb = Debito::createDebito($matriz);

                        if( $deb > 0)
                        {
                                            
                            //INICIO Generar registro de bitácora
                            $bitacoraTipo = BitacoraTipo::where("clasificacion", "=", "carga-debito")->where("cobro_id", "=", $cobroId)->first();
                            $datoBitacora = [
                                'bitacora_tipo_id' => $bitacoraTipo->id,
                                'categoria' => $bitacoraTipo->descripcion,
                                'fecha' => now(),
                                'glosa' => "Período: $debito->periodo Monto: $".number_format($debito->total, 0, ',', '.')." Folio Documento: $folio_documento",
                                'parametro1' => $debito->periodo,
                                'parametro2' => $debito->total,
                                'parametro3' => $folio_documento,
                                'parametro4' => $tipoDocumento,
                                'rut' => $debito->rut,
                                'texto' => "Período: $debito->periodo Monto: $$debito->total Folio Documento: $folio_documento",
                                'clasificacion' => 'proceso',
                                'modulo' => 'deuda',
                                'modulo_id' => $deb,
                                'modulo_type' => 'App\Models\Debito',
                                'empresa_id' => $empresaId
                            ];
                            Bitacora::createBitacora($datoBitacora);
                            //FIN Generar registro de bitácora

                        }

                        if($deb > 0)
                        {
                            $contar++;
                        }

                    }else{
                    
                        AgendaProceso::updateAgenda($IdAgenda, 17, 'Error: no se pudo realizar la creación del débito', 'débitos', $categoriaAgenda);                

                    }

                }

                if( $contar > 0)
                {
               
                    AgendaProceso::updateAgenda($IdAgenda, 16, 'Finaliza proceso de generación de débitos, se generaron ' . $contar . ' registros', 'débitos', $categoriaAgenda);                
               
                }else
                {

                    AgendaProceso::updateAgenda($IdAgenda, 16, 'Finaliza proceso de generación de débitos, no se generaron nuevos registros', 'débitos', $categoriaAgenda);  

                }
            
            }else
            {
                
                AgendaProceso::updateAgenda($IdAgenda, 16, 'Finaliza evaluación de generación de débitos, se generaron registros', 'débitos', $categoriaAgenda);                

            }

        }

        return $contar;
    }
    
}
