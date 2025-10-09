<div>
    <a href="{{route('unificador.clientes')}}"  class="btn btn-success-light">Listado Clientes</a>

    <button type="button" class="btn btn-primary-light" data-bs-toggle="modal" data-bs-target="#crearUnificadorArchivoModal">Agregar Nuevo Archivo</button>

    <div wire:ignore.self class="modal fade" id="crearUnificadorArchivoModal" tabindex="-1" aria-labelledby="crearUnificadorArchivoModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="crearUnificadorArchivoModalLabel">
                        Crear Nuevo Archivo
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form wire:submit.prevent="create">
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
                        <button type="button" class="btn btn-primary" wire:click="create" wire:loading.attr="disabled" wire:target="create">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@push('js')
<script>
    Livewire.on('cerrar-modal', function(msj){
        $('#crearUnificadorArchivoModal').modal('hide');
    });
    Livewire.on('alerta', function(msj){
        Swal.fire('Mensaje', msj.titulo, msj.icono)
    });
</script>
@endpush
</div>