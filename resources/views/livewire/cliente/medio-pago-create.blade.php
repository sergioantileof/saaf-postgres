<div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#crearMedioPagoModal">Nuevo Medio de Pago</button>

    <div wire:ignore.self class="modal fade" id="crearMedioPagoModal" tabindex="-1" aria-labelledby="crearMedioPagoModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog  modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="crearMedioPagoModalLabel">
                        Crear Nuevo Medio de Pago
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="createMedioPago">
                    <div class="modal-body">
                        <div class="container">
                            <div class="row p-4">
                                @empty(!$clientes)    
                                    <div class="col-12 my-1">
                                        <label for="cliente_id" class="form-label">Cliente</label>
                                        <select class="form-select @error('cliente_id') is-invalid @enderror" name="cliente_id" wire:model.live="cliente_id" required>
                                            <option value="">Elegir...</option>
                                            @foreach($clientes as $cliente)
                                                <option value="{{$cliente->id}}">{{ucwords($cliente->nombres)}} {{ucwords($cliente->apellidos)}}</option>
                                            @endforeach
                                        </select>
                                        @error('cliente_id')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div> 
                                @endempty
                                <div class="col-12 my-1">
                                    <label for="medio_pago_id" class="form-label">Medio de Pago</label>
                                    <select class="form-select @error('medio_pago_id') is-invalid @enderror" name="medio_pago_id" wire:model.live="medio_pago_id" required>
                                        <option value="">Elegir...</option>
                                        @foreach($mediosPagos as $medioPago)
                                            <option value="{{$medioPago->id}}">{{ucwords($medioPago->titulo)}}</option>
                                        @endforeach
                                    </select>
                                    @error('medio_pago_id')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-12 my-1">
                                    <label for="codigo" class="form-label">Código</label>
                                    <input type="text" class="form-control @error('codigo') is-invalid @enderror" name="codigo" wire:model.live="codigo" required>
                                    @error('codigo')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div> 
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
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary" wire:click="createMedioPago" wire:loading.attr="disabled" wire:target="createMedioPago" >Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @push('js')
    <script>
    Livewire.on('cerrar-modal', function(msj){
        $('#crearMedioPagoModal').modal('hide');
    });
    Livewire.on('alerta', function(msj){
        Swal.fire('Mensaje', msj.titulo, 'info')
    });
    </script>
    @endpush
</div>