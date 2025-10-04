<div>
    <div class="row my-3">
        <div class="col-xl-12">
            <div class="table-responsive">
                <table class="table text-nowrap table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Grupo</th>
                            <th>Título</th>
                            <th>Key</th>
                            <th>Valor 1</th>
                            <th>Valor 2</th>
                            <th>Valor 3</th>
                            <th>Valor 4</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($auxiliares as $auxiliar)
                            <tr scope="row">
                                <td>{{$auxiliar->id}}</td>
                                <td>{{ucwords($auxiliar->grupo)}}</td>
                                <td>{{ucwords($auxiliar->titulo)}}</td>
                                <td>{{ucwords($auxiliar->key)}}</td>
                                <td>{{$auxiliar->valor_1}}</td>
                                <td>{{$auxiliar->valor_2}}</td>
                                <td>{{$auxiliar->valor_3}}</td>
                                <td>{{$auxiliar->valor_4}}</td>
                                <td>{{ucwords($auxiliar->estado->titulo)}}</td>
                                <td>
                                    @can('configuracion.columnas.modificar')
                                        <button type="button" class="btn btn-warning-light m-1" wire:click="formActualizar({{$auxiliar->id}})">Editar</button> 
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="formActualizarTablaAuxiliarModal" tabindex="-1" aria-labelledby="formActualizarTablaAuxiliarModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formActualizarTablaAuxiliarModalLabel">
                        Actualizar Auxiliar Id: {{$id}}
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="actualizar">
                    <div class="modal-body">
                        <div class="col-xl-12 mb-1">
                            <label for="nominaId" class="form-label">Nómina</label>
                            <select class="form-select" wire:model="nominaIdMod">
                                <option value="">Elegir...</option>
                                @foreach($nominas as $nomina)
                                    <option value="{{$nomina->id}}">{{$nomina->id}} - {{ucwords($nomina->titulo)}}</option>                                    
                                @endforeach
                            </select>
                            @error('nominaId')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>                        
                        <div class="col-xl-12 mb-1">
                            <label for="grupo" class="form-label">Grupo</label>
                            <select class="form-select" wire:model="grupo">
                                <option value="">Elegir...</option>
                                <option value="entrada">Entrada</option>
                                <option value="salida">Salida</option>
                                <option value="respuesta">Respuesta</option>
                                <option value="reporte">Reporte</option>
                                <option value="grafico">Gráfico</option>
                                <option value="todo">Todos</option>
                            </select>
                            @error('grupo')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="titulo" class="form-label">Título</label>
                            <input type="text" class="form-control" wire:model="titulo">
                            @error('titulo')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="key" class="form-label">Key</label>
                            <input type="text" class="form-control" wire:model="key">
                            @error('key')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="valor_1" class="form-label">Valor 1</label>
                            <input type="text" class="form-control" wire:model="valor_1">
                            @error('valor_1')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="valor_2" class="form-label">Valor 2</label>
                            <input type="text" class="form-control" wire:model="valor_2">
                            @error('valor_2')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="valor_3" class="form-label">Valor 3</label>
                            <input type="text" class="form-control" wire:model="valor_3">
                            @error('valor_3')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="valor_4" class="form-label">Valor 4</label>
                            <input type="text" class="form-control" wire:model="valor_4">
                            @error('valor_4')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="estadoId" class="form-label">Estado</label>
                            <select class="form-select" wire:model="estadoId">
                                <option value="1">Activo</option>
                                <option value="2">Inactivo</option>
                            </select>
                            @error('estado_id')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary" wire:click="actualizar" wire:loading.attr="disabled" wire:target="actualizar" >Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@push('js')
    <script>
        Livewire.on('abrir-modal', function(msj){
            $('#formActualizarTablaAuxiliarModal').modal('show');
        });
        Livewire.on('cerrar-modal', function(msj){
            $('#formActualizarTablaAuxiliarModal').modal('hide');
        });
        Livewire.on('alerta', function(msj){
            Swal.fire('Mensaje', msj.titulo, 'info')
        });
    </script>
@endpush
</div>