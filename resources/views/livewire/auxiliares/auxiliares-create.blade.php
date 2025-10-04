<div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#crearTablaAuxiliarModal">Nuevo Registro</button>

    <div wire:ignore.self class="modal fade" id="crearTablaAuxiliarModal" tabindex="-1" aria-labelledby="crearTablaAuxiliarModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="crearTablaAuxiliarModalLabel">
                        Crear Nuevo Registro Tabla Auxiliar
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="create">
                    <div class="modal-body">
                        <div class="col-xl-12 mb-1">
                            <label for="nominaId" class="form-label">Nómina</label>
                            <select class="form-select" wire:model="nominaId">
                                <option value="">Elegir...</option>
                                @foreach($nominas as $nomina)
                                    <option value="{{$nomina->id}}">{{$nomina->id}} - {{ucwords($nomina->titulo)}}</option>                                    
                                @endforeach
                            </select>
                            @error('nominaId')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="grupo" class="form-label">Grupo</label>
                            <select class="form-select" wire:model="grupo">
                                <option value="">Elegir...</option>
                                <option value="entrada">Entrada</option>
                                <option value="salida">Salida</option>
                                <option value="respuesta">Respuesta</option>
                                <option value="reporte">Reporte</option>
                                <option value="grafico">Gráfico</option>
                                <option value="todo">Todos</option>
                            </select>
                            @error('grupo')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="titulo" class="form-label">Título</label>
                            <input type="text" class="form-control" wire:model="titulo">
                            @error('titulo')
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
                            <label for="valor_1" class="form-label">Valor 1</label>
                            <input type="text" class="form-control" wire:model="valor_1">
                            @error('valor_1')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="valor_2" class="form-label">Valor 2</label>
                            <input type="text" class="form-control" wire:model="valor_2">
                            @error('valor_2')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="valor_3" class="form-label">Valor 3</label>
                            <input type="text" class="form-control" wire:model="valor_3">
                            @error('valor_3')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="valor_4" class="form-label">Valor 4</label>
                            <input type="text" class="form-control" wire:model="valor_4">
                            @error('valor_4')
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
        $('#crearTablaAuxiliarModal').modal('hide');
    });
    Livewire.on('alerta', function(msj){
        Swal.fire('Mensaje', msj.titulo, 'info')
    });
</script>
@endpush
</div>