<div class="cb-page">
    @include('callbot.partials.styles')

    <div class="cb-header">
        <div>
            <h1 class="cb-title">Llamados de cobranza</h1>
            <p class="cb-subtitle">Casos a gestionar por el bot telefónico y resultado de cada llamado</p>
        </div>
        <div style="display:flex; gap:8px;">
            <a href="{{ route('callbot.scripts.index') }}" class="cb-btn cb-btn--ghost">Guiones</a>
        </div>
    </div>

    @if (session('cb-success'))
        <div class="cb-alert cb-alert--success">{{ session('cb-success') }}</div>
    @endif

    @if ($this->windowReason)
        <div class="cb-alert cb-alert--warning">
            <strong>Llamados en pausa:</strong> {{ $this->windowReason }} Los casos se llamarán en el próximo horario permitido.
        </div>
    @endif

    {{-- Indicadores --}}
    <div class="cb-stats" wire:poll.30s>
        <div class="cb-card cb-stat">
            <div class="cb-stat__label">Pendientes</div>
            <div class="cb-stat__value">{{ number_format($this->stats['pending'], 0, ',', '.') }}</div>
        </div>
        <div class="cb-card cb-stat" style="border-left-color: var(--cb-danger)">
            <div class="cb-stat__label">En llamada ahora</div>
            <div class="cb-stat__value">{{ $this->stats['active'] }}</div>
        </div>
        <div class="cb-card cb-stat" style="border-left-color: var(--cb-info)">
            <div class="cb-stat__label">Llamados hoy</div>
            <div class="cb-stat__value">{{ number_format($this->stats['today'], 0, ',', '.') }}</div>
        </div>
        <div class="cb-card cb-stat" style="border-left-color: var(--cb-success)">
            <div class="cb-stat__label">Promesas de pago (7 días)</div>
            <div class="cb-stat__value">{{ number_format($this->stats['promises'], 0, ',', '.') }}</div>
        </div>
    </div>

    {{-- Filtros --}}
    <div class="cb-card" style="margin-bottom: 18px;">
        <div class="cb-card__body">
            <div class="cb-filters">
                <div>
                    <label class="cb-label" for="cb-search">Buscar</label>
                    <input id="cb-search" type="search" class="cb-input" placeholder="Nombre, RUT, teléfono o documento"
                           wire:model.live.debounce.400ms="search">
                </div>
                <div>
                    <label class="cb-label" for="cb-status">Estado</label>
                    <select id="cb-status" class="cb-select" wire:model.live="status">
                        <option value="">Todos</option>
                        @foreach ($statusOptions as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="cb-label" for="cb-outcome">Resultado</label>
                    <select id="cb-outcome" class="cb-select" wire:model.live="outcome">
                        <option value="">Todos</option>
                        @foreach ($outcomeOptions as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="cb-label" for="cb-from">Último llamado desde</label>
                    <input id="cb-from" type="date" class="cb-input" wire:model.live="dateFrom">
                </div>
                <div>
                    <label class="cb-label" for="cb-to">Hasta</label>
                    <input id="cb-to" type="date" class="cb-input" wire:model.live="dateTo">
                </div>
                <div>
                    <button type="button" class="cb-btn cb-btn--ghost" wire:click="clearFilters">Limpiar</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Listado --}}
    <div class="cb-card">
        <div class="cb-table-wrap">
            <table class="cb-table">
                <thead>
                    <tr>
                        <th>Cliente</th>
                        <th class="cb-num">Monto</th>
                        <th>Vencimiento</th>
                        <th>Estado</th>
                        <th>Intentos</th>
                        <th>Último resultado</th>
                        <th>Próximo intento</th>
                        <th style="text-align:right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($cases as $case)
                        <tr wire:key="case-{{ $case->id }}">
                            <td>
                                <div class="cb-strong">{{ $case->debtor_name }}</div>
                                <div class="cb-muted">{{ $case->debtor_rut }} @if($case->document_ref) · {{ $case->document_ref }} @endif</div>
                                <div class="cb-muted">{{ $case->phone }}</div>
                            </td>
                            <td class="cb-num">$ {{ number_format((float) $case->amount_due, 0, ',', '.') }}</td>
                            <td>
                                {{ $case->due_date?->format('d-m-Y') ?? '—' }}
                                @if ($case->due_date)
                                    <div class="cb-muted">{{ $case->daysOverdue() }} días mora</div>
                                @endif
                            </td>
                            <td>
                                <span class="cb-badge {{ $case->status->badge() }}">{{ $case->status->label() }}</span>
                                @if ($case->legal_hold)
                                    <div class="cb-muted">Cobranza judicial</div>
                                @endif
                            </td>
                            <td>{{ $case->attempts }} / {{ config('callbot.dispatch.max_attempts_per_case') }}</td>
                            <td>
                                @if ($case->latestConclusion)
                                    <span class="cb-badge {{ $case->latestConclusion->outcome->badge() }}">{{ $case->latestConclusion->outcome->label() }}</span>
                                    @if ($case->latestConclusion->requires_human_followup)
                                        <div class="cb-muted" style="color: var(--cb-warning)">Requiere ejecutivo</div>
                                    @endif
                                @else
                                    <span class="cb-muted">Sin llamados</span>
                                @endif
                            </td>
                            <td>
                                @if ($case->next_attempt_at)
                                    {{ $case->next_attempt_at->timezone(config('callbot.dispatch.timezone'))->format('d-m-Y H:i') }}
                                @else
                                    <span class="cb-muted">—</span>
                                @endif
                            </td>
                            <td style="text-align:right">
                                <div style="display:inline-flex; gap:6px;">
                                    <a href="{{ route('callbot.cases.show', $case) }}" class="cb-btn cb-btn--primary cb-btn--sm">
                                        Ver detalle
                                    </a>
                                    @if (in_array($case->status->value, \App\Enums\CallCaseStatus::dialable(), true))
                                        <button type="button" class="cb-btn cb-btn--ghost cb-btn--sm"
                                                wire:click="callNow('{{ $case->uuid }}')"
                                                wire:confirm="¿Llamar ahora a {{ $case->debtor_name }}?"
                                                wire:loading.attr="disabled" wire:target="callNow('{{ $case->uuid }}')">
                                            Llamar ahora
                                        </button>
                                    @endif
                                    @if (! in_array($case->status->value, ['in_progress', 'queued'], true))
                                        <button type="button" class="cb-btn cb-btn--ghost cb-btn--sm" wire:click="toggleSuspend('{{ $case->uuid }}')">
                                            {{ $case->status === \App\Enums\CallCaseStatus::Suspended ? 'Reactivar' : 'Suspender' }}
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="cb-empty">
                                No hay casos con los filtros seleccionados.<br>
                                <span class="cb-muted">Puedes generar casos con <code>php artisan callbot:import-cases</code></span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="cb-pagination">{{ $cases->links() }}</div>
    </div>
</div>
