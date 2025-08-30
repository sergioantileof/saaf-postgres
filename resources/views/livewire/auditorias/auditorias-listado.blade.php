<div>
    <div class="row my-3 border">
        <div class="col-xl-2 my-2">
            <label for="tituloF" class="form-label">Título</label>
            <input type="text" class="form-control" wire:model.live="tituloF">
        </div>
    </div>
    <div class="row my-3">
        <div class="col-xl-12">
            <div class="table-responsive">
                <table class="table text-nowrap table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>Título</th>
                            <th>Tipo</th>
                            <th>Estado</th>
                            <th>Nómina</th>
                            <th>Usuario</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    @empty(!$datos)
                        <tbody>
                            @foreach($datos as $dato)
                                <tr scope="row">
                                    <td>{{ucwords($dato->titulo)}}</td>
                                    <td>{{ucwords($dato->tipo)}}</td>
                                    <td>{{ucwords($dato->estado->titulo)}}</td>
                                    <td>{{ucwords($dato->nomina->titulo)}}</td>
                                    <td>{{ucwords($dato->user->name)}}</td>
                                    <td>
                                        @can('configuracion.lateral.auditorias.modificar')
                                            <button type="button" class="btn btn-warning-light m-1" wire:click="formActualizar({{$dato->id}})">Editar</button> 
                                        @endcan
                                        <button type="button" class="btn btn-success-light m-1" wire:click="formVisualizar({{$dato->id}})">Ver</button>
                                        <a href="{{route('configuraciones.auditorias.conceptos', $dato->id)}}"  class="btn btn-secondary-light m-1">Conceptos</button>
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
                        Auditoría: {{$titulo}}
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="actualizar">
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
                                <label for="tipo" class="form-label">Tipo</label>
                                <select class="form-select" wire:model="tipo" {{$disabled}}>
                                    <option value="">Elegir...</option>
                                    <option value="call center">Call Center</option>
                                    <option value="recaudación">Recaudación</option>
                                    <option value="conciliación">Conciliación</option>
                                </select>
                                @error('tipo')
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
                            <div class="col-xl-12 my-2">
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