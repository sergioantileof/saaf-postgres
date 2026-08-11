<div>
    <x-publico.general.top-ciclo titulo="crear cuenta" />
    <x-publico.general.barra-progreso titulo="contratación" porcentaje="0" />

    @if($verificacion == true)

        <div class="card custom-card">
            <div class="card-body p-2">
                <div class="row">
                    <div class="mx-auto col-xl-3">
                        <p class="h5 fw-semibold mb-2 text-center">Verifique su correo electrónico</p>
                        <p class="mb-4 text-muted op-7 fw-normal text-center">Introduzca el código de 6 dígitos enviado al correo electrónico registrado.</p>
                        <div class="row gy-3">
                            <div class="col-xl-12 mb-2">
                                <div class="row my-3">
                                    <div class="col-12">
                                        <input type="text" class="form-control form-control-lg text-center" maxlength="6" wire:model="codigoOTP">
                                        @error('codigoOTP')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-12 d-grid my-3">
                                <button type="button" class="btn btn-lg btn-primary my-2 me-2" wire:click="verificarCodigo" wire:loading.attr="disabled" wire:loading.class="opacity-50" wire:target="verificarCodigo">
                                    <span wire:loading.remove wire:target="verificarCodigo">Verificar</span>
                                    <span wire:loading wire:target="verificarCodigo">Verificando...</span>                                    
                                </button>
                            </div>
                            <div class="col-xl-12 mb-2">
                                <div class="form-check my-4">
                                    <label class="form-check-label" for="defaultCheck1">
                                        ¿No recibiste un código? <button type="button" class="btn btn-secondary" wire:click="reenviarCodigo" wire:loading.attr="disabled" wire:target="reenviarCodigo">Reenviar</button>
                                    </label>
                                </div>
                            </div>                            
                        </div>
                        <div class="text-center">
                            <p class="fs-12 text-danger mt-3 mb-0"><sup><i class="ri-asterisk"></i></sup>¡No compartas el código de verificación con nadie!</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    @elseif($verificacion == false)

        <div class="card custom-card">
            <div class="card-body p-2">
                <div class="row">
                    <div class="mx-auto col-xl-3">
                        <p class="h5 fw-semibold mb-2 text-center">
                            Regístrese
                        </p>
                        <p class="mb-4 text-muted op-7 fw-normal text-center">
                            ¡Bienvenido!, únete a nosotros contratando nuestro plan <span class="text-success">{{strtoupper($productoPlan->titulo)}}</span>
                        </p>
                        <div class="row gy-3">
                            <div class="col-xl-12">
                                <label for="name" class="form-label text-default">Nombres</label>
                                <input type="text" class="form-control form-control-lg" wire:model="name" placeholder="Nombres">
                                @error('name')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror                                
                            </div>
                            <div class="col-xl-12">
                                <label for="lastname" class="form-label text-default">Apellidos</label>
                                <input type="text" class="form-control form-control-lg" wire:model="lastname" placeholder="Apellidos">
                                @error('lastname')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12">
                                <label for="email" class="form-label text-default">Email</label>
                                <input type="text" class="form-control form-control-lg" wire:model="email" placeholder="Email">
                                @error('email')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>                        
                            <div class="col-xl-12">
                                <label for="password" class="form-label text-default">Contraseña</label>
                                <div class="input-group">
                                    <input type="password" class="form-control form-control-lg" id="password" wire:model="password" placeholder="Contraseña">
                                    <button class="btn btn-light" onclick="createpassword('password',this)" type="button" id="button-addon2"><i class="ri-eye-off-line align-middle"></i></button>
                                </div>
                                @error('password')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12 mb-2">
                                <label for="confirmpassword" class="form-label text-default">Confirmar Contraseña</label>
                                <div class="input-group">
                                    <input type="password" class="form-control form-control-lg" id="confirmpassword" wire:model="confirmpassword" placeholder="Confirmar Contraseña">
                                    <button class="btn btn-light" onclick="createpassword('confirmpassword',this)" type="button" id="button-addon21"><i class="ri-eye-off-line align-middle"></i></button>
                                </div>
                                @error('confirmpassword')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12 d-grid mt-2">
                                <div class="col-xl-12 d-grid my-3">
                                    <button type="button" class="btn btn-lg btn-primary my-2 me-2" wire:click="createUser" wire:loading.attr="disabled" wire:loading.class="opacity-50" wire:target="createUser">
                                        <span wire:loading.remove wire:target="createUser">Crear Cuenta</span>
                                        <span wire:loading wire:target="createUser">Creando tu cuenta...</span>                                    
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="text-center">
                            <p class="fs-12 text-muted mt-3">Ya tengo una cuenta, <a href="{{route('login')}}" class="text-primary">Iniciar Sesión</a></p>
                        </div>
                        <div class="text-center my-3 authentication-barrier">
                            <span>O</span>
                        </div>
                        <div class="btn-list text-center">
                            <button class="btn btn-icon btn-light">
                                <i class="ri-facebook-line fw-bold text-dark op-7"></i>
                            </button>
                            <button class="btn btn-icon btn-light">
                                <i class="ri-google-line fw-bold text-dark op-7"></i>
                            </button>
                            <button class="btn btn-icon btn-light">
                                <i class="ri-twitter-line fw-bold text-dark op-7"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    @endif
    <!--End::row-3 -->
@push('js')
<script>
    Livewire.on('alerta', function(msj){
        Swal.fire('Mensaje', msj.titulo, msj.icono);
    });
</script>
@endpush    
</div>