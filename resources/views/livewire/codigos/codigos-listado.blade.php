<div>
    <div class="row my-3">
        <div class="col-xl-12">
            <div class="table-responsive">
                <table class="table text-nowrap table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Título</th>
                            <th>Grupo</th>
                            <th>Final</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    @empty(!$codigos)
                        <tbody>
                            @foreach($codigos as $codigo)
                                <tr scope="row">
                                    <td>{{ucwords($codigo->codigo)}}</td>
                                    <td>{{ucwords($codigo->titulo)}}</td>
                                    <td>{{ucwords($codigo->grupo)}}</td>
                                    <td>{{$codigo->final}}</td>
                                    <td>
                                        @can('configuracion.codigos.modificar')
                                            <button type="button" class="btn btn-warning-light m-1" wire:click="formActualizar('{{$codigo->codigo}}', '{{$codigo->grupo}}')">Editar</button>
                                            <button type="button" class="btn btn-danger-light m-1" onclick="eliminarCodigo('{{$codigo->codigo}}', '{{$codigo->grupo}}')">Eliminar</button> 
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
    <div wire:ignore.self class="modal fade" id="formActualizarModal" tabindex="-1" aria-labelledby="formActualizarModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formActualizarModalLabel">
                        Actualizar Código
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="actualizar">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xl-6 my-2">
                                <label for="codigo" class="form-label">Código</label>
                                <input type="text" class="form-control" wire:model="codigo" disabled>
                                @error('codigo')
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
                                <label for="grupo" class="form-label">Grupo</label>
                                <select class="form-select" wire:model="grupo" disabled>
                                    <option value="">Elegir...</option>
                                    <option value="pac">PAC</option>
                                    <option value="pat">PAT</option>
                                </select>
                                @error('grupo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="final" class="form-label">Final</label>
                                <select class="form-select" wire:model="final">
                                    <option value="">Elegir...</option>
                                    <option value="Si">Si</option>
                                    <option value="No">No</option>
                                </select>
                                @error('final')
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
        
        function eliminarCodigo(codigo, grupo)
        {
            Swal.fire({
                title: "Deseas eliminar el registro?",
                text: "La eliminación es una acción irreversible.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Si, eliminar"
                }).then((result) => {
                    if (result.isConfirmed)
                    {
                        @this.eliminar(codigo, grupo);
                    }
            });

        }

        Livewire.on('abrir-modal', function(msj){
            $('#formActualizarModal').modal('show');
        });
        Livewire.on('cerrar-modal', function(msj){
            $('#formActualizarModal').modal('hide');
        });
        Livewire.on('alerta', function(msj){
            Swal.fire('Mensaje', msj.titulo, 'info')
        });
    </script>
@endpush
</div>