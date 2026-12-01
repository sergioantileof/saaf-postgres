<?php

namespace App\Services\FormReader;

use App\Models\FormBatch;
use App\Models\FormDocument;
use App\Services\FormReader\Exceptions\FormReaderException;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

/**
 * Capa de acceso a archivos del módulo.
 *
 * Todo pasa por la API de Storage usando streams, por lo que funciona igual
 * con discos S3 (driver "s3") o SFTP (driver "sftp"). Imagick necesita
 * archivos locales, así que aquí también se manejan las copias temporales.
 *
 * Estructura en el disco:
 *   {base}/{batch_uuid}/originals/{document_uuid}.{ext}
 *   {base}/{batch_uuid}/pages/{document_uuid}/page-001.jpg
 *   {base}/{batch_uuid}/output/{document_uuid}.json
 *   {base}/{batch_uuid}/output/batch.json
 */
class FormStorage
{
    /** Archivos temporales creados durante la ejecución (se limpian en cleanup()). */
    private array $tempFiles = [];

    public function disk(?string $name = null): Filesystem
    {
        return Storage::disk($name ?? $this->storageDiskName());
    }

    public function storageDiskName(): string
    {
        return (string) config('form_reader.storage_disk');
    }

    public function outputDiskName(): string
    {
        return (string) config('form_reader.output_disk');
    }

    /* ---------------------------------------------------------------- */
    /* Rutas                                                             */
    /* ---------------------------------------------------------------- */

    public function batchDir(FormBatch $batch): string
    {
        return trim(config('form_reader.base_path'), '/').'/'.$batch->uuid;
    }

    public function originalPath(FormBatch $batch, string $documentUuid, string $extension): string
    {
        return $this->batchDir($batch)."/originals/{$documentUuid}.{$extension}";
    }

    public function pagePath(FormDocument $document, int $pageNumber): string
    {
        return $this->batchDir($document->batch)
            ."/pages/{$document->uuid}/page-".str_pad((string) $pageNumber, 3, '0', STR_PAD_LEFT).'.jpg';
    }

    public function documentJsonPath(FormDocument $document): string
    {
        return $this->batchDir($document->batch)."/output/{$document->uuid}.json";
    }

    public function batchJsonPath(FormBatch $batch): string
    {
        return $this->batchDir($batch).'/output/batch.json';
    }

    /* ---------------------------------------------------------------- */
    /* Escritura / lectura                                               */
    /* ---------------------------------------------------------------- */

    /**
     * Sube un archivo local al disco usando stream (no carga el archivo completo en memoria).
     *
     * @throws FormReaderException
     */
    public function putLocalFile(string $localPath, string $destination, ?string $disk = null): void
    {
        $stream = null;

        try {
            $stream = fopen($localPath, 'rb');
            if ($stream === false) {
                throw new FormReaderException("No se pudo abrir el archivo local {$localPath}");
            }

            if (! $this->disk($disk)->writeStream($destination, $stream)) {
                throw new FormReaderException("El disco rechazó la escritura de {$destination}");
            }
        } catch (FormReaderException $e) {
            throw $e;
        } catch (Throwable $e) {
            throw new FormReaderException("Error subiendo {$destination}: {$e->getMessage()}", previous: $e);
        } finally {
            if (is_resource($stream)) {
                fclose($stream);
            }
        }
    }

    /**
     * Escribe contenido en memoria (por ejemplo, un JSON).
     *
     * @throws FormReaderException
     */
    public function putContents(string $destination, string $contents, ?string $disk = null): void
    {
        try {
            if (! $this->disk($disk)->put($destination, $contents)) {
                throw new FormReaderException("El disco rechazó la escritura de {$destination}");
            }
        } catch (FormReaderException $e) {
            throw $e;
        } catch (Throwable $e) {
            throw new FormReaderException("Error escribiendo {$destination}: {$e->getMessage()}", previous: $e);
        }
    }

