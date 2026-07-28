<div>
 
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#crearDiscoModal">Nueva Configuración Global</button>

    <div wire:ignore.self class="modal fade" id="crearDiscoModal" tabindex="-1" aria-labelledby="crearDiscoModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="crearDiscoModalLabel">
                        Crear Configuración Global
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="create">
                    <div class="modal-body">
                        <div class="col-xl-12 my-2">
                            <label for="grupo" class="form-label">Grupo</label>
                            <input type="text" class="form-control" wire:model="grupo">
                            @error('grupo')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 my-2">
                            <label for="subgrupo" class="form-label">Subgrupo</label>
                            <input type="text" class="form-control" wire:model="subgrupo">
                            @error('subgrupo')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 my-2">
                            <label for="tipo_dato" class="form-label">Tipo Dato</label>
                            <select class="form-select" wire:model="tipo_dato">
                                <option value="">Elegir...</option>
                                <option value="array">Matriz</option>
                                <option value="boolean">Boleano</option>
                                <option value="date">Fecha</option>
                                <option value="number">Número</option>
                                <option value="text">Texto</option>
                                <option value="textArray">Matriz Texto</option>
                                <option value="keyArray">Matriz Asociativa</option>
                            </select>
                            @error('tipo_dato')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 my-2">
                            <label for="titulo" class="form-label">Título</label>
                            <input type="text" class="form-control" wire:model="titulo">
                            @error('titulo')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 my-2">
                            <label for="atributo" class="form-label">Atributo</label>
                            <input type="text" class="form-control" wire:model="atributo">
                            @error('atributo')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 my-2">
                            <label for="valor" class="form-label">Valor</label>
                            <input type="text" class="form-control" wire:model="valor">
                            @error('valor')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 my-2">
                            <label for="valor_posible" class="form-label">Valores Posible</label>
                            <input type="number" class="form-control" wire:model="valor_posible">
                            @error('valor_posible')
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