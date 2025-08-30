<div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#crearDiscoModal">Nuevo Disco</button>

    <div wire:ignore.self class="modal fade" id="crearDiscoModal" tabindex="-1" aria-labelledby="crearDiscoModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="crearDiscoModalLabel">
                        Crear Nuevo Disco
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="create">
                    <div class="modal-body">
                        <div class="col-xl-12 mb-1">
                            <label for="procesoId" class="form-label">Proceso</label>
                            <select class="form-select" wire:model="procesoId">
                                <option value="">Elegir...</option>
                                @foreach($procesos as $proceso)
                                <option value="{{$proceso->id}}">{{ucwords($proceso->modulo)}}: {{ucwords($proceso->titulo)}}</option>
                                @endforeach
                            </select>
                            @error('procesoId')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="driver" class="form-label">Driver</label>
                            <select class="form-select" wire:model="driver">
                                <option value="">Elegir...</option>
                                <option value="s3">S3</option>
                                <option value="sftp">SFTP</option>
                            </select>
                            @error('driver')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="ruta" class="form-label">Ruta</label>
                            <input type="text" class="form-control" wire:model="ruta">
                            @error('ruta')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="key" class="form-label">Key</label>
                            <input type="text" class="form-control" wire:model="key">
                            @error('key')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="clave" class="form-label">Contraseña</label>
                            <input type="password" class="form-control" wire:model="clave">
                            @error('clave')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" wire:model="nombre">
                            @error('nombre')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="region" class="form-label">Región</label>
                            <input type="text" class="form-control" wire:model="region">
                            @error('region')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="url" class="form-label">URL</label>
                            <input type="text" class="form-control" wire:model="url">
                            @error('url')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="puerto" class="form-label">Puerto</label>
                            <input type="number" class="form-control" wire:model="puerto">
                            @error('puerto')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="tiempo" class="form-label">Tiempo</label>
                            <input type="number" class="form-control" wire:model="tiempo">
                            @error('tiempo')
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