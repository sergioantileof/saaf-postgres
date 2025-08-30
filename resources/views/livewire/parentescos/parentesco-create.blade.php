<div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#crearAgrupadorModal">Nuevo Parentesco</button>

    <div wire:ignore.self class="modal fade" id="crearAgrupadorModal" tabindex="-1" aria-labelledby="crearAgrupadorModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="crearAgrupadorModalLabel">
                        Crear Nuevo Parentesco
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="create">
                    <div class="modal-body">
                        <div class="col-xl-12 mb-1">
                            <label for="codigo" class="form-label">Código</label>
                            <input type="text" class="form-control" wire:model="codigo">
                            @error('codigo')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="titulo" class="form-label">Título</label>
                            <input type="text" class="form-control" wire:model="titulo">
                            @error('titulo')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="categoria" class="form-label">Categoría</label>
                            <select class="form-select" wire:model="categoria">
                                <option value="">Elegir...</option>
                                <option value="titular">Titular</option>
                                <option value="dependiente">Dependientes</option>
                                <option value="beneficiario">Beneficiarios</option>
                            </select>
                            @error('categoria')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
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
        $('#crearAgrupadorModal').modal('hide');
    });
    Livewire.on('alerta', function(msj){
        Swal.fire('Mensaje', msj.titulo, 'info')
    });
</script>
@endpush
</div>