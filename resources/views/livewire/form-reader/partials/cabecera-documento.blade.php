{{--
    Cabecera del documento con acciones (descargas, releer, listado).
    Parámetro $modo: 'combinado' (detalle normal, muestra "Dos pantallas")
                     'editor'    (modo dos pantallas, muestra "Abrir visor" y el estado de la otra ventana;
                                  debe estar dentro de un elemento con x-data="frEmisor").
--}}
<div class="fr-card">
    <div class="fr-card-header">
        <div>
            <h5 class="fr-card-title">{{ $document->form_title ?: 'Detalle de lectura' }}</h5>
            <div class="fr-sub mt-1 fr-indent">
                {{ $document->original_name }}
                · {{ strtoupper($document->extension) }} · {{ $document->page_count }} página(s)
                · Cargado {{ $document->created_at->format('d-m-Y H:i') }}
                @if ($document->processed_at) · Leído {{ $document->processed_at->format('d-m-Y H:i') }} @endif
                @if ($document->reviewed_at) · Última revisión: {{ $document->reviewer?->name ?? '—' }} el {{ $document->reviewed_at->format('d-m-Y H:i') }} @endif
            </div>
        </div>
        <div class="d-flex gap-2 flex-wrap align-items-center">
            <span class="{{ $document->status->badgeClass() }}">{{ $document->status->label() }}
                @if ($document->status->hasData()) · {{ (int) $document->revisiones_cerradas }}/{{ $document->revisionesRequeridas() }} @endif
            </span>
            @if ($bloqueado ?? false) <span class="fr-badge fr-badge-secondary" title="Completó todas sus revisiones">🔒 Sólo lectura</span> @endif
            {{-- Envío de la cotización a la API Emisión Póliza (al cerrar la última revisión). --}}
            @if ($envioCotizacion ?? null)
                <span class="{{ $envioCotizacion->badgeClass() }}"
                      title="{{ $envioCotizacion->created_at?->format('d-m-Y H:i') }} · {{ $envioCotizacion->textoIntento() }}{{ $envioCotizacion->tipoErrorTexto() ? ' · '.$envioCotizacion->tipoErrorTexto() : '' }}{{ $envioCotizacion->mensaje ? ' · '.$envioCotizacion->mensaje : '' }}">
                    ⇪ {{ $envioCotizacion->etiqueta() }}
                </span>
                {{-- Reintento automático programado (5xx o sin conexión, punto 4.1). --}}
                @if ($envioCotizacion->textoReintento())
                    <span class="fr-badge fr-badge-info" title="La plataforma volverá a enviar la cotización automáticamente.">↻ {{ $envioCotizacion->textoReintento() }}</span>
                @endif
            @endif
            @if (($envioHabilitado ?? false) && ! ($envioCotizacion ?? null)?->exitoso())
                <button type="button" class="fr-btn fr-btn-sm fr-btn-soft-primary" wire:click="reenviarCotizacion"
                        wire:loading.attr="disabled" wire:target="reenviarCotizacion"
                        wire:confirm="Se enviará a la API Emisión Póliza el JSON de cotización con los datos actuales del documento. ¿Continuar?"
                        title="Enviar la cotización a la API Emisión Póliza">
                    <span wire:loading.remove wire:target="reenviarCotizacion">⇪ {{ ($envioCotizacion ?? null) ? 'Reenviar a Emisión Póliza' : 'Enviar a Emisión Póliza' }}</span>
                    <span wire:loading wire:target="reenviarCotizacion">Enviando…</span>
                </button>
            @endif
            {{-- Reabrir para corregir (punto 3.4): respuesta 4xx/5xx o no se pudo enviar. Con 2xx no. --}}
            @if (($bloqueado ?? false) && (($envioCotizacion ?? null) ? $envioCotizacion->permiteReabrir() : ($envioHabilitado ?? false)))
                @can('nominas.digitacion.reabrir.formulario')
                    <button type="button" class="fr-btn fr-btn-sm fr-btn-soft-info" wire:click="reabrirParaCorregir"
                            wire:loading.attr="disabled" wire:target="reabrirParaCorregir"
                            wire:confirm="Se anulará la última revisión cerrada y el formulario quedará editable para corregir los errores. Quedará registrado en la bitácora a su nombre. ¿Continuar?"
                            title="Reabrir el formulario para corregir los errores del envío">
                        <span wire:loading.remove wire:target="reabrirParaCorregir">✎ Reabrir para corregir</span>
                        <span wire:loading wire:target="reabrirParaCorregir">Reabriendo…</span>
                    </button>
                @endcan
            @endif
            <a href="{{ route('form-reader.original', $document) }}" class="fr-btn fr-btn-sm fr-btn-soft-secondary">⬇ Original</a>
            @if ($document->json_path)
                <a href="{{ route('form-reader.json', $document) }}" class="fr-btn fr-btn-sm fr-btn-soft-info">⬇ JSON</a>
            @endif
            @if ($document->status->hasData())
                {{-- CSV generado al vuelo: incluye las correcciones guardadas. Abre directo en Excel. --}}
                <a href="{{ route('form-reader.csv', $document) }}" class="fr-btn fr-btn-sm fr-btn-soft-success" title="Descargar los datos transcritos en CSV (Excel)">⬇ CSV</a>
                {{-- JSON con la estructura del modelo de cotización OCR (IDs de catálogo de la tabla auxiliares). --}}
                <a href="{{ route('form-reader.cotizacion', $document) }}" class="fr-btn fr-btn-sm fr-btn-soft-primary" title="Descargar el JSON con la estructura de cotización">⬇ JSON Personalizado</a>
                {{-- El mismo contenido del JSON Personalizado, en Excel (hojas Cotización, Errores y JSON). --}}
                <a href="{{ route('form-reader.cotizacion-excel', $document) }}" class="fr-btn fr-btn-sm fr-btn-soft-success" title="Descargar el JSON Personalizado en Excel">⬇ Excel Personalizado</a>
            @endif
            @unless (($bloqueado ?? false) || ($soloLectura ?? false))
                <button type="button" class="fr-btn fr-btn-sm fr-btn-soft-danger" wire:click="reprocesar"
                        wire:confirm="Se volverá a leer el documento con OCR: se perderán las correcciones manuales y se anularán las revisiones cerradas. ¿Continuar?"
                        @disabled($document->status->isInProgress())>↻ Releer</button>
            @endunless
            @if (($modo ?? 'combinado') === 'editor')
                {{-- Modo dos pantallas: estado de la otra ventana y acciones --}}
                <span class="fr-badge" x-bind:class="claseEstado" x-text="textoEstado"></span>
                <button type="button" class="fr-btn fr-btn-sm fr-btn-soft-info" x-on:click="abrirVisor"
                        data-visor-url="{{ route('form-reader.viewer', $document) }}"
                        data-ventana="fr-visor-{{ $document->uuid }}">🖵 Abrir visor</button>
                <a href="{{ route('form-reader.show', $document) }}" class="fr-btn fr-btn-sm fr-btn-soft-secondary"
                   title="Volver a la vista con imagen y datos en la misma pantalla">▣ Vista combinada</a>
            @else
                {{-- Abre el visor en una ventana nueva y deja sólo el formulario en esta --}}
                <button type="button" class="fr-btn fr-btn-sm fr-btn-soft-primary" x-data="frDosPantallas" x-on:click="abrir"
                        data-visor-url="{{ route('form-reader.viewer', $document) }}"
                        data-form-url="{{ route('form-reader.editor', $document) }}"
                        data-ventana="fr-visor-{{ $document->uuid }}"
                        title="Formulario en esta ventana e imágenes en una ventana nueva (ideal con dos monitores)">⧉ Dos pantallas</button>
            @endif
            <a href="{{ route('form-reader.index') }}" class="fr-btn fr-btn-sm fr-btn-soft-primary">← Listado</a>
        </div>
    </div>
</div>
