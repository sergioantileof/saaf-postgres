<?php

namespace App\Services\FormReader;

use App\Jobs\FormReader\ImportRemoteFileJob;
use App\Models\FormImportFile;
use App\Services\FormReader\Exceptions\FormReaderException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Reejecuta importaciones desde la pantalla de importaciones.
 *
 * No consulta el SFTP/S3 durante la petición web (sería lento con muchos archivos):
 * sólo deja el registro en "pendiente" apuntando a la última ubicación conocida del
 * archivo y encola el job. El job ubica el archivo (errores/, en-proceso/ o la ruta
 * original), lo importa y lo vuelve a mover a procesados/ o errores/.
 */
class FormImportRetryService
{
    /** Máximo de archivos por reintento masivo (protege la cola y la petición web). */
    public const MAX_BULK = 500;

    /**
     * Reintenta una importación.
     *
     * @throws FormReaderException si el estado no permite reintentar
     */
    public function retry(FormImportFile $record, ?int $userId = null): void
    {
        if (! $record->canRetry()) {
            throw new FormReaderException(
                "La importación #{$record->id} está en estado \"{$record->label()}\" y no se puede reintentar."
            );
        }

        // Un duplicado reintentado a mano se importa aunque exista un archivo idéntico.
        $ignoreDuplicates = $record->status === FormImportFile::DUPLICADO;

        DB::transaction(function () use ($record, $userId) {
            $record->update([
                // El archivo está donde lo dejó el último intento (errores/...), o sigue en en-proceso/.
                'claimed_path'     => $record->final_path ?: $record->claimed_path,
                'final_path'       => null,
                'status'           => FormImportFile::PENDIENTE,
                'form_document_id' => null,
                'message'          => 'Reintento manual'.($userId ? " (usuario #{$userId})" : '').' '.now()->format('d-m-Y H:i'),
            ]);
        });

        ImportRemoteFileJob::dispatch($record->id, $ignoreDuplicates);

        $record->batch?->refreshProgress();

        Log::info('[FormReader] Importación reenviada manualmente', [
            'import_file_id' => $record->id, 'user_id' => $userId, 'ignorar_duplicados' => $ignoreDuplicates,
        ]);
    }

    /**
     * Reintenta varias importaciones. Las que no se pueden reintentar se informan como omitidas.
     *
     * @param  array<int>  $ids
     * @return array{reintentados:int, omitidos:array<int,string>}
     */
    public function retryMany(array $ids, ?int $userId = null): array
    {
        $ids = array_slice(array_values(array_unique(array_map('intval', $ids))), 0, self::MAX_BULK);

        $reintentados = 0;
        $omitidos = [];

        FormImportFile::with('batch')->whereIn('id', $ids)->orderBy('id')->each(function (FormImportFile $record) use ($userId, &$reintentados, &$omitidos) {
            try {
                $this->retry($record, $userId);
                $reintentados++;
            } catch (FormReaderException $e) {
                $omitidos[] = $e->getMessage();
            } catch (Throwable $e) {
                Log::error('[FormReader] Error reintentando importación', ['id' => $record->id, 'error' => $e->getMessage()]);
                $omitidos[] = "#{$record->id}: error inesperado ({$e->getMessage()}).";
            }
        });

        return ['reintentados' => $reintentados, 'omitidos' => $omitidos];
    }
}
