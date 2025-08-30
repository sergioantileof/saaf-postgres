<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\ClienteMedioPago;
use App\Models\ClienteParametro;
use App\Models\Deuda;
use App\Models\Empresa;
use App\Models\EstadoModulo;
use App\Models\MedioPago;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Transbank\Webpay\Oneclick\MallInscription;
use Transbank\Webpay\Oneclick\MallTransaction;
use Transbank\Webpay\Oneclick;

class ClienteController extends Controller
{
    public function index($id)
    {
        return view('web.clientes.index')->with('id', $id);
    }

    public function parametros($id)
    {

        $polizasmatriz = [];
        $cliente = Cliente::find($id);
        $estados = EstadoModulo::leftJoin("estados", "estado_modulos.estado_id", "=", "estados.id")->where("estado_modulos.modulo", "=", "clientes")->get();
        $clienteParametros = ClienteParametro::where("cliente_id", "=", $id)->get();

        foreach($clienteParametros as $clienteParametro)
        {
            $polizasmatriz[] = $clienteParametro->codigo;
        }

        $polizas = Deuda::select("poliza", "cobro_id")->distinct(["poliza", "cobro_id"])->where("cliente_id", "=", $id)->whereNotIn("poliza", $polizasmatriz)->get();

        return view('web.clientes.parametros')->with('cliente', $cliente)->with('estados', $estados)->with('polizas', $polizas)->with('clienteParametros', $clienteParametros);

    }

    public function storeParametros(Request $request)
    {
        $user = Auth::user();
        $url = $request->input('url');
        $clienteId = $request->input('clienteId');
        $clienteRut = $request->input('clienteRut');
        $ids = $request->input('ids');
        $codigos = $request->input('codigos');
        $cobro_ids = $request->input('cobro_ids');
        $dia_avisos = $request->input('dia_avisos');
        $metodo_envios = $request->input('metodo_envios');
        $generar_comprobantes = $request->input('generar_comprobantes');
        $generar_nomina_asegurados = $request->input('generar_nomina_asegurados');
        $generar_comprobante_pagos = $request->input('generar_comprobante_pagos');
        $estado_ids = $request->input('estado_ids');

        for($i = 0 ; $i < count($codigos) ; $i++)
        {
            if( (!empty($codigos[$i])) && ($ids[$i] == 0) )
            {
                
                ClienteParametro::create([
                    'cliente_id' => $clienteId,
                    'rut' => $clienteRut,
                    'codigo' => $codigos[$i],
                    'dia_aviso' => $dia_avisos[$i],
                    'metodo_envio' => $metodo_envios[$i],
                    'generar_comprobante' => $generar_comprobantes[$i],
                    'generar_nomina_asegurado' => $generar_nomina_asegurados[$i],
                    'generar_comprobante_pago' => $generar_comprobante_pagos[$i],
                    'estado_id' => $estado_ids[$i],
                    'cobro_id' => $cobro_ids[$i],
                    'user_id' => $user->id,
                    'created_at' => NOW(),
                    'updated_at' => NOW()
                ]);

            }elseif( (!empty($codigos[$i])) && ($ids[$i] > 0) )
            {

                ClienteParametro::where("id", "=", $ids[$i])
                    ->update([
                        'codigo' => $codigos[$i],
                        'dia_aviso' => $dia_avisos[$i],
                        'metodo_envio' => $metodo_envios[$i],
                        'generar_comprobante' => $generar_comprobantes[$i],
                        'generar_nomina_asegurado' => $generar_nomina_asegurados[$i],
                        'generar_comprobante_pago' => $generar_comprobante_pagos[$i],
                        'estado_id' => $estado_ids[$i],
                        'updated_at' => NOW()
                    ]);

            }
        }

        return Redirect($url);

        //dd($clienteId, $codigos, $dia_avisos, $metodo_envios, $generar_comprobantes, $generar_nomina_asegurados, $generar_comprobante_pagos, $estado_ids);
    }

    public function show($id, Cliente $cliente)
    {
        $empresas = Empresa::all();
        $estados = EstadoModulo::leftJoin("estados", "estado_modulos.estado_id", "=", "estados.id")->where("estado_modulos.modulo", "=", "clientes")->get();
        return view('web.clientes.show')->with('cliente', $cliente->find($id))->with('empresas', $empresas)->with('estados', $estados);
    }

    public function edit($id, Cliente $cliente)
    {
        $empresas = Empresa::all();
        $estados = EstadoModulo::leftJoin("estados", "estado_modulos.estado_id", "=", "estados.id")->where("estado_modulos.modulo", "=", "clientes")->get();
        return view('web.clientes.edit')->with('cliente', $cliente->find($id))->with('empresas', $empresas)->with('estados', $estados);
    }

    public function update(Request $request, Cliente $cliente)
    {
        $request = $request->all();

        $urlPrevia = $request['urlPrevia'];

        Cliente::where('id', $request['id'])
                    ->update([
                        'nombres' => $request['nombres'],
                        'apellidos' => $request['apellidos'],
                        'rut' => $request['rut'],
                        'dv' => $request['dv'],
                        'contacto_cel' => $request['contacto_cel'],
                        'contacto_sms' => $request['contacto_sms'],
                        'contacto_wsp' => $request['contacto_wsp'],
                        'contacto_email' => $request['contacto_email'],
                        'tipo_persona' => $request['tipo_persona'],
                        'estado_id' => $request['estado_id'],
                        'updated_at' => now()               
            ]);

        $cliente = $cliente->find($request['id']);

        session()->flash('mensaje', 'Cliente actualizado: ' . $cliente->nombres . ' ' . $cliente->apellidos);
        //return redirect()->route('clientes', $request['empresa_id']);
        return redirect($urlPrevia);


    }

    public function mediosPagos($clienteId)
    {
        $cliente = Cliente::find($clienteId);
        $empresaId = $cliente->empresa_id;
        return view('web.clientes.medio_pagos')->with('clienteId', $clienteId)->with('empresaId', $empresaId);
    }

    public function registro($uuid)
    {
        return view('web.clientes.registro', compact('uuid'));
    }

    public function informacion()
    {
        return view('web.clientes.informacion');
    }

    public function transbankInscripcion($idMedioPago)
    {

        $userOnLine = Auth::user();

        $medioPago = ClienteMedioPago::with("cliente")->find($idMedioPago);

        $medioPagoId = $medioPago->id;
        $clienteId = $medioPago->cliente_id;
        $identificador = $medioPago->identificador;
        $rut = $medioPago->cliente->rut;

        //Identificador del usuario en el comercio
        $username = $medioPagoId . "-" . $clienteId . "-" . $identificador . "-" . $rut;
        $email = $userOnLine->email;
        $response_url = route('clientes.informacion', 'idCMP='.$medioPagoId);

        $response = (new MallInscription)->start($username, $email, $response_url);

        $urlWebpay = $response->urlWebpay;
        $token = $response->token;
        
        echo '<form method="post" id="formSuscripcion" action="'.$urlWebpay.'">';
        echo '<input type="hidden" name="TBK_TOKEN" value="'.$token.'" />';
        echo '<input type="submit" value="Ir a pagar" />';
        echo '</form>';
        echo '<script>';
        echo 'document.forms["formSuscripcion"].submit()';
        echo '</script>';
        
    }

}