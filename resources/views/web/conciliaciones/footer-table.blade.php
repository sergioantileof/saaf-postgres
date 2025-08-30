<div wire:ignore.self class="modal fade" id="crearUsuarioModal" tabindex="-1" aria-labelledby="crearUsuarioModal" data-bs-keyboard="false" aria-hidden="true">
    <!-- Scrollable modal -->
    <div class="modal-dialog mmodal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="staticBackdropLabel2">
                    Crear nuevo usuario
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form wire:submit.prevent="createUser">
                <div class="modal-body">
                    <div class="col-xl-12">
                        <label for="input-placeholder" class="form-label">Nombres 2</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" placeholder="Nombres" wire:model="name">
                        @error('name')
                            <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>
                    <div class="col-xl-12">
                        <label for="input-placeholder" class="form-label">Apellidos</label>
                        <input type="text" class="form-control" id="lastname" name="lastname" placeholder="Nombres" wire:model="lastname">
                    </div>
                    <div class="col-xl-12">
                        <label for="input-placeholder" class="form-label">Correo Electrónico</label>
                        <input type="text" class="form-control" id="email" name="email" placeholder="Email" wire:model="email">
                    </div>
                    <div class="col-xl-12">
                        <label for="input-placeholder" class="form-label">Celular</label>
                        <input type="text" class="form-control" id="celular" name="celular" placeholder="Celular" wire:model="celular">
                    </div>
                    <div class="col-xl-12">
                        <label for="input-placeholder" class="form-label">Empresas</label>
                        <select class="form-select" name="empresa_id" wire:model="empresa_id">
                            <option selected>Open this select menu</option>
                            <option value="1">One</option>
                            <option value="2">Two</option>
                            <option value="3">Three</option>
                        </select>
                    </div>
                    <div class="col-xl-12">
                        <label for="input-placeholder" class="form-label">Contraseña</label>
                        <input type="password" autocomplete="new-password" class="form-control" id="password" name="password" placeholder="Contraseña" wire:model="password" required >
                    </div>
                    <div class="col-xl-12">
                        <label for="input-placeholder" class="form-label">Confirmar Contraseña</label>
                        <input type="password" autocomplete="new-password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Confirmar Contraseña" wire:model="password_confirmation" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" wire:click="createUser" wire:loading.attr="disabled" wire:target="createUser" >Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@push('js')
<script>
    Livewire.on('abrirModal', function(msj){
        $('#crearUsuarioModal').modal('show');
    });
</script>
@endpush