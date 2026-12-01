<?php

namespace App\Livewire\FormReader;

use App\Models\FormDocument;
use App\Models\FormField;
use App\Services\FormReader\FormFieldMatcher;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;

/**
 * Vista de consulta (SÓLO LECTURA) de un documento: imágenes + datos transcritos.
 * No tiene acciones de edición, guardado ni reproceso.
 */
class FormDocumentView extends Component
{
    #[Locked]
    public int $documentId;

    /** Criterios de la búsqueda de origen: se usan para resaltar y para el botón "Volver". */
    #[Url(as: 'rut', except: '')]
    public string $rut = '';

    #[Url(as: 'poliza', except: '')]
    public string $poliza = '';

    public bool $soloCoincidencias = false;

    public function mount(FormDocument $document): void
    {
        // Sólo documentos con datos transcritos (los demás no tienen nada que mostrar).
        abort_unless(
            in_array($document->status->value, FormFieldMatcher::config('statuses'), true),
            404,
            'El documento aún no tiene datos transcritos.'
        );

        $this->documentId = $document->id;
    }

    public function render()
    {
        $document = FormDocument::with(['pages', 'fields', 'batch:id,name', 'reviewer:id,name'])
            ->findOrFail($this->documentId);

        $matcher = app(FormFieldMatcher::class);
        $rutN = $matcher->normalizeRut($this->rut);
        $polizaN = $matcher->normalizePoliza($this->poliza);

        $campos = $document->fields->map(fn (FormField $f) => [
            'key'        => $f->key,
            'value'      => (string) $f->value,
            'page'       => $f->page_number,
            'confidence' => $f->confidence,
            'level'      => $f->alertLevel(),
            'legible'    => $f->legible,
            'notes'      => $f->notes,
            'edited'     => $f->is_edited || $f->is_manual,
            'catalogo'       => $f->catalogoNombre(),
            'catalogo_id'    => $f->catalogo_id,
            'catalogo_glosa' => $f->catalogo_glosa,
            'catalogo_metodo'=> $f->catalogo_metodo,
            'match'      => $matcher->fieldMatches($f->key, $f->value, $rutN, $polizaN),
        ]);

        if ($this->soloCoincidencias) {
            $campos = $campos->where('match', true);
        }

        $paginas = $document->pages->map(fn ($p) => [
            'numero' => $p->page_number,
            'url'    => route('form-reader.page-image', [$document, $p->page_number]),
        ])->values();

        return view('livewire.form-reader.form-document-view', [
            'document'      => $document,
            'campos'        => $campos->groupBy('page')->sortKeys(),
            'totalCampos'   => $document->fields->count(),
            'paginas'       => $paginas,
            'hayCriterios'  => $rutN !== '' || $polizaN !== '',
            'volverUrl'     => route('form-reader.search', array_filter(['rut' => $this->rut, 'poliza' => $this->poliza])),
            // Historial del flujo de revisiones (sólo visualización).
            'revision'      => [
                'requeridas' => $document->revisionesRequeridas(),
                'cerradas'   => (int) $document->revisiones_cerradas,
                'en_curso'   => $document->revisionEnCurso(),
                'maximo'     => (int) config('form_reader.revisiones.maximo', 6),
                'historial'  => $document->reviews()->with('user:id,name')->get(),
                'motivo'     => null,
            ],
        ])
            ->layout(config('form_reader.ui.layout'))
            ->title('Consulta · '.$document->original_name);
    }
}
