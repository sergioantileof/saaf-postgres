<div>
    <div class="row my-3">
        <div class="table-responsive">
            <table class="table text-nowrap table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Título</th>
                        <th>Nómina</th>
                        <th>Usuario</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($unificadoresClientes as $unificadorCliente)
                        <tr scope="row">
                            <td>{{$unificadorCliente->id}}</td>
                            <td>{{ucwords($unificadorCliente->titulo)}}</td>
                            <td>{{$unificadorCliente->nomina->id}} - {{ucwords($unificadorCliente->nomina->titulo)}}</td>
                            <td>{{ucwords($unificadorCliente->user->name)}} {{ucwords($unificadorCliente->user->lastname)}}</td>
                            <td>
                                <button type="button" class="btn btn-warning-light m-1" wire:click="formActualizar({{$unificadorCliente->id}})" title="Editar y modificar">Editar</button>
                                <a href="{{route('unificador.archivos', $unificadorCliente->id)}}" class="btn btn-success-light m-1" title="Definir los archivos involucrados">Archivos</a>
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
                            <div class="col-xl-6 my-2">
                                <label for="titulo" class="form-label">Título</label>
                                <input type="text" class="form-control" wire:model="titulo">
                                @error('titulo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="cobro_id" class="form-label">Nómina</label>
                                <select class="form-select" wire:model="cobro_id">
                                    <option value="">Elegir...</option>
                                    @foreach ($nominas as $nomina)
                                    <option value="{{$nomina->id}}">{{$nomina->id}} - {{ucwords($nomina->titulo)}}</option>                                    
                                    @endforeach
                                </select>
                                @error('cobro_id')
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