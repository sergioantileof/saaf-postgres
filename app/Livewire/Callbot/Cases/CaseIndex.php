<?php

namespace App\Livewire\Callbot\Cases;

use App\Enums\CallCaseStatus;
use App\Enums\CallOutcome;
use App\Enums\CallStatus;
use App\Jobs\Callbot\PlaceCallJob;
use App\Models\Call;
use App\Models\CallCase;
use App\Services\Callbot\ComplianceService;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Throwable;

/**
 * Listado de casos a gestionar mediante llamado telefónico.
 */
#[Layout('layouts.app')]
#[Title('Llamados de cobranza')]
class CaseIndex extends Component
{
    use WithPagination;

    #[Url(as: 'q')]
    public string $search = '';

    #[Url]
    public string $status = '';

    #[Url]
    public string $outcome = '';

    #[Url]
    public string $dateFrom = '';

    #[Url]
    public string $dateTo = '';

    /** Reinicia la paginación al cambiar cualquier filtro */
    public function updated($property): void
    {
        if (in_array($property, ['search', 'status', 'outcome', 'dateFrom', 'dateTo'], true)) {
            $this->resetPage();
        }
    }

    public function clearFilters(): void
    {
        $this->reset(['search', 'status', 'outcome', 'dateFrom', 'dateTo']);
        $this->resetPage();
    }

    /** Indicadores de la cabecera */
    #[Computed]
    public function stats(): array
    {
        try {
            return [
                'pending' => CallCase::whereIn('status', CallCaseStatus::dialable())->count(),
                'active' => Call::whereIn('status', CallStatus::active())->count(),
                'today' => Call::whereDate('created_at', today())->count(),
                'promises' => CallCase::where('last_outcome', CallOutcome::PaymentPromise->value)
                    ->whereDate('updated_at', '>=', today()->subDays(7))->count(),
            ];
        } catch (Throwable $e) {
            Log::error('[Callbot] Error calculando indicadores', ['error' => $e->getMessage()]);

            return ['pending' => 0, 'active' => 0, 'today' => 0, 'promises' => 0];
        }
    }

    /** Estado del horario legal para mostrar en pantalla */
    #[Computed]
    public function windowReason(): ?string
    {
        return app(ComplianceService::class)->windowBlockReason();
    }

    /** Encola un llamado inmediato (respeta las mismas reglas del despachador) */
    public function callNow(string $uuid): void
    {
        try {
            $case = CallCase::where('uuid', $uuid)->firstOrFail();
            $compliance = app(ComplianceService::class);

            if ($reason = $compliance->windowBlockReason()) {
                $this->dispatch('cb-toast', type: 'warning', message: $reason);

                return;
            }

            $check = $compliance->caseCheck($case);
            if ($check['reason']) {
                $this->dispatch('cb-toast', type: 'warning', message: $check['reason']);

                return;
            }

            $reserved = CallCase::whereKey($case->id)
                ->whereIn('status', CallCaseStatus::dialable())
                ->update(['status' => CallCaseStatus::Queued->value, 'updated_at' => now()]);

            if ($reserved !== 1) {
                $this->dispatch('cb-toast', type: 'warning', message: 'El caso no está disponible para llamar (estado: '.$case->status->label().').');

                return;
            }

            PlaceCallJob::dispatch($case->id);
            $this->dispatch('cb-toast', type: 'success', message: "Llamado a {$case->debtor_name} encolado.");
        } catch (Throwable $e) {
            Log::error('[Callbot] Error al encolar llamado manual', ['case' => $uuid, 'error' => $e->getMessage()]);
            $this->dispatch('cb-toast', type: 'error', message: 'No fue posible encolar el llamado.');
        }
    }

    /** Suspende o reactiva un caso */
    public function toggleSuspend(string $uuid): void
    {
        try {
            $case = CallCase::where('uuid', $uuid)->firstOrFail();

            $case->update([
                'status' => $case->status === CallCaseStatus::Suspended ? CallCaseStatus::Pending : CallCaseStatus::Suspended,
                'next_attempt_at' => null,
            ]);

            $this->dispatch('cb-toast', type: 'success', message: 'Caso actualizado.');
        } catch (Throwable $e) {
            Log::error('[Callbot] Error suspendiendo caso', ['case' => $uuid, 'error' => $e->getMessage()]);
            $this->dispatch('cb-toast', type: 'error', message: 'No fue posible actualizar el caso.');
        }
    }

    public function render()
    {
        $cases = CallCase::query()
            ->with(['latestCall', 'latestConclusion', 'script:id,name'])
            ->when($this->search, function ($q) {
                $term = '%'.mb_strtolower(trim($this->search)).'%';
                // LOWER() funciona igual en PostgreSQL y MySQL
                $q->where(fn ($w) => $w
                    ->whereRaw('LOWER(debtor_name) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(debtor_rut) LIKE ?', [$term])
                    ->orWhere('phone', 'like', $term)
                    ->orWhereRaw('LOWER(document_ref) LIKE ?', [$term]));
            })
            ->when($this->status, fn ($q) => $q->where('status', $this->status))
            ->when($this->outcome, fn ($q) => $q->where('last_outcome', $this->outcome))
            ->when($this->dateFrom, fn ($q) => $q->whereDate('last_attempt_at', '>=', $this->dateFrom))
            ->when($this->dateTo, fn ($q) => $q->whereDate('last_attempt_at', '<=', $this->dateTo))
            ->orderByRaw("CASE WHEN status = 'in_progress' THEN 0 WHEN status = 'queued' THEN 1 ELSE 2 END")
            ->orderByDesc('priority')
            ->orderByDesc('updated_at')
            ->paginate(config('callbot.ui.per_page'));

        return view('livewire.callbot.cases.case-index', [
            'cases' => $cases,
            'statusOptions' => CallCaseStatus::options(),
            'outcomeOptions' => CallOutcome::options(),
        ])->layout(config('callbot.ui.layout'));
    }
}
