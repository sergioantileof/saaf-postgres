<div>
    <div class="row mb-3 border rounded-lg">
        <div class="col-xl-2 my-2">
            <label for="titulo" class="form-label">Título</label>
            <input type="text" class="form-control" wire:model.live="titulo" placeholder="Título">
        </div>
    </div>

    <div class="row my-3">
        <div class="table-responsive">
            <table class="table text-nowrap table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Título</th>
                        <th>Desde</th>
                        <th>Hasta</th>
                        <th>Immportar</th>
                        <th>Formato</th>
                        <th>Categoría</th>
                        <th>Respuesta</th>
                        <th>Reintento</th>
                        <th>Agrupa</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($nominas as $nomina)
                        <tr scope="row">
                            <td>{{$nomina->id}}</td>
                            <td>{{ucwords($nomina->titulo)}}</td>
                            <td>{{ucwords($nomina->desde)}}</td>
                            <td>{{ucwords($nomina->hasta)}}</td>
                            <td>{{ucwords($nomina->importar)}}</td>
                            <td>{{ucwords($nomina->importar_formato)}}</td>
                            <td>{{ucwords($nomina->categoria)}}</td>
                            <td>{{ucwords($nomina->respuesta)}}</td>
                            <td>{{ucwords($nomina->reintento)}}</td>
                            <td>{{ucwords($nomina->agrupa)}}</td>
                            <td>
                                <div class="btn-group my-3">
                                    <button type="button" class="btn btn-secondary-light py-2">Elige una acción</button>
                                    <button type="button" class="btn btn-secondary dropdown-toggle dropdown-toggle-split me-2" data-bs-toggle="dropdown" aria-expanded="false">
                                        <span class="visually-hidden">Elegir...</span>
                                    </button>
                                    <ul class="dropdown-menu dropmenu-item-success">

                                        @can('nominas.ver')
                                            <li><a class="dropdown-item" href="{{ route('cobros.show', $nomina->id)}}">Ver</a></li>
                                        @endcan

                                        @can('nominas.editar')
                                            <li><a class="dropdown-item" href="{{ route('cobros.edit', $nomina->id)}}">Editar</a></li>
                                        @endcan

                                        @can('nominas.detalle.subnominas')
                                            <li><a class="dropdown-item" href="{{ route('deudas', $nomina->id)}}">Detalle</a></li>
                                        @endcan

                                        <li><hr class="dropdown-divider"></li>            

                                        @can('nominas.configuracion')
                                            <li><a class="dropdown-item" href="{{ route('cobros.configuracion', $nomina->id)}}">Configuración</a></li>
                                        @endcan

                                        @can('nominas.procesos')
                                            <li><a class="dropdown-item" href="{{ route('procesos.edit', $nomina->id)}}">Procesos</a></li>
                                        @endcan
                                        
                                        <li><hr class="dropdown-divider"></li>

                                        @can('nominas.subnominas')
                                            <li><a class="dropdown-item" href="{{ route('subnominas', $nomina->id)}}">Subnóminas</a></li>
                                        @endcan

                                        @can('nominas.comunicaciones.ver')
                                            <li><a class="dropdown-item" href="{{ route('cobros.comunicaciones', $nomina->id)}}">Comunicaciones</a></li>
                                        @endcan

                                        <li><hr class="dropdown-divider"></li>            

                                        @can('nominas.clonar')
                                            @if($nomina->columnas_nominas->count() > 0)
                                                <li><a class="dropdown-item" href="{{route('cobros.nominas.clonar', $nomina->id)}}">Clonar Nómina</a></li>
                                            @endif
                                        @endcan

                                        @can('nominas.configuracion.clonar')
                                            <li><a class="dropdown-item" href="{{route('cobros.nominas.configuracion.clonar', $nomina->id)}}">Clonar Configuraciones</a></li>
                                        @endcan        

                                        <li><hr class="dropdown-divider"></li>            
                                        
                                        @can('nominas.exportar.reporte.default')
                                            <li><a class="dropdown-item" href="{{route('agenda.reportes.default.form', $nomina->id)}}">Exportar</a></li>
                                        @endcan
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if($nominas->hasPages())
                <div class="row pt-3">{{$nominas->links()}}</div>
            @endif
        </div>
    </div>
    @push('js')
        <script>
            Livewire.on('alerta', function(msj){
                Swal.fire('Mensaje', msj.titulo, 'info')
            });
            Livewire.on('modal', function(msj){
                $('#'+msj.id).modal(msj.estado);
            });
        </script>
    @endpush
</div>