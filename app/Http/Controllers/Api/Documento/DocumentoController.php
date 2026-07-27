<?php

namespace App\Http\Controllers\Api\Documento;

use App\Http\Controllers\Controller;
use App\Models\Documento;
use App\Support\Constantes;
use Illuminate\Http\Request;
use Laravel\Passport\Http\Middleware\EnsureClientIsResourceOwner;
use Laravel\Passport\Attributes\AuthorizeToken;

class DocumentoController extends Controller
{
    public function __construct()
    {
        $this->middleware(EnsureClientIsResourceOwner::class);
    }

    #[AuthorizeToken(['documentos:show'], anyScope: true)]    
    public function show(string $rut, Request $request)
    {
        try{

            $order = empty($request->input('order')) ? "desc" : $request->input('order');
            $limit = empty($request->input('limit')) ? 20 : $request->input('limit');

            if(empty($rut) || ($rut == "0"))
            {
    
                return response()->json(['data' => [], 'status' => false, 'message' => 'Error en validación del Rut', 'error' => 'El Rut no puede ser vacío o 0'], Constantes::CODIGO_HTTP_422);
    
            }elseif(!filter_var($rut, FILTER_VALIDATE_INT))
            {
                
                return response()->json(['data' => [], 'status' => false, 'message' => 'Error en validación del Rut', 'error' => 'El Rut debe ser un número entero'], Constantes::CODIGO_HTTP_422);

            }else
            {
            
                $datos = Documento::select("id", "parametro1 as codigo", "parametro3 as periodo", "titulo", "extension", "rut")
                                    ->where("rut", "=", $rut)
                                    ->orderBy("id", $order)
                                    ->limit($limit)
                                    ->paginate();

                $totalRegistros = $datos->count();
                
                if( $totalRegistros > 0 )
                {
                    return response()->json(['data' => $datos, 'status' => true, 'message' => 'Proceso exitoso', 'error' => NULL], Constantes::CODIGO_HTTP_200);
                }else
                {
                    return response()->json(['data' => $datos, 'status' => true, 'message' => 'No existen registros para el Rut: ' . $rut, 'error' => NULL], Constantes::CODIGO_HTTP_404);
                }


            }

        }catch(\Exception $e)
        {

            return response()->json(['data' => [], 'status' => false, 'message' => 'Se produjo un error', 'error' => $e->getMessage()], Constantes::CODIGO_HTTP_500);
        
        }
    }

    #[AuthorizeToken(['documentos:download'], anyScope: true)]    
    public function download(int $idDocumento)
    {
        try{

            $id = $idDocumento;

            if(empty($id) || ($id == "0"))
            {
    
                return response()->json(['data' => [], 'status' => false, 'message' => 'Error en validación del Id', 'error' => 'El id no puede ser vacío o 0'], Constantes::CODIGO_HTTP_422);
    
            }elseif(!filter_var($id, FILTER_VALIDATE_INT))
            {
                
                return response()->json(['data' => [], 'status' => false, 'message' => 'Error en validación del Id', 'error' => 'El id ser deber un número entero'], Constantes::CODIGO_HTTP_422);

            }else
            {
            
                $datos = Documento::select("titulo", "extension", "ruta")->find($id);

                $existe = file_exists($datos->ruta.'/'.$datos->titulo);

                if($existe)
                {
                
                    $fileBase64 = base64_encode(file_get_contents($datos->ruta.'/'.$datos->titulo));
                    return response()->json(['data' => $datos, 'status' => true, 'message' => 'Proceso exitoso', 'error' => NULL, 'file' => $fileBase64], Constantes::CODIGO_HTTP_200);

                }else
                {
                    return response()->json(['data' => [], 'status' => false, 'message' => 'Archivo no encontrado', 'error' => 'El archivo que intentas descargar no está disponile.', 'file' => NULL], Constantes::CODIGO_HTTP_404);
                }

            }

        }catch(\Exception $e)
        {

            return response()->json(['data' => [], 'status' => false, 'message' => 'Se produjo un error', 'error' => $e->getMessage()], Constantes::CODIGO_HTTP_500);
        
        }
    }
}
