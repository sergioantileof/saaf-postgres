<?php

namespace App\Livewire\FormReader;

use App\Models\FormImportFile;
use App\Services\FormReader\Exceptions\FormReaderException;
use App\Services\FormReader\FormImportRetryService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Throwable;

/**
 * Pantalla de importaciones batch (SFTP / S3): muestra cada archivo tomado, el estado en que
 * quedó y dónde quedó el archivo, y permite reejecutar la importación de uno o varios archivos.
 */
class FormImportsIndex extends Component
{
    use WithPagination;

    #[Url(as: 'q', except: '')]
    public string $buscar = '';

    #[Url(except: '')]
    public string $estado = '';

    #[Url(except: '')]
    public string $origen = '';

    #[Url(except: '')]
    public string $desde = '';

    #[Url(except: '')]
    public string $hasta = '';

    /** IDs marcados para reintento masivo (se mantienen al cambiar de página). */
    public array $seleccionados = [];

    /** Mensaje de resultado: ['tipo' => success|warning|danger, 'texto' => ..., 'detalle' => [...]] */
    public ?array $aviso = null;

    public function filtrar(): void
    {
        $this->validate([
            'desde'  => 'nullable|date',
            'hasta'  => 'nullable|date|after_or_equal:desde',
            'estado' => 'nullable|in:'.implode(',', array_keys(FormImportFile::labels())).',atascado',
        ], ['hasta.after_or_equal' => 'La fecha "hasta" debe ser posterior a "desde".']);

        $this->resetPage();
    }

    /** Clic en una tarjeta del resumen: filtra por ese estado ('' = todos). */
    public function filtrarEstado(string $estado): void
    {
        $this->estado = array_key_exists($estado, FormImportFile::labels()) ? $estado : '';
        $this->resetPage();
    }

    public function borrarFiltros(): void
    {
        $this->reset(['buscar', 'estado', 'origen', 'desde', 'hasta']);
        $this->resetValidation();
        $this->resetPage();
    }

    /* ---------------------------------------------------------------- */
    /* Reintentos                                                        */
    /* ---------------------------------------------------------------- */

    public function reintentar(int $id): void
    {
        try {
            $record = FormImportFile::with('batch')->findOrFail($id);
            app(FormImportRetryService::class)->retry($record, auth()->id());

            $this->seleccionados = array_values(array_diff($this->seleccionados, [$id]));
            $this->aviso = ['tipo' => 'success', 'texto' => "Se reenvió a importar el archivo {$record->relative_path}.", 'detalle' => []];
        } catch (FormReaderException $e) {
            $this->aviso = ['tipo' => 'warning', 'texto' => $e->getMessage(), 'detalle' => []];
        } catch (Throwable $e) {
            Log::error('[FormReader] Error reintentando importación', ['id' => $id, 'error' => $e->getMessage()]);
            $this->aviso = ['tipo' => 'danger', 'texto' => 'No se pudo reenviar la importación. Intente nuevamente.', 'detalle' => []];
        }
    }

    public function reintentarSeleccionados(): void
    {
        if ($this->seleccionados === []) {
            $this->aviso = ['tipo' => 'warning', 'texto' => 'Seleccione al menos un archivo.', 'detalle' => []];

            return;
        }

        $this->ejecutarMasivo($this->seleccionados);
        $this->seleccionados = [];
    }

    /** Reintenta todos los registros reintentables que cumplen los filtros actuales (hasta el máximo). */
    public function reintentarFiltrados(): void
    {
        $ids = $this->query()
            ->where(fn (Builder $q) => $this->whereReintentable($q))
            ->limit(FormImportRetryService::MAX_BULK)
            ->pluck('id')
            ->all();

        if ($ids === []) {
            $this->aviso = ['tipo' => 'warning', 'texto' => 'No hay archivos reintentables con los filtros actuales.', 'detalle' => []];

            return;
        }

        $this->ejecutarMasivo($ids);
    }

    /** Marca / desmarca todos los reintentables de la página visible. */
    public function alternarPagina(): void
    {
        // Como texto: así coinciden con los valores de los checkbox (wire:model) del navegador.
        $idsPagina = array_map('strval', $this->idsReintentablesPagina());
        $todosMarcados = array_diff($idsPagina, array_map('strval', $this->seleccionados)) === [];

        $actuales = array_map('strval', $this->seleccionados);

        $this->seleccionados = $todosMarcados
            ? array_values(array_diff($actuales, $idsPagina))
            : array_values(array_unique(array_merge($actuales, $idsPagina)));
    }

