{{-- Importaciones batch (SFTP / S3): estado de cada archivo y reintentos --}}
<div @if ($hayPendientes) wire:poll.15s @endif>
    @assets
        <link rel="stylesheet" href="{{ asset('vendor/form-reader/form-reader.css') }}?v={{ @filemtime(public_path('vendor/form-reader/form-reader.css')) }}">
    @endassets

    @include('livewire.form-reader.partials.page-title', ['titulo' => 'Importaciones de formularios', 'migas' => ['Importaciones']])

    {{-- Resultado de la última acción --}}
    @if ($aviso)
        <div class="fr-alert fr-alert-{{ $aviso['tipo'] }}" style="display:block">
            <div class="d-flex justify-content-between gap-2">
                <span>{{ $aviso['texto'] }}</span>
                <button type="button" class="fr-icon-btn" wire:click="cerrarAviso" title="Cerrar">✕</button>
            </div>
            @if (! empty($aviso['detalle']))
                <ul class="mb-0 mt-1 ps-3">
                    @foreach ($aviso['detalle'] as $linea) <li>{{ $linea }}</li> @endforeach
                </ul>
            @endif
        </div>
    @endif

    {{-- Resumen por estado (clic = filtrar) --}}
    <div class="fr-stats">
        @php
            $tarjetas = [
                ['', 'Total', $resumen->sum(), 'primary', '∑'],
                ['pendiente', 'Pendientes', $resumen['pendiente'] ?? 0, 'info', '⟳'],
                ['importado', 'Importados', $resumen['importado'] ?? 0, 'success', '✓'],
                ['duplicado', 'Duplicados', $resumen['duplicado'] ?? 0, 'secondary', '≡'],
                ['invalido', 'Inválidos', $resumen['invalido'] ?? 0, 'warning', '!'],
                ['error', 'Con error', $resumen['error'] ?? 0, 'danger', '×'],
            ];
        @endphp
        @foreach ($tarjetas as [$filtro, $label, $valor, $color, $icono])
            <button type="button" class="fr-stat fr-stat-btn @if ($estado === $filtro) is-active @endif"
                    wire:click="filtrarEstado('{{ $filtro }}')">
                <div class="fr-stat-icon fr-badge-{{ $color }}">{{ $icono }}</div>
                <div class="text-start">
                    <div class="fr-stat-value">{{ number_format($valor, 0, ',', '.') }}</div>
                    <div class="fr-stat-label">{{ $label }}</div>
                </div>
            </button>
        @endforeach
    </div>

    <div class="fr-card">
        <div class="fr-card-header">
            <h5 class="fr-card-title">Archivos importados desde SFTP / S3</h5>
            <a href="{{ route('form-reader.index') }}" class="fr-btn fr-btn-soft-info">Ver documentos leídos →</a>
        </div>

        <div class="fr-card-body">
            {{-- Filtros --}}
            <form wire:submit="filtrar" class="fr-filters mb-3">
                <div>
                    <input type="text" wire:model="buscar" class="fr-input" placeholder="Buscar archivo o mensaje…">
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
                    <select wire:model="origen" class="fr-select">
                        <option value="">Todos los orígenes</option>
                        @foreach ($origenes as $o)
                            <option value="{{ $o }}">{{ $o }}</option>
                        @endforeach
                    </select>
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
                    <button type="submit" class="fr-btn fr-btn-soft-primary">Filtrar</button>
                    <button type="button" wire:click="borrarFiltros" class="fr-btn fr-btn-soft-info">Borrar Filtros</button>
                </div>
            </form>

            {{-- Barra de acciones masivas --}}
            <div class="fr-bulkbar">
                <span class="fr-sub">
                    @if (count($seleccionados))
                        <strong style="color:var(--fr-primary)">{{ count($seleccionados) }}</strong> archivo(s) seleccionado(s)
                        · <a href="#" wire:click.prevent="limpiarSeleccion" style="color:var(--fr-info)">quitar selección</a>
                    @else
                        Seleccione archivos con error, inválidos, duplicados o atascados para reintentarlos.
                    @endif
                </span>
                <div class="d-flex gap-2 flex-wrap">
                    <button type="button" class="fr-btn fr-btn-sm fr-btn-soft-primary"
                            wire:click="reintentarSeleccionados" wire:loading.attr="disabled" wire:target="reintentarSeleccionados"
                            @disabled(count($seleccionados) === 0)
                            wire:confirm="¿Reintentar la importación de los {{ count($seleccionados) }} archivo(s) seleccionados?">
                        <span wire:loading wire:target="reintentarSeleccionados" class="fr-spinner"></span>
                        ↻ Reintentar seleccionados
                    </button>
                    <button type="button" class="fr-btn fr-btn-sm fr-btn-soft-danger"
                            wire:click="reintentarFiltrados" wire:loading.attr="disabled" wire:target="reintentarFiltrados"
                            wire:confirm="Se reintentarán todos los archivos reintentables que cumplen los filtros actuales (máximo {{ $maxMasivo }}). ¿Continuar?">
                        <span wire:loading wire:target="reintentarFiltrados" class="fr-spinner"></span>
                        ↻ Reintentar todos los filtrados
                    </button>
                </div>
            </div>

            {{-- Tabla --}}
            <div class="fr-table-wrap">
                <table class="fr-table">
                    <thead>
                        <tr>
                            <th style="width:32px">
                                <input type="checkbox" title="Seleccionar reintentables de esta página"
                                       wire:click="alternarPagina"
                                       @checked($idsPagina !== [] && array_diff(array_map('strval', $idsPagina), array_map('strval', $seleccionados)) === [])
                                       @disabled($idsPagina === [])>
                            </th>
                            <th>ID</th>
                            <th>Archivo</th>
                            <th>Origen</th>
                            <th>Lote</th>
                            <th>Tamaño</th>
                            <th>Estado</th>
                            <th class="text-center">Intentos</th>
                            <th>Fecha</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    {{-- Un <tbody> por archivo: agrupa la fila y su detalle expandible. --}}
                        @forelse ($importaciones as $imp)
                            @php $atascado = $imp->isStuck(); @endphp
                            <tbody x-data="frToggle" wire:key="imp-{{ $imp->id }}" class="fr-tbody-row">
                                <tr>
                                    <td>
                                        @if ($imp->canRetry())
                                            <input type="checkbox" wire:model.live="seleccionados" value="{{ $imp->id }}">
                                        @endif
                                    </td>
                                    <td>{{ $imp->id }}</td>
                                    <td>
                                        <span class="fr-file-name" title="{{ $imp->relative_path }}">{{ basename($imp->relative_path) }}</span>
                                        @if (str_contains($imp->relative_path, '/'))
                                            <span class="fr-sub">{{ dirname($imp->relative_path) }}/</span>
                                        @endif
                                    </td>
                                    <td><span class="fr-sub">{{ $imp->source_name }} · {{ $imp->disk }}</span></td>
                                    <td><span class="fr-sub">{{ $imp->batch?->name ?: \Illuminate\Support\Str::limit($imp->batch?->uuid, 8, '') }}</span></td>
                                    <td>{{ $imp->size_bytes >= 1048576 ? round($imp->size_bytes / 1048576, 1).' MB' : round($imp->size_bytes / 1024).' KB' }}</td>
                                    <td>
                                        <span class="{{ $imp->badgeClass() }}">
                                            @if ($imp->status === 'pendiente' && ! $atascado) <span class="fr-spinner" style="width:.6rem;height:.6rem;border-width:1.5px"></span> @endif
                                            {{ $atascado ? 'Atascado' : $imp->label() }}
                                        </span>
                                        @if ($imp->message)
                                            <div class="fr-sub" style="max-width:240px" title="{{ $imp->message }}">{{ \Illuminate\Support\Str::limit($imp->message, 55) }}</div>
                                        @endif
                                    </td>
                                    <td class="text-center">{{ $imp->attempts }}</td>
                                    <td>{{ $imp->created_at->format('d-m-Y H:i') }}</td>
                                    <td class="text-end" style="white-space:nowrap">
                                        <button type="button" class="fr-btn fr-btn-sm fr-btn-soft-secondary" x-on:click="alternar"
                                                x-text="etiqueta">Detalle</button>
                                        @if ($imp->document)
                                            <a href="{{ route('form-reader.show', $imp->document) }}" class="fr-btn fr-btn-sm fr-btn-soft-primary">Documento →</a>
                                        @endif
                                        @if ($imp->canRetry())
                                            <button type="button" class="fr-btn fr-btn-sm fr-btn-soft-danger"
                                                    wire:click="reintentar({{ $imp->id }})" wire:loading.attr="disabled" wire:target="reintentar({{ $imp->id }})"
                                                    @if ($imp->status === 'duplicado') wire:confirm="Este archivo es idéntico a uno ya importado. Si lo reintenta se creará otro documento. ¿Continuar?" @endif>
                                                ↻ Reintentar
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                                {{-- Detalle expandible: rutas y mensaje completo --}}
                                <tr x-show="abierto" x-cloak class="fr-detail-row">
                                    <td></td>
                                    <td colspan="9">
                                        <dl class="fr-dl">
                                            <dt>Ruta original</dt><dd>{{ $imp->source_path }}</dd>
                                            <dt>Ruta en proceso</dt><dd>{{ $imp->claimed_path }}</dd>
                                            <dt>Ubicación actual</dt><dd>{{ $imp->final_path ?: ($imp->status === 'pendiente' ? $imp->claimed_path : '—') }}</dd>
                                            <dt>Mensaje</dt><dd style="white-space:pre-wrap">{{ $imp->message ?: '—' }}</dd>
                                            <dt>Actualizado</dt><dd>{{ $imp->updated_at->format('d-m-Y H:i:s') }}</dd>
                                        </dl>
                                    </td>
                                </tr>
                            </tbody>
                        @empty
                            <tbody><tr><td colspan="10" class="fr-empty">No hay importaciones que coincidan con los filtros.</td></tr></tbody>
                        @endforelse
                </table>
            </div>

            <div class="mt-3">{{ $importaciones->links() }}</div>
        </div>
    </div>
</div>
