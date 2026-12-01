{{--
    Modo "dos pantallas" — ventana 2: visor de imágenes a pantalla completa (sólo lectura).
    Recibe del formulario (otra ventana) la página a mostrar y la orden de recargar.
--}}
<div class="fr-visor-pantalla" @if ($document->status->isInProgress()) wire:poll.5s @endif>
    <div class="fr-visor-barra">
        <div class="fr-visor-titulo">
            <strong>{{ $document->form_title ?: 'Documento' }}</strong>
            <span class="fr-sub">{{ $document->original_name }} · {{ $document->page_count }} página(s)</span>
        </div>
        <span class="fr-sub">Sincronizado con el formulario: al seleccionar un campo, aquí se muestra su página.</span>
    </div>

    @include('livewire.form-reader.partials.visor', [
        'paginas'   => $paginas,
        'pagina'    => 1,
        'sync'      => false,
        'canal'     => 'fr-doc-'.$document->uuid,
        'completo'  => true,
        'enProceso' => $document->status->isInProgress(),
    ])
</div>
