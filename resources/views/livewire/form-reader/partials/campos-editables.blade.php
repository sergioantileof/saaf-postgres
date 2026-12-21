{{--
    Tarjeta de campos transcritos editables (usada por el detalle combinado y por el
    modo "dos pantallas"). Requiere las variables del componente FormDocumentShow:
    $campos, $soloAlertas, $document, $conteo, $umbrales, $bloqueado, $revision,
    $opcionesCatalogo, $catalogoGrande, $validacionJson (errores del JSON Cotización).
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

        {{-- Validación del JSON Cotización con los datos guardados (se actualiza al guardar). --}}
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
                        @foreach ($bloq as $e) <li>{{ $e }}</li> @endforeach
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
                        @foreach ($avis as $e) <li>{{ $e }}</li> @endforeach
                    </ul>
                </details>
            @endif
            <p class="fr-help mb-3">La validación usa los datos guardados: presione "Guardar cambios" para actualizarla.</p>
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
                @endphp
                <div class="fr-field {{ $clase }}" wire:key="campo-{{ $campo['id'] ?? 'nuevo-'.$i }}"
                     data-fr-page="{{ $campo['page'] }}">
                    <div class="fr-field-head">
                        <input type="text" class="fr-field-key" wire:model="campos.{{ $i }}.key" placeholder="Nombre del campo" aria-label="Nombre del campo" @readonly($noEditable)>
                        <button type="button" class="fr-page-chip" data-fr-page="{{ $campo['page'] }}" title="Ver en la imagen">Pág. {{ $campo['page'] }}</button>
                        @if ($pct !== null)
                            <span class="fr-conf" title="Confianza de la lectura">{{ $pct }}%</span>
                        @endif
                        @unless ($noEditable)
                            <button type="button" class="fr-icon-btn" title="Eliminar campo" wire:click="eliminarCampo({{ $i }})">✕</button>
                        @endunless
                    </div>

                    @if ($largo)
                        <textarea class="fr-input" rows="3" wire:model="campos.{{ $i }}.value" aria-label="{{ $campo['key'] }}" @readonly($noEditable)></textarea>
                    @else
                        <input type="text" class="fr-input {{ $errorRut ? 'is-invalid' : '' }}"
                               @if ($esRut) wire:model.blur="campos.{{ $i }}.value" placeholder="12.345.678-9" @else wire:model="campos.{{ $i }}.value" @endif
                               aria-label="{{ $campo['key'] }}" @if ($errorRut) aria-invalid="true" @endif @readonly($noEditable)>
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
                    @enderror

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
