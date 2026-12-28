{{--
    Tarjeta de campos transcritos editables (usada por el detalle combinado y por el
    modo "dos pantallas"). Requiere las variables del componente FormDocumentShow:
    $campos, $soloAlertas, $document, $conteo, $umbrales, $bloqueado, $revision,
    $opcionesCatalogo, $catalogoGrande, $validacionJson (errores del JSON Cotización),
    $duplicados (campos con el mismo nombre), $previsionSalud (previsión y tramo Fonasa) y
    $viaCobro (RUT de la empresa contra el catálogo via_cobro).
    Con $bloqueado = true (última revisión cerrada) todo queda sólo para visualizar.
    Con $soloLectura = true (otro usuario lo tiene tomado para editar, o está libre y este
    usuario aún no lo toma) también queda sólo para visualizar.
    Parámetro opcional: $enGrilla (true = campos en varias columnas, para pantallas anchas).
    Cada campo lleva data-fr-page: al enfocarlo, el visor (en la misma página o en la
    otra ventana) salta a esa página.
--}}
@php
    // No editable: documento finalizado o sin la reserva de edición de este usuario.
    $noEditable = $bloqueado || ($soloLectura ?? false);
    $duplicados = $duplicados ?? [];
    $salud = $previsionSalud ?? null;
    $viaCobro = $viaCobro ?? null;
