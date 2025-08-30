<div>
    <form wire:submit.prevent="updatePassword">
        <div class="card custom-card w-100">
            <div class="row m-4 d-flex justify-content-center">
                <img src="{{ asset('assets/images/brand-logos/logo-k-leu1-1.png') }}" alt="" style="width: 250px;">
            </div>
            <div class="card-body p-5">

                <p class="h5 fw-semibold m-4 text-center">Cambio de Contraseña</p>
                <br>
                <br>
                @if(!empty($mensajeError))
                    <div class="row px-2 py-4">
                        <div class="alert alert-danger" role="alert">
                            {{$mensajeError}}
                        </div>
                    </div>
                @endif
                <div class="row gy-3">
                    <div class="col-xl-12 m-2">
                        <label for="password_actual" class="form-label text-default d-block">Contraseña Actual</label>
                        <div class="input-group">
                            <input type="password" autocomplete="password_actual" class="form-control form-control-lg" id="password_actual" wire:model="password_actual">
                            <button class="btn btn-light" type="button" onclick="createpassword('password_actual',this)" id="button-addon2"><i class="ri-eye-off-line align-middle"></i></button>
                        </div>
                        @error('password_actual')
                            <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>
                    <div class="col-xl-12 m-2">
                        <label for="password_nueva" class="form-label text-default d-block">Contraseña Nueva</label>
                        <div class="input-group">
                            <input type="password" autocomplete="password_nueva" class="form-control form-control-lg" id="password_nueva" wire:model="password_nueva">
                            <button class="btn btn-light" type="button" onclick="createpassword('password_nueva',this)" id="button-addon2"><i class="ri-eye-off-line align-middle"></i></button>
                        </div>
                        @error('password_nueva')
                            <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>
                    <div class="col-xl-12 m-2">
                        <label for="password_nueva_confirm" class="form-label text-default d-block">Repedir Contraseña Nueva</label>
                        <div class="input-group">
                            <input type="password" autocomplete="password_nueva_confirm" class="form-control form-control-lg" id="password_nueva_confirm" wire:model="password_nueva_confirm">
                            <button class="btn btn-light" type="button" onclick="createpassword('password_nueva_confirm',this)" id="button-addon2"><i class="ri-eye-off-line align-middle"></i></button>
                        </div>
                        @error('password_nueva_confirm')
                            <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>                        
                    <div class="col-xl-12 d-grid my-4">
                        <button type="button" class="btn btn-lg btn-primary" wire:click="updatePassword" wire:loading.attr="disabled" wire:target="updatePassword">Actualizar</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@push('js')
<script>
    Livewire.on('alerta', function(msj){
        Swal.fire('Mensaje', msj.titulo, msj.icono)
    });
</script>
@endpush