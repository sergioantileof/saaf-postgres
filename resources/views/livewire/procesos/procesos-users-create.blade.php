<div>
    <button type="button" class="btn btn-primary-light m-1" data-bs-toggle="modal" data-bs-target="#crearModal">Nuevo Usuario Proceso</button>

    <div wire:ignore.self class="modal fade" id="crearModal" tabindex="-1" aria-labelledby="crearModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="crearModalLabel">
                        Crear Nuevo Usuario Proceso
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="create">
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
                        <button type="button" class="btn btn-primary" wire:click="create" wire:loading.attr="disabled" wire:target="create" >Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@push('js')
<script>
    Livewire.on('cerrar-modal', function(msj){
        $('#crearModal').modal('hide');
    });

    Livewire.on('alerta', function(msj){
        Swal.fire('Mensaje', msj.titulo, 'info')
    });
</script>
@endpush
</div>