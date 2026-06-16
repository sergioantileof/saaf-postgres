<div>
<style>
    .modal-xl {
        max-width: 90% !important;
    }

    .modal-md {
        max-width: 80% !important;
    }

    .modal-lg-1 {
        max-width: 50% !important;
    }
    div::-webkit-scrollbar {
        width: 10px;
        color: #999;
    }	

    /* styles unrelated to zoom */
    * { border:0; margin:0; padding:0; }
    p { position:absolute; top:3px; right:28px; color:#555; font:bold 13px/1 sans-serif;}

    /* these styles are for the demo, but are not required for the plugin */
    .zoom {
        display:inline-block;
        position: relative;
    }
    
    /* magnifying glass icon */
    .zoom:after {
        content:'';
        display:block; 
        width:33px; 
        height:33px; 
        position:absolute; 
        top:0;
        right:0;
    }

    .zoom img {
        display: block;
    }

    .zoom img::selection { background-color: transparent; }

    #ex2 img:hover { cursor: url(grab.cur), default; }
    #ex2 img:active { cursor: url(grabbed.cur), default; }

</style>
    <div class="row">
        <div class="col-sm-12 col-md-6 col-lg-8 py-3">
            @can('rendicion.lateral.detalle')
                <span class="px-2">

                    <button wire:click="actualizarCompronente" class="m-1 btn btn-secondary-light btn-wave" wire:loading.class="opacity-50" wire:loading.attr="disabled" wire:target="actualizarCompronente">Recargar</button>

                    <button wire:click="abrirFormFiltros" class="m-1 btn btn-primary-light btn-wave" wire:loading.class="opacity-50" wire:loading.attr="disabled" wire:target="abrirFormFiltros">Filtros</button>

                    @can('rendicion.detalle.exportar.excel.final')
                        <button wire:click="exportarExcelFinal" class="m-1 btn btn-success-light btn-wave" wire:loading.class="opacity-50" wire:loading.attr="disabled" wire:target="exportarExcelFinal"><i class="ri-file-excel-2-line"></i> Descargar Reporte</button>
                    @else
                        <button onclick="alerta('No tienes permiso para ejecutar este proceso')" class="m-1 btn btn-success-light btn-wave">Descargar Reporte</button>
                    @endcan

                    @can('rendicion.detalle.reasignar')
                        <button wire:click="formReasignarUsuarios" class="m-1 btn btn-danger-light btn-wave" wire:loading.class="opacity-50" wire:loading.attr="disabled" wire:target="formReasignarUsuarios"><i class="ri-users line"></i> Asignar Usuarios</button>
                    @else
                        <button onclick="alerta('No tienes permiso para ejecutar este proceso')" class="m-1 btn btn-danger-light btn-wave">Asignar Usuarios</button>
                    @endcan

                    @can('rendicion.detalle.cuadratura')
                        <a href="{{route('rendiciones.cuadratura')}}" class="m-1 btn btn-warning-light btn-wave">Cuadratura</a>
                    @endcan

                    @can('rendicion.agenda.cuadratura.sin.rendicion')
                        <button wire:click="formAgendarCuadraturaSinRendicion" class="m-1 btn btn-primary-light btn-wave" title="Agendar proceso Cuadratura Sin Rendiciones" wire:loading.class="opacity-50" wire:loading.attr="disabled" wire:target="formAgendarCuadraturaSinRendicion">Agendar Sin Rendición</button>
                    @endcan

                    @can('rendicion.agenda.cuadratura.informe.cierre')
                        <button wire:click="formAgendarCuadraturaInformeResumen" class="m-1 btn btn-teal-light btn-wave" title="Agendar proceso Cuadratura Sin Rendiciones" wire:loading.class="opacity-50" wire:loading.attr="disabled" wire:target="formAgendarCuadraturaInformeResumen">Agendar Resumen Cuadratura</button>
                    @endcan

                    @can('rendicion.encabezados.exportar.excel')
                        <button wire:click="exportarRendicionesEncabezados" class="m-1 btn btn-success-light btn-wave" title="Exportar Encabezados" wire:loading.class="opacity-50" wire:loading.attr="disabled" wire:target="exportarRendicionesEncabezados">
                            <span wire:loading.remove>Exportar</span>
                            <span wire:loading>Exportando...</span>                            
                        </button>
                    @endcan                    
                </span>
            @endcan
        </div>
    </div>
    <div class="row">
        <div class="table-responsive">
            <table class="table text-nowrap table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>&nbsp;</th>
                        <th>Id</th>
                        <th>Proceso</th>
                        <th>Categoría</th>
                        <th>Archivo</th>
                        <th>Totales</th>
                        <th>Cuadrados</th>
                        <th>Pendientes</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($encabezados as $encabezado)
                        <tr scope="row">
                            <td>
                                <input type="checkbox" name="selectedIds[]" wire:model.live="selectedIds" value="{{ $encabezado->id }}">
                            </td>
                            <td>{{$encabezado->id}}</td>
                            <td>{{ucwords($encabezado->proceso)}}</td>
                            <td>{{ucwords($encabezado->categoria)}}</td>
                            <td>{{$encabezado->archivo}}</td>
                            <td>
                                {{number_format($encabezado->total, 0, ',', '.')}}
                                <br><br>
                                {{number_format($encabezado->cantidad, 0, ',', '.')}}
                            </td>
                            <td>
                                {{number_format($encabezado->total_cuadrado, 0, ',', '.')}}
                                <br><br>
                                {{number_format($encabezado->cantidad_cuadrado, 0, ',', '.')}}
                            </td>
                            <td>
                                {{number_format($encabezado->total - $encabezado->total_cuadrado, 0, ',', '.')}}
                                <br><br>
                                {{number_format($encabezado->cantidad - $encabezado->cantidad_cuadrado, 0, ',', '.')}}
                            </td>
                            <td>{{$encabezado->fecha}}</td>
                            <td>{{ucwords($encabezado->estado->titulo)}}</td>
                            <td>
                                @can('rendicion.detalle.modificar')
                                    <a href="{{route('rendiciones.detalle', $encabezado->id)}}" class="btn btn-warning-light m-1" title="Gestionar Rendición">Gestionar Rendición</a>
                                @endcan
                                @can('rendicion.detalle.dinamico.modificar')
                                    <a href="{{route('rendiciones.detalle.dinamico', $encabezado->id)}}" class="btn btn-teal-light m-1" title="Gestionar Detalle Rendición">Detalle Rendición</a>
                                @endcan
                                @can('rendicion.detalle.modificar.estado')
                                    @if($encabezado->estado_id != 7)
                                        <button wire:click="formCambioEstadoModal({{$encabezado->id}})" class="m-1 btn btn-danger-light" title="Cambio de Estado" wire:loading.class="opacity-50" wire:loading.attr="disabled">Cambio Estado</button>
                                    @endif
                                @endcan
                                @can('rendicion.detalle.encabezado.modificar')
                                    <button wire:click="formModificarEncabezado({{$encabezado->id}})" class="m-1 btn btn-success-light" title="Editar información del encabezado" wire:loading.class="opacity-50" wire:loading.attr="disabled">Editar</button>
                                @endcan
                                <br>
                                @if(($encabezado->cantidad > 0 && $encabezado->total > 0) && $encabezado->pendientes > 0)
                                    @can('rendicion.detalle.agendar.cuadratura')
                                        <button onclick="agendarCuadratura({{$encabezado->id}})" class="m-1 btn btn-teal-light" title="Agendar proceso Cuadratura" wire:loading.class="opacity-50" wire:loading.attr="disabled">Agendar Cuadratura</button>
                                    @endcan
                                @endif
                                <button wire:click="showPendienteConciliacionTransaccion({{$encabezado->id}})" class="m-1 btn btn-primary-light" title="Detalle Pendientes Transacciones" wire:loading.class="opacity-50" wire:loading.attr="disabled">Transacciones Pendientes</button>
                                <button wire:click="showPendienteConciliacionRendicion({{$encabezado->id}})" class="m-1 btn btn-secondary-light" title="Detalle Pendientes Rendiciones" wire:loading.class="opacity-50" wire:loading.attr="disabled">Rendiciones Pendientes</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div>
                @if( $encabezados->hasPages())
                    <div class="row pt-3">{{ $encabezados->links() }}</div>
                @endif
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="filtrosModal" tabindex="-1" aria-labelledby="filtrosModalLabel" aria-hidden="true" role="dialog">
        <div class="modal-dialog modal-lg" role="document" style="width: 100%;">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="filtrosModalLabel">
                        Filtros (se aplican en línea)
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form wire:submit="procesoFiltrar">
                        <div class="table-responsive">
                            <table class="table text-nowrap table-bordered" style="width:100%">
                                <tbody>
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Estado</th>
                                    </tr>
                                    <tr>
                                        <td class="d-flex flex-row">
                                            <select wire:model.live="operadorFiltro" class="form-select" style="width:20%;">
                                                <option value="ig">=</option>
                                                <option value="ma">>=</option>
                                                <option value="me"><=</option>
                                            </select>
                                            <input type="date" wire:model.live="fechaFiltro" class="form-control @if(!empty($fechaFiltro)) border border-secondary @endif" placeholder="Fecha" style="width:70%;">
                                        </td>
                                        <td>
                                            <select class="form-select @if(!empty($estadoFiltro)) border border-secondary @endif" wire:model.live="estadoFiltro">
                                                <option value="" selected>Elegir...</option>
                                                <option value="all" selected>Todos</option>
                                                @foreach($infoEstados as $infoEstado)
                                                <option value="{{ $infoEstado->id }}">{{ ucwords($infoEstado->titulo) }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="modal-footer d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary-light" data-bs-dismiss="modal">Cerrar</button>
                            <button type="button" class="btn btn-primary-light" wire:click="borrarFiltros" wire:loading.class="opacity-50" wire:loading.attr="disabled">Borrar Filtros</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="formCambioEstadoModal" tabindex="-1" aria-labelledby="formCambioEstadoModalLabel" aria-hidden="true" role="dialog">
        <div class="modal-dialog modal-lg" role="document" style="width: 100%;">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formCambioEstadoModalLabel">
                        Actualización de Estado
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form wire:submit="procesoFiltrar">
                        <div class="table-responsive">
                            <table class="table text-nowrap table-bordered" style="width:100%">
                                <tbody>
                                    <tr>
                                        <th>Estado</th>
                                    </tr>
                                    <tr>
                                        <td>
                                            <select class="form-select @if(!empty($estadoFiltro)) border border-secondary @endif" wire:model="idEstadoActualizar">
                                            <option value="" selected>Elegir...</option>
                                                @foreach($infoEstados as $infoEstado)
                                                <option value="{{ $infoEstado->id }}">{{ ucwords($infoEstado->titulo) }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="modal-footer d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary-light" data-bs-dismiss="modal">Cerrar</button>
                            <button type="button" class="btn btn-primary-light" wire:click="actualizarEstado" wire:loading.class="opacity-50" wire:loading.attr="disabled">Actualizar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="formReasignarUsuariosModal" tabindex="-1" aria-labelledby="formReasignarUsuariosModalLabel" aria-hidden="true" role="dialog">
        <div class="modal-dialog modal-lg" role="document" style="width: 100%;">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formReasignarUsuariosModalLabel">
                        Asignar Usuario a Rendiciones
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form wire:submit="procesoReasignarUsuarios">
                        <div class="table-responsive">

                            @empty(!$rendicionesEncabezados)
                                <table class="table text-nowrap table-bordered m-3" style="width:100%">
                                    <tbody>
                                        <tr class="bg-light">
                                            <th>Id</th>
                                            <th>Proceso</th>
                                            <th>Categoría</th>
                                            <th>Fecha</th>
                                            <th>Archivo</th>
                                        </tr>
                                        @foreach($rendicionesEncabezados as $rendicionEncabezado)
                                        <tr>
                                            <td>{{$rendicionEncabezado->id}}</td>
                                            <td>{{ucwords($rendicionEncabezado->proceso)}}</td>
                                            <td>{{ucwords($rendicionEncabezado->categoria)}}</td>
                                            <td>{{$rendicionEncabezado->fecha}}</td>
                                            <td>{{$rendicionEncabezado->archivo}}</td>                                        
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @endempty
                            
                            <p>&nbsp;</p>

                            @empty(!$usersEncabezados)
                            <table class="table text-nowrap table-bordered m-3" style="width:100%">
                                <tbody>
                                    <tr class="bg-light">
                                        <th>Id</th>
                                        <th>Nombre</th>
                                        <th>Apellido</th>
                                    </tr>
                                    @foreach($usersEncabezados as $userEncabezado)
                                    <tr>
                                        <td>{{$userEncabezado->id}}</td>
                                        <td>{{ucwords($userEncabezado->name)}}</td>
                                        <td>{{ucwords($userEncabezado->lastname)}}</td>                                    
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endempty
                        
                        <p>&nbsp;</p>

                            <table class="table text-nowrap table-bordered m-3" style="width:100%">
                                <tbody>
                                    <tr>
                                        <th>Usuario</th>
                                    </tr>
                                    @empty(!$infoUsers)
                                    <tr>
                                        <td>
                                            <select class="form-select" wire:model="userId">
                                            <option value="" selected>Elegir...</option>
                                                @foreach($infoUsers as $infoUser)
                                                    <option value="{{ $infoUser->id }}">{{ucwords($infoUser->name)}} {{ucwords($infoUser->lastname)}}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                    </tr>
                                    @endempty
                                </tbody>
                            </table>
                        </div>
                        <div class="modal-footer d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary-light" data-bs-dismiss="modal">Cerrar</button>
                            <button type="button" class="btn btn-primary-light" wire:click="procesoReasignarUsuarios" wire:loading.class="opacity-50" wire:loading.attr="disabled">Guardar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="formActualizarEncabezadoModal" tabindex="-1" aria-labelledby="formActualizarEncabezadoModalLabel" aria-hidden="true" role="dialog">
        <div class="modal-dialog modal-lg" role="document" style="width: 100%;">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formActualizarEncabezadoModalLabel">
                        Actualizar Encabezado ID: {{$idEncabezadoActualizar}}
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form wire:submit="actualizarEncabezado">
                        
                        @empty(!$mensajeRespuesta)
                            <div class="alert alert-danger alert-dismissible fade show">
                                {{$mensajeRespuesta}}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"><i class="bi bi-x"></i></button>
                            </div>
                        @endempty

                        <div class="col-xl-12 mb-1">
                            <label for="procesoMod" class="form-label">Proceso</label>
                            <select class="form-select @error('procesoMod') is-invalid @enderror" wire:model="procesoMod">
                                <option value="móvil">Móvil</option>
                                <option value="domiciliaria">Domiciliaria</option>
                            </select>
                            @error('procesoMod')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="categoriaMod" class="form-label">Categoría</label>
                            <select class="form-select @error('categoriaMod') is-invalid @enderror" wire:model="categoriaMod">
                                <option value="móvil">Móvil</option>
                                <option value="depósito">Depósito</option>
                                <option value="transferencia">Transferencia</option>
                            </select>
                            @error('categoriaMod')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="fechaMod" class="form-label">Fecha</label>
                            <input type="date" class="form-control @error('fechaMod') is-invalid @enderror" wire:model="fechaMod">
                            @error('fechaMod')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="totalMod" class="form-label">Total</label>
                            <input type="number" class="form-control @error('totalMod') is-invalid @enderror" wire:model="totalMod">
                            @error('totalMod')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="cantidadMod" class="form-label">Cantidad</label>
                            <input type="number" class="form-control @error('cantidadMod') is-invalid @enderror" wire:model="cantidadMod">
                            @error('cantidadMod')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="comentarioMod" class="form-label">Comentario</label>
                            <input type="text" class="form-control @error('comentarioMod') is-invalid @enderror" wire:model="comentarioMod">
                            @error('comentarioMod')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="modal-footer d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary-light" data-bs-dismiss="modal">Cerrar</button>
                            <button type="button" class="btn btn-primary-light" wire:click="actualizarEncabezado" wire:loading.class="opacity-50" wire:loading.attr="disabled">Actualizar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="formAgendarCuadraturaSinRendicionModal" tabindex="-1" aria-labelledby="formAgendarCuadraturaSinRendicionModalLabel" aria-hidden="true" role="dialog">
        <div class="modal-dialog modal-lg" role="document" style="width: 100%;">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formAgendarCuadraturaSinRendicionModalLabel">
                        Agendar cuadratura documentos sin rendiciones
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form wire:submit="procesoAgendarCuadraturaSinRendicion">
                         
                        <input type="hidden" class="form-select" wire:model="hoy">

                        <div class="table-responsive">
                            <table class="table text-nowrap table-bordered" style="width:100%">
                                <tbody>
                                    <tr>
                                        <th>Fecha</th>
                                    </tr>
                                    <tr>
                                        <td>
                                            <input type="date" class="form-select" wire:model="fechaProcesoSinRendicion">
                                            @error('fechaProcesoSinRendicion')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror                                            
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="modal-footer d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary-light" data-bs-dismiss="modal">Cerrar</button>
                            <button type="button" class="btn btn-primary-light" wire:click="procesoAgendarCuadraturaSinRendicion" wire:loading.class="opacity-50" wire:loading.attr="disabled">Agendar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="formAgendarCuadraturaInformeResumenModal" tabindex="-1" aria-labelledby="formAgendarCuadraturaInformeResumenModalLabel" aria-hidden="true" role="dialog">
        <div class="modal-dialog modal-lg" role="document" style="width: 100%;">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formAgendarCuadraturaInformeResumenModalLabel">
                        Agendar informe resumen cuadratura rendiciones
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form wire:submit="procesoAgendarCuadraturaInformeResumen">
                        <input type="hidden" class="form-select" wire:model="hoy">
                        <div class="table-responsive">
                            <table class="table text-nowrap table-bordered" style="width:100%">
                                <tbody>
                                    <tr>
                                        <th>Fecha</th>
                                    </tr>
                                    <tr>
                                        <td>
                                            <input type="date" class="form-select" wire:model="fechaProcesoInformeResumen">
                                            @error('fechaProcesoInformeResumen')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror                                            
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="modal-footer d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary-light" data-bs-dismiss="modal">Cerrar</button>
                            <button type="button" class="btn btn-primary-light" wire:click="procesoAgendarCuadraturaInformeResumen" wire:loading.class="opacity-50" wire:loading.attr="disabled">Agendar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <div wire:ignore.self class="modal fade" id="showPendienteConciliacionTransaccionModal" tabindex="-1" aria-labelledby="showPendienteConciliacionTransaccionModalLabel" aria-hidden="true" role="dialog">
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="showPendienteConciliacionTransaccionModalLabel">
                        Transacciones Pendientes
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form wire:submit="procesoReasignarUsuarios">
                        <div class="table-responsive">
                            @empty(!$pendientesDeudas)
                                
                                <h6 class="my-2">Se encontraron {{$pendientesDeudas->count()}} registros</h6>

                                <div style="display: block; max-height: 600px; overflow-y: auto;">
                                    <table class="table text-nowrap table-bordered m-3" style="width:100%;">
                                        <thead>
                                            <tr class="bg-light">
                                                <th>Id</th>
                                                <th>Contrato</th>
                                                <th>Razón Social</th>
                                                <th>Identificador</th>
                                                <th>Fecha Cargo</th>
                                                <th>Período</th>
                                                <th>Número de Documento</th>
                                                <th>Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($pendientesDeudas as $pendienteDeuda)
                                            <tr>
                                                <td>{{$pendienteDeuda->id}}</td>
                                                <td>{{ucwords($pendienteDeuda->poliza)}}</td>
                                                <td>{{ucwords($pendienteDeuda->razon_social)}}</td>
                                                <td>{{ucwords($pendienteDeuda->identificador)}}</td>
                                                <td>{{ucwords($pendienteDeuda->fecha_cargo)}}</td>
                                                <td>{{ucwords($pendienteDeuda->periodo)}}</td>
                                                <td>{{ucwords($pendienteDeuda->numero_documento)}}</td>
                                                <td>{{ucwords($pendienteDeuda->total)}}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endempty
                        </div>
                        <div class="modal-footer d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary-light" data-bs-dismiss="modal">Cerrar</button>
                            <button type="button" class="btn btn-primary-light" wire:click="exportarTransaccionesPendientes" wire:loading.class="opacity-50" wire:loading.attr="disabled">Exportar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div> 

    <div wire:ignore.self class="modal fade" id="showPendienteConciliacionRendicionModal" tabindex="-1" aria-labelledby="showPendienteConciliacionRendicionModalLabel" aria-hidden="true" role="dialog">
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="showPendienteConciliacionRendicionModalLabel">
                        Rendiciones Pendientes
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form wire:submit="procesoReasignarUsuarios">
                        <div class="table-responsive overflow-auto" style="max-height: 500px;">
                            @empty(!$pendientesRendiciones)
                            
                                <h6 class="my-2">Se encontraron {{$pendientesRendiciones->count()}} registros</h6>
                                
                                <div style="display: block; max-height: 600px; overflow-y: auto;">
                                    <table class="table text-nowrap table-bordered m-3" style="width:100%">
                                        <tbody>
                                            <tr class="bg-light">
                                                <th>Id</th>
                                                <th>Contrato</th>
                                                <th>Razón Social</th>
                                                <th>Identificador</th>
                                                <th>Fecha Cargo</th>
                                                <th>Período</th>
                                                <th>Número de Documento</th>
                                                <th>Total</th>
                                            </tr>
                                            @foreach($pendientesRendiciones as $pendienteRendicion)
                                            <tr>
                                                <td>{{$pendienteRendicion->id}}</td>
                                                <td>{{ucwords($pendienteRendicion->rut)}}</td>
                                                <td>{{ucwords($pendienteRendicion->transaccion_codigo)}}</td>
                                                <td>{{ucwords($pendienteRendicion->transaccion_codigo_2)}}</td>
                                                <td>{{ucwords($pendienteRendicion->pago_fecha)}}</td>
                                                <td>{{ucwords($pendienteRendicion->fecha_validada)}}</td>
                                                <td>{{ucwords($pendienteRendicion->codigo_autorizacion)}}</td>
                                                <td>{{ucwords($pendienteRendicion->monto)}}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endempty
                        </div>
                        <div class="modal-footer d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary-light" data-bs-dismiss="modal">Cerrar</button>
                            <button type="button" class="btn btn-primary-light" wire:click="exportarRendicionesPendientes" wire:loading.class="opacity-50" wire:loading.attr="disabled">Exportar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>     
    @push('js')
        <script>

        function agendarCuadratura(idRenEnc)
        {
            Swal.fire({
                title: 'Deseas agendar el proceso de cuadratura?',
                showCancelButton: true,
                confirmButtonText: 'Confirmar',
            }).then((result) => {
                if(result.isConfirmed)
                {
                    @this.procesoAgendarCuadratura(idRenEnc);
                }
            });
        }

        function alerta(msj)
        {
            Swal.fire('Mensaje', msj, 'info')
        }

        Livewire.on('alerta', function(msj){
            Swal.fire('Mensaje', msj.titulo, 'info')
        });

        Livewire.on('abrirModal', function(msj){
            $('#'+msj.id).modal(msj.estado);
        });
        </script>
    @endpush
</div>
