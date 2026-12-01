<?php

namespace App\Livewire\FormReader;

use App\Enums\FormBatchStatus;
use App\Models\FormBatch;
use App\Models\FormDocument;
use App\Services\FormReader\Exceptions\FormReaderException;
use App\Services\FormReader\Exceptions\InvalidDocumentException;
use App\Services\FormReader\FormIngestService;
use App\Services\FormReader\FormStorage;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use Throwable;

/**
 * Carga de formularios: archivos sueltos o una carpeta completa.
 *
 * Para soportar carpetas con cientos de archivos (PHP limita max_file_uploads),
 * el navegador sube los archivos DE A UNO con $wire.upload() y después llama a
 * registrar(). Cada archivo queda guardado en S3/SFTP dentro de un lote en
 * "borrador" hasta que el usuario presiona "Procesar".
 */
class UploadForms extends Component
{
    use WithFileUploads;

    /** Archivo que se está subiendo en este momento (uno a la vez). */
    public ?TemporaryUploadedFile $archivo = null;

    #[Locked]
    public ?int $batchId = null;

    public string $nombreLote = '';

    /** Mensajes de archivos rechazados durante la carga. */
    public array $rechazados = [];

    public function mount(): void
    {
        // Retoma un borrador propio no enviado (por ejemplo, si el usuario recargó la página).
        $draft = FormBatch::query()
            ->where('user_id', auth()->id())
            ->where('status', FormBatchStatus::Borrador)
            ->latest('id')
            ->first();

        if ($draft) {
            $this->batchId = $draft->id;
            $this->nombreLote = (string) $draft->name;
        }
    }

    #[Computed]
    public function batch(): ?FormBatch
    {
        return $this->batchId ? FormBatch::find($this->batchId) : null;
    }

    #[Computed]
    public function documentos(): Collection
    {
        return $this->batchId
            ? FormDocument::where('form_batch_id', $this->batchId)->orderBy('id')->get()
            : collect();
    }

    /**
     * Registra el archivo recién subido. Lo llama el JavaScript después de cada $wire.upload().
     *
     * @return array{ok:bool, error?:string}
     */
    public function registrar(?string $rutaRelativa = null): array
    {
        $ingest = app(FormIngestService::class);

        try {
            $maxKb = (int) config('form_reader.max_file_kb');
            $this->validate(
                ['archivo' => "required|file|max:{$maxKb}"],
                ['archivo.max' => "El archivo supera el máximo de {$maxKb} KB."]
            );

            $batch = $this->batch ?? $this->crearLote($ingest);

            $ingest->addFile(
                $batch,
                $this->archivo->getRealPath(),
                $this->archivo->getClientOriginalName(),
                $rutaRelativa ?: null,
            );

            // Si el usuario cargó una carpeta, se usa su nombre para el lote.
            if ($this->nombreLote === '' && $rutaRelativa && str_contains($rutaRelativa, '/')) {
                $this->nombreLote = strtok($rutaRelativa, '/');
                $batch->update(['name' => $this->nombreLote]);
            }

            return ['ok' => true];
        } catch (InvalidDocumentException $e) {
            return $this->rechazar($e->getMessage());
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->rechazar(($this->archivo?->getClientOriginalName() ?? 'Archivo').': '.collect($e->errors())->flatten()->first());
        } catch (Throwable $e) {
            Log::error('[FormReader] Error registrando archivo', ['error' => $e->getMessage()]);

            return $this->rechazar(($this->archivo?->getClientOriginalName() ?? 'Archivo').': no se pudo guardar ('.$e->getMessage().')');
        } finally {
            // Elimina el temporal de Livewire inmediatamente para no acumular archivos.
            try {
                $this->archivo?->delete();
            } catch (Throwable) {
                // sin acción: Livewire limpia sus temporales periódicamente
            }
            $this->archivo = null;
            unset($this->documentos, $this->batch);
        }
    }

    /** Quita un documento del borrador. */
    public function quitar(int $documentId): void
    {
        try {
            $doc = FormDocument::where('form_batch_id', $this->batchId)->findOrFail($documentId);
            app(FormStorage::class)->delete($doc->storage_path, $doc->disk);
            $doc->delete();
            $this->batch?->decrement('total_documents');
        } catch (Throwable $e) {
            $this->addError('general', 'No se pudo quitar el archivo: '.$e->getMessage());
        } finally {
            unset($this->documentos);
        }
    }

    /** Envía el lote a la cola de lectura y vuelve al listado. */
    public function procesar(): void
    {
        if (! $this->batch) {
            $this->addError('general', 'Primero cargue al menos un archivo.');

            return;
        }

        try {
            if (trim($this->nombreLote) !== '') {
                $this->batch->update(['name' => mb_substr(trim($this->nombreLote), 0, 250)]);
            }

            app(FormIngestService::class)->submit($this->batch);

            session()->flash('fr-success', "Se enviaron {$this->batch->total_documents} documento(s) a lectura. El listado se actualizará automáticamente.");
            $this->redirectRoute('form-reader.index', navigate: true);
        } catch (FormReaderException $e) {
            $this->addError('general', $e->getMessage());
        } catch (Throwable $e) {
            Log::error('[FormReader] Error enviando lote', ['error' => $e->getMessage()]);
            $this->addError('general', 'Ocurrió un error inesperado al enviar el lote.');
        }
    }

    /** Descarta el borrador completo. */
    public function descartar(): void
    {
        try {
            if ($this->batch) {
                app(FormIngestService::class)->discardDraft($this->batch);
            }
        } catch (Throwable $e) {
            $this->addError('general', 'No se pudo descartar: '.$e->getMessage());

            return;
        }

        $this->reset(['batchId', 'nombreLote', 'rechazados']);
        unset($this->documentos, $this->batch);
    }

    public function limpiarRechazados(): void
    {
        $this->rechazados = [];
    }

    private function crearLote(FormIngestService $ingest): FormBatch
    {
        $batch = $ingest->createBatch(auth()->id(), $this->nombreLote ?: null, 'web');
        $this->batchId = $batch->id;

        return $batch;
    }

    private function rechazar(string $mensaje): array
    {
        $this->rechazados[] = $mensaje;

        return ['ok' => false, 'error' => $mensaje];
    }

    public function render()
    {
        return view('livewire.form-reader.upload-forms', [
            'extensiones' => config('form_reader.allowed_extensions'),
            'maxMb'       => round(config('form_reader.max_file_kb') / 1024),
        ])
            ->layout(config('form_reader.ui.layout'))
            ->title('Cargar formularios');
    }
}
