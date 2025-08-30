<div class="inline-block">
    <!--
    can('usuarios.roles.editar')
        <a class="btn btn-secondary-light m-1" href="route('users.edit', $value)}}">Editar</a>
    endcan
    -->
    @can('usuarios.roles.permisos.ver')
        <a class="btn btn-success-light m-1" href="{{ route('roles.permisos.accesos', $value)}}">Ver Permisos</a>
    @endcan
</div>