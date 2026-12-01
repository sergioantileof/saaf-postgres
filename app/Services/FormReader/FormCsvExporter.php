<?php

namespace App\Services\FormReader;

use App\Models\FormDocument;
use App\Models\FormField;
use App\Services\FormReader\Exceptions\FormReaderException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

/**
 * Exporta los datos transcritos de un documento a CSV.
 *
 * Pensado para abrirse directamente en Excel (configuración regional de Chile):
 *  - separador ";" y coma decimal (configurables en form_reader.csv);
 *  - UTF-8 con BOM, para que Excel muestre bien tildes y ñ;
 *  - protección contra "inyección de fórmulas": un valor que empiece con = + - @
 *    (por ejemplo escrito a mano en el formulario) se antepone con un apóstrofo,
 *    así Excel lo muestra como texto y no lo ejecuta.
 *
 * Se genera al vuelo con los datos vigentes (incluye las correcciones manuales).
 */
class FormCsvExporter
{
    /** Columnas del CSV (encabezado => clave interna). */
    public const COLUMNAS = [
        'Clave'          => 'key',
        'Valor'          => 'value',
        'Página'         => 'page_number',
        'Orden'          => 'position',
        'Confianza'      => 'confidence',
        'Legible'        => 'legible',
        'Alerta'         => 'alert',
        'Observación'    => 'notes',
        'Editado'        => 'is_edited',
        'Valor original' => 'original_value',
        'Catálogo'       => 'catalogo',
        'ID catálogo'    => 'catalogo_id',
        'Glosa catálogo' => 'catalogo_glosa',
    ];

    /**
     * Respuesta HTTP que descarga el CSV (se escribe directo a la salida, sin archivos temporales).
     */
    public function download(FormDocument $document): StreamedResponse
    {
        $nombre = Str::slug(pathinfo($document->original_name, PATHINFO_FILENAME)) ?: 'documento';
        $nombre .= '.csv';

        return response()->streamDownload(function () use ($document) {
            $out = fopen('php://output', 'wb');

            try {
                $this->write($document, $out);
            } catch (Throwable $e) {
                // Los encabezados HTTP ya se enviaron: se registra el error y se deja constancia en el archivo.
                Log::error('[FormReader] Error generando CSV', ['document' => $document->uuid, 'error' => $e->getMessage()]);
                fwrite($out, "\n".'"ERROR: la exportación se interrumpió. Intente nuevamente."'."\n");
            } finally {
                fclose($out);
            }
        }, $nombre, [
            'Content-Type'  => 'text/csv; charset=UTF-8',
            'Cache-Control' => 'no-store, private',
        ]);
    }

    /**
     * Escribe el CSV completo de un documento en un stream abierto.
     *
     * @param  resource  $out
     *
     * @throws FormReaderException
     */
    public function write(FormDocument $document, $out): void
    {
        if (! is_resource($out)) {
            throw new FormReaderException('No se pudo abrir la salida del CSV.');
        }

        $cfg = $this->config();

        if ($cfg['bom']) {
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM para Excel
        }

        // Encabezado con los datos del documento (filas "# ...") para dar contexto al archivo.
        if ($cfg['include_metadata']) {
            foreach ($this->metadata($document) as $etiqueta => $valor) {
                $this->putRow($out, ['# '.$etiqueta, (string) $valor], $cfg);
            }
            $this->putRow($out, [], $cfg);
        }

        $this->putRow($out, array_keys(self::COLUMNAS), $cfg);

        // Por bloques: documentos con muchos campos no se cargan completos en memoria.
        FormField::where('form_document_id', $document->id)
            ->orderBy('page_number')
            ->orderBy('position')
            ->orderBy('id')
            ->chunk(500, function ($fields) use ($out, $cfg) {
                foreach ($fields as $field) {
                    $this->putRow($out, $this->fieldRow($field, $cfg), $cfg);
                }
            });
    }

    /* ---------------------------------------------------------------- */

    private function metadata(FormDocument $document): array
    {
        return [
            'Documento'          => $document->uuid,
            'Archivo'            => $document->original_name,
            'Formulario'         => $document->form_title ?? '',
            'Estado'             => $document->status->label(),
            'Páginas'            => $document->page_count,
            'Campos con alerta'  => $document->low_confidence_count,
            'Procesado'          => $document->processed_at?->format('d-m-Y H:i') ?? '',
            'Revisado'           => $document->reviewed_at?->format('d-m-Y H:i') ?? '',
            'Exportado'          => now()->format('d-m-Y H:i'),
        ];
    }

    private function fieldRow(FormField $f, array $cfg): array
    {
        $alertas = ['ok' => 'Sin alerta', 'warning' => 'Revisar', 'danger' => 'Poco precisa'];

        return [
            $f->key,
            $f->value,
            $f->page_number,
            $f->position,
            $f->confidence === null ? '' : number_format($f->confidence, 3, $cfg['decimal_separator'], ''),
            $f->legible ? 'Sí' : 'No',
            $alertas[$f->alertLevel()] ?? '',
            $f->notes,
            $f->is_edited ? 'Sí' : 'No',
            $f->is_edited && ! $f->is_manual ? $f->original_value : '',
            $f->catalogo,
            $f->catalogo_id,
            $f->catalogo_glosa,
        ];
    }

    /** Escribe una fila aplicando la protección contra fórmulas. */
    private function putRow($out, array $row, array $cfg): void
    {
        $row = array_map(fn ($v) => $this->sanitize($v), $row);

        if (fputcsv($out, $row, $cfg['delimiter'], '"', '\\', "\r\n") === false) {
            throw new FormReaderException('No se pudo escribir el CSV.');
        }
    }

    /**
     * Evita que Excel interprete un valor como fórmula (CSV injection).
     * Los números puros (por ejemplo "-5" o "0,97") se dejan tal cual.
     */
    public function sanitize(mixed $value): string
    {
        $value = (string) ($value ?? '');

        if ($value === '' || is_numeric(str_replace(',', '.', $value))) {
            return $value;
        }

        return in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true) ? "'".$value : $value;
    }

    private function config(): array
    {
        return array_merge([
            'delimiter'         => ';',
            'decimal_separator' => ',',
            'bom'               => true,
            'include_metadata'  => true,
        ], (array) config('form_reader.csv', []));
    }
}
