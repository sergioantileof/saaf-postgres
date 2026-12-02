<?php

namespace App\Livewire\Callbot\Cases;

use App\Enums\CallStatus;
use App\Jobs\Callbot\ConcludeCallJob;
use App\Models\Call;
use App\Models\CallCase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Throwable;
use Livewire\Attributes\Locked;

/**
 * Detalle del caso: datos del cliente, intentos de llamada, transcripción y conclusión.
 */
#[Layout('layouts.app')]
#[Title('Detalle del llamado')]
class CaseShow extends Component
{
    public CallCase $case;

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public ?int $selectedCallId = null;

    public string $reviewerNotes = '';

    public function mount(CallCase $case): void
    {
        $this->case = $case;
        // Por defecto se muestra el intento más reciente
        $this->selectedCallId = $case->calls()->value('id');
        $this->reviewerNotes = (string) $this->selectedCall?->conclusion?->reviewer_notes;
    }

    #[Computed]
    public function calls()
    {
        return $this->case->calls()->with('conclusion:id,call_id,outcome')->get();
    }

    #[Computed]
    public function selectedCall(): ?Call
    {
        if (! $this->selectedCallId) {
            return null;
        }

        return Call::with(['transcripts', 'conclusion', 'script:id,name'])
            ->where('call_case_id', $this->case->id)
            ->find($this->selectedCallId);
    }

    /** true mientras haya una llamada viva: la vista se refresca sola (wire:poll) */
    #[Computed]
    public function isLive(): bool
    {
        return $this->selectedCall && in_array($this->selectedCall->status->value, CallStatus::active(), true);
    }

    public function selectCall(int $callId): void
    {
        $this->selectedCallId = $callId;
        unset($this->selectedCall);
        $this->reviewerNotes = (string) $this->selectedCall?->conclusion?->reviewer_notes;
    }

    /** Marca la conclusión como revisada por un ejecutivo */
    public function markReviewed(): void
    {
        $this->validate(['reviewerNotes' => 'nullable|string|max:2000']);

        try {
            $conclusion = $this->selectedCall?->conclusion;

            if (! $conclusion) {
                $this->dispatch('cb-toast', type: 'warning', message: 'Esta llamada aún no tiene conclusión.');

                return;
            }

            $conclusion->update([
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
                'reviewer_notes' => $this->reviewerNotes ?: null,
            ]);

            unset($this->selectedCall);
            $this->dispatch('cb-toast', type: 'success', message: 'Revisión registrada.');
        } catch (Throwable $e) {
            Log::error('[Callbot] Error registrando revisión', ['error' => $e->getMessage()]);
            $this->dispatch('cb-toast', type: 'error', message: 'No fue posible guardar la revisión.');
        }
    }

    /** Vuelve a generar la conclusión con Claude */
    public function reanalyze(): void
    {
        try {
            $call = $this->selectedCall;

            if (! $call || ! $call->status->isFinal()) {
                $this->dispatch('cb-toast', type: 'warning', message: 'Solo se pueden analizar llamadas finalizadas.');

                return;
            }

            $call->forceFill(['concluded' => false])->save();
            ConcludeCallJob::dispatch($call->id);

            $this->dispatch('cb-toast', type: 'success', message: 'Se solicitó un nuevo análisis. Actualiza en unos segundos.');
        } catch (Throwable $e) {
            Log::error('[Callbot] Error solicitando reanálisis', ['error' => $e->getMessage()]);
            $this->dispatch('cb-toast', type: 'error', message: 'No fue posible solicitar el análisis.');
        }
    }

    public function render()
    {
        $this->case->refresh();

        return view('livewire.callbot.cases.case-show')->layout(config('callbot.ui.layout'));
    }
}
