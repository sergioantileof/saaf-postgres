{{-- Consulta de un documento: imágenes + datos transcritos. SÓLO LECTURA (sin edición). --}}
<div>
    @assets
        <link rel="stylesheet" href="{{ asset('vendor/form-reader/form-reader.css') }}?v={{ @filemtime(public_path('vendor/form-reader/form-reader.css')) }}">
    @endassets

    @include('livewire.form-reader.partials.page-title', ['titulo' => 'Consulta de formularios', 'migas' => ['Consulta', 'Documento']])

    {{-- Cabecera --}}
    <div class="fr-card">
        <div class="fr-card-header">
            <div>
                <h5 class="fr-card-title">{{ $document->form_title ?: 'Documento' }}</h5>
                <div class="fr-sub mt-1" style="padding-left:.8rem">
                    {{ $document->original_name }}
                    · {{ strtoupper($document->extension) }} · {{ $document->page_count }} página(s)
                    · Cargado {{ $document->created_at->format('d-m-Y H:i') }}
                    @if ($document->reviewed_at) · Revisado por {{ $document->reviewer?->name ?? '—' }} el {{ $document->reviewed_at->format('d-m-Y H:i') }} @endif
                </div>
            </div>
            <div class="d-flex gap-2 flex-wrap align-items-center">
                <span class="fr-badge fr-badge-secondary" title="Esta vista no permite modificar datos">🔒 Sólo lectura</span>
                <span class="{{ $document->status->badgeClass() }}">{{ $document->status->label() }}</span>
                <a href="{{ $volverUrl }}" class="fr-btn fr-btn-sm fr-btn-soft-primary">← Volver a resultados</a>
            </div>
        </div>
    </div>

    @if ($document->status->hasData())
        <div class="fr-card"><div class="fr-card-body">
            @include('livewire.form-reader.partials.revisiones', ['bloqueado' => $document->estaBloqueado(), 'soloLectura' => true])
        </div></div>
    @endif

    @if ($document->status !== \App\Enums\FormDocumentStatus::Revisado && $document->low_confidence_count > 0)
        <div class="fr-alert fr-alert-warning">
            ⚠ Este documento aún no ha sido revisado y tiene {{ $document->low_confidence_count }} campo(s) con lectura poco precisa. Compare con la imagen antes de usar esos datos.
        </div>
    @endif

    <div class="fr-split">
        {{-- ================= VISOR ================= --}}
        @include('livewire.form-reader.partials.visor', [
            'paginas' => $paginas,
            'pagina'  => 1,
            'sync'    => false,
        ])

        {{-- ================= DATOS (SÓLO LECTURA) ================= --}}
        <div class="fr-card">
            <div class="fr-card-header">
                <h5 class="fr-card-title">Datos transcritos ({{ $totalCampos }})</h5>
                @if ($hayCriterios)
                    <label class="d-flex align-items-center gap-1" style="font-size:.78rem;color:var(--fr-muted);cursor:pointer">
                        <input type="checkbox" wire:model.live="soloCoincidencias"> Sólo coincidencias de la búsqueda
                    </label>
                @endif
            </div>

            <div class="fr-card-body">
                <div class="fr-fields">
                    @forelse ($campos as $pagina => $grupo)
                        <div class="fr-page-group">
                            <button type="button" class="fr-page-group-title" data-fr-page="{{ $pagina }}">
                                Página {{ $pagina }} <span>Ver imagen ›</span>
                            </button>

                            @foreach ($grupo as $campo)
                                @php
                                    $pct = $campo['confidence'] !== null ? (int) round($campo['confidence'] * 100) : null;
                                    $clase = $campo['match'] ? 'is-match' : ($campo['edited'] ? 'is-edited' : ($campo['level'] !== 'ok' ? 'is-'.$campo['level'] : ''));
                                @endphp
                                <div class="fr-field fr-field-ro {{ $clase }}"
                                     data-fr-page="{{ $campo['page'] }}"
                                     x-data="frCopiar">
                                    <div class="fr-field-head">
                                        <span class="fr-field-key" style="cursor:default">{{ $campo['key'] }}</span>
                                        @if ($campo['match']) <span class="fr-badge fr-badge-primary">Coincide</span> @endif
                                        @if ($pct !== null && ! $campo['edited']) <span class="fr-conf" title="Confianza de la lectura">{{ $pct }}%</span> @endif
                                        @if ($campo['edited']) <span class="fr-conf" style="color:var(--fr-primary)" title="Valor corregido por un usuario">✎ corregido</span> @endif
                                        <button type="button" class="fr-icon-btn" title="Copiar valor"
                                                x-on:click="copiar"
                                                data-valor="{{ $campo['value'] }}">
                                            <span x-show="noCopiado">⧉</span><span x-show="copiado" class="fr-text-success" x-cloak>✓</span>
                                        </button>
                                    </div>

                                    <div class="fr-ro-value">{{ $campo['value'] !== '' ? $campo['value'] : '—' }}</div>
                                    @include('livewire.form-reader.partials.catalogo-chip', ['campo' => $campo])

                                    @if (! $campo['edited'] && $campo['level'] === 'danger')
                                        <div class="fr-field-msg is-danger">⛔ <span><strong>Lectura poco precisa{{ $campo['legible'] ? '' : ' (ilegible)' }}.</strong>@if ($campo['notes']) {{ $campo['notes'] }} @endif</span></div>
                                    @elseif (! $campo['edited'] && $campo['level'] === 'warning')
                                        <div class="fr-field-msg is-warning">⚠ <span><strong>Lectura con dudas.</strong>@if ($campo['notes']) {{ $campo['notes'] }} @endif</span></div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @empty
                        <div class="fr-empty">
                            {{ $soloCoincidencias ? 'Ningún campo coincide con la búsqueda.' : 'Este documento no tiene campos transcritos.' }}
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
