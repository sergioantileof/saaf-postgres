<?php

namespace App\Services\FormReader;

use App\Models\FormBatch;
use App\Models\FormDocument;
use App\Models\FormField;
use App\Services\FormReader\Exceptions\FormReaderException;

/**
 * Genera los archivos JSON de salida (por documento y por lote) y los guarda
 * en el disco de salida (S3 o SFTP).
 *
 * Formato de cada documento:
 * {
 *   "id": "uuid", "archivo": "...", "estado": "...", "titulo_formulario": "...",
 *   "datos": { "Nombre": "Juan Pérez", "RUT": "12.345.678-9", ... },   <- clave => valor
 *   "campos": [ { "clave": "...", "valor": "...", "pagina": 1, "confianza": 0.97, ... } ],
 *   "paginas": [ { "numero": 1, "ancho": 1700, "alto": 2200 } ]
 * }
 */
class FormJsonExporter
{
    public const SCHEMA_VERSION = '1.0';

    public function __construct(private readonly FormStorage $storage)
    {
    }

    /**
     * Arma el arreglo de salida de un documento (también lo usa la API).
     */
    public function documentPayload(FormDocument $document): array
    {
        $document->loadMissing(['fields', 'pages', 'batch']);

        return [
            'schema_version'    => self::SCHEMA_VERSION,
            'id'                => $document->uuid,
            'lote_id'           => $document->batch?->uuid,
            'archivo'           => $document->original_name,
            'ruta_relativa'     => $document->relative_path,
            'tipo'              => $document->extension,
            'paginas_total'     => $document->page_count,
            'estado'            => $document->status->value,
            'titulo_formulario' => $document->form_title,
            'confianza_minima'  => $document->min_confidence,
            'campos_con_alerta' => $document->low_confidence_count,
            'modelo'            => $document->model,
            'procesado_en'      => $document->processed_at?->toIso8601String(),
            'revisado_en'       => $document->reviewed_at?->toIso8601String(),
            'datos'             => $this->keyValueMap($document->fields),
            'campos'            => $document->fields->map(fn (FormField $f) => [
                'clave'          => $f->key,
                'valor'          => $f->value,
                'pagina'         => $f->page_number,
                'orden'          => $f->position,
                'confianza'      => $f->confidence,
                'legible'        => $f->legible,
                'alerta'         => $f->alertLevel(),
                'observacion'    => $f->notes,
                'editado'        => $f->is_edited,
                'valor_original' => $f->is_edited ? $f->original_value : null,
                'catalogo'       => $f->catalogo ? [
                    'nombre' => $f->catalogo,
                    'id'     => $f->catalogo_id,
                    'glosa'  => $f->catalogo_glosa,
                    'metodo' => $f->catalogo_metodo,
                ] : null,
            ])->values()->all(),
            'paginas' => $document->pages->map(fn ($p) => [
                'numero' => $p->page_number,
                'ancho'  => $p->width,
                'alto'   => $p->height,
            ])->values()->all(),
        ];
    }

    /**
     * Mapa simple clave => valor. Si una clave se repite se agrega un sufijo " (2)", " (3)"...
     */
    public function keyValueMap(iterable $fields): array
    {
        $map = [];
        foreach ($fields as $field) {
            $key = $field->key;
            $n = 2;
            while (array_key_exists($key, $map)) {
                $key = "{$field->key} ({$n})";
                $n++;
            }
            $map[$key] = $field->value;
        }

        return $map;
    }

    /**
     * Escribe el JSON de un documento y actualiza su json_path.
     *
     * @throws FormReaderException
     */
    public function exportDocument(FormDocument $document): string
    {
        $path = $this->storage->documentJsonPath($document);
        $this->storage->putContents($path, $this->encode($this->documentPayload($document)), $this->storage->outputDiskName());

        $document->forceFill(['json_path' => $path])->saveQuietly();

        return $path;
    }

    /**
     * Escribe el JSON consolidado de un lote (todos sus documentos).
     *
     * @throws FormReaderException
     */
    public function exportBatch(FormBatch $batch): string
    {
        $documents = [];

        // chunkById evita cargar lotes grandes completos en memoria.
        $batch->documents()->with(['fields', 'pages', 'batch'])->chunkById(50, function ($chunk) use (&$documents) {
            foreach ($chunk as $document) {
                $documents[] = $document->status->hasData()
                    ? $this->documentPayload($document)
                    : [
                        'id'      => $document->uuid,
                        'archivo' => $document->original_name,
                        'estado'  => $document->status->value,
                        'error'   => $document->error_message,
                    ];
            }
        });

        $payload = [
            'schema_version' => self::SCHEMA_VERSION,
            'lote_id'        => $batch->uuid,
            'nombre'         => $batch->name,
            'estado'         => $batch->status->value,
            'total'          => $batch->total_documents,
            'con_error'      => $batch->failed_documents,
            'generado_en'    => now()->toIso8601String(),
            'documentos'     => $documents,
        ];

        $path = $this->storage->batchJsonPath($batch);
        $this->storage->putContents($path, $this->encode($payload), $this->storage->outputDiskName());

        $batch->forceFill(['json_path' => $path])->saveQuietly();

        return $path;
    }

    private function encode(array $payload): string
    {
        try {
            return json_encode(
                $payload,
                JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE
            );
        } catch (\JsonException $e) {
            throw new FormReaderException('No se pudo generar el JSON: '.$e->getMessage(), previous: $e);
        }
    }
}
