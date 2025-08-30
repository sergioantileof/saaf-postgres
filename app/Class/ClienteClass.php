<?php

namespace App\Class;

use App\Models\AgendaProceso;
use App\Models\Cliente;
use App\Models\Contacto;
use App\Models\Deuda;
use App\Models\Subnomina;

class ClienteClass
{
    static public function generarProcesoCrearClientePrimario($IdAgenda, $subnominaId, $categoriaAgenda)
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
                    $apellidos = NULL;
                    $codigo = $poliza;
                    $tipoPersona = ($rut <= 30000000) ? 'natural' : 'juridica';

                    $cliente_id = Cliente::createCliente($nombres, $apellidos, $rut, $dv, $codigo, $tipoPersona, $estadoId, $empresaId, $cobroId);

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

    static public function generarProcesoCrearClienteSecundario($IdAgenda, $subnominaId, $categoriaAgenda)
    {

        $categoria = 'creación clientes secundario';

        AgendaProceso::updateAgenda($IdAgenda, 16, 'Inica proceso de creación de clientes.', $categoria, $categoriaAgenda);

        $key = 0;
        $estadoId = 1;
        $subnomina = Subnomina::find($subnominaId);
        $cobroId = $subnomina->cobro_id;

        $deudas = Deuda::select("deudas.id", "deudas.rut_2", "deudas.dv_2", "deudas.nombres", "deudas.apellidos_1", "deudas.apellidos_2", "deudas.poliza", "deudas.empresa_id")
                                ->where("deudas.subnomina_id", "=", $subnominaId)
                                ->where("deudas.cobro_id", "=", $cobroId)
                                ->whereNotNull("deudas.rut_2")
                                ->get();

        if(!empty($deudas))
        {

            AgendaProceso::updateAgenda($IdAgenda, 16, 'Inica iteración de campañas para crear clientes', $categoria, $categoriaAgenda);

            foreach($deudas as $key => $deuda)
            {
                $id = $deuda->id;
                $rut = $deuda->rut_2;
                $dv = $deuda->dv_2;
                $nombres = $deuda->nombres;
                $apellidos = $deuda->apellidos_1 . ' ' . $deuda->apellidos_2;
                $empresaId = $deuda->empresa_id;
                $poliza = $deuda->poliza;

                $cliente = Cliente::select("clientes.id")->where("clientes.rut", "=", $rut)->first();

                if(!empty($cliente))
                {

                    $cliente_id = $cliente->id;

                    Deuda::where('id', $id)->update(['cliente_id' => $cliente_id, 'updated_at' => now()]);

                }elseif(empty($cliente))
                {

                    $codigo = $poliza;
                    $tipoPersona = ($rut <= 30000000) ? 'natural' : 'juridica';

                    $cliente_id = Cliente::createCliente($nombres, $apellidos, $rut, $dv, $codigo, $tipoPersona, $estadoId, $empresaId, $cobroId);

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
