<div>
    <div class="d-flex justify-content-left">
        @can('nominas.ver')
            <span class="p-1">
                <a class="btn btn-secondary-light m-1" href="{{ route('cobros.show', $value)}}">Ver</a>
            </span>
        @endcan
        @can('nominas.editar')
            <span class="p-1">
                <a class="btn btn-warning-light m-1" href="{{ route('cobros.edit', $value)}}">Editar</a>
            </span>
        @endcan
        @can('nominas.detalle.subnominas')
            <span class="p-1">
                <a class="btn btn-primary-light m-1" href="{{ route('deudas', $value)}}">Detalle</a>
            </span>
        @endcan
    </div>
    <div class="d-flex justify-content-left">
        @can('nominas.configuracion')
            <span class="p-1">
                <a class="btn btn-danger-light m-1" href="{{ route('cobros.configuracion', $value)}}">Configuración</a>
            </span>
        @endcan
        @can('nominas.procesos')
            <span class="p-1">
                <a class="btn btn-teal-light m-1" href="{{ route('procesos.edit', $value)}}">Procesos</a>
            </span>
        @endcan
    </div>
    <div class="d-flex justify-content-left">
        @can('nominas.subnominas')
            <span class="p-1">
                <a class="btn btn-success-light m-1" href="{{ route('subnominas', $value)}}">Subnóminas</a>
            </span>
        @endcan

        @can('nominas.comunicaciones.ver')
            <span class="p-1">
                <a class="btn btn-secondary-light m-1" href="{{ route('cobros.comunicaciones', $value)}}">Comunicaciones</a>
            </span>
        @endcan
    </div>
    <div class="d-flex justify-content-left">
        @can('nominas.clonar')
            @if($row->columnas_nominas->count() > 0)
                <span class="p-1">
                    <a class="btn btn-primary-light m-1" href="{{route('cobros.nominas.clonar', $value)}}">Clonar Nómina</a>
                </span>
            @endif
        @endcan
    </div>    
    <div class="d-flex justify-content-left">
        @can('nominas.configuracion.clonar')
            @if($row->columnas_nominas->count() > 0)
                <span class="p-1">
                    <a class="btn btn-warning-light m-1" href="{{route('cobros.nominas.configuracion.clonar', $value)}}">Clonar Configuraciones</a>
                </span>
            @endif
        @endcan        
    </div>
    <div class="d-flex justify-content-left">
        @can('nominas.exportar.reporte.default')
            <span class="p-1">
                <a class="btn btn-success-light m-1" href="{{route('agenda.reportes.default.form', $value)}}">Exportar</a>
            </span>
        @endcan
    </div>
</div>