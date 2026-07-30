<?php

namespace App\Http\Controllers\Api\Deuda;

use App\Http\Controllers\Controller;
use App\Http\Resources\DeudaResource;
use App\Models\Deuda;
use App\Support\Constantes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Laravel\Passport\Http\Middleware\EnsureClientIsResourceOwner;
use Laravel\Passport\Attributes\AuthorizeToken;

class DeudaController extends Controller
{
    public function __construct()
    {
        $this->middleware(EnsureClientIsResourceOwner::class);
    }

    #[AuthorizeToken(['cobranzas:list'], anyScope: true)]
    public function index(string $periodo, int $nominaId, Request $request)
    {
            
        $order = empty($request->input('order')) ? "desc" : $request->input('order');
        $limit = empty($request->input('limit')) ? 20 : $request->input('limit');

        try{

            $registrosPaginas = $limit;
            
            $select = [
                DB::raw("deudas.id"),
                DB::raw("deudas.poliza"),
                DB::raw("deudas.grupo"),
                DB::raw("deudas.rut AS rutPagador"),
                DB::raw("deudas.dv AS dvPagador"),
                DB::raw("deudas.razon_social AS pagador"),
                DB::raw("deudas.rut_2 AS rutAsegurado"),
                DB::raw("deudas.dv_2 AS dvAsegurado"),
                DB::raw("CONCAT(deudas.nombres, ' ', deudas.apellidos_1, ' ', deudas.apellidos_2) AS asegurado"),
                DB::raw("deudas.total as total"),
                DB::raw("deudas.abono as abono"),
                DB::raw("deudas.estado_id as estadoId"),
            ];

            $datos = Deuda::select($select)
                                    ->where("deudas.periodo", "=", $periodo)
                                    ->where("deudas.cobro_id", "=", $nominaId)
                                    ->orderBy("deudas.id", $order)
                                    ->paginate($registrosPaginas);

            return response()->json(['data' => $datos, 'status' => true, 'message' => 'proceso exitoso', 'error' => NULL], Constantes::CODIGO_HTTP_200);

        }catch(\Exception $e)
        {

            $mensaje = $e->getMessage() .' File: '. $e->getFile().' Line: '. $e->getLine();
            return response()->json(['data' => [], 'status' => false, 'message' => 'Se produjo un error', 'error' => $mensaje], Constantes::CODIGO_HTTP_500);
        
        }
    }

    #[AuthorizeToken(['cobranzas:show'], anyScope: true)]    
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
            
                $datos = new DeudaResource(Deuda::find($id));

                return response()->json(['data' => $datos, 'status' => true, 'message' => 'proceso exitoso', 'error' => NULL], Constantes::CODIGO_HTTP_200);

            }

        }catch(\Exception $e)
        {

            $mensaje = $e->getMessage() .' File: '. $e->getFile().' Line: '. $e->getLine();
            return response()->json(['data' => [], 'status' => false, 'message' => 'Se produjo un error', 'error' => $mensaje], Constantes::CODIGO_HTTP_500);
        
        }
    }

}
