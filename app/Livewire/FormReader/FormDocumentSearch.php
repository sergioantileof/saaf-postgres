<?php

namespace App\Livewire\FormReader;

use App\Models\FormDocument;
use App\Services\FormReader\FormFieldMatcher;
use App\Support\FormReader\Rut;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Throwable;

/**
 * Consulta de documentos por RUT y/o póliza (sólo lectura).
 *
 * Los criterios viven en la URL (?rut=...&poliza=...), así que al volver desde
 * el detalle la búsqueda se mantiene, y se puede compartir el enlace.
 */
class FormDocumentSearch extends Component
{
    use WithPagination;

    /** Lo que el usuario escribe en los inputs. */
    public string $rutInput = '';
    public string $polizaInput = '';

    /** Criterios aplicados (se actualizan sólo al presionar "Buscar"). */
    #[Url(as: 'rut', except: '')]
    public string $rut = '';

    #[Url(as: 'poliza', except: '')]
    public string $poliza = '';

    public string $mensajeError = '';

    public function mount(): void
    {
        // Si se llega con criterios en la URL, se muestran en los inputs.
        $this->rutInput = $this->rut;
        $this->polizaInput = $this->poliza;
    }

    public function buscar(): void
    {
        $cfg = FormFieldMatcher::config();
        $this->mensajeError = '';

        $this->validate([
            'rutInput'    => ['nullable', 'string', 'max:15', 'regex:/^[0-9kK.\-\s]*$/', 'required_without:polizaInput'],
            'polizaInput' => ['nullable', 'string', 'max:50', 'required_without:rutInput'],
        ], [
            'rutInput.regex'               => 'El RUT sólo puede contener números, puntos, guion y K.',
            'rutInput.required_without'    => 'Ingrese un RUT o una póliza.',
            'polizaInput.required_without' => 'Ingrese un RUT o una póliza.',
        ]);

        $matcher = app(FormFieldMatcher::class);
        $rut = $matcher->normalizeRut($this->rutInput);
        $poliza = $matcher->normalizePoliza($this->polizaInput);

        if ($rut !== '' && strlen($rut) < $cfg['min_rut_length']) {
            $this->addError('rutInput', "Ingrese al menos {$cfg['min_rut_length']} caracteres del RUT.");

            return;
        }
        if ($poliza !== '' && strlen($poliza) < $cfg['min_poliza_length']) {
            $this->addError('polizaInput', "Ingrese al menos {$cfg['min_poliza_length']} caracteres de la póliza.");

            return;
        }

        $this->rut = trim($this->rutInput);
        $this->poliza = trim($this->polizaInput);
        $this->resetPage();
    }

    public function limpiar(): void
    {
        $this->reset(['rutInput', 'polizaInput', 'rut', 'poliza', 'mensajeError']);
        $this->resetValidation();
        $this->resetPage();
    }

    /**
     * Ejecuta la búsqueda con los criterios aplicados.
     */
    private function resultados(FormFieldMatcher $matcher, string $rutN, string $polizaN): ?LengthAwarePaginator
    {
        if ($rutN === '' && $polizaN === '') {
            return null;
        }

        try {
            return FormDocument::query()
                ->with([
                    'batch:id,uuid,name',
                    // Sólo los campos de RUT y póliza, para mostrarlos en la fila.
                    'fields' => fn ($q) => $matcher->whereRutOrPolizaKey($q),
                ])
                ->whereIn('status', FormFieldMatcher::config('statuses'))
                ->when($rutN !== '', fn ($q) => $q->whereHas('fields', fn ($f) => $matcher->whereRut($f, $rutN)))
                ->when($polizaN !== '', fn ($q) => $q->whereHas('fields', fn ($f) => $matcher->wherePoliza($f, $polizaN)))
                ->latest('id')
                ->paginate(config('form_reader.ui.per_page', 15));
        } catch (Throwable $e) {
            Log::error('[FormReader] Error en búsqueda por RUT/póliza', ['error' => $e->getMessage()]);
            $this->mensajeError = 'No se pudo completar la búsqueda. Intente nuevamente.';

            return null;
        }
    }

    public function render()
    {
        $matcher = app(FormFieldMatcher::class);
        $rutN = $matcher->normalizeRut($this->rut);
        $polizaN = $matcher->normalizePoliza($this->poliza);

        $resultados = $this->resultados($matcher, $rutN, $polizaN);

        // Aviso (no bloqueante) si el RUT trae dígito verificador inválido.
        $avisoRut = null;
        if (strlen($rutN) >= 8 && ! Rut::isValid($rutN)) {
            $avisoRut = 'El dígito verificador del RUT '.Rut::format($rutN).' no es válido. Se buscó igualmente por si el formulario fue mal llenado.';
        }

        return view('livewire.form-reader.form-document-search', [
            'resultados' => $resultados,
            'matcher'    => $matcher,
            'rutN'       => $rutN,
            'polizaN'    => $polizaN,
            'avisoRut'   => $avisoRut,
        ])
            ->layout(config('form_reader.ui.layout'))
            ->title('Consulta de formularios');
    }
}
