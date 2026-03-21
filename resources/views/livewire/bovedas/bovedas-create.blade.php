<div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#crearDiscoModal">Nueva Bóveda</button>

    <div wire:ignore.self class="modal fade" id="crearDiscoModal" tabindex="-1" aria-labelledby="crearDiscoModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="crearDiscoModalLabel">
                        Crear Nueva Bóveda
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="create">
                    <div class="modal-body">
                        <div class="col-xl-12 mb-1">
                            <label for="titulo" class="form-label">Título</label>
                            <input type="text" class="form-control" wire:model="titulo">
                            @error('titulo')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="subtitulo" class="form-label">Subtítulo</label>
                            <input type="text" class="form-control" wire:model="subtitulo">
                            @error('subtitulo')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="tipo" class="form-label">Tipo</label>
                            <input type="text" class="form-control" wire:model="tipo">
                            @error('tipo')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="url_externa" class="form-label">URL Externa</label>
                            <input type="text" class="form-control" wire:model="url_externa">
                            @error('url_externa')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>                        
                        <div class="col-xl-12 mb-1">
                            <label for="cliente_key" class="form-label">Cliente Key</label>
                            <input type="text" class="form-control" wire:model="cliente_key">
                            @error('cliente_key')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="secret_key" class="form-label">Secret Key</label>
                            <input type="password" class="form-control" wire:model="secret_key">
                            @error('secret_key')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="expira_en" class="form-label">Expira En</label>
                            <input type="number" class="form-control" wire:model="expira_en">
                            @error('expira_en')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="expira_fecha" class="form-label">Expira Fecha</label>
                            <input type="date" class="form-control" wire:model="expira_fecha">
                            @error('expira_fecha')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="limit" class="form-label">Límite</label>
                            <input type="number" class="form-control" wire:model="limit">
                            @error('limit')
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
        $('#crearDiscoModal').modal('hide');
    });
    Livewire.on('alerta', function(msj){
        Swal.fire('Mensaje', msj.titulo, 'info')
    });
</script>
@endpush
</div>