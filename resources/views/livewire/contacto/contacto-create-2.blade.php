<div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#crearUsuarioModal">Nuevo Contacto</button>

    <div wire:ignore.self class="modal fade" id="crearUsuarioModal" tabindex="-1" aria-labelledby="crearUsuarioModal" data-bs-keyboard="false" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="staticBackdropLabel2">
                        Crear nuevo usuario
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form wire:submit.prevent="createUser">

                    <div class="modal-body">
                        <div class="col-xl-12 my-1">
                            <label for="rut" class="form-label">Rut</label>
                            <input type="text" class="form-control @error('rut') is-invalid @enderror" id="rut" name="rut" placeholder="Rut" wire:model="rut">
                            @error('rut')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 my-1">
                            <label for="codigo" class="form-label">Código</label>
                            <input type="text" class="form-control @error('codigo') is-invalid @enderror" id="codigo" name="Código" placeholder="codigo" wire:model="codigo">
                            @error('codigo')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 my-1">
                            <label for="nombre" class="form-label">Nombres</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombres" wire:model="nombre">
                            @error('nombre')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 my-1">
                            <label for="tipo" class="form-label">Tipo Contacto</label>
                            <select class="form-select" name="tipo" wire:model="tipo">
                                <option>Elegir...</option>
                                <option value="email">Email</option>
                                <option value="celular">Celular</option>
                                <option value="teléfono">Teléfono</option>
                            </select>
                            @error('tipo')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 my-1">
                            <label for="valor" class="form-label">Valor (Email, Teléfono, Celular)</label>
                            <input type="text" class="form-control" id="valor" name="valor" placeholder="Valor" wire:model="valor">
                            @error('valor')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 my-1">
                            <label for="destino" class="form-label">Destino</label>
                            <select class="form-select" name="destino" wire:model="destino">
                                <option>Elegir...</option>
                                <option value="para">Para</option>
                                <option value="copia">Copia</option>
                            </select>
                            @error('destino')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary" wire:click="createContacto" wire:loading.attr="disabled" wire:target="createContacto" >Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @push('js')
    <script>
            Livewire.on('cerrar-modal', function(msj){
                $('#crearUsuarioModal').modal('hide');
        });
    </script>
    @endpush
</div>