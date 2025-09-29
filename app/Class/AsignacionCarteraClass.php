<?php

namespace App\Class;

use App\Models\AgendaProceso;
use App\Models\Deuda;
use App\Models\ProcesoUser;
use App\Models\Subnomina;

class AsignacionCarteraClass 
{

    static public function generarProcesoAsignacion($IdAgenda, $subnominaId, $categoriaAgenda)
    {

        AgendaProceso::updateAgenda($IdAgenda, 16, 'Inica proceso de asignación de cartera.', 'asignación cartera', $categoriaAgenda);

        $fechaMes = date("Y-m-01 00:00:00", strtotime(date("Y-m-d") . "-30 day")); ;
        $matrizUsers = [];
        $key = 0;
        $subnomina = Subnomina::find($subnominaId);
        $cobroId = $subnomina->cobro_id;

        $ejecutiva = Deuda::select("deudas.user_id")->where("deudas.subnomina_id", "<", $subnominaId)->where("deudas.cobro_id", "=", $cobroId)->where("deudas.created_at", ">=", $fechaMes)->distinct("deudas.user_id")->first();

        /* 33 = Asignar campaña a usuario dinámicamente */
        $ejecutivas = ProcesoUser::where("proceso_id", "=", 33)->where("estado_id", "=", 1)
                                    ->where("procesousersable_id", "=", $cobroId)
                                    ->where("procesousersable_type", "=", "App\Models\Cobro")
                                    ->get();


        if((empty($ejecutiva)) && ($ejecutivas->count() == 0))
        {
            AgendaProceso::updateAgenda($IdAgenda, 16, 'No existe información para determinar los usuarios, favor configura los usuarios del proceso', 'asignación cartera', $categoriaAgenda);
        }else
        {
            $default_user_id = (!empty($ejecutiva)) ? $ejecutiva->user_id : 1;

            if($ejecutivas->count() == 0)
            {
                $ejecutivas = Deuda::select("deudas.user_id")->where("deudas.subnomina_id", "<", $subnominaId)->where("deudas.cobro_id", "=", $cobroId)->where("deudas.created_at", ">=", $fechaMes)->distinct("deudas.user_id")->get();
            }

            foreach($ejecutivas as $ejecutiva)
            {
                array_push($matrizUsers, $ejecutiva->user_id);
            }

            $deudas = Deuda::select("deudas.id", "deudas.rut", "deudas.poliza")->where("deudas.subnomina_id", "=", $subnominaId)->where("deudas.cobro_id", "=", $cobroId)->get();

            if(!empty($deudas))
            {

                AgendaProceso::updateAgenda($IdAgenda, 16, 'Inica iteración de campañas para asignación', 'asignación cartera', $categoriaAgenda);

                foreach($deudas as $key => $deuda)
                {
                    $rut = $deuda->rut;            
                    $cliente = Deuda::select("deudas.user_id")->where("deudas.subnomina_id", "<", $subnominaId)->where("deudas.cobro_id", "=", $cobroId)->where("deudas.rut", "=", $rut)->orderBy("deudas.id", "desc")->first();

                    if(!empty($cliente))
                    {
                        $user_id = $cliente->user_id;

                            if(in_array($user_id, $matrizUsers))
                            {
                                $user_id = $cliente->user_id;
                            }else
                            {
                                if(count($matrizUsers) > 0)
                                {
                                    $numeroAleatorio = rand(0, (count($matrizUsers)-1));
                                    $user_id = $matrizUsers[$numeroAleatorio];
                                }else
                                {
                                    $user_id = $default_user_id;
                                }
                            }
                        Deuda::where('id', $deuda->id)->update(['user_id' => $user_id, 'updated_at' => now()]);
                    }else
                    {
                        if(count($matrizUsers) > 0)
                        {
                            $numeroAleatorio = rand(0, (count($matrizUsers)-1));
                            $user_id = $matrizUsers[$numeroAleatorio];
                        }else
                        {
                            $user_id = $default_user_id;
                        }
                        Deuda::where('id', $deuda->id)->update(['user_id' => $user_id, 'updated_at' => now()]);
                    }
                }

                AgendaProceso::updateAgenda($IdAgenda, 16, 'Finaliza iteración de campañas para asignación, registros: ' . $deudas->count(), 'asignación cartera', $categoriaAgenda);

            }else
            {
            
                AgendaProceso::updateAgenda($IdAgenda, 16, 'No existen registros para asignación', 'asignación cartera', $categoriaAgenda);
            
            }

        }

        return $key;
    }

}