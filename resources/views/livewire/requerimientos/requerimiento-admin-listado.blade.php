<div>
    <div class="row my-3">
        <div class="col-xl-5">
            <div class="table-responsive">
                <table class="table text-nowrap table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th colspan="4">Categorías</th>
                        </tr>
                        <tr>
                            <th>Id</th>
                            <th>Título</th>
                            <th>Estado</th>
                            <th>Bandeja</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categorias as $categoria)
                            <tr scope="row">
                                <td>{{$categoria->id}}</td>
                                <td>{{ucwords($categoria->titulo)}}</td>
                                <td>{{ucwords($categoria->estado->titulo)}}</td>
                                <td>{{ucwords($categoria->bandeja->titulo)}}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="col-xl-7">
            <div class="table-responsive">
                <table class="table text-nowrap table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th colspan="4">Subcategorías</th>
                        </tr>
                        <tr>
                            <th>Id</th>
                            <th>Título</th>
                            <th>SLA Tipo</th>
                            <th>SLA Valor</th>
                            <th>Botón</th>
                            <th>Categoría</th>
                            <th>Estado</th>
                            <th>Editar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($subcategorias as $subcategoria)
                            <tr scope="row">
                                <td>{{$subcategoria->id}}</td>
                                <td>{{ucwords($subcategoria->titulo)}}</td>
                                <td>{{ucwords($subcategoria->sla_tipo)}}</td>
                                <td>{{ucwords($subcategoria->sla_valor)}}</td>
                                <td class="text-{{$subcategoria->boton}}">{{ucwords($subcategoria->boton)}}</td>
                                <td>{{ucwords($subcategoria->categoria->titulo)}}</td>
                                <td>{{ucwords($subcategoria->estado->titulo)}}</td>
                                <td><a class="btn btn-success-light m-1" wire:click="abrirFormEditar({{$subcategoria->id}})">Editar</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="modificarSubcategoriaModal" tabindex="-1" aria-labelledby="modificarSubcategoriaModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form wire:submit.prevent="modificar">
                    <div class="modal-header">
                        <h6 class="modal-title" id="modificarSubcategoriaModalLabel">
                            Modificar Subcategoría
                        </h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xl-12 mb-2">
                                <label for="tituloMod" class="form-label">Título</label>
                                <input type="text" class="form-control" wire:model="tituloMod">
                                @error('tituloMod')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12 mb-2">
                                <label for="sla_tipoMod" class="form-label">SLA Tipo</label>
                                <select class="form-select" wire:model="sla_tipoMod">
                                    <option value="">Elegir...</option>
                                    <option value="días">Días</option>
                                    <option value="horas">Horas</option>
                                </select>
                                @error('sla_tipoMod')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12 mb-2">
                                <label for="sla_valorMod" class="form-label">SLA Valor</label>
                                <input type="text" class="form-control" wire:model="sla_valorMod">
                                @error('sla_valorMod')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12 mb-2">
                                <label for="botonMod" class="form-label">Color</label>
                                <select class="form-select" wire:model="botonMod">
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
                                @error('botonMod')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12 mb-2">
                                <label for="requerimiento_categoria_idMod" class="form-label">Categoría</label>
                                <select class="form-select" wire:model="requerimiento_categoria_idMod">
                                    <option value="">Elegir...</option>
                                    @foreach($categorias as $categoria)
                                    <option value="{{$categoria->id}}">{{ucwords($categoria->titulo)}}</option>
                                    @endforeach
                                </select>
                                @error('requerimiento_categoria_idMod')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12 mb-2">
                                <label for="palabras_clavesMod" class="form-label">Palabras Claves (separar por ",")</label>
                                <textarea class="form-control" wire:model="palabras_clavesMod" rows="7"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary" wire:click="modificar" wire:loading.attr="disabled" wire:target="modificar" >Modificar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@push('js')
<script>
Livewire.on('alerta', function(msj){
    Swal.fire('Mensaje', msj.titulo, 'info')
});

Livewire.on('modal', function(msj){
    $('#'+msj.id).modal(msj.estado);
});

</script>
@endpush
</div>