    /**
     * Descarga un archivo del disco a un archivo temporal local y devuelve la ruta.
     * El archivo se elimina al llamar cleanup().
     *
     * @throws FormReaderException
     */
    public function downloadToTemp(string $path, ?string $disk = null, string $extension = 'tmp'): string
    {
        $tmp = $this->makeTempPath($extension);
        $in = null;
        $out = null;

        try {
            $in = $this->disk($disk)->readStream($path);
            if (! is_resource($in)) {
                throw new FormReaderException("No se encontró el archivo {$path} en el disco ".($disk ?? $this->storageDiskName()));
            }

            $out = fopen($tmp, 'wb');
            stream_copy_to_stream($in, $out);

            return $tmp;
        } catch (FormReaderException $e) {
            throw $e;
        } catch (Throwable $e) {
            throw new FormReaderException("Error descargando {$path}: {$e->getMessage()}", previous: $e);
        } finally {
            if (is_resource($in)) {
                fclose($in);
            }
            if (is_resource($out)) {
                fclose($out);
            }
        }
    }

    /** Devuelve el contenido binario de un archivo (para imágenes pequeñas). */
    public function get(string $path, ?string $disk = null): string
    {
        $contents = $this->disk($disk)->get($path);
        if ($contents === null) {
            throw new FormReaderException("No se encontró el archivo {$path}");
        }

        return $contents;
    }

    /**
     * Respuesta HTTP que transmite el archivo desde S3/SFTP hacia el navegador o el sistema externo.
     */
    public function streamResponse(
        string $path,
        string $mime,
        ?string $downloadName = null,
        ?string $disk = null,
    ): StreamedResponse {
        $filesystem = $this->disk($disk);

        if (! $filesystem->exists($path)) {
            abort(404, 'Archivo no encontrado.');
        }

        $headers = [
            'Content-Type'  => $mime,
            'Cache-Control' => 'private, max-age=3600',
        ];

        $disposition = $downloadName
            ? 'attachment; filename="'.addslashes($downloadName).'"'
            : 'inline';
        $headers['Content-Disposition'] = $disposition;

        return response()->stream(function () use ($filesystem, $path) {
            $stream = $filesystem->readStream($path);
            try {
                fpassthru($stream);
            } finally {
                if (is_resource($stream)) {
                    fclose($stream);
                }
            }
        }, 200, $headers);
    }

    public function delete(array|string $paths, ?string $disk = null): void
    {
        try {
            $this->disk($disk)->delete($paths);
        } catch (Throwable $e) {
            Log::warning('[FormReader] No se pudieron eliminar archivos', [
                'paths' => $paths, 'error' => $e->getMessage(),
            ]);
        }
    }

    public function deleteBatchFiles(FormBatch $batch): void
    {
        $dir = $this->batchDir($batch);
        $this->disk()->deleteDirectory($dir);

        if ($this->outputDiskName() !== $this->storageDiskName()) {
            $this->disk($this->outputDiskName())->deleteDirectory($dir);
        }
    }

    /* ---------------------------------------------------------------- */
    /* Temporales                                                        */
    /* ---------------------------------------------------------------- */

    public function makeTempPath(string $extension = 'tmp'): string
    {
        $dir = storage_path('app/form-reader-tmp');
        if (! is_dir($dir) && ! @mkdir($dir, 0775, true) && ! is_dir($dir)) {
            throw new FormReaderException("No se pudo crear el directorio temporal {$dir}");
        }

        $path = $dir.'/'.bin2hex(random_bytes(12)).'.'.ltrim($extension, '.');
        $this->tempFiles[] = $path;

        return $path;
    }

    /** Elimina todos los archivos temporales creados por esta instancia. */
    public function cleanup(): void
    {
        foreach ($this->tempFiles as $file) {
            if (is_file($file)) {
                @unlink($file);
            }
        }
        $this->tempFiles = [];
    }

    public function __destruct()
    {
        $this->cleanup();
    }
}
