@php
    $call = $this->selectedCall;
    $conclusion = $call?->conclusion;
    $tz = config('callbot.dispatch.timezone');
@endphp

<div class="cb-page" @if($this->isLive) wire:poll.4s @endif>
    @include('callbot.partials.styles')

    <div class="cb-breadcrumb">
        <a href="{{ route('callbot.cases.index') }}">Llamados de cobranza</a> / Detalle
    </div>

    <div class="cb-header">
        <div>
            <h1 class="cb-title">{{ $case->debtor_name }}</h1>
            <p class="cb-subtitle">RUT {{ $case->debtor_rut }} · {{ $case->phone }}</p>
        </div>
        <span class="cb-badge {{ $case->status->badge() }}" style="font-size:13px; padding:6px 12px;">{{ $case->status->label() }}</span>
    </div>

    <div class="cb-grid-2">
        {{-- Columna izquierda: cliente e intentos --}}
        <div style="display:flex; flex-direction:column; gap:18px;">
            <div class="cb-card">
                <div class="cb-card__header"><h2 class="cb-card__title">Cliente</h2></div>
                <div class="cb-card__body">
                    <dl class="cb-dl">
                        <dt>Nombre</dt><dd>{{ $case->debtor_name }}</dd>
                        <dt>RUT</dt><dd>{{ $case->debtor_rut }}</dd>
                        <dt>Celular</dt><dd>{{ $case->phone }}</dd>
                        <dt>Monto adeudado</dt><dd>$ {{ number_format((float) $case->amount_due, 0, ',', '.') }}</dd>
                        <dt>Vencimiento</dt><dd>{{ $case->due_date?->format('d-m-Y') ?? '—' }} ({{ $case->daysOverdue() }} días)</dd>
                        <dt>Documento</dt><dd>{{ $case->document_ref ?: '—' }}</dd>
                        <dt>Guion</dt><dd>{{ $case->script?->name ?? 'Guion activo por defecto' }}</dd>
                        <dt>Intentos</dt><dd>{{ $case->attempts }} / {{ config('callbot.dispatch.max_attempts_per_case') }}</dd>
                    </dl>
                    @if ($case->debtor_id && config('callbot.debtors.show_route'))
                        <a href="{{ route(config('callbot.debtors.show_route'), $case->debtor_id) }}" class="cb-btn cb-btn--ghost cb-btn--sm" style="margin-top:12px;">
                            Ver ficha del deudor
                        </a>
                    @endif
                </div>
            </div>

            <div class="cb-card">
                <div class="cb-card__header"><h2 class="cb-card__title">Intentos de llamada</h2></div>
                <div class="cb-card__body" style="padding:8px;">
                    <ul class="cb-attempts">
                        @forelse ($this->calls as $item)
                            <li wire:key="att-{{ $item->id }}" wire:click="selectCall({{ $item->id }})"
                                class="cb-attempt {{ $item->id === $selectedCallId ? 'is-active' : '' }}">
                                <div>
                                    <div class="cb-strong">{{ $item->created_at->timezone($tz)->format('d-m-Y H:i') }}</div>
                                    <div class="cb-muted">
                                        {{ $item->mode->label() }}
                                        @if ($item->duration_seconds) · {{ gmdate('i:s', $item->duration_seconds) }} min @endif
                                    </div>
                                </div>
                                <div style="text-align:right">
                                    <span class="cb-badge {{ $item->status->badge() }}">{{ $item->status->label() }}</span>
                                    @if ($item->conclusion)
                                        <div style="margin-top:4px;"><span class="cb-badge {{ $item->conclusion->outcome->badge() }}">{{ $item->conclusion->outcome->label() }}</span></div>
                                    @endif
                                </div>
                            </li>
                        @empty
                            <li class="cb-empty">Aún no se ha llamado a este cliente.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

        {{-- Columna derecha: conclusión y transcripción --}}
        <div style="display:flex; flex-direction:column; gap:18px;">
            @if ($call)
                {{-- Conclusión --}}
                <div class="cb-card cb-conclusion">
                    <div class="cb-card__header">
                        <h2 class="cb-card__title">Conclusión del llamado</h2>
                        @if ($call->status->isFinal())
                            <button type="button" class="cb-btn cb-btn--ghost cb-btn--sm" wire:click="reanalyze"
                                    wire:confirm="¿Volver a analizar esta llamada con Claude?">Reanalizar</button>
                        @endif
                    </div>
                    <div class="cb-card__body">
                        @if ($conclusion)
                            <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
                                <span class="cb-badge {{ $conclusion->outcome->badge() }}" style="font-size:13px;">{{ $conclusion->outcome->label() }}</span>
                                @if ($conclusion->requires_human_followup)
                                    <span class="cb-badge cb-badge--warning">Requiere gestión de un ejecutivo</span>
                                @endif
                                @if ($conclusion->reviewed_at)
                                    <span class="cb-badge cb-badge--success">Revisado {{ $conclusion->reviewed_at->timezone($tz)->format('d-m-Y H:i') }}</span>
                                @endif
                            </div>

                            <p style="margin:12px 0 0; line-height:1.55;">{{ $conclusion->summary }}</p>

                            <div class="cb-kpis">
                                <div class="cb-kpi">
                                    <div class="cb-kpi__label">Monto comprometido</div>
                                    <div class="cb-kpi__value">{{ $conclusion->promised_amount ? '$ '.number_format((float) $conclusion->promised_amount, 0, ',', '.') : '—' }}</div>
                                </div>
                                <div class="cb-kpi">
                                    <div class="cb-kpi__label">Fecha comprometida</div>
                                    <div class="cb-kpi__value">{{ $conclusion->promised_date?->format('d-m-Y') ?? '—' }}</div>
                                </div>
                                <div class="cb-kpi">
                                    <div class="cb-kpi__label">Disposición</div>
                                    <div class="cb-kpi__value" style="text-transform:capitalize">{{ $conclusion->customer_sentiment ?? '—' }}</div>
                                </div>
                                <div class="cb-kpi">
                                    <div class="cb-kpi__label">Confianza IA</div>
                                    <div class="cb-kpi__value">{{ $conclusion->confidence !== null ? round($conclusion->confidence * 100).'%' : '—' }}</div>
                                </div>
                            </div>

                            @if ($conclusion->followup_reason)
                                <div class="cb-alert cb-alert--warning"><strong>Seguimiento:</strong> {{ $conclusion->followup_reason }}</div>
                            @endif

                            @if (! empty($conclusion->key_points))
                                <div class="cb-label">Puntos clave</div>
                                <ul class="cb-points">
                                    @foreach ($conclusion->key_points as $point)
                                        <li>{{ $point }}</li>
                                    @endforeach
                                </ul>
                            @endif

                            <div style="margin-top:16px;">
                                <label class="cb-label" for="cb-notes">Notas del ejecutivo</label>
                                <textarea id="cb-notes" class="cb-textarea" style="min-height:70px" wire:model="reviewerNotes"
                                          placeholder="Observaciones de la revisión manual"></textarea>
                                @error('reviewerNotes') <div class="cb-error">{{ $message }}</div> @enderror
                                <button type="button" class="cb-btn cb-btn--primary cb-btn--sm" style="margin-top:8px;" wire:click="markReviewed">
                                    Marcar como revisado
                                </button>
                            </div>
                            <div class="cb-muted" style="margin-top:10px;">Generado por {{ $conclusion->model ?? 'reglas del sistema' }} · {{ $conclusion->created_at->timezone($tz)->format('d-m-Y H:i') }}</div>
                        @elseif ($this->isLive)
                            <span class="cb-live">Llamada en curso</span>
                        @else
                            <div class="cb-alert cb-alert--info" wire:poll.5s>Generando la conclusión con Claude…</div>
                        @endif
                    </div>
                </div>

                {{-- Transcripción --}}
                <div class="cb-card">
                    <div class="cb-card__header">
                        <h2 class="cb-card__title">Transcripción</h2>
                        <div style="display:flex; gap:10px; align-items:center;">
                            @if ($this->isLive) <span class="cb-live">En vivo</span> @endif
                            <span class="cb-muted">{{ $call->script?->name }}</span>
                        </div>
                    </div>
                    <div class="cb-card__body">
                        @if ($call->recording_url)
                            <div style="margin-bottom:14px;">
                                <div class="cb-label">Grabación</div>
                                {{-- La URL de Twilio requiere autenticación si la protección de grabaciones está activa --}}
                                <audio controls preload="none" src="{{ $call->recording_url }}" style="width:100%"></audio>
                            </div>
                        @endif

                        <div class="cb-chat">
                            @forelse ($call->transcripts as $line)
                                <div wire:key="tr-{{ $line->id }}" class="cb-msg cb-msg--{{ $line->speaker->value }}">
                                    @if ($line->speaker !== \App\Enums\Speaker::System)
                                        <div class="cb-msg__meta">
                                            <strong>{{ $line->speaker === \App\Enums\Speaker::Customer ? $case->debtor_name : 'Bot' }}</strong>
                                            <span>{{ $line->spoken_at?->timezone($tz)->format('H:i:s') }}</span>
                                            @if ($line->isLowConfidence())
                                                <span class="cb-lowconf" title="Confianza de reconocimiento: {{ round($line->confidence * 100) }}%">⚠ transcripción poco precisa</span>
                                            @endif
                                        </div>
                                    @endif
                                    {{ $line->content }}
                                </div>
                            @empty
                                <div class="cb-empty">Sin transcripción para este intento.</div>
                            @endforelse
                        </div>

                        @if ($call->error_message)
                            <div class="cb-alert cb-alert--warning" style="margin-top:14px;">
                                <strong>Detalle técnico:</strong> {{ $call->error_message }} @if($call->error_code) (código {{ $call->error_code }}) @endif
                            </div>
                        @endif
                    </div>
                </div>
            @else
                <div class="cb-card"><div class="cb-empty">Selecciona un intento para ver su transcripción.</div></div>
            @endif
        </div>
    </div>
</div>
