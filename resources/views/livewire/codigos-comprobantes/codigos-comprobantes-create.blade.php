<div>
    <button type="button" class="btn btn-primary-light" data-bs-toggle="modal" data-bs-target="#crearComprobanteConceptoModal">Nuevo Concepto</button>

    <div wire:ignore.self class="modal fade" id="crearComprobanteConceptoModal" tabindex="-1" aria-labelledby="crearComprobanteConceptoModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form wire:submit.prevent="create">
                    <div class="modal-header">
                        <h6 class="modal-title" id="crearComprobanteConceptoModalLabel">
                            Crear Nuevo Estado
                        </h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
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
                            <label for="cuenta_contable" class="form-label">Cuenta Contable</label>
                            <input type="text" class="form-control" wire:model="cuenta_contable">
                            @error('cuenta_contable')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="cuenta_origen" class="form-label">Cuenta Origen</label>
                            <select class="form-select" wire:model="cuenta_origen">
                                <option value="">Elegir...</option>
                                <option value="debito">Débito</option>
                                <option value="credito">Crédito</option>
                            </select>
                            @error('cuenta_origen')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="estado_id" class="form-label">Estado</label>
                            <select class="form-select" wire:model="estado_id">
                                <option value="">Elegir...</option>
                                <option value="1">Activo</option>
                                <option value="2">Inactivo</option>
                            </select>
                            @error('estado_id')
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
        $('#crearComprobanteConceptoModal').modal('hide');
    });
    Livewire.on('alerta', function(msj){
        Swal.fire('Mensaje', msj.titulo, 'info')
    });
</script>
@endpush
</div>