<div>

    <div class="row my-3">
        <div class="table-responsive">
            <table class="table text-nowrap table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Recaudador</th>
                        <th>Formato</th>
                        <th>Delimitador</th>
                        <th>Fila Inicio</th>
                        <th>Unión</th>
                        <th>Rendición</th>
                        <th>Rendición</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rendicionesRecaudadores as $rendicionRecaudador)
                        <tr scope="row">
                            <td>{{$rendicionRecaudador->id}}</td>
                            <td>{{ucwords($rendicionRecaudador->glosa)}}</td>
                            <td>{{ucwords($rendicionRecaudador->recaudador->razon_social)}}</td>
                            <td>{{ucwords($rendicionRecaudador->formato)}}</td>
                            <td>{{ucwords($rendicionRecaudador->delimitador)}}</td>
                            <td>{{ucwords($rendicionRecaudador->fila_inicio)}}</td>
                            <td>{{ucwords($rendicionRecaudador->union)}}</td>
                            <td>{{ucwords($rendicionRecaudador->genera_rendicion)}}</td>
                            <td>{{ucwords($rendicionRecaudador->titulo)}}</td>
                            <td>{{ucwords($rendicionRecaudador->estado->titulo)}}</td>
                            <td>
                                <div class="d-flex justify-content-left">
                                    @can('recaudadores.ver')
                                        <span class="p-1">
                                            <a class="btn btn-secondary-light m-1" wire:click="formVisualizar({{$rendicionRecaudador->id}})">Ver</a>
                                        </span>
                                    @endcan
                                    @can('recaudadores.editar')
                                        <span class="p-1">
                                            <a class="btn btn-warning-light m-1" wire:click="formEditar({{$rendicionRecaudador->id}})">Editar</a>
                                        </span>
                                    @endcan
                                    @can('recaudadores.configuracion')
                                        <span class="p-1">
                                            <a class="btn btn-danger-light m-1" href="{{route('configuracion.columna.nomina', ['rendicion', $rendicionRecaudador->id]) }}">Configuración</a>
                                        </span>
                                    @endcan
                                </div>
                                <div class="d-flex justify-content-left">
                                    @can('recaudadores.configurar.cuadratura')
                                        <span class="p-1">
                                            <a class="btn btn-success-light m-1" href="{{route('configuracion.columna.cuadratura', $rendicionRecaudador->id) }}">Configurar Cuadratura</a>
                                        </span>
                                    @endcan
                                    @can('recaudadores.configurar.filtros')
                                        <span class="p-1">
                                            <a class="btn btn-secondary-light m-1" href="{{route('cobros.configuracion.filtro.listado', [$rendicionRecaudador->id, 'tipo=rendicion']) }}">Listado Filtros</a>
                                        </span>
                                    @endcan
                                </div>
                                <div class="d-flex justify-content-left">
                                    @can('recaudadores.importar.rendiciones')
                                        <span class="p-1">
                                            <a class="btn btn-teal-light m-1" href="{{route('agenda.rendiciones.form', $rendicionRecaudador->id) }}">Agendar Importación</a>
                                        </span>
                                    @endcan
                                    @can('recaudadores.importar.rendiciones')
                                        @if($rendicionRecaudador->genera_rendicion == 'manual')
                                            <span class="p-1">
                                                <a class="btn btn-primary-light m-1" href="{{route('agenda.rendiciones.manuales.form', $rendicionRecaudador->id) }}">Agendar Rendición</a>
                                            </span>
                                        @endif
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    
    <div wire:ignore.self class="modal fade" id="editarRendicionRecaudadorModal" tabindex="-1" aria-labelledby="editarRendicionRecaudadorModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="editarRendicionRecaudadorModalLabel">
                        Rendición Recaudador {{$disabled}}
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="actualizar">
                    <div class="modal-body">
                        <div class="container">
                            <div class="row my-2">
                                <div class="col-4 my-3">
                                    <label for="recaudador_id" class="form-label">Recaudador</label>
                                    <select class="form-select" wire:model="recaudador_id" required {{$disabled}}>
                                        <option value="">Elegir...</option>
                                        @foreach ($recaudadores as $recaudador)
                                        <option value="{{$recaudador->id}}">{{ucwords($recaudador->razon_social)}}</option>                                            
                                        @endforeach
                                    </select>
                                    @error('recaudador_id')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-4 my-3">
                                    <label for="disco_id" class="form-label">Disco</label>
                                    <select class="form-select" wire:model="disco_id" required {{$disabled}}>
                                        <option value="">Elegir...</option>
                                        @foreach ($discos as $disco)
                                            <option value="{{$disco->id}}">{{ucwords($disco->id)}} - {{ucwords($disco->driver)}} - {{ucwords($disco->ruta)}}</option>                                            
                                        @endforeach
                                    </select>
                                    @error('disco_id')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-4 my-3">
                                    <label for="titulo" class="form-label">Título</label>
                                    <input type="text" class="form-control" placeholder="Título" wire:model="titulo" {{$disabled}}>
                                    @error('titulo')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-4 my-3">
                                    <label for="validacion" class="form-label">Tipo de Validación</label>
                                    <select class="form-select" wire:model="validacion" required {{$disabled}}>
                                        <option value="">Elegir...</option>
                                        <option value="archivo">Archivo Completo</option>
                                        <option value="inicio">Inicio del Nombre</option>
                                    </select>
                                    @error('validacion')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>                                
                                <div class="col-12 my-3">
                                    <label for="archivo" class="form-label">Nombre del Archivo / Inico del Nombre</label>
                                    <input type="text" class="form-control" placeholder="Nombre del Archivo" wire:model="archivo" {{$disabled}}>
                                    @error('archivo')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-4 my-3">
                                    <label for="formato" class="form-label">Formato</label>
                                    <select class="form-select" wire:model="formato" required {{$disabled}}>
                                        <option value="">Elegir...</option>
                                        <option value="excel">Excel</option>
                                        <option value="csv">CSV</option>
                                        <option value="txt">TXT</option>
                                    </select>
                                    @error('formato')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-4 my-3">
                                    <label for="delimitador" class="form-label">Delimitador</label>
                                    <select class="form-select" wire:model="delimitador" required {{$disabled}}>
                                        <option value="">Elegir...</option>
                                        <option value="sin delimitador">Sin Delimitador</option>
                                        <option value="punto coma">Punto Coma</option>
                                        <option value="coma">Coma</option>
                                        <option value="ancho fijo">Ancho Fijo</option>
                                    </select>
                                    @error('delimitador')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-4 my-3">
                                    <label for="fila_inicio" class="form-label">Fila Inicio</label>
                                    <input type="number" class="form-control" placeholder="Fila Inicio" wire:model="fila_inicio" {{$disabled}}>
                                    @error('fila_inicio')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>                                
                                <div class="col-12 my-3">
                                    <label for="observacion" class="form-label">Observación</label>
                                    <input type="text" class="form-control" placeholder="Observación" wire:model="observacion" {{$disabled}}>
                                    @error('observacion')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-4 my-3">
                                    <label for="key_agenda_proceso" class="form-label">Key Agenda Procesos</label>
                                    <select class="form-select" wire:model="key_agenda_proceso" required {{$disabled}}>
                                        <option value="">Elegir...</option>
                                        <option value="importar-rendicion-dinamica">importar-rendicion-dinamica</option>
                                        <option value="importar-reporte-remuneraciones">importar-reporte-remuneraciones</option>
                                        <option value="importar-reporte-cca">importar-reporte-cca</option>
                                    </select>
                                    @error('key_agenda_proceso')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-4 my-3">
                                    <label for="estado_id" class="form-label">Estado</label>
                                    <select class="form-select" name="estado_id" wire:model="estado_id" required {{$disabled}}>
                                        <option value="1">Activo</option>
                                        <option value="2">Inactivo</option>
                                    </select>
                                    @error('estado_id')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>                                
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary" wire:click="actualizar" wire:loading.attr="disabled" wire:target="actualizar" >Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="visualizarRendicionRecaudadorModal" tabindex="-1" aria-labelledby="visualizarRendicionRecaudadorModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="visualizarRendicionRecaudadorModalLabel">
                        Visualizar Rendición Recaudador
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="actualizar">
                    <div class="modal-body">
                        <div class="container">
                            <div class="row my-2">
                                <div class="col-4 my-3">
                                    <label for="recaudador_id" class="form-label">Recaudador</label>
                                    <select class="form-select" wire:model="recaudador_id" disabled>
                                        <option value="">Elegir...</option>
                                        @foreach ($recaudadores as $recaudador)
                                        <option value="{{$recaudador->id}}">{{ucwords($recaudador->razon_social)}}</option>                                            
                                        @endforeach
                                    </select>
                                    @error('recaudador_id')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-4 my-3">
                                    <label for="disco_id" class="form-label">Disco</label>
                                    <select class="form-select" wire:model="disco_id" disabled>
                                        <option value="">Elegir...</option>
                                        @foreach ($discos as $disco)
                                            <option value="{{$disco->id}}">{{ucwords($disco->id)}} - {{ucwords($disco->driver)}} - {{ucwords($disco->ruta)}}</option>                                            
                                        @endforeach
                                    </select>
                                    @error('disco_id')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-4 my-3">
                                    <label for="titulo" class="form-label">Título</label>
                                    <input type="text" class="form-control" placeholder="Título" wire:model="titulo" disabled>
                                    @error('titulo')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-4 my-3">
                                    <label for="validacion" class="form-label">Tipo de Validación</label>
                                    <select class="form-select" name="validacion" wire:model="validacion" disabled>
                                        <option value="">Elegir...</option>
                                        <option value="archivo">Archivo Completo</option>
                                        <option value="inicio">Inicio del Nombre</option>
                                    </select>
                                    @error('validacion')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>                                
                                <div class="col-12 my-3">
                                    <label for="archivo" class="form-label">Nombre del Archivo / Inico del Nombre</label>
                                    <input type="text" class="form-control" placeholder="Nombre del Archivo" wire:model="archivo" disabled>
                                    @error('archivo')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-4 my-3">
                                    <label for="formato" class="form-label">Formato</label>
                                    <select class="form-select" wire:model="formato" disabled>
                                        <option value="">Elegir...</option>
                                        <option value="excel">Excel</option>
                                        <option value="csv">CSV</option>
                                        <option value="txt">TXT</option>
                                    </select>
                                    @error('formato')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-4 my-3">
                                    <label for="delimitador" class="form-label">Delimitador</label>
                                    <select class="form-select" wire:model="delimitador" disabled>
                                        <option value="">Elegir...</option>
                                        <option value="sin delimitador">Sin Delimitador</option>
                                        <option value="punto coma">Punto Coma</option>
                                        <option value="coma">Coma</option>
                                        <option value="ancho fijo">Ancho Fijo</option>
                                    </select>
                                    @error('delimitador')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-4 my-3">
                                    <label for="fila_inicio" class="form-label">Fila Inicio</label>
                                    <input type="number" class="form-control" placeholder="Fila Inicio" wire:model="fila_inicio" disabled>
                                    @error('fila_inicio')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>                                
                                <div class="col-12 my-3">
                                    <label for="observacion" class="form-label">Observación</label>
                                    <input type="text" class="form-control" placeholder="Observación" wire:model="observacion" disabled>
                                    @error('observacion')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-4 my-3">
                                    <label for="key_agenda_proceso" class="form-label">Key Agenda Procesos</label>
                                    <select class="form-select" wire:model="key_agenda_proceso" disabled>
                                        <option value="">Elegir...</option>
                                        <option value="importar-rendicion-dinamica">importar-rendicion-dinamica</option>
                                        <option value="importar-reporte-remuneraciones">importar-reporte-remuneraciones</option>
                                        <option value="importar-reporte-cca">importar-reporte-cca</option>
                                    </select>
                                    @error('key_agenda_proceso')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-4 my-3">
                                    <label for="estado_id" class="form-label">Estado</label>
                                    <select class="form-select" wire:model="estado_id" disabled>
                                        <option value="1">Activo</option>
                                        <option value="2">Inactivo</option>
                                    </select>
                                    @error('estado_id')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>                                
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>    
    @push('js')
        <script>
            Livewire.on('alerta', function(msj){
                Swal.fire('Mensaje', msj.titulo, msj.icono)
            });
            Livewire.on('modal', function(msj){
                $('#'+msj.id).modal(msj.estado);
            });        
            Livewire.on('cerrarModal', function(msj){
                $('#editarRendicionRecaudadorModal').modal('hide');
            });
            Livewire.on('abrirModal', function(msj){
                $('#editarRendicionRecaudadorModal').modal('show');
            }); 
            Livewire.on('abrirModalVisualizar', function(msj){
                $('#visualizarRendicionRecaudadorModal').modal('show');
            });                
        </script>
    @endpush
</div>