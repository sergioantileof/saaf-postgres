<div>
    <div class="row my-3 border">
        <div class="col-xs-12 col-md-6 col-xl-2 my-2">
            <label for="userIdFiltro" class="form-label">Usuario</label>
            <div wire:ignore>
            <select class="form-select" data-buscador data-model="userIdFiltro">
                <option value="">Elegir...</option>
                @foreach($users as $user)
                    <option value="{{$user->id}}">{{Str::ucfirst($user->name)}} {{Str::ucfirst($user->lastname)}}</option>
                @endforeach
            </select>
            </div>
        </div>
        <div class="col-xs-12 col-md-6 col-xl-2 my-2">
            <label for="procesoIdFiltro" class="form-label">Proceso</label>
            <div wire:ignore>
            <select class="form-select" data-buscador data-model="procesoIdFiltro">
                <option value="">Elegir...</option>
                @foreach($procesos as $proceso)
                    <option value="{{$proceso->id}}">{{$proceso->id}} - {{Str::ucfirst($proceso->titulo)}}</option>
                @endforeach
            </select>
            </div>
        </div>
        <div class="col-xs-12 col-md-6 col-xl-2 my-2">
            <label for="nominaIdFiltro" class="form-label">Nómina</label>
            <div wire:ignore>
            <select class="form-select" data-buscador data-model="nominaIdFiltro">
                <option value="">Elegir...</option>
                @foreach($nominasFiltros as $nominaFiltro)
                    <option value="{{$nominaFiltro->id}}">{{$nominaFiltro->id}} - {{Str::ucfirst($nominaFiltro->titulo)}}</option>
                @endforeach
            </select>
            </div>
        </div>
        <div class="col-xs-12 col-md-6 col-xl-2 my-2">
            <label for="emailBandejaIdFiltro" class="form-label">Email Bandejas</label>
            <div wire:ignore>
            <select class="form-select" data-buscador data-model="emailBandejaIdFiltro">
                <option value="">Elegir...</option>
                @foreach($emailsBandejas as $emailBandeja)
                    <option value="{{$emailBandeja->id}}">{{Str::ucfirst($emailBandeja->titulo)}}</option>
                @endforeach
            </select>
            </div>
        </div>
        <div class="col-xs-12 col-md-6 col-xl-2 my-2">
            <label for="estadoIdFiltro" class="form-label">Estado</label>
            <div wire:ignore>
            <select class="form-select" data-buscador data-model="estadoIdFiltro" data-allow-clear="false">
                <option value="1">Activo</option>
                <option value="2">Inactivo</option>
            </select>
            </div>
        </div>
        <div class="col-xs-12 col-md-6 col-xl-2 my-2">
            <div class="form-label">&nbsp;</div>
            <button type="button" class="btn btn-primary-light" wire:click="filtrar" wire:loading.attr="disabled">Filtrar</button>
            <button type="button" class="btn btn-secondary-light" wire:click="filtrarReset" wire:loading.attr="disabled">Borrar Filtro</button>
        </div>
    </div>    
    <div class="row my-3">
        <div class="col-xl-12">
            <div class="table-responsive">
                <table class="table text-nowrap table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Proceso</th>
                            <th>Email Bandeja</th>
                            <th>Nómina</th>
                            <th>Usuario</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    @empty(!$procesosUsers)
                        <tbody>
                            @foreach($procesosUsers as $procesoUser)
                                <tr scope="row">
                                    <td>{{$procesoUser->id}}</td>
                                    <td>{{ucfirst($procesoUser->proceso->titulo)}}</td>
                                    <td>{{!empty($procesoUser->email_bandeja) ? ucwords($procesoUser->email_bandeja->titulo) : NULL}}</td>
                                    <td>{{(isset($procesoUser->procesousersable->titulo)) ?? ucwords($procesoUser->procesousersable->titulo)}}</td>
                                    <td>{{ucwords($procesoUser->user->name)}} {{ucwords($procesoUser->user->lastname)}}</td>
                                    <td>{{ucwords($procesoUser->estado->titulo)}}</td>
                                    <td>
                                        @can('configuracion.polizas.grupos.modificar')
                                            <button type="button" class="btn btn-warning-light m-1" wire:click="formActualizar({{$procesoUser->id}})">Editar</button> 
                                        @endcan
                                        <button type="button" class="btn btn-success-light m-1" wire:click="formVisualizar({{$procesoUser->id}})">Ver</button>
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
                        Actualizar Asociación de Usuario con Proceso
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="actualizar">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xl-12 my-2">
                                <label for="userId" class="form-label">Usuario</label>
                                <div wire:ignore>
                                <select class="form-select" data-buscador data-model="userId" data-disabled-model="disabled" {{$disabled}}>
                                    <option value="">Elegir...</option>
                                    @foreach($users as $user)
                                        <option value="{{$user->id}}">{{Str::ucfirst($user->name)}} {{Str::ucfirst($user->lastname)}}</option>
                                    @endforeach
                                </select>
                                </div>
                                @error('userId')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12 my-2">
                                <label for="nominaId" class="form-label">Nómina</label>
                                <div wire:ignore>
                                <select class="form-select" data-buscador data-model="nominaId" data-disabled-model="disabled" {{$disabled}}>
                                    <option value="">Elegir...</option>
                                    @foreach($nominas as $nomina)
                                        <option value="{{$nomina->id}}">{{$nomina->id}} - {{Str::ucfirst($nomina->titulo)}}</option>
                                    @endforeach
                                </select>
                                </div>
                                @error('nominaId')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>                            
                            <div class="col-xl-12 my-2">
                                <label for="procesoId" class="form-label">Proceso</label>
                                <div wire:ignore>
                                <select class="form-select" data-buscador data-model="procesoId" data-disabled-model="disabled" {{$disabled}}>
                                    <option value="">Elegir...</option>
                                    @foreach($procesos as $proceso)
                                        <option value="{{$proceso->id}}">{{$proceso->id}} - {{Str::ucfirst($proceso->titulo)}}</option>
                                    @endforeach
                                </select>
                                </div>
                                @error('procesoId')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12 my-2">
                                <label for="emailBandejaId" class="form-label">Email Bandejas</label>
                                <div wire:ignore>
                                <select class="form-select" data-buscador data-model="emailBandejaId" data-disabled-model="disabled" {{$disabled}}>
                                    <option value="">Elegir...</option>
                                    @foreach($emailsBandejas as $emailBandeja)
                                        <option value="{{$emailBandeja->id}}">{{Str::ucfirst($emailBandeja->titulo)}}</option>
                                    @endforeach
                                </select>
                                </div>
                                @error('emailBandejaId')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12 my-2">
                                <label for="estadoId" class="form-label">Estado</label>
                                <div wire:ignore>
                                <select class="form-select" data-buscador data-model="estadoId" data-disabled-model="disabled" data-allow-clear="false" {{$disabled}}>
                                    <option value="1">Activo</option>
                                    <option value="2">Inactivo</option>
                                </select>
                                </div>
                                @error('estadoId')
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