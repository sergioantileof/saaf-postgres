{{-- Seguimiento de los envíos a la API Emisión Póliza (form_cotizacion_envios) --}}
<div>
    @assets
        <link rel="stylesheet" href="{{ asset('vendor/form-reader/form-reader.css') }}?v={{ @filemtime(public_path('vendor/form-reader/form-reader.css')) }}">
    @endassets

    @include('livewire.form-reader.partials.page-title', ['titulo' => 'Envíos a la API Emisión Póliza', 'migas' => ['Emisión Póliza']])

    {{-- Resultado de la última acción --}}
    @if ($aviso)
        <div class="fr-alert fr-alert-{{ $aviso['tipo'] }}" style="display:block">
            <div class="d-flex justify-content-between gap-2">
                <span>{{ $aviso['texto'] }}</span>
                <button type="button" class="fr-icon-btn" wire:click="cerrarAviso" title="Cerrar">✕</button>
            </div>
        </div>
    @endif

    @unless ($tablaLista)
        <div class="fr-alert fr-alert-danger fr-alert-block">
            No se pudo consultar la tabla <code>form_cotizacion_envios</code>. Ejecute <code>php artisan migrate</code>.
        </div>
    @endunless

    {{-- Estado de la integración --}}
    <div class="fr-card mb-3">
        <div class="fr-card-header">
            <h5 class="fr-card-title">Configuración de la integración</h5>
            @if (! $api['habilitado'])
                <span class="fr-badge fr-badge-secondary">⏸ Deshabilitada</span>
            @elseif ($api['problema'])
                <span class="fr-badge fr-badge-danger">⛔ Con problemas</span>
            @else
                <span class="fr-badge fr-badge-success">✓ Activa</span>
            @endif
        </div>
        <div class="fr-card-body">
            <dl class="fr-dl">
                <dt>Envío habilitado</dt>
                <dd>{{ $api['habilitado'] ? 'Sí' : 'No — los documentos finalizados quedan "No enviado" (api.habilitado = false).' }}</dd>
                <dt>Modo</dt>
                <dd>{{ $api['modo'] === 'cola' ? 'En cola (worker form-reader)' : 'Al guardar (síncrono)' }} · reintentos ante 5xx/sin conexión: {{ $api['reintentos'] }}
                    @if ($api['reintentos'] > 0) (esperas: {{ $api['espera_reintentos'] ?? '—' }}) @endif</dd>
                <dt>Tiempos de espera</dt>
                <dd>conexión {{ $api['connect_timeout'] ?? 10 }} s · respuesta {{ $api['timeout'] ?? 30 }} s</dd>
                <dt>Con errores bloqueantes</dt>
                <dd>{{ $api['enviar_con_errores'] ? 'Se envía igual' : 'No se envía (queda "No enviado" con el detalle)' }}</dd>
                <dt>Bóveda</dt>
                <dd>{{ $api['boveda_id'] ?? '—' }}</dd>
                <dt>URL</dt>
                <dd>{{ $api['url'] ?? '—' }}</dd>
                @if ($api['problema'])
                    <dt>Problema</dt>
                    <dd class="text-danger">{{ $api['problema'] }}</dd>
                @endif
            </dl>
        </div>
    </div>

    {{-- Resumen: estado del último intento de cada documento (clic = filtrar) --}}
    <div class="fr-stats">
        @php
            $tarjetas = [
                ['', 'Documentos', $resumen->sum(), 'primary', '∑'],
                [\App\Models\FormCotizacionEnvio::ENVIADO, 'Enviados', $resumen['enviado'] ?? 0, 'success', '✓'],
                [\App\Models\FormCotizacionEnvio::RECHAZADO, 'Rechazados', $resumen['rechazado'] ?? 0, 'danger', '×'],
                [\App\Models\FormCotizacionEnvio::ERROR, 'Con error', $resumen['error'] ?? 0, 'warning', '!'],
                [\App\Models\FormCotizacionEnvio::OMITIDO, 'No enviados', $resumen['omitido'] ?? 0, 'secondary', '⏸'],
            ];
        @endphp
        @foreach ($tarjetas as [$filtro, $label, $valor, $color, $icono])
            <button type="button" class="fr-stat fr-stat-btn @if ($estado === $filtro) is-active @endif"
                    wire:click="filtrarEstado('{{ $filtro }}')" title="Estado del último intento de cada documento">
                <div class="fr-stat-icon fr-badge-{{ $color }}">{{ $icono }}</div>
                <div class="text-start">
                    <div class="fr-stat-value">{{ number_format($valor, 0, ',', '.') }}</div>
                    <div class="fr-stat-label">{{ $label }}</div>
                </div>
            </button>
        @endforeach
        @if ($revisadosSinEnvio !== null)
            <div class="fr-stat" title="Documentos con todas sus revisiones cerradas y sin ningún envío exitoso. Se pueden enviar con: php artisan form-reader:emision-poliza-enviar --pendientes">
                <div class="fr-stat-icon fr-badge-info">⌛</div>
                <div class="text-start">
                    <div class="fr-stat-value">{{ number_format($revisadosSinEnvio, 0, ',', '.') }}</div>
                    <div class="fr-stat-label">Revisados sin envío exitoso</div>
                </div>
            </div>
        @endif
    </div>

    <div class="fr-card">
        <div class="fr-card-header">
            <h5 class="fr-card-title">Intentos de envío</h5>
            <a href="{{ route('form-reader.index') }}" class="fr-btn fr-btn-soft-info">Ver documentos →</a>
        </div>

        <div class="fr-card-body">
            {{-- Filtros --}}
            <form wire:submit="filtrar" class="fr-filters mb-3">
                <div>
                    <input type="text" wire:model="buscar" class="fr-input" placeholder="Archivo, ID documento, GUID o mensaje…">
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
                        @foreach ($origenes as $valor => $label)
                            <option value="{{ $valor }}">{{ $label }}</option>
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
            <label class="fr-sub d-inline-flex align-items-center gap-1 mb-2">
                <input type="checkbox" wire:model.live="soloUltimo"> Mostrar sólo el último intento de cada documento
            </label>

            {{-- Tabla --}}
            <div class="fr-table-wrap">
                <table class="fr-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Fecha</th>
                            <th>Documento</th>
                            <th>Origen</th>
                            <th>Usuario</th>
                            <th>Resultado</th>
                            <th>Motivo / respuesta</th>
                            <th class="text-center">Avisos JSON</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    {{-- Un <tbody> por envío: agrupa la fila y su detalle expandible. --}}
                    @forelse ($envios as $envio)
                        @php
                            $esUltimo = ($ultimoPorDocumento[$envio->form_document_id] ?? null) == $envio->id;
                            $puedeReenviar = $esUltimo && $api['habilitado'] && ! $envio->exitoso()
                                && $envio->document && $envio->document->estaBloqueado();
                            $puedeReabrir = $esUltimo && $envio->permiteReabrir() && $envio->document && $envio->document->estaBloqueado();
                            $json = $envio->payload ? json_decode($envio->payload, true) : null;
                            $respuesta = $envio->respuesta;
                            $respuestaJson = $respuesta ? json_decode($respuesta, true) : null;
                        @endphp
                        <tbody x-data="frToggle" wire:key="env-{{ $envio->id }}" class="fr-tbody-row">
                            <tr>
                                <td>{{ $envio->id }}</td>
                                <td style="white-space:nowrap">{{ $envio->created_at?->format('d-m-Y H:i:s') }}</td>
                                <td>
                                    @if ($envio->document)
                                        <span class="fr-file-name" title="{{ $envio->document->original_name }}">{{ $envio->document->original_name }}</span>
                                        <span class="fr-sub">ID {{ $envio->form_document_id }}</span>
                                    @else
                                        <span class="fr-sub">Documento {{ $envio->form_document_id }} (eliminado)</span>
                                    @endif
                                </td>
                                <td><span class="fr-sub">{{ $origenes[$envio->origen] ?? $envio->origen }}</span></td>
                                <td><span class="fr-sub">{{ $envio->user?->name ?? ($envio->origen === 'reintento' || $envio->origen === 'comando' ? 'Sistema' : '—') }}</span></td>
                                <td style="white-space:nowrap">
                                    <span class="{{ $envio->badgeClass() }}">{{ $estados[$envio->estado] ?? $envio->estado }}</span>
                                    @if ($envio->http_status)
                                        <div class="fr-sub">HTTP {{ $envio->http_status }}@if ($envio->duracion_ms) · {{ number_format($envio->duracion_ms / 1000, 1, ',', '.') }} s @endif</div>
                                    @endif
                                    <div class="fr-sub">{{ $envio->textoIntento() }}</div>
                                    @if ($esUltimo && $envio->textoReintento())
                                        <div class="fr-sub text-info" title="Reintento automático programado">↻ {{ $envio->textoReintento() }}</div>
                                    @endif
                                </td>
                                <td>
                                    @if ($envio->tipoErrorTexto())
                                        <div class="fr-sub"><strong>{{ $envio->tipoErrorTexto() }}</strong></div>
                                    @endif
                                    <div class="fr-sub" style="max-width:340px" title="{{ $envio->mensaje }}">{{ \Illuminate\Support\Str::limit($envio->mensaje ?: '—', 110) }}</div>
                                    @if (! empty($envio->detalle_errores))
                                        <div class="fr-sub">{{ count($envio->detalle_errores) }} error(es) informados · ver Detalle</div>
                                    @endif
                                </td>
                                <td class="text-center">{{ $envio->errores_json ?: '—' }}</td>
                                <td class="text-end" style="white-space:nowrap">
                                    <button type="button" class="fr-btn fr-btn-sm fr-btn-soft-secondary" x-on:click="alternar"
                                            x-text="etiqueta">Detalle</button>
                                    @if ($envio->document)
                                        <a href="{{ route('form-reader.show', $envio->document) }}" class="fr-btn fr-btn-sm fr-btn-soft-primary">Documento →</a>
                                    @endif
                                    @if ($puedeReabrir)
                                        @can('nominas.digitacion.reabrir.formulario')
                                            <button type="button" class="fr-btn fr-btn-sm fr-btn-soft-info"
                                                    wire:click="reabrir({{ $envio->id }})" wire:loading.attr="disabled" wire:target="reabrir({{ $envio->id }})"
                                                    wire:confirm="Se anulará la última revisión cerrada y el formulario quedará editable para corregir los errores. Quedará registrado en la bitácora a su nombre. ¿Continuar?">
                                                <span wire:loading wire:target="reabrir({{ $envio->id }})" class="fr-spinner"></span>
                                                ✎ Reabrir para corregir
                                            </button>
                                        @endcan
                                    @endif
                                    @if ($puedeReenviar)
                                        <button type="button" class="fr-btn fr-btn-sm fr-btn-soft-danger"
                                                wire:click="reenviar({{ $envio->id }})" wire:loading.attr="disabled" wire:target="reenviar({{ $envio->id }})"
                                                wire:confirm="Se armará de nuevo el JSON con los datos actuales del documento y se enviará a la API Emisión Póliza. ¿Continuar?">
                                            <span wire:loading wire:target="reenviar({{ $envio->id }})" class="fr-spinner"></span>
                                            ⇪ Reenviar
                                        </button>
                                    @endif
                                </td>
                            </tr>
                            {{-- Detalle: motivo completo, respuesta de la API y JSON enviado --}}
                            <tr x-show="abierto" x-cloak class="fr-detail-row">
                                <td colspan="9">
                                    <dl class="fr-dl">
                                        <dt>GUID (IdentificadorExterno)</dt><dd>{{ $envio->identificador_externo }}</dd>
                                        <dt>Intento</dt>
                                        <dd>{{ $envio->textoIntento() }} · {{ $origenes[$envio->origen] ?? $envio->origen }}
                                            @if ($envio->duracion_ms) · duración {{ number_format($envio->duracion_ms / 1000, 1, ',', '.') }} s @endif
                                            @if ($envio->textoReintento()) <br>↻ {{ $envio->textoReintento() }} @endif</dd>
                                        <dt>Tipo de error</dt><dd>{{ $envio->tipoErrorTexto() ?? ($envio->exitoso() ? '— (sin error)' : '—') }}</dd>
                                        <dt>Motivo / ReasonPhrase</dt><dd style="white-space:pre-wrap">{{ $envio->mensaje ?: '—' }}</dd>
                                        <dt>Errores informados</dt>
                                        <dd>
                                            @if (! empty($envio->detalle_errores))
                                                <ul class="fr-retry-list">
                                                    @foreach ($envio->detalle_errores as $error) <li>{{ $error }}</li> @endforeach
                                                </ul>
                                            @else
                                                —
                                            @endif
                                        </dd>
                                        <dt>Respuesta de la API</dt>
                                        <dd>
                                            @if ($respuesta)
                                                <pre class="mb-0" style="max-height:260px;overflow:auto;white-space:pre-wrap">{{ is_array($respuestaJson) ? json_encode($respuestaJson, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : $respuesta }}</pre>
                                            @else
                                                — (no hubo respuesta: no se llegó a llamar a la API o no hubo conexión)
                                            @endif
                                        </dd>
                                        <dt>JSON enviado</dt>
                                        <dd>
                                            @if (is_array($json))
                                                <pre class="mb-0" style="max-height:360px;overflow:auto">{{ json_encode($json, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</pre>
                                            @else
                                                —
                                            @endif
                                        </dd>
                                    </dl>
                                </td>
                            </tr>
                        </tbody>
                    @empty
                        <tbody><tr><td colspan="9" class="fr-empty">No hay envíos que coincidan con los filtros.</td></tr></tbody>
                    @endforelse
                </table>
            </div>

            <div class="mt-3">{{ $envios->links() }}</div>
        </div>
    </div>
</div>
