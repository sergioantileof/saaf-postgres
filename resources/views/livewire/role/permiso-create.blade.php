<div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#crearModal">Nuevo Permiso</button>

    <div wire:ignore.self class="modal fade" id="crearModal" tabindex="-1" aria-labelledby="crearModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="crearModalLabel">
                        Crear nuevo permiso
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form wire:submit.prevent="createPermiso">
                    <div class="modal-body">
                        <div class="col-xl-12 my-2">
                            <label for="name" class="form-label">Nombre</label>
                            <input type="text" class="form-control" placeholder="Nombre" name="name" wire:model="name">
                            @error('name')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 my-2">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <input type="text" class="form-control" placeholder="Descripción" name="descripcion" wire:model="descripcion">
                            @error('descripcion')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 my-2">
                            <label for="modulo" class="form-label">Módulo</label>
                            <input type="text" class="form-control" placeholder="Módulo" name="name" wire:model="modulo">
                            @error('modulo')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 my-2">
                            <label for="guard_name" class="form-label">Segmento</label>
                            <select class="form-select" wire:model="guard_name" name="guard_name">
                                <option value="">Elegir...</option>
                                <option value="web">Web</option>
                            </select>
                            @error('guard_name')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary" wire:click="createPermiso" wire:loading.attr="disabled" wire:target="createPermiso" >Guardar</button>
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

    Livewire.on('alerta', function(msg){
        Swal.fire('Mensaje', msg.titulo, 'info')
    });
</script>
@endpush
</div>
