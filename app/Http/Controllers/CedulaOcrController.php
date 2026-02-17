<?php

namespace App\Http\Controllers;

use App\Services\CedulaChileOcrService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; 

class CedulaOcrController extends Controller
{
    protected CedulaChileOcrService $ocr;

    public function __construct(CedulaChileOcrService $ocr)
    {
        $this->ocr = $ocr;
    }

    /**
     * POST /api/ocr/cedula
     * campo "imagen": archivo (anverso o reverso)
     */
    public function procesar(Request $request)
    {
        $validated = $request->validate([
            'imagen' => 'required|image|max:5120', // máx 5MB
        ]);

        $file = $request->file('imagen');

        // Fuerza a usar el disk "local" -> storage/app
        $path = $file->store('tmp_ocr', 'local'); // guarda en storage/app/tmp_ocr

        // Pide a Laravel la ruta absoluta en el disk local
        $absolutePath = Storage::disk('local')->path($path);

        // DEBUG: comprobar si el archivo existe antes de llamar al servicio
        $exists = file_exists($absolutePath);
        $isFile = is_file($absolutePath);

        if (!$exists || !$isFile) {
            return response()->json([
                'error' => 'El archivo no existe o no es un archivo regular antes de llamar al OCR',
                'absolute_path' => $absolutePath,
                'exists' => $exists,
                'is_file' => $isFile,
                'disk_root' => Storage::disk('local')->path(''),
            ], 500);
        }

        // Por ahora NO borramos el archivo para poder inspeccionarlo luego
        $resultado = $this->ocr->procesar($absolutePath);

        return response()->json($resultado);
    }
}
