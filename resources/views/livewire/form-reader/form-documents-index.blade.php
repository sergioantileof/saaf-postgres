{{-- Listado de documentos leídos --}}
<div @if ($hayEnProceso) wire:poll.10s @endif>
    @assets
        <link rel="stylesheet" href="{{ asset('vendor/form-reader/form-reader.css') }}?v={{ @filemtime(public_path('vendor/form-reader/form-reader.css')) }}">
    @endassets

    @include('livewire.form-reader.partials.page-title', ['titulo' => 'Lectura de formularios', 'migas' => ['Listado']])

    @if (session('fr-success'))
        <div class="fr-alert fr-alert-success">✓ {{ session('fr-success') }}</div>
    @endif
    @if ($mensajeError)
        <div class="fr-alert fr-alert-danger">{{ $mensajeError }}</div>
    @endif

    {{-- Resumen por estado --}}
    <div class="fr-stats">
        @php
            $tarjetas = [
                ['Total', $resumen->sum(), 'primary', '∑'],
                ['En proceso', ($resumen['pendiente'] ?? 0) + ($resumen['procesando'] ?? 0), 'info', '⟳'],
                ['Requiere revisión', $resumen['requiere_revision'] ?? 0, 'warning', '!'],
                ['En revisión', $resumen['en_revision'] ?? 0, 'info', '↻'],
                ['Revisados', $resumen['revisado'] ?? 0, 'success', '✓'],
                ['Con error', $resumen['error'] ?? 0, 'danger', '×'],
            ];
        @endphp
        @foreach ($tarjetas as [$label, $valor, $color, $icono])
            <div class="fr-stat">
                <div class="fr-stat-icon fr-badge-{{ $color }}">{{ $icono }}</div>
                <div>
                    <div class="fr-stat-value">{{ number_format($valor, 0, ',', '.') }}</div>
                    <div class="fr-stat-label">{{ $label }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="fr-card">
        <div class="fr-card-header">
            <h5 class="fr-card-title">Documentos leídos</h5>
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('form-reader.imports') }}" class="fr-btn fr-btn-soft-info">Importaciones SFTP/S3</a>
                <a href="{{ route('form-reader.upload') }}" class="fr-btn fr-btn-soft-success">＋ Cargar formularios</a>
            </div>
        </div>

        <div class="fr-card-body">
            {{-- Filtros --}}
            <form wire:submit="filtrar" class="fr-filters mb-4">
                <div>
                    <input type="text" wire:model="buscar" class="fr-input" placeholder="Buscar archivo, RUT, nombre…">
                </div>
                <div>
                    <select wire:model="estado" class="fr-select">
                        <option value="">Elegir estado…</option>
                        @foreach ($estados as $valor => $label)
                            <option value="{{ $valor }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('estado') <div class="fr-invalid">{{ $message }}</div> @enderror
                </div>
                <div>
                    <input type="date" wire:model="desde" class="fr-input" title="Desde">
                    @error('desde') <div class="fr-invalid">{{ $message }}</div> @enderror
                </div>
                <div>
                    <input type="date" wire:model="hasta" class="fr-input" title="Hasta">
                    @error('hasta') <div class="fr-invalid">{{ $message }}</div> @enderror
                </div>
                <div class="fr-filters-actions">
                    <label class="d-flex align-items-center gap-1 me-2" style="font-size:.8rem;color:var(--fr-muted);cursor:pointer">
                        <input type="checkbox" wire:model="soloAlertas"> Sólo con alertas
                    </label>
                    <button type="submit" class="fr-btn fr-btn-soft-primary">Filtrar</button>
                    <button type="button" wire:click="borrarFiltros" class="fr-btn fr-btn-soft-info">Borrar Filtros</button>
                </div>
            </form>

            {{-- Tabla --}}
            <div class="fr-table-wrap">
                <table class="fr-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Archivo</th>
                            <th>Formulario</th>
                            <th>Lote</th>
                            <th class="text-center">Págs.</th>
                            <th class="text-center">Campos</th>
                            <th class="text-center">Alertas</th>
                            <th>Estado</th>
                            <th>Fecha carga</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($documentos as $doc)
                            <tr wire:key="doc-{{ $doc->id }}">
                                <td>{{ $doc->id }}</td>
                                <td>
                                    <span class="fr-file-name" title="{{ $doc->relative_path ?: $doc->original_name }}">{{ $doc->original_name }}</span>
                                    <span class="fr-sub">{{ strtoupper($doc->extension) }} · {{ $doc->sizeForHumans() }}</span>
                                </td>
                                <td>{{ $doc->form_title ?: '—' }}</td>
                                <td><span class="fr-sub">{{ $doc->batch?->name ?: \Illuminate\Support\Str::limit($doc->batch?->uuid, 8, '') }}</span></td>
                                <td class="text-center">{{ $doc->page_count ?: '—' }}</td>
                                <td class="text-center">{{ $doc->fields_count }}</td>
                                <td class="text-center">
                                    @if ($doc->low_confidence_count > 0)
                                        <span class="fr-badge fr-badge-warning" title="Campos con lectura poco precisa">⚠ {{ $doc->low_confidence_count }}</span>
                                    @elseif ($doc->status->hasData())
                                        <span class="fr-badge fr-badge-success">0</span>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>
                                    <span class="{{ $doc->status->badgeClass() }}">
                                        @if ($doc->status->isInProgress()) <span class="fr-spinner" style="width:.6rem;height:.6rem;border-width:1.5px"></span> @endif
                                        {{ $doc->status->label() }}
                                    </span>
                                    @if ($doc->status === \App\Enums\FormDocumentStatus::EnRevision || $doc->status === \App\Enums\FormDocumentStatus::Revisado)
                                        <div class="fr-sub">Revisiones {{ $doc->revisiones_cerradas }} de {{ $doc->revisionesRequeridas() }}</div>
                                    @endif
                                    @if ($doc->status === \App\Enums\FormDocumentStatus::Error && $doc->error_message)
                                        <div class="fr-sub" style="max-width:220px" title="{{ $doc->error_message }}">{{ \Illuminate\Support\Str::limit($doc->error_message, 60) }}</div>
                                    @endif
                                </td>
                                <td>{{ $doc->created_at->format('d-m-Y H:i') }}</td>
                                <td class="text-end">
                                    @if ($doc->status === \App\Enums\FormDocumentStatus::Error)
                                        <button wire:click="reprocesar({{ $doc->id }})" wire:loading.attr="disabled" class="fr-btn fr-btn-sm fr-btn-soft-danger">Reintentar</button>
                                    @endif
                                    <a href="{{ route('form-reader.show', $doc) }}" class="fr-btn fr-btn-sm fr-btn-soft-primary">Ver detalle →</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="fr-empty">
                                    No hay documentos que coincidan con los filtros.
                                    <div class="mt-2"><a href="{{ route('form-reader.upload') }}" class="fr-btn fr-btn-sm fr-btn-soft-success">Cargar formularios</a></div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $documentos->links() }}
            </div>
        </div>
    </div>
</div>
