<div>
    <a href="{{route('unificador.archivos', $idCliente)}}"  class="btn btn-success-light">Listado Archivos</a>

    <button type="button" class="btn btn-primary-light" data-bs-toggle="modal" data-bs-target="#crearUnificadorColumnaModal">Agregar Nuevo Archivo</button>

    <div wire:ignore.self class="modal fade" id="crearUnificadorColumnaModal" tabindex="-1" aria-labelledby="crearUnificadorColumnaModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="crearUnificadorColumnaModalLabel">
                        Crear Nueva Columna
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form wire:submit.prevent="create">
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
                        <button type="button" class="btn btn-primary" wire:click="create" wire:loading.attr="disabled" wire:target="create">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@push('js')
<script>
    Livewire.on('cerrar-modal', function(msj){
        $('#crearUnificadorColumnaModal').modal('hide');
    });
    Livewire.on('alerta', function(msj){
        Swal.fire('Mensaje', msj.titulo, msj.icono)
    });
</script>
@endpush
</div>