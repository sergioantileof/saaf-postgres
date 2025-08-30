<div>
    <!-- Start:: row-4 -->
    <div class="row">
        <div class="col-xl-12">
            <!--<form>-->
                <div class="card custom-card">
                    <div class="card-body">
                       <div class="table-responsive">
                            <table class="table text-nowrap table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Medio de Pago</th>
                                        <th>Identificador</th>
                                        <th>Día de Cobro</th>
                                        <th>Secuencia</th>
                                        <th>Usuario</th>
                                        <th>Estado</th>
                                        <th>Creado</th>
                                        <th>&nbsp;</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(!empty($clienteMediosPagos))
                                        @foreach($clienteMediosPagos as $clienteMedioPago)
                                            <tr scope="row">
                                                <td>{{ucwords($clienteMedioPago->medio_pago->titulo)}}</td>
                                                <td>{{$clienteMedioPago->identificador}}</td>
                                                <td>{{$clienteMedioPago->dia_cobro}}</td>
                                                <td>{{$clienteMedioPago->secuencia}}</td>
                                                <td>{{ucwords($clienteMedioPago->user->name)}} {{ucwords($clienteMedioPago->user->lastname)}}</td>
                                                <td>{{ucwords($clienteMedioPago->estado->titulo)}}</td>
                                                <td>{{$clienteMedioPago->created_at->format('d-m-Y')}}</td>
                                                <td>
                                                    @can('clientes.modificar.mediospagos')
                                                        <a wire:click="formActualizaMedioPago({{$clienteMedioPago->id}})" class="px-2 btn btn-danger-light btn-wave" wire:loading.class="opacity-50" wire:loading.attr="disabled">Modificar</a>
                                                    @endcan
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                       </div>
                    </div>
                </div>
            <!--</form>-->
        </div>
    </div>


    <div wire:ignore.self class="modal fade" id="formActualizaMedioPagoModal" tabindex="-1" aria-labelledby="formActualizaMedioPagoModalLabel" aria-hidden="true" role="dialog">
        <div class="modal-dialog modal-lg" role="document" style="width: 100%;">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formActualizaMedioPagoModalLabel">
                        Actualizar Medio de Pago
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form wire:submit="modificaMedioPago">
                        <div class="table-responsive">
                            <div class="container">
                                <div class="row p-4">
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
                        <div class="modal-footer d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                            <button type="button" class="btn btn-primary" wire:click="modificaMedioPago" wire:loading.class="opacity-50" wire:loading.attr="disabled">Actualizar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <!-- End:: row-4 -->
    @push('js')
        <script>
            Livewire.on('alerta', function(msj){
                Swal.fire('Mensaje', msj.titulo, 'info')
            });
            Livewire.on('abrirModal', function(msj){
                $('#'+msj.id).modal(msj.estado);
            });
        </script>
    @endpush
</div>