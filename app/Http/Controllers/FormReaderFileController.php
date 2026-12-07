<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\FormDocument;
use App\Services\FormReader\Cotizacion\CotizacionExcelExporter;
use App\Services\FormReader\Cotizacion\CotizacionJsonBuilder;
use App\Services\FormReader\FormCsvExporter;
use App\Services\FormReader\FormJsonExporter;
use App\Services\FormReader\FormStorage;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * Entrega archivos (imágenes de página, original, JSON) a la interfaz web.
 * Los archivos viven en S3/SFTP y se transmiten a través de Laravel,
 * así nunca quedan expuestos con URLs públicas.
 */
class FormReaderFileController extends Controller
{

    public function __construct(private readonly FormStorage $storage)
    {
    }

    /** Imagen JPEG de una página (usada por el visor). */
    public function page(FormDocument $document, int $page): Response
    {

        $record = $document->pages()->where('page_number', $page)->firstOrFail();

        return $this->safeStream(fn () => $this->storage->streamResponse($record->path, 'image/jpeg', null, $record->disk));

    }

    /** Archivo original tal como fue cargado. */
    public function original(FormDocument $document): Response
    {

        return $this->safeStream(fn () => $this->storage->streamResponse(
            $document->storage_path,
            $document->mime_type ?: 'application/octet-stream',
            $document->original_name,
            $document->disk,
        ));

    }

    /** JSON de salida del documento (se genera al vuelo si aún no existe). */
    public function json(FormDocument $document, FormJsonExporter $exporter): Response
    {
        $nombre = pathinfo($document->original_name, PATHINFO_FILENAME).'.json';

        if ($document->json_path) {
            return $this->safeStream(fn () => $this->storage->streamResponse(
                $document->json_path, 'application/json', $nombre, $this->storage->outputDiskName()
            ));
        }

        return response()->json($exporter->documentPayload($document), 200, [
            'Content-Disposition' => 'attachment; filename="'.$nombre.'"',
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    /** Datos transcritos en CSV (se genera al vuelo con los datos vigentes, incluidas las correcciones). */
    public function csv(FormDocument $document, FormCsvExporter $exporter): Response
    {
        if (! $document->status->hasData()) {
            abort(409, 'El documento aún no tiene datos transcritos.');
        }

        try {
            return $exporter->download($document);
        } catch (Throwable $e) {
            Log::error('[FormReader] Error preparando CSV', ['document' => $document->uuid, 'error' => $e->getMessage()]);
            abort(500, 'No se pudo generar el CSV.');
        }
    }

    /**
     * JSON "Cotización" (estructura del modelo de cotización OCR, con IDs de catálogo).
     * Se genera al vuelo con los datos vigentes, incluidas las correcciones.
     */
    public function cotizacion(FormDocument $document, CotizacionJsonBuilder $builder): Response
    {
        if (! $document->status->hasData()) {
            abort(409, 'El documento aún no tiene datos transcritos.');
        }

        try {
            $nombre = pathinfo($document->original_name, PATHINFO_FILENAME).'-cotizacion.json';

            return response()->json($builder->build($document), 200, [
                'Content-Disposition' => 'attachment; filename="'.$nombre.'"',
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        } catch (Throwable $e) {
            Log::error('[FormReader] Error generando JSON cotización', ['document' => $document->uuid, 'error' => $e->getMessage()]);
            abort(500, 'No se pudo generar el JSON de cotización.');
        }
    }

    /**
     * El mismo contenido del JSON Cotización (misma lógica: CotizacionJsonBuilder), en Excel.
     */
    public function cotizacionExcel(FormDocument $document, CotizacionJsonBuilder $builder, CotizacionExcelExporter $excel): Response
    {
        if (! $document->status->hasData()) {
            abort(409, 'El documento aún no tiene datos transcritos.');
        }

        try {
            $ruta = $excel->generar($document, $builder->build($document));
            $nombre = pathinfo($document->original_name, PATHINFO_FILENAME).'-cotizacion.xlsx';

            return response()->download($ruta, $nombre, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ])->deleteFileAfterSend(true);
        } catch (Throwable $e) {
            Log::error('[FormReader] Error generando Excel cotización', ['document' => $document->uuid, 'error' => $e->getMessage()]);
            abort(500, 'No se pudo generar el Excel de cotización.');
        }
    }

    private function safeStream(callable $callback): Response
    {

        try{

            return $callback();

        }catch(\Symfony\Component\HttpKernel\Exception\HttpException $e)
        {

            throw $e; // 404 u otros abort()
        
        }catch(Throwable $e)
        {

            Log::error('[FormReader] Error entregando archivo', ['error' => $e->getMessage()]);
            abort(503, 'No se pudo obtener el archivo desde el almacenamiento.');

        }

    }
}
