<div>
    <div class="card custom-card">
        <div class="row m-4 d-flex justify-content-center">
            <img src="{{ asset($labels->logo) }}" style="width: 250px;">
        </div>
        <div class="card-body p-5">
            @empty(!$codigoRespuesta)
                <div class="row m-4 d-flex justify-content-center">
                    @if($codigoRespuesta === 6)
                        <p class="mb-4 text-success op-7 fw-normal text-left">
                            {{$matrizCodigosRespuestas[$codigoRespuesta]}}
                        </p>
                    @elseif($codigoRespuesta === 7)
                        <p class="mb-4 text-success op-7 fw-normal text-left">
                            {{$matrizCodigosRespuestas[$codigoRespuesta]}}
                            <p>
                                <a href="{{route('login')}}" class="btn btn-success">Ingresa Aquí</a>
                            </p>
                        </p>
                    @else
                        <p class="mb-4 text-danger op-7 fw-normal text-left">
                            {{$matrizCodigosRespuestas[$codigoRespuesta]}}
                        </p>
                    @endif
                </div>
            @endempty

            @if((!empty($ciclo)) && ($ciclo === 'inicio'))

                <p class="h5 fw-semibold mb-2 text-center">{{$labels->titulo}}</p>
                <p class="mb-4 text-muted op-7 fw-normal text-center">{{$labels->subtitulo}}</p>
                <div class="row gy-3">
                    <div class="col-xl-12">
                        <label for="rutDv" class="form-label text-default">{{$labels->label_usuario}}</label>
                        <input type="text" class="form-control form-control-lg" id="rutDv" wire:model="rutDv" placeholder="Ingresa tu Rut-Dv">
                        @error('rutDv')
                            <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>
                    <div class="col-xl-12">
                        <label for="email" class="form-label text-default">{{$labels->label_email}}</label>
                        <input type="email" class="form-control form-control-lg" wire:model="email" placeholder="Ingresa tu Email">
                        @error('email')
                            <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>
                    <div class="col-xl-12 d-grid mt-2">
                        <button type="button" class="btn btn-lg btn-primary" wire:click="verificarRut" wire:loading.attr="disabled" wire:target="verificarRut">{{$labels->label_boton}}</button>
                    </div>
                </div>

            @elseif((!empty($ciclo)) && ($ciclo === 'otp-email'))

                <p class="h5 fw-semibold mb-2 text-center">Validación OTP Email</p>
                <p class="mb-4 text-muted op-7 fw-normal text-center">Favor revise su correo electrónico</p>
                @if($codigoRespuesta === 4)
                    <div class="row gy-3">
                        <div class="col-xl-12">
                            <label for="codigo" class="form-label text-default">Código</label>
                            <input type="text" class="form-control form-control-lg" id="codigoOTP" name="codigoOTP" wire:model="codigoOTP" required>
                            @error('codigoOTP')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 d-grid mt-2">
                            <button type="button" class="btn btn-lg btn-primary" wire:click="verificarCodigo" wire:loading.attr="disabled" wire:target="verificarCodigo">Validar Código Email</button>
                        </div>
                    </div>
                @elseif($codigoRespuesta === 2)
                
                    <div class="col-xl-12 d-grid mt-2">
                        <button type="button" class="btn btn-lg btn-primary" wire:click="verificarRut" wire:loading.attr="disabled" wire:target="verificarRut">Enviar Código</button>
                    </div>

                @endif

            @elseif((!empty($ciclo)) && ($ciclo === 'valida-celular'))

                <p class="h5 fw-semibold mb-2 text-center">Inicia la validación del número de celular</p>
                <p class="mb-4 text-muted op-7 fw-normal text-center">Ingresa el número y envía el código</p>
                <div class="row gy-3">
                    <div class="col-xl-12">
                        <label for="celular" class="form-label text-default">Celular</label>
                        <input type="text" class="form-control form-control-lg" id="celular" wire:model="celular" placeholder="Ingresa tu Celular" required>
                        @error('celular')
                            <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>
                    <div class="col-xl-12 d-grid mt-2">
                        <button type="button" class="btn btn-lg btn-primary" wire:click="enviarCodigo" wire:loading.attr="disabled" wire:target="enviarCodigo">Enviar Código</button>
                    </div>
                </div>

            @elseif((!empty($ciclo)) && ($ciclo === 'otp-sms'))

                <p class="h5 fw-semibold mb-2 text-center">Validación OTP SMS</p>
                <p class="mb-4 text-muted op-7 fw-normal text-center">Favor revise su celular</p>
                @if($codigoRespuesta === 4)
                
                    <div class="row gy-3">
                        <div class="col-xl-12">
                            <label for="codigo" class="form-label text-default">Código</label>
                            <input type="text" class="form-control form-control-lg" id="codigoOTP" name="codigoOTP" wire:model="codigoOTP" required>
                        </div>
                        <div class="col-xl-12 d-grid mt-2">
                            <button type="button" class="btn btn-lg btn-primary" wire:click="verificarCodigo" wire:loading.attr="disabled" wire:target="verificarCodigo">Validar Código SMS</button>
                        </div>
                    </div>
                
                @elseif($codigoRespuesta === 2)
                
                    <div class="col-xl-12 d-grid mt-2">
                        <button type="button" class="btn btn-lg btn-primary" wire:click="enviarCodigo" wire:loading.attr="disabled" wire:target="enviarCodigo">Enviar Código</button>
                    </div>

                @endif

            @elseif((!empty($ciclo)) && ($ciclo === 'datos-personales'))

                <div class="row gy-3">
                    <div class="col-xl-12 mb-1">
                        <label for="rutDv" class="form-label">Rut</label>
                        <input type="text" class="form-control" id="rutDv" name="rutDv" placeholder="Rut-Dv" wire:model="rutDv" disabled>
                        @error('rutDv')
                            <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>
                    <div class="col-xl-12 mb-1">
                        <label for="nombres" class="form-label">Nombres</label>
                        <input type="text" class="form-control @error('nombres') is-invalid @enderror" id="nombres" name="nombres" placeholder="Nombres" wire:model="nombres">
                        @error('nombres')
                            <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>
                    <div class="col-xl-12 mb-1">
                        <label for="apellidos" class="form-label">Apellidos</label>
                        <input type="text" class="form-control @error('apellidos') is-invalid @enderror" id="apellidos" name="apellidos" placeholder="Nombres" wire:model="apellidos">
                        @error('apellidos')
                            <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>
                    <div class="col-xl-12 mb-1">
                        <label for="email" class="form-label">Correo Electrónico</label>
                        <input type="text" class="form-control" id="email" name="email" placeholder="Email" wire:model="email" disabled>
                        @error('email')
                            <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>
                    <div class="col-xl-12 mb-1">
                        <label for="celular" class="form-label">Celular</label>
                        <input type="text" class="form-control" id="celular" name="celular" placeholder="Celular" wire:model="celular" disabled>
                        @error('celular')
                            <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>
                    <div class="col-xl-12 mb-1">
                        <label for="password" class="form-label">Contraseña</label>
                        <input type="password" autocomplete="new-password" class="form-control" id="password" name="password" placeholder="Contraseña" wire:model="password" required>
                        @error('password')
                            <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>
                    <div class="col-xl-12 mb-1">
                        <label for="password_confirm" class="form-label">Confirmar Contraseña</label>
                        <input type="password" autocomplete="new-password" class="form-control" id="password_confirm" name="password_confirm" placeholder="Confirmar Contraseña" wire:model="password_confirm" required>
                        @error('password_confirm')
                            <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>

                    <div class="col-xl-12 d-grid mt-2">
                        <button type="button" class="btn btn-lg btn-primary" wire:click="finalizarSuscripcion" wire:loading.attr="disabled" wire:target="finalizarSuscripcion">Finalizar Suscripción</button>
                    </div>
                </div>

            @elseif((!empty($ciclo)) && ($ciclo === 'finalizado'))

                <p class="h5 fw-semibold mb-2 text-center">Felicitaciones!!</p>
                <p class="mb-4 text-muted op-7 fw-normal text-center">
                    @if(!empty($user))
                        {{ucwords($user->name)}} 
                    @endif
                    Has finzalizado el proceso.</p>
                @if($codigoRespuesta === 5)
                
                    <div class="col-xl-12 d-grid mt-2">
                        <a href="{{route('clientes.informacion')}}" class="btn btn-lg btn-success">Acceder</a>
                    </div>
                
                @endif

            @endif
        </div>
    </div>
@push('js')
    <script>
    $(document).ready(function(){
        $('#celular').mask('000000000', {placeholder: "9123456789"});

        $("#rutDv").rut({
            formatOn: 'keyup',
            useThousandsSeparator: true,
            validateOn: 'change' // si no se quiere validar, pasar null
        });
    });
    </script>
@endpush
</div>