<div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#crearBitacoraTipoModal">Nuevo Tipo de Bitácora</button>

    <div wire:ignore.self class="modal fade" id="crearBitacoraTipoModal" tabindex="-1" aria-labelledby="crearBitacoraTipoModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="crearBitacoraTipoModalLabel">
                        Crear Nuevo Tipo de Bitácora
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="create">
                    <div class="modal-body">
                        <div class="col-xl-12 mb-1">
                            <label for="clasificacion" class="form-label">Clasificación</label>
                            <input type="text" class="form-control" wire:model="clasificacion">
                            @error('clasificacion')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <input type="text" class="form-control" wire:model="descripcion">
                            @error('descripcion')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="modulo" class="form-label">Módulo</label>
                            <input type="text" class="form-control" wire:model="modulo">
                            @error('modulo')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="cobro_id" class="form-label">Nómina</label>
                            <select class="form-select" wire:model="cobro_id">
                                <option value="">Elegir...</option>
                                @foreach($nominas as $nomina)
                                    <option value="{{$nomina->id}}">{{ucwords($nomina->titulo)}}</option>
                                @endforeach
                            </select>
                            @error('cobro_id')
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
        $('#crearBitacoraTipoModal').modal('hide');
    });
    Livewire.on('alerta', function(msj){
        Swal.fire('Mensaje', msj.titulo, 'info')
    });
</script>
@endpush
</div>