{{--
    Páginas del formulario de un error o aviso del JSON Cotización.
    Parámetro: $paginas (array<int>). Al hacer clic, el visor salta a esa página (data-fr-page).
    Sin páginas (dato que no está en el formulario, como TipoVentaID) no muestra nada.
--}}
@if (! empty($paginas))
    <span class="fr-msg-paginas">
        @foreach ($paginas as $pagina)
            <button type="button" class="fr-page-chip" data-fr-page="{{ (int) $pagina }}" title="Ver la página {{ (int) $pagina }} en la imagen">Pág. {{ (int) $pagina }}</button>
        @endforeach
    </span>
@endif
