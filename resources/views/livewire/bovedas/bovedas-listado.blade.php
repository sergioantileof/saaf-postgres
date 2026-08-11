<div>
    <div class="row my-3">
        <div class="col-xl-12">
            <div class="table-responsive">
                <table class="table text-nowrap table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Título</th>
                            <th>Subtítulo</th>
                            <th>Tipo</th>
                            <th>Cliente Key</th>
                            <th>Expira En</th>
                            <th>Fecha Expiración</th>
                            <th>Limit</th>
                            <th>Usuario</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bovedas as $boveda)
                            <tr scope="row">
                                <td>{{$boveda->id}}</td>
                                <td>{{ucwords($boveda->titulo)}}</td>
                                <td>{{ucwords($boveda->subtitulo)}}</td>
                                <td>{{$boveda->tipo}}</td>
                                <td>{{$boveda->cliente_key}}</td>
                                <td>{{$boveda->expira_en}}</td>
                                <td>{{$boveda->expira_fecha}}</td>
                                <td>{{$boveda->limit}}</td>
                                <td>{{(!empty($boveda->user)) ? ucwords($boveda->user->name . ' ' . $boveda->user->lastname) : NULL}}</td>
                                <td>
                                    @can('configuracion.lateral.bovedas.modificar')
                                        <button type="button" class="btn btn-warning-light m-1" wire:click="formActualizar({{$boveda->id}})" wire:loading.class="opacity-50" wire:loading.attr="disabled" wire:target="formActualizar">Editar</button> 
                                    @endcan
                                    @can('configuracion.lateral.bovedas.modificar.password')
                                        <button type="button" class="btn btn-danger-light m-1" wire:click="formActualizarPassword({{$boveda->id}})" wire:loading.class="opacity-50" wire:loading.attr="disabled" wire:target="formActualizarPassword">Cambio Contraseña</button>
                                    @endcan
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
                        Actualizar Bóveda ID: {{$id}}
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="actualizar">
                    <div class="modal-body">
                        <div class="col-xl-12 mb-1">
                            <label for="titulo" class="form-label">Título</label>
                            <input type="text" class="form-control" wire:model="titulo">
                            @error('titulo')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="subtitulo" class="form-label">Subtítulo</label>
                            <input type="text" class="form-control" wire:model="subtitulo">
                            @error('subtitulo')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="tipo" class="form-label">Tipo</label>
                            <input type="text" class="form-control" wire:model="tipo">
                            @error('tipo')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="url_externa" class="form-label">URL Externa</label>
                            <input type="text" class="form-control" wire:model="url_externa">
                            @error('url_externa')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>                        
                        <div class="col-xl-12 mb-1">
                            <label for="cliente_key" class="form-label">Cliente Key</label>
                            <input type="text" class="form-control" wire:model="cliente_key">
                            @error('cliente_key')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="expira_en" class="form-label">Expira En</label>
                            <input type="number" class="form-control" wire:model="expira_en">
                            @error('expira_en')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="expira_fecha" class="form-label">Expira Fecha</label>
                            <input type="date" class="form-control" wire:model="expira_fecha">
                            @error('expira_fecha')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="limit" class="form-label">Límite</label>
                            <input type="number" class="form-control" wire:model="limit">
                            @error('limit')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary" wire:click="actualizar" wire:loading.attr="disabled" wire:target="actualizar">Actualizar</button>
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
                        Actualizar Contraseña Bóveda ID: {{$id}}
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="actualizarPassword">
                    <div class="modal-body">
                        <div class="col-xl-12 mb-1">
                            <label for="secret_keyMod" class="form-label">Secret Key</label>
                            <input type="password" class="form-control" wire:model="secret_keyMod">
                            @error('secret_keyMod')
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