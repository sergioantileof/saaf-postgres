<?php

namespace App\Livewire\Digitacion;

use App\Models\Cobro;
use App\Models\FormDespacho;
use App\Services\FormReader\Despachos\DespachoDocumentos;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

/**
 * Generar Despacho (/digitacion/formularios/generarDespacho).
 *
 * El usuario elige la nómina e ingresa la cantidad de documentos; se registra en form_despacho
 * con un código de barras único y se descarga el PDF. El historial permite volver a descargarlo.
 */
class DigitacionDespachoCreate extends Component
{
    use WithPagination;

    #[Url(as: 're', except: null)]
    public ?string $rutEmpresa = null;

    public ?string $nominaId = null;

    public ?string $cantidadDocumentos = null;

    protected function rules(): array
    {
        return [
            'nominaId' => ['required', 'integer'],
            'cantidadDocumentos' => ['required', 'integer', 'min:1', 'max:'.DespachoDocumentos::CANTIDAD_MAXIMA],
        ];
    }

    protected function messages(): array
    {
        return [
            'nominaId.required' => 'Seleccione la nómina.',
            'nominaId.integer' => 'Seleccione una nómina válida.',
            'cantidadDocumentos.required' => 'Ingrese la cantidad de documentos.',
            'cantidadDocumentos.integer' => 'La cantidad debe ser un número entero.',
            'cantidadDocumentos.min' => 'La cantidad debe ser mayor a 0.',
            'cantidadDocumentos.max' => 'La cantidad no puede superar '.number_format(DespachoDocumentos::CANTIDAD_MAXIMA, 0, ',', '.').'.',
        ];
    }

    /**
     * Registra el despacho y descarga su PDF.
     */
    public function crearDespacho(DespachoDocumentos $servicio): ?StreamedResponse
    {
        $this->cantidadDocumentos = $this->cantidadDocumentos !== null ? trim(str_replace('.', '', $this->cantidadDocumentos)) : null;
        $this->validate();

        try {
            // Sólo nóminas que el usuario puede ver (Cobro aplica el filtro de nóminas del usuario).
            $nomina = $this->nominas()->firstWhere('id', (int) $this->nominaId);
            if (! $nomina) {
                $this->addError('nominaId', 'La nómina no existe o no tiene acceso a ella.');

                return null;
            }

            $despacho = $servicio->crear((int) $nomina->id, (int) $nomina->empresa_id, (int) $this->cantidadDocumentos, Auth::user());
            $this->reset('cantidadDocumentos');
            $this->resetPage();

            $this->dispatch('alerta', titulo: 'Despacho N° '.$despacho->id.' generado con el código '.$despacho->codigo_barra.'.', icono: 'success');

            return $this->descargarPdf($servicio, $despacho);
        } catch (RuntimeException $e) {
            $this->dispatch('alerta', titulo: $e->getMessage(), icono: 'error');
        } catch (Throwable $e) {
            Log::error('Despacho: error inesperado al crear. '.$e->getMessage(), ['user_id' => Auth::id()]);
            $this->dispatch('alerta', titulo: 'No se pudo generar el despacho. Inténtelo nuevamente.', icono: 'error');
        }

        return null;
    }

    /**
     * Vuelve a descargar el PDF de un despacho del historial.
     */
    public function descargar(int $id, DespachoDocumentos $servicio): ?StreamedResponse
    {
        try {
            $despacho = FormDespacho::whereKey($id)
                ->whereIn('cobro_id', $this->nominas()->pluck('id'))
                ->first();

            if (! $despacho) {
                $this->dispatch('alerta', titulo: 'El despacho no existe o no tiene acceso a él.', icono: 'error');

                return null;
            }

            return $this->descargarPdf($servicio, $despacho);
        } catch (Throwable $e) {
            Log::error('Despacho: error al descargar. '.$e->getMessage(), ['form_despacho_id' => $id]);
            $this->dispatch('alerta', titulo: 'No se pudo descargar el PDF del despacho.', icono: 'error');

            return null;
        }
    }

    public function render()
    {
        $nominas = $this->nominas();

        try {
            $despachos = FormDespacho::with(['user:id,name,lastname', 'nomina:id,titulo'])
                ->whereIn('cobro_id', $nominas->pluck('id'))
                ->orderByDesc('id')
                ->paginate(10);
        } catch (Throwable $e) {
            Log::error('Despacho: error al listar el historial. '.$e->getMessage());
            $despachos = null;
        }

        return view('livewire.digitacion.digitacion-despacho-create', [
            'nominas' => $nominas,
            'despachos' => $despachos,
        ]);
    }

    /**
     * Genera el PDF antes de responder, para informar el error en pantalla si falla.
     */
    private function descargarPdf(DespachoDocumentos $servicio, FormDespacho $despacho): ?StreamedResponse
    {
        try {
            $contenido = $servicio->pdf($despacho);
        } catch (RuntimeException $e) {
            $this->dispatch('alerta', titulo: 'El despacho quedó registrado, pero '.lcfirst($e->getMessage()).' Descárguelo desde el historial.', icono: 'warning');

            return null;
        }

        return response()->streamDownload(
            function () use ($contenido) {
                echo $contenido;
            },
            $servicio->nombreArchivo($despacho),
            ['Content-Type' => 'application/pdf']
        );
    }

    /**
     * Nóminas visibles para el usuario.
     *
     * @return Collection<int, Cobro>
     */
    private function nominas(): Collection
    {
        try {
            return Cobro::query()->orderBy('titulo')->get(['id', 'titulo', 'empresa_id']);
        } catch (Throwable $e) {
            Log::error('Despacho: error al leer las nóminas. '.$e->getMessage());

            return collect();
        }
    }
}
