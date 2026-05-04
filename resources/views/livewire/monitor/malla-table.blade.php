<div>
    <div class="row">
        <div class="table-responsive">
            <table class="table text-nowrap table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Título</th>
                        <th>Estado</th>
                        <th>Procesos Asignados</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($mallasEncabezados as $mallaEncabezado)
                        <tr scope="row">
                            <td>{{$mallaEncabezado->id}}</td>
                            <td>{{ucwords($mallaEncabezado->titulo)}}</td>
                            <td>{{ucwords($mallaEncabezado->estado->titulo)}}</td>
                            <td>{{ucwords($mallaEncabezado->mallasDetalles->count())}}</td>
                            <td>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-warning-light" wire:click="formActualizarMallaEncabezado({{$mallaEncabezado->id}})" wire:loading.class="opacity-50" wire:loading.attr="disabled">Editar</button> 
                                    <button type="button" class="btn btn-success-light" wire:click="formAsignarProceso({{$mallaEncabezado->id}})" wire:loading.class="opacity-50" wire:loading.attr="disabled">Asignar Proceso</button>
                                    <button type="button" class="btn btn-danger-light" wire:click="detalleMallaProceso({{$mallaEncabezado->id}})" wire:loading.class="opacity-50" wire:loading.attr="disabled">Malla Procesos</button>
                                </div>
                            </td>                            
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="formActualizarMallaEncabezadoModal" tabindex="-1" aria-labelledby="formActualizarMallaEncabezadoModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formActualizarMallaEncabezadoModalLabel">
                        Actualizar Malla Encabezado
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="actualizarMallaEncabezado">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xl-12 my-2">
                                <label for="titulo" class="form-label">Título</label>
                                <input type="text" class="form-control" placeholder="Título" wire:model="titulo">
                                @error('titulo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12 my-2">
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
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary-light" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary-light" wire:click="actualizarMallaEncabezado" wire:loading.attr="disabled" wire:target="actualizarMallaEncabezado" >Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="formAsignarProcesoModal" tabindex="-1" aria-labelledby="formAsignarProcesoModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formAsignarProcesoModalLabel">
                        Asignar Proceso
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="crearMallaDetalle">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xl-12 my-2">
                                <label for="malla_proceso_id" class="form-label">Proceso</label>
                                <select class="form-select" wire:model="malla_proceso_id">
                                    <option value="">Elegir...</option>
                                    @foreach($mallasProcesos as $mallaProceso)
                                        <option value="{{$mallaProceso->id}}">{{ucwords($mallaProceso->titulo)}}</option>
                                    @endforeach
                                </select>
                                @error('malla_proceso_id')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12 my-2">
                                <label for="secuencia" class="form-label">Secuencia</label>
                                <input type="text" class="form-control" placeholder="Secuencia" wire:model="secuencia">
                                @error('secuencia')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12 my-2">
                                <label for="periodicidad" class="form-label">Periodicidad</label>
                                <select class="form-select" wire:model="periodicidad">
                                    <option value="">Elegir...</option>
                                    <option value="D">Diario</option>
                                    <option value="Q">Quincenal</option>
                                    <option value="S">Semanal</option>
                                    <option value="M">Mensual</option>
                                    <option value="A">Anual</option>
                                    <option value="O">OnDemand</option>
                                </select>
                                @error('periodicidad')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12 my-2">
                                <label for="estado_id" class="form-label">Estado</label>
                                <select class="form-select" wire:model="estadoId">
                                    <option value="">Elegir...</option>
                                    <option value="1">Activo</option>
                                    <option value="2">Inactivo</option>
                                </select>
                                @error('estado_id')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>                            
                        </div>                        
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary-light" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary-light" wire:click="crearMallaDetalle" wire:loading.attr="disabled" wire:target="crearMallaDetalle" >Crear</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="detalleMallaProcesoModal" tabindex="-1" aria-labelledby="detalleMallaProcesoModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="detalleMallaProcesoModalLabel">
                        Detalle Malla de Proceso
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="table-responsive">
                            <table class="table text-nowrap table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Id</th>
                                        <th>Proceso</th>
                                        <th>Secuencia</th>
                                        <th>Periodicidad</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @empty(!$mallasDetalles)
                                        @foreach($mallasDetalles as $mallaDetalle)
                                            <tr scope="row">
                                                <td>{{$mallaDetalle->id}}</td>
                                                <td>{{ucwords($mallaDetalle->mallaProceso->titulo)}}</td>
                                                <td>{{ucwords($mallaDetalle->secuencia)}}</td>
                                                <td>{{ucwords($mallaDetalle->periodicidadTitulo)}}</td>
                                                <td>{{ucwords($mallaDetalle->estado->titulo)}}</td>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" class="btn btn-success-light" wire:click="formCrearAgenda({{$mallaDetalle->id}})" wire:loading.class="opacity-50" wire:loading.attr="disabled">Crear Agenda</button>
                                                    </div>
                                                </td>                                                 
                                            </tr>
                                        @endforeach
                                    @endempty
                                </tbody>
                            </table>
                        </div>                           
                    </div>                        
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary-light" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>  

    <div wire:ignore.self class="modal fade" id="formCrearAgendaModal" tabindex="-1" aria-labelledby="formCrearAgendaModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formCrearAgendaModalLabel">
                        Crear Agenda
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @empty(!$mallaDetalle)
                        <div class="row">
                            <div class="col-xl-12 my-2">
                                <div class="table-responsive">
                                    <table class="table text-nowrap table-bordered" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th colspan="3">Proceso</th>
                                            </tr>
                                            <tr>
                                                <td colspan="3">{{ucwords($mallaDetalle->mallaProceso->titulo)}}</td>
                                            </tr>                                            
                                            <tr>
                                                <th>Secuencia</th>
                                                <th>Periodicidad</th>
                                                <th>Estado</th>
                                            </tr>
                                            <tr>
                                                <td>{{ucwords($mallaDetalle->secuencia)}}</td>
                                                <td>{{ucwords($mallaDetalle->periodicidadTitulo)}}</td>
                                                <td>{{ucwords($mallaDetalle->estado->titulo)}}</td>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                            </div>
                            <div class="col-xl-12 my-2">
                                <label for="hora" class="form-label">Hola Ejecución</label>
                                <input type="time" class="form-control" wire:model="hora">
                                @error('hora')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12 my-2">
                                <label for="fechaInicio" class="form-label">Fecha de Inicio</label>
                                <input type="date" class="form-control" wire:model="fechaInicio">
                                @error('fechaInicio')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12 my-2">
                                <label for="fechaFin" class="form-label">Fecha de Fin</label>
                                <input type="date" class="form-control" wire:model="fechaFin">
                                @error('fechaFin')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            
                            @if(!empty($procesoSlug) && in_array('nominaId', $matrizProcesos[$procesoSlug]))                            
                                <div class="col-xl-12 my-2">
                                    <label for="nominaId" class="form-label">Nómina</label>
                                    <select class="form-select" wire:model.live="nominaId">
                                        <option value="">Elegir...</option>
                                        @foreach($nominas as $nominaId => $titulo)
                                            <option value="{{$nominaId}}">{{$nominaId}} - {{ucwords($titulo)}}</option>
                                        @endforeach
                                    </select>
                                    @error('nominaId')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                            @endif

                            @if(!empty($procesoSlug) && in_array('subnominaId', $matrizProcesos[$procesoSlug]))
                                <div class="col-xl-12 my-2">
                                    <label for="subnominaId" class="form-label">Subnómina</label>
                                    <select class="form-select" wire:model="subnominaId">
                                        <option value="">Elegir...</option>
                                        <option value="1">Activo</option>
                                    </select>
                                    @error('subnominaId')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>  
                            @endif

                            @if(!empty($procesoSlug) && in_array('recaudadorId', $matrizProcesos[$procesoSlug]))
                                <div class="col-xl-12 my-2">
                                    <label for="recaudadorId" class="form-label">Recaudador</label>
                                    <select class="form-select" wire:model.live="recaudadorId">
                                        <option value="">Elegir...</option>
                                        @foreach($recaudadores as $recaudadorId => $tituloRecaudador)
                                            <option value="{{$recaudadorId}}">{{$recaudadorId}} - {{ucwords($tituloRecaudador)}}</option>
                                        @endforeach
                                    </select>
                                    @error('recaudadorId')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                            @endif

                            @if(!empty($procesoSlug) && in_array('archivo', $matrizProcesos[$procesoSlug]))
                            <div class="col-xl-12 my-2">
                                <label for="archivo" class="form-label">Archivo</label>
                                <input type="text" class="form-control" wire:model="archivo">
                                @if($validacion == 'inicio')
                                    <span class="text-danger">Este proceso tiene más de 1 archivo o no es un archivo con estructura fija</span>
                                @endif
                                @error('archivo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            @endif
                            
                          
                        </div>
                    @endempty              
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary-light" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary-light" wire:click="crearAgenda" wire:loading.attr="disabled" wire:target="crearAgenda" >Crear Agenda</button>
                </div>
            </div>
        </div>
    </div>      
    {{--    
    <div wire:ignore.self class="modal fade" id="crearConfiguracionBandejaModal" tabindex="-1" aria-labelledby="crearConfiguracionBandejaModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <form wire:submit.prevent="createConfigurracion">
                    <div class="modal-header">
                        <h6 class="modal-title" id="crearConfiguracionBandejaModalLabel">
                            Nueva Configuración {{ $bandejaId }}
                        </h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="col-xl-12 my-2">
                            <label for="grupo" class="form-label">Grupo</label>
                            <input type="text" class="form-control" wire:model="grupo">
                            @error('grupo')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 my-2">
                            <label for="subgrupo" class="form-label">Subgrupo</label>
                            <input type="text" class="form-control" wire:model="subgrupo">
                            @error('subgrupo')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 my-2">
                            <label for="tipo_dato" class="form-label">Tipo Dato</label>
                            <select class="form-select" wire:model="tipo_dato">
                                <option value="">Elegir...</option>
                                <option value="array">Matriz</option>
                                <option value="boolean">Boleano</option>
                                <option value="date">Fecha</option>
                                <option value="number">Número</option>
                                <option value="text">Texto</option>
                                <option value="textArray">Matriz Texto</option>
                            </select>
                            @error('tipo_dato')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 my-2">
                            <label for="titulo" class="form-label">Título</label>
                            <input type="text" class="form-control" wire:model="tituloConfig">
                            @error('titulo')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 my-2">
                            <label for="atributo" class="form-label">Atributo</label>
                            <input type="text" class="form-control" wire:model="atributo">
                            @error('atributo')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 my-2">
                            <label for="valor" class="form-label">Valor</label>
                            <input type="text" class="form-control" wire:model="valor">
                            @error('valor')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 my-2">
                            <label for="valor_posible" class="form-label">Valores Posible</label>
                            <input type="number" class="form-control" wire:model="valor_posible">
                            @error('valor_posible')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="create" >Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>      

    <div wire:ignore.self class="modal fade" id="formShowConfiguracionesModal" tabindex="-1" aria-labelledby="formShowConfiguracionesModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formShowConfiguracionesModalLabel">
                        Configuraciones
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="actualizarConfiguracion">
                    <div class="modal-body">
                        @empty(!$confiBandejas)
                            <div class="table-responsive">
                                <table class="table text-nowrap table-bordered" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>Id</th>
                                            <th>Grupo</th>
                                            <th>Subgrupo</th>
                                            <th>Tipo de Datos</th>
                                            <th>Título</th>
                                            <th>Atributo</th>
                                            <th>Valores Posibles</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($confiBandejas as $confiBandeja)
                                            <tr scope="row">
                                                <td>{{$confiBandeja->id}}</td>
                                                <td>{{$confiBandeja->grupo}}</td>
                                                <td>{{$confiBandeja->subgrupo}}</td>
                                                <td>{{ucwords($confiBandeja->tipo_dato)}}</td>
                                                <td>{{ucwords($confiBandeja->titulo)}}</td>
                                                <td>{{$confiBandeja->atributo}}</td>
                                                <td>{{$confiBandeja->valor_posible}}</td>
                                            </tr>
                                            <tr scope="row">
                                                <td colspan="7"><input type="text" class="form-control" wire:model="valores.{{$confiBandeja->id}}" size="20"></td>
                                                @error("valores.{{$confiBandeja->id}}")
                                                    <span class="text-danger">{{$message}}</span>
                                                @enderror
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endempty
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary-light" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary-light" wire:loading.attr="disabled" wire:target="actualizarConfiguracion" >Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>    --}}

@push('js')
    <script>
        Livewire.on('modal', function(msj){
            $('#'+msj.id).modal(msj.estado);
        });        
        Livewire.on('alerta', function(msj){
            Swal.fire('Mensaje', msj.titulo, msj.icono ?? 'info');
        });
    </script>
@endpush        
</div>