<div>
    <div class="row my-3">
        <div class="table-responsive">
            <table class="table text-nowrap table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Título</th>
                        <th>Código</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sucursales as $sucursal)
                        <tr scope="row">
                            <td>{{$sucursal->id}}</td>
                            <td>{{ucwords($sucursal->titulo)}}</td>
                            <td>{{ucwords($sucursal->codigo)}}</td>
                            <td>
                                <button type="button" class="btn btn-warning-light m-1" wire:click="formActualizar({{$sucursal->id}})" title="Editar y modificar">Editar</button>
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
                <div class="modal-body">
                    <form wire:submit="procesoActualizar">
                        <div class="table-responsive">
                            <div class="col-xl-12 m-1">
                                <label for="titulo" class="form-label">Título</label>
                                <input type="text" class="form-control" wire:model="titulo">
                                @error('titulo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12 m-1">
                                <label for="codigo" class="form-label">Código</label>
                                <input type="text" class="form-control" wire:model="codigo">
                                @error('codigo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="modal-footer d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                            <button type="button" class="btn btn-primary" wire:click="procesoActualizar" wire:loading.class="opacity-50" wire:loading.attr="disabled">Modificar</button>
                        </div>
                    </form>
                </div>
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