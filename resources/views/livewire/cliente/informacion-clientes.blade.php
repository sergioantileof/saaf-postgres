<div>
    <div class="row" id="tasks-container">
        @foreach($clientes as $cliente)
            <div class="col-xl-4 task-card">
                <div class="card custom-card task-pending-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between flex-wrap gap-2 m-2">
                            <div>
                                <p class="fw-semibold mb-3 d-flex align-items-center">
                                    <a href="javascript:void(0);"><i class="ri-group-fill fs-16 op-5 me-1 text-muted"></i></a>
                                    {{ucwords($cliente->nombres)}} {{ucwords($cliente->apellidos)}}
                                </p>
                                <p class="mb-3">{{ucwords($cliente->rut)}}-{{ucwords($cliente->dv)}}</p>
                                <p class="mb-3">Creado el: <span class="fs-12 mb-1 text-muted">{{\Carbon\Carbon::parse($cliente->created_at)->format("d-m-Y")}}</span> a las <span class="fs-12 mb-1 text-muted">{{\Carbon\Carbon::parse($cliente->created_at)->format("H:i:s")}}</span></p>
                                <p class="mb-3">Actualizado el: <span class="fs-12 mb-1 text-muted">{{\Carbon\Carbon::parse($cliente->updated_at)->format("d-m-Y")}}</span> a las <span class="fs-12 mb-1 text-muted">{{\Carbon\Carbon::parse($cliente->updated_at)->format("H:i:s")}}</span></p>
                            </div>
                            <div>
                                <div class="btn-list">
                                    <button class="btn btn-sm btn-icon btn-wave btn-primary-light" wire:click="formModificarCliente({{$cliente->id}})" wire:loading.class="opacity-50" wire:loading.attr="disabled"><i class="ri-edit-line"></i></button>
                                </div>
                                @php
                                    $color = ($cliente->estado_id == 1) ? 'success' : 'danger';    
                                @endphp
                                <span class="badge bg-{{$color}}-transparent d-block">{{ucwords($cliente->estado->titulo)}}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div wire:ignore.self class="modal fade" id="formModificarClienteModal" tabindex="-1" aria-labelledby="formModificarClienteModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formModificarClienteModalLabel">
                        Modifición de Cliente
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form wire:submit.prevent="modificarCliente">
                    <div class="modal-body">
                        <div class="col-xl-12 mb-1">
                            <label for="name" class="form-label">Nombres</label>
                            <input type="text" class="form-control @error('nombres') is-invalid @enderror" id="nombres" name="nombres" placeholder="Nombres" wire:model="nombres">
                            @error('nombres')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="apellidos" class="form-label">Apellidos</label>
                            <input type="text" class="form-control" id="apellidos" name="apellidos" placeholder="Apellidos" wire:model="apellidos">
                            @error('apellidos')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="estadoId" class="form-label">Estado</label>
                            <select class="form-select" id="estadoId" name="estadoId" wire:model="estadoId">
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
                        <button type="button" class="btn btn-primary" wire:click="modificarCliente" wire:loading.attr="disabled" wire:target="modificarCliente">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@push('js')
    <script>
        Livewire.on('cerrar-modal', function(msj){
            $('#formModificarClienteModal').modal('hide');
        });
        Livewire.on('abrir-modal', function(msj){
            $('#formModificarClienteModal').modal('show');
        });
        Livewire.on('alerta', function(msj){
            Swal.fire('Mensaje', msj.titulo, 'info')
        });
    </script>
@endpush
</div>