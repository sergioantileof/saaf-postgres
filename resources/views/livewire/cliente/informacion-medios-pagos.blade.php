<div>
    <div class="row">
        <p>
            @livewire('cliente.medio-pago-create', ['cliente_id' => NULL])
        </p>
    </div>
    <div class="row" id="tasks-container">
        @if($clienteMediosPagos->count() === 0)
            <h6>No existen medios de pago asociados.</h6>
        @else
            @foreach($clienteMediosPagos as $clienteMedioPago)
                <div class="col-xl-6 task-card">
                    <div class="card custom-card task-pending-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between flex-wrap gap-2 m-2">
                                <div>
                                    <p class="fw-semibold mb-3 d-flex align-items-center">
                                        <a href="javascript:void(0);"><i class="ri-refund-2-line fs-16 op-5 me-1 text-muted"></i></a>
                                        {{ucwords($clienteMedioPago->medio_pago->titulo)}}
                                    </p>
                                    <p class="mb-3">
                                        Cliente: {{ucwords($clienteMedioPago->cliente->nombres)}} {{ucwords($clienteMedioPago->cliente->apellidos)}}
                                    </p>
                                    <p class="mb-3">
                                        Código: {{$clienteMedioPago->codigo}}
                                    </p>
                                    <p class="mb-3">
                                        Identificador: {{$clienteMedioPago->identificador}}
                                    </p>
                                    <p class="mb-3">Creado el: <span class="fs-12 mb-1 text-muted">{{\Carbon\Carbon::parse($clienteMedioPago->created_at)->format("d-m-Y")}}</span> a las <span class="fs-12 mb-1 text-muted">{{\Carbon\Carbon::parse($clienteMedioPago->created_at)->format("H:i:s")}}</span></p>
                                    <p class="mb-3">Actualizado el: <span class="fs-12 mb-1 text-muted">{{\Carbon\Carbon::parse($clienteMedioPago->updated_at)->format("d-m-Y")}}</span> a las <span class="fs-12 mb-1 text-muted">{{\Carbon\Carbon::parse($clienteMedioPago->updated_at)->format("H:i:s")}}</span></p>
                                </div>
                                <div>
                                    <div class="btn-list">

                                        @if($clienteMedioPago->medio_pago_id === 6)
                                        
                                            @if(empty($clienteMedioPago->suscripcion->id))
                                            
                                                <a class="btn btn-success-light" href="{{route('clientes.transbank.inscripcion', $clienteMedioPago->id)}}">Inscribir Tarjeta</a>
                                            
                                            @elseif(!empty($clienteMedioPago->suscripcion->id) && ($clienteMedioPago->suscripcion->estado_id === 1))
                                                
                                                <button class="btn btn-danger-light" wire:click="formModificarSuscripcion({{$clienteMedioPago->id}}, {{$clienteMedioPago->suscripcion->id}}, '12')" wire:loading.class="opacity-50" wire:loading.attr="disabled">Anular Tarjeta</button>
                                            
                                            @elseif(!empty($clienteMedioPago->suscripcion->id) && ($clienteMedioPago->suscripcion->estado_id === 12))
                                            
                                                <button class="btn btn-secondary-light" wire:click="formModificarSuscripcion({{$clienteMedioPago->id}}, {{$clienteMedioPago->suscripcion->id}}, '1')" wire:loading.class="opacity-50" wire:loading.attr="disabled">Reactivar Tarjeta</a>
                                            
                                            @endif

                                        @endif
                                        <button class="btn btn-sm btn-icon btn-wave btn-primary-light" wire:click="formModificarMedioPago({{$clienteMedioPago->id}})" wire:loading.class="opacity-50" wire:loading.attr="disabled"><i class="ri-edit-line"></i></button>
                                    </div>
                                    @php
                                        $color = ($clienteMedioPago->estado_id == 1) ? 'success' : 'danger';    
                                    @endphp
                                    <span class="badge bg-{{$color}}-transparent d-block">{{ucwords($clienteMedioPago->estado->titulo)}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
    </div>

    <div wire:ignore.self class="modal fade" id="formModificarMedioPagoModal" tabindex="-1" aria-labelledby="formModificarMedioPagoModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formModificarMedioPagoModalLabel">
                        Modifición de Medio de Pago
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form wire:submit.prevent="modificarMedioPago">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12 my-1">
                                <label for="identificador" class="form-label">Identificador</label>
                                <input type="text" class="form-control @error('identificador') is-invalid @enderror" name="identificador" wire:model.live="identificador" required>
                                @error('identificador')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-12 my-1">
                                <label for="dia_cobro" class="form-label">Día de Cobro</label>
                                <input type="text" class="form-control @error('dia_cobro') is-invalid @enderror" name="dia_cobro" wire:model.live="dia_cobro" required>
                                @error('dia_cobro')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-12 my-1">
                                <label for="secuencia" class="form-label">Secuencia</label>
                                <select class="form-select @error('secuencia') is-invalid @enderror" name="secuencia" wire:model="secuencia" required>
                                    <option value="1">Primero</option>
                                    <option value="2">Segundo</option>
                                    <option value="3">Tercero</option>
                                    <option value="4">Cuarto</option>
                                    <option value="5">Quinto</option>
                                    <option value="6">Sexto</option>
                                </select>
                                @error('secuencia')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div> 
                            <div class="col-12 my-1">
                                <label for="comentario" class="form-label">Comentario</label>
                                <input type="text" class="form-control" name="comentario" wire:model="comentario">
                                @error('comentario')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-12 mb-1">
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
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary" wire:click="modificarMedioPago" wire:loading.attr="disabled" wire:target="modificarMedioPago">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="formModificarSuscripcionModal" tabindex="-1" aria-labelledby="formModificarSuscripcionModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formModificarSuscripcionModalLabel">
                        Modifición de Suscripción
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="modificarSuscripcion">
                    <div class="modal-body">
                        <div class="row">
                            @empty(!$mediosPago)
                                <p>
                                    Modificarás el estado de la suscripción de la tarjeta terminada en: <strong>{{str_replace("X", "", $mediosPago->suscripcion->numero_tarjeta)}}</strong>
                                </p>
                            @endempty
                            <div class="col-12 mb-1">
                                <label for="estadoId" class="form-label">Estado</label>
                                <select class="form-select" id="estadoId" name="estadoId" wire:model="estadoId">
                                    <option value="1">Activo</option>
                                    <option value="12">Anulado</option>
                                </select>
                                @error('estadoId')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary" wire:click="modificarSuscripcion" wire:loading.attr="disabled" wire:target="modificarSuscripcion">Modificar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@push('js')
    <script>
        Livewire.on('cerrar-modal', function(){
            $('#formModificarMedioPagoModal').modal('hide');
        });
        Livewire.on('abrir-modal', function(){
            $('#formModificarMedioPagoModal').modal('show');
        });
        Livewire.on('cerrar-modal-sus', function(){
            $('#formModificarSuscripcionModal').modal('hide');
        });
        Livewire.on('abrir-modal-sus', function(){
            $('#formModificarSuscripcionModal').modal('show');
        });
        Livewire.on('alerta1', function(msj){
            Swal.fire('Mensaje', msj.titulo, msj.icono);
        });
    </script>
@endpush
</div>