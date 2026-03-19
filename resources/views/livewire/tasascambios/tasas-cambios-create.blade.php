<div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#crearModal">Nueva Tasa de Cambio</button>

    <div wire:ignore.self class="modal fade" id="crearModal" tabindex="-1" aria-labelledby="crearModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="crearModalLabel">
                        Crear Tasa de Cambio
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="create">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xl-12 my-2">
                                <label for="codigo" class="form-label">Código</label>
                                <select class="form-select" wire:model="codigo">
                                    <option value="">Elegir...</option>
                                    <option value="uf">UF</option>
                                    <option value="ivp">IVP</option>
                                    <option value="dolar">Dolar</option>
                                    <option value="euro">Euro</option>
                                    <option value="ipc">IPC</option>
                                    <option value="utm">UTM</option>
                                </select>                                
                                @error('codigo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>                         
                            <div class="col-xl-12 my-2">
                                <label for="fecha" class="form-label">Fecha</label>
                                <input type="date" class="form-control" wire:model="fecha">
                                @error('fecha')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>                        
                            <div class="col-xl-12 my-2">
                                <label for="valor" class="form-label">Valor</label>
                                <input type="number" class="form-control" wire:model="valor" step="0.01">
                                @error('valor')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary" wire:click="create" wire:loading.attr="disabled" wire:target="create" >Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@push('js')
<script>
    Livewire.on('cerrar-modal', function(msj){
        $('#crearModal').modal('hide');
    });

    Livewire.on('alerta', function(msj){
        Swal.fire('Mensaje', msj.titulo, 'info', msj.icono)
    });
</script>
@endpush
</div>