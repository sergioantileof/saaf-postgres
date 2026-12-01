{{-- Consulta de documentos por RUT y/o póliza (sólo lectura) --}}
<div>
    @assets
        <link rel="stylesheet" href="{{ asset('vendor/form-reader/form-reader.css') }}?v={{ @filemtime(public_path('vendor/form-reader/form-reader.css')) }}">
    @endassets

    @include('livewire.form-reader.partials.page-title', ['titulo' => 'Consulta de formularios', 'migas' => ['Consulta']])

    <div class="fr-card">
        <div class="fr-card-header">
            <h5 class="fr-card-title">Buscar documentos</h5>
            <span class="fr-sub">Busque por RUT, por póliza o por ambos. Puede escribir el RUT con o sin puntos, guion y dígito verificador.</span>
        </div>

        <div class="fr-card-body">
            <form wire:submit="buscar" class="fr-filters">
                <div>
                    <label class="fr-label" for="fr-rut">RUT</label>
                    <input id="fr-rut" type="text" wire:model="rutInput" class="fr-input" placeholder="Ej: 15.482.317-K" maxlength="15" autocomplete="off">
                    @error('rutInput') <div class="fr-invalid">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label class="fr-label" for="fr-poliza">Póliza</label>
                    <input id="fr-poliza" type="text" wire:model="polizaInput" class="fr-input" placeholder="Ej: POL-2026-00871" maxlength="50" autocomplete="off">
                    @error('polizaInput') <div class="fr-invalid">{{ $message }}</div> @enderror
                </div>
                <div class="fr-filters-actions">
                    <button type="submit" class="fr-btn fr-btn-soft-primary" wire:loading.attr="disabled" wire:target="buscar">
                        <span wire:loading wire:target="buscar" class="fr-spinner"></span> Buscar
                    </button>
                    <button type="button" class="fr-btn fr-btn-soft-info" wire:click="limpiar">Borrar Filtros</button>
                </div>
            </form>
        </div>
    </div>

    @if ($mensajeError)
        <div class="fr-alert fr-alert-danger">{{ $mensajeError }}</div>
    @endif
    @if ($avisoRut)
        <div class="fr-alert fr-alert-warning">⚠ {{ $avisoRut }}</div>
    @endif

    @if ($resultados !== null)
        <div class="fr-card">
            <div class="fr-card-header">
                <h5 class="fr-card-title">Resultados ({{ number_format($resultados->total(), 0, ',', '.') }})</h5>
                <span class="fr-sub">
                    @if ($rut) RUT: <strong>{{ $rut }}</strong> @endif
                    @if ($rut && $poliza) · @endif
                    @if ($poliza) Póliza: <strong>{{ $poliza }}</strong> @endif
                </span>
            </div>
            <div class="fr-card-body">
                <div class="fr-table-wrap">
                    <table class="fr-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Archivo</th>
                                <th>Formulario</th>
                                <th>RUT</th>
                                <th>Póliza</th>
                                <th class="text-center">Págs.</th>
                                <th>Estado</th>
                                <th>Fecha carga</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($resultados as $doc)
                                @php
                                    // Valores de RUT y póliza encontrados en el documento (sin repetir).
                                    $ruts = $doc->fields->where('key_type', \App\Services\FormReader\FormFieldMatcher::TYPE_RUT)->pluck('value')->filter()->unique()->take(3);
                                    $polizas = $doc->fields->where('key_type', \App\Services\FormReader\FormFieldMatcher::TYPE_POLIZA)->pluck('value')->filter()->unique()->take(3);
                                @endphp
                                <tr wire:key="res-{{ $doc->id }}">
                                    <td>{{ $doc->id }}</td>
                                    <td>
                                        <span class="fr-file-name" title="{{ $doc->original_name }}">{{ $doc->original_name }}</span>
                                        <span class="fr-sub">{{ strtoupper($doc->extension) }} · {{ $doc->batch?->name ?: 'Sin lote' }}</span>
                                    </td>
                                    <td>{{ $doc->form_title ?: '—' }}</td>
                                    <td>
                                        @forelse ($ruts as $valor)
                                            <div @class(['fr-match' => $rutN !== '' && str_starts_with(\App\Support\FormReader\Rut::normalize($valor), $rutN)])>{{ $valor }}</div>
                                        @empty
                                            —
                                        @endforelse
                                    </td>
                                    <td>
                                        @forelse ($polizas as $valor)
                                            <div @class(['fr-match' => $polizaN !== '' && str_contains($matcher->normalizePoliza($valor), $polizaN)])>{{ $valor }}</div>
                                        @empty
                                            —
                                        @endforelse
                                    </td>
                                    <td class="text-center">{{ $doc->page_count }}</td>
                                    <td><span class="{{ $doc->status->badgeClass() }}">{{ $doc->status->label() }}</span></td>
                                    <td>{{ $doc->created_at->format('d-m-Y H:i') }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('form-reader.view', array_filter(['document' => $doc, 'rut' => $rut, 'poliza' => $poliza])) }}" class="fr-btn fr-btn-sm fr-btn-soft-primary">Ver documento →</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="fr-empty">
                                        No se encontraron documentos con esos datos.
                                        <div class="fr-sub mt-1">Revise el RUT o la póliza, o pruebe buscando con uno solo de los dos.</div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">{{ $resultados->links() }}</div>
            </div>
        </div>
    @else
        <div class="fr-card">
            <div class="fr-card-body fr-empty">
                Ingrese un RUT o una póliza y presione <strong>Buscar</strong>.
            </div>
        </div>
    @endif
</div>
