<div class="inline-block">
    @can('recaudacion.glosa.editar')
    <button class="btn btn-secondary-light m-1" wire:click="editGlosa({{$value}})">Editar</button>
    @endcan
</div>