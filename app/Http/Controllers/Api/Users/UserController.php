<?php

namespace App\Http\Controllers\Api\Users;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api');
    }

    public function index()
    {
        try{
            
            $users = User::select("name", "lastname", "rut", "dv", "email", "celular", "estado_id")->get();
            return response()->json(['data' => $users, 'status' => true, 'message' => 'Proceso exitoso', 'error' => NULL], 200);

        }catch(\Exception $e)
        {

            return response()->json(['data' => [], 'status' => false, 'message' => 'Se produjo un error', 'error' => $e->getMessage()]);
        
        }
    }

    public function store(Request $request)
    {

        try{

            $validate = Validator::make($request->all(), [
                'name' => ['required'],
                'lastname' => ['required'],
                'email' => ['required', 'email', 'unique:users,email'],
                'empresa_id' => ['required'],
                'cargo_id' => ['required'],
                'tipo_persona_id' => ['required'],
                'password' => ['required']            
            ]);

            if($validate->fails() === false)
            {

                $user = User::create([
                    'name' => $request->input('name'),
                    'lastname' => $request->input('lastname'),
                    'email' => $request->input('email'),
                    'celular' => $request->input('celular'),
                    'empresa_id' => $request->input('empresa_id'),
                    'cargo_id' => $request->input('cargo_id'),
                    'tipo_persona_id' => $request->input('tipo_persona_id'),
                    'password' => bcrypt($request->input('password'))
                ]);

                return response()->json(['data' => $user, 'status' => true, 'message' => 'Proceso exitoso', 'error' => NULL], 200);

            }else
            {
                return response()->json(['data' => [], 'status' => false, 'message' => 'Fallo en validación', 'error' => $validate->errors()], 200);
            }
            
        }catch(\Exception $e)
        {
            return response()->json(['data' => [], 'status' => false, 'message' => 'Se produjo un error', 'error' => $e->getMessage()]);
        }

    }

    public function show(string $id = NULL)
    {
       
        try{

            if(empty($id) || ($id == "0"))
            {
    
                return response()->json(['data' => [], 'status' => false, 'message' => 'Error en validación del Id', 'error' => 'El id no puede ser vacío o 0'], 200);
    
            }elseif(!filter_var($id, FILTER_VALIDATE_INT))
            {
                
                return response()->json(['data' => [], 'status' => false, 'message' => 'Error en validación del Id', 'error' => 'El id ser deber un número entero'], 200);

            }else
            {
            
                $users = User::select("name", "lastname", "rut", "dv", "email", "celular", "estado_id")->find($id);

                return response()->json(['data' => $users, 'status' => true, 'message' => 'Proceso exitoso', 'error' => NULL], 200);

            }

        }catch(\Exception $e)
        {

            return response()->json(['data' => [], 'status' => false, 'message' => 'Se produjo un error', 'error' => $e->getMessage()]);
        
        }
    }

    public function update(Request $request)
    {

        try{

            $validate = Validator::make($request->all(), [
                'id' => ['required'],
                'name' => ['required'],
                'lastname' => ['required']
           ]);

            if($validate->fails() === false)
            {

                $userStatus = User::where("id", "=", $request->input('id'))
                    ->update([
                        'name' => $request->input('name'),
                        'lastname' => $request->input('lastname'),
                        'celular' => $request->input('celular')
                ]);

                if($userStatus == 1)
                {

                    $user = User::select("name", "lastname", "rut", "dv", "email", "celular", "estado_id")->find($request->input('id'));
                    
                    return response()->json(['data' => $user, 'status' => true, 'message' => 'Proceso exitoso', 'error' => NULL], 200);

                }else
                {

                    return response()->json(['data' => NULL, 'status' => false, 'message' => 'No se pudo actualizar', 'error' => ['No se puedo actualizar el usuario']], 200);
                
                }

            }else
            {
                return response()->json(['data' => [], 'status' => false, 'message' => 'Fallo en validación', 'error' => $validate->errors()], 200);
            }
            
        }catch(\Exception $e)
        {
            return response()->json(['data' => [], 'status' => false, 'message' => 'Se produjo un error', 'error' => $e->getMessage()]);
        }
    }

    public function destroy(string $id)
    {
        try{

            if(empty($id) || ($id == "0"))
            {
    
                return response()->json(['data' => [], 'status' => false, 'message' => 'Error en validación del Id', 'error' => 'El id no puede ser vacío o 0'], 200);
    
            }elseif(!filter_var($id, FILTER_VALIDATE_INT))
            {
                
                return response()->json(['data' => [], 'status' => false, 'message' => 'Error en validación del Id', 'error' => 'El id ser deber un número entero'], 200);

            }else
            {

                $users = User::where("id", "=", $id)->first();

                if($users->count() == 0)
                {
        
                    return response()->json(['data' => [], 'status' => false, 'message' => 'Proceso fallido', 'error' => 'No existe el usuario con ID '.$id.' por lo tanto no se pudo eliminar.'], 200);                
        
                }else
                {

                    $users->delete();

                    return response()->json(['data' => [], 'status' => true, 'message' => 'Proceso exitoso', 'error' => 'Usuario eliminado con éxito'], 200);

                }
                
            }

        }catch(\Exception $e)
        {

            return response()->json(['data' => [], 'status' => false, 'message' => 'Se produjo un error', 'error' => $e->getMessage()]);
        
        }
    }
}
