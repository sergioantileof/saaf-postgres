<div class="inline-block">
    @can('usuarios.ver')
    <a class="btn btn-success-light m-1" href="{{ route('users.show', $value)}}">Ver</a>
    @endcan

    @can('usuarios.editar')
    <a class="btn btn-secondary-light m-1" href="{{ route('users.edit', $value)}}">Editar</a>
    @endcan
    <!--
    <a class="btn btn-secondary" href="{{ route('users.accesos', $value)}}">Accesos</a>
    <a class="btn btn-secondary" href="{{ route('users.menus', $value)}}">Menu</a>
    -->
</div>