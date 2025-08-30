<div>
    <div class="row my-3">
        <div class="col-xl-12">
            <div class="table-responsive">
                <table class="table text-nowrap table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Título</th>
                            <th>Key</th>
                            <th>Módulo</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($agrupadores as $agrupador)
                            <tr scope="row">
                                <td>{{$agrupador->id}}</td>
                                <td>{{ucwords($agrupador->titulo)}}</td>
                                <td>{{$agrupador->key}}</td>
                                <td>{{$agrupador->modulo}}</td>
                                <td>{{ucwords($agrupador->estado->titulo)}}</td>
                                <td>
                                    @can('configuracion.agrupador.editar')
                                        <button type="button" class="btn btn-warning-light m-1" wire:click="formActualizar({{$agrupador->id}})" wire:loading.class="opacity-50" wire:loading.attr="disabled">Editar</button> 
                                    @endcan
                                    <button type="button" class="btn btn-success-light m-1" wire:click="formVisualizar({{$agrupador->id}})" wire:loading.class="opacity-50" wire:loading.attr="disabled">Ver</button>
                                </td>                                
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div wire:ignore.self class="modal fade" id="formActualizarModal" tabindex="-1" aria-labelledby="formActualizarModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formActualizarModalLabel">
                        Actualizar Agrupador
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="actualizar">
                    <div class="modal-body">
                        <div class="col-xl-12 mb-1">
                            <label for="titulo" class="form-label">Título</label>
                            <input type="text" class="form-control" wire:model="titulo" {{$disabled}}>
                            @error('titulo')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="key" class="form-label">Key</label>
                            <input type="text" class="form-control" wire:model="key" {{$disabled}}>
                            @error('key')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="modulo" class="form-label">Módulo</label>
                            <input type="text" class="form-control" wire:model="modulo" {{$disabled}}>
                            @error('modulo')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="estadoId" class="form-label">Estado</label>
                            <select class="form-select" wire:model="estadoId" {{$disabled}}>
                                <option value="">Elegir...</option>
                                <option value="1">Activo</option>
                                <option value="2">Inactivo</option>
                            </select>
                            @error('estadoId')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>                        
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        @if($disabled == "")
                            <button type="button" class="btn btn-primary" wire:click="actualizar" wire:loading.attr="disabled" wire:target="actualizar" >Actualizar</button>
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
            Swal.fire('Mensaje', msj.titulo, 'info')
        });
    </script>
@endpush
</div>