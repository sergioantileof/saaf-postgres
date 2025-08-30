<div>
    <div class="row my-3">
        <div class="col-xl-12">
            <div class="table-responsive">
                <table class="table text-nowrap table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Proceso</th>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($destinatarios as $destinatario)
                            <tr scope="row">
                                <td>{{$destinatario->id}}</td>
                                <td>{{ucwords($destinatario->proceso->titulo)}}</td>
                                <td>{{ucwords($destinatario->nombre)}}</td>
                                <td>{{$destinatario->email}}</td>
                                <td>{{ucwords($destinatario->estado->titulo)}}</td>
                                <td>
                                    <button type="button" class="btn btn-warning-light m-1" wire:click="formActualizar({{$destinatario->id}})">Editar</button> 
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div wire:ignore.self class="modal fade" id="formActualizarDestinatarioModal" tabindex="-1" aria-labelledby="formActualizarDestinatarioModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formActualizarDestinatarioModalLabel">
                        Actualizar Destinatario ID: {{$id}}
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="actualizar">
                    <div class="modal-body">
                        <div class="col-xl-12 mb-1">
                            <label for="procesoId" class="form-label">Proceso</label>
                            <select class="form-select" wire:model="procesoId">
                                <option value="">Elegir...</option>
                                @foreach($procesos as $proceso)
                                <option value="{{$proceso->id}}">{{ucwords($proceso->modulo)}}: {{ucwords($proceso->titulo)}}</option>
                                @endforeach
                            </select>
                            @error('procesoId')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" wire:model="nombre">
                            @error('nombre')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" wire:model="email">
                            @error('email')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="estadoId" class="form-label">Estado</label>
                            <select class="form-select" wire:model="estadoId">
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
                        <button type="button" class="btn btn-primary" wire:click="actualizar" wire:loading.attr="disabled" wire:target="actualizar" >Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@push('js')
    <script>
        Livewire.on('abrir-modal', function(msj){
            $('#formActualizarDestinatarioModal').modal('show');
        });
        Livewire.on('cerrar-modal', function(msj){
            $('#formActualizarDestinatarioModal').modal('hide');
        });
        Livewire.on('alerta', function(msj){
            Swal.fire('Mensaje', msj.titulo, 'info')
        });
    </script>
@endpush
</div>