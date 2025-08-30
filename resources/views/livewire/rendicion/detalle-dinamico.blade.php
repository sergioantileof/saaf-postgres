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
                            <th>Total</th>
                            <th>Cantidad</th>
                            <th>Total Pendiente</th>
                            <th>Cantidad Pendiente</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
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
                        <a href="{{route('rendiciones.listado')}}" class="m-1 btn btn-secondary-light btn-wave" title="Ver Listado de Rendiciones">Listado Rendiciones</a>
                        <button wire:click="abrirFormFiltros" class="m-1 btn btn-primary-light btn-wave" wire:loading.class="opacity-50" wire:loading.attr="disabled">Filtros</button>
                        @can('rendicion.detalle.exportar.excel.final')
                            <button wire:click="exportarExcelFinal" class="m-1 btn btn-success-light btn-wave" wire:loading.class="opacity-50" wire:loading.attr="disabled"><i class="ri-file-excel-2-line"></i> Descargar Reporte</button>
                        @else
                            <button onclick="alerta('No tienes permiso para ejecutar este proceso')" class="m-1 btn btn-success-light btn-wave">Descargar Reporte</button>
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
                            @foreach($columnas as $columna)
                            @php
                                $Titulo = $columna->titulo;
                            @endphp
                            <td>
                                {{$Titulo}}
                            </td>
                            @endforeach
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rendiciones as $rendicion)
                            <tr scope="row">
                                @foreach($columnas as $columna)
                                @php
                                    $Nombre = $columna->nombre;
                                @endphp
                                <td>
                                    {{$rendicion->$Nombre}}
                                </td>
                                @endforeach
                                <td>
                                    <button type="button" class="btn btn-secondary-light m-1" wire:click="verDetalle({{$rendicion->id}})" title="Ver Detalle Rendición" wire:loading.class="opacity-50" wire:loading.attr="disabled"><i class="ri-eye-line"></i></button>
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
    
        <div wire:ignore.self class="modal fade" id="detalleModal" tabindex="-1" aria-labelledby="detalleModalLabel" aria-hidden="true" role="dialog">
            <div class="modal-dialog modal-fullscreen" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title" id="detalleModalLabel">
                            Detalles
                        </h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        @empty(!$rendicionConciliacion)
                            <div class="table-responsive">
                                 <h6>Detalle Rendición</h6>
                                <div class="row p-2">
                                    @foreach($columnasDetalles as $columnaDetalle)
                                    @php
                                        $NombreDetalle = $columnaDetalle->nombre;
                                        $TituloDetalle = $columnaDetalle->titulo;
                                    @endphp
                                    <div class="col-2 m-3">
                                        <label for="{{$NombreDetalle}}" class="form-label">{{$TituloDetalle}}</label>
                                        <input type="text" class="form-control" name="{{$NombreDetalle}}" value="{{$rendicionConciliacion->$NombreDetalle}}" disabled>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        @endempty
                        @empty(!$detalleTransacciones)
                            <div class="table-responsive">
                                <h6>Detalle Transacciones <span style="font-size: 1rem">(Muestra las últimas 20 transacciones)</span></h6>
                                <table class="table text-nowrap table-bordered" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>Id</th>
                                            <th>Documento</th>
                                            <th>Tipo Documento</th>
                                            <th>Razón Social Comercio</th>
                                            <th>Póliza</th>
                                            <th>Fecha Transacción</th>
                                            <th>Numero Referencia ARN</th>
                                            <th>ID Transacción</th>
                                            <th>Período</th>
                                            <th>Total</th>
                                            <th>Estado</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($detalleTransacciones as $detalleTransaccion)
                                            <tr scope="row">
                                                <td>{{$detalleTransaccion->id}}</td>
                                                <td>{{$detalleTransaccion->identificador}}</td>
                                                <td>{{$detalleTransaccion->observacion}}</td>
                                                <td>{{$detalleTransaccion->razon_social}}</td>
                                                <td>{{$detalleTransaccion->poliza}}</td>
                                                <td>{{$detalleTransaccion->fecha_cargo}}</td>
                                                <td>{{$detalleTransaccion->disponible_8}}</td>
                                                <td>{{$detalleTransaccion->disponible_1}}</td>
                                                <td>{{$detalleTransaccion->periodo}}</td>
                                                <td>{{$detalleTransaccion->total}}</td>
                                                <td>{{ucwords($detalleTransaccion->estado_titulo)}}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endempty
                        <div class="modal-footer d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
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
                                            <th>Monto</th>
                                            <th>Estado</th>
                                        </tr>
                                        <tr>
                                            <td><input type="text" wire:model.live="montoFiltro" class="form-control @if(!empty($montoFiltro)) border border-secondary @endif" placeholder="Monto" size="5"></td>
                                            <td>
                                                <select class="form-select @if(!empty($estadoFiltro)) border border-secondary @endif" wire:model.live="estadoFiltro">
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
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                <button type="button" class="btn btn-primary" wire:click="borrarFiltros" wire:loading.class="opacity-50" wire:loading.attr="disabled">Borrar Filtros</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
@push('js')
    <script>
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