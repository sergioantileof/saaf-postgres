<?php

namespace App\Http\Controllers;

use App\Helpers\Procesos;
use Illuminate\Http\Request;
use App\Models\ProcesoSeleccionado;
use Illuminate\Http\JsonResponse;
use App\Support\ImagenSubida;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Throwable;


class MainController extends Controller
{
    public function main()
    {
        return redirect()->route('dashboard');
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
     * Carga de imágenes de la demostración de Dropzone (ruta desactivada, ver routes/web.php).
     *
     * SEGURIDAD (H-06): antes aceptaba cualquier archivo y lo dejaba en public/images con la
     * extensión del navegador (un .php quedaba ejecutable). Ahora sólo acepta imágenes JPG, PNG o
     * WEBP de hasta 10 MB, la extensión sale del contenido real y el nombre es aleatorio.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'files' => ['required', 'array', 'max:20'],
            'files.*' => ['file', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ]);

        $images = [];

        try {
            foreach ($request->file('files') as $image) {
                $extension = ImagenSubida::extensionDeArchivo($image);
                $imageName = Str::random(40).'.'.$extension;

                $image->move(public_path('images'), $imageName);

                $images[] = [
                    'name' => $imageName,
                    'path' => asset('/images/'.$imageName),
                    'filesize' => filesize(public_path('images/'.$imageName)),
                ];
            }
        } catch (InvalidArgumentException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        } catch (Throwable $e) {
            Log::error('Dropzone: error guardando imágenes', ['error' => $e->getMessage()]);

            return response()->json(['error' => 'No se pudieron guardar las imágenes.'], 500);
        }

        return response()->json(['success' => $images]);
    }
}
