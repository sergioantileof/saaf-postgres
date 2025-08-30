<div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#crearDestinatarioModal">Nuevo Destinatario</button>

    <div wire:ignore.self class="modal fade" id="crearDestinatarioModal" tabindex="-1" aria-labelledby="crearDestinatarioModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="crearDestinatarioModalLabel">
                        Crear Nuevo Destinatario
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="create">
                    <div class="modal-body">
                        <div class="col-xl-12 mb-1">
                            <label for="procesoId" class="form-label">Proceso</label>
                            <select class="form-select" wire:model="procesoId">
                                <option value="">Elegir...</option>
                                @foreach($procesos as $proceso)
                                <option value="{{$proceso->id}}">{{ucwords($proceso->modulo)}}: {{ucwords($proceso->titulo)}}</option>
                                @endforeach
                            </select>
                            @error('procesoId')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" wire:model="nombre">
                            @error('nombre')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" wire:model="email">
                            @error('email')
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
        $('#crearDestinatarioModal').modal('hide');
    });
    Livewire.on('alerta', function(msj){
        Swal.fire('Mensaje', msj.titulo, 'info')
    });
</script>
@endpush
</div>