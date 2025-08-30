<div>
    <button type="button" class="btn btn-primary-light m-2" data-bs-toggle="modal" data-bs-target="#crearContactoModal">Nuevo Contacto</button>

    @if(!empty($idDeuda))
        <a href="{{route('bitacoras.show', $idDeuda)}}" class="btn btn-success-light m-2">Ver Bitácoras</a>
    @endif

    <div wire:ignore.self class="modal fade" id="crearContactoModal" tabindex="-1" aria-labelledby="crearContactoModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="crearContactoModalLabel">
                        Crear Nuevo Contacto
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="createContacto">
                    


                    <div class="modal-body">
                        @empty(!$clientes)    
                            <div class="col-12 my-1">
                                <label for="cliente_ide" class="form-label">Cliente</label>
                                <select class="form-select @error('cliente_ide') is-invalid @enderror" name="cliente_ide" wire:model.live="cliente_ide" required>
                                    <option value="">Elegir...</option>
                                    @foreach($clientes as $cliente)
                                        <option value="{{$cliente->id}}">{{ucwords($cliente->nombres)}} {{ucwords($cliente->apellidos)}}</option>
                                    @endforeach
                                </select>
                                @error('cliente_ide')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        @else
                            <input type="hidden" name="cliente_ide" value="{{ $cliente_ide }}" />
                        @endempty
                        <div class="col-xl-12 m-2">
                            <label for="input-placeholder" class="form-label">Tipo Contacto</label>
                            <select class="form-select" aria-label="Default select example" name="tipo" wire:model.live="tipo">
                                <option>Elegir...</option>
                                <option value="email">Email</option>
                                <option value="celular">Celular</option>
                                <option value="dirección">Dirección</option>
                                <option value="teléfono">Teléfono</option>                                
                            </select>
                            @error('tipo')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 m-2">
                            <label for="input-placeholder" class="form-label">Código</label>
                            <input type="text" class="form-control @error('codigo') is-invalid @enderror" id="codigo" name="codigo" placeholder="Código" wire:model="codigo">
                            @error('codigo')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 m-2">
                            <label for="input-placeholder" class="form-label">Nombres</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombres" wire:model="nombre">
                            @error('nombre')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 m-2">
                            <label for="input-placeholder" class="form-label">Escribir: {{ucwords($tipo)}} </label>
                            <input type="text" class="form-control" id="valor" name="valor" placeholder="Escribir: {{ucwords($tipo)}}" wire:model="valor">
                            @error('valor')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>

                        @if($tipo == 'dirección')
                            <div class="col-xl-12 m-2">
                                <label for="comuna" class="form-label">Comuna</label>
                                <input type="text" class="form-control" id="comuna" name="comuna" placeholder="Comuna" wire:model="comuna">
                                @error('comuna')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12 m-2">
                                <label for="ciudad" class="form-label">Ciudad</label>
                                <input type="text" class="form-control" id="ciudad" name="ciudad" placeholder="Ciudad" wire:model="ciudad">
                                @error('ciudad')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        @endif

                        <div class="col-xl-12 m-2">
                            <label for="observacion" class="form-label">Observación</label>
                            <input type="text" class="form-control" id="observacion" name="observacion" placeholder="Observación" wire:model="observacion">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary-light m-2" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary-light m-2" wire:click="createContacto" wire:loading.attr="disabled" wire:target="createContacto" >Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @push('js')
    <script>
            Livewire.on('cerrar-modal', function(msj){
                $('#crearContactoModal').modal('hide');
        });
    </script>
    @endpush
</div>