    /** IDs reintentables de la página visible, con los mismos filtros y orden del listado. */
    private function idsReintentablesPagina(): array
    {
        return $this->query()->latest('id')->paginate(25)
            ->getCollection()->filter->canRetry()->pluck('id')->values()->all();
    }

    public function limpiarSeleccion(): void
    {
        $this->seleccionados = [];
    }

    public function cerrarAviso(): void
    {
        $this->aviso = null;
    }

    private function ejecutarMasivo(array $ids): void
    {
        try {
            $r = app(FormImportRetryService::class)->retryMany($ids, auth()->id());

            $this->aviso = [
                'tipo'    => $r['omitidos'] === [] ? 'success' : 'warning',
                'texto'   => "Se reenviaron {$r['reintentados']} archivo(s) a importar."
                    .($r['omitidos'] ? ' '.count($r['omitidos']).' no se pudieron reintentar:' : ''),
                'detalle' => array_slice($r['omitidos'], 0, 20),
            ];
        } catch (Throwable $e) {
            Log::error('[FormReader] Error en reintento masivo', ['error' => $e->getMessage()]);
            $this->aviso = ['tipo' => 'danger', 'texto' => 'No se pudo completar el reintento masivo.', 'detalle' => []];
        }
    }

    /* ---------------------------------------------------------------- */
    /* Consulta                                                          */
    /* ---------------------------------------------------------------- */

    private function query(): Builder
    {
        $stale = now()->subMinutes((int) config('form_reader.batch_import.stale_after_minutes', 120));

        return FormImportFile::query()
            ->when($this->estado === 'atascado', fn ($q) => $q->where('status', FormImportFile::PENDIENTE)->where('updated_at', '<', $stale))
            ->when($this->estado !== '' && $this->estado !== 'atascado', fn ($q) => $q->where('status', $this->estado))
            ->when($this->origen !== '', fn ($q) => $q->where('source_name', $this->origen))
            ->when(trim($this->buscar) !== '', function ($q) {
                $like = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\%', '\_'], trim($this->buscar)).'%';
                // whereLike: ILIKE en Postgres, LIKE en MySQL (sin distinguir mayúsculas).
                $q->where(fn ($w) => $w->whereLike('relative_path', $like, caseSensitive: false)
                    ->orWhereLike('message', $like, caseSensitive: false));
            })
            ->when($this->desde !== '' && strtotime($this->desde), fn ($q) => $q->whereDate('created_at', '>=', $this->desde))
            ->when($this->hasta !== '' && strtotime($this->hasta), fn ($q) => $q->whereDate('created_at', '<=', $this->hasta));
    }

    /** Condición SQL equivalente a FormImportFile::canRetry(). */
    private function whereReintentable(Builder $q): void
    {
        $stale = now()->subMinutes((int) config('form_reader.batch_import.stale_after_minutes', 120));

        $q->whereIn('status', FormImportFile::REINTENTABLES)
          ->orWhere(fn ($w) => $w->where('status', FormImportFile::PENDIENTE)->where('updated_at', '<', $stale));
    }

    public function render()
    {
        $importaciones = $this->query()
            ->with(['batch:id,uuid,name', 'document:id,uuid,status'])
            ->latest('id')
            ->paginate(25);

        $resumen = FormImportFile::query()->toBase()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $origenes = FormImportFile::query()->distinct()->orderBy('source_name')->pluck('source_name');

        // IDs reintentables de la página visible (para "seleccionar página").
        $idsPagina = $importaciones->getCollection()->filter->canRetry()->pluck('id')->values()->all();

        return view('livewire.form-reader.form-imports-index', [
            'importaciones' => $importaciones,
            'resumen'       => $resumen,
            'origenes'      => $origenes,
            'estados'       => FormImportFile::labels() + ['atascado' => 'Atascado (pendiente sin avance)'],
            'idsPagina'     => $idsPagina,
            'hayPendientes' => ($resumen[FormImportFile::PENDIENTE] ?? 0) > 0,
            'maxMasivo'     => FormImportRetryService::MAX_BULK,
        ])
            ->layout(config('form_reader.ui.layout'))
            ->title('Importaciones de formularios');
    }
}
