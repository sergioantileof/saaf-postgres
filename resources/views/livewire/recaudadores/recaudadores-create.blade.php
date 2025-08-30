<div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#crearRecaudadorModal">Nuevo Recaudador</button>

    <div wire:ignore.self class="modal fade" id="crearRecaudadorModal" tabindex="-1" aria-labelledby="crearRecaudadorModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="crearRecaudadorModalLabel">
                        Crear Nuevo Recaudador
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="create">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xl-6 my-2">
                                <label for="rut" class="form-label">Rut</label>
                                <input type="number" class="form-control" wire:model="rut">
                                @error('rut')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>                        
                            <div class="col-xl-6 my-2">
                                <label for="dv" class="form-label">Dv</label>
                                <input type="text" class="form-control" wire:model="dv">
                                @error('dv')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="razon_social" class="form-label">Razón Social</label>
                                <input type="text" class="form-control" wire:model="razon_social">
                                @error('razon_social')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="tamano" class="form-label">Tamaño</label>
                                <select class="form-select" wire:model="tamano">
                                    <option value="">Elegir...</option>
                                    <option value="pequeña">Pequeña</option>
                                    <option value="mediana">Mediana</option>
                                    <option value="grande">Grande</option>
                                </select>
                                @error('tamano')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>                             
                            <div class="col-xl-6 my-2">
                                <label for="region" class="form-label">Región</label>
                                <input type="text" class="form-control" wire:model="region">
                                @error('region')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="ciudad" class="form-label">Ciudad</label>
                                <input type="text" class="form-control" wire:model="ciudad">
                                @error('ciudad')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="comuna" class="form-label">Comuna</label>
                                <input type="text" class="form-control" wire:model="comuna">
                                @error('comuna')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="calle" class="form-label">Calle</label>
                                <input type="text" class="form-control" wire:model="calle">
                                @error('calle')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="numero" class="form-label">Número</label>
                                <input type="text" class="form-control" wire:model="numero">
                                @error('numero')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary" wire:click="create" wire:loading.class="opacity-50" wire:loading.attr="disabled" wire:target="create" >Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@push('js')
<script>
    Livewire.on('cerrar-modal', function(msj){
        $('#crearRecaudadorModal').modal('hide');
    });
    Livewire.on('alerta', function(msj){
        Swal.fire('Mensaje', msj.titulo, 'info')
    });
</script>
@endpush
</div>