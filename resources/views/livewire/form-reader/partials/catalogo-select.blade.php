{{--
    Selección manual del dato de catálogo de un campo.
    Variables: $i (índice del campo), $campo, $opciones [ID => texto], $grande (catálogo con buscador).
    El valor elegido se guarda al presionar "Guardar cambios" o "Guardar y marcar revisado".
--}}
<div class="fr-cat-select">
    <label class="fr-cat-label" for="fr-cat-{{ $i }}">Dato de catálogo · {{ $campo['catalogo'] }}</label>

    @if ($grande)
        <input type="search" class="fr-input fr-input-sm" wire:model.live.debounce.400ms="filtroCatalogo.{{ $i }}"
               placeholder="Escriba al menos 2 caracteres para buscar (RUT, nombre…)" aria-label="Buscar en {{ $campo['catalogo'] }}">
    @endif

    <select id="fr-cat-{{ $i }}" class="fr-select fr-select-sm" wire:model="campos.{{ $i }}.catalogo_id">
        <option value="">— Automático (según el valor transcrito) —</option>
        @foreach ($opciones as $id => $texto)
            <option value="{{ $id }}" wire:key="cat-{{ $i }}-{{ $id }}">{{ $texto }} · ID {{ $id }}</option>
        @endforeach
    </select>

    @if ($grande && count($opciones) <= 1 && mb_strlen(trim($filtroCatalogo[$i] ?? '')) < 2)
        <div class="fr-help">Catálogo extenso: use el buscador para ver alternativas.</div>
    @elseif ($grande && count($opciones) >= 50)
        <div class="fr-help">Se muestran las primeras 50 coincidencias; afine la búsqueda.</div>
    @endif
    @if ($campo['catalogo_metodo'] === \App\Services\FormReader\Catalogos\FormCatalogResolver::MANUAL)
        <div class="fr-cat-manual">✎ Dato de catálogo elegido manualmente</div>
    @endif
    @error("campos.$i.catalogo_id") <div class="fr-invalid">{{ $message }}</div> @enderror
</div>
