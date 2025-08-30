<div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#crearCobroComunicacionModal">Nueva Comunicación</button>

    <div wire:ignore.self class="modal fade" id="crearCobroComunicacionModal" tabindex="-1" aria-labelledby="crearCobroComunicacionModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog  modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="crearCobroComunicacionModalLabel">
                        Crear Nueva Comunicación
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="createCobroComunicacion">
                    <div class="modal-body">
                        <div class="container">
                            <div class="row p-4">
                                <div class="col-12 my-1">
                                    <label for="cobro_id" class="form-label">Nómina</label>
                                    <select class="form-select @error('cobro_id') is-invalid @enderror" name="cobro_id" wire:model.live="cobro_id" required>
                                        <option value="">Elegir...</option>
                                        @foreach($nominas as $nomina)
                                            <option value="{{$nomina->id}}">{{ucwords($nomina->titulo)}}</option>
                                        @endforeach
                                    </select>
                                    @error('cobro_id')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-12 my-1">
                                    <label for="template_id" class="form-label">Template</label>
                                    <select class="form-select @error('template_id') is-invalid @enderror" name="template_id" wire:model.live="template_id" required>
                                        <option value="">Elegir...</option>
                                        @foreach($templates as $template)
                                            <option value="{{$template->id}}">{{ucwords($template->nombre)}}</option>
                                        @endforeach
                                    </select>
                                    @error('template_id')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-12 my-1">
                                    <label for="tipo" class="form-label">Tipo</label>
                                    <select class="form-select @error('tipo') is-invalid @enderror" name="tipo" wire:model.live="tipo" required>
                                        <option value="">Elegir...</option>
                                        <option value="sms">SMS</option>
                                        <option value="email">Email</option>
                                        <option value="wsp">Wsp</option>
                                    </select>
                                    @error('tipo')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-12 my-1">
                                    <label for="evento" class="form-label">Evento</label>
                                    <select class="form-select @error('evento') is-invalid @enderror" name="evento" wire:model.live="evento" required>
                                        <option value="">Elegir...</option>
                                        <option value="inicial">Inicial</option>
                                        <option value="no leído">No Leído</option>
                                        <option value="leído">Leído</option>
                                    </select>
                                    @error('evento')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-12 my-1">
                                    <label for="secuencia" class="form-label">Secuencia</label>
                                    <select class="form-select @error('secuencia') is-invalid @enderror" name="secuencia" wire:model.live="secuencia" required>
                                        <option value="1">Primero</option>
                                        <option value="2">Segundo</option>
                                        <option value="3">Tercero</option>
                                        <option value="4">Cuarto</option>
                                        <option value="5">Quinto</option>
                                    </select>
                                    @error('secuencia')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-12 my-1">
                                    <label for="tiempo" class="form-label">Tiempo (Días)</label>
                                    <input type="text" class="form-control @error('tiempo') is-invalid @enderror" name="tiempo" wire:model.live="tiempo" required>
                                    @error('tiempo')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-12 my-1">
                                    <label for="observacion" class="form-label">Observación</label>
                                    <input type="text" class="form-control" name="observacion" wire:model="observacion">
                                    @error('observacion')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        @if(!empty($templates))
                            <button type="button" class="btn btn-primary" wire:click="createCobroComunicacion" wire:loading.attr="disabled" wire:target="createCobroComunicacion" >Guardar</button>
                        @else
                            <button type="button" class="btn btn-primary disabled">Guardar</button>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
    @push('js')
        <script>
            Livewire.on('cerrar-modal', function(msj){
                $('#crearCobroComunicacionModal').modal('hide');
            });
            Livewire.on('alerta', function(msj){
                Swal.fire('Mensaje', msj.titulo, 'info')
            });
        </script>
    @endpush
</div>