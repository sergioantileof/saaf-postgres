<x-app-layout>
    <x-slot name="header">
        <div class="border">
            <p class="fw-semibold fs-18 mb-0">Bienvenido al sistema de administración.</p>
            <span class="fs-semibold text-muted">Realice un completo seguimiento de las actividad relacionadas a la Recaudación y Conciliación Bancaria.</span>
        </div>
    </x-slot>
    <div class="row">
        <div class="col-xxl-12 col-xl-12">
            <div class="row text-center">
                <div class="card custom-card overflow-hidden">
                    <div class="row d-flex justify-content-center py-2">
                        <div class="col-sm-12 col-md-6 col-lg-4">
                            <span class="badge ounded-pill bg-outline-success" style="font-size: 13px">Nómina: {{ ucwords($nomina->titulo) }}</span>
                        </div>
                        @if(!empty($corredor))
                        <div class="col-sm-12 col-md-6 col-lg-4">
                            <span class="badge ounded-pill bg-outline-primary" style="font-size: 13px">Corredor: {{ $corredor }}</span>
                        </div>                            
                        @endif
                        <div class="col-sm-12 col-md-6 col-lg-2">
                            <span class="badge ounded-pill bg-outline-secondary" style="font-size: 13px">Fecha Inicio: {{ $fecha }}</span>
                        </div>
                        <div class="col-sm-12 col-md-6 col-lg-2">
                            <span class="badge ounded-pill bg-outline-warning" style="font-size: 13px">Periodo: {{ $periodoActual }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xxl-12 col-xl-12">
            <div class="row text-center">
                <div class="card custom-card overflow-hidden">
                    <form method="GET" action="{{route('dashboard.recaudacion', [$cobro_id, 0, 0])}}">
                        <div class="row d-flex justify-content-center py-2">
                            <div class="col-sm-12 col-md-6 col-lg-2">
                                <select class="form-select" id="filtroBanco" name="b">
                                    <option value="" @if($bancoId == "") selected @endif>Mostrando todos los bancos</option>
                                    @foreach($bancos as $banco)
                                    <option value="{{$banco->id}}" @if($banco->id == $bancoId) selected @endif>{{ucwords($banco->abreviado)}}</option>                    
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-sm-12 col-md-6 col-lg-2">
                                <select class="form-select" id="filtroCtacte" name="c">
                                    <option value="" @if($cta_cte == "") selected @endif>Mostrando todas las cuentas</option>
                                    @foreach($cartolas as $cartola)
                                    <option value="{{$cartola->cta_cte}}" @if($cartola->cta_cte == $cta_cte) selected @endif>{{ucwords($cartola->banco->abreviado)}}: {{$cartola->cta_cte}}</option>                    
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-sm-12 col-md-6 col-lg-2">
                                <input type="date" name="p" class="form-control" placeholder="Ingresa un período" value="{{$fecha}}">
                            </div>
                            <div class="col-sm-12 col-md-6 col-lg-2">
                                <button type="submit" class="btn btn-primary">Filtrar</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xxl-12 col-xl-12">
            <div class="row">
                <div class="col-xl-12">
                    <div class="row">
                        <div class="col-xxl-3 col-lg-3 col-md-3">
                            <div class="card custom-card overflow-hidden">
                                <div class="card-body">
                                    <div class="d-flex align-items-top justify-content-between">
                                        <div>
                                            <span class="avatar avatar-md avatar-rounded bg-primary">
                                                <i class="ti ti-users fs-16"></i>
                                            </span>
                                        </div>
                                        @php
                                            $class = "text-success";
                                            $signo = "+";
                                            $aseguradosActual = $creditosMesActual->cantidad;
                                            $aseguradosAnterior = $creditosMesAnterior->cantidad;
                                            $aseguradosPorcentaje = App\Helpers\NumerosHelpers::porcentaje($aseguradosActual, $aseguradosAnterior);
                                            if($aseguradosPorcentaje < 0)
                                            {
                                                $class = "text-danger";
                                                $signo = "";
                                            }
                                        @endphp
                                        <div class="flex-fill ms-3">
                                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                                <div>
                                                    <p class="text-muted mb-0">Pagos Recibidos</p>
                                                    <h4 class="fw-semibold mt-1">{{ number_format($aseguradosActual, 0, ',', '.') }}</h4>
                                                </div>
                                                <div id="crm-total-customers"></div>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between mt-1">
                                                <div>
                                                    <a class="text-primary" href="{{ route('conciliacion.reporte') }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                                </div>
                                                <div class="text-end">
                                                    <p class="mb-0 {{$class}} fw-semibold">{{$signo}}{{ $aseguradosPorcentaje }}%</p>
                                                     <span class="text-muted op-7 fs-11">Mes anterior: {{ number_format($aseguradosAnterior, 0, ',', '.') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-3 col-lg-3 col-md-3">
                            <div class="card custom-card overflow-hidden">
                                <div class="card-body">
                                    <div class="d-flex align-items-top justify-content-between">
                                        <div>
                                            <span class="avatar avatar-md avatar-rounded bg-secondary">
                                                <i class="ti ti-wallet fs-16"></i>
                                            </span>
                                        </div>
                                        @php
                                            $class = "text-success";
                                            $signo = "+";
                                            $polizasActual = $creditosMesActual->total;
                                            $polizasAnterior = $creditosMesAnterior->total;
                                            $polizasPorcentaje = App\Helpers\NumerosHelpers::porcentaje($polizasActual, $polizasAnterior);
                                            if($polizasPorcentaje < 0)
                                            {
                                                $class = "text-danger";
                                                $signo = "";
                                            }
                                        @endphp
                                        <div class="flex-fill ms-3">
                                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                                <div>
                                                    <p class="text-muted mb-0">Pagos Recibidos ($)</p>
                                                    <h4 class="fw-semibold mt-1">{{ number_format($polizasActual, 0, ',', '.') }}</h4>
                                                </div>
                                                <div id="crm-total-revenue"></div>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between mt-1">
                                                <div>
                                                    <a class="text-secondary" href="{{ route('deudas.detalle', [$cobro_id, 0]) }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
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
                        <div class="col-xxl-3 col-lg-3 col-md-3">
                            <div class="card custom-card overflow-hidden">
                                <div class="card-body">
                                    <div class="d-flex align-items-top justify-content-between">
                                        <div>
                                            <span class="avatar avatar-md avatar-rounded bg-success">
                                                <i class="ti ti-wave-square fs-16"></i>
                                            </span>
                                        </div>
                                        @php
                                            $class = "text-success";
                                            $signo = "+";
                                            $empresasActual = $creditosFinalizadoMesActual->cantidad;
                                            $empresasAnterior = $creditosFinalizadoMesAnterior->cantidad;
                                            $empresasPorcentaje = App\Helpers\NumerosHelpers::porcentaje($empresasActual, $empresasAnterior);
                                            if($empresasPorcentaje < 0)
                                            {
                                                $class = "text-danger";
                                                $signo = "";
                                            }
                                        @endphp
                                        <div class="flex-fill ms-3">
                                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                                <div>
                                                    <p class="text-muted mb-0">Registros Conciliados</p>
                                                    <h4 class="fw-semibold mt-1">{{ number_format($empresasActual, 0, ',', '.') }}</h4>
                                                </div>
                                                <div id="crm-conversion-ratio"></div>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between mt-1">
                                                <div>
                                                    <a class="text-success" href="{{ route('deudas.detalle', [$cobro_id, 0]) }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                                </div>
                                                <div class="text-end">
                                                    <p class="mb-0 {{$class}} fw-semibold">{{$signo}}{{ $empresasPorcentaje }}%</p>
                                                    <span class="text-muted op-7 fs-11">Mes anterior: {{ number_format($empresasAnterior, 0, ',', '.') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-3 col-lg-3 col-md-3">
                            <div class="card custom-card overflow-hidden">
                                <div class="card-body">
                                    <div class="d-flex align-items-top justify-content-between">
                                        <div>
                                            <span class="avatar avatar-md avatar-rounded bg-warning">
                                                <i class="ti ti-briefcase fs-16"></i>
                                            </span>
                                        </div>
                                        @php
                                            $class = "text-success";
                                            $signo = "+";
                                            $totalActual = $creditosFinalizadoMesActual->total;
                                            $totalAnterior = $creditosFinalizadoMesAnterior->total;
                                            $totalPorcentaje = App\Helpers\NumerosHelpers::porcentaje($totalActual, $totalAnterior);
                                            if($totalPorcentaje < 0)
                                            {
                                                $class = "text-danger";
                                                $signo = "";
                                            }
                                        @endphp
                                        <div class="flex-fill ms-3">
                                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                                <div>
                                                    <p class="text-muted mb-0">Total Conciliado</p>
                                                    <h4 class="fw-semibold mt-1">{{ number_format($totalActual, 0, ',', '.') }}</h4>
                                                </div>
                                                <div id="crm-total-deals"></div>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between mt-1">
                                                <div>
                                                    <a class="text-warning" href="{{ route('deudas.detalle', [$cobro_id, 0]) }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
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
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xxl-9 col-xl-12">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card custom-card">
                        <div class="card-header">
                            <div class="card-title">Recaudación Diaria (Pesos)</div>
                        </div>
                        <div class="card-body">
                            <div id="line-chart-recaudacion-pesos-diaria"></div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class="card custom-card">
                        <div class="card-header">
                            <div class="card-title">Clasificación de Recaudación:  {{ $periodoActual }}</div>
                        </div>
                        <div class="card-body">
                            <div id="pie-chart-clasificacion-actual"></div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card custom-card">
                                <div class="card-header">
                                    <div class="card-title">Clasificación de Recaudación: {{ $periodoAnterior }}</div>
                                </div>
                                <div class="card-body">
                                    <div id="pie-chart-clasificacion-anterior"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-3 col-xl-12">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card custom-card">
                        <div class="card-header">
                            <div class="card-title">% Conciliación (KPI)</div>
                        </div>
                        <div class="card-body">
                            <div id="radial-bar-kpi-conciliacion"></div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-12 col-xl-12">
                    <div class="card custom-card">
                        <div class="card-header justify-content-between">
                            <div class="card-title">
                                Avance Rendiciones
                            </div>
                            </div>
                        <div class="card-body pb-0 px-2">
                            <div id="avance-conciliacion" class="p-3"></div>
                            <div class="row pt-4">
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-6 border-end p-3 text-center">
                                    <p class="mb-1">Rendiciones</p>
                                    <h5 class="mb-1 fw-semibold">{{number_format($rendicionesTotalesMesActualMatriz['cantidad'], 0, ',', '.')}}</h5>
                                </div>
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-6 p-3 text-center">
                                    <p class="mb-1">Total</p>
                                    <h5 class="mb-1 fw-semibold">{{number_format($rendicionesTotalesMesActualMatriz['total'], 0, ',', '.')}}</h5>
                                </div>
                            </div>
                            <div class="row pt-4">
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-6 border-end p-3 text-center">
                                    <p class="mb-1">Pendientes</p>
                                    <h5 class="mb-1 fw-semibold">{{number_format($rendicionesTotalesMesActualMatriz['cantidadPend'], 0, ',', '.')}}</h5>
                                </div>
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-6 p-3 text-center">
                                    <p class="mb-1">Procesadas</p>
                                    <h5 class="mb-1 fw-semibold">{{number_format($rendicionesTotalesMesActualMatriz['cantidadProcesado'], 0, ',', '.')}}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-12">
                    <div class="card custom-card">
                        <div class="card-header">
                            <div class="card-title">Distribución Por Banco ({{$periodoActual}})</div>
                        </div>
                        <div class="card-body">
                            <div id="pie-chart-cantidad-por-banco"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xxl-12 col-xl-12">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card custom-card">
                        <div class="card-header">
                            <div class="card-title">Recaudación Diaria (Registros)</div>
                        </div>
                        <div class="card-body">
                            <div id="line-chart-recaudacion-cantidad-diaria"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-12 col-xl-12">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card custom-card">
                        <div class="card-header">
                            <div class="card-title">Estado de Recaudaciones</div>
                        </div>
                        <div class="card-body">
                            <div id="line-chart-estados-recaudacion"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-12 col-xl-12">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card custom-card">
                        <div class="card-header">
                            <div class="card-title">Recaudación Acumulada</div>
                        </div>
                        <div class="card-body">
                            <div id="line-chart-recaudacion-acumulada"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xxl-12 col-xl-12">
            <div class="row">
                <div class="col-xl-6">
                    <div class="card custom-card">
                        <div class="card-header">
                            <div class="card-title">Rendiciones Diarias</div>
                        </div>
                        <div class="card-body">
                            <div id="line-chart-rendicion-diaria"></div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class="card custom-card">
                        <div class="card-header">
                            <div class="card-title">Rendiciones Diarias por Estados</div>
                        </div>
                        <div class="card-body">
                            <div id="line-chart-rendicion-diaria-estados"></div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-12">
                    <div class="card custom-card">
                        <div class="card-header">
                            <div class="card-title">Total Rendiciones Diarias</div>
                        </div>
                        <div class="card-body">
                            <div id="line-chart-rendicion-diaria-totales"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xxl-12 col-xl-12">
            <div class="row">
                <div class="col-xl-6">
                    <div class="card custom-card">
                        <div class="card-header">
                            <div class="card-title">Rendiciones Por Estados (Cantidad)</div>
                        </div>
                        <div class="card-body">
                            <div id="pie-chart-rendiciones-estados-mes-actual-cantidad"></div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card custom-card">
                                <div class="card-header">
                                    <div class="card-title">Rendiciones Por Estados (Millones)</div>
                                </div>
                                <div class="card-body">
                                    <div id="pie-chart-rendiciones-estados-mes-actual-pesos"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>





    @push('js')
        <script>
        $(document).ready(function(){
            graficoA(@json($recaudacionDiaria), "#line-chart-recaudacion-pesos-diaria");
            graficoB(@json($recaudacionDiaria), "#line-chart-recaudacion-cantidad-diaria");
            graficoC(@json($clasificacionMesActual), '#pie-chart-clasificacion-actual');
            graficoC(@json($clasificacionMesAnterior), '#pie-chart-clasificacion-anterior');
            graficoD(@json($estadosRecaudacion), "#line-chart-estados-recaudacion");
            graficoF(@json($recaudaDiario), "#line-chart-recaudacion-acumulada");
            graficoG(@json($kpiConciliacion), "#radial-bar-kpi-conciliacion");
            graficoH(@json($creditosPorBancoMesActual), '#pie-chart-cantidad-por-banco');
            graficoB(@json($rendicionesDiarias), "#line-chart-rendicion-diaria");
            graficoI(@json($rendicionesDiariasEstados), "#line-chart-rendicion-diaria-estados");
            graficoE(@json($rendicionesDiariasTotales), "#line-chart-rendicion-diaria-totales");
            graficoJ({{$rendicionesTotalesMesActualMatriz['porcentaje']}}, "#avance-conciliacion");
            graficoK(@json($rendicionesEstadosMesActual), '#pie-chart-rendiciones-estados-mes-actual-cantidad');
            graficoL(@json($rendicionesEstadosMesActual), '#pie-chart-rendiciones-estados-mes-actual-pesos');
            
        });

        function fn_filtrarGrafico(cobro_id, value)
        {

            var filtroCtacte = document.querySelector("#filtroCtacte");
            var filtroFecha = document.querySelector("#filtroFecha");
            var cta_cte = 0;
            var fecha = 0;

            if(filtroCtacte.value != "")
            {
                cta_cte = filtroCtacte.value;
            }
            if(filtroFecha.value != "")
            {
                fecha = filtroFecha.value;
            }

            window.location.href = route('dashboard.recaudacion',[cobro_id, cta_cte, fecha]);
        }

        function graficoL(datos, idElemento)
        {
                var data = datos;
                var estado = [];
                var totalPesos = [];
                var pesos = 0;
                for (var i in data) {
                    pesos = (data[i].total/1000000); 
                    totalPesos.push( Number(pesos.toFixed(2)) ); 
                    estado.push(capitalizarPrimeraLetra(data[i].estado));
                }

                var options = {
                    series: totalPesos,
                    chart: {
                        height: 500,
                        type: 'pie',
                    },
                    colors: ['#845adf', '#23b7e5' , "#f5b849", "#49b6f5", "#e6533c", "#dfe72c", "#d89c23", "#a950dc", "#9fa518", "#664606"],
                    labels: estado,
                    legend: {
                        position: "bottom"
                    },
                    dataLabels: {
                        dropShadow: {
                            enabled: false
                        }
                    },
                };
                var chart = new ApexCharts(document.querySelector(idElemento), options);
                chart.render();

        }

        function graficoK(datos, idElemento)
        {
                var data = datos;
                var estado = [];
                var cantidad = [];

                for (var i in data) {
                        cantidad.push(data[i].cantidad); 
                        estado.push(capitalizarPrimeraLetra(data[i].estado));       
                }

                var options = {
                    series: cantidad,
                    chart: {
                        height: 500,
                        type: 'pie',
                    },
                    colors: ['#845adf', '#23b7e5' , "#f5b849", "#49b6f5", "#e6533c", "#dfe72c", "#d89c23", "#a950dc", "#9fa518", "#664606"],
                    labels: estado,
                    legend: {
                        position: "bottom"
                    },
                    dataLabels: {
                        dropShadow: {
                            enabled: false
                        }
                    },
                };
                var chart = new ApexCharts(document.querySelector(idElemento), options);
                chart.render();

        }

        function graficoJ(dato, idElemento)
        {
            var options = {
                series: [dato],
                chart: {
                    type: 'radialBar',
                    height: 320,
                    offsetY: -20,
                    sparkline: {
                        enabled: true
                    }
                },
                plotOptions: {
                    radialBar: {
                        startAngle: -90,
                        endAngle: 90,
                        track: {
                            background: "#fff",
                            strokeWidth: '97%',
                            margin: 5, // margin is in pixels
                            dropShadow: {
                                enabled: false,
                                top: 2,
                                left: 0,
                                color: '#999',
                                opacity: 1,
                                blur: 2
                            }
                        },
                        dataLabels: {
                            name: {
                                show: false
                            },
                            value: {
                                offsetY: -2,
                                fontSize: '22px'
                            }
                        }
                    }
                },
                colors: ["#23b7e5"],
                grid: {
                    padding: {
                        top: -10
                    }
                },
                fill: {
                    type: 'gradient',
                    gradient: {
                        shade: 'light',
                        shadeIntensity: 0.4,
                        inverseColors: false,
                        opacityFrom: 1,
                        opacityTo: 1,
                        stops: [0, 50, 53, 91]
                    },
                },
                labels: ['Average Results'],
            };
            var chart = new ApexCharts(document.querySelector(idElemento), options);
            chart.render();

        }

        function graficoI(datos, idElemento)
        {
                var data = datos;
                var fecha = [];
                var cantidad_00 = [];
                var cantidad_04 = [];
                var cantidad_06 = [];
                var cantidad_07 = [];
                var cantidad_11 = [];
                var cantidad_18 = [];
                var cantidad_22 = [];
                var cantidad_23 = [];
                var cantidad_24 = [];

                for (var i in data) {
                    
                    if( fecha.includes(data[i].fecha) == false)
                    {
                        fecha.push(data[i].fecha);  
                    }

                    if(data[i].estado_id == '4')
                    {
                        cantidad_04.push(data[i].cantidad); //Pendiente

                    }else if(data[i].estado_id == '6'){

                        cantidad_06.push(data[i].cantidad);//Nuevo 

                    }else if(data[i].estado_id == '7'){

                        cantidad_07.push(data[i].cantidad); 
                    
                    }else if(data[i].estado_id == '11'){
                    
                        cantidad_11.push(data[i].cantidad);
                        
                    }else if(data[i].estado_id == '18'){
                    
                    cantidad_18.push(data[i].cantidad);
                    
                    }else if(data[i].estado_id == '22'){
                    
                        cantidad_22.push(data[i].cantidad); 

                    }else if(data[i].estado_id == '23'){
                    
                        cantidad_23.push(data[i].cantidad); 

                    }else if(data[i].estado_id == '24'){
                    
                        cantidad_24.push(data[i].cantidad); 

                    }else{
                        if(data[i].cantidad > 0)
                        {
                            cantidad_00.push(data[i].cantidad);
                        }else{
                            cantidad_00.push("0");                            
                        }

                    }
                }

                /* Asegurados Diarios */
                var options = {
                series: [
                    {
                        name: "Pendiente",
                        data: cantidad_04
                    },
                    {
                        name: "Gestionado",
                        data: cantidad_06
                    },
                    {
                        name: "Finalizado",
                        data: cantidad_07
                    },
                    {
                        name: "Ingresado",
                        data: cantidad_11
                    },
                    {
                        name: "Sin Aclarar",
                        data: cantidad_18
                    },
                    {
                        name: "No Encontrado",
                        data: cantidad_22
                    },
                    {
                        name: "Duplicado",
                        data: cantidad_23
                    },
                    {
                        name: "Cta No Regist.",
                        data: cantidad_24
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
                colors: ['#845adf', '#23b7e5' , "#f5b849", "#49b6f5", "#e6533c", "#dfe72c", "#d89c23", "#a950dc", "#9fa518", "#664606"],
                dataLabels: {
                    enabled: true,
                },
                stroke: {
                    curve: 'smooth'
                },
                title: {
                    text: 'Estado de Recaudaciones',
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
                    categories: fecha,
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

        function graficoH(datos, idElemento)
        {
                var data = datos;
                var banco = [];
                var cantidad = [];

                for (var i in data) {
                        cantidad.push(data[i].cantidad); 
                        banco.push(capitalizarPrimeraLetra(data[i].banco));       
                }

                var options = {
                    series: cantidad,
                    chart: {
                        height: 350,
                        type: 'pie',
                    },
                    colors: ['#845adf', '#23b7e5' , "#f5b849", "#49b6f5", "#e6533c", "#dfe72c", "#d89c23", "#a950dc", "#9fa518", "#664606"],
                    labels: banco,
                    legend: {
                        position: "bottom"
                    },
                    dataLabels: {
                        dropShadow: {
                            enabled: false
                        }
                    },
                };
                var chart = new ApexCharts(document.querySelector(idElemento), options);
                chart.render();

        }

        function graficoG(datos, idElemento)
        {

            var options = {
                series: [datos[0].porcentaje],
                chart: {
                    type: 'radialBar',
                    height: 320,
                    offsetY: -20,
                    sparkline: {
                        enabled: true
                    }
                },
                plotOptions: {
                    radialBar: {
                        startAngle: -90,
                        endAngle: 90,
                        track: {
                            background: "#fff",
                            strokeWidth: '97%',
                            margin: 5, // margin is in pixels
                            dropShadow: {
                                enabled: false,
                                top: 2,
                                left: 0,
                                color: '#999',
                                opacity: 1,
                                blur: 2
                            }
                        },
                        dataLabels: {
                            name: {
                                show: false
                            },
                            value: {
                                offsetY: -2,
                                fontSize: '22px'
                            }
                        }
                    }
                },
                colors: ["#845adf"],
                grid: {
                    padding: {
                        top: -10
                    }
                },
                fill: {
                    type: 'gradient',
                    gradient: {
                        shade: 'light',
                        shadeIntensity: 0.4,
                        inverseColors: false,
                        opacityFrom: 1,
                        opacityTo: 1,
                        stops: [0, 50, 53, 91]
                    },
                },
                labels: ['Average Results'],
            };
            var chart = new ApexCharts(document.querySelector(idElemento), options);
            chart.render();
        }

        function graficoE(datos, idElemento)
        {

            var data = datos;
            var periodo = [];
            var total = [];

            for (var i in data)
            {
                periodo.push(data[i].periodo);  
                total.push(data[i].total); 
            }

                /* stacked column chart */
            var options = {
                series: [
                    {
                        name: "Total",
                        data: total
                    }
                ],
                chart: {
                    type: 'bar',
                    height: 320,
                    stacked: true,
                    toolbar: {
                        show: true
                    },
                    zoom: {
                        enabled: true
                    }
                },
                grid: {
                    borderColor: '#f2f5f7',
                },
                colors: ["#845adf", "#23b7e5", "#f5b849", "#e6533c"],
                responsive: [{
                    breakpoint: 480,
                    options: {
                        legend: {
                            position: 'bottom',
                            offsetX: -10,
                            offsetY: 0
                        }
                    }
                }],
                plotOptions: {
                    bar: {
                        horizontal: false,
                    },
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
                    //type: 'datetime',
                    categories: periodo,
                    labels: {
                        show: true,
                        style: {
                            colors: "#8c9097",
                            fontSize: '11px',
                            fontWeight: 600,
                            cssClass: 'apexcharts-xaxis-label',
                        },
                    }
                },
                legend: {
                    position: 'right',
                    offsetY: 40
                },
                fill: {
                    opacity: 1
                },
                yaxis: {
                    labels: {
                        show: true,
                        style: {
                            colors: "#8c9097",
                            fontSize: '11px',
                            fontWeight: 600,
                            cssClass: 'apexcharts-xaxis-label',
                        },
                    }
                }
            };
            var chart = new ApexCharts(document.querySelector(idElemento), options);
            chart.render();
        }

        function graficoD(datos, idElemento)
        {
                var data = datos;
                var fecha = [];
                var cantidad_04 = [];
                var cantidad_05 = [];
                var cantidad_06 = [];
                var cantidad_07 = [];
                var cantidad_11 = [];
                var cantidad_18 = [];
                var cantidad_22 = [];
                

                for (var i in data) {
                    
                    if( fecha.includes(data[i].fecha) == false)
                    {
                        fecha.push(data[i].fecha);  
                    }

                    if(data[i].estado_id == '4'){

                        cantidad_04.push(data[i].cantidad); 
                    
                    }else if(data[i].estado_id == '5'){

                        cantidad_05.push(data[i].cantidad);
                        
                    }else if(data[i].estado_id == '6'){

                        cantidad_06.push(data[i].cantidad);

                    }else if(data[i].estado_id == '7'){

                        cantidad_07.push(data[i].cantidad);

                    }else if(data[i].estado_id == '11'){

                        cantidad_11.push(data[i].cantidad);

                    }else if(data[i].estado_id == '18'){

                        cantidad_18.push(data[i].cantidad);
                    
                    }else if(data[i].estado_id == '22'){

                        cantidad_22.push(data[i].cantidad);

                    }else{
                        if(data[i].cantidad > 0)
                        {
                            cantidadV.push(data[i].cantidad);
                        }else{
                            cantidadV.push("0");                            
                        }

                    }
                }

                var options = {
                series: [
                    {
                        name: "Pendiente",
                        data: cantidad_04
                    },
                    {
                        name: "Derivado",
                        data: cantidad_05
                    },
                    {
                        name: "Gestionado",
                        data: cantidad_06
                    },
                    {
                        name: "Finalizado",
                        data: cantidad_07
                    },
                    {
                        name: "Ingresado",
                        data: cantidad_11
                    },
                    {
                        name: "Sin Aclarar",
                        data: cantidad_18
                    },
                    {
                        name: "No Encontrado",
                        data: cantidad_22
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
                colors: ['#845adf', '#23b7e5' , "#f5b849", "#49b6f5", "#e6533c", "#dfe72c", "#d89c23", "#a950dc", "#9fa518", "#664606"],
                dataLabels: {
                    enabled: true,
                },
                stroke: {
                    curve: 'smooth'
                },
                title: {
                    text: 'Estado de Recaudaciones',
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
                    categories: fecha,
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

        function graficoC(datos, idElemento)
        {
                var data = datos;
                var clasificacion = [];
                var cantidad = [];

                for (var i in data) {
                        cantidad.push(data[i].cantidad); 
                        clasificacion.push(capitalizarPrimeraLetra(data[i].clasificacion));       
                }

                var options = {
                    series: cantidad,
                    chart: {
                        height: 500,
                        type: 'pie',
                    },
                    colors: ['#845adf', '#23b7e5' , "#f5b849", "#49b6f5", "#e6533c", "#dfe72c", "#d89c23", "#a950dc", "#9fa518", "#664606"],
                    labels: clasificacion,
                    legend: {
                        position: "bottom"
                    },
                    dataLabels: {
                        dropShadow: {
                            enabled: false
                        }
                    },
                };
                var chart = new ApexCharts(document.querySelector(idElemento), options);
                chart.render();

        }

        function graficoB(datos, idElemento)
        {
            var data = datos;
            var fecha = [];
            var cantidad = [];
            for (var i in data) {
                fecha.push(data[i].fecha);
                cantidad.push(data[i].cantidad);
            }
            /* Total Movimientos Diarios */
            var options = {
                    series: [
                        {
                            name: "Cantidad Registros",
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
                        text: 'Registros',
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
                    xaxis: {
                        categories: fecha,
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

        function graficoF(datos, idElemento)
        {
            var data = datos;
            var options = {
                    series: [
                        {
                            name: "Recaudación Acumuada",
                            data: data.total
                        }
                    ],
                    chart: {
                        height: 400,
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
                        text: 'Recaudación',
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
                        categories: data.fecha,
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
                            text: 'Pesos',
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
                            formatter: function (val) {
                                return new Intl.NumberFormat().format(val);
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
            var fecha = [];
            var total = [];
            for (var i in data) {
                fecha.push(data[i].fecha);
                total.push(data[i].total);
            }
            /* Total Movimientos Diarios */
            var options = {
                    series: [
                        {
                            name: "Total Recaudación",
                            data: total
                        }
                    ],
                    chart: {
                        height: 450,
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
                        text: 'Recaudación',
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
                        categories: fecha,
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
                            text: 'Pesos',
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
                            formatter: function (val) {
                                return new Intl.NumberFormat().format(val);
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
        </script>
    @endpush
</x-app-layout>