<div>
    <div class="row">
        
        <div class="row">
            <div class="col-sm-3 col-md-3 col-xl-3 m-2">
                <label for="lastname" class="form-label">Período</label>
                <input type="date" class="form-control" wire:model.live="periodo">
            </div>
            <div class="col-sm-3 col-md-3 col-xl-3 m-2">
                <label for="lastname" class="form-label">Fecha Conciliación</label>
                <input type="date" class="form-control" wire:model.live="fechaCierre">
            </div>
            <div class="col-sm-3 col-md-3 col-xl-3 m-2">
                <button type="button" class="btn btn-primary-light mt-4" wire:click="formProduccion" wire:loading.class="opacity-50" wire:loading.attr="disabled">Producción</button>
            </div>
        </div>

        <div class="row">
            <div class="col-12 m-3">
                <p>
                    <h6>
                        Rendiciones cargadas en la plataforma para todos los usuarios
                    </h6>
                </p>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table text-nowrap table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>Estado</th>
                        <th>Usuario</th>
                        <th>Rendición</th>
                        <th>Fecha Carga</th>
                        <th>Fecha Cierre</th>
                        <th>Total</th>
                        <th>Cantidad</th>
                        <th>Pendientes</th>
                        <th>Gestionados</th>
                        <th>Duplicados</th>
                        <th>Promedio SLA</th>
                        <th>&nbsp;</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($codigosEntregas as $codigoEntrega)
                    @php
                        $bg = 'warning';
                        $tx = 'dark';
                        $estado = 'en proceso';
                        $w = $codigoEntrega->gestionados + $codigoEntrega->duplicados;
                        if($codigoEntrega->pendientes == $codigoEntrega->total){
                            $tx = 'white';
                            $bg = 'danger';
                            $estado = 'no iniciado';
                        }elseif($codigoEntrega->pendientes == 0){
                            $tx = 'white';
                            $bg = 'success';
                            $estado = 'finalizado';                
                        }
                    @endphp
                    <tr scope="row">
                        <td class="bg-{{$bg}} text-{{$tx}}">{{ucwords($estado)}}</td>
                        <td>{{ucwords($codigoEntrega->usuario)}}</td>    
                        <td>{{ucwords($codigoEntrega->archivo)}}</td>
                        <td>{{$codigoEntrega->fechacarga}}</td>
                        <td>{{$codigoEntrega->fechacierre}}</td>
                        <td class="text-center">{{number_format($codigoEntrega->total, 0, ',', '.')}}</td>
                        <td class="text-center">{{number_format($codigoEntrega->cantidad, 0, ',', '.')}}</td>
                        <td class="text-center">{{number_format($codigoEntrega->pendientes, 0, ',', '.')}}</td>
                        <td class="text-center">{{number_format($codigoEntrega->gestionados, 0, ',', '.')}}</td>
                        <td class="text-center">{{number_format($codigoEntrega->duplicados, 0, ',', '.')}}</td>
                        <td class="text-center">{{$codigoEntrega->promedio}}</td>
                        <td class="text-center">
                            <button type="button" class="btn btn-primary" wire:click="verDashboard({{$codigoEntrega->id}})"><i class="ri-dashboard-line"></i></button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>


    <div wire:ignore.self class="modal fade" id="formDashboardModal" tabindex="-1" aria-labelledby="formDashboardModalLabel" aria-hidden="true" role="dialog">
        <div class="modal-dialog modal-fullscreen" role="document" style="width: 100%;">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formDashboardModalLabel">
                        Encabezado Rendición ID: {{$idEncabRend}}
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-3 border m-2">
                            <p class="py-3">Gestionados por Hora</p>
                            <table class="table text-nowrap table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Fecha Hora</th>
                                        <th>Cantidad</th>
                                    </tr>
                                </thead>
                                @if(!empty($dashboardFechasHoras))
                                    <tbody>
                                        @foreach($dashboardFechasHoras as $dashboardFechaHora)
                                            <tr scope="row">
                                                <td>{{$dashboardFechaHora->fechahora}}</td>
                                                <td>{{$dashboardFechaHora->cantidad}}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                @endif
                            </table>                            
                        </div>
                        <div class="col-3 border m-2">
                            <p class="py-3">SLA Promedio</p>
                            <table class="table text-nowrap table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Fecha Hora</th>
                                        <th>Cantidad</th>
                                        <th>Promedio Sla</th>
                                    </tr>
                                </thead>
                                @if(!empty($dashboardSLAPromedios))
                                    <tbody>
                                        @foreach($dashboardSLAPromedios as $dashboardSLAPromedio)
                                            <tr scope="row">
                                                <td>{{$dashboardSLAPromedio->fechahora}}</td>
                                                <td>{{$dashboardSLAPromedio->cantidad}}</td>
                                                <td>{{$dashboardSLAPromedio->promediosla}}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                @endif
                            </table>    
                        </div>
                        <div class="col-3 border m-2">
                            <p class="py-3">Distribución Estados</p>
                            <table class="table text-nowrap table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Estado</th>
                                        <th>Cantidad</th>
                                    </tr>
                                </thead>
                                @if(!empty($dashboardDistribucionEstados))
                                    <tbody>
                                        @foreach($dashboardDistribucionEstados as $dashboardDistribucionEstado)
                                            <tr scope="row">
                                                <td>{{ucwords($dashboardDistribucionEstado->titulo)}}</td>
                                                <td>{{$dashboardDistribucionEstado->cantidad}}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                @endif
                            </table>    
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="formProduccionModal" tabindex="-1" aria-labelledby="formProduccionModalLabel" aria-hidden="true" role="dialog">
        <div class="modal-dialog modal-fullscreen" role="document" style="width: 100%;">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formProduccionModalLabel">
                        Producción
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-5 border m-2">
                            <p class="py-3">Producción</p>
                            <table class="table text-nowrap table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Usuario</th>
                                        <th>Fecha</th>
                                        <th>Hora</th>
                                        <th>Cantidad</th>
                                        <th>SLA</th>
                                    </tr>
                                </thead>
                                @if(!empty($dashboardFechasHorasTodos))
                                    <tbody>
                                        @foreach($dashboardFechasHorasTodos as $dashboardFechaHoraTodo)
                                            <tr scope="row">
                                                <td>{{ucwords($dashboardFechaHoraTodo->usuario)}}</td>
                                                <td>{{$dashboardFechaHoraTodo->fecha}}</td>
                                                <td>{{$dashboardFechaHoraTodo->hora}}</td>
                                                <td>{{$dashboardFechaHoraTodo->cantidad}}</td>
                                                <td>{{$dashboardFechaHoraTodo->promediosla}}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                @endif
                            </table>                            
                        </div>
                        <div class="col-4 border m-2">
                            <p class="py-3">Distribución Estados</p>
                            <table class="table text-nowrap table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Estado</th>
                                        <th>Cantidad</th>
                                    </tr>
                                </thead>
                                @if(!empty($dashboardDistribucionEstadosTodos))
                                    <tbody>
                                        @foreach($dashboardDistribucionEstadosTodos as $dashboardDistribucionEstadoTodo)
                                            <tr scope="row">
                                                <td>{{ucwords($dashboardDistribucionEstadoTodo->titulo)}}</td>
                                                <td>{{$dashboardDistribucionEstadoTodo->cantidad}}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                @endif
                            </table>    
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@push('js')
    <script>
        Livewire.on('alerta', function(msj){
            Swal.fire('Mensaje', msj.titulo, 'info')
        });
        Livewire.on('modal', function(msj){
            $('#'+msj.id).modal(msj.estado);
        });
    </script>
@endpush
</div>    