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
                $paterno = $deuda->apellidos_1;
                $materno = $deuda->apellidos_2;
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

                    $cliente_id = Cliente::createCliente($nombres, $paterno, $materno, $rut, $dv, $codigo, $tipoPersona, $estadoId, $empresaId, $cobroId);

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

    static public function generarProcesoActualizarClientes($IdAgenda, $subnominaId, $categoriaAgenda, $estadoFinal = 16)
    {

        $categoria = 'actualización información clientes';

        AgendaProceso::updateAgenda($IdAgenda, 16, 'Inica proceso de actualización de clientes.', $categoria, $categoriaAgenda);

        $cantidad = 0;
        $chunk = 10000;
        $subnomina = Subnomina::find($subnominaId);
        $cobroId = $subnomina->cobro_id;  

        $columnas = ColumnaNomina::leftJoin("columnas", "columnas.id", "=", "columna_nominas.columna_id")
                                    ->select("columnas.nombre", "columna_nominas.columna_id", "columna_nominas.actualizar_campo")
                                    ->where("columna_nominas.tipo", "=", "entrada")
                                    ->where("columna_nominas.cobro_id", "=", $cobroId)
                                    ->where("columna_nominas.actualizar", "=", "1")
                                    ->get();

        if($columnas->count() > 0)
        {

            $whereNull = [];
            $camposActualiza = [];

            foreach($columnas as $c => $columna)
            {
                $campoNombre = $columna->nombre;
                $campoActualizarCampo = $columna->actualizar_campo;

                $whereNull[] = "deudas.".$campoNombre; 
                $camposActualiza[$c]['campoTitulo'] = $campoActualizarCampo;
                $camposActualiza[$c]['campoNombre'] = $campoNombre;
            }

            $deudasContar = Deuda::leftJoin("clientes", "clientes.rut", "=", "deudas.rut_2")->where("deudas.subnomina_id", "=", $subnominaId)
                            ->where(function($query) use ($whereNull){
                                $query->orWhereNull($whereNull);
                            })
                            ->whereNotNull("clientes.rut")
                            ->count();

            if($deudasContar > 0)
            {

                Deuda::leftJoin("clientes", "clientes.rut", "=", "deudas.rut_2")
                            ->select(
                                    "deudas.id",
                                    "deudas.rut_2",
                                    "deudas.dv_2",
                                    "clientes.nombres as nombres",
                                    "clientes.apellidos as apellidoPaterno",
                                    "clientes.apellido_materno as apellidoMaterno",
                                    "clientes.sexo as sexo",
                                    "clientes.fecha_nacimiento as fechaNacimiento"
                            )
                            ->where("deudas.subnomina_id", "=", $subnominaId)
                            ->where(function($query) use ($whereNull){
                                $query->orWhereNull($whereNull);
                            })
                            ->whereNotNull("clientes.rut")
                            ->chunk($chunk, function($deudas) use($IdAgenda, $categoria, $categoriaAgenda, $camposActualiza, &$cantidad)
                                {
                                    foreach($deudas as $deuda)
                                    {
                                        $valores = [];
                                        $update = [];
                                        $id = $deuda->id;

                                        $nombres = $deuda->nombres;
                                        $apellidoPaterno = $deuda->apellidoPaterno;
                                        $apellidoMaterno = $deuda->apellidoMaterno;
                                        $sexo = $deuda->sexo;
                                        $fechaNacimiento = $deuda->fechaNacimiento;

                                        $valores['nombres'] = $nombres;
                                        $valores['apellidoPaterno'] = $apellidoPaterno;
                                        $valores['apellidoMaterno'] = $apellidoMaterno;
                                        $valores['sexo'] = $sexo;
                                        $valores['fechaNacimiento'] = $fechaNacimiento;

                                        foreach($camposActualiza as $campoActualiz)
                                        {
                                            $campoTitulo = $campoActualiz['campoTitulo'];
                                            $campoNombre = $campoActualiz['campoNombre'];

                                            if(array_key_exists($campoTitulo, $valores))
                                            {
                                                $update[$campoNombre] = $valores[$campoTitulo];
                                            }
                                        }

                                        if(!empty($update))
                                        {
                                            $update['estado_id'] = 7;
                                            Deuda::where('id', $id)->update($update);
                                        }

                                        $cantidad++;
                                    }
                                            
                                    AgendaProceso::updateAgenda($IdAgenda, 16, 'Filas procesadas ' . number_format($cantidad, 0, ',', '.'), $categoria, $categoriaAgenda);

                                    return $cantidad;
                                }
                            );


                AgendaProceso::updateAgenda($IdAgenda, $estadoFinal, 'Finaliza iteración de clientes, registros: ' . number_format($cantidad, 0, ',', '.'), $categoria, $categoriaAgenda);

            }else
            {
            
                AgendaProceso::updateAgenda($IdAgenda, $estadoFinal, 'No existen coincidencias de clientes para actualizar', $categoria, $categoriaAgenda);
            
            }

        }else
        {

            AgendaProceso::updateAgenda($IdAgenda, $estadoFinal, 'No existen columnas a actualizar desde la base de clientes', $categoria, $categoriaAgenda);

        }

        return true;
    }  
    
    static public function generarProcesoActualizarClientesNominaEspecial($IdAgenda, $subnominaId, $categoriaAgenda, $estadoFinal = 16)
    {

        $categoria = 'actualización información clientes';

        AgendaProceso::updateAgenda($IdAgenda, 16, 'Inica proceso de actualización de clientes.', $categoria, $categoriaAgenda);

        $cantidad = 0;
        $chunk = 10000;
        $subnomina = Subnomina::find($subnominaId);
        $cobroId = 26;  

        /*
            $matriz = [
                    ["id" => "41", "titulo" => "Sexo", "nombre"  => "disponible_7", "actualizar_campo" => "sexo"],
                    ["id" => "77", "titulo" => "Nombres", "nombre"  => "nombres_3", "actualizar_campo" => "nombre"],
                    ["id" => "78", "titulo" => "Apellido Paterno", "nombre"  => "apellidos_p_3", "actualizar_campo" => "apellidoPaterno"],
                    ["id" => "79", "titulo" => "Apellido Materno", "nombre"  => "apellidos_m_3", "actualizar_campo" => "apellidoMaterno"],
                    ["id"  => "91", "titulo" => "FecNacimiento", "nombre" => "fecha_4", "actualizar_campo" => "fechaNacimiento"]
            ];
        */

        $columnas = ColumnaNomina::leftJoin("columnas", "columnas.id", "=", "columna_nominas.columna_id")
                                    ->select("columnas.nombre", "columna_nominas.columna_id", "columna_nominas.actualizar_campo")
                                    ->where("columna_nominas.tipo", "=", "entrada")
                                    ->where("columna_nominas.cobro_id", "=", $cobroId)
                                    ->whereIn("columna_nominas.columna_id", [41, 77, 78, 79, 91])
                                    ->get();

        if($columnas->count() > 0)
        {

            $whereNull = [];
            $camposActualiza = [];

            foreach($columnas as $c => $columna)
            {
                $campoNombre = $columna->nombre;
                $campoActualizarCampo = $columna->actualizar_campo;

                $whereNull[] = "deudas.".$campoNombre; 
                $camposActualiza[$c]['campoTitulo'] = $campoActualizarCampo;
                $camposActualiza[$c]['campoNombre'] = $campoNombre;
            }

            $deudasContar = Deuda::leftJoin("clientes", "clientes.rut", "=", "deudas.rut_3")->where("deudas.subnomina_id", "=", $subnominaId)
                            ->where(function($query) use ($whereNull){
                                $query->orWhereNull($whereNull);
                            })
                            ->whereNotNull("clientes.rut")
                            ->count();

            if($deudasContar > 0)
            {

                Deuda::leftJoin("clientes", "clientes.rut", "=", "deudas.rut_3")
                            ->select(
                                    "deudas.id",
                                    "deudas.rut_3",
                                    "deudas.dv_3",
                                    "clientes.nombres as nombres",
                                    "clientes.apellidos as apellidoPaterno",
                                    "clientes.apellido_materno as apellidoMaterno",
                                    "clientes.sexo as sexo",
                                    "clientes.fecha_nacimiento as fechaNacimiento"
                            )
                            ->where("deudas.subnomina_id", "=", $subnominaId)
                            ->where(function($query) use ($whereNull){
                                $query->orWhereNull($whereNull);
                            })
                            ->whereNotNull("deudas.rut_3")
                            ->whereNotNull("clientes.rut")
                            ->chunk($chunk, function($deudas) use($IdAgenda, $categoria, $categoriaAgenda, $camposActualiza, &$cantidad)
                                {
                                    foreach($deudas as $deuda)
                                    {
                                        $valores = [];
                                        $update = [];
                                        $id = $deuda->id;

                                        $nombres = $deuda->nombres;
                                        $apellidoPaterno = $deuda->apellidoPaterno;
                                        $apellidoMaterno = $deuda->apellidoMaterno;
                                        $sexo = $deuda->sexo;
                                        $fechaNacimiento = $deuda->fechaNacimiento;

                                        $valores['nombres'] = $nombres;
                                        $valores['apellidoPaterno'] = $apellidoPaterno;
                                        $valores['apellidoMaterno'] = $apellidoMaterno;
                                        $valores['sexo'] = $sexo;
                                        $valores['fechaNacimiento'] = $fechaNacimiento;

                                        foreach($camposActualiza as $campoActualiz)
                                        {
                                            $campoTitulo = $campoActualiz['campoTitulo'];
                                            $campoNombre = $campoActualiz['campoNombre'];

                                            if(array_key_exists($campoTitulo, $valores))
                                            {
                                                $update[$campoNombre] = $valores[$campoTitulo];
                                            }
                                        }

                                        if(!empty($update))
                                        {
                                            $update['estado_id'] = 7;
                                            Deuda::where('id', $id)->update($update);
                                        }

                                        $cantidad++;
                                    }
                                            
                                    AgendaProceso::updateAgenda($IdAgenda, 16, 'Filas procesadas ' . number_format($cantidad, 0, ',', '.'), $categoria, $categoriaAgenda);

                                    return $cantidad;
                                }
                            );


                AgendaProceso::updateAgenda($IdAgenda, $estadoFinal, 'Finaliza iteración de clientes, registros: ' . number_format($cantidad, 0, ',', '.'), $categoria, $categoriaAgenda);

            }else
            {
            
                AgendaProceso::updateAgenda($IdAgenda, $estadoFinal, 'No existen coincidencias de clientes para actualizar', $categoria, $categoriaAgenda);
            
            }

        }else
        {

            AgendaProceso::updateAgenda($IdAgenda, $estadoFinal, 'No existen columnas a actualizar desde la base de clientes', $categoria, $categoriaAgenda);

        }

        return true;
    }      
}
