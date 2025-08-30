<?php

namespace App\Http\Controllers;

use App\Helpers\Procesos;
use Illuminate\Http\Request;
use App\Models\Configuracione;
use App\Models\ProcesoSeleccionado;
use Illuminate\Http\JsonResponse;


class MainController extends Controller
{
    public function main()
    {
        $configuraciones = Configuracione::all();
        foreach ($configuraciones as $configuracion){
            if( !session()->has($configuracion->name) ){
                session([$configuracion->name => $configuracion->value]);
            }
    
            return redirect()->route('dashboard');
        }

    }

    public function procesos()
    {

        $cobro_id = 3;
        $procesos = ProcesoSeleccionado::leftJoin('procesos', 'procesos.id', 'proceso_seleccionados.proceso_id')
            ->where('proceso_seleccionados.modulo', 'deudas')
            ->where('proceso_seleccionados.cobro_id', $cobro_id)
            ->get();

        $procesoName = 'registro_nuevo_cliente'; 

        $registroMsj = Procesos::$procesoName($cobro_id);
        echo $registroMsj;
    }

    public function postTest(Request $request)
    {
        $request->merge(['votes' => 0]);

        return [
                //$request->date('fecha', '!H:i'),
                $request->all(),
                $request->host(),
                $request->httpHost(),
                $request->schemeAndHttpHost(),
                $request->method(),
                $request->header(),
                $request->hasHeader('Authorization'),
                $request->bearerToken(),
                $request->ip(),
                $request->ips(),
                $request->getAcceptableContentTypes(),
                $request->collect(),
                $request->query(),
                $request->has('fecha'),//Devuelve true si existe el campo buscado
                $request->isNotFilled('campoAvalidar')//devuelve true si no existe el campo buscado
            ];
    }

    public function index()
    {
        //$images = Image::all();
        //return view('dropzone', compact('images'));
    }
      
    /**
     * Image Upload Code
     *
     * @return void
     */
    public function store(Request $request): JsonResponse
    {
        // Initialize an array to store image information
        $images = [];
  
        // Process each uploaded image
        foreach($request->file('files') as $image) {
            // Generate a unique name for the image
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
              
            // Move the image to the desired location
            $image->move(public_path('images'), $imageName);
  
            // Add image information to the array
            $images[] = [
                'name' => $imageName,
                'path' => asset('/images/'. $imageName),
                'filesize' => filesize(public_path('images/'.$imageName))
            ];
        }
  
        // Store images in the database using create method
        //foreach ($images as $imageData) {
        //    Image::create($imageData);
        //}
     
        return response()->json(['success'=>$images]);
    }
}
