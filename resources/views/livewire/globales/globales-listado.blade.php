<div>
    <div class="row my-3">
        <div class="col-xl-12">
            <div class="table-responsive">
                <table class="table text-nowrap table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Grupo</th>
                            <th>Subgrupo</th>
                            <th>Tipo de Datos</th>
                            <th>Título</th>
                            <th>Atributo</th>
                            <th>Valor</th>
                            <th>Valores Posibles</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($confiGlobales as $confiGlobal)
                            <tr scope="row">
                                <td>{{$confiGlobal->id}}</td>
                                <td>{{$confiGlobal->grupo}}</td>
                                <td>{{$confiGlobal->subgrupo}}</td>
                                <td>{{ucwords($confiGlobal->tipo_dato)}}</td>
                                <td>{{ucwords($confiGlobal->titulo)}}</td>
                                <td>{{$confiGlobal->atributo}}</td>
                                <td>{{$confiGlobal->valor}}</td>
                                <td>{{$confiGlobal->valor_posible}}</td>
                                <td>
                                    @can('configuracion.lateral.globales.modificar')
                                        <button type="button" class="btn btn-warning-light m-1" wire:click="formActualizar({{$confiGlobal->id}})">Editar</button>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="formActualizarDiscoModal" tabindex="-1" aria-labelledby="formActualizarDiscoModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formActualizarDiscoModalLabel">
                        Actualizar Configuración ID: {{$id}}
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="actualizar">
                    <div class="modal-body">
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
                            <label for="valor" class="form-label">Valor</label>
                            <input type="text" class="form-control" wire:model="valor">
                            @error('valor')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 my-2">
                            <label for="valor_posible" class="form-label">Valores Posible</label>
                            <textarea type="number" class="form-control" wire:model="valor_posible" rows="7"></textarea>
                            @error('valor_posible')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary" wire:click="actualizar" wire:loading.attr="disabled" wire:target="actualizar" >Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@push('js')
    <script>
        Livewire.on('abrir-modal', function(msj){
            $('#formActualizarDiscoModal').modal('show');
        });
        Livewire.on('cerrar-modal', function(msj){
            $('#formActualizarDiscoModal').modal('hide');
        });
        Livewire.on('alerta', function(msj){
            Swal.fire('Mensaje', msj.titulo, 'info')
        });
    </script>
@endpush
</div>
</div>