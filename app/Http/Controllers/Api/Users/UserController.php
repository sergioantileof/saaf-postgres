<?php

namespace App\Http\Controllers\Api\Users;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Support\Constantes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Laravel\Passport\Http\Middleware\EnsureClientIsResourceOwner;
use Laravel\Passport\Attributes\AuthorizeToken;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware(EnsureClientIsResourceOwner::class);
    }

    #[AuthorizeToken(['users:list'], anyScope: true)]
    public function index()
    {
        try{
            
            $users = UserResource::collection(User::get());
            return response()->json(['data' => $users, 'status' => true, 'message' => 'proceso exitoso', 'error' => NULL], Constantes::CODIGO_HTTP_200);

        }catch(\Exception $e)
        {

            $mensaje = $e->getMessage() .' File: '. $e->getFile().' Line: '. $e->getLine();
            return response()->json(['data' => [], 'status' => false, 'message' => 'Se produjo un error', 'error' => $mensaje], Constantes::CODIGO_HTTP_500);
        
        }
    }

    #[AuthorizeToken(['users:create'], anyScope: true)]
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

                $user = new UserResource($user);

                return response()->json(['data' => $user, 'status' => true, 'message' => 'proceso exitoso', 'error' => NULL], Constantes::CODIGO_HTTP_201);

            }else
            {

                return response()->json(['data' => [], 'status' => false, 'message' => 'fallo en validación', 'error' => $validate->errors()], Constantes::CODIGO_HTTP_422);
            
            }
            
        }catch(\Exception $e)
        {

            $mensaje = $e->getMessage() .' File: '. $e->getFile().' Line: '. $e->getLine();
            return response()->json(['data' => [], 'status' => false, 'message' => 'Se produjo un error', 'error' => $mensaje], Constantes::CODIGO_HTTP_500);
        
        }

    }

    #[AuthorizeToken(['users:show'], anyScope: true)]    
    public function show(string $id = NULL)
    {
       
        try{

            if(empty($id) || ($id == "0"))
            {
    
                return response()->json(['data' => [], 'status' => false, 'message' => 'Error en validación del Id', 'error' => 'El id no puede ser vacío o 0'], Constantes::CODIGO_HTTP_422);
    
            }elseif(!filter_var($id, FILTER_VALIDATE_INT))
            {
                
                return response()->json(['data' => [], 'status' => false, 'message' => 'Error en validación del Id', 'error' => 'El id ser deber un número entero'], Constantes::CODIGO_HTTP_422);

            }else
            {
            
                $user = new UserResource(User::find($id));

                return response()->json(['data' => $user, 'status' => true, 'message' => 'proceso exitoso', 'error' => NULL], Constantes::CODIGO_HTTP_200);

            }

        }catch(\Exception $e)
        {

            $mensaje = $e->getMessage() .' File: '. $e->getFile().' Line: '. $e->getLine();
            return response()->json(['data' => [], 'status' => false, 'message' => 'Se produjo un error', 'error' => $mensaje], Constantes::CODIGO_HTTP_500);
        
        }
    }

    #[AuthorizeToken(['users:update'], anyScope: true)]    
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

                    $user = new UserResource(User::find($request->input('id')));

                    return response()->json(['data' => $user, 'status' => true, 'message' => 'proceso exitoso', 'error' => NULL], Constantes::CODIGO_HTTP_200);

                }else
                {

                    return response()->json(['data' => NULL, 'status' => false, 'message' => 'No se pudo actualizar', 'error' => ['No se puedo actualizar el usuario']], Constantes::CODIGO_HTTP_422);
                
                }

            }else
            {

                return response()->json(['data' => [], 'status' => false, 'message' => 'fallo en validación', 'error' => $validate->errors()], Constantes::CODIGO_HTTP_422);

            }
            
        }catch(\Exception $e)
        {
            
            $mensaje = $e->getMessage() .' File: '. $e->getFile().' Line: '. $e->getLine();

            return response()->json(['data' => [], 'status' => false, 'message' => 'se produjo un error', 'error' => $mensaje], Constantes::CODIGO_HTTP_500);

        }
    }

    #[AuthorizeToken(['users:delete'], anyScope: true)]    
    public function destroy(string $id)
    {
        try{

            if(empty($id) || ($id == "0"))
            {
    
                return response()->json(['data' => [], 'status' => false, 'message' => 'error en validación del Id', 'error' => 'el id no puede ser vacío o 0'], Constantes::CODIGO_HTTP_422);
    
            }elseif(!filter_var($id, FILTER_VALIDATE_INT))
            {
                
                return response()->json(['data' => [], 'status' => false, 'message' => 'error en validación del Id', 'error' => 'el id ser deber un número entero'], Constantes::CODIGO_HTTP_422);

            }else
            {

                $users = User::where("id", "=", $id)->first();

                if($users->count() === 0)
                {
        
                    return response()->json(['data' => [], 'status' => false, 'message' => 'proceso fallido', 'error' => 'no existe el usuario con ID '.$id.' por lo tanto no se pudo eliminar.'], Constantes::CODIGO_HTTP_404);                
        
                }else
                {

                    $users->delete();

                    return response()->json(['data' => [], 'status' => true, 'message' => 'proceso exitoso', 'error' => 'usuario eliminado con éxito'], Constantes::CODIGO_HTTP_204);

                }
                
            }

        }catch(\Exception $e)
        {

            $mensaje = $e->getMessage() .' File: '. $e->getFile().' Line: '. $e->getLine();
            
            return response()->json(['data' => [], 'status' => false, 'message' => 'se produjo un error', 'error' => $mensaje], Constantes::CODIGO_HTTP_500);
        
        }
    }
    
}
