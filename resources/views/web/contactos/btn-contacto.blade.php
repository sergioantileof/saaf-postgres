<div class="inline-block">
    @can('clientes.lateral.contactos.ver')
    <a class="btn btn-success-light m-1" href="{{ route('contactos.show', $value)}}">Ver</a>
    @endcan
    @can('clientes.lateral.contactos.editar')
    <a class="btn btn-secondary-light m-1" href="{{ route('contactos.edit', $value)}}">Editar</a>
    @endcan
</div>