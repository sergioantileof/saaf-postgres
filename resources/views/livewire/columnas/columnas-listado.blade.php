<div>
    <div class="row my-3 border">
        <div class="col-2 my-2">
            <label for="modulo" class="form-label">Módulo</label>
            <select class="form-select" wire:model.live="moduloFiltro">
                <option value="">Elegir...</option>
                <option value="auxiliares">Auxiliares</option>
                <option value="clientes">Clientes</option>
                <option value="deudas">Deudas</option>
                <option value="polizas">Polizas</option>
                <option value="poliza_grupos">Polizas Grupos</option>
                <option value="recaudadores">Recaudadores</option>
            </select>
        </div>
        <div class="col-xl-2 my-2">
            <label for="tipo_dato" class="form-label">Tipo Dato</label>
            <select class="form-select" wire:model.live="tipo_datoFiltro">
                <option value="">Elegir...</option>
                <option value="texto">Texto</option>
                <option value="rut">Rut</option>
                <option value="numero">Número</option>
                <option value="fecha">Fecha</option>
                <option value="matriz">Matriz</option>
                <option value="decimal">Decimal</option>
            </select>
        </div>
        <div class="col-xl-2 my-2">
            <label for="titulo" class="form-label">Título</label>
            <input type="text" class="form-control" wire:model.live="tituloFiltro">
        </div>
        <div class="col-xl-2 my-2">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" class="form-control" wire:model.live="nombreFiltro">
        </div>
    </div>
    <div class="row my-3">
        <div class="col-xl-12">
            <div class="table-responsive">
                <table class="table text-nowrap table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Módulo</th>
                            <th>Índice</th>
                            <th>Título</th>
                            <th>Nombre</th>
                            <th>Posición</th>
                            <th>Nulo</th>
                            <th>Tipo Dato</th>
                            <th>Largo</th>
                            <th>Matriz</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    @empty(!$columnas)
                        <tbody>
                            @foreach($columnas as $columna)
                                <tr scope="row">
                                    <td>{{$columna->id}}</td>
                                    <td>{{ucwords($columna->modulo)}}</td>
                                    <td>{{ucwords($columna->indice)}}</td>
                                    <td>{{ucwords($columna->titulo)}}</td>
                                    <td>{{ucwords($columna->nombre)}}</td>
                                    <td>{{ucwords($columna->posicion)}}</td>
                                    <td>{{ucwords($columna->nulo)}}</td>
                                    <td>{{ucwords($columna->tipo_dato)}}</td>
                                    <td>{{ucwords($columna->largo)}}</td>
                                    <td>{{ucwords($columna->matriz)}}</td>
                                    <td>
                                        @can('configuracion.columnas.modificar')
                                            <button type="button" class="btn btn-warning-light m-1" wire:click="formActualizar({{$columna->id}})">Editar</button> 
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    @endempty
                </table>
            </div>
        </div>
    </div>
    <div wire:ignore.self class="modal fade" id="formActualizarColumnaModal" tabindex="-1" aria-labelledby="formActualizarColumnaModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formActualizarColumnaModalLabel">
                        Actualizar Columna ID: {{$id}}
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="actualizar">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xl-6 my-2">
                                <label for="modulo" class="form-label">Módulo</label>
                                <select class="form-select" wire:model="modulo">
                                    <option value="">Elegir...</option>
                                    <option value="auxiliares">Auxiliares</option>
                                    <option value="clientes">Clientes</option>
                                    <option value="deudas">Deudas</option>
                                    <option value="polizas">Polizas</option>
                                    <option value="poliza_grupos">Polizas Grupos</option>
                                    <option value="recaudadores">Recaudadores</option>
                                </select>
                                @error('modulo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="indice" class="form-label">Índice</label>
                                <input type="number" class="form-control" wire:model="indice">
                                @error('indice')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>                        
                            <div class="col-xl-6 my-2">
                                <label for="titulo" class="form-label">Título</label>
                                <input type="text" class="form-control" wire:model="titulo">
                                @error('titulo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="nombre" class="form-label">Nombre</label>
                                <input type="text" class="form-control" wire:model="nombre">
                                @error('nombre')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="posicion" class="form-label">Posición</label>
                                <input type="text" class="form-control" wire:model="posicion">
                                @error('posicion')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="nulo" class="form-label">Nulo</label>
                                <select class="form-select" wire:model="nulo">
                                    <option value="">Elegir...</option>
                                    <option value="si">Auxiliares</option>
                                    <option value="clientes">Clientes</option>
                                </select>
                                @error('nulo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="tipo_dato" class="form-label">Tipo Dato</label>
                                <select class="form-select" wire:model="tipo_dato">
                                    <option value="">Elegir...</option>
                                    <option value="texto">Texto</option>
                                    <option value="rut">Rut</option>
                                    <option value="numero">Número</option>
                                    <option value="fecha">Fecha</option>
                                    <option value="matriz">Matriz</option>
                                    <option value="decimal">Decimal</option>
                                </select>
                                @error('tipo_dato')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div> 
                            <div class="col-xl-6 my-2">
                                <label for="largo" class="form-label">Largo</label>
                                <input type="number" class="form-control" wire:model="largo">
                                @error('largo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="matriz" class="form-label">Matriz</label>
                                <input type="text" class="form-control" wire:model="matriz">
                                @error('matriz')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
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
            $('#formActualizarColumnaModal').modal('show');
        });
        Livewire.on('cerrar-modal', function(msj){
            $('#formActualizarColumnaModal').modal('hide');
        });
        Livewire.on('alerta', function(msj){
            Swal.fire('Mensaje', msj.titulo, 'info')
        });
    </script>
@endpush
</div>