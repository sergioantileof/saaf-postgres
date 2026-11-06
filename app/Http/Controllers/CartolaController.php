<?php

namespace App\Http\Controllers;

use App\Models\Banco;
use Illuminate\Http\Request;
use App\Models\Cartola;
use App\Models\CartolasSucursal;
use App\Models\CartolaUser;
use App\Models\Cobro;
use App\Models\Sucursal;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartolaController extends Controller
{

    public function index()
    {
        $user = Auth::user();
        return view('web.cartolas.index')
                        ->with('user_id', $user->id)
                        ->with('empresa_id', $user->empresa_id);
    }

    public function exportar()
    {
        return view('web.cartolas.exportar');
    }

    public function resumen()
    {
        $user = Auth::user();
        return view('web.cartolas.resumen')
                        ->with('user_id', $user->id)
                        ->with('empresa_id', $user->empresa_id);
    }

    public function resumenTipo()
    {
        $user = Auth::user();
        return view('web.cartolas.resumen-tipo')
                        ->with('user_id', $user->id)
                        ->with('empresa_id', $user->empresa_id);
    }

    public function resumenEstados()
    {
        $user = Auth::user();
        return view('web.cartolas.resumen-estados')
                        ->with('user_id', $user->id)
                        ->with('empresa_id', $user->empresa_id);
    }

    public function resumenCtacte()
    {
        $user = Auth::user();
        return view('web.cartolas.resumen-ctacte')
                        ->with('user_id', $user->id)
                        ->with('empresa_id', $user->empresa_id);
    }

    public function show(int $cartola_id)
    {
        $cartola = Cartola::find($cartola_id);
        $cartolaUsuarios = CartolaUser::where("cartola_id", $cartola_id)->get();
        $matrizUsuarios = [];
        foreach($cartolaUsuarios as $cartolaUsuario)
        {
            array_push($matrizUsuarios, $cartolaUsuario->user_id);
        }
        $users = User::where("empresa_id", $cartola->empresa_id)->get();
        $bancos = Banco::all();
        $cobros = Cobro::where("empresa_id", $cartola->empresa_id)->get();

        return view('web.cartolas.show')
                        ->with('cartola', $cartola)
                        ->with('matrizUsuarios', $matrizUsuarios)
                        ->with('users', $users)
                        ->with('bancos', $bancos)
                        ->with('cobros', $cobros);
    }

    public function edit(int $cartola_id)
    {
        $cartola = Cartola::find($cartola_id);
        $cartolaUsuarios = CartolaUser::where("cartola_id", $cartola_id)->get();
        $matrizUsuarios = [];
        $matrizCartolasSucursales = [];

        foreach($cartolaUsuarios as $cartolaUsuario)
        {
            array_push($matrizUsuarios, $cartolaUsuario->user_id);
        }
        $users = User::where("empresa_id", $cartola->empresa_id)->get();
        $bancos = Banco::all();
        $cobros = Cobro::where("empresa_id", $cartola->empresa_id)->get();
        $sucursales = Sucursal::orderBy("titulo", "asc")->get();
        $cartolasSucursales = CartolasSucursal::where("cartola_id", $cartola_id)->get();
        foreach($cartolasSucursales as $cartolaSucursal)
        {
            array_push($matrizCartolasSucursales, $cartolaSucursal->sucursal_id);
        }

        return view('web.cartolas.edit')
                        ->with('cartola', $cartola)
                        ->with('matrizUsuarios', $matrizUsuarios)
                        ->with('users', $users)
                        ->with('bancos', $bancos)
                        ->with('cobros', $cobros)
                        ->with('cobros', $cobros)
                        ->with('sucursales', $sucursales)
                        ->with('matrizCartolasSucursales', $matrizCartolasSucursales);

    }

    public function update(Request $request)
    {
        
        $request = $request->all();
        $id = $request['id'];
        $banco_id = $request['banco_id'];
        $cta_cte = $request['cta_cte'];
        $cargo_abono = $request['cargo_abono'];
        $frecuencia = $request['frecuencia'];
        $moneda = $request['moneda'];
        $ejecucion = $request['ejecucion'];
        $formato = $request['formato'];
        $descripcion = $request['descripcion'];
        $tolerancia_porcentaje = $request['tolerancia_porcentaje'];
        $tolerancia_pesos = $request['tolerancia_pesos'];
        $retroactivo = $request['retroactivo'];
        $user_cajero_id = $request['user_cajero_id']; 
        $estado_id = $request['estado_id']; 
        $empresa_id = $request['empresa_id'];
        $cobro_id = $request['cobro_id'];
        $usersCartola = $request['usersCartola'];
        $cartolasSucursales = $request['cartolasSucursales'];
        $frecuenciaString = NULL;

        $campo_documento = $request['campo_documento'];
        $campo_fecha = $request['campo_fecha'];
        $campo_sucursal = $request['campo_sucursal'];
        $campo_glosa = $request['campo_glosa'];
        $campo_cargo = $request['campo_cargo'];
        $campo_abono = $request['campo_abono'];
        $campo_saldo = $request['campo_saldo'];

        if( count($frecuencia) > 0 )
        {
            $frecuenciaString = $frecuencia[0];
            for($i = 0 ; count($frecuencia) < 0 ; $i++)
            {
                $frecuenciaString .= ",".intval($frecuencia[$i]);
            }
        }else{
            $frecuenciaString = "1,2,3,4,5";
        }

        $cartolaUsuarios = CartolaUser::where("cartola_id", $id)->get();
        $matrizUsuarios = [];
        foreach($cartolaUsuarios as $cartolaUsuario)
        {
            array_push($matrizUsuarios, $cartolaUsuario->id);
        }
        
        $cartolaSucursales = CartolasSucursal::where("cartola_id", $id)->get();
        $matrizCartolasSucursales = [];
        foreach($cartolaSucursales as $cartolaSucursal)
        {
            array_push($matrizCartolasSucursales, $cartolaSucursal->id);
        }

        try{

            Cartola::where('id', $id)
                    ->update([		
                        'banco_id' => $banco_id,
                        'cta_cte' => $cta_cte,
                        'cargo_abono' => $cargo_abono,
                        'frecuencia' => json_encode($frecuencia),
                        'moneda' => $moneda,
                        'ejecucion' => $ejecucion,
                        'formato' => $formato,
                        'descripcion' => $descripcion,
                        'tolerancia_porcentaje' => $tolerancia_porcentaje,
                        'tolerancia_pesos' => $tolerancia_pesos,
                        'retroactivo' => $retroactivo,
                        'estado_id' => $estado_id,
                        'user_cajero_id' => $user_cajero_id,
                        'cobro_id' => $cobro_id,
                        'campo_documento' => $campo_documento,
                        'campo_fecha' => $campo_fecha,
                        'campo_sucursal' => $campo_sucursal,
                        'campo_glosa' => $campo_glosa,
                        'campo_cargo' => $campo_cargo,
                        'campo_abono' => $campo_abono,
                        'campo_saldo' => $campo_saldo,
                        'updated_at' => NOW()              
            ]);

            if( !empty($usersCartola) )
            {
                for($i = 0 ; $i < count($usersCartola) ; $i++)
                {
                    if( !in_array($usersCartola[$i], $matrizUsuarios) )
                    {
                        CartolaUser::create([
                            'metodo' => NULL,
                            'cartola_id' => $id,
                            'user_id' => $usersCartola[$i],
                            'empresa_id' => $empresa_id,
                            'created_at' => NOW(),
                            'updated_at' => NOW()
                        ]);
                    }
                }
            }

            if( !empty($cartolasSucursales) )
            {
                for($c = 0 ; $c < count($cartolasSucursales) ; $c++)
                {
                    if( !in_array($cartolasSucursales[$c], $matrizCartolasSucursales) )
                    {
                        CartolasSucursal::create([
                            'cartola_id' => $id,
                            'sucursal_id' => $cartolasSucursales[$c],
                            'estado_id' => 1,
                            'created_at' => NOW(),
                            'updated_at' => NOW()
                        ]);
                    }
                }
            }

            $cartolaUsuarios = CartolaUser::where("cartola_id", $id)->get();
            foreach($cartolaUsuarios as $cartolaUsuario)
            {
                if(in_array($cartolaUsuario->id, $usersCartola))
                {
                        CartolaUser::where("id", $cartolaUsuario->id)
                            ->update([
                                'estado_id' => 2,
                                'updated_at' => NOW()
                        ]);
                }
           
            }

            $msj = 'Cartola actualizada con éxito';
        
        }catch(Exception $e) {

            $msj = 'ERROR: ' . $e->getMessage();

        }

        session()->flash('mensaje', $msj);
        return redirect()->route('cartolas');

    }
}
