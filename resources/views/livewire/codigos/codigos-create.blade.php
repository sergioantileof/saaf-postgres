<div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#crearCodigoModal">Nuevo Código</button>

    <div wire:ignore.self class="modal fade" id="crearCodigoModal" tabindex="-1" aria-labelledby="crearCodigoModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="crearCodigoModalLabel">
                        Crear Nuevo Código
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="create">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xl-6 my-2">
                                <label for="codigo" class="form-label">Código</label>
                                <input type="text" class="form-control" wire:model="codigo">
                                @error('codigo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>                        
                            <div class="col-xl-6 my-2">
                                <label for="titulo" class="form-label">Título</label>
                                <input type="text" class="form-control" wire:model="titulo">
                                @error('titulo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="grupo" class="form-label">Grupo</label>
                                <select class="form-select" wire:model="grupo">
                                    <option value="">Elegir...</option>
                                    <option value="pac">PAC</option>
                                    <option value="pat">PAT</option>
                                </select>
                                @error('grupo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="final" class="form-label">Final</label>
                                <select class="form-select" wire:model="final">
                                    <option value="">Elegir...</option>
                                    <option value="Si">Si</option>
                                    <option value="No">No</option>
                                </select>
                                @error('final')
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
        $('#crearCodigoModal').modal('hide');
    });
    Livewire.on('alerta', function(msj){
        Swal.fire('Mensaje', msj.titulo, 'info')
    });
</script>
@endpush
</div>