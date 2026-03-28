<div>
    <button type="button" class="btn btn-secondary-light" data-bs-toggle="modal" data-bs-target="#crearCobroComunicacionModal">Nueva Comunicación</button>

    <div wire:ignore.self class="modal fade" id="crearCobroComunicacionModal" tabindex="-1" aria-labelledby="crearCobroComunicacionModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog  modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="crearCobroComunicacionModalLabel">
                        Nueva Comunicación
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="createCobroComunicacion">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12 my-2">
                                <label for="titulo" class="form-label">Título</label>
                                <input type="text" class="form-control" wire:model="titulo">
                                @error('titulo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-12 my-2">
                                <label for="tipo" class="form-label">Tipo</label>
                                <select class="form-select" wire:model="tipo">
                                    <option value="">Elegir...</option>
                                    <option value="email">Email</option>
                                    <option value="sms">SMS</option>
                                    <option value="whatsapp">Whatsapp</option>
                                    <option value="llamado">Llamado</option>
                                </select>
                                @error('tipo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-12 my-2">
                                <label for="periodicidad" class="form-label">Periodicidad</label>
                                <select class="form-select" wire:model="periodicidad">
                                    <option value="">Elegir...</option>
                                    <option value="diario">Diario</option>
                                    <option value="semanal">Semanal</option>
                                    <option value="quicenal">Quicenal</option>
                                    <option value="mensual">Mensual</option>
                                    <option value="único">Único</option>
                                </select>
                                @error('periodicidad')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-12 my-2">
                                <label for="accion" class="form-label">Acción</label>
                                <select class="form-select" wire:model="accion">
                                    <option value="">Elegir...</option>
                                    <option value="manual">Manual</option>
                                    <option value="automático">Automático</option>
                                </select>
                                @error('accion')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-12 my-2">
                                <label for="estado_id" class="form-label">Estado</label>
                                <select class="form-select" wire:model="estado_id">
                                    <option value="">Elegir...</option>
                                    <option value="1">Activo</option>
                                    <option value="2">Inactivo</option>
                                </select>
                                @error('estado_id')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>                                                        
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary-light" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary-light" wire:click="createComunicacion" wire:loading.attr="disabled" wire:target="createComunicacion" >Guardar</button>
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