@endphp
<div class="fr-card">
    <div class="fr-card-header">
        <h5 class="fr-card-title">Datos transcritos ({{ count($campos) }})</h5>
        <label class="fr-check-label">
            <input type="checkbox" wire:model.live="soloAlertas"> Sólo campos con alerta
        </label>
    </div>

    <div class="fr-card-body pb-2">
        @include('livewire.form-reader.partials.revisiones')

        {{-- Validación del JSON Cotización en vivo: se arma con lo que está en pantalla y se actualiza
             al salir de cada campo (punto 3.5). Los campos relacionados se marcan en rojo/ámbar. --}}
        @if (! empty($validacionJson))
            @php
                $bloq = $validacionJson['bloqueantes'] ?? [];
                $avis = $validacionJson['avisos'] ?? [];
            @endphp
            @if ($bloq)
                <details class="fr-alert fr-alert-danger fr-alert-block mb-2" open>
                    <summary><strong>⛔ {{ count($bloq) }} error(es) bloqueante(s) para el proceso de emisión</strong>
                        <span class="fr-help"> · Corríjalos antes de cerrar la última revisión: con estos errores la cotización no se envía a la API Emisión Póliza.</span></summary>
                    <ul class="mb-0 mt-1">
                        @foreach ($bloq as $k => $e)
                            <li>{{ $e }} @include('livewire.form-reader.partials.paginas-mensaje', ['paginas' => $validacionJson['paginasBloqueantes'][$k] ?? []])</li>
                        @endforeach
                    </ul>
                </details>
            @else
                <div class="fr-alert fr-alert-success mb-2">✓ JSON Cotización sin errores bloqueantes.</div>
            @endif
            @if ($avis)
                <details class="fr-alert fr-alert-warning fr-alert-block mb-3">
                    <summary><strong>⚠ {{ count($avis) }} aviso(s)</strong>
                        <span class="fr-help"> · No impiden el envío (valores por defecto aplicados, datos a revisar).</span></summary>
                    <ul class="mb-0 mt-1">
                        @foreach ($avis as $k => $e)
                            <li>{{ $e }} @include('livewire.form-reader.partials.paginas-mensaje', ['paginas' => $validacionJson['paginasAvisos'][$k] ?? []])</li>
                        @endforeach
                    </ul>
                </details>
            @endif
            <p class="fr-help mb-3">
                La validación se actualiza al salir de cada campo, con lo que está en pantalla.
                @if ($validacionJson['sinGuardar'] ?? false)
                    <strong class="fr-text-warning">Hay cambios sin guardar:</strong> presione "Guardar cambios" para conservarlos.
                @endif
            </p>
        @endif

        <div class="fr-legend mb-3">
            <span class="ok">Confiable</span>
            <span class="warn">Revisar (&lt; {{ (int) ($umbrales['warning'] * 100) }}%) · {{ $conteo['warning'] ?? 0 }}</span>
            <span class="danger">Poco precisa (&lt; {{ (int) ($umbrales['danger'] * 100) }}%) · {{ $conteo['danger'] ?? 0 }}</span>
            <span class="edit">Corregido</span>
        </div>
        <p class="fr-help mb-3">La etiqueta <span class="fr-cat is-ok fr-cat-inline"><span class="fr-cat-id">ID</span></span> indica el valor encontrado en el catálogo (tabla auxiliares).
            @unless ($noEditable) Si no es correcto, elija la alternativa en la lista “Dato de catálogo” del campo. @endunless</p>

        @if (($conteo['danger'] ?? 0) + ($conteo['warning'] ?? 0) > 0)
            <div class="fr-alert fr-alert-warning">
                ⚠ Hay {{ ($conteo['danger'] ?? 0) + ($conteo['warning'] ?? 0) }} campo(s) con lectura poco precisa. Compárelos con la imagen antes de marcar el documento como revisado.
            </div>
        @endif

        @if ($document->status->isInProgress())
            <div class="fr-empty"><span class="fr-spinner"></span> Se está aplicando el OCR al documento… esta vista se actualizará sola.</div>
        @elseif (empty($campos))
            <div class="fr-empty">No se detectaron campos. Puede agregarlos manualmente.</div>
        @endif

        <div class="fr-fields {{ ($enGrilla ?? false) ? 'fr-fields-grid' : '' }}">
            @foreach ($campos as $i => $campo)
                @continue($soloAlertas && $campo['level'] === 'ok')
                @php
                    $nivel = $campo['level'];
                    $clase = $campo['is_edited'] || $campo['manual'] ? 'is-edited' : ($nivel !== 'ok' ? 'is-'.$nivel : '');
                    $pct = $campo['confidence'] !== null ? (int) round($campo['confidence'] * 100) : null;
                    $largo = mb_strlen($campo['value']) > 70;
                    // Campo de RUT: se valida al salir del campo (formato y dígito verificador).
                    $esRut = \App\Support\FormReader\ValidadorRut::esCampoRut($campo['key']);
                    $errorRut = $esRut ? \App\Support\FormReader\ValidadorRut::error($campo['value']) : null;
                    // Campo de fecha: dd/mm/aaaa; se ajusta y valida al salir del campo (punto 2.3).
                    $esFecha = ! $esRut && \App\Support\FormReader\ValidadorFecha::esCampoFecha($campo['key']);
                    $errorFecha = $esFecha ? \App\Support\FormReader\ValidadorFecha::error($campo['value']) : null;
                    // Previsión del titular y tramo Fonasa (punto 1.2).
                    $esPrevision = $salud && $salud['indice_prevision'] === $i;
                    $esTramo = $salud && $salud['indice_tramo'] === $i;
                    // RUT de la empresa (vía de cobro) contra el catálogo (punto 3.1).
                    $esRutEmpresa = $viaCobro && $viaCobro['indice'] === $i;
                    $duplicado = $duplicados[$i] ?? null;
                    $errorCampo = $errorRut ?? $errorFecha;
                    // Validación en vivo (punto 3.5): errores/avisos del JSON relacionados con este campo
                    // y marca verde si se corrigió en pantalla y quedó sin errores.
                    $json = $validacionJson['porCampo'][$i] ?? null;
                    $cambiado = ! $noEditable && \App\Livewire\FormReader\FormDocumentShow::campoCambiado($campo);
                    $claseJson = match (true) {
                        $errorCampo !== null || ($json['nivel'] ?? null) === 'error' => 'fr-json-error',
                        ($json['nivel'] ?? null) === 'aviso'                         => 'fr-json-aviso',
                        $cambiado                                                    => 'fr-json-ok',
                        default                                                      => '',
                    };
                @endphp
                <div class="fr-field {{ $clase }} {{ $claseJson }}" wire:key="campo-{{ $campo['id'] ?? 'nuevo-'.$i }}"
                     data-fr-page="{{ $campo['page'] }}">
                    <div class="fr-field-head">
                        <input type="text" class="fr-field-key" wire:model.blur="campos.{{ $i }}.key" placeholder="Nombre del campo" aria-label="Nombre del campo" @readonly($noEditable)>
                        <button type="button" class="fr-page-chip" data-fr-page="{{ $campo['page'] }}" title="Ver en la imagen">Pág. {{ $campo['page'] }}</button>
                        @if ($pct !== null)
                            <span class="fr-conf" title="Confianza de la lectura">{{ $pct }}%</span>
                        @endif
                        @if ($duplicado)
                            <span class="fr-badge {{ $duplicado['distintos'] ? 'fr-badge-danger' : 'fr-badge-warning' }}" title="{{ $duplicado['texto'] }}">Duplicado</span>
                        @endif
                        @unless ($noEditable)
                            <button type="button" class="fr-icon-btn" title="Eliminar campo" wire:click="eliminarCampo({{ $i }})">✕</button>
                        @endunless
                    </div>

                    @if ($largo)
                        <textarea class="fr-input" rows="3" wire:model.blur="campos.{{ $i }}.value" aria-label="{{ $campo['key'] }}" @readonly($noEditable)></textarea>
                    @elseif ($esTramo && ! $noEditable)
                        {{-- Tramo Fonasa: lista cerrada A-D (se conserva un valor leído distinto para corregirlo). --}}
                        <select class="fr-select" wire:model.live="campos.{{ $i }}.value" aria-label="{{ $campo['key'] }}">
                            <option value="">Elegir tramo…</option>
                            @if ($campo['value'] !== '' && ! in_array($campo['value'], \App\Services\FormReader\Cotizacion\PrevisionSalud::TRAMOS, true))
                                <option value="{{ $campo['value'] }}">{{ $campo['value'] }} (leído; elija A-D)</option>
                            @endif
                            @foreach (\App\Services\FormReader\Cotizacion\PrevisionSalud::TRAMOS as $t)
                                <option value="{{ $t }}">Tramo {{ $t }}</option>
                            @endforeach
                        </select>
                    @else
                        <input type="text" class="fr-input {{ $errorCampo ? 'is-invalid' : '' }}"
                               wire:model.blur="campos.{{ $i }}.value"
                               @if ($esRut) placeholder="12.345.678-9" @elseif ($esFecha) placeholder="dd/mm/aaaa" @endif
                               aria-label="{{ $campo['key'] }}" @if ($errorCampo) aria-invalid="true" @endif @readonly($noEditable)>
                    @endif

                    @include('livewire.form-reader.partials.catalogo-chip', ['campo' => $campo])
                    @if (! $noEditable && ! empty($campo['catalogo_codigo']))
                        @include('livewire.form-reader.partials.catalogo-select', [
                            'i'        => $i,
                            'campo'    => $campo,
                            'opciones' => $opcionesCatalogo[$i] ?? [],
                            'grande'   => $catalogoGrande[$i] ?? false,
                        ])
                    @endif

                    @error("campos.$i.key") <div class="fr-invalid">{{ $message }}</div> @enderror
                    @error("campos.$i.value")
                        <div class="fr-invalid">{{ $message }}</div>
                    @else
                        @if ($errorRut) <div class="fr-field-msg is-danger">⛔ <span><strong>RUT inválido.</strong> {{ $errorRut }}</span></div> @endif
                        @if ($errorFecha) <div class="fr-field-msg is-danger">⛔ <span><strong>Fecha inválida.</strong> {{ $errorFecha }}</span></div> @endif
                    @enderror

                    {{-- Errores del JSON Cotización relacionados con este campo (validación en vivo, punto 3.5) --}}
                    @if ($json && ! $errorCampo)
                        @foreach ($json['mensajes'] as $mensajeJson)
                            <div class="fr-field-msg {{ $json['nivel'] === 'error' ? 'is-danger' : 'is-warning' }}">{{ $json['nivel'] === 'error' ? '⛔' : '⚠' }} <span>{{ $mensajeJson }}</span></div>
                        @endforeach
                    @elseif ($claseJson === 'fr-json-ok')
                        <div class="fr-field-msg is-ok">✓ <span>Corregido sin errores (falta guardar).</span></div>
                    @endif

                    {{-- Campo repetido (punto 3.3) --}}
                    @if ($duplicado)
                        <div class="fr-field-msg {{ $duplicado['distintos'] ? 'is-danger' : 'is-warning' }}">⧉ <span>{{ $duplicado['texto'] }}</span></div>
                    @endif

                    {{-- RUT de la empresa contra el catálogo de vía de cobro (puntos 3.1 y 3.2) --}}
                    @if ($esRutEmpresa)
                        @php $vc = $viaCobro['resumen']; @endphp
                        @if ($vc['existe'])
                            <div class="fr-field-msg is-ok">✓ <span><strong>Empresa en el catálogo de vía de cobro:</strong>
                                {{ $vc['nombre'] ?? 'sin nombre' }} · {{ count($vc['indices']) }} índice(s): {{ implode(', ', $vc['indices']) }}
                                @if ($vc['indice_escrito'] !== null && ! in_array((int) $vc['indice_escrito'], $vc['indices'], true))
                                    <br><span class="is-danger">⛔ El índice escrito ({{ $vc['indice_escrito'] }}) no existe para esta empresa.</span>
                                @endif
                            </span></div>
                        @elseif ($vc['rut'] !== null)
                            <div class="fr-field-msg is-danger">⛔ <span><strong>RUT no existe en el catálogo de vía de cobro.</strong> Revise el RUT de la empresa: con este valor la cotización no se envía.</span></div>
                        @endif
                    @endif

                    {{-- Previsión Fonasa sin tramo: se pide aquí mismo (punto 1.2) --}}
                    @if ($esPrevision && $salud['falta_tramo'])
                        <div class="fr-field-msg is-danger fr-field-msg-block">
                            ⛔ <span><strong>Previsión Fonasa sin tramo.</strong> La API exige el tramo (A, B, C o D).
                            @unless ($noEditable)
                                <select class="fr-select fr-select-sm mt-1" wire:model.live="tramoNuevo" aria-label="Tramo Fonasa">
                                    <option value="">Elegir tramo Fonasa…</option>
                                    @foreach (\App\Services\FormReader\Cotizacion\PrevisionSalud::TRAMOS as $t)
                                        <option value="{{ $t }}">Tramo {{ $t }}</option>
                                    @endforeach
                                </select>
                            @endunless
                            </span>
                        </div>
                    @elseif ($esTramo && $salud['tramo_no_aplica'])
                        <div class="fr-field-msg is-warning">⚠ <span>La previsión es Isapre: el tramo Fonasa no se envía.</span></div>
                    @endif

                    @if ($campo['is_edited'] && ! $campo['manual'])
                        <div class="fr-field-msg is-edited">✎ Corregido manualmente · lectura original: “{{ \Illuminate\Support\Str::limit($campo['original_value'] ?? '', 80) }}”</div>
                    @elseif ($campo['manual'])
                        <div class="fr-field-msg is-edited">✎ Campo agregado manualmente</div>
                    @elseif ($nivel === 'danger')
                        <div class="fr-field-msg is-danger">
                            ⛔ <span><strong>Lectura poco precisa{{ $campo['legible'] ? '' : ' (ilegible)' }}.</strong> Verifique este valor contra la imagen.
                            @if ($campo['notes']) <br>{{ $campo['notes'] }} @endif</span>
                        </div>
                    @elseif ($nivel === 'warning')
                        <div class="fr-field-msg is-warning">
                            ⚠ <span><strong>Lectura con dudas.</strong> Revise este valor.
                            @if ($campo['notes']) <br>{{ $campo['notes'] }} @endif</span>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        @unless ($noEditable)
            <button type="button" class="fr-btn fr-btn-sm fr-btn-soft-primary mt-1 mb-2" wire:click="agregarCampo()">＋ Agregar campo</button>
        @endunless
    </div>

    @if ($bloqueado)
        <div class="fr-sticky-actions fr-sticky-locked">
            🔒 Documento finalizado: completó sus {{ $revision['requeridas'] }} revisión(es). Sólo visualización.
        </div>
    @elseif ($soloLectura ?? false)
        <div class="fr-sticky-actions fr-sticky-locked">
            🔒 Sólo visualización: para editar, el formulario debe estar tomado por usted (ver el aviso de arriba).
        </div>
    @else
        <div class="fr-sticky-actions fr-sticky-review">
            <textarea class="fr-input fr-review-comment" rows="1" wire:model="comentarioRevision" maxlength="1000"
                      placeholder="Comentario de la revisión {{ $revision['en_curso'] }} (opcional)" aria-label="Comentario de la revisión"></textarea>
            <div class="fr-review-buttons">
                <button type="button" class="fr-btn fr-btn-soft-primary" wire:click="guardar(false)" wire:loading.attr="disabled" wire:target="guardar"
                        @disabled($document->status->isInProgress())>
                    <span wire:loading wire:target="guardar" class="fr-spinner"></span> Guardar cambios
                </button>
                @php
                    $esUltima = $revision['en_curso'] >= $revision['requeridas'];
                    $nBloq = count($validacionJson['bloqueantes'] ?? []);
                    $avisoBloq = $nBloq > 0 ? " ATENCIÓN: el JSON tiene {$nBloq} error(es) bloqueante(s); la cotización NO se enviará a la API Emisión Póliza." : '';
                @endphp
                <button type="button" class="fr-btn fr-btn-success" wire:click="guardar(true)" wire:loading.attr="disabled" wire:target="guardar"
                        @disabled($document->status->isInProgress() || $revision['motivo'])
                        title="{{ $revision['motivo'] ?? ($esUltima ? 'Cierra la última revisión: el documento quedará bloqueado' : 'Cierra su revisión y pasa a la siguiente') }}"
                        @if ($esUltima) wire:confirm="Esta es la última revisión ({{ $revision['en_curso'] }} de {{ $revision['requeridas'] }}). Al cerrarla el documento quedará bloqueado y sólo se podrá visualizar.{{ $avisoBloq }} ¿Continuar?" @endif>
                    ✓ Guardar y marcar revisado
                    <span class="fr-btn-sub">{{ $esUltima ? 'Finaliza' : 'Revisión' }} {{ $revision['en_curso'] }}/{{ $revision['requeridas'] }}</span>
                </button>
            </div>
        </div>
    @endif
</div>
