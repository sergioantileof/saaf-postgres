<div>
<style>
.scroll {
  overflow-x: hidden;
  overflow-y: scroll;
}
</style>

    <!-- Start:: row-4 -->
    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="row">
                    <div class="d-flex justify-content-between m-1 p-1 border">
                        <div class="total-mails1 border" style="width: 100%;">
                            
                            <p>Registros: {{$requerimientos->total()}}</p>

                            <div class="row">
                                <div class="col-sm-12 col-md-6 col-xl-3 mx-1 my-2">
                                    <div class="input-group">
                                        <select class="form-select bg-light py-2" wire:model.live="bandejaId">
                                            <option value="">Todas</option>
                                            @foreach($bandejas as $bandeja)
                                                <option value="{{$bandeja->id}}">{{ucwords($bandeja->titulo)}} ({{$bandeja->usuario}})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-12 col-md-6 col-xl-8 mx-1 my-2">
                                    <button type="button" class="btn btn-outline-success my-1 me-2" wire:loading.class="opacity-50" wire:loading.attr="disabled" >
                                        Casos Pendientes <span class="badge ms-2">{{$cantidadPendiente}}</span>
                                    </button>
                                    <button wire:click="actualizar" type="button" class="btn btn-primary-light my-1 me-2" wire:loading.class="opacity-50" wire:loading.attr="disabled" >
                                        Actualizar
                                    </button>
                                    <button wire:click="formReasignar" type="button" class="btn btn-secondary-light my-1 me-2" wire:loading.class="opacity-50" wire:loading.attr="disabled" >
                                        Reasignar @if(count($selectedIds) > 0) <span class="badge ms-2">({{count($selectedIds)}})</span> @endif
                                    </button>
                                    <button wire:click="formCerrar" type="button" class="btn btn-warning-light my-1 me-2" wire:loading.class="opacity-50" wire:loading.attr="disabled" >
                                        Cambio Estado @if(count($selectedIds) > 0) <span class="badge ms-2">({{count($selectedIds)}})</span> @endif
                                    </button>
                                    <button wire:click="formFiltros" type="button" class="btn btn-success-light my-1 me-2" wire:loading.class="opacity-50" wire:loading.attr="disabled" >
                                        Filtrar
                                    </button>
                                    <button wire:click="formCrearRequerimiento" type="button" class="btn btn-danger-light my-1 me-2" wire:loading.class="opacity-50" wire:loading.attr="disabled" >
                                        Crear Requerimiento
                                    </button>
                                    <button type="button" class="btn btn-info-light my-1 me-2" wire:loading.class="opacity-50" wire:loading.attr="disabled" id="agendarExportarRequerimientosUsuarios" >
                                        Exportar Requerimientos
                                    </button>
                                    <button type="button" class="btn btn-success-light my-1 me-2" wire:loading.class="opacity-50" wire:loading.attr="disabled" id="generarReporteExcel">
                                        Generar Reporte
                                    </button>
                                </div>
                            </div>
                            <div class="p-3 border-bottom">
                                <div class="row">
                                    <div class="col-sm-12 col-md-6 col-xl-2">
                                        <div class="input-group">
                                            <input type="text" class="form-control border-1" placeholder="Ingresa el ID" wire:model.live="idEmailFiltro">
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6 col-xl-2">
                                        <div class="input-group">
                                            <input type="text" class="form-control border-1" placeholder="Ingresa el asunto" wire:model.live="asuntoEmail">
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6 col-xl-2">
                                        <div class="input-group">
                                            <input type="date" class="form-control border-1" wire:model.live="fechaEmail">
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6 col-xl-2">
                                        <div class="input-group">
                                            <input type="text" class="form-control border-1" placeholder="Ingresa el email" wire:model.live="fromEmail">
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6 col-xl-2">
                                        <div class="input-group">
                                            <select class="form-select border-1" wire:model.live="estadoIdEmail">
                                                <option value="">Estados...</option>
                                                @foreach($estados as $estado)
                                                    <option value="{{$estado->id}}">{{ucwords($estado->titulo)}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6 col-xl-2">
                                        <div class="input-group">
                                            <select class="form-select border-1" wire:model.live="userId">
                                                <option value="">Usuarios...</option>
                                                @foreach($users as $user)
                                                    <option value="{{$user->id}}">{{ucwords($user->name)}} {{ucwords($user->lastname)}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="p-3 border-bottom">
                                <div class="row">
                                    <div class="col-sm-12 col-md-6 col-xl-4">
                                        <div class="input-group">
                                            <select class="form-select border-1" wire:model.live="categoriaIdFiltro">
                                                <option value="">Categorías...</option>
                                                @foreach($categoriasFiltros as $categoriaFiltro)
                                                    <option value="{{$categoriaFiltro->id}}">{{ucwords($categoriaFiltro->titulo)}}</option>
                                                @endforeach                                                
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6 col-xl-4">
                                        <div class="input-group">
                                            <select class="form-select border-1" wire:model.live="subcategoriaIdFiltro">
                                                <option value="">Subcategorías...</option>
                                                @empty(!$subcategoriasFiltros)
                                                    @foreach($subcategoriasFiltros as $subcategoriaFiltro)
                                                        <option value="{{$subcategoriaFiltro->id}}">{{ucwords($subcategoriaFiltro->titulo)}}</option>
                                                    @endforeach
                                                @endempty
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6 col-xl-2">
                                        <div class="input-group">
                                            <select class="form-select border-1" wire:model.live="pdfGenerado">
                                                <option value="">PDF Generado...</option>
                                                <option value="1">Sin PDF</option>
                                                <option value="2">Con PDF</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6 col-xl-2">
                                        <div class="input-group">
                                            <select class="form-select border-1" wire:model.live="registrosPaginas">
                                                <option value="">Elegir...</option>
                                                <option value="25">25</option>
                                                <option value="50">50</option>
                                                <option value="75">75</option>
                                                <option value="100">100</option>
                                            </select>
                                        </div>
                                    </div>                                                                        
                                </div>
                            </div>                            
                            <div class="mail-messages" id="mail-messages">
                                <div class="table-responsive">
                                    <table class="table text-nowrap table-bordered" style="width:100%">
                                        <thead>
                                            <tr class="bg-light">
                                                <th style="width: 40px;">Id</th>
                                                <th style="width: 600px;">
                                                    De
                                                    <br />
                                                    <br /> 
                                                    Asunto <a style="cursor: pointer" class="text-primary" title="Ascendente" wire:click="ordenarQuery('asunto', 'asc')"><i class="ri-arrow-up-fill"></i></a> <a style="cursor: pointer" class="text-primary" title="Descendente" wire:click="ordenarQuery('asunto', 'desc')"><i class="ri-arrow-down-fill"></i></a>
                                                </th>                                                
                                                <th>Fecha <a style="cursor: pointer" class="text-primary" title="Ascendente" wire:click="ordenarQuery('fecha', 'asc')"><i class="ri-arrow-up-fill"></i></a> <a style="cursor: pointer" class="text-primary" title="Descendente" wire:click="ordenarQuery('fecha', 'desc')"><i class="ri-arrow-down-fill"></i></a></th>
                                                <th>Respuesta / Solicitudes</th>
                                                <th>
                                                    Usuario <a style="cursor: pointer" class="text-primary" title="Ascendente" wire:click="ordenarQuery('user', 'asc')"><i class="ri-arrow-up-fill"></i></a> <a style="cursor: pointer" class="text-primary" title="Descendente" wire:click="ordenarQuery('user', 'desc')"><i class="ri-arrow-down-fill"></i></a>
                                                    <br /><br />
                                                    Estado <a style="cursor: pointer" class="text-primary" title="Ascendente" wire:click="ordenarQuery('estado', 'asc')"><i class="ri-arrow-up-fill"></i></a> <a style="cursor: pointer" class="text-primary" title="Descendente" wire:click="ordenarQuery('estado', 'desc')"><i class="ri-arrow-down-fill"></i></a>
                                                </th>
                                                <th>Clasificación <br /><br /> Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($requerimientos as $requerimiento)
                                                <tr scope="row">
                                                    <td style="width: 40px;">
                                                        <input class="form-check-input" type="checkbox" wire:model="selectedIds" value="{{$requerimiento->id}}">
                                                        <br />
                                                        <br />
                                                        {{$requerimiento->id}}
                                                    </td>
                                                    <td class="text-wrap" style="width: 600px;">
                                                        <strong>{{$requerimiento->mail}}</strong>
                                                        <br /><br />
                                                        {{ \App\Support\Rfc2047::decode($requerimiento->asunto ?? '') }}
                                                    <td>
                                                        {{ $requerimiento->fecha->format("d-m-Y") }}
                                                        <br />
                                                        {{ $requerimiento->fecha->diffForHumans() }}
                                                    </td>
                                                    <td>
                                                        {{ empty($requerimiento->respondido_fecha) ? NULL : $requerimiento->respondido_fecha->format("d-m-Y") }}
                                                        @if(!empty($requerimiento->sla_estado))
                                                            @php
                                                            $color = ($requerimiento->sla_estado == 'cumple') ? 'success' : 'danger';
                                                            @endphp
                                                            <br />
                                                            <span class="badge rounded-pill bg-{{$color}}-transparent" style="font-size: 11px;">
                                                                {{ucwords($requerimiento->sla_estado)}} <span class="badge ms-2 bg-{{$color}}">{{$requerimiento->sla}}</span>
                                                            </span>
                                                        @else
                                                            @php
                                                            $sla_valor = $requerimiento->subcategoria->sla_valor;
                                                            $fecha_fin = now();
                                                            if($requerimiento->subcategoria->sla_tipo == 'días')
                                                            {
                                                                $sla = App\Helpers\Fechas::getDiasHabiles($requerimiento->fecha, $fecha_fin, $feriados);
                                                                $porcent050 = floor($sla_valor*0.5);
                                                                $porcent075 = round($sla_valor*0.75, 0);
                                                                $porcent100 = $sla_valor;
                                                                if($sla <= $porcent050){
                                                                    $sla_estado = "Plazo";
                                                                    $color = "success";
                                                                }elseif($sla <= $porcent075){
                                                                    $sla_estado = "Advertencia";
                                                                    $color = "warning";
                                                                }elseif($sla <= $porcent100){
                                                                    $sla_estado = "Riesgo";
                                                                    $color = "danger";
                                                                }elseif($sla > $porcent100){
                                                                    $sla_estado = "No Cumple";
                                                                    $color = "danger";
                                                                }
                                                            }elseif($requerimiento->subcategoria->sla_tipo == 'horas'){
                                                                $sla = App\Helpers\Fechas::getHorasHabiles($requerimiento->fecha, $fecha_fin, $feriados);
                                                                $porcent050 = floor($sla_valor*0.5);
                                                                $porcent075 = round($sla_valor*0.75, 0);
                                                                $porcent100 = $sla_valor;
                                                                if($sla <= $porcent050){
                                                                    $sla_estado = "Plazo";
                                                                    $color = "success";
                                                                }elseif($sla <= $porcent075){
                                                                    $sla_estado = "Advertencia";
                                                                    $color = "warning";
                                                                }elseif($sla <= $porcent100){
                                                                    $sla_estado = "Riesgo";
                                                                    $color = "danger";
                                                                }elseif($sla > $porcent100){
                                                                    $sla_estado = "No Cumple";
                                                                    $color = "danger";
                                                                }
                                                            }
                                                            @endphp
                                                            <br />
                                                            <span class="badge rounded-pill bg-{{$color}}-transparent" style="font-size: 11px;">
                                                                {{ucwords($sla_estado)}} <span class="badge ms-2 bg-{{$color}}">{{$sla}}</span>
                                                            </span>
                                                        @endif

                                                        <br><br>
                                                        Solicitudes: {{ $requerimiento->solicitudes }}
                                                    </td>
                                                    <td>
                                                        {{ ucwords($requerimiento->user->name) }} {{ ucwords($requerimiento->user->lastname) }}
                                                        <br />
                                                        <br />
                                                        {{ ucwords($requerimiento->estado->titulo) }}
                                                    </td>
                                                    <td>
                                                        <button wire:click="cambioSubcategoria({{$requerimiento->id}})" class="btn btn-sm btn-outline-{{$requerimiento->subcategoria->boton}} btn-wave">
                                                            {{ucwords($requerimiento->categoria)}} => {{ucwords($requerimiento->subcategoria->titulo)}}
                                                        </button>

                                                        <br />
                                                        <br />

                                                        @can('requerimientos.listado.visualizar')
                                                            <button wire:click="verDetalle({{ $requerimiento->id }})" class="px-2 btn btn-warning-light btn-wave p-1" wire:loading.class="opacity-50" wire:loading.attr="disabled" title="Visualizar">
                                                                <i class="ri-eye-line me-1 d-inline-block align-middle"></i>
                                                            </button>
                                                        @endcan

                                                        @can('requerimientos.listado.visualizar')
                                                            <button href="{{route('requerimientos.responder', $requerimiento->id)}}" class="px-2 btn btn-danger-light btn-wave p-1" title="Responder">
                                                                <i class="ri-reply-all-line me-1 d-inline-block align-middle"></i>
                                                            </button>
                                                        @endcan

                                                        @can('requerimientos.listado.archivos')
                                                            <button wire:click="verAdjuntos({{ $requerimiento->id }})" class="px-2 btn btn-success-light btn-wave p-1" wire:loading.class="opacity-50" wire:loading.attr="disabled" title="Ver Adjuntos">
                                                                <i class="ri-attachment-line me-1 d-inline-block align-middle"></i> ({{$requerimiento->archivos_count}})
                                                            </button>
                                                        @endcan

                                                        <button wire:click="formAgregarObservacion({{$requerimiento->id}})" class="px-2 btn btn-secondary-light btn-wave p-1" wire:loading.class="opacity-50" wire:loading.attr="disabled" wire:target="formAgregarObservacion" title="Agregar Observación">
                                                            <i class="ri-message-2-fill me-1 d-inline-block align-middle"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    @if( $requerimientos->hasPages())
                                        <div class="row pt-3">{{ $requerimientos->links() }}</div>
                                    @endif
                                </div>
                            </div>
                                <!-- INICIO: MODAL PARA CREAR REQUERIMIENTO -->
                                <div class="modal fade" id="modalAgregarObservacion" tabindex="-1" aria-labelledby="modalAgregarObservacionLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-xl">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="modalAgregarObservacionLabel">Agregar Observaciones</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <form wire:submit="procesoAgregarObservacion" class="row g-3 mt-0">
                                                    
                                                    @empty(!$emailObs)
                                                        <table class="table text-nowrap table-bordered" style="width:100%">
                                                            <thead>
                                                                <tr class="bg-light">
                                                                    <th>Id</th>
                                                                    <th>Asunto</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr scope="row">
                                                                    <td>{{$emailObs->id}}</td>
                                                                    <td>{{ \App\Support\Rfc2047::decode($emailObs->asunto ?? '') }}</td> 
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    @endempty

                                                    <div class="col-md-12">
                                                        <label for="cuerpo" class="form-label">Observación</label>
                                                        <textarea type="text" id="cuerpo" class="form-control" wire:model="cuerpoCrear" rows="12" required></textarea>
                                                    </div>

                                                    <div class="col-12">
                                                        <button type="submit" class="btn btn-primary">Crear Observación</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- FIN: MODAL PARA CREAR REQUERIMIENTO -->

                                <!-- INICIO: MODAL PARA CREAR REQUERIMIENTO -->
                                <div class="modal fade" id="modalVistaCrearRequerimiento" tabindex="-1" aria-labelledby="modalVistaCrearRequerimientoLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-xl">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="modalVistaCrearRequerimientoLabel">Crear Requerimiento</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <form wire:submit="procesoCrearRequerimiento" class="row g-3 mt-0">

                                                    <div class="col-md-4">
                                                        <label for="email" class="form-label">Email</label>
                                                        <input type="text" id="email" class="form-control" wire:model="emailCrear" required>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="asunto" class="form-label">Asunto</label>
                                                        <input type="text" id="asunto" class="form-control" wire:model="asuntoCrear" required>
                                                    </div>

                                                    @if(!empty($label_parametro_1))
                                                        <div class="col-md-4">
                                                            <label for="parametro_1" class="form-label">{{ucwords($label_parametro_1)}}</label>
                                                            <input type="text" id="parametro_1" class="form-control" wire:model="parametroCrear1">
                                                        </div>
                                                    @endif

                                                    @if(!empty($label_parametro_2))
                                                        <div class="col-md-4">
                                                            <label for="parametro_2" class="form-label">{{ucwords($label_parametro_2)}}</label>
                                                            <input type="text" id="parametro_2" class="form-control" wire:model="parametroCrear2">
                                                        </div>
                                                    @endif

                                                    @if(!empty($label_parametro_3))
                                                        <div class="col-md-4">
                                                            <label for="parametro_3" class="form-label">{{ucwords($label_parametro_3)}}</label>
                                                            <input type="text" id="parametro_3" class="form-control" wire:model="parametroCrear3">
                                                        </div>
                                                    @endif

                                                    @if(!empty($label_parametro_4))
                                                        <div class="col-md-4">
                                                            <label for="parametro_4" class="form-label">{{ucwords($label_parametro_4)}}</label>
                                                            <input type="text" id="parametro_4" class="form-control" wire:model="parametroCrear4">
                                                        </div>
                                                    @endif

                                                    @if(!empty($label_parametro_5))
                                                        <div class="col-md-4">
                                                            <label for="parametro_5" class="form-label">{{ucwords($label_parametro_5)}}</label>
                                                            <input type="text" id="parametro_5" class="form-control" wire:model="parametroCrear5">
                                                        </div>
                                                    @endif

                                                    @if(!empty($label_parametro_6))
                                                        <div class="col-md-4">
                                                            <label for="parametro_6" class="form-label">{{ucwords($label_parametro_6)}}</label>
                                                            <input type="text" id="parametro_6" class="form-control" wire:model="parametroCrear6">
                                                        </div>
                                                    @endif

                                                    @if(!empty($label_parametro_7))
                                                        <div class="col-md-4">
                                                            <label for="parametro_7" class="form-label">{{ucwords($label_parametro_7)}}</label>
                                                            <input type="text" id="parametro_7" class="form-control" wire:model="parametroCrear7">
                                                        </div>
                                                    @endif

                                                    @if(!empty($label_parametro_8))
                                                        <div class="col-md-4">
                                                            <label for="parametro_8" class="form-label">{{ucwords($label_parametro_8)}}</label>
                                                            <input type="text" id="parametro_8" class="form-control" wire:model="parametroCrear8">
                                                        </div>
                                                    @endif
                                                    
                                                    <div class="col-md-4">
                                                        <label for="categoriaId" class="form-label">Categoría</label>
                                                        <select id="categoriaId" class="form-select" wire:model="categoriaId">
                                                            <option value="">Elegir...</option>
                                                            @if(!empty($categorias))
                                                                @foreach($categorias as $categoria)
                                                                    <option value="{{$categoria->id}}">{{ucwords($categoria->titulo)}}</option>
                                                                @endforeach
                                                            @endif
                                                        </select>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="subcategoriaId" class="form-label">Subcategoría</label>
                                                        <select id="subcategoriaId" class="form-select" wire:model="subcategoriaId">
                                                            <option value="">Elegir...</option>
                                                            @if(!empty($subcategorias))
                                                                @foreach($subcategorias as $subcategoria)
                                                                    <option value="{{$subcategoria->id}}">{{ucwords($subcategoria->titulo)}}</option>
                                                                @endforeach
                                                            @endif
                                                        </select>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="categoriaId" class="form-label">Usuario</label>
                                                        <select id="categoriaId" class="form-select" wire:model="userId">
                                                            <option value="">Elegir...</option>
                                                            @if(!empty($users))
                                                                @foreach($users as $user)
                                                                    <option value="{{$user->id}}">{{ucwords($user->name)}} {{ucwords($user->lastname)}}</option>
                                                                @endforeach
                                                            @endif
                                                        </select>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="cuerpo" class="form-label">Solicitud</label>
                                                        <textarea type="text" id="cuerpo" class="form-control" wire:model="cuerpoCrear" rows="12" required></textarea>
                                                    </div>

                                                    <div class="col-12">
                                                        <button type="submit" class="btn btn-primary">Crear Requerimiento</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- FIN: MODAL PARA CREAR REQUERIMIENTO -->

                                <!-- INICIO: MODAL PARA MOSTRAR FILTROS -->
                                <div class="modal fade" id="modalVistaFiltros" tabindex="-1" aria-labelledby="modalVistaFiltrosLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="modalVistaFiltrosLabel">Filtros</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <form wire:submit="procesoFiltrar" class="row g-3 mt-0">

                                                    @if(!empty($label_parametro_1))
                                                        <div class="col-md-6">
                                                            <label for="parametro_1" class="form-label">{{ucwords($label_parametro_1)}}</label>
                                                            <input type="text" id="parametro_1" class="form-control" wire:model="parametroFiltro1">
                                                        </div>
                                                    @endif

                                                    @if(!empty($label_parametro_2))
                                                        <div class="col-md-6">
                                                            <label for="parametro_2" class="form-label">{{ucwords($label_parametro_2)}}</label>
                                                            <input type="text" id="parametro_2" class="form-control" wire:model="parametroFiltro2">
                                                        </div>
                                                    @endif

                                                    @if(!empty($label_parametro_3))
                                                        <div class="col-md-6">
                                                            <label for="parametro_3" class="form-label">{{ucwords($label_parametro_3)}}</label>
                                                            <input type="text" id="parametro_3" class="form-control" wire:model="parametroFiltro3">
                                                        </div>
                                                    @endif

                                                    @if(!empty($label_parametro_4))
                                                        <div class="col-md-6">
                                                            <label for="parametro_4" class="form-label">{{ucwords($label_parametro_4)}}</label>
                                                            <input type="text" id="parametro_4" class="form-control" wire:model="parametroFiltro4">
                                                        </div>
                                                    @endif

                                                    @if(!empty($label_parametro_5))
                                                        <div class="col-md-6">
                                                            <label for="parametro_5" class="form-label">{{ucwords($label_parametro_5)}}</label>
                                                            <input type="text" id="parametro_5" class="form-control" wire:model="parametroFiltro5">
                                                        </div>
                                                    @endif

                                                    @if(!empty($label_parametro_6))
                                                        <div class="col-md-6">
                                                            <label for="parametro_6" class="form-label">{{ucwords($label_parametro_6)}}</label>
                                                            <input type="text" id="parametro_6" class="form-control" wire:model="parametroFiltro6">
                                                        </div>
                                                    @endif

                                                    @if(!empty($label_parametro_7))
                                                        <div class="col-md-6">
                                                            <label for="parametro_7" class="form-label">{{ucwords($label_parametro_7)}}</label>
                                                            <input type="text" id="parametro_7" class="form-control" wire:model="parametroFiltro7">
                                                        </div>
                                                    @endif

                                                    @if(!empty($label_parametro_8))
                                                        <div class="col-md-6">
                                                            <label for="parametro_8" class="form-label">{{ucwords($label_parametro_8)}}</label>
                                                            <input type="text" id="parametro_8" class="form-control" wire:model="parametroFiltro8">
                                                        </div>
                                                    @endif
                                                    
                                                    <div class="col-md-12">&nbsp;</div>

                                                    <div class="col-12">
                                                        @if(empty($label_parametro_1) && empty($label_parametro_2) && empty($label_parametro_3) && empty($label_parametro_4) && empty($label_parametro_5) && empty($label_parametro_6) && empty($label_parametro_7) && empty($label_parametro_8))
                                                        
                                                            <h6>No existen filtros adicionales configurados</h6>
                                                        
                                                        @else

                                                            <button type="submit" class="btn btn-primary">Filtrar</button>

                                                        @endif
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- FIN: MODAL PARA MOSTRAR FILTROS -->                                                                

                                <!-- INICIO: MODAL PARA REASIGNAR EL USUARIO -->
                                <div class="modal fade" id="modalVistaReasignar" tabindex="-1" aria-labelledby="modalVistaReasignarLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="modalVistaReasignarLabel">Reasignación</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <form wire:submit="procesoReasignar" class="row g-3 mt-0">
                                                    <div class="col-md-12">
                                                        <label for="categoriaId" class="form-label">Usuario</label>
                                                        <select id="categoriaId" class="form-select" wire:model="userReasignar" required>
                                                            <option value="">Elegir...</option>
                                                            @if(!empty($users))
                                                                @foreach($users as $user)
                                                                    <option value="{{$user->id}}">{{ucwords($user->name)}} {{ucwords($user->lastname)}}</option>
                                                                @endforeach
                                                            @endif
                                                        </select>
                                                    </div>
                                                    <div class="col-12">
                                                        <button type="submit" class="btn btn-primary">Actualizar</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- FIN: MODAL PARA REASIGNAR EL USUARIO -->

                                <!-- INICIO: MODAL PARA CERRAR MASIVO -->
                                <div class="modal fade" id="modalVistaCerrar" tabindex="-1" aria-labelledby="modalVistaCerrarLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="modalVistaCerrarLabel">Cierre Masivo</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <form wire:submit="procesoCerrar" class="row g-3 mt-0">
                                                    <div class="col-md-12">
                                                        <label for="estadoIdCerrar" class="form-label">Estado</label>
                                                        <select id="estadoIdCerrar" class="form-select" wire:model="estadoIdCerrar" required>
                                                            <option value="">Elegir...</option>
                                                            @if(!empty($estados))
                                                                @foreach($estados as $estado)
                                                                    <option value="{{$estado->id}}">{{$estado->id}} - {{ucwords($estado->titulo)}}</option>
                                                                @endforeach
                                                            @endif
                                                        </select>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="observacionCerrar" class="form-label">Observación</label>
                                                        <textarea type="text" id="observacionCerrar" class="form-control" wire:model="observacionCerrar" required></textarea>
                                                    </div>
                                                    <div class="col-12">
                                                        <button type="submit" class="btn btn-primary">Actualizar</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- FIN: MODAL PARA CERRAR MASIVO -->

                                <!-- INICIO: MODAL PARA CAMBIO CATEGORÍA Y SUBCATEGORÍA -->
                                <div class="modal fade" id="modalCambioSubcategoria" tabindex="-1" aria-labelledby="modalCambioSubcategoriaLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="modalCambioSubcategoriaLabel">Actualización de Datos</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <form wire:submit="actualizaSubcategoria" class="row g-3 mt-0">
                                                    @if(!empty($label_parametro_1))
                                                        <div class="col-md-6">
                                                            <label for="parametro_1" class="form-label">{{ucwords($label_parametro_1)}}</label>
                                                            <input type="text" id="parametro_1" class="form-control" wire:model="parametro_1" @if($valida_parametro_1 == 'si') required @endif>
                                                        </div>
                                                    @endif

                                                    @if(!empty($label_parametro_2))
                                                        <div class="col-md-6">
                                                            <label for="parametro_2" class="form-label">{{ucwords($label_parametro_2)}}</label>
                                                            <input type="text" id="parametro_2" class="form-control" wire:model="parametro_2" @if($valida_parametro_2 == 'si') required @endif>
                                                        </div>
                                                    @endif

                                                    @if(!empty($label_parametro_3))
                                                        <div class="col-md-6">
                                                            <label for="parametro_3" class="form-label">{{ucwords($label_parametro_3)}}</label>
                                                            <input type="text" id="parametro_3" class="form-control" wire:model="parametro_3" @if($valida_parametro_3 == 'si') required @endif>
                                                        </div>
                                                    @endif

                                                    @if(!empty($label_parametro_4))
                                                        <div class="col-md-6">
                                                            <label for="parametro_4" class="form-label">{{ucwords($label_parametro_4)}}</label>
                                                            <input type="text" id="parametro_4" class="form-control" wire:model="parametro_4" @if($valida_parametro_4 == 'si') required @endif>
                                                        </div>
                                                    @endif

                                                    @if(!empty($label_parametro_5))
                                                        <div class="col-md-6">
                                                            <label for="parametro_5" class="form-label">{{ucwords($label_parametro_5)}}</label>
                                                            <input type="text" id="parametro_5" class="form-control" wire:model="parametro_5" @if($valida_parametro_5 == 'si') required @endif>
                                                        </div>
                                                    @endif

                                                    @if(!empty($label_parametro_6))
                                                        <div class="col-md-6">
                                                            <label for="parametro_6" class="form-label">{{ucwords($label_parametro_6)}}</label>
                                                            <input type="text" id="parametro_6" class="form-control" wire:model="parametro_6" @if($valida_parametro_6 == 'si') required @endif>
                                                        </div>
                                                    @endif

                                                    @if(!empty($label_parametro_7))
                                                        <div class="col-md-6">
                                                            <label for="parametro_7" class="form-label">{{ucwords($label_parametro_7)}}</label>
                                                            <input type="text" id="parametro_7" class="form-control" wire:model="parametro_7" @if($valida_parametro_7 == 'si') required @endif>
                                                        </div>
                                                    @endif

                                                    @if(!empty($label_parametro_8))
                                                        <div class="col-md-6">
                                                            <label for="parametro_8" class="form-label">{{ucwords($label_parametro_8)}}</label>
                                                            <input type="text" id="parametro_8" class="form-control" wire:model="parametro_8" @if($valida_parametro_8 == 'si') required @endif>
                                                        </div>
                                                    @endif
                                                    
                                                    <div class="col-md-12">&nbsp;</div>

                                                    <div class="col-md-6">
                                                        <label for="categoriaIdM" class="form-label">Categoría</label>
                                                        <select id="categoriaIdM" class="form-select" wire:model="categoriaIdM">
                                                            <option value="">Elegir...</option>
                                                            @if(!empty($categoriasM))
                                                                @foreach($categoriasM as $categoriaM)
                                                                    <option value="{{$categoriaM->id}}" @if($categoriaM->id == $categoriaIdM) selected @endif>{{ucwords($categoriaM->titulo)}}</option>
                                                                @endforeach
                                                            @endif
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="subcategoriaIdM" class="form-label">Subcategoría</label>
                                                        <select id="subcategoriaIdM" class="form-select" wire:model="subcategoriaIdM">
                                                            <option value="">Elegir...</option>
                                                            @if(!empty($subcategoriasM))
                                                                @foreach($subcategoriasM as $subcategoriaM)
                                                                    <option value="{{$subcategoriaM->id}}" @if($subcategoriaM->id == $subcategoriaIdM) selected @endif>{{ucwords($subcategoriaM->titulo)}}</option>
                                                                @endforeach
                                                            @endif
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="solicitudes" class="form-label">Solicitudes</label>
                                                        <input type="number" class="form-control" wire:model="solicitudes">
                                                    </div>                                                    
                                                    <div class="col-12">
                                                        <button type="submit" class="btn btn-primary">Actualizar</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- FIN: MODAL PARA CAMBIO CATEGORÍA Y SUBCATEGORÍA -->

                                <!-- INICIO: MODAL PARA MOSTRAR LOS DETALLES DEL EMAIL -->
                                <div class="modal fade" id="modalVistaDetalles" tabindex="-1" aria-labelledby="modalVistaDetallesLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-xl">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="modalVistaDetallesLabel">Detalle</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div>
                                                    <div class="mails-information border">
                                                        <div class="row">
                                                            @if(!empty($label_parametro_1))
                                                                <div class="col-md-6">
                                                                    <label for="parametro_1" class="form-label">{{ucwords($label_parametro_1)}}</label>
                                                                    <input type="text" id="parametro_1" class="form-control" wire:model="parametro_1" disabled>
                                                                </div>
                                                            @endif
        
                                                            @if(!empty($label_parametro_2))
                                                                <div class="col-md-6">
                                                                    <label for="parametro_2" class="form-label">{{ucwords($label_parametro_2)}}</label>
                                                                    <input type="text" id="parametro_2" class="form-control" wire:model="parametro_2" disabled>
                                                                </div>
                                                            @endif
        
                                                            @if(!empty($label_parametro_3))
                                                                <div class="col-md-6">
                                                                    <label for="parametro_3" class="form-label">{{ucwords($label_parametro_3)}}</label>
                                                                    <input type="text" id="parametro_3" class="form-control" wire:model="parametro_3" disabled>
                                                                </div>
                                                            @endif
        
                                                            @if(!empty($label_parametro_4))
                                                                <div class="col-md-6">
                                                                    <label for="parametro_4" class="form-label">{{ucwords($label_parametro_4)}}</label>
                                                                    <input type="text" id="parametro_4" class="form-control" wire:model="parametro_4" disabled>
                                                                </div>
                                                            @endif
        
                                                            @if(!empty($label_parametro_5))
                                                                <div class="col-md-6">
                                                                    <label for="parametro_5" class="form-label">{{ucwords($label_parametro_5)}}</label>
                                                                    <input type="text" id="parametro_5" class="form-control" wire:model="parametro_5" disabled>
                                                                </div>
                                                            @endif
        
                                                            @if(!empty($label_parametro_6))
                                                                <div class="col-md-6">
                                                                    <label for="parametro_6" class="form-label">{{ucwords($label_parametro_6)}}</label>
                                                                    <input type="text" id="parametro_6" class="form-control" wire:model="parametro_6" disabled>
                                                                </div>
                                                            @endif
        
                                                            @if(!empty($label_parametro_7))
                                                                <div class="col-md-6">
                                                                    <label for="parametro_7" class="form-label">{{ucwords($label_parametro_7)}}</label>
                                                                    <input type="text" id="parametro_7" class="form-control" wire:model="parametro_7" disabled>
                                                                </div>
                                                            @endif
        
                                                            @if(!empty($label_parametro_8))
                                                                <div class="col-md-6">
                                                                    <label for="parametro_8" class="form-label">{{ucwords($label_parametro_8)}}</label>
                                                                    <input type="text" id="parametro_8" class="form-control" wire:model="parametro_8" disabled>
                                                                </div>
                                                            @endif
                                                        </div>

                                                        <div class="mail-info-header d-flex flex-wrap gap-2 align-items-center">
                                                            <div class="flex-fill">
                                                                <h6 class="mb-0 fw-semibold">{{(empty($emailMailFrom)) ? NULL : $emailMailFrom->nombre}}</h6>
                                                                <span class="text-muted fs-12">{{(empty($emailMailFrom)) ? NULL : $emailMailFrom->mail}}</span>
                                                            </div>
                                                            <div class="mail-action-icons">
                                                                <a wire:click="cambioEstado(21, {{$idEmail}})" class="btn btn-icon btn-light ms-1" title="Cambia a estado: No Aplica">
                                                                    <i class="ri-delete-bin-line"></i>
                                                                </a>
                                                                <a href="{{route('requerimientos.responder', empty($emailMailTo) ? 0 : $idEmail)}}" class="btn btn-icon btn-light ms-1" title="Responder Requerimiento">
                                                                    <i class="ri-reply-line"></i>
                                                                </a>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-1 bg-light border py-2 text-right"> Para:</div>
                                                            <div class="col-11 border py-2">
                                                                @if( !empty($emailMailTo) )
                                                                    @foreach($emailMailTo as $mailTo)
                                                                        <span class="badge bg-success">{{$mailTo->mail}}</span> 
                                                                    @endforeach
                                                                @endif
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-1 bg-light border py-2 text-right">Copia:</div>
                                                            <div class="col-11 border px-1 py-2">
                                                                @if( !empty($emailMailCc) )
                                                                    @foreach($emailMailCc as $mailCc)
                                                                        <span class="badge bg-success p-1">{{$mailCc->mail}}</span> 
                                                                    @endforeach
                                                                @endif
                                                            </div>
                                                        </div>
                                                        <div class="mail-info-body p-4" id="mail-info-body" style="overflow: scroll;">
                                                            <div class="d-sm-flex d-block align-items-center justify-content-between mb-4">
                                                                <div>
                                                                    <p class="fs-20 fw-semibold mb-0">{{(empty($email)) ? NULL : $email->asunto}}</p>
                                                                </div>
                                                                <div class="float-end">
                                                                    <span class="me-2 fs-12 text-muted">{{(empty($email)) ? NULL : $email->fecha->diffForHumans()}}</span>  
                                                                    <span class="me-2 fs-12 text-muted">{{(empty($email)) ? NULL : $email->fecha->format("d M Y")}}</span>
                                                                    <span class="me-2 fs-12 text-muted">{{(empty($email)) ? NULL : $email->fecha->format("H:i")}} hrs.</span>
                                                                </div>
                                                            </div>
                                                            <div class="main-mail-content mb-4">
                                                                {!! (empty($email)) ? NULL : $email->cuerpo !!}
                                                            </div>

                                                            <!-- Si existen archivos se muestran -->
                                                            @if( !empty($emailArchivos) )
                                                                @if( $emailArchivos->count() > 0 )
                                                                    <div class="mail-attachments mb-4 mx-1">
                                                                        <div class="d-flex justify-content-between align-items-center">
                                                                            <div class="mb-0"> 
                                                                                <span class="fs-14 fw-semibold"><i class="ri-attachment-2 me-1 align-middle"></i>Adjuntos ({{$totalPesoArchivos}} KB):</span>
                                                                            </div>
                                                                        </div>    
                                                                        <div class="mt-2 d-flex">
                                                                            @foreach($emailArchivos as $emailArchivo)
                                                                            <a wire:click="descargarAdjunto({{ $emailArchivo->id }})" class="mail-attachment border mx-1" wire:loading.class="opacity-50" wire:loading.attr="disabled">
                                                                                <div class="attachment-icon">
                                                                                    @if($emailArchivo->extension == 'xlsx' || $emailArchivo->extension == 'xls' || $emailArchivo->extension == 'csv')
                                                                                        <i class="ri-file-excel-line"></i>
                                                                                    @elseif($emailArchivo->extension == 'pdf')
                                                                                        <i class="ri-file-pdf-line"></i>
                                                                                    @elseif($emailArchivo->extension == 'docx' || $emailArchivo->extension == 'doc')
                                                                                        <i class="ri-file-word-line"></i>
                                                                                    @elseif($emailArchivo->extension == 'png' || $emailArchivo->extension == 'jpg' || $emailArchivo->extension == 'jpeg' || $emailArchivo->extension == 'gif')
                                                                                        <i class="ri-image-line"></i>
                                                                                    @endif
                                                                                </div>
                                                                                <div class="lh-1">
                                                                                    <p class="mb-1 attachment-name text-truncate">
                                                                                        {{$emailArchivo->nombre}}
                                                                                    </p>
                                                                                    <p class="mb-0 fs-11 text-muted">
                                                                                        {{ round(($emailArchivo->size/1024),0) }} KB
                                                                                    </p>
                                                                                </div>
                                                                            </a>
                                                                            @endforeach
                                                                        </div>
                                                                    </div>
                                                                @endif
                                                            @endif

                                                            @if( !empty($emailRespuestas) )
                                                            @foreach($emailRespuestas as $emailRespuesta)
                                                                <hr />

                                                                <div class="mail-info-body p-4" id="mail-info-body">
                                                                    <div class="d-sm-flex d-block align-items-center justify-content-between mb-4">
                                                                        <div>
                                                                            <p class="fs-20 fw-semibold mb-0">{{ \App\Support\Rfc2047::decode($emailRespuesta->asunto ?? '') }}</p>
                                                                        </div>
                                                                        <div class="float-end">
                                                                            <span class="me-2 fs-12 text-muted">{{$emailRespuesta->fecha->diffForHumans()}}</span>  
                                                                            <span class="me-2 fs-12 text-muted">{{$emailRespuesta->fecha->format("d M Y")}}</span>
                                                                            <span class="me-2 fs-12 text-muted">{{$emailRespuesta->fecha->format("H:i")}} hrs.</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="main-mail-content mb-4">
                                                                        {!! $emailRespuesta->cuerpo !!}
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- FIN: MODAL PARA MOSTRAR LOS DETALLES DEL EMAIL -->

                                <!-- INICIO: MODAL PARA MOSTRAR LOS ARCHIVOS -->
                                <div class="modal fade" id="modalVistaArchivos" tabindex="-1" aria-labelledby="modalVistaArchivosLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="modalVistaArchivosLabel">Archivos Adjuntos</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                @if( !empty($archivos) && ($archivos->count() > 0))
                                                    <div class="table-responsive">
                                                        <table class="table text-nowrap table-bordered" style="width:100%">
                                                            <thead>
                                                                <tr>
                                                                    <th>Id</th>
                                                                    <th>Archivo</th>
                                                                    <th>Extensión</th>
                                                                    <th>Peso</th>
                                                                    <th>Acciones</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                    @foreach($archivos as $archivo)
                                                                        <tr scope="row">
                                                                            <td>{{ $archivo->id }}</td>
                                                                            <td><strong>{{ ucwords($archivo->nombre) }}</strong></td>
                                                                            <td>{{ $archivo->extension }}</td>
                                                                            <td>{{ round(($archivo->size/1024),0) }} KB</td>
                                                                            <td>
                                                                                <a wire:click="descargarAdjunto({{ $archivo->id }})" class="px-2 btn btn-success-light btn-wave" wire:loading.class="opacity-50" wire:loading.attr="disabled">Descargar</a>

                                                                                @if(in_array(strtolower($archivo->extension), $extensiones))
                                                                                    <a wire:click="verAdjuntoImagen({{$idEmail}}, {{$archivo->id}})" class="px-2 btn btn-danger-light btn-wave" wire:loading.class="opacity-50" wire:loading.attr="disabled">Ver</a>
                                                                                @endif
                                                                            </td>
                                                                        </tr>
                                                                    @endforeach

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                @else
                                                    <h6>No existen archivos asociados al requierimiento</h6>
                                                @endif
                                                <p>&nbsp;</p>
                                                <div class="table-responsive">
                                                    <div wire:loading wire:target="subirArchivos">Subiendo archivos...</div>
                                                        <form method="POST" action="{{route('requerimientos.procesar.archivos')}}" id="formCargaArchivos"  enctype="multipart/form-data">
                                                            @csrf
                                                            <input type="hidden" name="idEmail" value="{{$idEmail}}">
                                                            <table class="table text-nowrap table-bordered" style="width:100%">
                                                                <thead>
                                                                    <tr>
                                                                        <th colspan="2">Subir Nuevos Archivos</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr scope="row">
                                                                        <td>
                                                                            <input class="form-control" type="file" name="archivoNuevo1" id="archivoNuevo1">
                                                                            @error('archivoNuevo1')
                                                                                <span class="text-danger">{{$message}}</span>
                                                                            @enderror
                                                                        </td>
                                                                        <td>
                                                                            <div class="form-check form-check-md form-switch">
                                                                                <input class="form-check-input" type="checkbox" role="switch" id="switch-md-1" value="1" name="enviar1">
                                                                                <label class="form-check-label" for="switch-md-1">Incluir</label>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr scope="row">
                                                                        <td>
                                                                            <input class="form-control" type="file" name="archivoNuevo2" id="archivoNuevo2">
                                                                        </td>
                                                                        <td>
                                                                            <div class="form-check form-check-md form-switch">
                                                                                <input class="form-check-input" type="checkbox" role="switch" id="switch-md-1" value="1" name="enviar2">
                                                                                <label class="form-check-label" for="switch-md-1">Incluir</label>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr scope="row">
                                                                        <td>
                                                                            <input class="form-control" type="file" name="archivoNuevo3" id="archivoNuevo3">
                                                                        </td>
                                                                        <td>
                                                                            <div class="form-check form-check-md form-switch">
                                                                                <input class="form-check-input" type="checkbox" role="switch" id="switch-md-1" value="1" name="enviar3">
                                                                                <label class="form-check-label" for="switch-md-1">Incluir</label>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr scope="row">
                                                                        <td>
                                                                            <button class="btn btn-primary" type="submit" id="subirArchivos">Guardar Archivos</button>
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- FIN: MODAL PARA MOSTRAR LOS ARCHIVOS -->

                                <!-- INICIO: MODAL PARA MOSTRAR UNA IMAGEN -->
                                <div class="modal fade" id="modalVistaArchivoImagen" tabindex="-1" aria-labelledby="modalVistaArchivoImagenLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-xl" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="modalVistaArchivoImagenLabel">Visualización de Imágen</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-6">
                                                        <a wire:click="verAdjuntos({{ $idEmail }})" class="px-2 btn btn-danger-light btn-wave my-4 mx-2" wire:loading.class="opacity-50" wire:loading.attr="disabled" title="Ver Adjuntos">
                                                            Volver a Adjuntos
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-12">
                                                        <object id="mostrarDocumento" type="{{$type}}" data="{{$urlImagen}}" width="100%" height="800"></object>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- FIN: MODAL PARA MOSTRAR UNA IMAGEN -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@push('js')
<script>
    function validaExtension(fileInput){
        var filePath = fileInput;
        var allowedExtensions = /(.jpg|.jpeg|.png|.gif|.xlsx|.xls|.csv|.docx|.doc|.pdf)$/i;
        if(!allowedExtensions.exec(filePath)){
            return false;
        }else{
            return true;
        }
    }

    $(document).ready(function(){

        $("input[type='file']").on('focus', function(){
                $(this).removeClass('border border-danger')
        });

        $("#agendarExportarRequerimientosUsuarios").on('click', function(){
            Swal.fire({
                title: "Deseas agendar el proceso para exportar los requerimientos?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: "Confirmar",
            }).then((result) => {
                if (result.isConfirmed)
                {
                    Swal.fire({html: '<br><br><p>Ejecutando el proceso..., favor espere.</p><br><br><div class="spinner-border text-success m-3" role="status"><span class="visually-hidden">Loading...</span></div>'});
                    @this.agendarExportarRequerimientosUsuarios();
                }
            });
        });

        $("#generarReporteExcel").on('click', function(){
            Swal.fire({
                title: "Desea descargar el reporte en Excel?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: "Confirmar",
            }).then((result) => {
                if (result.isConfirmed)
                {
                    @this.generarReporteExcel();
                }
            });
        });        

        $("#formCargaArchivos").on('submit', function(e){

            //e.preventDefault();
            var extensiones = "JPG | JPEG | PNG | GIF | XLSX | XLS | CSV | DOCX | DOC | PDF";
            var $archivo1 = $("#archivoNuevo1");
            var $archivo2 = $("#archivoNuevo2");
            var $archivo3 = $("#archivoNuevo3");

            $archivo1.removeClass('border border-danger')

            if( $archivo1.val() == ''){

                Swal.fire('Mensaje', 'Debes elegir un archivo', 'info');
                $archivo1.addClass('border border-danger')
                return false;
            
            }else if( ($archivo1.val() != '') && (validaExtension($archivo1.val()) == false) ){

                Swal.fire('Mensaje', 'Debes elegir un archivo con extensión: <br /><br />' +extensiones, 'info');
                $archivo1.addClass('border border-danger')
                return false;

            }else if( ($archivo2.val() != '') && (validaExtension($archivo2.val()) == false) ){

                Swal.fire('Mensaje', 'Debes elegir un archivo con extensión: <br /><br />' +extensiones, 'info');
                $archivo2.addClass('border border-danger')
                return false;

            }else if( ($archivo3.val() != '') && (validaExtension($archivo3.val()) == false) ){

                Swal.fire('Mensaje', 'Debes elegir un archivo con extensión: <br /><br />' +extensiones, 'info');
                $archivo3.addClass('border border-danger')
                return false;                

            }else{

                return true;
            
            }

        });

        $("#categoriaId").on("change", function(){
            const $this = $(this);
            const $subcategoriaId = $("#subcategoriaId");
            $.ajax({
                url: "{{route('api.requerimiento.subcategoria')}}",
                data: {
                        idCategoria: $this.val() 
                    },
                success: function(data){
                    $subcategoriaId.html("<option value='' selected>Elegir...</option>");
                    $.each(data, function(id, value){
                        $subcategoriaId.append("<option value='"+id+"'>"+capitalizarPrimeraLetra(value)+"</option>");
                    });
                }
            });
        });
        $("#categoriaIdM").on("change", function(){
            const $this = $(this);
            const $subcategoriaIdM = $("#subcategoriaIdM");
            $.ajax({
                url: "{{route('api.requerimiento.subcategoria')}}",
                data: {
                        idCategoria: $this.val() 
                    },
                beforeSend: function(jqXHR, settings) {
                    $subcategoriaIdM.html("<option value='' selected>Buscando...</option>");
                },
                success: function(data){
                    $subcategoriaIdM.html("<option value='' selected>Elegir...</option>");
                    $.each(data, function(id, value){
                        $subcategoriaIdM.append("<option value='"+id+"'>"+capitalizarPrimeraLetra(value)+"</option>");
                    });
                }
            });
        });        
    });

    Livewire.on('actualizaDocumento', function(msj){
        let objetoAntiguo = document.getElementById("mostrarDocumento");
        let nuevoObjeto = document.createElement("object");
        nuevoObjeto.data = msj.url;
        objetoAntiguo.parentNode.replaceChild(nuevoObjeto, objetoAntiguo);
    });

    Livewire.on('abrirModal', function(msj){
        $('#'+msj.modal).modal('show');
    });

    Livewire.on('cerrarModal', function(msj){
        $('#'+msj.modal).modal('hide');
    });

    Livewire.on('alerta', function(msg){
        Swal.fire('Mensaje', msg.titulo, 'info')
    })

    Livewire.on('eventoCambioEstado', function(msg){
        Swal.fire({
            title: msg.titulo,
            showCancelButton: true,
            confirmButtonText: 'Confirmar',
        }).then((result) => {
            if (result.isConfirmed) {
                @this.cambioEstado(msg.estadoId, msg.idEmail, true);
            }
        })
    });
</script>
@endpush
</div>
