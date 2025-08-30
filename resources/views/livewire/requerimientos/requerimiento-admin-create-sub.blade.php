<div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#crearSubcategoriaModal">Asociar Categoría</button>

    <div wire:ignore.self class="modal fade" id="crearSubcategoriaModal" tabindex="-1" aria-labelledby="crearSubcategoriaModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form wire:submit.prevent="create">
                    <div class="modal-header">
                        <h6 class="modal-title" id="crearSubcategoriaModalLabel">
                            Asociar Categoría a Subcategoría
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
                            <div class="col-xl-12 mb-2">
                                <label for="sla_tipo" class="form-label">SLA Tipo</label>
                                <select class="form-select" wire:model="sla_tipo">
                                    <option value="">Elegir...</option>
                                    <option value="días">Días</option>
                                    <option value="horas">Horas</option>
                                </select>
                                @error('sla_tipo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12 mb-2">
                                <label for="sla_valor" class="form-label">SLA Valor</label>
                                <input type="text" class="form-control" wire:model="sla_valor">
                                @error('sla_valor')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12 mb-2">
                                <label for="boton" class="form-label">Color</label>
                                <select class="form-select" wire:model="boton">
                                    <option value="">Elegir...</option>
                                    <option value="danger">Danger</option>
                                    <option value="dark">Dark</option>
                                    <option value="info">Info</option>
                                    <option value="light">Light</option>
                                    <option value="primary">Primary</option>
                                    <option value="secondary">Secondary</option>
                                    <option value="success">Success</option>
                                    <option value="teal">Teal</option>
                                    <option value="warning">Warning</option>
                                </select>
                                @error('boton')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12 mb-2">
                                <label for="requerimiento_categoria_id" class="form-label">Categoría</label>
                                <select class="form-select" wire:model="requerimiento_categoria_id">
                                    <option value="">Elegir...</option>
                                    @foreach($categorias as $categoria)
                                    <option value="{{$categoria->id}}">{{ucwords($categoria->titulo)}}</option>
                                    @endforeach
                                </select>
                                @error('requerimiento_categoria_id')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12 mb-2">
                                <label for="palabras_claves" class="form-label">Palabras Claves (separar por ",")</label>
                                <textarea class="form-control" wire:model="palabras_claves" rows="7"></textarea>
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
        $('#crearSubcategoriaModal').modal('hide');
    });
    Livewire.on('alerta', function(msj){
        Swal.fire('Mensaje', msj.titulo, 'info')
    });
</script>
@endpush
</div>