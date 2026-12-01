{{-- Carga de formularios: archivos sueltos, carpeta completa o arrastrar y soltar --}}
<div>
    @assets
        <link rel="stylesheet" href="{{ asset('vendor/form-reader/form-reader.css') }}?v={{ @filemtime(public_path('vendor/form-reader/form-reader.css')) }}">
    @endassets

    @include('livewire.form-reader.partials.page-title', ['titulo' => 'Lectura de formularios', 'migas' => ['Cargar']])

    @error('general')
        <div class="fr-alert fr-alert-danger">{{ $message }}</div>
    @enderror

    {{-- Lógica del cargador: componente "frUploader" en public/vendor/form-reader/form-reader.js (compatible con la CSP) --}}
    <div class="fr-card"
         x-data="frUploader"
         data-extensiones="{{ json_encode(array_values($extensiones)) }}"
         data-max-mb="{{ $maxMb }}"
         x-on:dragover.prevent="entrar"
         x-on:dragleave.prevent="salir"
         x-on:drop.prevent="alSoltar">

        <div class="fr-card-header">
            <h5 class="fr-card-title">Cargar formularios</h5>
            <a href="{{ route('form-reader.index') }}" class="fr-btn fr-btn-soft-info">← Volver al listado</a>
        </div>

        <div class="fr-card-body">
            {{-- Zona de carga --}}
            <div class="fr-dropzone" x-bind:class="claseZona">
                <div class="fr-dropzone-icon">⇪</div>
                <div style="font-weight:600;color:#212529">Arrastre aquí archivos o una carpeta</div>
                <div class="fr-sub mb-3">
                    Formatos: {{ strtoupper(implode(', ', $extensiones)) }} · Máx. {{ $maxMb }} MB por archivo · PDF y TIFF pueden tener varias páginas
                </div>
                <div class="d-flex gap-2 justify-content-center flex-wrap">
                    <button type="button" class="fr-btn fr-btn-soft-primary" x-on:click="abrirArchivos" x-bind:disabled="subiendo">Seleccionar archivos</button>
                    <button type="button" class="fr-btn fr-btn-soft-info" x-on:click="abrirCarpeta" x-bind:disabled="subiendo">Seleccionar carpeta</button>
                </div>

                {{-- Inputs ocultos: la subida la controla Alpine, de a un archivo --}}
                <input type="file" x-ref="archivos" class="d-none" multiple
                       accept=".png,.jpg,.jpeg,.tif,.tiff,.pdf,image/png,image/jpeg,image/tiff,application/pdf"
                       x-on:change="alSeleccionar">
                <input type="file" x-ref="carpeta" class="d-none" webkitdirectory directory multiple
                       x-on:change="alSeleccionar">
            </div>

            {{-- Progreso --}}
            {{-- wire:ignore: Livewire no reinicia la barra (su ancho lo aplica el JS) --}}
            <div class="mt-3" wire:ignore x-show="hayProgreso" x-cloak>
                <div class="d-flex justify-content-between fr-sub mb-1">
                    <span x-text="textoEstado"></span>
                    <span x-text="textoConteo"></span>
                </div>
                <div class="fr-progress"><div x-ref="barra"></div></div>
            </div>

            {{-- Error de validación de la subida temporal de Livewire (422) --}}
            @error('archivo')
                <div class="fr-alert fr-alert-danger mt-3">{{ $message }}</div>
            @enderror

            {{-- Errores detectados en el navegador --}}
            <div class="fr-alert fr-alert-warning fr-alert-block mt-3" wire:ignore x-show="hayErrores" x-cloak>
                <ul class="mb-0 ps-3"><template x-for="e in erroresLocales"><li x-text="e"></li></template></ul>
            </div>

            {{-- Archivos rechazados por el servidor --}}
            @if (count($rechazados))
                <div class="fr-alert fr-alert-warning mt-3" style="display:block">
                    <div class="d-flex justify-content-between">
                        <strong>{{ count($rechazados) }} archivo(s) no se cargaron:</strong>
                        <button type="button" class="fr-icon-btn" wire:click="limpiarRechazados">✕</button>
                    </div>
                    <ul class="mb-0 mt-1 ps-3">
                        @foreach (array_slice($rechazados, -20) as $r)
                            <li>{{ $r }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Archivos en el borrador --}}
            @if ($this->documentos->isNotEmpty())
                <div class="row g-3 align-items-end mt-2 mb-3">
                    <div class="col-md-6">
                        <label class="fr-label">Nombre del lote (opcional)</label>
                        <input type="text" wire:model="nombreLote" class="fr-input" placeholder="Ej: Formularios octubre sucursal centro" maxlength="250">
                    </div>
                    <div class="col-md-6 text-md-end">
                        <span class="fr-sub me-2">{{ $this->documentos->count() }} archivo(s) listos</span>
                    </div>
                </div>

                <div class="fr-table-wrap" style="max-height:380px;overflow-y:auto">
                    <table class="fr-table">
                        <thead>
                            <tr><th>#</th><th>Archivo</th><th>Ruta en carpeta</th><th>Tipo</th><th>Tamaño</th><th></th></tr>
                        </thead>
                        <tbody>
                            @foreach ($this->documentos as $i => $doc)
                                <tr wire:key="up-{{ $doc->id }}">
                                    <td>{{ $i + 1 }}</td>
                                    <td><span class="fr-file-name">{{ $doc->original_name }}</span></td>
                                    <td class="fr-sub">{{ $doc->relative_path ?: '—' }}</td>
                                    <td><span class="fr-badge fr-badge-secondary">{{ strtoupper($doc->extension) }}</span></td>
                                    <td>{{ $doc->sizeForHumans() }}</td>
                                    <td class="text-end">
                                        <button type="button" class="fr-icon-btn" title="Quitar" wire:click="quitar({{ $doc->id }})" x-bind:disabled="subiendo">🗑</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        @if ($this->documentos->isNotEmpty())
            <div class="fr-sticky-actions">
                <button type="button" class="fr-btn fr-btn-soft-danger"
                        wire:click="descartar" wire:confirm="¿Descartar todos los archivos cargados?"
                        x-bind:disabled="subiendo">Descartar</button>
                <button type="button" class="fr-btn fr-btn-success"
                        wire:click="procesar" wire:loading.attr="disabled" wire:target="procesar"
                        x-bind:disabled="subiendo">
                    <span wire:loading wire:target="procesar" class="fr-spinner"></span>
                    Procesar {{ $this->documentos->count() }} documento(s) con Claude
                </button>
            </div>
        @endif
    </div>
</div>
