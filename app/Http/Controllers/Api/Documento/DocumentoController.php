<?php

namespace App\Http\Controllers\Api\Documento;

use App\Http\Controllers\Controller;
use App\Models\Documento;
use Illuminate\Http\Request;

class DocumentoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api');
    }

    public function show(string $rut)
    {
        try{

            if(empty($rut) || ($rut == "0"))
            {
    
                return response()->json(['data' => [], 'status' => false, 'message' => 'Error en validación del Rut', 'error' => 'El Rut no puede ser vacío o 0'], 200);
    
            }elseif(!filter_var($rut, FILTER_VALIDATE_INT))
            {
                
                return response()->json(['data' => [], 'status' => false, 'message' => 'Error en validación del Rut', 'error' => 'El Rut debe ser un número entero'], 200);

            }else
            {
            
                $datos = Documento::select("parametro1 as codigo", "parametro3 as periodo", "titulo", "extension", "rut")->where("rut", "=", $rut)->get();
                return response()->json(['data' => $datos, 'status' => true, 'message' => 'Proceso exitoso', 'error' => NULL], 200);

            }

        }catch(\Exception $e)
        {

            return response()->json(['data' => [], 'status' => false, 'message' => 'Se produjo un error', 'error' => $e->getMessage()]);
        
        }
    }

    public function download(Request $request)
    {
        try{

            $id = $request->input('id');

            if(empty($id) || ($id == "0"))
            {
    
                return response()->json(['data' => [], 'status' => false, 'message' => 'Error en validación del Id', 'error' => 'El id no puede ser vacío o 0'], 200);
    
            }elseif(!filter_var($id, FILTER_VALIDATE_INT))
            {
                
                return response()->json(['data' => [], 'status' => false, 'message' => 'Error en validación del Id', 'error' => 'El id ser deber un número entero'], 200);

            }else
            {
            
                $datos = Documento::select("titulo", "extension", "ruta")->find($id);

                $existe = file_exists($datos->ruta.'/'.$datos->titulo);

                if($existe)
                {
                
                    $fileBase64 = base64_encode(file_get_contents($datos->ruta.'/'.$datos->titulo));
                    return response()->json(['data' => $datos, 'status' => true, 'message' => 'Proceso exitoso', 'error' => NULL, 'file' => $fileBase64], 200);

                }else
                {
                    return response()->json(['data' => [], 'status' => false, 'message' => 'Proceso no encontrado', 'error' => 'El archivo que intentas descargar no está disponile.', 'file' => NULL], 404);
                }

            }

        }catch(\Exception $e)
        {

            return response()->json(['data' => [], 'status' => false, 'message' => 'Se produjo un error', 'error' => $e->getMessage()]);
        
        }
    }
}
