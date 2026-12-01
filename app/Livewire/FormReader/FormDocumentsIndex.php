<?php

namespace App\Livewire\FormReader;

use App\Enums\FormDocumentStatus;
use App\Models\FormDocument;
use App\Services\FormReader\FormIngestService;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Throwable;

/**
 * Listado de documentos leídos, con filtros y acceso al detalle.
 * Se actualiza solo (wire:poll) mientras existan documentos en proceso.
 */
class FormDocumentsIndex extends Component
{
    use WithPagination;

    #[Url(as: 'q', except: '')]
    public string $buscar = '';

    #[Url(except: '')]
    public string $estado = '';

    #[Url(except: '')]
    public string $desde = '';

    #[Url(except: '')]
    public string $hasta = '';

    #[Url(except: false)]
    public bool $soloAlertas = false;

    public string $mensajeError = '';

    /** Los filtros se aplican al presionar "Filtrar" (igual que en Digitación). */
    public function filtrar(): void
    {
        $this->validate([
            'desde'  => 'nullable|date',
            'hasta'  => 'nullable|date|after_or_equal:desde',
            'estado' => 'nullable|in:'.implode(',', array_keys(FormDocumentStatus::options())),
        ], [
            'hasta.after_or_equal' => 'La fecha "hasta" debe ser posterior a "desde".',
        ]);

        $this->resetPage();
    }

    public function borrarFiltros(): void
    {
        $this->reset(['buscar', 'estado', 'desde', 'hasta', 'soloAlertas']);
        $this->resetValidation();
        $this->resetPage();
    }

    /** Reenvía a la cola un documento con error. */
    public function reprocesar(int $id): void
    {
        try {
            app(FormIngestService::class)->reprocess(FormDocument::findOrFail($id));
        } catch (Throwable $e) {
            Log::error('[FormReader] Error reprocesando', ['id' => $id, 'error' => $e->getMessage()]);
            $this->mensajeError = 'No se pudo reprocesar el documento.';
        }
    }

    public function render()
    {
        $query = FormDocument::query()
            ->with('batch:id,uuid,name')
            ->search($this->buscar)
            ->when($this->estado !== '', fn ($q) => $q->where('status', $this->estado))
            ->when($this->desde !== '' && strtotime($this->desde), fn ($q) => $q->whereDate('created_at', '>=', $this->desde))
            ->when($this->hasta !== '' && strtotime($this->hasta), fn ($q) => $q->whereDate('created_at', '<=', $this->hasta))
            ->when($this->soloAlertas, fn ($q) => $q->where('low_confidence_count', '>', 0))
            ->latest('id');

        $documentos = $query->paginate(config('form_reader.ui.per_page', 15));

        // Resumen por estado para las tarjetas superiores.
        $resumen = FormDocument::query()->toBase()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $hayEnProceso = ($resumen['pendiente'] ?? 0) + ($resumen['procesando'] ?? 0) > 0;

        return view('livewire.form-reader.form-documents-index', [
            'documentos'   => $documentos,
            'resumen'      => $resumen,
            'hayEnProceso' => $hayEnProceso,
            'estados'      => FormDocumentStatus::options(),
        ])
            ->layout(config('form_reader.ui.layout'))
            ->title('Lectura de formularios');
    }
}
