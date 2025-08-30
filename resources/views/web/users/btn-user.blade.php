<div class="inline-block">
    @can('usuarios.ver')
        <a class="btn btn-success-light m-1" href="{{ route('users.show', $value)}}" title="Ver detalle del usuario">Ver</a>
    @endcan

    @can('usuarios.editar')
        <a class="btn btn-secondary-light m-1" href="{{ route('users.edit', $value)}}" title="Modificar atributos del usuario">Editar</a>
    @endcan

    @can('usuarios.asignar.codigos')
        <a class="btn btn-primary-light m-1" href="{{ route('users.codigos', $value)}}" title="Asignar rut y código para visualizar información">Filtro Cartera</a>
    @endcan

</div>