<div>
    <div class="row my-3">
        <div class="col-xl-6">
            <div class="table-responsive">
                <table class="table text-nowrap table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th colspan="3">Estados</th>
                        </tr>
                        <tr>
                            <th>Id</th>
                            <th>Título</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($estados as $estado)
                            <tr scope="row">
                                <td>{{$estado->id}}</td>
                                <td>{{ucwords($estado->titulo)}}</td>
                                <td>
                                    @can('configuracion.estados.editar')
                                        <button type="button" class="btn btn-warning-light m-1" wire:click="formActualizar({{$estado->id}})" wire:loading.class="opacity-50" wire:loading.attr="disabled">Editar</button> 
                                    @endcan
                                </td>                                
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="table-responsive">
                <table class="table text-nowrap table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th colspan="2">Estados por Módulo</th>
                            <th colspan="3">
                                <select class="form-select" wire:model.live="moduloFiltro">
                                    <option value="">Elegir...</option>
                                    <option value="caja">Caja</option>
                                    <option value="clientes">Clientes</option>
                                    <option value="comprobante">Comprobantes</option>
                                    <option value="contactos">Contactos</option>
                                    <option value="credito">Créditos</option>
                                    <option value="deudas">Detalle Nóminas</option>
                                    <option value="requerimientos">Requerimientos</option>
                                    <option value="users">Usuarios</option>
                                </select>
                            </th>
                        </tr>
                        <tr>
                            <th>Id</th>
                            <th>Estado</th>
                            <th>Módulo</th>
                            <th>Color</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($estadoModulos as $estadoModulo)
                            <tr scope="row">
                                <td>{{$estadoModulo->id}}</td>
                                <td>{{ucwords($estadoModulo->estado->titulo)}}</td>
                                <td>{{ucwords($estadoModulo->modulo)}}</td>
                                <td>{{ucwords($estadoModulo->color)}}</td>
                                <td>
                                    @can('configuracion.estados.modulos.editar')
                                        <button type="button" class="btn btn-warning-light m-1" wire:click="formActualizarEstadoModulo({{$estadoModulo->id}})" wire:loading.class="opacity-50" wire:loading.attr="disabled">Editar</button> 
                                    @endcan
                                </td>                                
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="formActualizarModal" tabindex="-1" aria-labelledby="formActualizarModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formActualizarModalLabel">
                        Actualizar Estado
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="actualizar">
                    <div class="modal-body">
                        <div class="col-xl-12 mb-1">
                            <label for="titulo" class="form-label">Título</label>
                            <input type="text" class="form-control" wire:model="titulo" {{$disabled}}>
                            @error('titulo')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        @if($disabled == "")
                            <button type="button" class="btn btn-primary" wire:click="actualizar" wire:loading.attr="disabled" wire:target="actualizar" >Actualizar</button>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="formActualizarEstadoModuloModal" tabindex="-1" aria-labelledby="formActualizarEstadoModuloModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formActualizarEstadoModuloModalLabel">
                        Actualizar Estado Modulo
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="actualizarEstadoModulo">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xl-12 mb-2">
                                <label for="estado_idEM" class="form-label">Estado</label>
                                <select class="form-select" wire:model="estado_idEM">
                                    <option value="">Elegir...</option>
                                    @foreach($estados as $estado)
                                        <option value="{{$estado->id}}">{{ucwords($estado->titulo)}}</option>
                                    @endforeach
                                </select>
                                @error('estado_idEM')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12 mb-2">
                                <label for="moduloEM" class="form-label">Módulo</label>
                                <select class="form-select" wire:model="moduloEM">
                                    <option value="">Elegir...</option>
                                    <option value="agenda_procesos">Agenda Procesos</option>
                                    <option value="alertas">Alertas</option>
                                    <option value="caja">Caja</option>
                                    <option value="clientes">Clientes</option>
                                    <option value="comprobante">Comprobantes</option>
                                    <option value="contactos">Contactos</option>
                                    <option value="credito">Créditos</option>
                                    <option value="deudas">Detalle Nóminas</option>
                                    <option value="empresas">Empresas</option>
                                    <option value="rendicion">Rendiciones</option>
                                    <option value="requerimientos">Requerimientos</option>
                                    <option value="users">Usuarios</option>
                                </select>
                                @error('moduloEM')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12 mb-2">
                                <label for="colorEM" class="form-label">Color</label>
                                <select class="form-select" wire:model="colorEM">
                                    <option value="">Elegir...</option>
                                    <option value="danger">Danger</option>
                                    <option value="dark">Dark</option>
                                    <option value="info">Info</option>
                                    <option value="light">Light</option>
                                    <option value="primary">Primary</option>
                                    <option value="secondary">Secondary</option>
                                    <option value="success">Success</option>
                                    <option value="warning">Warning</option>
                                </select>
                                @error('colorEM')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        @if($disabled == "")
                            <button type="button" class="btn btn-primary" wire:click="actualizarEstadoModulo" wire:loading.attr="disabled" wire:target="actualizarEstadoModulo" >Actualizar</button>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
@push('js')
    <script>
        Livewire.on('abrir-modal', function(msj){
            $('#formActualizarModal').modal('show');
        });
        Livewire.on('cerrar-modal', function(msj){
            $('#formActualizarModal').modal('hide');
        });
        Livewire.on('abrir-modal-em', function(msj){
            $('#formActualizarEstadoModuloModal').modal('show');
        });
        Livewire.on('cerrar-modal-em', function(msj){
            $('#formActualizarEstadoModuloModal').modal('hide');
        });        
        Livewire.on('alerta', function(msj){
            Swal.fire('Mensaje', msj.titulo, 'info')
        });
    </script>
@endpush    
</div>