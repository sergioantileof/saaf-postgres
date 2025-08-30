<div>
    <div class="d-flex justify-content-left">
        @can('recaudadores.ver')
            <span class="p-1">
                <a class="btn btn-secondary-light m-1" wire:click="formVisualizar({{$value}})">Ver</a>
            </span>
        @endcan
        @can('recaudadores.editar')
            <span class="p-1">
                <a class="btn btn-warning-light m-1" wire:click="formEditar({{$value}})">Editar</a>
            </span>
        @endcan
        @can('recaudadores.configuracion')
            <span class="p-1">
                <a class="btn btn-danger-light m-1" href="{{route('configuracion.columna.nomina', ['rendicion', $value]) }}">Configuración</a>
            </span>
        @endcan
    </div>
    <div class="d-flex justify-content-left">
        @can('recaudadores.configurar.cuadratura')
            <span class="p-1">
                <a class="btn btn-success-light m-1" href="{{route('configuracion.columna.cuadratura', $value) }}">Configurar Cuadratura</a>
            </span>
        @endcan
        @can('recaudadores.configurar.filtros')
            <span class="p-1">
                <a class="btn btn-secondary-light m-1" href="{{route('cobros.configuracion.filtro.listado', [$value, 'tipo=rendicion']) }}">Listado Filtros</a>
            </span>
        @endcan        
    </div>
    <div class="d-flex justify-content-left">
        @can('recaudadores.importar.rendiciones')
            <span class="p-1">
                <a class="btn btn-teal-light m-1" href="{{route('agenda.rendiciones.form', $value) }}">Agendar Importación</a>
            </span>
        @endcan
        @can('recaudadores.importar.rendiciones')
            @if($row->genera_rendicion == 'manual')
                <span class="p-1">
                    <a class="btn btn-primary-light m-1" href="{{route('agenda.rendiciones.manuales.form', $value) }}">Agendar Rendición</a>
                </span>
            @endif
        @endcan
    </div>
</div>