<div>
    <div class="row">
        <div class="col-xl-12">
            <!--<form>-->
                <div class="card custom-card">
                    <div class="card-body">
                       <div class="table-responsive">
                            <table class="table text-nowrap table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Acción</th>
                                        <th>Método</th>
                                        <th>Secuencia</th>
                                        <th>Evento</th>
                                        <th>Estados</th>
                                        <th>Espera</th>
                                        <th>Template</th>
                                        <th>Asunto</th>
                                        <th>Enviado Por</th>
                                        <th>Esponder A</th>
                                        <th>Estado</th>
                                        <th>&nbsp;</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(!empty($comunicacionesCiclos))
                                        @foreach($comunicacionesCiclos as $comunicacionCiclo)
                                            <tr scope="row">
                                                <td>{{ucwords($comunicacionCiclo->accion)}}</td>
                                                <td>{{ucwords($comunicacionCiclo->metodo)}}</td>
                                                <td>{{ucwords($comunicacionCiclo->secuencia)}}</td>
                                                <td>{{ucwords($comunicacionCiclo->evento)}}</td>
                                                <td>{{$comunicacionCiclo->estados}}</td>
                                                <td>
                                                    {{ucwords($comunicacionCiclo->espera_tiempo)}} {{$comunicacionCiclo->espera_tipo}}
                                                </td>
                                                <td>{{ucwords($comunicacionCiclo->template->id)}}</td>
                                                <td>{{ucwords($comunicacionCiclo->asunto)}}</td>
                                                <td>
                                                    {{$comunicacionCiclo->envio_titulo}}
                                                    <br>
                                                    {{$comunicacionCiclo->envio_nombre}}
                                                </td>
                                                <td>
                                                    {{$comunicacionCiclo->respuesta_titulo}}
                                                    <br>
                                                    {{$comunicacionCiclo->respuesta_nombre}}
                                                </td>
                                                <td>{{ucwords($comunicacionCiclo->estado->titulo)}}</td>
                                                <td>
                                                    @can('nominas.comunicaciones.modificar')
                                                        <a wire:click="formActualiza({{$comunicacionCiclo->id}})" class="px-2 btn btn-danger-light btn-wave" wire:loading.class="opacity-50" wire:loading.attr="disabled">Modificar</a>
                                                    @endcan
                                                    @if($comunicacionCiclo->variables)
                                                        @can('nominas.comunicaciones.modificar')
                                                            <a wire:click="formVariables({{$comunicacionCiclo->id}})" class="px-2 btn btn-warning-light btn-wave" wire:loading.class="opacity-50" wire:loading.attr="disabled">Variables</a>
                                                        @endcan
                                                    @endif
                                                    @if($comunicacionCiclo->template->id)
                                                        {{-- @can('nominas.comunicaciones.modificar') --}}
                                                            <a wire:click="formTemplate({{$comunicacionCiclo->id}})" class="px-2 btn btn-success-light btn-wave" wire:loading.class="opacity-50" wire:loading.attr="disabled">Template</a>
                                                        {{-- @endcan --}}
                                                    @endif
                                                    {{-- @can('nominas.comunicaciones.modificar') --}}
                                                        <a wire:click="formArchivoAdjunto({{$comunicacionCiclo->id}})" class="px-2 btn btn-secondary-light btn-wave" wire:loading.class="opacity-50" wire:loading.attr="disabled">Adjuntos</a>
                                                    {{-- @endcan --}}
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                       </div>
                    </div>
                </div>
            <!--</form>-->
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="modificarCobroComunicacionModal" tabindex="-1" aria-labelledby="modificarCobroComunicacionModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="crearCobroComunicacionModalLabel">
                        Modificar Ciclo de Comunicación
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="modificarCobroComunicacion">
                    <div class="modal-body">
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
                        <button type="button" class="btn btn-secondary-light" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary-light" wire:click="modificarCobroComunicacion" wire:loading.attr="disabled" wire:target="modificarCobroComunicacion" >Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="modificarCobroComunicacionVariablesModal" tabindex="-1" aria-labelledby="modificarCobroComunicacionVariablesModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="modificarCobroComunicacionVariablesModalLabel">
                        Modificar / Asignar Variables
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="modificarCobroComunicacionVariables">
                    <div class="modal-body">

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <table class="table text-nowrap table-bordered" style="width:100%">
                            <thead>
                                <tr>
                                    <th>&nbsp;</th>
                                    <th>Variable Template</th>
                                    <th>Variable Origen</th>
                                </tr>
                            </thead>
                            <tbody>
                                @for($v = 0 ; $v <= 6 ; $v++)
                                    <tr scope="row">
                                        <td>
                                            {{$v+1}}
                                        </td>
                                        <td>
                                            <input type="text" class="form-control" wire:model="variable_template.{{$v}}">
                                            @error('variable_template.{{$v}}')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </td>
                                        <td>
                                            @empty(!$campos)
                                                <select class="form-select mt-1" wire:model="variable_origen.{{$v}}">
                                                    <option value="">Elegir...</option>
                                                    @foreach ($campos as $campo)
                                                        <option value="{{strtolower($campo)}}">{{ucwords(str_replace("_", " ", $campo))}}</option>
                                                    @endforeach
                                                </select>
                                                @error('variable_origen.{{$v}}')
                                                    <span class="text-danger">{{$message}}</span>
                                                @enderror                                        
                                            @endempty
                                        </td>
                                    </tr>
                                @endfor
                            </tbody>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary-light" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary-light" wire:click="modificarCobroComunicacionVariables" wire:loading.attr="disabled" wire:target="modificarCobroComunicacionVariables" >Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>  
    
    <div wire:ignore.self class="modal fade" id="modificarCobroComunicacionTemplateModal" tabindex="-1" aria-labelledby="modificarCobroComunicacionTemplateModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="modificarCobroComunicacionTemplateModalLabel">
                        Visualizar Template
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="modificarCobroComunicacionTemplate">
                    <div class="modal-body">

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <table class="table text-nowrap table-bordered" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Variable Template</th>
                                    <th>Variable Origen</th>
                                </tr>
                            </thead>
                            @if(!empty($variablesMatrices))
                            <tbody>
                                @foreach($variablesMatrices as $nombreVariable => $origenVariable)
                                    <tr scope="row">
                                        <td>{{$nombreVariable}}</td>
                                        <td>{{$origenVariable}}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            @endif
                        </table>
                    </div>
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card custom-card">
                                <div class="card-header">
                                    <div class="card-title">
                                        Editar Template
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <iframe srcdoc="{{$templateArchivoContenido}}" style="width:100%; height:550px; border:none;"></iframe>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>                    
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary-light" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary-light" wire:click="modificarCobroComunicacionVariables" wire:loading.attr="disabled" wire:target="modificarCobroComunicacionVariables" >Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="modificarComunicacionAdjuntosModal" tabindex="-1" aria-labelledby="modificarComunicacionAdjuntosModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="modificarCobroComunicacionVariablesModalLabel">
                        Archivos Adjuntos
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="procesoArchivosAdjuntos">
                    <div class="modal-body">

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <table class="table text-nowrap table-bordered" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Archivos</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr scope="row">
                                    <td colspan="2">
                                        <input type="file" class="form-control" wire:model="archivoAdjunto">
                                        @error('archivoAdjunto')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror
                                        <div class="row">
                                            <div class="col-12" wire:loading wire:target="archivoAdjunto">
                                                <p class="text-success text-center">
                                                    Subiendo archivo...
                                                </p>
                                            </div>

                                            <div class="col-12" wire:loading wire:target="procesoArchivosAdjuntos">
                                                <p class="text-success text-center">
                                                    Procesando archivo...
                                                </p>
                                            </div>
                                        </div>                                        
                                    </td>
                                </tr>
                                <tr scope="row">
                                    <td colspan="2">Archivos</td>
                                </tr>
                                @foreach($archivosAdjuntos as $archivo => $ruta)
                                    <tr scope="row">
                                        <td>{{$archivo}}</td>
                                        <td><button type="button" class="btn btn-danger-light" wire:click="eliminarArchivoAdjunto('{{$archivo}}')">Eliminar</button></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary-light" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary-light" wire:click="procesoArchivosAdjuntos" wire:loading.attr="disabled" wire:target="procesoArchivosAdjuntos" >Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>  

    @push('js')
        <script>
            Livewire.on('alerta', function(msj){
                Swal.fire('Mensaje', msj.titulo, 'info')
            });
            Livewire.on('abrirModal', function(msj){
                $('#'+msj.id).modal(msj.estado);
            });
        </script>
    @endpush
</div>