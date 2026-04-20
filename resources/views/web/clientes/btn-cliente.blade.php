<div class="inline-block">
    @can('clientes.ver')
        <a class="btn btn-success-light m-1" href="{{ route('clientes.show', $value)}}">Ver</a>
    @endcan
    
    @can('clientes.editar')
        <a class="btn btn-secondary-light m-1" href="{{ route('clientes.edit', $value)}}">Editar</a>
    @endcan
    
    @can('clientes.configurar.parametros')
        <a class="btn btn-primary-light m-1" href="{{ route('clientes.parametros', $value)}}">Parámetros</a>
        <a class="btn btn-purple-light m-1" href="{{ route('clientes.parametros.codigos', $value)}}">Códigos Asociados</a>
    @endcan

    <br>

    @can('clientes.ver.contactos')
        <a class="btn btn-primary-light m-1" href="{{ route('contactos', [$value, $emp_id])}}">Contactos</a>
    @endcan
    
    @can('clientes.ver.mediospagos')
        <a class="btn btn-warning-light m-1" href="{{ route('clientes.mediospagos', [$value])}}">Medios Pagos</a>
    @endcan
    
    <br>

    @can('clientes.configurar.archivo.salida')
        <a class="btn btn-danger-light m-1" href="{{ route('configuracion.columna.cliente.crear', [$value, 'salida'])}}">Archivo Salida</a>
    @endcan

    @can('clientes.configurar.archivo.respuesta')
        <a class="btn btn-teal-light m-1" href="{{ route('configuracion.columna.cliente.crear', [$value, 'respuesta'])}}">Archivo Respuesta</a>
    @endcan
</div>