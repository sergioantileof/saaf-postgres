<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="fw-semibold fs-18 mb-0">Bienvenido al sistema de administración.</p>
            <span class="fs-semibold text-muted">Realice un completo seguimiento de las actividad relacionadas a las Campañas de Cobranzas.</span>
        </div>
    </x-slot>
    <div class="row">
        <div class="col-xxl-12 col-xl-12">
            <div class="row text-center">
                <div class="card custom-card overflow-hidden">
                    <div class="row text-center py-4">
                        <div class="col-sm-12 col-md-6 col-lg-4">
                            <span class="badge ounded-pill bg-outline-success" style="font-size: 13px">Nómina: {{ ucwords($nomina->titulo) }}</span>
                        </div>
                        <div class="col-sm-12 col-md-6 col-lg-2">
                            <select name="periodo" class="form-select" onchange="fn_filtrarGrafico({{ $cobro_id }}, this.value)">
                                <option value="">Elegir...</option>
                                @foreach($periodos as $periodo)
                                    <option value="{{$periodo->periodo}}" @if($periodoActual == $periodo->periodo) selected @endif>{{$periodo->periodo}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        @php 
           $corredorF = (isset($corredor)) ? str_replace(" ", "-", $corredor) : 0;

            //Cantidad de Casos
            $class = "text-success";
            $signo = "+";
            $polizasActual = (isset($subnominaUltima->cantidad)) ? $subnominaUltima->cantidad : 0;
            $polizasAnterior = (isset($subnominaAnterior->cantidad)) ? $subnominaAnterior->cantidad : 0;
            $polizasPorcentaje = App\Helpers\NumerosHelpers::porcentaje($polizasActual, $polizasAnterior);
            if($polizasPorcentaje < 0)
            {
                $class = "text-danger";
                $signo = "";
            }

            //Casos Finalizados CANTIDADES
            $class = "text-success";
            $signo = "+";
            $totalActual = (isset($casosFinalizadosMesActual->cantidad)) ? $casosFinalizadosMesActual->cantidad : 0;
            $totalAnterior = (isset($casosFinalizadosMesAnterior->cantidad)) ? $casosFinalizadosMesAnterior->cantidad : 0;
            $totalPorcentaje = App\Helpers\NumerosHelpers::porcentaje($totalActual, $totalAnterior);
            if($totalPorcentaje < 0)
            {
                $class = "text-danger";
                $signo = "";
            }
            
            //Objetivo
            $porcentajeAvanceObjetivo = round(($totalActual/$polizasActual)*100, 1);
         
            //Casos Finalizados MONTOS
            $class = "text-success";
            $signo = "+";
            $totalActual_T = (isset($casosFinalizadosMesActual->total)) ? $casosFinalizadosMesActual->total : 0;
            $totalAnterior_T = (isset($casosFinalizadosMesAnterior->cantidad)) ? $casosFinalizadosMesAnterior->cantidad : 0;
            $totalPorcentaje_T = App\Helpers\NumerosHelpers::porcentaje($totalActual_T, $totalAnterior_T);
            if($totalPorcentaje_T < 0)
            {
                $class = "text-danger";
                $signo = "";
            }
        @endphp
        <div class="col-xxl-12 col-xl-12">
            <div class="row">
                <div class="col-xl-12">
                    <div class="row">
                        <div class="col-xxl-3 col-lg-3 col-md-4">
                            <div class="card custom-card crm-highlight-card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div>
                                            <div class="fw-semibold fs-18 text-fixed-white mb-2">Objetivo</div>
                                            <span class="d-block fs-12 text-fixed-white"><span class="op-7">Has completado un</span> <span class="fw-semibold text-warning">{{$porcentajeAvanceObjetivo}}%</span> <span class="op-7">del objetivo, puedes consultar el detalle.</span>.</span>
                                            <span class="d-block fw-semibold mt-1"><a class="text-fixed-white" href="javascript:void(0);"><u>Ingresar Aquí</u></a></span>
                                        </div>
                                        <div>
                                            <div id="pie-avance-objetivo"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-3 col-lg-3 col-md-4">
                            <div class="card custom-card overflow-hidden">
                                <div class="card-body">
                                    <div class="d-flex align-items-top justify-content-between">
                                        <div>
                                            <span class="avatar avatar-md avatar-rounded bg-secondary">
                                                <i class="ti ti-wallet fs-16"></i>
                                            </span>
                                        </div>
                                        <div class="flex-fill ms-3">
                                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                                <div>
                                                    <p class="text-muted mb-0">Cantidad de Casos</p>
                                                    <h4 class="fw-semibold mt-1">{{ number_format($polizasActual, 0, ',', '.') }}</h4>
                                                </div>
                                                <div id="crm-total-revenue"></div>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between mt-1">
                                                <div>
                                                    @if($nomina->recauda == 1)
                                                        <a class="text-secondary" href="{{ route('deudas.detalle', [$cobro_id, $corredorF]) }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                                    @elseif($nomina->recauda == 0)
                                                        <a class="text-secondary" href="{{ route('deudas.detalle', [$cobro_id, $corredorF]) }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                                    @endif
                                                </div>
                                                <div class="text-end">
                                                    <p class="mb-0 {{$class}} fw-semibold">{{$signo}}{{ $polizasPorcentaje }}%</p>
                                                    <span class="text-muted op-7 fs-11">Mes anterior: {{ number_format($polizasAnterior, 0, ',', '.') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-3 col-lg-3 col-md-4">
                            <div class="card custom-card overflow-hidden">
                                <div class="card-body">
                                    <div class="d-flex align-items-top justify-content-between">
                                        <div>
                                            <span class="avatar avatar-md avatar-rounded bg-warning">
                                                <i class="ti ti-briefcase fs-16"></i>
                                            </span>
                                        </div>
                                        <div class="flex-fill ms-3">
                                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                                <div>
                                                    <p class="text-muted mb-0">Casos Recaudados</p>
                                                    <h4 class="fw-semibold mt-1">${{number_format($totalActual_T, 0, ',', '.')}} <span class="text-muted mb-0">pesos y</span> {{number_format($totalActual, 0, ',', '.')}} <span class="text-muted mb-0">registros</span></h4>
                                                </div>
                                                <div id="crm-total-deals"></div>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between mt-1">
                                                <div>
                                                @if($nomina->recauda == 1)
                                                    <a class="text-warning" href="{{ route('deudas.detalle', [$cobro_id, $corredorF]) }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                                @elseif($nomina->recauda == 0)
                                                    <a class="text-warning" href="{{ route('deudas.detalle', [$cobro_id, $corredorF]) }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                                @endif
                                                </div>
                                                <div class="text-end">
                                                    <p class="mb-0 {{$class}} fw-semibold">{{$signo}}{{ $totalPorcentaje }}%</p>
                                                    <span class="text-muted op-7 fs-11">Mes anterior: {{ number_format($totalAnterior, 0, ',', '.') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-3 col-lg-3 col-md-4">
                            <div class="card custom-card overflow-hidden">
                                <div class="card-body">
                                    <div class="d-flex align-items-top justify-content-between">
                                        <div>
                                            <span class="avatar avatar-md avatar-rounded bg-primary">
                                                <i class="ti ti-briefcase fs-16"></i>
                                            </span>
                                        </div>
                                        @php
                                            $tiempoPromedioAceptado = (isset($tiempoRespuestaAceptado)) ? $tiempoRespuestaAceptado->promedio : NULL;
                                        @endphp
                                        <div class="flex-fill ms-3">
                                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                                <div>
                                                    <p class="text-muted mb-0">Días de Cierre</p>
                                                    <h4 class="fw-semibold mt-1">{{ number_format($tiempoPromedioAceptado, 1, ',', '.') }} días</h4>
                                                </div>
                                                <div id="crm-total-deals"></div>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between mt-1">
                                                <div>
                                                @if($nomina->recauda == 1)
                                                    <a class="text-primary" href="{{ route('deudas.detalle', [$cobro_id, $corredorF]) }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                                @elseif($nomina->recauda == 0)
                                                    <a class="text-primary" href="{{ route('deudas.detalle', [$cobro_id, $corredorF]) }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                                @endif
                                                </div>
                                                <div class="text-end">
                                                    <p class="mb-0 fw-semibold">&nbsp;</p>
                                                    <span class="text-muted op-7 fs-11">Mes anterior: {{number_format($tiempoPromedioAceptado, 1, ',', '.')}} días</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @php
            //Saliente
            $class = "text-success";
            $signo = "+";
            $llamadaOUTActual = (!empty($llamadasOUTVolumenTodoMesActual)) ? $llamadasOUTVolumenTodoMesActual->cantidad : 0;
            $llamadaOUTAnterior = (!empty($llamadasOUTVolumenTodoMesAnterior)) ? $llamadasOUTVolumenTodoMesAnterior->cantidad : 0;
            $llamadaOUTPorcentaje = App\Helpers\NumerosHelpers::porcentaje($llamadaOUTActual, $llamadaOUTAnterior);
            if($llamadaOUTPorcentaje < 0)
            {
                $class = "text-danger";
                $signo = "";
            }
        
            //Salientes Exitosas
            $class = "text-success";
            $signo = "+";
            $llamadaOUTContestadaActual = (!empty($llamadasOUTVolumenContestadaMesActual)) ? $llamadasOUTVolumenContestadaMesActual->cantidad : 0;
            $llamadaOUTContestadaAnterior = (!empty($$llamadasOUTVolumenContestadaMesAnterior)) ? $llamadasOUTVolumenContestadaMesAnterior->cantidad : 0;
            $llamadaOUTContestadaPorcentaje = App\Helpers\NumerosHelpers::porcentaje($totalActual, $totalAnterior);
            if($llamadaOUTContestadaPorcentaje < 0)
            {
                $class = "text-danger";
                $signo = "";
            }

            //Salientes Recibidas
            $class = "text-success";
            $signo = "+";
            $llamadaOUTContestadaMinutosActual = (!empty($llamadasOUTVolumenContestadaMesActual)) ? $llamadasOUTVolumenContestadaMesActual->minutos : 0;
            $llamadaOUTContestadaMinutosAnterior = (!empty($llamadasOUTVolumenContestadaMesAnterior)) ? $llamadasOUTVolumenContestadaMesAnterior->minutos : 0;
            $llamadaOUTContestadaMinutosPorcentaje = App\Helpers\NumerosHelpers::porcentaje($totalActual, $totalAnterior);
            if($llamadaOUTContestadaMinutosPorcentaje < 0)
            {
                $class = "text-danger";
                $signo = "";
            }

            //Salientes Exitosas
            $class = "text-success";
            $signo = "+";
            $llamadaINVolumenActual = (!empty($llamadasINVolumenMesActual)) ? $llamadasINVolumenMesActual->cantidad : 0;
            $llamadaINVolumenAnterior = (!empty($llamadasINVolumenMesAnterior)) ? $llamadasINVolumenMesAnterior->cantidad : 0;
            $llamadaINPorcentaje = App\Helpers\NumerosHelpers::porcentaje($totalActual, $totalAnterior);
            if($llamadaINPorcentaje < 0)
            {
                $class = "text-danger";
                $signo = "";
            }
        @endphp
        <div class="col-xxl-12 col-xl-12">
            <div class="row">
                <div class="col-xl-12">
                    <div class="row">
                        <div class="col-xxl-3 col-lg-3 col-md-4">
                            <div class="card custom-card overflow-hidden">
                                <div class="card-body">
                                    <div class="d-flex align-items-top justify-content-between">
                                        <div>
                                            <span class="avatar avatar-md avatar-rounded bg-secondary">
                                                <i class="ri-customer-service-2-line fs-16"></i>
                                            </span>
                                        </div>
                                        <div class="flex-fill ms-3">
                                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                                <div>
                                                    <p class="text-muted mb-0">Saliente</p>
                                                    <h4 class="fw-semibold mt-1">{{ number_format($llamadaOUTActual, 0, ',', '.') }}</h4>
                                                </div>
                                                <div id="crm-total-revenue"></div>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between mt-1">
                                                <div>
                                                    <a class="text-secondary" href="{{ route('contactabilidad.listado', '&sentido=out&estado=') }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                                </div>
                                                <div class="text-end">
                                                    <p class="mb-0 {{$class}} fw-semibold">{{$signo}}{{ $llamadaOUTPorcentaje }}%</p>
                                                    <span class="text-muted op-7 fs-11">Mes anterior: {{ number_format($llamadaOUTAnterior, 0, ',', '.') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-3 col-lg-3 col-md-4">
                            <div class="card custom-card overflow-hidden">
                                <div class="card-body">
                                    <div class="d-flex align-items-top justify-content-between">
                                        <div>
                                            <span class="avatar avatar-md avatar-rounded bg-warning">
                                                <i class="ri-customer-service-2-line fs-16"></i>
                                            </span>
                                        </div>
                                        <div class="flex-fill ms-3">
                                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                                <div>
                                                    <p class="text-muted mb-0">Salientes Recibidas</p>
                                                    <h4 class="fw-semibold mt-1">{{ number_format($llamadaOUTContestadaActual, 0, ',', '.') }}</h4>
                                                </div>
                                                <div id="crm-total-deals"></div>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between mt-1">
                                                <div>
                                                    <a class="text-warning" href="{{ route('contactabilidad.listado', '&sentido=out&estado=Contestada') }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                                </div>
                                                <div class="text-end">
                                                    <p class="mb-0 {{$class}} fw-semibold">{{$signo}}{{ $llamadaOUTContestadaPorcentaje }}%</p>
                                                    <span class="text-muted op-7 fs-11">Mes anterior: {{ number_format($llamadaOUTContestadaAnterior, 0, ',', '.') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-3 col-lg-3 col-md-4">
                            <div class="card custom-card overflow-hidden">
                                <div class="card-body">
                                    <div class="d-flex align-items-top justify-content-between">
                                        <div>
                                            <span class="avatar avatar-md avatar-rounded bg-secondary">
                                                <i class="ri-timer-line fs-16"></i>
                                            </span>
                                        </div>
                                        @php
                                            $tiempoPromedioRechazado = 0;
                                        @endphp
                                        <div class="flex-fill ms-3">
                                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                                <div>
                                                    <p class="text-muted mb-0">Tiempo Llamadas</p>
                                                    <h4 class="fw-semibold mt-1">{{number_format($llamadaOUTContestadaMinutosActual, 1, ',', '.')}} minutos</h4>
                                                </div>
                                                <div id="crm-total-deals"></div>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between mt-1">
                                                <div>
                                                    <a class="text-secondary" href="{{ route('contactabilidad.listado', '&sentido=out&estado=Contestada') }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                                </div>
                                                <div class="text-end">
                                                    <p class="mb-0 {{$class}} fw-semibold">{{$signo}}{{ $llamadaOUTContestadaMinutosPorcentaje }}%</p>
                                                    <span class="text-muted op-7 fs-11">Mes anterior: {{number_format($llamadaOUTContestadaMinutosAnterior, 1, ',', '.')}} días</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-3 col-lg-3 col-md-4">
                            <div class="card custom-card overflow-hidden">
                                <div class="card-body">
                                    <div class="d-flex align-items-top justify-content-between">
                                        <div>
                                            <span class="avatar avatar-md avatar-rounded bg-primary">
                                                <i class="ri-customer-service-2-line fs-16"></i>
                                            </span>
                                        </div>
                                        <div class="flex-fill ms-3">
                                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                                <div>
                                                    <p class="text-muted mb-0">Entrantes</p>
                                                    <h4 class="fw-semibold mt-1">{{ number_format($llamadaINVolumenActual, 0, ',', '.') }}</h4>
                                                </div>
                                                <div id="crm-total-deals"></div>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between mt-1">
                                                <div>
                                                    <a class="text-primary" href="{{ route('contactabilidad.listado', '&sentido=in&estado=') }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                                </div>
                                                <div class="text-end">
                                                    <p class="mb-0 {{$class}} fw-semibold">{{$signo}}{{ $llamadaINPorcentaje }}%</p>
                                                    <span class="text-muted op-7 fs-11">Mes anterior: {{number_format($llamadaINVolumenAnterior, 0, ',', '.')}}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @php
        $cantidad = $llamadasOUTFechas->count();
        $col = ($cantidad<=15) ? "6" : "12";
    @endphp
    <div class="row">
        <div class="col-xl-{{$col}}">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">Llamadas Saliente por Fecha</div>
                </div>
                <div class="card-body">
                    <div id="llamadas-out-por-fecha"></div>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">Evolución Estados Llamadas</div>
                </div>
                <div class="card-body">
                    <div id="pie-estados-llamadas-out"></div>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">Distribución Estados de Casos</div>
                </div>
                <div class="card-body">
                    <div id="pie-estados-mes-historico"></div>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">Gestiones</div>
                </div>
                <div class="card-body">
                    <div id="pie-bitacora-acciones-clasificacion"></div>
                </div>
            </div>
        </div>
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
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($estadosHistorico as $estado)
                                <tr scope="row">
                                    <td>{{ucwords($estado->estado)}}</td>
                                    <td>{{$estado->cantidad}}</td>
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
        </div>
    </div>
    @push('js')
        <script>
        $(document).ready(function(){
            graficoCirculo({{$porcentajeAvanceObjetivo}}, "#pie-avance-objetivo")
            graficoA(@json($llamadasOUTFechas), "#llamadas-out-por-fecha");
            graficoC(@json($llamadasOUTEstados), "#pie-estados-llamadas-out", "evento");
            graficoC1(@json($estadosHistorico), "#pie-estados-mes-historico", "evento");
            graficoC2(@json($bitacoraAccionesClasificacion), "#pie-bitacora-acciones-clasificacion", "evento");
        });

        function fn_filtrarGrafico(cobro_id, value)
        {
            window.location.href = route('dashboard.campaña.cobranza',[cobro_id]) + "?p="+value;
        }

        function graficoCirculo(datos, idElemento)
        {
            /* Target Incomplete Chart */
            var options = {
                chart: {
                    height: 127,
                    width: 100,
                    type: "radialBar",
                },

                series: [datos],
                colors: ["rgba(255,255,255,0.9)"],
                plotOptions: {
                    radialBar: {
                        hollow: {
                            margin: 0,
                            size: "55%",
                            background: "#fff"
                        },
                        dataLabels: {
                            name: {
                                offsetY: -10,
                                color: "#4b9bfa",
                                fontSize: ".625rem",
                                show: false
                            },
                            value: {
                                offsetY: 5,
                                color: "#4b9bfa",
                                fontSize: ".875rem",
                                show: true,
                                fontWeight: 600
                            }
                        }
                    }
                },
                stroke: {
                    lineCap: "round"
                },
                labels: ["Status"]
            };
            document.querySelector(idElemento).innerHTML = ""
            var chart = new ApexCharts(document.querySelector(idElemento), options);
            chart.render();
            /* Target Incomplete Chart */
        }

        function graficoB(datos, idElemento)
        {
                var data = datos;
                var estado = [];
                var periodo = [];

                var cantidadEP = [];
                var cantidadAC = [];
                var cantidadRE = [];

                for (var i in data) {
                    periodo.push(data[i].periodo);
                    cantidadEP.push(data[i].pendiente);
                    cantidadAC.push(data[i].asignado);
                    cantidadRE.push(data[i].finalizado); 
                }

                /* Asegurados Diarios */
                var options = {
                series: [
                    {
                        name: "Pendiente",
                        data: cantidadEP
                    },
                    {
                        name: "Finalizado",
                        data: cantidadRE
                    },
                    {
                        name: "Asignado",
                        data: cantidadAC
                    }
                ],
                chart: {
                    height: 320,
                    type: 'bar',
                    stacked: true,
                    events: {
                            dataPointSelection: function(event, chartContext, opts) {
                                console.log(opts.w.config.series[opts.dataPointIndex])
                                console.log(opts.w.config.labels[opts.dataPointIndex])
                            }
                    },
                    dropShadow: {
                        enabled: true,
                        color: '#000',
                        top: 18,
                        left: 7,
                        blur: 10,
                        opacity: 0.2
                    },
                    toolbar: {
                        show: false
                    }
                },
                //colors: ['#845adf', '#23b7e5'],
                dataLabels: {
                    enabled: true,
                },
                stroke: {
                    curve: 'smooth'
                },
                title: {
                    text: 'Estados de Campañas',
                    align: 'left',
                    style: {
                        fontSize: '13px',
                        fontWeight: 'bold',
                        color: '#8c9097'
                    },
                },
                grid: {
                    borderColor: '#f2f5f7',
                },
                markers: {
                    size: 1
                },
                dataLabels: {
                        enabled: true,
                        formatter: function (val) {
                            return new Intl.NumberFormat().format(val);
                        },
                        offsetY: 0,
                        style: {
                            fontSize: '11px'
                            //colors: ["#8c9097"]
                        }
                },
                xaxis: {
                    categories: periodo,
                    title: {
                        text: 'Período',
                        fontSize: '13px',
                        fontWeight: 'bold',
                        style: {
                            color: "#8c9097"
                        }
                    },
                    labels: {
                        show: true,
                        style: {
                            colors: "#8c9097",
                            fontSize: '11px',
                            fontWeight: 600,
                            cssClass: 'apexcharts-xaxis-label',
                        },
                    },
                },
                yaxis: {
                    title: {
                        text: 'Cantidad',
                        fontSize: '13px',
                        fontWeight: 'bold',
                        style: {
                            color: "#8c9097"
                        }
                    },
                    labels: {
                        show: true,
                        style: {
                            colors: "#8c9097",
                            fontSize: '11px',
                            fontWeight: 600,
                            cssClass: 'apexcharts-yaxis-label',
                        },
                    }
                },
                legend: {
                    position: 'top',
                    horizontalAlign: 'right',
                    floating: true,
                    offsetY: -25,
                    offsetX: -5
                }
            };
            var chart = new ApexCharts(document.querySelector(idElemento), options);
            chart.render();
        }

        function graficoA(datos, idElemento)
        {
            var data = datos;
            var periodo = [];
            var cantidad = [];
            for (var i in data) {
                periodo.push(data[i].periodo);
                cantidad.push(data[i].cantidad);
            }
            /* Total Movimientos Diarios */
            var options = {
                    series: [
                        {
                            name: "Cantidad",
                            data: cantidad
                        }
                    ],
                    chart: {
                        height: 320,
                        type: 'line',
                        dropShadow: {
                            enabled: true,
                            color: '#000',
                            top: 18,
                            left: 7,
                            blur: 10,
                            opacity: 0.2
                        },
                        toolbar: {
                            show: false
                        }
                    },
                    colors: ['#845adf', '#23b7e5'],
                    dataLabels: {
                        enabled: true,
                    },
                    stroke: {
                        curve: 'smooth'
                    },
                    title: {
                        text: 'Cantidad',
                        align: 'left',
                        style: {
                            fontSize: '13px',
                            fontWeight: 'bold',
                            color: '#8c9097'
                        },
                    },
                    grid: {
                        borderColor: '#f2f5f7',
                    },
                    markers: {
                        size: 1
                    },
                    dataLabels: {
                        enabled: true,
                        formatter: function (val) {
                            return new Intl.NumberFormat().format(val);
                        },
                        offsetY: 0,
                        style: {
                            fontSize: '11px'
                            //colors: ["#8c9097"]
                        }
                    },
                    xaxis: {
                        categories: periodo,
                        title: {
                            text: 'Fecha',
                            fontSize: '13px',
                            fontWeight: 'bold',
                            style: {
                                color: "#8c9097"
                            }
                        },
                        labels: {
                            show: true,
                            style: {
                                colors: "#8c9097",
                                fontSize: '11px',
                                fontWeight: 600,
                                cssClass: 'apexcharts-xaxis-label',
                            },
                        },
                    },
                    yaxis: {
                        title: {
                            text: 'Cantidad',
                            fontSize: '13px',
                            fontWeight: 'bold',
                            style: {
                                color: "#8c9097"
                            }
                        },
                        labels: {
                            show: true,
                            style: {
                                colors: "#8c9097",
                                fontSize: '11px',
                                fontWeight: 600,
                                cssClass: 'apexcharts-yaxis-label',
                            },
                        }
                    },
                    legend: {
                        position: 'top',
                        horizontalAlign: 'right',
                        floating: true,
                        offsetY: -25,
                        offsetX: -5
                    }
                };
            var chart = new ApexCharts(document.querySelector(idElemento), options);
            chart.render();

        }

        function graficoC(datos, idElemento, nombre){

            var data = datos;
            var even = [];
            var cant = [];

                for (var i in data) {
                    even.push(data[i].estado);
                    cant.push(data[i].cantidad);
                }
                var options = {
                    series: cant,
                    chart: {
                        height: 370,
                        type: 'pie',
                        events: {
                            dataPointSelection: function(event, chartContext, opts){
                                var serie = opts.w.config.series[opts.dataPointIndex];
                                var label = opts.w.config.labels[opts.dataPointIndex];
                                $.ajax({
                                    type: "GET",
                                    url: route('api.graficos.detalle.evento.llamadas', [label, nombre]),
                                    data: { 'label': label},
                                    cache: false,
                                    success: function(response) {
                                        Swal.fire({
                                            title: "Evento: <strong>"+label.toUpperCase()+"</strong>",
                                            width: 950,
                                            html: generarTableLlamada(response),
                                            showCloseButton: true,
                                            focusConfirm: false,
                                            confirmButtonText: 'Cerrar',
                                            backdrop: 'rgba(100, 100, 100, 0.4)'
                                        });
                                    },
                                    failure: function (response) {
                                        Swal.fire({
                                            title: "Error",
                                            text: "Se ha genero un error en la petición",
                                            icon: "danger"
                                        });
                                    }
                                });
                            }
                        }
                    },
                    colors: ["#f5b849", "#49b6f5", "#845adf", "#23b7e5", "#e6533c", "#894ea9", "#a7f242", "#748cab", "#e2f242"],
                    labels: even,
                    legend: {
                        position: "bottom"
                    },
                    dataLabels: {
                        dropShadow: {
                            enabled: false
                        }
                    }
                };
                var chart = new ApexCharts(document.querySelector(idElemento), options);
                chart.render();
        }

        function graficoC1(datos, idElemento, nombre){

            var data = datos;
            var even = [];
            var cant = [];

                for (var i in data) {
                    even.push(data[i].estado);
                    cant.push(data[i].cantidad);
                }
                var options = {
                    series: cant,
                    chart: {
                        height: 370,
                        type: 'pie',
                        events: {
                            dataPointSelection: function(event, chartContext, opts){
                                var serie = opts.w.config.series[opts.dataPointIndex];
                                var label = opts.w.config.labels[opts.dataPointIndex];
                                $.ajax({
                                    type: "GET",
                                    url: route('api.graficos.detalle.evento.campaña', [label, nombre]),
                                    data: { 'label': label},
                                    cache: false,
                                    success: function(response) {
                                        Swal.fire({
                                            title: "Evento: <strong>"+label.toUpperCase()+"</strong>",
                                            width: 950,
                                            html: generarTableCampaña(response),
                                            showCloseButton: true,
                                            focusConfirm: false,
                                            confirmButtonText: 'Cerrar',
                                            backdrop: 'rgba(100, 100, 100, 0.4)'
                                        });
                                    },
                                    failure: function (response) {
                                        Swal.fire({
                                            title: "Error",
                                            text: "Se ha genero un error en la petición",
                                            icon: "danger"
                                        });
                                    }
                                });
                            }
                        }
                    },
                    colors: ["#a7f242", "#748cab", "#894ea9", "#e2f242", "#845adf", "#23b7e5", "#f5b849", "#49b6f5", "#e6533c"],
                    labels: even,
                    legend: {
                        position: "bottom"
                    },
                    dataLabels: {
                        dropShadow: {
                            enabled: false
                        }
                    }
                };
                var chart = new ApexCharts(document.querySelector(idElemento), options);
                chart.render();
        }

        function graficoC2(datos, idElemento, nombre){

            var data = datos;
            var even = [];
            var cant = [];

                for (var i in data) {
                    even.push(data[i].estado);
                    cant.push(data[i].cantidad);
                }
                var options = {
                    series: cant,
                    chart: {
                        height: 370,
                        type: 'pie',
                        events: {
                            dataPointSelection: function(event, chartContext, opts){
                                var serie = opts.w.config.series[opts.dataPointIndex];
                                var label = opts.w.config.labels[opts.dataPointIndex];
                                $.ajax({
                                    type: "GET",
                                    url: route('api.graficos.detalle.evento.bitacoras', [label, nombre]),
                                    data: { 'label': label},
                                    cache: false,
                                    success: function(response) {
                                        Swal.fire({
                                            title: "Evento: <strong>"+label.toUpperCase()+"</strong>",
                                            width: 950,
                                            html: generarTableBitacoras(response),
                                            showCloseButton: true,
                                            focusConfirm: false,
                                            confirmButtonText: 'Cerrar',
                                            backdrop: 'rgba(100, 100, 100, 0.4)'
                                        });
                                    },
                                    failure: function (response) {
                                        Swal.fire({
                                            title: "Error",
                                            text: "Se ha genero un error en la petición",
                                            icon: "danger"
                                        });
                                    }
                                });
                            }
                        }
                    },
                    colors: ["#845adf", "#23b7e5", "#f5b849", "#49b6f5", "#e6533c", "#a7f242", "#748cab", "#894ea9", "#e2f242"],
                    labels: even,
                    legend: {
                        position: "bottom"
                    },
                    dataLabels: {
                        dropShadow: {
                            enabled: false
                        }
                    }
                };
                var chart = new ApexCharts(document.querySelector(idElemento), options);
                chart.render();
        }

        function generarTable(response)
        {
            var table  = "<div class='table-responsive' style='width: 100%; height: 600px; overflow: scroll; scrollbar-color: #CCC; scrollbar-width: thin;'>";
                table += "<table class='table table-bordered text-nowrap' style='width:100%;'>";
                table += "<tr>";
                table += "<th>Email</th>";
                table += "<th>Fecha</th>";
                table += "<th>Rut</th>";
                table += "<th>Póliza</th>";
                table += "<th>Tipo Envío</th>";
                table += "<th>Evento Entrega</th>";
                table += "<th>Evento Lectura</th>";
                table += "</tr>";
                    for (var i in response) {
                        table += "<tr>";
                        table += "<td style='text-align:left;'>"+response[i].email+"</td>";
                        table += "<td>"+response[i].fecha+"</td>";
                        table += "<td>"+response[i].rut+"</td>";
                        table += "<td>"+response[i].parametro4+"</td>";
                        table += "<td>"+response[i].tipo_envio.toUpperCase()+"</td>";
                        table += "<td>"+response[i].evento.toUpperCase()+"</td>";
                        table += "<td>"+response[i].evento_2.toUpperCase()+"</td>";
                        table += "</tr>";
                    }
                table += "</table>";
                table += "</div>";

            return table;
        }

        function generarTableLlamada(response)
        {
            var table  = "<div class='table-responsive' style='width: 100%; height: 600px; overflow: scroll; scrollbar-color: #CCC; scrollbar-width: thin;'>";
                table += "<table class='table table-bordered text-nowrap' style='width:100%;'>";
                table += "<tr>";
                table += "<th>Número</th>";
                table += "<th>Fecha</th>";
                table += "<th>Ejecutiva</th>";
                table += "<th>estado</th>";
                table += "</tr>";
                    for (var i in response) {
                        table += "<tr>";
                        table += "<td style='text-align:left;'>"+response[i].callerId+"</td>";
                        table += "<td>"+response[i].calldate+"</td>";
                        table += "<td>"+response[i].agent+"</td>";
                        table += "<td>"+response[i].estado+"</td>";
                        table += "</tr>";
                    }
                table += "</table>";
                table += "</div>";

            return table;
        }

        function generarTableCampaña(response)
        {
            var table  = "<div class='table-responsive' style='width: 100%; height: 600px; overflow: scroll; scrollbar-color: #CCC; scrollbar-width: thin;'>";
                table += "<table class='table table-bordered text-nowrap' style='width:100%;'>";
                table += "<tr>";
                table += "<th>Póliza</th>";
                table += "<th>Rut</th>";
                table += "<th>Razón Social</th>";
                table += "<th>Medio Pago</th>";
                table += "<th>Estado</th>";
                table += "<th>Motivo</th>";
                table += "</tr>";
                    for (var i in response) {
                        table += "<tr>";
                        table += "<td style='text-align:left;'>"+response[i].poliza+"</td>";
                        table += "<td style='text-align:left;'>"+response[i].rut+"</td>";
                        table += "<td style='text-align:left;'>"+response[i].razon_social.toUpperCase()+"</td>";
                        table += "<td>"+response[i].agrupador_1.toUpperCase()+"</td>";
                        table += "<td style='text-align:left;'>"+response[i].estado.toUpperCase()+"</td>";
                        table += "<td style='text-align:left;'>"+response[i].motivo.toUpperCase()+"</td>";
                        table += "</tr>";
                    }
                table += "</table>";
                table += "</div>";

            return table;
        }

        function generarTableBitacoras(response)
        {
            var table  = "<div class='table-responsive' style='width: 100%; height: 600px; overflow: scroll; scrollbar-color: #CCC; scrollbar-width: thin;'>";
                table += "<table class='table table-bordered text-nowrap' style='width:100%;'>";
                table += "<tr>";
                table += "<th>Categoría</th>";
                table += "<th>Fecha</th>";
                table += "<th>Glosa</th>";
                table += "<th>Rut</th>";
                table += "<th>Clasificación</th>";
                table += "</tr>";
                    for (var i in response) {
                        table += "<tr>";
                        table += "<td style='text-align:left;'>"+response[i].categoria.toUpperCase()+"</td>";
                        table += "<td style='text-align:left;'>"+response[i].fecha+"</td>";
                        table += "<td style='text-align:left;'>"+response[i].glosa.toUpperCase()+"</td>";
                        table += "<td>"+response[i].rut+"</td>";
                        table += "<td style='text-align:left;'>"+response[i].clasificacion.toUpperCase()+"</td>";
                        table += "</tr>";
                    }
                table += "</table>";
                table += "</div>";

            return table;
        }
        </script>
    @endpush
</x-app-layout>