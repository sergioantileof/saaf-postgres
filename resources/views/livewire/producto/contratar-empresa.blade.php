<div>
    <x-publico.general.top-ciclo titulo="registrar empresa" />
    <x-publico.general.barra-progreso titulo="contratación" porcentaje="25" />

    <div class="card custom-card">
        <div class="card-body p-2">
            <div class="row">
                <div class="mx-auto col-xl-3">
                    <p class="h5 fw-semibold mb-2 text-center">
                        Registre los datos de la empresa
                    </p>
                    <p class="mb-4 text-muted op-7 fw-normal text-center">
                        Contratando plan <span class="text-success">{{strtoupper($slug)}} - {{strtoupper($userId)}}</span>
                    </p>
                    <div class="row gy-3">
                        <div class="col-xl-12">
                            <label for="razonSocial" class="form-label text-default">Razón Social</label>
                            <input type="text" class="form-control form-control-lg" wire:model="razonSocial" placeholder="Razón Social">
                            @error('razonSocial')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12">
                            <label for="rutDv" class="form-label text-default">Rut-Dv</label>
                            <input type="text" class="form-control form-control-lg" wire:model="rutDv" placeholder="Rut-Dv">
                            @error('rutDv')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12">
                            <label for="giro" class="form-label text-default">Giro</label>
                            <input type="text" class="form-control form-control-lg" wire:model="giro" placeholder="Giro">
                            @error('giro')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12">
                            <label for="direccion" class="form-label text-default">Dirección</label>
                            <input type="text" class="form-control form-control-lg" wire:model="direccion" placeholder="Dirección">
                            @error('direccion')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12">
                            <label for="comuna" class="form-label text-default">Comuna</label>
                            <input type="text" class="form-control form-control-lg" wire:model="comuna" placeholder="Comuna">
                            @error('comuna')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12">
                            <label for="ciudad" class="form-label text-default">Ciudad</label>
                            <input type="text" class="form-control form-control-lg" wire:model="ciudad" placeholder="Ciudad">
                            @error('ciudad')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 d-grid mt-2">
                            <button type="button" class="btn btn-lg btn-primary my-2 me-2" wire:click="createEmpresa" wire:loading.attr="disabled" wire:loading.class="opacity-50" wire:target="createEmpresa">
                                <span wire:loading.remove wire:target="createEmpresa">Registrar Empresa</span>
                                <span wire:loading wire:target="createEmpresa">Registrando la empresa...</span>                                    
                            </button>                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@push('js')
<script>
    Livewire.on('alerta', function(msj){
        Swal.fire('Mensaje', msj.titulo, msj.icono);
    });
</script>
@endpush
</div>