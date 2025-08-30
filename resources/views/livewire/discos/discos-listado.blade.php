<div>
    <div class="row my-3">
        <div class="col-xl-12">
            <div class="table-responsive">
                <table class="table text-nowrap table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Proceso</th>
                            <th>Driver</th>
                            <th>Ruta</th>
                            <th>Key</th>
                            <th>Nombre / URL / Región</th>
                            <th>Puerto</th>
                            <th>Tiempo</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($discos as $disco)
                            <tr scope="row">
                                <td>{{$disco->id}}</td>
                                <td>{{ucwords($disco->proceso->titulo)}}</td>
                                <td>{{ucwords($disco->driver)}}</td>
                                <td>{{$disco->ruta}}</td>
                                <td>{{$disco->key}}</td>
                                <td>{{$disco->nombre}}<br /><br />{{$disco->url}}<br /><br />{{$disco->region}}</td>
                                <td>{{$disco->puerto}}</td>
                                <td>{{$disco->tiempo}}</td>
                                <td>{{ucwords($disco->estado->titulo)}}</td>
                                <td>
                                    <button type="button" class="btn btn-warning-light m-1" wire:click="formActualizar({{$disco->id}})">Editar</button> 
                                    <button type="button" class="btn btn-danger-light m-1" wire:click="formActualizarPassword({{$disco->id}})">Contraseña</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="formActualizarDiscoModal" tabindex="-1" aria-labelledby="formActualizarDiscoModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formActualizarDiscoModalLabel">
                        Actualizar Disco ID: {{$id}}
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="actualizar">
                    <div class="modal-body">
                        <div class="col-xl-12 mb-1">
                            <label for="procesoIdMod" class="form-label">Proceso</label>
                            <select class="form-select" wire:model="procesoIdMod">
                                <option value="">Elegir...</option>
                                @foreach($procesos as $proceso)
                                <option value="{{$proceso->id}}">{{ucwords($proceso->modulo)}}: {{ucwords($proceso->titulo)}}</option>
                                @endforeach
                            </select>
                            @error('procesoIdMod')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="driverMod" class="form-label">Driver</label>
                            <select class="form-select" wire:model="driverMod">
                                <option value="">Elegir...</option>
                                <option value="s3">S3</option>
                                <option value="sftp">SFTP</option>
                            </select>
                            @error('driverMod')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="rutaMod" class="form-label">Ruta</label>
                            <input type="text" class="form-control" wire:model="rutaMod">
                            @error('rutaMod')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="keyMod" class="form-label">Key</label>
                            <input type="text" class="form-control" wire:model="keyMod">
                            @error('keyMod')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="nombreMod" class="form-label">Nombre</label>
                            <input type="text" class="form-control" wire:model="nombreMod">
                            @error('nombreMod')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="regionMod" class="form-label">Región</label>
                            <input type="text" class="form-control" wire:model="regionMod">
                            @error('regionMod')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="urlMod" class="form-label">URL</label>
                            <input type="text" class="form-control" wire:model="urlMod">
                            @error('urlMod')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="estadoIdMod" class="form-label">Estado</label>
                            <select class="form-select" wire:model="estadoIdMod">
                                <option value="">Elegir...</option>
                                <option value="1">Activo</option>
                                <option value="2">Inactivo</option>
                            </select>
                            @error('estadoIdMod')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="puertoMod" class="form-label">Puerto</label>
                            <input type="number" class="form-control" wire:model="puertoMod">
                            @error('puertoMod')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="tiempoMod" class="form-label">Tiempo</label>
                            <input type="number" class="form-control" wire:model="tiempoMod">
                            @error('tiempoMod')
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

    <div wire:ignore.self class="modal fade" id="formActualizarPasswordDiscoModal" tabindex="-1" aria-labelledby="formActualizarPasswordDiscoModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formActualizarPasswordDiscoModalLabel">
                        Actualizar Contraseña Disco ID: {{$id}}
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="actualizarPassword">
                    <div class="modal-body">
                        <div class="col-xl-12 mb-1">
                            <label for="claveMod" class="form-label">Contraseña</label>
                            <input type="password" class="form-control" wire:model="claveMod">
                            @error('claveMod')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary" wire:click="actualizarPassword" wire:loading.attr="disabled" wire:target="actualizarPassword" >Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@push('js')
    <script>
        Livewire.on('abrir-modal-pass', function(msj){
            $('#formActualizarPasswordDiscoModal').modal('show');
        });
        Livewire.on('cerrar-modal-pass', function(msj){
            $('#formActualizarPasswordDiscoModal').modal('hide');
        });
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