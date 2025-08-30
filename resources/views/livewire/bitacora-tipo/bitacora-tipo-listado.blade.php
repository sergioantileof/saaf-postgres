<div>
    <div class="row my-3">
        <div class="table-responsive">
            <table class="table text-nowrap table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th colspan="5">&nbsp;</th>
                        <th>
                            <select class="form-select" wire:model.live="nominaIdFiltro">
                                <option value="">Elegir...</option>
                                @foreach($nominasFiltros as $nominaFiltro)
                                    <option value="{{$nominaFiltro->id}}">{{ucwords($nominaFiltro->titulo)}}</option>
                                @endforeach
                            </select>
                        </th>
                        <th>&nbsp;</th>
                    </tr>                
                </thead>
                <tr>
                    <th>Id</th>
                    <th>Clasificación</th>
                    <th>Descripción</th>
                    <th>Módulo</th>
                    <th>Estado</th>
                    <th>Nómina</th>
                    <th>Acciones</th>
                </tr>
                <tbody>
                    @empty(!$bitacoratipos)
                        @foreach($bitacoratipos as $bitacoratipo)
                            <tr scope="row">
                                <td>{{$bitacoratipo->id}}</td>
                                <td>{{$bitacoratipo->clasificacion}}</td>
                                <td>{{ucwords($bitacoratipo->descripcion)}}</td>
                                <td>{{ucwords($bitacoratipo->modulo)}}</td>
                                <td>{{ucwords($bitacoratipo->estado->titulo)}}</td>
                                <td>{{ucwords($bitacoratipo->cobro->titulo)}}</td>
                                <td>
                                    @can('configuracion.bitacora.tipos.editar')
                                        <button type="button" class="btn btn-warning-light m-1" wire:click="formActualizar({{$bitacoratipo->id}})" wire:loading.class="opacity-50" wire:loading.attr="disabled">Editar</button> 
                                    @endcan
                                    <button type="button" class="btn btn-success-light m-1" wire:click="formVisualizar({{$bitacoratipo->id}})" wire:loading.class="opacity-50" wire:loading.attr="disabled">Ver</button>
                                </td>
                            </tr>
                        @endforeach
                    @endempty
                </tbody>
            </table>
        </div>
    </div>
    <div wire:ignore.self class="modal fade" id="formActualizarModal" tabindex="-1" aria-labelledby="formActualizarModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formActualizarModalLabel">
                        Actualizar Tipo Bitácora
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="actualizar">
                    <div class="modal-body">
                        <div class="col-xl-12 mb-1">
                            <label for="clasificacion" class="form-label">Clasificación</label>
                            <input type="text" class="form-control" wire:model="clasificacion" {{$disabled}}>
                            @error('clasificacion')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <input type="text" class="form-control" wire:model="descripcion" {{$disabled}}>
                            @error('descripcion')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="modulo" class="form-label">Módulo</label>
                            <input type="text" class="form-control" wire:model="modulo" {{$disabled}}>
                            @error('modulo')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="cobro_id" class="form-label">Nómina</label>
                            <select class="form-select" wire:model="cobro_id" {{$disabled}}>
                                <option value="">Elegir...</option>
                                @foreach($nominas as $nomina)
                                    <option value="{{$nomina->id}}">{{ucwords($nomina->titulo)}}</option>
                                @endforeach
                            </select>
                            @error('cobro_id')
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
@push('js')
    <script>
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