<div class="inline-block">
    @can('empresas.ver')
    <a class="btn btn-success-light m-1" href="{{ route('empresas.show', $value)}}">Ver</a>
    @endcan
    @can('empresas.editar')
    <a class="btn btn-secondary-light m-1" href="{{ route('empresas.edit', $value)}}">Editar</a>
    @endcan
    @can('empresas.ver.nominas')
    <a class="btn btn-primary-light m-1" href="{{ route('cobros', $value)}}">Cobros</a>
    @endcan
    @can('empresas.ver.clientes')
    <a class="btn btn-warning-light m-1" href="{{ route('clientes', $value)}}">Clientes</a>
    @endcan
</div>