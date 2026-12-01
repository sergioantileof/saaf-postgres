{{--
    Asociación del campo con su catálogo (tabla auxiliares).
    Variable: $campo con las claves catalogo, catalogo_id, catalogo_glosa, catalogo_metodo.
--}}
@if (! empty($campo['catalogo']))
    @if ($campo['catalogo_id'] !== null)
        <div class="fr-cat {{ $campo['catalogo_metodo'] === 'similitud' ? 'is-aprox' : 'is-ok' }}"
             title="Catálogo {{ $campo['catalogo'] }} · coincidencia {{ $campo['catalogo_metodo'] }}">
            <span class="fr-cat-nombre">{{ $campo['catalogo'] }}</span>
            <span class="fr-cat-id">ID {{ $campo['catalogo_id'] }}</span>
            <span class="fr-cat-glosa">{{ $campo['catalogo_glosa'] }}</span>
            @if ($campo['catalogo_metodo'] === 'similitud')
                <span class="fr-cat-nota">aproximado, verifique</span>
            @endif
        </div>
    @elseif ($campo['catalogo_metodo'] === 'sin_coincidencia')
        <div class="fr-cat is-none" title="El valor no se encontró en el catálogo {{ $campo['catalogo'] }}">
            <span class="fr-cat-nombre">{{ $campo['catalogo'] }}</span>
            <span class="fr-cat-glosa">Sin coincidencia en el catálogo</span>
        </div>
    @endif
@endif
