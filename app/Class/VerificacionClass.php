<?php

namespace App\Class;

use App\Models\AgendaProceso;
use App\Models\Cliente;
use App\Models\ColumnaNomina;
use App\Models\Contacto;
use App\Models\Deuda;
use App\Models\Subnomina;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class VerificacionClass
{
    static public function fechaDiferenciaDias($IdAgenda, $subnominaId, $categoriaAgenda)
    {

        $categoria = 'creación clientes';

        AgendaProceso::updateAgenda($IdAgenda, 16, 'Inica proceso de creación de clientes.', $categoria, $categoriaAgenda);

        $key = 0;
        $estadoId = 1;
        $subnomina = Subnomina::find($subnominaId);
        $cobroId = $subnomina->cobro_id;

        $deudas = Deuda::select("deudas.id", "deudas.rut", "deudas.dv", "deudas.razon_social", "deudas.poliza", "deudas.empresa_id", "deudas.email", "deudas.telefono")
                                ->where("deudas.subnomina_id", "=", $subnominaId)
                                ->where("deudas.cobro_id", "=", $cobroId)
                                ->whereNull("deudas.cliente_id")
                                ->whereNotNull("deudas.rut")
                                ->get();

        if(!empty($deudas))
        {

            AgendaProceso::updateAgenda($IdAgenda, 16, 'Inica iteración de campañas para crear clientes', $categoria, $categoriaAgenda);

            foreach($deudas as $key => $deuda)
            {
                $id = $deuda->id;
                $rut = $deuda->rut;
                $dv = $deuda->dv;
                $razonSocial = $deuda->razon_social;
                $empresaId = $deuda->empresa_id;
                $poliza = $deuda->poliza;

                $email = $deuda->email;
                $telefono = $deuda->telefono;

                $cliente = Cliente::select("clientes.id")->where("clientes.rut", "=", $rut)->first();

                if(!empty($cliente))
                {

                    $cliente_id = $cliente->id;

                    Deuda::where('id', $id)->update(['cliente_id' => $cliente_id, 'updated_at' => now()]);

                }elseif(empty($cliente))
                {

                    $nombres = $razonSocial;
                    $paterno = NULL;
                    $materno = NULL;
                    $codigo = $poliza;
                    $tipoPersona = ($rut <= 30000000) ? 'natural' : 'juridica';

                    $cliente_id = Cliente::createCliente($nombres, $paterno, $materno, $rut, $dv, $codigo, $tipoPersona, $estadoId, $empresaId, $cobroId);

                    if($cliente_id > 0)
                    {
                        if(!empty($email))
                        {
                            $nombre = $razonSocial;
                            $valor = $email;
                            $destino = "para";
                            $tipo = "email";
                            Contacto::createContacto($codigo, $nombre, $valor, $destino, $tipo, $cliente_id, $estadoId, $empresaId, $cobroId);
                        }

                        if(!empty($telefono))
                        {
                            $nombre = $razonSocial;
                            $valor = $telefono;
                            $destino = "para";
                            $tipo = "celular";
                            Contacto::createContacto($codigo, $nombre, $valor, $destino, $tipo, $cliente_id, $estadoId, $empresaId, $cobroId);
                        }
                    }

                    Deuda::where('id', $id)->update(['cliente_id' => $cliente_id, 'updated_at' => now()]);
                }
            }

            AgendaProceso::updateAgenda($IdAgenda, 16, 'Finaliza iteración de creación de clientes, registros: ' . $deudas->count(), $categoria, $categoriaAgenda);

        }else
        {
        
            AgendaProceso::updateAgenda($IdAgenda, 16, 'No existen registros para crear clientes', $categoria, $categoriaAgenda);
        
        }

        return $key;
    }

}
