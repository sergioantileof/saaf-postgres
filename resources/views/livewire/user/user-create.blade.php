<div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#crearUsuarioModal">Nuevo Usuario</button>

    <div wire:ignore.self class="modal fade" id="crearUsuarioModal" tabindex="-1" aria-labelledby="crearUsuarioModal" data-bs-keyboard="false" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="staticBackdropLabel2">
                        Crear Nuevo Usuario
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form wire:submit.prevent="createUser">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xl-6 my-2">
                                <label for="name" class="form-label">Nombres</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" placeholder="Nombres" wire:model="name">
                                @error('name')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="lastname" class="form-label">Apellidos</label>
                                <input type="text" class="form-control" id="lastname" name="lastname" placeholder="Nombres" wire:model="lastname">
                                @error('lastname')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="rut" class="form-label">Rut</label>
                                <input type="number" class="form-control" id="rut" name="rut" placeholder="Rut" wire:model="rut">
                                @error('rut')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="dv" class="form-label">Dv</label>
                                <input type="text" class="form-control" id="dv" name="dv" placeholder="Dv" wire:model="dv">
                                @error('dv')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="email" class="form-label">Correo Electrónico</label>
                                <input type="text" class="form-control" id="email" name="email" placeholder="Email" wire:model="email">
                                @error('email')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="celular" class="form-label">Celular</label>
                                <input type="text" class="form-control" id="celular" name="celular" placeholder="Celular" wire:model="celular">
                                @error('celular')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="empresa_id" class="form-label">Empresas</label>
                                <select class="form-select" name="empresa_id" wire:model="empresa_id">
                                    <option value="">Elegir...</option>
                                    @foreach ($empresas as $empresa)
                                    <option value="{{ $empresa->id }}">{{ ucwords($empresa->razon_social) }}</option>                                    
                                    @endforeach
                                </select>
                                @error('empresa_id')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="tipo_persona_id" class="form-label">Tipo Persona</label>
                                <select class="form-select" name="tipo_persona_id" wire:model="tipo_persona_id">
                                    <option value="">Elegir...</option>
                                    @foreach ($tipoPersonas as $tipoPersona)
                                    <option value="{{ $tipoPersona->id }}">{{ ucwords($tipoPersona->titulo) }}</option>                                    
                                    @endforeach
                                </select>
                                @error('tipo_persona_id')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="cargo_id" class="form-label">Cargo</label>
                                <select class="form-select" name="cargo_id" wire:model="cargo_id">
                                    <option value="">Elegir...</option>
                                    @foreach ($cargos as $cargo)
                                    <option value="{{ $cargo->id }}">{{ ucwords($cargo->titulo) }}</option>                                    
                                    @endforeach
                                </select>
                                @error('cargo_id')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="requiere_filtro" class="form-label">Requiere Filtro Cartera</label>
                                <select class="form-select" name="requiere_filtro" wire:model="requiere_filtro">
                                    <option value="">Elegir...</option>
                                    <option value="0">No</option>
                                    <option value="1">Si</option>
                                </select>
                                @error('requiere_filtro')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>                            
                            <div class="col-xl-6 my-2">
                                <label for="password" class="form-label">Contraseña</label>
                                <input type="password" autocomplete="new-password" class="form-control" id="password" name="password" placeholder="Contraseña" wire:model="password" required>
                                @error('password')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="password_confirmation" class="form-label">Confirmar Contraseña</label>
                                <input type="password" autocomplete="new-password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Confirmar Contraseña" wire:model="password_confirmation" required>
                                @error('password_confirmation')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary" wire:click="createUser" wire:loading.attr="disabled" wire:target="createUser">Guardar</button>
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
    Livewire.on('alerta', function(msj){
        Swal.fire('Mensaje', msj.titulo, 'info')
    });
</script>
@endpush
</div>