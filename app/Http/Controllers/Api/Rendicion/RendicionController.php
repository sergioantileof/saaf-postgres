<?php

namespace App\Http\Controllers\Api\Rendicion;

use App\Http\Controllers\Controller;
use App\Http\Resources\RendicionResource;
use App\Models\Rendicion;
use App\Support\Constantes;
use Illuminate\Support\Facades\DB;
use Laravel\Passport\Http\Middleware\EnsureClientIsResourceOwner;
use Laravel\Passport\Attributes\AuthorizeToken;

class RendicionController extends Controller
{
    public function __construct()
    {
        $this->middleware(EnsureClientIsResourceOwner::class);
    }

    #[AuthorizeToken(['rendiciones:list'], anyScope: true)]
    public function index(string $fecha)
    {
        try{

            $registrosPaginas = 50;
            
            $select = [
                DB::raw("rendiciones.id"),
                DB::raw("rendiciones.codigo_banco"),
                DB::raw("rendiciones.cta_cte"),
                DB::raw("rendiciones.fecha"),
                DB::raw("rendiciones.nro_deposito"),
                DB::raw("rendiciones.monto"),
                DB::raw("rendiciones.tipo_deposito"),
                DB::raw("rendiciones.archivo"),
                DB::raw("rendiciones.fecha_conciliacion"),
                DB::raw("rendiciones.estado_id"),
                DB::raw("rendiciones.user_id"),
            ];

            $datos = Rendicion::select($select)->where("rendiciones.fecha", "=", $fecha)->paginate($registrosPaginas);
            $totalRegistros = $datos->count();

            if($totalRegistros > 0)
            { 
                
                return response()->json(['data' => $datos, 'status' => true, 'message' => 'proceso exitoso', 'error' => NULL], Constantes::CODIGO_HTTP_200);

            }else{

                return response()->json(['data' => NULL, 'status' => true, 'message' => 'no existen registros', 'error' => NULL], Constantes::CODIGO_HTTP_404);

            }


        }catch(\Exception $e)
        {

            $mensaje = $e->getMessage() .' File: '. $e->getFile().' Line: '. $e->getLine();
            return response()->json(['data' => [], 'status' => false, 'message' => 'Se produjo un error', 'error' => $mensaje], Constantes::CODIGO_HTTP_500);
        
        }
    }

    #[AuthorizeToken(['rendiciones:show'], anyScope: true)]    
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
            
                $dato = Rendicion::find($id);
                
                if(!empty($dato))
                { 
                
                    $datos = new RendicionResource($dato);
                    
                    return response()->json(['data' => $datos, 'status' => true, 'message' => 'proceso exitoso', 'error' => NULL], Constantes::CODIGO_HTTP_200);

                }else{

                    return response()->json(['data' => NULL, 'status' => true, 'message' => 'no existe registro para el ID: ' . $id, 'error' => NULL], Constantes::CODIGO_HTTP_404);

                }

            }

        }catch(\Exception $e)
        {

            $mensaje = $e->getMessage() .' File: '. $e->getFile().' Line: '. $e->getLine();
            return response()->json(['data' => [], 'status' => false, 'message' => 'Se produjo un error', 'error' => $mensaje], Constantes::CODIGO_HTTP_500);
        
        }
    }

}
