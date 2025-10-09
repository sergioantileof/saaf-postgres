<div>
    <div class="row my-3">
        <div class="table-responsive">
            <table class="table text-nowrap table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Columna</th>
                        <th>Columna Nómina</th>
                        <th>Título</th>
                        <th>Tipo Dato</th>
                        <th>Índice</th>
                        <th>Formato Entrada</th>
                        <th>Formato Salida</th>
                        <th>Inicio</th>
                        <th>Ancho</th>
                        <th>Campo Modelo</th>
                        <th>Usuario</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($unificadoresColumnas as $unificadorColumna)
                        <tr scope="row">
                            <td>{{$unificadorColumna->id}}</td>
                            <td>{{ucwords($unificadorColumna->columna_id)}}</td>
                            <td>{{ucwords($unificadorColumna->columna_nomina_id)}}</td>
                            <td>{{ucwords($unificadorColumna->titulo)}}</td>
                            <td>{{ucwords($unificadorColumna->tipo_dato)}}</td>
                            <td>{{ucwords($unificadorColumna->indice)}}</td>
                            <td>{{ucwords($unificadorColumna->formateo_entrada)}}</td>
                            <td>{{ucwords($unificadorColumna->formateo_salida)}}</td>
                            <td>{{ucwords($unificadorColumna->inicio)}}</td>
                            <td>{{ucwords($unificadorColumna->ancho)}}</td>
                            <td>{{ucwords($unificadorColumna->campo_modelo)}}</td>
                            <td>{{ucwords($unificadorColumna->user->name)}} {{ucwords($unificadorColumna->user->lastname)}}</td>
                            <td>
                                <button type="button" class="btn btn-warning-light m-1" wire:click="formActualizar({{$unificadorColumna->id}})" title="Editar y modificar">Editar</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="formModificarModal" tabindex="-1" aria-labelledby="formModificarModalLabel" aria-hidden="true" role="dialog">
        <div class="modal-dialog modal-lg" role="document" style="width: 100%;">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formModificarModalLabel">
                        Actualizar
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="procesoActualizar">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xl-6 my-2">
                                <label for="columna_id" class="form-label">Columna</label>
                                <select class="form-select" wire:model="columna_id">
                                    <option value="">Elegir...</option>
                                    @foreach($columnas as $columna)
                                    <option value="{{$columna->id}}">{{$columna->id}} - {{ucwords($columna->titulo)}}</option>
                                    @endforeach
                                </select>
                                @error('columna_id')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="columna_nomina_id" class="form-label">Columna Nómina</label>
                                <select class="form-select" wire:model="columna_nomina_id">
                                    <option value="">Elegir...</option>
                                    @foreach($columnasNominas as $columnaNomina)
                                    <option value="{{$columnaNomina->id}}">{{$columnaNomina->id}} - {{ucwords($columnaNomina->titulo)}}</option>
                                    @endforeach
                                </select>
                                @error('columna_nomina_id')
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
                            <div class="col-xl-6 my-2">
                                <label for="tipo_dato" class="form-label">Tipo Dato</label>
                                <select class="form-select" wire:model="tipo_dato">
                                    <option value="">Elegir...</option>
                                    <option value="texto">Texto</option>
                                    <option value="numero">Número</option>
                                    <option value="fecha">Fecha</option>
                                </select>
                                @error('tipo_dato')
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
                                <label for="formateo_entrada" class="form-label">Formateo Entrada</label>
                                <select class="form-select" wire:model="formateo_entrada">
                                    <option value="">Elegir...</option>
                                    <option value="excel">Fecha Excel</option>
                                    <option value="general">General</option>
                                </select>
                                @error('formateo_entrada')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="formateo_salida" class="form-label">Formateo Salida</label>
                                <select class="form-select" wire:model="formateo_salida">
                                    <option value="">Elegir...</option>
                                    <option value="excel">Fecha Excel</option>
                                    <option value="general">General</option>
                                </select>
                                @error('formateo_salida')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="inicio" class="form-label">Inicio</label>
                                <input type="number" class="form-control" wire:model="inicio">
                                @error('inicio')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="ancho" class="form-label">Ancho</label>
                                <input type="number" class="form-control" wire:model="ancho">
                                @error('ancho')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12 my-2">
                                <label for="campo_modelo" class="form-label">Campo Modelo</label>
                                <input type="text" class="form-control" wire:model="campo_modelo">
                                @error('campo_modelo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>                                                                                    
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary" wire:click="procesoActualizar" wire:loading.attr="disabled" wire:target="procesoActualizar">Actualizar</button>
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