{{--
    Relación de claves de formulario con la tabla Deuda + reglas de validación.
    Sólo Livewire (sin Alpine ni estilos en línea): compatible con la CSP.
--}}
<div>
    @assets
        <link rel="stylesheet" href="{{ asset('vendor/form-reader/form-reader.css') }}?v={{ @filemtime(public_path('vendor/form-reader/form-reader.css')) }}">
    @endassets

    @include('livewire.form-reader.partials.page-title', ['titulo' => 'Relación con tabla Deuda', 'migas' => ['Lectura de formularios', 'Relación de campos']])

    @if ($aviso)
        <div class="fr-alert fr-alert-{{ $aviso['tipo'] }} fr-alert-block">
            <div class="d-flex justify-content-between gap-2">
                <span>{{ $aviso['texto'] }}</span>
                <button type="button" class="fr-icon-btn" wire:click="cerrarAviso" title="Cerrar">✕</button>
            </div>
        </div>
    @endif

    @if ($totalCatalogo === 0)
        <div class="fr-alert fr-alert-warning fr-alert-block">
            El catálogo de campos de Deuda está vacío. Cárguelo con:
            <code>php artisan db:seed --class=DeudaCamposSeeder</code>
        </div>
    @endif
    @if ($columnas === null)
        <div class="fr-alert fr-alert-warning fr-alert-block">
            No se encontró la tabla <strong>{{ $tablaDeuda }}</strong> en la base de datos, así que no se puede comprobar que los campos del catálogo existan.
            Si la tabla tiene otro nombre, configúrelo en <code>FORM_READER_DEUDA_TABLE</code>.
        </div>
    @endif

    <div class="fr-map-layout">
        {{-- ======================= PLANTILLAS ======================= --}}
        <aside class="fr-card fr-map-aside">
            <div class="fr-card-header">
                <h5 class="fr-card-title">Plantillas</h5>
                <button type="button" class="fr-btn fr-btn-sm fr-btn-soft-success" wire:click="crearPerfil">＋ Nueva</button>
            </div>
            <div class="fr-list">
                @forelse ($perfiles as $p)
                    <button type="button" wire:key="perfil-{{ $p->id }}" wire:click="seleccionarPerfil({{ $p->id }})"
                            class="fr-list-item {{ $p->id === $perfilId ? 'is-active' : '' }} {{ $p->activo ? '' : 'is-off' }}">
                        <span class="fr-list-title">{{ $p->nombre }}</span>
                        <span class="fr-sub">
                            {{ $p->mappings_count }} relación(es)
                            @if ($p->es_predeterminada) · <span class="fr-badge fr-badge-primary">Predeterminada</span> @endif
                            @if (! $p->activo) · Inactiva @endif
                        </span>
                        @if ($p->patron_titulo)
                            <span class="fr-sub">Formularios con «{{ $p->patron_titulo }}»</span>
                        @endif
                    </button>
                @empty
                    <div class="fr-empty">Aún no hay plantillas. Cree la primera con <strong>＋ Nueva</strong>.</div>
                @endforelse
            </div>
        </aside>

        <div class="fr-map-main">
            @if ($perfilId)
                {{-- ======================= DATOS DE LA PLANTILLA ======================= --}}
                <div class="fr-card">
                    <div class="fr-card-header">
                        <h5 class="fr-card-title">Plantilla</h5>
                        <div class="d-flex gap-2 flex-wrap">
                            <button type="button" class="fr-btn fr-btn-sm fr-btn-soft-info" wire:click="duplicarPerfil">⧉ Duplicar</button>
                            <button type="button" class="fr-btn fr-btn-sm fr-btn-soft-danger" wire:click="eliminarPerfil"
                                    wire:confirm="¿Eliminar la plantilla «{{ $nombrePerfil }}» y todas sus relaciones?">🗑 Eliminar</button>
                        </div>
                    </div>
                    <form class="fr-card-body fr-form-grid" wire:submit="guardarPerfil">
                        <div>
                            <label class="fr-label" for="fr-p-nombre">Nombre</label>
                            <input id="fr-p-nombre" type="text" class="fr-input" wire:model="nombrePerfil" maxlength="120">
                            @error('nombrePerfil') <div class="fr-invalid">{{ $message }}</div> @enderror
                        </div>
                        <div>
                            <label class="fr-label" for="fr-p-patron">Se aplica a formularios cuyo título contiene</label>
                            <input id="fr-p-patron" type="text" class="fr-input" wire:model="patronTitulo" placeholder="Ej: Solicitud de Incorporación (vacío = cualquiera)">
                        </div>
                        <div class="fr-span-2">
                            <label class="fr-label" for="fr-p-desc">Descripción</label>
                            <input id="fr-p-desc" type="text" class="fr-input" wire:model="descripcion" maxlength="500">
                        </div>
                        <div class="fr-span-2 d-flex gap-3 flex-wrap align-items-center justify-content-between">
                            <div class="d-flex gap-3 flex-wrap">
                                <label class="fr-check-label"><input type="checkbox" wire:model="predeterminada"> Predeterminada (si ningún patrón calza)</label>
                                <label class="fr-check-label"><input type="checkbox" wire:model="activo"> Activa</label>
                            </div>
                            <button type="submit" class="fr-btn fr-btn-soft-primary">Guardar plantilla</button>
                        </div>
                    </form>
                </div>

                {{-- ======================= RELACIONES ======================= --}}
                <div class="fr-card">
                    <div class="fr-card-header">
                        <h5 class="fr-card-title">Relación clave del formulario → campo de Deuda ({{ $relaciones->count() }})</h5>
                        <button type="button" class="fr-btn fr-btn-sm fr-btn-soft-primary" wire:click="generarSugerencias"
                                wire:loading.attr="disabled" wire:target="generarSugerencias"
                                title="Compara las claves de los documentos ya leídos con los títulos de los campos de Deuda">
                            <span wire:loading wire:target="generarSugerencias" class="fr-spinner"></span> ✨ Sugerir relaciones
                        </button>
                    </div>

                    <div class="fr-card-body">
                        {{-- Agregar relación --}}
                        <form class="fr-add-row" wire:submit="agregarRelacion">
                            <div>
                                <label class="fr-label" for="fr-n-clave">Clave del formulario</label>
                                <input id="fr-n-clave" type="text" class="fr-input" wire:model="nuevaClave" list="fr-claves-frecuentes"
                                       placeholder="Ej: N° de póliza" maxlength="500" autocomplete="off">
                                @error('nuevaClave') <div class="fr-invalid">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label class="fr-label" for="fr-n-campo">Campo de la tabla Deuda</label>
                                <select id="fr-n-campo" class="fr-select" wire:model="nuevoCampoId">
                                    <option value="">Seleccione…</option>
                                    @foreach ($camposMapeables as $tipo => $grupo)
                                        <optgroup label="{{ \App\Models\DeudaCampo::TIPOS[$tipo] ?? $tipo }}">
                                            @foreach ($grupo as $c)
                                                <option value="{{ $c->id }}">{{ $c->titulo }} ({{ $c->nombre_campo }}){{ $c->largo > 0 ? ' · '.$c->largo : '' }}{{ isset($usados[$c->id]) ? ' ✓' : '' }}</option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                                @error('nuevoCampoId') <div class="fr-invalid">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label class="fr-label" for="fr-n-extraer">Valor a usar</label>
                                <select id="fr-n-extraer" class="fr-select" wire:model="nuevoExtraer">
                                    @foreach ($opcionesExtraer as $valor => $label)
                                        <option value="{{ $valor }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="fr-add-actions">
                                <label class="fr-check-label"><input type="checkbox" wire:model="nuevoObligatorio"> Obligatorio</label>
                                <button type="submit" class="fr-btn fr-btn-soft-success">＋ Agregar</button>
                            </div>
                        </form>
                        <datalist id="fr-claves-frecuentes">
                            @foreach ($clavesFrecuentes as $k)
                                <option value="{{ $k['clave'] }}">{{ $k['total'] }} documento(s)</option>
                            @endforeach
                        </datalist>
                        <p class="fr-sub mb-3">
                            La lista de claves se arma con los documentos ya leídos. Una misma clave puede ir a varios campos:
                            por ejemplo, «RUT» → <code>rut</code> (RUT sin dígito verificador) y → <code>dv</code> (sólo dígito verificador).
                        </p>

                        {{-- Tabla de relaciones --}}
                        <div class="fr-table-wrap">
                            <table class="fr-table">
                                <thead>
                                    <tr>
                                        <th>Clave del formulario</th>
                                        <th></th>
                                        <th>Campo de Deuda</th>
                                        <th>Valor a usar</th>
                                        <th>Validaciones</th>
                                        <th class="text-end">Acciones</th>
                                    </tr>
                                </thead>
                                @forelse ($relaciones as $rel)
                                    <tbody wire:key="rel-{{ $rel->id }}">
                                        <tr class="{{ $editandoId === $rel->id ? 'fr-row-editing' : '' }}">
                                            <td><strong>{{ $rel->form_key }}</strong></td>
                                            <td class="fr-arrow">→</td>
                                            <td>
                                                @if ($rel->campo)
                                                    {{ $rel->campo->titulo }} <span class="fr-sub">{{ $rel->campo->nombre_campo }}</span>
                                                    @if ($columnas !== null && ! in_array($rel->campo->nombre_campo, $columnas, true))
                                                        <span class="fr-badge fr-badge-danger" title="La columna no existe en la tabla {{ $tablaDeuda }}">No existe en la tabla</span>
                                                    @endif
                                                @else
                                                    <span class="fr-badge fr-badge-danger">Campo eliminado</span>
                                                @endif
                                            </td>
                                            <td><span class="fr-sub">{{ $opcionesExtraer[$rel->extraer] ?? $rel->extraer }}</span></td>
                                            <td>
                                                <div class="fr-chips">
                                                    @foreach ($rules->describir($rel->reglas ?? [], $rel->obligatorio) as $chip)
                                                        <span class="fr-chip {{ $chip === 'Obligatorio' ? 'is-strong' : '' }}">{{ $chip }}</span>
                                                    @endforeach
                                                </div>
                                            </td>
                                            <td class="text-end fr-nowrap">
                                                <button type="button" class="fr-btn fr-btn-sm fr-btn-soft-primary" wire:click="editarReglas({{ $rel->id }})">⚙ Reglas</button>
                                                <button type="button" class="fr-btn fr-btn-sm fr-btn-soft-danger" wire:click="eliminarRelacion({{ $rel->id }})"
                                                        wire:confirm="¿Eliminar la relación «{{ $rel->form_key }}» → {{ $rel->campo?->nombre_campo }}?">✕</button>
                                            </td>
                                        </tr>

                                        {{-- Editor de reglas (debajo de la fila) --}}
                                        @if ($editandoId === $rel->id)
                                            <tr class="fr-row-editor">
                                                <td colspan="6">
                                                    @include('livewire.form-reader.partials.editor-reglas')
                                                </td>
                                            </tr>
                                        @endif
                                    </tbody>
                                @empty
                                    <tbody>
                                        <tr><td colspan="6" class="fr-empty">
                                            Esta plantilla aún no tiene relaciones. Agréguelas arriba o use <strong>✨ Sugerir relaciones</strong>.
                                        </td></tr>
                                    </tbody>
                                @endforelse
                            </table>
                        </div>
                    </div>
                </div>

                {{-- ======================= SUGERENCIAS ======================= --}}
                @if ($sugerencias)
                    <div class="fr-card">
                        <div class="fr-card-header">
                            <h5 class="fr-card-title">Relaciones sugeridas ({{ count($sugerencias) }})</h5>
                            <div class="d-flex gap-2">
                                <button type="button" class="fr-btn fr-btn-sm fr-btn-soft-secondary" wire:click="descartarSugerencias">Descartar</button>
                                <button type="button" class="fr-btn fr-btn-sm fr-btn-success" wire:click="aplicarSugerencias"
                                        @disabled(count($sugerenciasMarcadas) === 0)>✓ Aplicar {{ count($sugerenciasMarcadas) }} marcada(s)</button>
                            </div>
                        </div>
                        <div class="fr-card-body">
                            <div class="fr-table-wrap">
                                <table class="fr-table">
                                    <thead><tr><th></th><th>Clave</th><th></th><th>Campo sugerido</th><th>Valor a usar</th><th class="text-center">Similitud</th></tr></thead>
                                    <tbody>
                                        @foreach ($sugerencias as $i => $s)
                                            <tr wire:key="sug-{{ $i }}">
                                                <td><input type="checkbox" wire:model.live="sugerenciasMarcadas" value="{{ $i }}"></td>
                                                <td><strong>{{ $s['clave'] }}</strong></td>
                                                <td class="fr-arrow">→</td>
                                                <td>{{ $s['campo'] }}</td>
                                                <td><span class="fr-sub">{{ $opcionesExtraer[$s['extraer']] ?? $s['extraer'] }}</span></td>
                                                <td class="text-center">
                                                    <span class="fr-badge {{ $s['puntaje'] >= 90 ? 'fr-badge-success' : ($s['puntaje'] >= 75 ? 'fr-badge-info' : 'fr-badge-warning') }}">{{ $s['puntaje'] }}%</span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- ======================= PROBAR CON UN DOCUMENTO ======================= --}}
                <div class="fr-card">
                    <div class="fr-card-header">
                        <h5 class="fr-card-title">Probar la validación con un documento</h5>
                        <span class="fr-sub">Aplica las relaciones y reglas de esta plantilla a un documento ya leído (no modifica nada).</span>
                    </div>
                    <div class="fr-card-body">
                        <input type="text" class="fr-input mb-2" wire:model.live.debounce.400ms="buscarDocumento"
                               placeholder="Buscar por nombre de archivo, título del formulario, ID o UUID…">
                        <div class="fr-doc-pick">
                            @forelse ($documentos as $d)
                                <button type="button" class="fr-doc-pick-item" wire:key="pick-{{ $d->id }}" wire:click="probar({{ $d->id }})">
                                    <span><strong>#{{ $d->id }}</strong> {{ $d->original_name }}</span>
                                    <span class="fr-sub">{{ $d->form_title ?: 'Sin título' }} · {{ $d->created_at->format('d-m-Y') }}</span>
                                </button>
                            @empty
                                <div class="fr-sub">No hay documentos con datos que coincidan.</div>
                            @endforelse
                        </div>

                        @if ($prueba)
                            <div class="fr-test-result">
                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                                    <div>
                                        <strong>{{ $prueba['documento']['nombre'] }}</strong>
                                        <span class="fr-sub">{{ $prueba['documento']['titulo'] }}</span>
                                    </div>
                                    <div class="d-flex gap-2 align-items-center">
                                        @if (isset($prueba['mensaje']))
                                            <span class="fr-badge fr-badge-warning">{{ $prueba['mensaje'] }}</span>
                                        @elseif ($prueba['ok'])
                                            <span class="fr-badge fr-badge-success">✓ Todas las validaciones OK</span>
                                        @else
                                            <span class="fr-badge fr-badge-danger">✕ {{ $prueba['total_errores'] }} error(es)</span>
                                        @endif
                                        <a href="{{ route('form-reader.show', $prueba['documento']['uuid']) }}" target="_blank" rel="noopener" class="fr-btn fr-btn-sm fr-btn-soft-info">Abrir documento ↗</a>
                                        <button type="button" class="fr-btn fr-btn-sm fr-btn-soft-secondary" wire:click="cerrarPrueba">Cerrar</button>
                                    </div>
                                </div>

                                <div class="fr-table-wrap">
                                    <table class="fr-table">
                                        <thead><tr><th>Clave</th><th>Valor leído</th><th>Campo Deuda</th><th>Valor para Deuda</th><th>Resultado</th></tr></thead>
                                        <tbody>
                                            @foreach ($prueba['resultados'] as $r)
                                                <tr class="{{ $r['ok'] ? '' : 'fr-row-error' }}">
                                                    <td>{{ $r['clave'] }} @if ($r['obligatorio']) <span class="fr-chip is-strong">Oblig.</span> @endif</td>
                                                    <td>{{ $r['valor'] ?? '—' }} @if ($r['pagina']) <span class="fr-sub">pág. {{ $r['pagina'] }}</span> @endif</td>
                                                    <td><code>{{ $r['campo'] }}</code></td>
                                                    <td><code>{{ $r['valor_normalizado'] ?? '—' }}</code></td>
                                                    <td>
                                                        @if ($r['ok'] && empty($r['avisos']))
                                                            <span class="fr-text-success">✓ OK</span>
                                                        @endif
                                                        @foreach ($r['errores'] as $e) <div class="fr-text-danger">✕ {{ $e }}</div> @endforeach
                                                        @foreach ($r['avisos'] as $a) <div class="fr-text-warning">⚠ {{ $a }}</div> @endforeach
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                @if (! empty($prueba['sin_mapeo']))
                                    <div class="mt-3">
                                        <div class="fr-label">Claves del documento sin relación ({{ count($prueba['sin_mapeo']) }})</div>
                                        <div class="fr-chips">
                                            @foreach ($prueba['sin_mapeo'] as $k) <span class="fr-chip">{{ $k }}</span> @endforeach
                                        </div>
                                    </div>
                                @endif

                                @if (! empty($prueba['registro']))
                                    <div class="mt-3">
                                        <div class="fr-label">Registro resultante para la tabla Deuda (sólo campos válidos)</div>
                                        <dl class="fr-dl">
                                            @foreach ($prueba['registro'] as $col => $val)
                                                <dt><code>{{ $col }}</code></dt><dd>{{ $val }}</dd>
                                            @endforeach
                                        </dl>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            @else
                <div class="fr-card"><div class="fr-card-body fr-empty">Cree o seleccione una plantilla para configurar las relaciones.</div></div>
            @endif

            {{-- ======================= CATÁLOGO DE CAMPOS DEUDA ======================= --}}
            <div class="fr-card">
                <div class="fr-card-header">
                    <h5 class="fr-card-title">Catálogo de campos de la tabla Deuda ({{ $totalCatalogo }})</h5>
                    <button type="button" class="fr-btn fr-btn-sm fr-btn-soft-secondary" wire:click="alternarCatalogo">
                        {{ $verCatalogo ? 'Ocultar' : 'Ver catálogo' }}
                    </button>
                </div>
                @if ($verCatalogo)
                    <div class="fr-card-body">
                        <input type="text" class="fr-input mb-3" wire:model.live.debounce.300ms="filtroCatalogo" placeholder="Filtrar por título, columna o tipo…">
                        <div class="fr-table-wrap fr-scroll-400">
                            <table class="fr-table">
                                <thead><tr><th>Título</th><th>Columna</th><th>Tipo</th><th class="text-center">Largo</th><th>Estado</th><th class="text-center">En esta plantilla</th></tr></thead>
                                <tbody>
                                    @foreach ($catalogo as $c)
                                        <tr wire:key="cat-{{ $c->id }}">
                                            <td>{{ $c->titulo }}</td>
                                            <td><code>{{ $c->nombre_campo }}</code></td>
                                            <td>{{ $c->tipoLabel() }}</td>
                                            <td class="text-center">{{ $c->largo ?: '—' }}</td>
                                            <td>
                                                @if ($c->es_calculado)
                                                    <span class="fr-badge fr-badge-secondary" title="Expresión SQL, no es una columna">Calculado</span>
                                                @elseif ($columnas !== null && ! in_array($c->nombre_campo, $columnas, true))
                                                    <span class="fr-badge fr-badge-danger">No existe en la tabla</span>
                                                @elseif (! $c->activo)
                                                    <span class="fr-badge fr-badge-secondary">Inactivo</span>
                                                @else
                                                    <span class="fr-badge fr-badge-success">Disponible</span>
                                                @endif
                                            </td>
                                            <td class="text-center">{{ isset($usados[$c->id]) ? '✓' : '' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
