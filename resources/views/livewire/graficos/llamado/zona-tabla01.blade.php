<div class="row">
    <div class="col-xl-6">
        <div class="card custom-card">
            <div class="card-header">
                <div class="card-title">Tabla Distribución Estados de Casos</div>
            </div>
            <div class="card-body">
                <table class="table text-nowrap table-bordered" style="width:100%">
                    <thead>
                        <tr class="bg-light">
                            <th>Estado</th>
                            <th>Cantidad</th>
                            <th>Detalle</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($matrizEstadosMotivos as $estado => $motivos)
                            <tr style="font-weight: 900;">
                                <td>{{ucwords($estado)}}</td>
                                <td>{{array_sum(array_column($motivos, 'cantidad'))}}</td>
                                <td>
                                    <button type="button" id="btn-{{ucwords($estado)}}" class="btn btn-primary-light" onclick="mostrarContenido('{{ucwords($estado)}}', 'Mostrar', 'Ocultar')">
                                        Mostrar
                                    </button>
                                </td>
                            </tr>
                            <tr class="d-none p-3" id="{{ucwords($estado)}}">
                                <td colspan="3">
                                    <table class="table table-bordered w-100">
                                        <thead>
                                            <tr class="bg-light">
                                                <th>Motivo</th>
                                                <th>Cantidad</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($motivos as $motivo)
                                                <tr>
                                                    <td>{{ucwords($motivo["motivos"])}}</td>
                                                    <td>{{$motivo["cantidad"]}}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-6">
        <div class="card custom-card">
            <div class="card-header">
                <div class="card-title">Tabla Gestiones</div>
            </div>
            <div class="card-body">
                <table class="table text-nowrap table-bordered" style="width:100%">
                    <thead>
                        <tr class="bg-light">
                            <th>Estado</th>
                            <th>Cantidad</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bitacoraAccionesClasificacion as $bitacoraAccion)
                            <tr scope="row">
                                <td>{{ucwords($bitacoraAccion->estado)}}</td>
                                <td>{{$bitacoraAccion->cantidad}}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card custom-card">
            <div class="card-header">
                <div class="card-title">Tabla Llamados Por Número</div>
            </div>
            <div class="card-body">
                <table class="table text-nowrap table-bordered" style="width:100%">
                    <thead>
                        <tr class="bg-light">
                            <th>Total Llamados</th>
                            <th>Cantidad Números</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cantidadLLamadas as $cantidadLLamada)
                            <tr scope="row">
                                <td>{{ucwords($cantidadLLamada->total_llamados)}}</td>
                                <td>{{$cantidadLLamada->cantidad_numeros}}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
