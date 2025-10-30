<div>
    <style>
        .modal-xl {
            max-width: 90% !important;
        }
        .modal-lg-1 {
            max-width: 50% !important;
        }
        div::-webkit-scrollbar {
            width: 10px;
            color: #999;
        }	
    </style>
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 py-3">
                <table class="table text-nowrap table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>Caja</th>
                            <th>Total</th>
                            <th>Cantidad</th>
                            <th>Total Pendiente</th>
                            <th>Cantidad Pendiente</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>        
                                @if($caja)        
                                <table class="table text-nowrap table-bordered" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>Id Caja</th>
                                            <th>Fecha Caja</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>{{$caja->id}}</td>
                                            <td>{{$caja->fecha_apertura}}</td>
                                        </tr>
                                    </tbody>
                                </table>
                                @else
                                    No existe caja abierta
                                @endif
                            </td>
                            <td>{{number_format($montoTotal, 0, ',.', '.')}}</td>
                            <td>{{number_format($cantidadTotal, 0, ',', '.')}}</td>
                            <td>{{number_format($montoTotalPendiente, 0, ',', '.')}}</td>
                            <td>{{number_format($cantidadTotalPendiente, 0, ',', '.')}}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="col-sm-12 col-md-12 col-lg-12 py-3">
                @can('rendicion.lateral.detalle')
                    <span class="px-2">
                        <a href="{{route('rendiciones.listado')}}" class="m-1 btn btn-success-light btn-wave" title="Ver Listado de Rendiciones">Listado</a>
    
                        <button wire:click="abrirFormFiltros" class="m-1 btn btn-primary-light btn-wave" wire:loading.class="opacity-50" wire:loading.attr="disabled">Filtros</button>
    
                        @can('rendicion.detalle.aclaracion.individual')
                            <button wire:click="aclararMasivo" class="m-1 btn btn-danger-light btn-wave" wire:loading.class="opacity-50" wire:loading.attr="disabled">Aclararación Masiva</button>
                        @else
                            <button onclick="alerta('No tienes permiso para ejecutar este proceso')" class="m-1 btn btn-danger-light btn-wave">Aclararación Masiva</button>
                        @endcan
    
                        @can('rendicion.detalle.exportar.excel.final')
                            <button wire:click="exportarExcelFinal" class="m-1 btn btn-success-light btn-wave" wire:loading.class="opacity-50" wire:loading.attr="disabled"><i class="ri-file-excel-2-line"></i> Descargar Reporte</button>
                        @else
                            <button onclick="alerta('No tienes permiso para ejecutar este proceso')" class="m-1 btn btn-success-light btn-wave">Descargar Reporte</button>
                        @endcan
    
                        <button wire:click="filtrarDivididas" class="m-1 btn btn-warning-light btn-wave" wire:loading.class="opacity-50" wire:loading.attr="disabled">Filtrar Divididas</button>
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
                            <th>Cta. Cte.</th>
                            <th>Fecha Rendición</th>
                            <th>Monto</th>
                            <th>Nro Depósito</th>
                            <th>Recaudador</th>
                            <th>Sucursal</th>
                            <th>Categoría</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rendiciones as $rendicion)
                            <tr scope="row">
                                <td>
                                    @if($rendicion->creditos == 1)
                                        <input type="checkbox" name="selectedIds[]" wire:model.live="selectedIds" value="{{ $rendicion->id }}">
                                    @endif
                                </td>
                                <td>{{$rendicion->cta_cte}}<br />{{ucwords($rendicion->codigo_banco)}}</td>
                                <td>{{$rendicion->fecha}}</td>
                                <td>{{number_format($rendicion->monto, 0, ',', '.')}}</td>
                                <td>{{$rendicion->nro_deposito}}</td>
                                <td>{{$rendicion->codigo_personal}}</td>
                                <td>{{$rendicion->sucursal}}</td>
                                <td>
                                    <input class="form-check-input" name="{{$rendicion->id}}" wire:click="cambioClasificacion({{$rendicion->id}}, 'digital')" type="radio" value="digital" @if($rendicion->clasificacionRendicion == 'digital') checked @endif> Digital
                                    <br>
                                    <input class="form-check-input" name="{{$rendicion->id}}" wire:click="cambioClasificacion({{$rendicion->id}}, 'físico')" type="radio" value="físico" @if($rendicion->clasificacionRendicion == 'físico') checked @endif> Físico
                                    <br>
                                    <input class="form-check-input" name="{{$rendicion->id}}" wire:click="cambioClasificacion({{$rendicion->id}}, 'mixto')" type="radio" value="mixto" @if($rendicion->clasificacionRendicion == 'mixto') checked @endif> Mixto
                                </td>
                                <td>
                                    <button type="button" class="btn btn-secondary m-1" wire:click="verDetalle({{$rendicion->id}})" title="Ver Detalle Rendición" wire:loading.class="opacity-50" wire:loading.attr="disabled"><i class="ri-eye-line"></i></button>
    
                                    @can('rendicion.detalle.modificar')
                                        <button type="button" class="btn btn-warning m-1" wire:click="formModificar({{$rendicion->id}})" title="Editar Rendición" wire:loading.class="opacity-50" wire:loading.attr="disabled"><i class="ri-file-edit-line"></i> ({{$rendicion->creditos}})</button>
                                    @endcan
    
                                    @can('recaudacion.comprobante.reversar')
                                        @if( ($rendicion->estado_id == 11) && !empty($rendicion->encabezado_id) )
                                            <a wire:click="reversarComprobante(false, {{$rendicion->encabezado_id}})" class="px-2 btn btn-warning-light btn-wave" wire:loading.class="opacity-50" wire:loading.attr="disabled"><i class="ri-chat-delete-line"></i> Reversar</a>
                                        @endif
                                    @endcan
                                    @can('rendicion.detalle.eliminar')
                                        @if( ($rendicion->estado_id == 4) && empty($rendicion->encabezado_id) )
                                            <a wire:click="eliminarRendicion(false, {{$rendicion->id}})" class="px-2 btn btn-danger-light btn-wave" wire:loading.class="opacity-50" wire:loading.attr="disabled"><i class="ri-delete-bin-line"></i></a>
                                        @endif
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                @if( $rendiciones->hasPages())
                    <div class="row pt-3">{{ $rendiciones->links() }}</div>
                @endif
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
                                            <th>Id Rendición</th>
                                            <th>Banco</th>
                                            <th>Cuenta</th>
                                        </tr>
                                        <tr>
                                            <td>
                                                <input type="text" wire:model.live="idClienteFiltro" class="form-control @if(!empty($idClienteFiltro)) border border-secondary @endif" placeholder="Id Rendición" size="7">
                                            </td>
                                            <td>
                                                <select class="form-select @if(!empty($bancoFiltro)) border border-secondary @endif" wire:model.live="bancoFiltro">
                                                    <option value="" selected>Elegir Banco...</option>
                                                        @foreach($infoBancos as $infoBanco)
                                                        <option value="{{ $infoBanco->codigo }}">{{ ucwords($infoBanco->abreviado) }}</option>
                                                        @endforeach
                                                </select>
                                            </td>
                                            <td>                                        
                                                <select class="form-select @if(!empty($cta_cteFiltro)) border border-secondary @endif" wire:model.live="cta_cteFiltro">
                                                <option value="" selected>Elegir Cuenta...</option>
                                                    @foreach($infoCuentas as $infoCuenta)
                                                    <option value="{{ $infoCuenta->cta_cte }}">{{ ucwords($infoCuenta->cta_cte) }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Fecha</th>
                                            <th>Fecha Cartola</th>
                                            <th>&nbsp;</th>
                                        </tr>
                                        <tr>
                                            <td><input type="date" wire:model.live="fechaFiltro" class="form-control @if(!empty($fechaFiltro)) border border-secondary @endif" placeholder="Fecha"></td>
                                            <td><input type="date" wire:model.live="fechaCartolaFiltro" class="form-control @if(!empty($fechaCartolaFiltro)) border border-secondary @endif" placeholder="Fecha Cartola"></td>
                                            <td>&nbsp;</td>
                                        </tr>
                                        <tr>
                                            <th>Monto</th>
                                            <th>Nro Depósito</th>
                                            <th>Recaudador</th>
                                        </tr>
                                        <tr>
                                            <td><input type="text" wire:model.live="montoFiltro" class="form-control @if(!empty($montoFiltro)) border border-secondary @endif" placeholder="Monto" size="5"></td>
                                            <td><input type="text" wire:model.live="nroDepositoFiltro" class="form-control @if(!empty($nroDepositoFiltro)) border border-secondary @endif" placeholder="Nro Depósito" size="7"></td>
                                            <td>
                                                <select class="form-select @if(!empty($codigoPersonalFiltro)) border border-secondary @endif" wire:model.live="codigoPersonalFiltro">
                                                    <option value="" selected>Elegir...</option>
                                                        @foreach($codigosPersonales as $codigoPersonal)
                                                            <option value="{{ $codigoPersonal->codigo_personal }}">{{ ucwords($codigoPersonal->codigo_personal) }}</option>
                                                        @endforeach
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Sucursal</th>
                                            <th>Estado</th>
                                            <th>Coincidencias</th>
                                        </tr>
                                        <tr>
                                            <td>
                                                <select class="form-select @if(!empty($sucursalFiltro)) border border-secondary @endif" wire:model.live="sucursalFiltro">
                                                    <option value="" selected>Elegir...</option>
                                                        @foreach($sucursales as $sucursal)
                                                            <option value="{{ $sucursal->sucursal }}">{{ ucwords($sucursal->sucursal) }}</option>
                                                        @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <select class="form-select @if(!empty($estadoFiltro)) border border-secondary @endif" wire:model.live="estadoFiltro">
                                                <option value="" selected>Elegir...</option>
                                                    @foreach($infoEstados as $infoEstado)
                                                    <option value="{{ $infoEstado->id }}">{{ ucwords($infoEstado->titulo) }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <select class="form-select @if(!empty($creditosFiltro)) border border-secondary @endif" wire:model.live="creditosFiltro">
                                                <option value="" selected>Elegir...</option>
                                                    @foreach($cantidadCreditos as $cantidadCredito)
                                                    <option value="{{ $cantidadCredito->creditos }}">{{ ucwords($cantidadCredito->creditos) }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="modal-footer d-flex justify-content-between">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                <button type="button" class="btn btn-primary" wire:click="borrarFiltros" wire:loading.class="opacity-50" wire:loading.attr="disabled">Borrar Filtros</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    
        <div wire:ignore.self class="modal fade" id="aclararModal" tabindex="-1" aria-labelledby="aclararModalLabel" aria-hidden="true" role="dialog">
            <!-- Scrollable modal -->
            <div class="modal-dialog modal-fullscreen" role="document" style="width: 100%;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title" id="aclararModalLabel">
                            Aclaración Individual
                        </h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <h6>Rendición:</h6>
                        <div class="table-responsive">
                            <table class="table table-bordered text-nowrap" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Nro Deposito</th>
                                        <th>Cta. Cte.</th>
                                        <th>Fecha</th>
                                        <th>Monto</th>
                                        <th>Tipo Depósito</th>
                                        <th>Observación</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(!empty($rendicionConciliacion))
                                        <tr>
                                            <td>{{$rendicionConciliacion->nro_deposito}}</td>
                                            <td>{{$rendicionConciliacion->cta_cte}}</td>
                                            <td>{{$rendicionConciliacion->fecha}}</td>
                                            <td>{{$rendicionConciliacion->monto}}</td>
                                            <td>{{$rendicionConciliacion->tipo_deposito}}</td>
                                            <td>{{$rendicionConciliacion->observacion}}</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                        <div class="row text-left text-bold text-success pt-2 m-4 border">
                            <h6>Créditos (Cartolas Bancaria)<h6>
                            <div class="row mx-1">
                                <div class="col-7">
                                    <div class="table-responsive">
                                        <table class="table table-bordered text-nowrap" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>Documento</th>
                                                    <th>Fecha Cartola</th>
                                                    <th>Monto</th>
                                                    <th>Glosa</th>
                                                    <th>Sucursal</th>
                                                    <th>Conciliar</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if(!empty($creditosElegidos))
                                                    @foreach($creditosElegidos as $creditosElegido)
                                                        <tr>
                                                            <td>{{$creditosElegido->documento}}</td>
                                                            <td>{{$creditosElegido->fecha}}</td>
                                                            <td>{{number_format($creditosElegido->monto, 0, ',', '.')}}</td>
                                                            <td>{{$creditosElegido->descripcion_movimiento}}</td>
                                                            <td>{{ucwords($creditosElegido->sucursal)}}</td>
                                                            <td>
                                                                @if($creditosElegido->estado_id == 4)
                                                                    <button type="button" class="btn btn-success p-2" wire:click="conciliarIndividual({{$creditosElegido->id}}, {{$rendicionConciliacion->id}}, '{{$rendicionConciliacion->fecha_carga}}')" wire:loading.class="opacity-50" wire:loading.attr="disabled">Ejecutar</button>
                                                                @else
                                                                    {{ucwords($creditosElegido->estado->titulo)}}
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-5">
                                    <p>
                                        @if(!empty($imagenModificar))
                                            <img src="{{asset('archivos/rendiciones/'.$fechaRendicionModificar.'/'.$sucursalModificar.'/'.$codigoPersonalModificar.'/'.$imagenModificar)}}" width="100%">
                                        @else
                                            No existe imagen
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    
        <div wire:ignore.self class="modal fade" id="detalleModal" tabindex="-1" aria-labelledby="detalleModalLabel" aria-hidden="true" role="dialog">
            <div class="modal-dialog modal-fullscreen" role="document" style="width: 100%;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title" id="detalleModalLabel">
                            Detalle Rendición
                        </h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <h6>Rendición:</h6>
                        <div class="table-responsive">
                            <table class="table table-bordered text-nowrap" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Nro Depósito</th>
                                        <th>Cta. Cte.</th>
                                        <th>Fecha</th>
                                        <th>Fecha Cartola</th>
                                        <th>Monto</th>
                                        <th>Observación</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(!empty($rendicionConciliacion))
                                        <tr>
                                            <td>{{$rendicionConciliacion->nro_deposito}}</td>
                                            <td>{{$rendicionConciliacion->cta_cte}}</td>
                                            <td>{{$rendicionConciliacion->fecha}}</td>
                                            <td>{{$rendicionConciliacion->fecha_cartola}}</td>
                                            <td>{{number_format($rendicionConciliacion->monto, 0, ',', '.')}}</td>
                                            <td>{{$rendicionConciliacion->observacion}}</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                        <p>&nbsp;</p>
                        <div class="table-responsive">
                            <table class="table table-bordered text-nowrap" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Tipo Depósito</th>
                                        <th>Proceso Carga</th>
                                        <th>Sucursal</th>
                                        <th>Código Entrega</th>
                                        <th>Código Recaudador</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(!empty($rendicionConciliacion))
                                        <tr>
                                            <td>{{$rendicionConciliacion->tipo_deposito}}</td>
                                            <td>{{$rendicionConciliacion->proceso_carga}}</td>
                                            <td>{{$rendicionConciliacion->sucursal}}</td>
                                            <td>{{$rendicionConciliacion->codigo_entrega}}</td>
                                            <td>{{$rendicionConciliacion->codigo_recaudador}}</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                        <p>&nbsp;</p>
                        <div class="table-responsive">
                            <table class="table table-bordered text-nowrap" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Id Cliente</th>
                                        <th>Id Crédito</th>
                                        <th>Fecha Carga</th>
                                        <th>Estado</th>
                                        <th>Usuario</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(!empty($rendicionConciliacion))
                                        <tr>
                                            <td>{{$rendicionConciliacion->id_cliente}}</td>
                                            <td>{{$rendicionConciliacion->credito_id}}</td>
                                            <td>{{$rendicionConciliacion->fecha_carga}}</td>
                                            <td>{{ucwords($rendicionConciliacion->titulo)}}</td>
                                            <td>{{ucwords($rendicionConciliacion->user->name)}}</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                        <p>&nbsp;</p>
                        <div class="table-responsive">
                            <table class="table table-bordered text-nowrap" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Respuesta 1</th>
                                        <th>Respuesta 2</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(!empty($rendicionConciliacion))
                                        <tr>
                                            <td>{{$rendicionConciliacion->respuesta_1}}</td>
                                            <td>{{$rendicionConciliacion->respuesta_2}}</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                        <p>&nbsp;</p>
                        <div class="table-responsive">
                            <table class="table table-bordered text-nowrap" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Comentarios</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(!empty($rendicionConciliacion))
                                        <tr>
                                            <td>{{$rendicionConciliacion->comentario}}</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                        <div class="modal-footer d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    
        <div wire:ignore.self class="modal fade" id="formModificarModal" tabindex="-1" aria-labelledby="formModificarModalLabel" aria-hidden="true" role="dialog">
            <div class="modal-dialog modal-fullscreen" role="document" style="width: 100%;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title" id="formModificarModalLabel">
                            Modificar Rendición ID: {{$idRendicion}}
                        </h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form wire:submit="procesoModificar">
                            <div class="row">
                                <div class="col-8">
                                    <div>
                                        <table class="table table-bordered text-nowrap" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>Nro Depósito</th>
                                                    <th>Banco / Cta. Cte.</th>
                                                    <th>Fecha Cartola</th>
                                                    <th>Tipo Depósito</th>
                                                    <th>Monto</th>
                                                    <th>Estado</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if(!empty($rendicionConciliacion))
                                                    <tr>
                                                        <td><input class="form-control" type="text" wire:model="nroDepositoModificar" @if($estado_id != 4) disabled @endif></td>
                                                        <td>
                                                            <select wire:ignore.self class="form-select" wire:model="ctaCteModificar" @if($estado_id != 4) disabled @endif>
                                                                <option value="" selected>Elegir...</option>
                                                                @if(!empty($infoCartolas))
                                                                    @foreach($infoCartolas as $infoCartola)
                                                                        <option value="{{$infoCartola->ctacte}}" @if($infoCartola->ctacte == $ctaCteModificar) selected @endif >{{ucwords($infoCartola->codigo)}} - {{ucwords($infoCartola->ctacte)}}</option>
                                                                    @endforeach
                                                                @endif
                                                            </select>
                                                        </td>
                                                        <td><input class="form-control" type="date" wire:model="fechaModificar" @if($estado_id != 4) disabled @endif></td>
                                                        <td>
                                                            <select class="form-select" wire:model="tipoDepositoModificar" @if($estado_id != 4) disabled @endif>
                                                                <option value="" selected>Elegir...</option>
                                                                <option value="DEPOSITO">DEPÓSITO</option>
                                                                <option value="Transferencia">Transferencia</option>
                                                            </select>
                                                        </td>
                                                        <td><input class="form-control" type="number" wire:model="montoModificar" @if($estado_id != 4) disabled @endif></td>
                                                        <td>
                                                            <select class="form-select" wire:model="estadoModificar" @if($estado_id != 4) disabled @endif>
                                                                <option value="" selected>Elegir...</option>
                                                                    @foreach($infoEstados as $infoEstado)
                                                                        <option value="{{ $infoEstado->id }}">{{ ucwords($infoEstado->titulo) }}</option>
                                                                    @endforeach
                                                            </select>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="1">
                                                            @if($estado_id == 4 || $estado_id == 23)
                                                                @can('rendicion.detalle.modificar.boton.modificar.informacion')
                                                                    <button type="submit" class="btn btn-primary">Modificar</button>
                                                                @endcan                                                                
                                                            @endif
                                                        </td>
                                                        <td colspan="5"><input class="form-control" type="text" placeholder="Ingresar comentario" wire:model="comentarioModificar" @if($estado_id != 4 && $estado_id != 23) disabled @endif></td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="6">Créditos (Cartolas Bancaria)</td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="6">
                                                            <table class="table table-bordered text-nowrap" style="width:100%">
                                                                <thead>
                                                                    <tr>
                                                                        <th><input type="number" class="form-control" wire:model="documentoCreditosOnLine"></th>
                                                                        <th><input type="date" class="form-control" wire:model="fechaCartolaCreditosOnLine"></th>
                                                                        <th><input type="number" class="form-control" wire:model="montoCreditosOnLine"></th>
                                                                        <th><input type="text" class="form-control" wire:model="glosaCreditosOnLine"></th>
                                                                        <th><button type="button" wire:click="filtroOnlineCreditos" class="m-1 btn btn-danger-light" wire:loading.class="opacity-50" wire:target="filtroOnlineCreditos" wire:loading.attr="disabled">Buscar</button></th>
                                                                        <th>&nbsp;</th>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>Documento</th>
                                                                        <th>Fecha Cartola</th>
                                                                        <th>Monto</th>
                                                                        <th>Glosa</th>
                                                                        <th>Sucursal</th>
                                                                        <th>Conciliar</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @if(!empty($creditosElegidos))
                                                                    @foreach($creditosElegidos as $i => $creditosElegido)
                                                                    @php
                                                                        $glosa = str_contains(strtolower($creditosElegido->descripcion_movimiento), $glosaString);
                                                                        $resaltar = ($glosa === true) ? 1 : 0;
                                                                    @endphp
                                                                        <tr>
                                                                            <td>{{$creditosElegido->documento}}</td>
                                                                            <td>{{$creditosElegido->fecha}}</td>
                                                                            <td>{{number_format($creditosElegido->monto, 0, ',', '.')}}</td>
                                                                            <td>{{$creditosElegido->descripcion_movimiento}}</td>
                                                                            <td>{{ucwords($creditosElegido->sucursal)}}</td>
                                                                            <td>
                                                                                @if(empty($caja))
                                                                                    <spam class="text text-danger p-2">Abrir Caja</spam>
                                                                                @elseif($creditosElegido->estado_id == 4 && !empty($caja))
                                                                                    <button type="button" class="btn btn-success p-2" wire:click="conciliarIndividual({{$creditosElegido->id}}, {{$rendicionConciliacion->id}}, '{{$rendicionConciliacion->fecha_carga}}')" wire:loading.class="opacity-50" wire:loading.attr="disabled">Ejecutar</button>
                                                                                    @if($glosa === true)
                                                                                        <spam class="text text-danger fs-5"><i class="ri-check-double-line"></i></spam>
                                                                                    @endif
                                                                                @else
                                                                                    {{ucwords($creditosElegido->estado->titulo)}}
                                                                                @endif
                                                                            </td>
                                                                        </tr>
                                                                    @endforeach
                                                                    @endif
                                                                </tbody>
                                                            </table>
                                                        </td>
                                                    </tr>
                                                    @if($estado_id == 4)
                                                    <tr>
                                                        <td colspan="6">
                                                            <input type="checkbox" name="dividir" id="dividir" wire:model.live="habilitaDividir" checked="{{$habilitaDividir}}"> Dividir Rendición
                                                        </td>
                                                    </tr>
                                                        @if($habilitaDividir == true)
                                                            <tr>
                                                                <td colspan="6" id="filaDividir" style="visibility:{{$mostrarDividir}}">
                                                                    <table class="table table-bordered text-nowrap" style="width:100%">
                                                                        <thead>
                                                                            <tr>
                                                                                <th>Monto</th>
                                                                                <th>Fecha</th>
                                                                                <th>Nro Depósito</th>
                                                                                <th>Banco / Cta. Cte.</th>
                                                                                <th>Tipo Depósito</th>
                                                                                <th>Estado</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            @for($i = 1 ; $i <= 5 ; $i++)
                                                                            <tr>
                                                                                <td><input type="number" class="form-control" wire:model="montoDividir{{$i}}"></td>
                                                                                <td><input type="date" class="form-control" wire:model="fechaDividir{{$i}}"></td>
                                                                                <td><input type="text" class="form-control" wire:model="nroDepositoDividir{{$i}}"></td>
                                                                                <td>
                                                                                    <select class="form-select" wire:model="cuentaDividir{{$i}}">
                                                                                        <option value="">Elegir...</option>
                                                                                        @foreach($infoCartolas as $infoCartola)
                                                                                            <option value="{{$infoCartola->codigo}}:{{$infoCartola->ctacte}}">{{ucwords($infoCartola->codigo)}} - {{ucwords($infoCartola->ctacte)}}</option>
                                                                                        @endforeach
                                                                                    </select>
                                                                                </td>
                                                                                <td>
                                                                                    <select class="form-select" wire:model="tipoDepositoDividir{{$i}}">
                                                                                        <option value="Transferencia">Transferencia</option>
                                                                                        <option value="DEPOSITO">Depósito</option>
                                                                                    </select>
                                                                                </td>
                                                                                <td>
                                                                                    <select class="form-select" wire:model="estadoDividir{{$i}}">
                                                                                        <option value="4" selected>Pendiente</option>
                                                                                    </select>
                                                                                </td>
                                                                            </tr>
                                                                            @endfor
                                                                        </tbody>
                                                                    </table>
                                                                </td>
                                                            </tr>
                                                        @endif
                                                    @endif
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-4">
                                    
                                    <p class='zoom' id='ex1'>
                                        @if(!empty($imagenModificar))
                                            <button type="button" class="btn btn-danger m-2" wire:click="descargarImagen({{$idRendicion}})" wire:loading.class="opacity-50" wire:loading.attr="disabled">Descargar Documento</button>
                                            @php
                                                $PDF = strpos($imagenModificar, "PDF");
                                                $PNG = strpos($imagenModificar, "PNG");
                                                $JPG = strpos($imagenModificar, "JPG");
                                            @endphp
                                            @if(!empty($JPG))
    
                                                <object 
                                                type="image/jpg" 
                                                data="{{$urlImagen}}"
                                                width="100%"
                                                >
                                                </object>
                                            @elseif(!empty($PNG))
    
                                                <object 
                                                type="image/png" 
                                                data="{{$urlImagen}}"
                                                width="100%"
                                                >
                                                </object>

                                            @elseif(!empty($PDF))
    
                                                <object 
                                                    type="application/pdf" 
                                                    data="{{$urlImagen}}"
                                                    width="100%"
                                                    >
                                                </object>
                                                
                                            @endif
                                        @else
                                            No existe imagen
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </form>
                    </div>
                    <p>Generado por {{$sql}}</p>
                </div>
            </div>
        </div>
    @push('js')
    <script>
    function fn_dividirRendicion()
    {
        var estado = $("#filaDividir").css("visibility");
    
        if(estado == 'hidden'){
            $("#filaDividir").css("visibility", "visible");
        }else{
            $("#filaDividir").css("visibility", "hidden");
        }
    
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
    
    Livewire.on('eventoReversaComprobante', function(msg){
        Swal.fire({
            title: msg.titulo,
            //showDenyButton: true,
            showCancelButton: true,
            confirmButtonText: 'Confirmar',
            //denyButtonText: `Don't save`,
        }).then((result) => {
            if (result.isConfirmed){

                @this.reversarComprobante(true, msg.id);
                
                Swal.fire({
                    title: "Espere mientras se realiza la reversa.",
                    timer: 10000,
                    timerProgressBar: true,
                didOpen: ()=>{
                    Swal.showLoading();
                },
                }).then((result) => {

                });
            }else{
                //$('#formModalDetalle').modal('show');
            }
        })
    });
    
    Livewire.on('eventoEliminaRendicion', function(msg){
        Swal.fire({
            title: msg.titulo,
            //showDenyButton: true,
            showCancelButton: true,
            confirmButtonText: 'Confirmar',
            //denyButtonText: `Don't save`,
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: "Espere mientras se realiza la eliminación.",
                    timer: 10000,
                    timerProgressBar: true,
                didOpen: ()=>{
                    Swal.showLoading();
                },
                }).then((result) => {

                });
                @this.eliminarRendicion(true, msg.id);
            }else{
                //$('#formModalDetalle').modal('show');
            }
        })
    });
    </script>
    @endpush
</div>    