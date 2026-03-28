<div>
    <div class="btn-group my-3">
        <button type="button" class="btn btn-secondary-light py-2">Elige una acción</button>
        <button type="button" class="btn btn-secondary dropdown-toggle dropdown-toggle-split me-2" data-bs-toggle="dropdown" aria-expanded="false">
            <span class="visually-hidden">Elegir...</span>
        </button>
        <ul class="dropdown-menu dropmenu-item-success">

            @can('nominas.ver')
                <li><a class="dropdown-item" href="{{ route('cobros.show', $value)}}">Ver</a></li>
            @endcan

            @can('nominas.editar')
                <li><a class="dropdown-item" href="{{ route('cobros.edit', $value)}}">Editar</a></li>
            @endcan

            @can('nominas.detalle.subnominas')
                <li><a class="dropdown-item" href="{{ route('deudas', $value)}}">Detalle</a></li>
            @endcan

            <li><hr class="dropdown-divider"></li>            

            @can('nominas.configuracion')
                <li><a class="dropdown-item" href="{{ route('cobros.configuracion', $value)}}">Configuración</a></li>
            @endcan

            @can('nominas.procesos')
                <li><a class="dropdown-item" href="{{ route('procesos.edit', $value)}}">Procesos</a></li>
            @endcan
            
            <li><hr class="dropdown-divider"></li>

            @can('nominas.subnominas')
                <li><a class="dropdown-item" href="{{ route('subnominas', $value)}}">Subnóminas</a></li>
            @endcan

            @can('nominas.comunicaciones.ver')
                <li><a class="dropdown-item" href="{{ route('cobros.comunicaciones', $value)}}">Comunicaciones</a></li>
            @endcan

            <li><hr class="dropdown-divider"></li>            

            @can('nominas.clonar')
                @if($row->columnas_nominas->count() > 0)
                    <li><a class="dropdown-item" href="{{route('cobros.nominas.clonar', $value)}}">Clonar Nómina</a></li>
                @endif
            @endcan

            @can('nominas.configuracion.clonar')
                @if($row->columnas_nominas->count() > 0)
                    <li><a class="dropdown-item" href="{{route('cobros.nominas.configuracion.clonar', $value)}}">Clonar Configuraciones</a></li>
                @endif
            @endcan        

            <li><hr class="dropdown-divider"></li>            
            
            @can('nominas.exportar.reporte.default')
                <li><a class="dropdown-item" href="{{route('agenda.reportes.default.form', $value)}}">Exportar</a></li>
            @endcan
        </ul>
    </div>
</div>