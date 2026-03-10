<?php

namespace App\Class;

use App\Models\AgendaProceso;
use App\Models\Bitacora;
use App\Models\BitacoraTipo;
use App\Models\Debito;
use App\Models\Deuda;
use Illuminate\Support\Facades\DB;

class DebitoClass 
{

    static public function generarDebitos($IdAgenda, $cobroId, $empresaId, $subnominaId, $userId, $categoria, $tipoDocumento, $plazoVencimiento, $recauda, $categoriaAgenda)
    {

        $contar = 0;

        if( $recauda == 1)
        {
            AgendaProceso::updateAgenda($IdAgenda, 16, 'Inicia evaluación de generación de débitos.', 'débitos', $categoriaAgenda);

            $debitos = Deuda::select(
                        "deudas.rut as rut",
                        "deudas.poliza as poliza",
                        "deudas.razon_social as razon_social",
                        "deudas.folio_documento as folio_documento",
                        "deudas.periodo as periodo",
                        DB::Raw("ROUND(SUM(deudas.total)::numeric, 0) as total"),
                        DB::Raw("(deudas.periodo + INTERVAL '$plazoVencimiento days') as vencimiento"),
                        )
                    ->where('deudas.subnomina_id', '=', $subnominaId)
                    ->where('deudas.created_at', '>=', date("Y-m-d 00:00:00"))
                    ->groupBy([
                            "deudas.rut",
                            "deudas.poliza",
                            "deudas.razon_social",
                            "deudas.folio_documento",
                            "deudas.periodo"
                        ])
                    ->get();

            $totalDebitos = $debitos->count();

            if($totalDebitos > 0){

                AgendaProceso::updateAgenda($IdAgenda, 16, 'Inicia proceso de generración de débitos.', 'débitos', $categoriaAgenda);
                foreach($debitos as $debito)
                {
                    $folio_documento = ($debito->folio_documento == 0) ? (substr(str_replace("-", "", $debito->periodo), 0, 6).$debito->poliza): $debito->folio_documento;

                    $matriz = [
                        'periodo' => $debito->periodo,
                        'vencimiento' => $debito->vencimiento,
                        'contrato' => $debito->poliza,
                        'rut' => $debito->rut,
                        'razon_social' => $debito->razon_social,
                        'tipo_documento' => $tipoDocumento,
                        'folio_documento' => $folio_documento,
                        'total' => $debito->total,
                        'abono' => 0,
                        'categoria' =>$categoria,
                        'user_id' => $userId,
                        'subnomina_id' => $subnominaId,
                        'cobro_id' => $cobroId,
                        'empresa_id' => $empresaId,
                    ];

                    $deb = Debito::createDebito($matriz);//devuelve el id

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
                        ];
                        Bitacora::createBitacora($datoBitacora);
                        //FIN Generar registro de bitácora

                    }

                    if($deb > 0)
                    {
                        $contar++;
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