<div>
    <div class="row my-3 border">
        <div class="col-xl-3 my-2">
            <label for="titulo" class="form-label">Rut</label>
            <input type="text" class="form-control" wire:model.live="rutFiltro">
        </div>
        <div class="col-xl-3 my-2">
            <label for="nombre" class="form-label">Razón Social</label>
            <input type="text" class="form-control" wire:model.live="razonSocialFiltro">
        </div>
    </div>
    <div class="row my-3">
        <div class="col-xl-12">
            <div class="table-responsive">
                <table class="table text-nowrap table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Rut</th>
                            <th>Razón Social</th>
                            <th>Tamaño</th>
                            <th>Región</th>
                            <th>Ciudad</th>
                            <th>Calle</th>
                            <th>Número</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    @empty(!$recaudadores)
                        <tbody>
                            @foreach($recaudadores as $recaudador)
                                <tr scope="row">
                                    <td>{{$recaudador->id}}</td>
                                    <td>{{ucwords($recaudador->rut)}}-{{ucwords($recaudador->dv)}}</td>
                                    <td>{{ucwords($recaudador->razon_social)}}</td>
                                    <td>{{ucwords($recaudador->tamano)}}</td>
                                    <td>{{ucwords($recaudador->region)}}</td>
                                    <td>{{ucwords($recaudador->ciudad)}}</td>
                                    <td>{{ucwords($recaudador->calle)}}</td>
                                    <td>{{ucwords($recaudador->numero)}}</td>
                                    <td>{{ucwords($recaudador->estado->titulo)}}</td>
                                    <td>
                                        @can('configuracion.recaudadores.modificar')
                                            <button type="button" class="btn btn-warning-light m-1" wire:click="formActualizar({{$recaudador->id}})" wire:loading.class="opacity-50" wire:loading.attr="disabled">Editar</button> 
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    @endempty
                </table>
                @if($recaudadores->hasPages())
                    <div class="row pt-3">{{$recaudadores->links()}}</div>
                @endif
            </div>
        </div>
    </div>
    <div wire:ignore.self class="modal fade" id="formActualizarRecaudadorModal" tabindex="-1" aria-labelledby="formActualizarRecaudadorModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formActualizarRecaudadorModalLabel">
                        Actualizar Recaudador ID: {{$id}}
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="actualizar">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xl-6 my-2">
                                <label for="rut" class="form-label">Rut</label>
                                <input type="number" class="form-control" wire:model="rut">
                                @error('rut')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>                        
                            <div class="col-xl-6 my-2">
                                <label for="dv" class="form-label">Dv</label>
                                <input type="text" class="form-control" wire:model="dv">
                                @error('dv')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="razon_social" class="form-label">Razón Social</label>
                                <input type="text" class="form-control" wire:model="razon_social">
                                @error('razon_social')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="tamaño" class="form-label">Tamaño</label>
                                <select class="form-select" wire:model="tamaño">
                                    <option value="">Elegir...</option>
                                    <option value="pequeña">Pequeña</option>
                                    <option value="mediana">Mediana</option>
                                    <option value="grande">Grande</option>
                                </select>
                                @error('tamaño')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>                             
                            <div class="col-xl-6 my-2">
                                <label for="región" class="form-label">Región</label>
                                <input type="text" class="form-control" wire:model="región">
                                @error('región')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="ciudad" class="form-label">Ciudad</label>
                                <input type="text" class="form-control" wire:model="ciudad">
                                @error('ciudad')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="comuna" class="form-label">Comuna</label>
                                <input type="text" class="form-control" wire:model="comuna">
                                @error('comuna')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="calle" class="form-label">Calle</label>
                                <input type="text" class="form-control" wire:model="calle">
                                @error('calle')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="numero" class="form-label">Número</label>
                                <input type="text" class="form-control" wire:model="numero">
                                @error('numero')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary" wire:click="actualizar" wire:loading.class="opacity-50" wire:loading.attr="disabled" wire:target="actualizar" >Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@push('js')
    <script>
        Livewire.on('abrir-modal', function(msj){
            $('#formActualizarRecaudadorModal').modal('show');
        });
        Livewire.on('cerrar-modal', function(msj){
            $('#formActualizarRecaudadorModal').modal('hide');
        });
        Livewire.on('alerta', function(msj){
            Swal.fire('Mensaje', msj.titulo, 'info')
        });
    </script>
@endpush
</div>