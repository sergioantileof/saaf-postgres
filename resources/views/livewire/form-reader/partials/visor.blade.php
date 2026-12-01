{{--
    Visor de páginas (compatible con la CSP / build CSP de Alpine).
    Lógica en public/vendor/form-reader/form-reader.js (componente "frViewer").

    Parámetros:
      $paginas   colección/array de ['numero' => int, 'url' => string]
      $pagina    página inicial (int)
      $sync      true = sincroniza con la propiedad Livewire $paginaActual
      $enProceso true = muestra "Generando imágenes…" cuando aún no hay páginas
      $canal     (opcional) nombre del canal entre ventanas (modo dos pantallas)
      $completo  (opcional) true = visor a pantalla completa con botón de pantalla completa
--}}
<div class="fr-card fr-viewer {{ ($completo ?? false) ? 'fr-viewer-full' : '' }}"
     wire:key="visor-{{ count($paginas) }}"
     x-data="frViewer"
     data-paginas="{{ json_encode(collect($paginas)->values(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) }}"
     data-pagina="{{ $pagina ?? 1 }}"
     data-sync="{{ ($sync ?? false) ? 'livewire' : 'no' }}"
     @if (! empty($canal)) data-canal="{{ $canal }}" @endif
     x-on:fullscreenchange.document="alCambiarPantalla"
     x-on:fr-page.window="alEvento"
     x-on:focusin.window="alEnfocar"
     x-on:click.window="alEnfocar"
     x-on:fr-visor-recargar.window="recargar"
     x-on:resize.window="aplicar">

    <div class="fr-viewer-toolbar">
        <button type="button" class="fr-btn fr-btn-sm fr-btn-soft-secondary" x-on:click="anterior" x-bind:disabled="noAnterior" title="Página anterior">‹</button>
        <span class="fr-sub" x-text="etiqueta"></span>
        <button type="button" class="fr-btn fr-btn-sm fr-btn-soft-secondary" x-on:click="siguiente" x-bind:disabled="noSiguiente" title="Página siguiente">›</button>
        <span class="fr-sep"></span>
        <button type="button" class="fr-btn fr-btn-sm fr-btn-soft-secondary" x-on:click="alejar" title="Alejar">−</button>
        <span class="fr-sub fr-zoom-label" x-text="porcentaje"></span>
        <button type="button" class="fr-btn fr-btn-sm fr-btn-soft-secondary" x-on:click="acercar" title="Acercar">＋</button>
        <button type="button" class="fr-btn fr-btn-sm fr-btn-soft-secondary" x-on:click="rotar" title="Rotar">⟳</button>
        <button type="button" class="fr-btn fr-btn-sm fr-btn-soft-secondary" x-on:click="ajustar">Ajustar</button>
        <button type="button" class="fr-btn fr-btn-sm fr-btn-soft-secondary ms-auto" x-on:click="recargar" title="Recargar imágenes">↻</button>
        @if ($completo ?? false)
            <button type="button" class="fr-btn fr-btn-sm fr-btn-soft-primary" x-on:click="pantallaCompleta" x-text="textoPantalla">⤢ Pantalla completa</button>
        @endif
        <a class="fr-btn fr-btn-sm fr-btn-soft-info" x-show="hayPaginas" x-bind:href="urlActual" target="_blank" rel="noopener">Abrir ↗</a>
    </div>

    {{-- wire:ignore: Livewire no toca esta zona al actualizar la página, así no se pierden
         la imagen, el zoom ni la rotación que aplica el JS. --}}
    <div class="fr-viewer-stage" wire:ignore x-ref="stage" x-bind:class="claseStage"
         x-on:wheel="rueda"
         x-on:mousedown="iniciarArrastre"
         x-on:mousemove.window="arrastrar"
         x-on:mouseup.window="soltar">
        {{-- La imagen, su tamaño y rotación se aplican desde JS (element.style), permitido por la CSP. --}}
        <img x-ref="img" x-show="hayPaginas" alt="" draggable="false">

        <div class="fr-empty" x-show="sinPaginas">
            @if ($enProceso ?? false)
                <span class="fr-spinner"></span> Generando imágenes del documento…
            @else
                No hay imágenes disponibles.
            @endif
        </div>
    </div>

    <div class="fr-thumbs" x-show="variasPaginas">
        <template x-for="p in miniaturas" x-bind:key="p.numero">
            <button type="button" class="fr-thumb" x-bind:class="p.clase" x-bind:title="p.titulo"
                    x-bind:data-indice="p.indice" x-on:click="seleccionar">
                <img x-bind:src="p.src" loading="lazy" alt="">
            </button>
        </template>
    </div>
</div>
