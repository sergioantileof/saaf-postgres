<div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#crearEstadoModal">Nuevo Estado</button>

    <div wire:ignore.self class="modal fade" id="crearEstadoModal" tabindex="-1" aria-labelledby="crearEstadoModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form wire:submit.prevent="create">
                    <div class="modal-header">
                        <h6 class="modal-title" id="crearEstadoModalLabel">
                            Crear Nuevo Estado
                        </h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xl-12 mb-2">
                                <label for="titulo" class="form-label">Título</label>
                                <input type="text" class="form-control" wire:model="titulo">
                                @error('titulo')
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
        $('#crearEstadoModal').modal('hide');
    });
    Livewire.on('alerta', function(msj){
        Swal.fire('Mensaje', msj.titulo, 'info')
    });
</script>
@endpush
</div>