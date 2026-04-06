<?php

namespace App\Http\Controllers;

use App\Helpers\ValidaInput;
use App\Models\AgendaProceso;
use App\Models\Cliente;
use App\Models\Contacto;
use App\Models\Deuda;
use App\Models\EstadoModulo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class ContactoController extends Controller
{

    public function index($id, $idEmp)
    {
        return view('web.contactos.index')->with('id', $id)->with('idEmp', $idEmp);
    }

    public function actualizar()
    {
        $user = Auth::user();

        return view('web.contactos.actualizar')->with('empresa_id', $user->empresa_id);
    }

    public function show($id, Contacto $contacto)
    {
        $estados = EstadoModulo::leftJoin("estados", "estado_modulos.estado_id", "=", "estados.id")->where("estado_modulos.modulo", "=", "contactos")->get();
        return view('web.contactos.show')->with('contacto', $contacto->find($id))->with('estados', $estados);
    }

    public function edit($id, Contacto $contacto)
    {
        $request = Request();
        $idDeuda = $request->input('idde');
        $estados = EstadoModulo::leftJoin("estados", "estado_modulos.estado_id", "=", "estados.id")->where("estado_modulos.modulo", "=", "contactos")->get();
        return view('web.contactos.edit')->with('contacto', $contacto->find($id))->with('estados', $estados)->with('idDeuda', $idDeuda);
    }

    public function update(Request $request, Contacto $contacto)
    {
        $request = $request->all();
        Contacto::where('id', $request['id'])
                    ->update([		
                        'codigo' => $request['codigo'],
                        'nombre' => $request['nombre'],
                        'valor' => $request['valor'],
                        'destino' => $request['destino'],
                        'tipo' => $request['tipo'],
                        'observacion' => $request['observacion'],
                        'estado_id' => $request['estado_id'],
                        'updated_at' => now()               
                    ]);

        $contacto = $contacto->find($request['id']);

        Session::flash('mensaje', 'Contacto actualizado: ' . $contacto->valor);
        return redirect($request['url_redireccion']);
    }

    public static function generaContactoDebitoImportado($IdAgenda, $subnomina_id, $empresaId, $cobroId, $categoriaAgenda)
    {
        AgendaProceso::updateAgenda($IdAgenda, 16, 'Generación de contactos desde importación.', 'generación contactos', $categoriaAgenda);
        $contactos = Deuda::select(
                                    "deudas.poliza", 
                                    "deudas.rut",
                                    "deudas.dv",
                                    "deudas.razon_social",
                                    "deudas.nombres",
                                    "deudas.apellidos_1",
                                    "deudas.apellidos_2",
                                    "deudas.telefono",
                                    "deudas.email",
                                )
                                ->where("subnomina_id", "=", $subnomina_id)
                                ->whereNotNull("deudas.email")
                                ->get();

        foreach($contactos as $contacto)
        {

            $nombres = $contacto->nombres; 
            $apellidos_1 = $contacto->apellidos_1;
            $apellidos_2 = $contacto->apellidos_2;
            $razonSocial = $contacto->razon_social;
            $apellidos =  trim($apellidos_1 . ' ' . $apellidos_2);
            $rut = $contacto->rut;
            $dv = $contacto->dv;
            $codigo = $contacto->poliza;
            $telefono = $contacto->telefono;
            $email = $contacto->email;
            $tipoPersona = ($rut <= 30000000) ? 'natural' : 'juridica';
            $estadoId = 1;

            $clienteId = Cliente::createCliente($nombres, $apellidos_1, $apellidos_2, $rut, $dv, $codigo, $tipoPersona, $estadoId, $empresaId, $cobroId);

                if( ($clienteId > 0) && (!empty($telefono)) )
                {
                    $nombre = trim($nombres . ' ' . $apellidos_1 . ' ' . $apellidos_2);
                    $valor = $telefono;
                    $destino = 'para';
                    $tipo = 'celular';
                    Contacto::createContacto($codigo, $nombre, $valor, $destino, $tipo, $clienteId, $estadoId, $empresaId, $cobroId);
                }

                if( ($clienteId > 0) && (!empty($email)) && (ValidaInput::validaEmail($email)) )
                {
                    $nombre = trim($nombres . ' ' . $apellidos_1 . ' ' . $apellidos_2);
                    $valor = $email;
                    $destino = 'para';
                    $tipo = 'email';
                    Contacto::createContacto($codigo, $nombre, $valor, $destino, $tipo, $clienteId, $estadoId, $empresaId, $cobroId);
                }

        }

            $detalles = Deuda::leftJoin("clientes", "clientes.rut", "=", "deudas.rut")->select("deudas.id", "deudas.rut", "clientes.id as cliente_id")
                            ->where("subnomina_id", "=", $subnomina_id)->whereNotNull("deudas.email")->get();

                foreach ($detalles as $detalle)
                {
                    Deuda::updateClienteId($detalle->id, $detalle->cliente_id);                    
                }
    }
}
