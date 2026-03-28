<div>
    <button type="button" class="btn btn-secondary-light" data-bs-toggle="modal" data-bs-target="#crearCobroComunicacionModal">Nuevo Ciclo</button>

    <div wire:ignore.self class="modal fade" id="crearCobroComunicacionModal" tabindex="-1" aria-labelledby="crearCobroComunicacionModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="crearCobroComunicacionModalLabel">
                        Nuevo Ciclo de Comunicación
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="createComunicacionCiclo">
                    <div class="modal-body">
                        <div class="row">
                        <div class="row">
                            <div class="col-4 my-1">
                                <label for="metodo" class="form-label">Método</label>
                                <select class="form-select" wire:model="metodo">
                                    <option value="">Elegir...</option>
                                    <option value="email">Email</option>
                                    <option value="sms">SMS</option>
                                    <option value="whatsapp">Whatsapp</option>
                                    <option value="llamado">Llamado</option>
                                </select>
                                @error('metodo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>                            
                            <div class="col-4 my-1">
                                <label for="accion" class="form-label">Acción</label>
                                <select class="form-select" wire:model="accion">
                                    <option value="">Elegir...</option>
                                    <option value="manual">Manual</option>
                                    <option value="automático">Automático</option>
                                </select>
                                @error('accion')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>                            
                            <div class="col-4 my-1">
                                <label for="secuencia" class="form-label">Secuencia</label>
                                <select class="form-select" wire:model="secuencia">
                                    <option value="">Elegir...</option>
                                    <option value="1">Primero</option>
                                    <option value="2">Segundo</option>
                                    <option value="3">Tercero</option>
                                    <option value="4">Cuarto</option>
                                    <option value="5">Quinto</option>
                                </select>
                                @error('secuencia')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-4 my-1">
                                <label for="evento" class="form-label">Evento</label>
                                <select class="form-select" name="evento" wire:model="evento">
                                    <option value="">Elegir...</option>
                                    <option value="inicial">Inicial</option>
                                    <option value="leído">Leído</option>
                                    <option value="no leído">No Leído</option>
                                    <option value="rebotes">Rebotes</option>
                                </select>
                                @error('evento')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-4 my-1">
                                <label for="estados" class="form-label">Estados del Evento</label>
                                <input type="text" class="form-control" name="estados" wire:model="estados">
                                @error('estados')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-4 my-1">
                                <label for="espera_tipo" class="form-label">Tipo de Espera</label>
                                <select class="form-select" wire:model="espera_tipo">
                                    <option value="">Elegir...</option>
                                    <option value="dias">Días</option>
                                    <option value="horas">Horas</option>
                                    <option value="no definido">No Definido</option>
                                </select>
                                @error('espera_tipo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-4 my-1">
                                <label for="espera_tiempo" class="form-label">Tiempo de Espera</label>
                                <input type="text" class="form-control" wire:model="espera_tiempo">
                                @error('espera_tiempo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-4 my-1">
                                <label for="template_id" class="form-label">Template</label>
                                <select class="form-select" wire:model="template_id">
                                    <option value="">Elegir...</option>
                                    @foreach($templates as $template)
                                        <option value="{{$template->id}}">{{$template->id}} - {{ucwords($template->nombre)}}</option>
                                    @endforeach
                                </select>
                                @error('template_id')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-4 my-1">
                                <label for="proveedor" class="form-label">Proveedor</label>
                                <select class="form-select" wire:model="proveedor">
                                    <option value="">Elegir...</option>
                                    <option value="brevo">Brevo</option>
                                    <option value="fidelizador">Fidelizador</option>
                                    <option value="meta">Meta</option>
                                    <option value="sentraland">Sentraland</option>
                                </select>
                                @error('proveedor')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-4 my-1">
                                <label for="variables" class="form-label">Utiliza Variables</label>
                                <select class="form-select" wire:model="variables">
                                    <option value="">Elegir...</option>
                                    <option value="1">Si</option>
                                    <option value="0">No</option>
                                </select>
                                @error('variables')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div> 
                            <div class="col-4 my-1">
                                <label for="variables_origen" class="form-label">Origen de Variables</label>
                                <select class="form-select" wire:model="variables_origen">
                                    <option value="">Elegir...</option>
                                    <option value="envio-original">Envío Original</option>
                                    <option value="base-debitos">Base Debitos</option>
                                    <option value="base-personas">Base Personas</option>
                                </select>

                                @error('variables_origen')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-4 my-1">
                                <label for="estado_id" class="form-label">Estado</label>
                                <select class="form-select" wire:model="estado_id">
                                    <option value="">Elegir...</option>
                                    <option value="1">Activo</option>
                                    <option value="2">Inactivo</option>
                                </select>
                                @error('estado_id')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>                                              
                            <div class="col-12 my-1">
                                <label for="asunto" class="form-label">Asunto</label>
                                <input type="text" class="form-control" wire:model="asunto">
                                @error('asunto')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-6 my-1">
                                <label for="envio_titulo" class="form-label">Enviado Por (Email o Teléfono)</label>
                                <input type="text" class="form-control" wire:model="envio_titulo">
                                @error('envio_titulo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-6 my-1">
                                <label for="envio_nombre" class="form-label">Enviado Nombre</label>
                                <input type="text" class="form-control" wire:model="envio_nombre">
                                @error('envio_nombre')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-6 my-1">
                                <label for="respuesta_titulo" class="form-label">Responder A</label>
                                <input type="text" class="form-control" wire:model="respuesta_titulo">
                                @error('respuesta_titulo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-6 my-1">
                                <label for="respuesta_nombre" class="form-label">Responder Nombre</label>
                                <input type="text" class="form-control" wire:model="respuesta_nombre">
                                @error('respuesta_nombre')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>                             
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary" wire:click="createComunicacionCiclo" wire:loading.attr="disabled" wire:target="createComunicacionCiclo" >Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @push('js')
        <script>
            Livewire.on('cerrar-modal', function(msj){
                $('#crearCobroComunicacionModal').modal('hide');
            });
            Livewire.on('alerta', function(msj){
                Swal.fire('Mensaje', msj.titulo, 'info')
            });
        </script>
    @endpush
</div>