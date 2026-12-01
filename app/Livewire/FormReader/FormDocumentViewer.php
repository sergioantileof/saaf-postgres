<?php

namespace App\Livewire\FormReader;

use App\Models\FormDocument;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * Modo "dos pantallas", ventana 2: visor de imágenes a pantalla completa.
 *
 * Usa un layout mínimo (sin menú ni cabecera de la plataforma) para aprovechar todo
 * el espacio. Recibe las órdenes del formulario abierto en la otra ventana
 * (cambiar de página, recargar imágenes) por BroadcastChannel; no edita datos.
 */
class FormDocumentViewer extends Component
{
    #[Locked]
    public int $documentId;

    public function mount(FormDocument $document): void
    {
        $this->documentId = $document->id;
    }

    public function render()
    {
        $document = FormDocument::with('pages')->findOrFail($this->documentId);

        $paginas = $document->pages->map(fn ($p) => [
            'numero' => $p->page_number,
            'url'    => route('form-reader.page-image', [$document, $p->page_number]),
        ])->values();

        return view('livewire.form-reader.form-document-viewer', [
            'document' => $document,
            'paginas'  => $paginas,
        ])
            ->layout(config('form_reader.ui.viewer_layout', 'layouts.form-reader-visor'))
            ->title('Visor · '.$document->original_name);
    }
}
