<div>
    <div class="row my-3">
        <div class="table-responsive">
            <table class="table text-nowrap table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Título</th>
                        <th>Nombre</th>
                        <th>Validación</th>
                        <th>Formato</th>
                        <th>Delimitador</th>
                        <th>Usuario</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($unificadoresArchivos as $unificadorArchivo)
                        <tr scope="row">
                            <td>{{$unificadorArchivo->id}}</td>
                            <td>{{ucwords($unificadorArchivo->titulo)}}</td>
                            <td>{{ucwords($unificadorArchivo->nombre)}}</td>
                            <td>{{ucwords($unificadorArchivo->validacion)}}</td>
                            <td>{{ucwords($unificadorArchivo->formato)}}</td>
                            <td>{{ucwords($unificadorArchivo->delimitador)}}</td>
                            <td>{{ucwords($unificadorArchivo->user->name)}} {{ucwords($unificadorArchivo->user->lastname)}}</td>
                            <td>
                                <button type="button" class="btn btn-warning-light m-1" wire:click="formActualizar({{$unificadorArchivo->id}})" title="Editar y modificar">Editar</button>
                                <a href="{{route('unificador.columnas', $unificadorArchivo->id)}}" class="btn btn-success-light m-1" title="Definir los archivos involucrados">Campos</a>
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
                            <div class="col-xl-12 my-2">
                                <label for="titulo" class="form-label">Título</label>
                                <input type="text" class="form-control" wire:model="titulo">
                                @error('titulo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12 my-2">
                                <label for="nombre" class="form-label">Nombre Archivo</label>
                                <input type="text" class="form-control" wire:model="nombre">
                                @error('nombre')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>                            
                            <div class="col-xl-12 my-2">
                                <label for="validacion" class="form-label">Validación</label>
                                <select class="form-select" wire:model="validacion">
                                    <option value="">Elegir...</option>
                                    <option value="archivo">Archivo</option>
                                    <option value="inicio">Inicio</option>
                                </select>
                                @error('validacion')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12 my-2">
                                <label for="formato" class="form-label">Formato</label>
                                <select class="form-select" wire:model="formato">
                                    <option value="">Elegir...</option>
                                    <option value="excel">Excel</option>
                                    <option value="txt">TXT</option>
                                    <option value="csv">CSV</option>
                                </select>
                                @error('formato')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12 my-2">
                                <label for="delimitador" class="form-label">Delimitador</label>
                                <select class="form-select" wire:model="delimitador">
                                    <option value="">Elegir...</option>
                                    <option value="coma">Coma</option>
                                    <option value="ancho-fijo">Ancho Fijo</option>
                                    <option value="no-aplica">No Aplica</option>
                                    <option value="punto-coma">Punto y Coma</option>
                                </select>
                                @error('delimitador')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12 my-2">
                                <label for="disco_id" class="form-label">Disco</label>
                                <select class="form-select" wire:model="disco_id">
                                    <option value="">Elegir...</option>
                                    @foreach ($discos as $disco)
                                        <option value="{{$disco->id}}">{{ucwords($disco->id)}} - {{ucwords($disco->driver)}} - {{ucwords($disco->ruta)}} - {{ucwords($disco->nombre)}}</option>
                                    @endforeach
                                </select>
                                @error('disco_id')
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