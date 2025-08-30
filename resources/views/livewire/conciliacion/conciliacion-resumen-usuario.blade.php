<div>
    <!-- Start:: row-4 -->
    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-body">
                    <div class="row">
                        <div class="row ">
                            <div class="col-xl-4">
                                <h6><strong>{{ucwords(Auth::user()->name)}} {{ucwords(Auth::user()->lastname)}}</strong>, esta es tu actividad al día de hoy.</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-6">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">
                        Avance Finalizados: {{$mesActual}}
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="row ">
                            <div class="progress progress-lg mb-2 custom-progress-3 progress-animate" role="progressbar" aria-valuenow="{{$datosMesActual['porcentaje']}}" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar bg-primary" style="width: {{$datosMesActual['porcentaje']}}%">
                                    <div class="progress-bar-value primary"> {{$datosMesActual['porcentaje']}}%</div>
                                </div>
                            </div>
                        </div>
                        <div class="row flex text-center">
                            <div><h6><span class="badge bg-primary">{{number_format($datosMesActual['finalizado'], 0, ',', '.')}} de {{number_format($datosMesActual['total'], 0, ',', '.')}}</span></h6></div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="row ">
                            <div class="progress progress-lg mb-2 custom-progress-3 progress-animate" role="progressbar" aria-valuenow="{{$datosMesActualMonto['porcentaje']}}" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar bg-primary" style="width: {{$datosMesActualMonto['porcentaje']}}%">
                                    <div class="progress-bar-value primary"> {{$datosMesActualMonto['porcentaje']}}%</div>
                                </div>
                            </div>
                        </div>
                        <div class="row flex text-center">
                            <div><h6><span class="badge bg-primary">${{number_format($datosMesActualMonto['finalizado'], 0, ',', '.')}} de ${{number_format($datosMesActualMonto['total'], 0, ',', '.')}}</span></h6></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">
                        Avance Finalizados: {{$mesAnterior}}
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="row ">
                            <div class="progress progress-lg mb-2 custom-progress-3 progress-animate" role="progressbar" aria-valuenow="{{$datosMesAnterior['porcentaje']}}" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar bg-secondary" style="width: {{$datosMesAnterior['porcentaje']}}%">
                                    <div class="progress-bar-value secondary"> {{$datosMesAnterior['porcentaje']}}%</div>
                                </div>
                            </div>
                        </div>
                        <div class="row flex text-center">
                            <div><h6><span class="badge bg-secondary">{{number_format($datosMesAnterior['finalizado'], 0, ',', '.')}} de {{number_format($datosMesAnterior['total'], 0, ',', '.')}}</span></h6></div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="row ">
                            <div class="progress progress-lg mb-2 custom-progress-3 progress-animate" role="progressbar" aria-valuenow="{{$datosMesAnteriorMonto['porcentaje']}}" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar bg-secondary" style="width: {{$datosMesAnteriorMonto['porcentaje']}}%">
                                    <div class="progress-bar-value secondary"> {{$datosMesAnteriorMonto['porcentaje']}}%</div>
                                </div>
                            </div>
                        </div>
                        <div class="row flex text-center">
                            <div><h6><span class="badge bg-secondary">${{number_format($datosMesAnteriorMonto['finalizado'], 0, ',', '.')}} de ${{number_format($datosMesAnteriorMonto['total'], 0, ',', '.')}}</span></h6></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-6">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">
                        Avance Gestionados: {{$mesActual}}
                    </div>
                </div>
                <div class="card-body">
                    <div class="row ">
                        <div class="progress progress-lg mb-2 custom-progress-3 progress-animate" role="progressbar" aria-valuenow="{{$datosMesActual2['porcentaje']}}" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar bg-success" style="width: {{$datosMesActual2['porcentaje']}}%">
                                <div class="progress-bar-value success"> {{$datosMesActual2['porcentaje']}}%</div>
                            </div>
                        </div>
                    </div>
                    <div class="row flex text-center">
                        <div><h6><span class="badge bg-success">{{number_format($datosMesActual2['finalizado'], 0, ',', '.')}} de {{number_format($datosMesActual2['total'], 0, ',', '.')}}</span></h6></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">
                        Avance Gestionados: {{$mesAnterior}}
                    </div>
                </div>
                <div class="card-body">
                    <div class="row ">
                        <div class="progress progress-lg mb-2 custom-progress-3 progress-animate" role="progressbar" aria-valuenow="{{$datosMesAnterior2['porcentaje']}}" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar bg-warning" style="width: {{$datosMesAnterior2['porcentaje']}}%">
                                <div class="progress-bar-value warning"> {{$datosMesAnterior2['porcentaje']}}%</div>
                            </div>
                        </div>
                    </div>
                    <div class="row flex text-center">
                        <div><h6><span class="badge bg-warning">{{number_format($datosMesAnterior2['finalizado'], 0, ',', '.')}} de {{number_format($datosMesAnterior2['total'], 0, ',', '.')}}</span></h6></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-4">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">
                        Avance Colaboradores: {{$mesActual}}
                    </div>
                </div>
                <div class="card-body">
                    <div class="row ">
                        @foreach($creditosUsuarios as $creditoUsuario)
                        @php
                        $cantidad = $creditoUsuario->cantidad;
                        $finalizados = $creditoUsuario->finalizados;
                        $porcentaje = round(($finalizados / $cantidad)*100, 0);
                        //$porcentaje =50;
                        @endphp
                        <strong>{{ ucwords($creditoUsuario->name) }} {{ ucwords($creditoUsuario->lastname) }}</strong>
                        <div class="progress progress-xl mb-3 progress-animate custom-progress-4" role="progressbar" aria-valuenow="{{$porcentaje}}" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar bg-primary" style="width: {{$porcentaje}}%"></div>
                            <div class="progress-bar-label">{{$porcentaje}}%</div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">
                        Resumen Período: {{$mesActual}}
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="tableConciliaciones1" class="table text-nowrap table-bordered" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Período</th>
                                    <th>Estado</th>
                                    <th>Nombre</th>
                                    <th>Cantidad</th>
                                    <th>Monto</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($creditosActual as $credito)
                                    <tr scope="row">
                                        <td>{{ $credito->periodo }}</td>
                                        <td><span class="badge bg-outline-{{$credito->color}}">{{ ucwords($credito->titulo) }}</span></td>
                                        <td>{{ ucwords($credito->name) }}</td>
                                        <td>{{ number_format($credito->cantidad, 0, ',', '.') }}</td>
                                        <td>{{ number_format($credito->total, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">
                        Resumen Período: {{$mesAnterior}}
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="tableConciliaciones1" class="table text-nowrap table-bordered" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Período</th>
                                    <th>Estado</th>
                                    <th>Nombre</th>
                                    <th>Cantidad</th>
                                    <th>Monto</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($creditosAnterior as $credito)
                                    <tr scope="row">
                                        <td>{{ $credito->periodo }}</td>
                                        <td><span class="badge bg-outline-{{$credito->color}}">{{ ucwords($credito->titulo) }}</span></td>
                                        <td>{{ ucwords($credito->name) }}</td>
                                        <td>{{ number_format($credito->cantidad, 0, ',', '.') }}</td>
                                        <td>{{ number_format($credito->total, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End:: row-4 -->
</div>
