<div>
    <div class="row my-3">
        <div class="col-xl-7">
            <div class="table-responsive">
                <table class="table text-nowrap table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th colspan="7">Conceptos de Comprobantes</th>
                        </tr>
                        <tr>
                            <th>Id</th>
                            <th>Código</th>
                            <th>Título</th>
                            <th>Estado</th>
                            <th>Cuenta Contable</th>
                            <th>Origen</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($comprobantesConceptos as $comprobanteConcepto)
                            <tr scope="row">
                                <td>{{$comprobanteConcepto->id}}</td>
                                <td>{{ucwords($comprobanteConcepto->codigo)}}</td>
                                <td>{{ucwords($comprobanteConcepto->titulo)}}</td>
                                <td>{{ucwords($comprobanteConcepto->estado->titulo)}}</td>
                                <td>{{ucwords($comprobanteConcepto->cuenta_contable)}}</td>
                                <td>{{ucwords($comprobanteConcepto->cuenta_origen)}}</td>
                                <td>
                                    @can('configuracion.codigos.comprobantes.modificar')
                                        <button type="button" class="btn btn-warning-light m-1" wire:click="formActualizar({{$comprobanteConcepto->id}})" wire:loading.class="opacity-50" wire:loading.attr="disabled">Editar</button> 
                                    @endcan
                                </td>                                
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="col-xl-5">
            <div class="table-responsive">
                <table class="table text-nowrap table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th colspan="2">
                                Grupo por Conceptos
                                <select class="form-select" wire:model.live="conceptoId">
                                    <option value="">Elegir...</option>
                                    @foreach($comprobantesConceptos as $comprobanteConcepto)
                                    <option value="{{$comprobanteConcepto->id}}">{{$comprobanteConcepto->codigo}} - {{ucwords($comprobanteConcepto->titulo)}}</option>
                                    @endforeach
                                </select>
                            </th>
                            <th colspan="2">
                                <button type="button" class="btn btn-primary-light" data-bs-toggle="modal" data-bs-target="#formCrearNuevoGrupoModal">Nuevo Grupo Concepto</button>
                            </th>                            
                        </tr>
                        <tr>
                            <th>Concepto Id</th>
                            <th>Título</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($comprobantesConceptosGrupos as $comprobanteConceptoGrupo)
                            <tr scope="row">
                                <td>{{$comprobanteConceptoGrupo->concepto_id}}</td>
                                <td>{{ucwords($comprobanteConceptoGrupo->titulo)}}</td>
                                <td>{{ucwords($comprobanteConceptoGrupo->estado->titulo)}}</td>
                                <td>
                                    @can('configuracion.codigos.comprobantes.modificar')
                                        <button type="button" class="btn btn-danger-light m-1" onclick="eliminarGrupo({{$comprobanteConceptoGrupo->concepto_id}}, '{{$comprobanteConceptoGrupo->titulo}}', {{$comprobanteConceptoGrupo->estado_id}})" wire:loading.class="opacity-50" wire:loading.attr="disabled">Eliminar</button> 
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
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formActualizarModalLabel">
                        Actualizar Concepto de Comprobante
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="actualizar">
                    <div class="modal-body">
                        <div class="col-xl-12 mb-1">
                            <label for="codigo" class="form-label">Código</label>
                            <input type="text" class="form-control" wire:model="codigo" {{$disabled}}>
                            @error('codigo')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="titulo" class="form-label">Título</label>
                            <input type="text" class="form-control" wire:model="titulo" {{$disabled}}>
                            @error('titulo')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="cuenta_contable" class="form-label">Cuenta Contable</label>
                            <input type="text" class="form-control" wire:model="cuenta_contable" {{$disabled}}>
                            @error('cuenta_contable')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="cuenta_origen" class="form-label">Cuenta Origen</label>
                            <select class="form-select" wire:model="cuenta_origen" {{$disabled}}>
                                <option value="">Elegir...</option>
                                <option value="debito">Débito</option>
                                <option value="credito">Crédito</option>
                            </select>
                            @error('cuenta_origen')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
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

    <div wire:ignore.self class="modal fade" id="formCrearNuevoGrupoModal" tabindex="-1" aria-labelledby="formCrearNuevoGrupoModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formCrearNuevoGrupoModalLabel">
                        Nuevo Grupo Concepto
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="createGrupo">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xl-12 mb-2">
                                <label for="estado_idEM" class="form-label">Concepto Id</label>
                                <select class="form-select" wire:model="conceptoIdGrupo">
                                    <option value="">Elegir...</option>
                                    @foreach($comprobantesConceptos as $comprobanteConcepto)
                                        <option value="{{$comprobanteConcepto->id}}">{{$comprobanteConcepto->codigo}} - {{ucwords($comprobanteConcepto->titulo)}}</option>
                                    @endforeach
                                </select>
                                @error('estado_idEM')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12 mb-1">
                                <label for="tituloGrupo" class="form-label">Título</label>
                                <input type="text" class="form-control" wire:model="tituloGrupo" {{$disabled}}>
                                @error('tituloGrupo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12 mb-1">
                                <label for="estadoIdGrupo" class="form-label">Estado</label>
                                <select class="form-select" wire:model="estadoIdGrupo" {{$disabled}}>
                                    <option value="">Elegir...</option>
                                    <option value="1">Activo</option>
                                    <option value="2">Inactivo</option>
                                </select>
                                @error('estadoIdGrupo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        @if($disabled == "")
                            <button type="button" class="btn btn-primary" wire:click="createGrupo" wire:loading.attr="disabled" wire:target="createGrupo" >Actualizar</button>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>

@push('js')
    <script>
        function eliminarGrupo(conceptoId, titulo, estadoId)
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
                        @this.eliminarGrupo(conceptoId, titulo, estadoId);
                    }
            });

        }        
        Livewire.on('abrir-modal', function(msj){
            $('#formActualizarModal').modal('show');
        });
        Livewire.on('cerrar-modal', function(msj){
            $('#formActualizarModal').modal('hide');
        });
        Livewire.on('abrir-modal-em', function(msj){
            $('#formCrearNuevoGrupoModal').modal('show');
        });
        Livewire.on('cerrar-modal-em', function(msj){
            $('#formCrearNuevoGrupoModal').modal('hide');
        });        
        Livewire.on('alerta', function(msj){
            Swal.fire('Mensaje', msj.titulo, 'info')
        });
    </script>
@endpush    
</div>