<div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#crearUsuarioModal">Nuevo Cliente</button>

    <div wire:ignore.self class="modal fade" id="crearUsuarioModal" tabindex="-1" aria-labelledby="crearUsuarioModal" data-bs-keyboard="false" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog  modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="staticBackdropLabel2">
                        Crear nuevo cliente
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form wire:submit.prevent="createCliente">
                    
                    <input type="hidden" name="empresa_ide" value="{{ $empresa_ide }}" />
                
                    <div class="modal-body">
                        <div class="container">
                            <div class="row p-4">
                                <div class="col-12 my-1">
                                    <label for="cobro_id" class="form-label">Nómina</label>
                                    <select class="form-select" name="cobro_id" wire:model="cobro_id" required>
                                        <option value="">Elegir...</option>
                                        @foreach($nominas as $nomina)
                                        <option value="{{$nomina->id}}">{{ucwords($nomina->titulo)}}</option>
                                        @endforeach
                                    </select>
                                    @error('cobro_id')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div> 

                                <div class="col-12 my-1">
                                    <label for="nombres" class="form-label">Nombres</label>
                                    <input type="text" class="form-control @error('nombres') is-invalid @enderror" id="nombres" name="nombres" placeholder="Nombres" wire:model="nombres">
                                    @error('nombres')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-12 my-1">
                                    <label for="apellidos" class="form-label">Apellidos</label>
                                    <input type="text" class="form-control" id="apellidos" name="apellidos" placeholder="Apellidos" wire:model="apellidos">
                                    @error('apellidos')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-12 my-1">
                                    <label for="rut" class="form-label">Rut</label>
                                    <input type="text" class="form-control" id="rut" name="rut" placeholder="Rut" wire:model="rut">
                                    @error('rut')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-12 my-1">
                                    <label for="dv" class="form-label">Dv</label>
                                    <input type="text" class="form-control" id="dv" name="dv" placeholder="Dv" wire:model="dv">
                                    @error('dv')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-12 my-1">
                                    <label for="tipo_persona" class="form-label">Tipo Persona</label>
                                    <select class="form-select" name="tipo_persona" wire:model="tipo_persona" required>
                                        <option value="">Elegir...</option>
                                        <option value="natural">Natural</option>
                                        <option value="juridica">Jurídica</option>
                                    </select>
                                    @error('tipo_persona')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>                        
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary" wire:click="createCliente" wire:loading.attr="disabled" wire:target="createCliente" >Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@push('js')
<script>
Livewire.on('cerrar-modal', function(msj){
    $('#crearUsuarioModal').modal('hide');
});
</script>
@endpush
</div>