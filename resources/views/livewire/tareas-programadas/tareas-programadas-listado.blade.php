<div>
    <div class="row my-3 border">
        <div class="col-xl-2 my-2">
            <label for="grupoF" class="form-label">Grupo</label>
            <select class="form-select" wire:model.live="grupoF">
                <option value="">Elegir grupo...</option>
                @empty(!$gruposExistentes)
                    @foreach($gruposExistentes as $grupoExistente)
                        <option value="{{$grupoExistente->grupo}}">{{ucwords($grupoExistente->grupo)}}</option>
                    @endforeach
                @endempty
            </select>
        </div>
        <div class="col-xl-2 my-2">
            <label for="periodicidadF" class="form-label">Periodicidad</label>
            <select class="form-select" wire:model.live="periodicidadF">
                <option value="">Elegir periodicidad...</option>
                @empty(!$periodicidades)
                    @foreach($periodicidades as $period)
                        <option value="{{$period->periodicidad}}">{{ucwords($period->periodicidad)}}</option>
                    @endforeach
                @endempty
            </select>
        </div>        
        <div class="col-xl-2 my-2">
            <label for="comandoF" class="form-label">Comando</label>
            <input type="text" class="form-control" wire:model.live="comandoF">
        </div>
        <div class="col-xl-2 my-2">
            <label for="fechaFF" class="form-label">Estado</label>
            <select class="form-select" wire:model.live="estadoF">
                <option value="1">Activo</option>
                <option value="2">Inactivo</option>
            </select>
        </div>
        <div class="col-xl-2 my-2 pt-3">
            <button type="button" class="btn btn-primary-light m-2" wire:click="borrarFiltros">Borrar Filtros</button>
        </div>
    </div>
    <div class="row my-3">
        <div class="col-xl-12">
            <div class="table-responsive">
                <table class="table text-nowrap table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Comando</th>
                            <th>Cron</th>
                            <th>Periodicidad</th>
                            <th>Segundo Plano</th>
                            <th>Grupo</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    @empty(!$tareas)
                        <tbody>
                            @foreach($tareas as $tarea)
                                <tr scope="row">
                                    <td>{{$tarea->id}}</td>
                                    <td>{{$tarea->comando}}</td>
                                    <td>{{$tarea->cron}}</td>
                                    <td>{{ucwords($tarea->periodicidad)}}</td>
                                    <td>{{$tarea->segundo_plano}}</td>
                                    <td>{{ucwords($tarea->grupo)}}</td>
                                    <td>{{ucwords($tarea->estado->titulo)}}</td>
                                    <td>
                                        @can('configuracion.lateral.tareas.programadas.modificar')
                                            <button type="button" class="btn btn-warning-light m-1" wire:click="formActualizar({{$tarea->id}})">Editar</button> 
                                        @endcan
                                    </td>
                                </tr>
                                <tr scope="row">
                                    <td colspan="7">{{$tarea->descripcion}}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    @endempty
                </table>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="formActualizarModal" tabindex="-1" aria-labelledby="formActualizarModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formActualizarModalLabel">
                        Actualizar Tarea Programada: {{$id}}
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="actualizar">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xl-12 my-2">
                                <label for="comando" class="form-label">Comando</label>
                                <input type="text" class="form-control" wire:model="comando" {{$disabled}}>
                                @error('comando')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror                              
                            </div>                         
                            <div class="col-xl-12 my-2">
                                <label for="cron" class="form-label">Cron</label>
                                <input type="text" class="form-control" wire:model="cron" {{$disabled}}>
                                @error('cron')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>                        
                            <div class="col-xl-12 my-2">
                                <label for="periodicidad" class="form-label">Periodicidad</label>
                                <input type="text" class="form-control" wire:model="periodicidad" {{$disabled}}>
                                @error('periodicidad')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12 my-2">
                                <label for="segundo_plano" class="form-label">Segundo Plano</label>
                                <select class="form-select" wire:model="segundo_plano" {{$disabled}}>
                                    <option value="1">Si</option>
                                    <option value="0">No</option>
                                </select>
                                @error('segundo_plano')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12 my-2">
                                <label for="grupo" class="form-label my-1">Grupo</label>
                                <input type="text" class="form-control my-1" wire:model="grupo" placeholder="Crear nuevo grupo">                                
                                @error('grupo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                                @empty(!$gruposExistentes)
                                <select class="form-select" wire:model="grupo_registrado">
                                        <option value="">Elegir grupo existente</option>
                                        @foreach($gruposExistentes as $grupoExistente)
                                        <option value="{{$grupoExistente->grupo}}">{{ucwords($grupoExistente->grupo)}}</option>
                                        @endforeach
                                    </select>
                                @endempty
                            </div>
                            <div class="col-xl-12 my-2">
                                <label for="estado_id" class="form-label">Estado</label>
                                <select class="form-select" wire:model="estado_id" {{$disabled}}>
                                    <option value="1">Activo</option>
                                    <option value="2">Inactivo</option>
                                </select>
                                @error('estado_id')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12 my-2">
                                <label for="descripcion" class="form-label">Descripción</label>
                                <textarea type="text" class="form-control" wire:model="descripcion" {{$disabled}} rows="5"></textarea>
                                @error('descripcion')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary-light" data-bs-dismiss="modal">Cerrar</button>
                        @if($disabled == "")
                            <button type="button" class="btn btn-primary-light" wire:click="actualizar" wire:loading.attr="disabled" wire:target="actualizar" >Actualizar</button>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
@push('js')
    <script>
        Livewire.on('abrir-modal', function(msj){
            $('#formActualizarModal').modal('show');
        });
        Livewire.on('cerrar-modal', function(msj){
            $('#formActualizarModal').modal('hide');
        });
        Livewire.on('alerta', function(msj){
            Swal.fire('Mensaje', msj.titulo, msj.icono)
        });
    </script>
@endpush
</div>