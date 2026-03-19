<div>
    <div class="row my-3 border">
        <div class="col-xl-2 my-2">
            <label for="codigoF" class="form-label">Código</label>
            <select class="form-select" wire:model.live="codigoF">
                <option value="">Elegir...</option>
                <option value="uf">UF</option>
                <option value="ivp">IVP</option>
                <option value="dolar">Dolar</option>
                <option value="euro">Euro</option>
                <option value="ipc">IPC</option>
                <option value="utm">UTM</option>
            </select>               
        </div>
        <div class="col-xl-2 my-2">
            <label for="fechaFI" class="form-label">Fecha Inicial</label>
            <input type="date" class="form-control" wire:model.live="fechaFI">
        </div>
        <div class="col-xl-2 my-2">
            <label for="fechaFF" class="form-label">Fecha Final</label>
            <input type="date" class="form-control" wire:model.live="fechaFF">
        </div>
        <div class="col-xl-2 my-2 pt-3">
            <button type="button" class="btn btn-primary-light m-2" wire:click="borrarFiltros">Borrar Filtros</button>
        </div>
    </div>
    <div class="row my-3">
        <div class="col-xl-12">
            <div class="table-responsive">
                <table class="table text-nowrap table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>Código Moneda</th>
                            <th>Fecha</th>
                            <th>Valor</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    @empty(!$indicadores)
                        <tbody>
                            @foreach($indicadores as $indicador)
                                <tr scope="row">
                                    <td>{{strtoupper($indicador->codigo)}}</td>
                                    <td>{{$indicador->fecha->format("d-m-Y")}}</td>
                                    <td>{{$indicador->valor}}</td>
                                    <td>
                                        @can('configuracion.lateral.tasascambios.modificar')
                                            <button type="button" class="btn btn-warning-light m-1" wire:click="formActualizar({{$indicador->id}})">Editar</button> 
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
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formActualizarModalLabel">
                        Actualizar Tasa de Cambio: {{$codigo}} {{$fecha}}
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="actualizar">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xl-12 my-2">
                                <label for="codigo" class="form-label">Código</label>
                                <select class="form-select" wire:model="codigo" {{$disabled}}>
                                    <option value="">Elegir...</option>
                                    <option value="uf">UF</option>
                                    <option value="ivp">IVP</option>
                                    <option value="dolar">Dolar</option>
                                    <option value="euro">Euro</option>
                                    <option value="ipc">IPC</option>
                                    <option value="utm">UTM</option>
                                </select>                                
                                @error('codigo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>                         
                            <div class="col-xl-12 my-2">
                                <label for="fecha" class="form-label">Fecha</label>
                                <input type="date" class="form-control" wire:model="fecha" {{$disabled}}>
                                @error('fecha')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>                        
                            <div class="col-xl-12 my-2">
                                <label for="valor" class="form-label">Valor</label>
                                <input type="number" class="form-control" wire:model="valor" {{$disabled}} step="0.01">
                                @error('valor')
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
            Swal.fire('Mensaje', msj.titulo, msj.icono)
        });
    </script>
@endpush
</div>