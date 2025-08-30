<div>
    <button type="button" class="btn btn-primary-light" data-bs-toggle="modal" data-bs-target="#crearModal">Nuevo Concepto Auditoría</button>

    <a href="{{route('configuraciones.auditorias')}}" class="btn btn-secondary-light">Listado Auditorías</a>

    <div wire:ignore.self class="modal fade" id="crearModal" tabindex="-1" aria-labelledby="crearModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="crearModalLabel">
                        Crear Nuevo Concepto Auditoría
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="create">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xl-12 my-2">
                                <label for="titulo" class="form-label">Título</label>
                                <input type="text" class="form-control" wire:model="titulo" {{$disabled}}>
                                @error('titulo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>                        
                            <div class="col-xl-12 my-2">
                                <label for="tipo_valor" class="form-label">Tipo Valor</label>
                                <select class="form-select" wire:model="tipo_valor" {{$disabled}}>
                                    <option value="">Elegir...</option>
                                    <option value="multiple">Multiple</option>
                                    <option value="texto">Texto</option>
                                    <option value="unitario">Unitario</option>
                                </select>
                                @error('tipo_valor')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12 my-2">
                                <label for="valores" class="form-label">Valores (valor1 = titulo1, valor2 = titulo2)</label>
                                <input type="text" class="form-control" wire:model="valores" {{$disabled}}>
                                @error('valores')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div> 
                            <div class="col-xl-12 my-2">
                                <label for="valor_default" class="form-label">Valor Default</label>
                                <input type="text" class="form-control" wire:model="valor_default" {{$disabled}}>
                                @error('valor_default')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12 my-2">
                                <label for="obligatorio" class="form-label">Obligatorio</label>
                                <select class="form-select" wire:model="obligatorio" {{$disabled}}>
                                    <option value="">Elegir...</option>
                                    <option value="1">No</option>
                                    <option value="2">Si</option>
                                </select>
                                @error('obligatorio')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12 my-2">
                                <label for="estado_id" class="form-label">Estado</label>
                                <select class="form-select" wire:model="estado_id" {{$disabled}}>
                                    <option value="">Elegir...</option>
                                    <option value="1">Activo</option>
                                    <option value="2">Inactivo</option>
                                </select>
                                @error('estado_id')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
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
        $('#crearModal').modal('hide');
    });

    Livewire.on('alerta', function(msj){
        Swal.fire('Mensaje', msj.titulo, 'info')
    });
</script>
@endpush
</div>