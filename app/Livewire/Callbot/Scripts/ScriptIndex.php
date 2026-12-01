<?php

namespace App\Livewire\Callbot\Scripts;

use App\Models\CallScript;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Throwable;

/**
 * Mantenedor de guiones: listado.
 */
#[Layout('layouts.app')]
#[Title('Guiones de llamado')]
class ScriptIndex extends Component
{
    use WithPagination;

    #[Url(as: 'q')]
    public string $search = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function toggleActive(int $id): void
    {
        try {
            $script = CallScript::findOrFail($id);
            $script->update(['is_active' => ! $script->is_active, 'updated_by' => auth()->id()]);
            $this->dispatch('cb-toast', type: 'success', message: 'Guion '.($script->is_active ? 'activado' : 'desactivado').'.');
        } catch (Throwable $e) {
            Log::error('[Callbot] Error cambiando estado de guion', ['error' => $e->getMessage()]);
            $this->dispatch('cb-toast', type: 'error', message: 'No fue posible actualizar el guion.');
        }
    }

    public function delete(int $id): void
    {
        try {
            $script = CallScript::withCount(['cases' => fn ($q) => $q->whereIn('status', ['pending', 'queued', 'in_progress', 'retry'])])
                ->findOrFail($id);

            if ($script->cases_count > 0) {
                $this->dispatch('cb-toast', type: 'warning', message: "El guion tiene {$script->cases_count} casos abiertos; desactívalo en vez de eliminarlo.");

                return;
            }

            $script->delete(); // Soft delete: el historial de llamadas conserva la referencia
            $this->dispatch('cb-toast', type: 'success', message: 'Guion eliminado.');
        } catch (Throwable $e) {
            Log::error('[Callbot] Error eliminando guion', ['error' => $e->getMessage()]);
            $this->dispatch('cb-toast', type: 'error', message: 'No fue posible eliminar el guion.');
        }
    }

    public function render()
    {
        $scripts = CallScript::query()
            ->withCount('cases')
            ->when($this->search, function ($q) {
                $term = '%'.mb_strtolower(trim($this->search)).'%';
                $q->where(fn ($w) => $w->whereRaw('LOWER(name) LIKE ?', [$term])->orWhereRaw('LOWER(code) LIKE ?', [$term]));
            })
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->paginate(config('callbot.ui.per_page'));

        return view('livewire.callbot.scripts.script-index', compact('scripts'))->layout(config('callbot.ui.layout'));
    }
}
