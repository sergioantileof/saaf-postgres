<div>
    <div class="row mb-4">
        <form wire:submit="actualizaPerfil">
            <div class="card-body">
                <div class="tab-content">
                    <div class="tab-pane show active" id="personal-info" role="tabpanel">
                        <div class="p-sm-3 p-0">
                            <h6 class="fw-semibold mb-3">
                                Foto Perfil A:
                            </h6>
                            <div class="mb-4 d-sm-flex align-items-center">
                                <div class="mb-0 me-5">
                                    <span class="avatar avatar-xxl avatar-rounded">
                                        @if(!empty($imagen) )
                                        
                                            <img src="{{ $imagen->temporaryUrl() }}" alt="" id="profile-img">
                                        
                                        @elseif( !empty($rutaFotoPerfil) )
                                            
                                            <img src="{{$rutaFotoPerfil}}" alt="{{ucwords($name)}} {{ucwords($lastname)}}" id="profile-img">
                                        
                                        @endif
                                    </span>
                                </div>
                                <div class="btn-group">
                                    <input type="file" wire:model="imagen" class="form-control">
                                    <button wire:click="actualizarImagen" type="button" class="btn btn-teal-light">Cambiar</button>
                                    <!--<button type="button" class="btn btn-light">Eliminar</button>-->
                                </div>
                            </div>
                            <h6 class="fw-semibold my-3">
                                Perfil:
                            </h6>
                            <div class="row gy-4 mb-4">
                                <div class="col-xl-4">
                                    <label for="nombres" class="form-label">Nombres</label>
                                    <input type="text" class="form-control" placeholder="Nombres" wire:model="name">
                                    @error('name')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror                                    
                                </div>
                                <div class="col-xl-4">
                                    <label for="apellidos" class="form-label">Apellidos</label>
                                    <input type="text" class="form-control" placeholder="Apellidos" wire:model="lastname">
                                    @error('lastname')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror                                    
                                </div>
                                <div class="col-xl-4 mb-1">
                                    <label for="rut" class="form-label">Rut <span class="text-warning" style="font-size: 9px;">(11222333-1)</span></label>
                                    <input type="text" class="form-control" id="rutDv" placeholder="Rut" wire:model="rut">
                                    @error('rut')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>                                
                            </div>
                            <h6 class="fw-semibold my-3">
                                Información Personal:
                            </h6>
                            <div class="row gy-4 mb-4">
                                <div class="col-xl-6">
                                    <label for="email" class="form-label">Email:</label>
                                    <input type="text" class="form-control" placeholder="xyz@gmail.com" wire:model="email" disabled>
                                    @error('email')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror                                    
                                </div>
                                <div class="col-xl-4">
                                    <label for="celular" class="form-label">Celular <span class="text-warning" style="font-size: 9px;">(912345678)</span></label>
                                    <input type="text" class="form-control" placeholder="Celular" id="celular" wire:model="celular">
                                    @error('celular')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <div class="float-center">
                    <button type="submit" class="btn btn-success-light m-1">Actualizar</button>
                </div>
            </div>
        </form>
    </div>

    <div class="row mb-4">
        <div class="col-7">
            <form wire:submit="actualizaPassword">
                <div class="card-body">
                    <div class="tab-content">
                        <div class="tab-pane show active" id="personal-info"
                            role="tabpanel">
                            <div class="p-sm-3 p-0">

                                <h6 class="fw-semibold my-3">
                                    Cambiar Contraseña:
                                </h6>
                                <div class="row gy-4 m-3">
                                    <div class="col-sm-12 col-md-6 col-xl-4">
                                        <label for="email-address" class="form-label">Contraseña Actual:</label>
                                        <input type="password" autocomplete="new-password" class="form-control" name="password_actual" wire:model="password_actual" required>
                                    </div>
                                    <div class="col-sm-12 col-md-6 col-xl-4">
                                        <label for="Contact-Details" class="form-label">Contraseña Nueva:</label>
                                        <input type="password" autocomplete="new-password" class="form-control" wire:model="password_nueva" required>
                                    </div>
                                    <div class="col-sm-12 col-md-6 col-xl-4">
                                        <label for="Contact-Details" class="form-label">Confirmar Contraseña Nueva:</label>
                                        <input type="password" autocomplete="new-password" class="form-control" wire:model="password_confirmar" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="float-center">
                        <button type="submit" class="btn btn-secondary-light m-1">Cambiar Contraseña</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="col-5">
            <form wire:submit="actualizaDobleFactor">
                <div class="card-body">
                    <div class="tab-content">
                        <div class="tab-pane show active" id="personal-info"
                            role="tabpanel">
                            <div class="p-sm-3 p-0">

                                <h6 class="fw-semibold my-3">
                                    Inicio de Sesión:
                                </h6>
                                <div class="row gy-4 m-3">
                                    <div class="col-sm-12 col-md-6 col-xl-4">
                                        <label for="doble_factor" class="form-label">Doble Factor:</label>
                                        <div class="custom-toggle-switch d-flex align-items-center mb-4">
                                            <input id="doble_factor" wire:model="doble_factor" type="checkbox" @checked($doble_factor == '1')>
                                            <label for="doble_factor" class="label-primary"></label><span class="ms-3">Activar</span>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6 col-xl-4">
                                        <label for="metodo_doble_factor" class="form-label">Método OTP:</label>
                                        <div class="form-check form-check-md">
                                            <input class="form-check-input" type="radio" wire:model="metodo_doble_factor" value="email" name="grupoOpciones">
                                            <label class="form-check-label" for="metodo_doble_factor">Email</label>
                                        </div>
                                        <div class="form-check form-check-md">
                                            <input class="form-check-input" type="radio" wire:model="metodo_doble_factor" value="sms" name="grupoOpciones">
                                            <label class="form-check-label" for="metodo_doble_factor">SMS</label>
                                        </div>
                                        <div class="form-check form-check-md">
                                            <input class="form-check-input" type="radio" wire:model="metodo_doble_factor" value="google" name="grupoOpciones">
                                            <label class="form-check-label" for="metodo_doble_factor">App Google</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="float-center">
                        <button type="submit" class="btn btn-primary-light m-1">Actualizar</button>
                    </div>
                </div>
            </form>            
        </div>
    </div>
</div>
@push('js')
<script>
    Livewire.on('alerta', function(msj){
        Swal.fire('Mensaje', msj.titulo, msj.icono)
    });
</script>
@endpush