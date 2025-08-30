<div>
    <div class="row">
        <p>
            @livewire('contacto.contacto-create', ['vista' => 'informacion-contactabilidad'])
        </p>
    </div>
    <div class="row" id="tasks-container">
        @foreach($contactos as $contacto)
            <div class="col-xl-6 task-card">
                <div class="card custom-card task-pending-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between flex-wrap gap-2 m-2">
                            <div>
                                <p class="fw-semibold mb-3 d-flex align-items-center">
                                    @php
                                        if($contacto->tipo == 'email'){
                                            $icon = 'ri-mail-line';
                                        }elseif($contacto->tipo == 'celular'){
                                            $icon = 'ri-cellphone-line';
                                        }elseif($contacto->tipo == 'dirección'){
                                            $icon = 'ri-map-pin-line';
                                        }elseif($contacto->tipo == 'teléfono'){
                                            $icon = 'ri-phone-line';
                                        }
                                    @endphp
                                    <a href="javascript:void(0);"><i class="{{$icon}} fs-16 op-5 me-1 text-muted"></i></a>
                                    {{ucwords($contacto->tipo)}}
                                </p>
                                <p class="mb-3">
                                    {{ucwords($contacto->tipo)}}:
                                    @if($contacto->tipo === 'dirección')
                                        {{ucwords($contacto->valor)}} , {{ucwords($contacto->comuna)}}, {{ucwords($contacto->ciudad)}}                                        
                                    @else
                                        {{$contacto->valor}} 
                                    @endif
                                </p>
                                <p class="mb-3">
                                    Código: {{$contacto->codigo}}
                                </p>
                                <p class="mb-3">
                                    @empty($contacto->observacion)
                                        <br>
                                    @else
                                        {{ucwords($contacto->observacion)}}
                                    @endempty
                                </p>
                                <p class="mb-3">Creado el: <span class="fs-12 mb-1 text-muted">{{\Carbon\Carbon::parse($contacto->created_at)->format("d-m-Y")}}</span> a las <span class="fs-12 mb-1 text-muted">{{\Carbon\Carbon::parse($contacto->created_at)->format("H:i:s")}}</span></p>
                                <p class="mb-3">Actualizado el: <span class="fs-12 mb-1 text-muted">{{\Carbon\Carbon::parse($contacto->updated_at)->format("d-m-Y")}}</span> a las <span class="fs-12 mb-1 text-muted">{{\Carbon\Carbon::parse($contacto->updated_at)->format("H:i:s")}}</span></p>
                            </div>
                            <div>
                                <div class="btn-list">
                                    <button class="btn btn-sm btn-icon btn-wave btn-primary-light" wire:click="formModificarContacto({{$contacto->id}})" wire:loading.class="opacity-50" wire:loading.attr="disabled"><i class="ri-edit-line"></i></button>
                                </div>
                                @php
                                    $color = ($contacto->estado_id == 1) ? 'success' : 'danger';    
                                @endphp
                            <span class="badge bg-{{$color}}-transparent d-block">{{ucwords($contacto->estado->titulo)}}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div wire:ignore.self class="modal fade" id="formModificarContactabilidadModal" tabindex="-1" aria-labelledby="formModificarContactabilidadModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formModificarContactabilidadModalLabel">
                        Modifición de Contacto
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form wire:submit.prevent="modificarContacto">
                    <div class="modal-body">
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
                            @error('observacion')
                            <span class="text-danger">{{$message}}</span>
                        @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="estadoId" class="form-label">Estado</label>
                            <select class="form-select" id="estadoId" name="estadoId" wire:model="estadoId">
                                <option value="1">Activo</option>
                                <option value="2">Inactivo</option>
                            </select>
                            @error('estadoId')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary" wire:click="modificarContacto" wire:loading.attr="disabled" wire:target="modificarContacto">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@push('js')
    <script>
        Livewire.on('cerrar-modal', function(msj){
            $('#formModificarContactabilidadModal').modal('hide');
        });
        Livewire.on('abrir-modal', function(msj){
            $('#formModificarContactabilidadModal').modal('show');
        });
        Livewire.on('alerta', function(msj){
            Swal.fire('Mensaje', msj.titulo, 'info')
        });
    </script>
@endpush
</div>