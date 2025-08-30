<div class="inline-block">
    @can('nominas.deuda.ver.detalle')
        <a href="{{ route('deudas.show', $value)}}" class="btn btn-success-light m-1">Ver</a>
    @endcan
    @can('nominas.deuda.editar.detalle')
    <a href="{{ route('deudas.edit', $value)}}" class="btn btn-warning-light m-1">Editar</a>
    @endcan
    @can('nominas.deuda.ver.detalle.bitacora')
    <a href="{{route('bitacoras.show', $value)}}" class="btn btn-secondary-light m-1">Bitácora</a>
    @endcan
    @can('nominas.deuda.ver.imagenes')
        <a href="{{route('deudas.imagenes', $value)}}" class="btn btn-primary-light m-1">Imágenes</a>
    @endcan
</div>