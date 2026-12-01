<div>
    <form wire:submit.prevent="login">
        <div class="card custom-card w-100">
            <div class="row m-4 d-flex justify-content-center">
                <img src="{{ asset('assets/images/brand-logos/logo-k-leu1-1.png') }}" alt="" style="width: 250px;">
            </div>
            <div class="card-body p-5">

                @if($mensajeOTP === false)
                    <p class="h5 fw-semibold mb-2 text-center">Iniciar Sesión</p>
                    <p class="mb-4 text-muted op-7 fw-normal text-center">Bienvenido</p>
                @endif
                @if(!empty($mensajeError))
                    <div class="row px-2 py-4">
                        <div class="alert alert-danger" role="alert">
                            {{$mensajeError}}
                        </div>
                    </div>
                @endif
                <div class="row gy-3">

                    <x-jet.msj-sesion />

                    @if($appLogin === 'plataforma')

                        @if($mensajeOTP === false)
                            <div class="col-xl-12 m-2">
                                <label for="email" class="form-label text-default">Email</label>
                                <input type="text" class="form-control form-control-lg" id="email" wire:model="email" placeholder="Ingresa tu email" required>
                                @error('email')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12 m-2">
                                <label for="password" class="form-label text-default d-block">Contraseña</label>
                                <div class="input-group">
                                    <input type="password" autocomplete="new-password" class="form-control form-control-lg" id="password" wire:model="password" placeholder="Ingresa tu contraseña" required>
                                    <button class="btn btn-light" type="button" onclick="createpassword('password',this)" id="button-addon2"><i class="ri-eye-off-line align-middle"></i></button>
                                </div>
                                @error('password')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12 d-grid my-4">
                                <button type="button" class="btn btn-lg btn-primary" wire:click="login" wire:loading.attr="disabled" wire:target="login">Acceder</button>
                            </div>
                        @endif
                        @if($mensajeOTP === true)
                            <p class="h5 fw-semibold mb-2 text-center">Validación OTP</p>
                            <p class="mb-4 text-muted op-7 fw-normal text-center">

                                @if($ciclo == 'otp-email')
                                
                                    Favor revise su correo electrónico:
                                    <br>
                                    <strong>{{$maskedEmail}}</strong>
                                
                                @elseif($ciclo == 'otp-sms')

                                    Favor revise su celular:
                                    <br>
                                    <strong>{{$maskedCelular}}</strong>

                                @endif
                            </p>
                            <div class="col-xl-12 d-grid m-2">
                                <label for="codigo" class="form-label text-default">Código</label>
                                <input type="text" class="form-control form-control-lg" id="codigoOTP" name="codigoOTP" wire:model="codigoOTP">
                                @error('codigoOTP')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror                                
                            </div>
                            <div class="col-xl-12 d-grid m-2">
                                <button type="button" class="btn btn-lg btn-success" wire:click="verificarCodigo" wire:loading.attr="disabled" wire:target="verificarCodigo">Validar Código</button>
                            </div>
                            <div class="col-xl-12 d-grid m-2">
                                <button type="button" class="btn btn-secondary" wire:click="reenviaCodigo" wire:loading.attr="disabled" wire:target="reenviaCodigo">Reenviar Código</button>
                            </div>
                            <div class="row">
                                <div class="col-12 text-success text-center p-3" id="tiempo">
                                    El código tiene una duración de 180 segundos.
                                </div>
                            </div>
                        @endif
                        
                    @elseif($appLogin === 'azure')

                        <div class="col-xl-12 d-grid my-4">
                            <a href="{{route('saml.login')}}" class="btn btn-lg btn-primary-light">Acceder con Azure</a>
                        </div>

                    @endif

                    @if($loginGoogle === true)
                        <div class="col-xl-12 d-grid my-4">
                            <a href="{{route('auth.google')}}" class="btn btn-lg btn-danger-light">Login con Google</a>
                        </div>                    
                    @endif


                </div>
            </div>
        </div>
    </form>
</div>

@push('js')
<script src="https://apis.google.com/js/platform.js" async defer></script>
<script>
    Livewire.on('cerrar-modal', function(msj){
        $('#crearUsuarioModal').modal('hide');
    });
    Livewire.on('alerta', function(msj){
        Swal.fire('Mensaje', msj.titulo, 'info')
    });
</script>
    @if(($ciclo == 'otp-email') || ($ciclo == 'otp-sms'))
    @script
    <script>
    document.addEventListener('livewire:initialized', () => {
        tiempo = 30;
        const timer = setInterval(()=>{
            console.log(tiempo);
            tiempo--;
            $('#tiempo').html('Tiempo: ' + tiempo + ' seg.');
            if(tiempo == 0)
            {
                clearInterval(timer);
                @this.ciclo = '';
                @this.mensajeOTP = false;
                @this.mensajeError = 'Tiempo agotado, reintentalo con un nuevo código.';
                //@this.mount();
            }
        }, 1000);
        })    
    </script>
    @endscript
    @endif
@endpush