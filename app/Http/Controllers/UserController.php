<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Cargo;
use App\Models\Empresa;
use App\Models\TipoPersona;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use App\Models\Cartola;
use App\Models\Cobro;
use App\Models\EmailBandeja;
use App\Models\EstadoModulo;
use App\Models\Importador;
use App\Models\UserBandeja;
use App\Models\UserCartola;
use App\Models\UserCobro;
use App\Models\UserCodigo;
use App\Models\UserImportador;
use App\Rules\ValidaCelularRule;
use Illuminate\Support\Facades\Session;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function perfil()
    {
        return view('web.users.perfil');
    }

    public function index()
    {
        return view('web.users.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('web.users.create');
    }

    public function cambioPassword()
    {
        return view('web.login.primeracceso');
    }    

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

       $request = $request->all();

       $user = User::create([
                    'name' => $request['name'],
                    'lastname' => $request['lastname'],
                    'email' => $request['email'],
                    'celular' => $request['celular'],
                    'empresa_id' => $request['empresa_id'],
                    'password' => bcrypt($request['password'])
                ]);

       Session::flash('mensaje', 'Usuario agregado, ID: ' . $user->id . ', Nombres: ' . $user->name . ', Apellidos: ' . $user->lastname );
       return redirect()->route('users');

    }

    public function storeCodigos(Request $request)
    {

        $request = $request->all();
        $user_id = $request['user_id'];
        $ids = $request['id'];
        $ruts = $request['rut'];
        $codigos = $request['codigo'];
        $empresa_ids = $request['empresa_id'];
        $cobro_ids = $request['cobro_id'];
        $estado_ids = $request['estado_id'];
        
        for($i = 0 ; $i < count($ids) ; $i++)
        {
            $id = $ids[$i];
            $rut = $ruts[$i];
            $codigo = $codigos[$i];
            $empresa_id = $empresa_ids[$i];
            $cobro_id = $cobro_ids[$i];
            $estado_id = $estado_ids[$i];
    
                //crear
                if( $id == 0)
                {

                    //dd($id, $rut, $codigo, $empresa_id, $cobro_id, $estado_id);
                    if(!empty($rut) && !empty($empresa_id) && !empty($cobro_id) && !empty($estado_id) )
                    {
                        UserCodigo::create([
                            'rut' => $rut,
                            'codigo' => $codigo,
                            'user_id' => $user_id,
                            'empresa_id' => $empresa_id,
                            'cobro_id' => $cobro_id,
                            'estado_id' => $estado_id,
                            'created_at' => now(),
                            'updated_at' => now()
                        ]);
                    }

                    //actualizar
                }elseif( $id > 0){

                    if(!empty($rut) && !empty($empresa_id) && !empty($cobro_id) && !empty($estado_id) )
                    {
                        UserCodigo::where("id", $id)
                            ->update([
                                'rut' => $rut,
                                'codigo' => $codigo,
                                'empresa_id' => $empresa_id,
                                'cobro_id' => $cobro_id,
                                'estado_id' => $estado_id,
                                'updated_at' => now()
                            ]);
                    }
                }
        }

        Session::flash('mensaje', 'Agregados y actualizados correctamente.');
        return redirect()->route('users');

    }

    /**
     * Display the specified resource.
     */
    public function show($id, User $user)
    {
        $user = $user->find($id);
        $estados = EstadoModulo::leftJoin("estados", "estado_modulos.estado_id", "=", "estados.id")->where("estado_modulos.modulo", "=", "users")->get();
        $tipoPersonas = TipoPersona::orderBy("tipo_personas.titulo", "ASC")->get();
        $cargos = Cargo::orderBy("cargos.titulo", "ASC")->get();
        return view('web.users.show')
                    ->with('user', $user)
                    ->with('estados', $estados)
                    ->with('tipoPersonas', $tipoPersonas)
                    ->with('cargos', $cargos);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id, User $user)
    {
        $rolesUsers = [];
        $nominasUsers = [];
        $cartolasUsers = [];
        $emailBandejaUsers = [];
        $importadoresUsers = [];
        $user = $user->find($id);
        $roles = Role::all();
        $empresas = Empresa::all();
        $estados = EstadoModulo::leftJoin("estados", "estado_modulos.estado_id", "=", "estados.id")->where("estado_modulos.modulo", "=", "users")->get();
        $tipoPersonas = TipoPersona::orderBy("tipo_personas.titulo", "ASC")->get();
        $cargos = Cargo::orderBy("cargos.titulo", "ASC")->get();
        $cobros = Cobro::all();
        $cartolas = Cartola::all();
        $emailsBandejas = EmailBandeja::all();
        $importadores = Importador::all();

        foreach ($user->roles as $rol) {
            array_push($rolesUsers, $rol->id);
        }

        foreach ($user->nominas as $nomina) {
            array_push($nominasUsers, $nomina->cobro_id);
        }

        foreach ($user->cartolas as $cartola) {
            array_push($cartolasUsers, $cartola->cartola_id);
        }

        foreach ($user->bandejas as $bandeja) {
            array_push($emailBandejaUsers, $bandeja->bandeja_id);
        }

        foreach ($user->importadores as $importador) {
            array_push($importadoresUsers, $importador->importador_id);
        }

        return view('web.users.edit')
                    ->with('importadores', $importadores)
                    ->with('cartolas', $cartolas)
                    ->with('emailsBandejas', $emailsBandejas)   
                    ->with('cobros', $cobros)
                    ->with('nominasUsers', $nominasUsers)
                    ->with('rolesUsers', $rolesUsers)
                    ->with('cartolasUsers', $cartolasUsers)
                    ->with('emailBandejaUsers', $emailBandejaUsers)
                    ->with('importadoresUsers', $importadoresUsers)
                    ->with('user', $user)
                    ->with('roles', $roles)
                    ->with('empresas', $empresas)
                    ->with('estados', $estados)
                    ->with('tipoPersonas', $tipoPersonas)
                    ->with('cargos', $cargos);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $rules = [
                    'name' => 'required',
                    'lastname' => 'required',
                    'email' => 'required|email',
                    'celular' => ['nullable', new ValidaCelularRule()],
                    'empresa_id' => 'required',
                    //'password' => 'required',
                    //'password_confirmation' => 'required',
                    'tipo_persona_id' => 'required',
                    'cargo_id' => 'required',
                    'requiere_filtro' => 'required'
                    ];

        $request->validate($rules);

        $request = $request->all();
        $userId = $request['id'];
        $user = $user->find($request['id']);
        $estado = NULL;
        $cobrosIds = isset($request['cobrosIds']) ? $request['cobrosIds'] : NULL;
        $cartolasIds = isset($request['cartolasIds']) ? $request['cartolasIds'] : NULL;
        $emailsBandejasIds = isset($request['emailsBandejasIds']) ? $request['emailsBandejasIds'] : NULL;
        $importadoresIds = isset($request['importadoresIds']) ? $request['importadoresIds'] : NULL;
        $forzar_password = $request['forzar_password'];
        
        $nominasUsers = [];

        foreach ($user->nominas as $nomina) {
            array_push($nominasUsers, $nomina->cobro_id);
        }

        if( !empty($request['roles_id']) )
        {
            //Remuevo todos los 
            foreach($user->roles as $role)
            {
                $user->removeRole($role->name);
            }

            foreach($request['roles_id'] as $idRolNuevo)
            {
                $rol = Role::find($idRolNuevo);
                $user->assignRole($rol);
            }
        }

        if( !empty($cobrosIds) )
        {
            foreach($cobrosIds as $cobroId)
            {
                $existeCobroUser = UserCobro::where("user_id", "=", $userId)->where("cobro_id", "=", $cobroId)->first();
                if(empty($existeCobroUser))
                {
                    UserCobro::create(['user_id' => $userId, 'cobro_id' => $cobroId, 'estado_id' => 1, 'created_at' => NOW(), 'updated_at' => NOW()]);
                }
            }
        }

        $cobrosUsers = UserCobro::where("user_id", "=", $userId)->get();
        foreach($cobrosUsers as $cobroUser)
        {
            $existeCobroArray = in_array($cobroUser->cobro_id, $cobrosIds);
            if(!$existeCobroArray)
            {
                UserCobro::where("user_id", "=", $userId)->where("cobro_id", "=", $cobroUser->cobro_id)->delete();                
            }
        }

        if( !empty($cartolasIds) )
        {
            foreach($cartolasIds as $cartolaId)
            {
                $existeCartolaUser = UserCartola::where("user_id", "=", $userId)->where("cartola_id", "=", $cartolaId)->first();
                if(empty($existeCartolaUser))
                {
                    UserCartola::create(['user_id' => $userId, 'cartola_id' => $cartolaId, 'estado_id' => 1, 'created_at' => NOW(), 'updated_at' => NOW()]);
                }
            }
        }

        $cartolasUsers = UserCartola::where("user_id", "=", $userId)->get();
        foreach($cartolasUsers as $cartolaUser)
        {
            $existeCartolaArray = in_array($cartolaUser->cartola_id, $cartolasIds);
            if(!$existeCartolaArray)
            {
                UserCartola::where("user_id", "=", $userId)->where("cartola_id", "=", $cartolaUser->cartola_id)->delete();                
            }
        }

        if( !empty($emailsBandejasIds) )
        {
            foreach($emailsBandejasIds as $emailBandejaId)
            {
                $existeEmailBandejaUser = UserBandeja::where("user_id", "=", $userId)->where("bandeja_id", "=", $emailBandejaId)->first();
                if(empty($existeEmailBandejaUser))
                {
                    UserBandeja::create(['user_id' => $userId, 'bandeja_id' => $emailBandejaId, 'estado_id' => 1, 'created_at' => NOW(), 'updated_at' => NOW()]);
                }
            }
        }

        $emailsBandejasUsers = UserBandeja::where("user_id", "=", $userId)->get();
        foreach($emailsBandejasUsers as $emailBandejaUser)
        {
            $existeEmailBandejaArray = in_array($emailBandejaUser->bandeja_id, $emailsBandejasIds);
            if(!$existeEmailBandejaArray)
            {
                UserBandeja::where("user_id", "=", $userId)->where("bandeja_id", "=", $emailBandejaUser->bandeja_id)->delete();                
            }
        }


        if( !empty($importadoresIds) )
        {
            foreach($importadoresIds as $importadorId)
            {
                $existeImportadorUser = UserImportador::where("user_id", "=", $userId)->where("importador_id", "=", $importadorId)->first();
                if(empty($existeImportadorUser))
                {
                    UserImportador::create(['user_id' => $userId, 'importador_id' => $importadorId]);
                }
            }
        }        

        $importadoresUsers = UserImportador::where("user_id", "=", $userId)->get();
        foreach($importadoresUsers as $importadorUser)
        {
            $existeImportadorArray = in_array($importadorUser->importador_id, $importadoresIds);
            if(!$existeImportadorArray)
            {
                UserImportador::where("user_id", "=", $userId)->where("importador_id", "=", $importadorUser->importador_id)->delete();                
            }
        }        

        if($forzar_password == '1')
        {
            User::actualizarForzarPassword($request['id'], date('Ymd'), '1');
        }

        User::where('id', $request['id'])
                    ->update([		
                        'name' => $request['name'],
                        'lastname' => $request['lastname'],
                        'rut' => $request['rut'],
                        'dv' => $request['dv'],
                        'email' => $request['email'],
                        'celular' => $request['celular'],
                        'estado_id' => $request['estado_id'],
                        'empresa_id' => $request['empresa_id'],
                        'tipo_persona_id' => $request['tipo_persona_id'],
                        'cargo_id' => $request['cargo_id'],
                        'requerimientos' => $request['requerimientos'],
                        'requiere_filtro' => $request['requiere_filtro'],
                        'updated_at' => now()               
                    ]);

        Session::flash('mensaje', 'Usuario actualizado, ID: ' . $user->id . ', Nombres: ' . $user->name . ', Apellidos: ' . $user->lastname );
        return redirect()->route('users');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        //
    }

    public function codigos($user_id)
    {
        return view('web.users.codigos')->with('user_id', $user_id);
    }


}
