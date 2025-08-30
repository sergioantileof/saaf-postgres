<div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#crearColumnaModal">Nueva Columna</button>

    <div wire:ignore.self class="modal fade" id="crearColumnaModal" tabindex="-1" aria-labelledby="crearColumnaModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="crearColumnaModalLabel">
                        Crear Nueva Columna
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="create">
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
                                    <option value="si">Si</option>
                                    <option value="no">No</option>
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
                        <button type="button" class="btn btn-primary" wire:click="create" wire:loading.attr="disabled" wire:target="create" >Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@push('js')
<script>
    Livewire.on('cerrar-modal', function(msj){
        $('#crearColumnaModal').modal('hide');
    });
    Livewire.on('alerta', function(msj){
        Swal.fire('Mensaje', msj.titulo, 'info')
    });
</script>
@endpush
</div>