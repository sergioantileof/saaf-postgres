<div class="inline-block">
    @can('cartolas.crear')
    <a class="btn btn-success-light m-1" href="{{ route('cartolas.show', $value)}}">Ver</a>
    @endcan
    @can('cartolas.editar')
    <a class="btn btn-secondary-light m-1" href="{{ route('cartolas.edit', $value)}}">Editar</a>
    @endcan
    @can('cartolas.usuarios')
    <a class="btn btn-primary-light m-1" href="{{ route('cartolas.edit', $value)}}">Usuarios</a>
    @endcan
</div>