<x-app-layout>
    <x-slot name="header">
        <div class="border">
            <p class="fw-semibold fs-18 mb-0">Bienvenido al sistema de administración {{session('fecha')}}.</p>
            <span class="fs-semibold text-muted">Realice un completo seguimiento de las actividad relacionadas a Movimientos Colectivos.</span>
        </div>
        <div class="btn-list mt-md-0 mt-2">
        </div>
    </x-slot>
    <div class="row">
        <div class="col-xxl-12 col-xl-12">
            <div class="row text-center">
                <div class="card custom-card overflow-hidden">
                    <form method="GET" action="{{route('dashboard.colectivo', [$cobro_id, 0, 0])}}">
                        <div class="row text-center py-2">
                            <div class="col-xl-2">
                                <select name="periodo" class="form-select">
                                    @foreach($periodos as $periodo)
                                        <option value="{{$periodo->periodo}}" @if($periodo->periodo == $fecha) selected @endif>{{$periodo->periodo}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-xl-2">
                                <button type="submit" class="btn btn-primary btn-wave">
                                    <i class="ri-filter-3-fill me-2 align-middle d-inline-block"></i>Filtrar
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xxl-12 col-xl-12">
            <div class="row text-center">
                <div class="card custom-card overflow-hidden">
                    <div class="row text-center py-2">
                        <div class="col-xl-3">
                            <span class="badge ounded-pill bg-outline-success" style="font-size: 13px">Nómina: {{ ucwords($nomina->titulo) }}</span>
                        </div>
                        @if(!empty($corredor))
                        <div class="col-xl-5">
                            <span class="badge ounded-pill bg-outline-primary" style="font-size: 13px">Corredor: {{ $corredor }}</span>
                        </div>                            
                        @endif
                        <div class="col-xl-2">
                            <span class="badge ounded-pill bg-outline-secondary" style="font-size: 13px">Fecha Inicio: {{ $fecha }}</span>
                        </div>
                        <div class="col-xl-2">
                            <span class="badge ounded-pill bg-outline-warning" style="font-size: 13px">Periodo: {{ $periodoActual }}</span>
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
                                            $aseguradosActual = $subnominaActual->registros;
                                            $aseguradosAnterior = $subnominaAnterior->registros;
                                            $aseguradosDiferencia = $aseguradosActual - $aseguradosAnterior;
                                            if($subnominaActual->registros != 0 && $subnominaAnterior->registros != 0)
                                            {
                                                $aseguradosPorcentaje = round(($aseguradosDiferencia / $aseguradosActual)*100, 2);
                                            }else{
                                                $aseguradosPorcentaje = 0;
                                            }
                                            if($aseguradosPorcentaje < 0)
                                            {
                                                $class = "text-danger";
                                                $signo = "";
                                            }
                                        @endphp
                                        <div class="flex-fill ms-3">
                                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                                <div>
                                                    <p class="text-muted mb-0">Registros Procesados</p>
                                                    <h4 class="fw-semibold mt-1">{{ number_format($aseguradosActual, 0, ',', '.') }}</h4>
                                                </div>
                                                <div id="crm-total-customers"></div>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between mt-1">
                                                <div>
                                                    @php 
                                                    $corredorF = (isset($corredor)) ? str_replace(" ", "-", $corredor) : 0;
                                                    @endphp
                                                    <a class="text-primary" href="{{ route('deudas.detalle', [$cobro_id, $corredorF]) }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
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
                                            $polizasActual = $subnominaActual->titular_carga;
                                            $polizasAnterior = $subnominaAnterior->titular_carga;
                                            $polizasDiferencia = $polizasActual - $polizasAnterior;
                                            if($subnominaActual->titular_carga != 0 && $subnominaAnterior->titular_carga != 0)
                                            {
                                                $polizasPorcentaje = round(($polizasDiferencia / $polizasActual)*100, 2);
                                            }else{
                                                $polizasPorcentaje = 0;
                                            }
                                            if($polizasPorcentaje < 0)
                                            {
                                                $class = "text-danger";
                                                $signo = "";
                                            }
                                        @endphp
                                        <div class="flex-fill ms-3">
                                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                                <div>
                                                    <p class="text-muted mb-0">Titulares + Dependientes</p>
                                                    <h4 class="fw-semibold mt-1">{{ number_format($polizasActual, 0, ',', '.') }}</h4>
                                                </div>
                                                <div id="crm-total-revenue"></div>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between mt-1">
                                                <div>
                                                    <a class="text-secondary" href="{{ route('deudas.detalle', [$cobro_id, $corredorF]) }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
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
                                            $empresasActual = $subnominaActual->titulares;
                                            $empresasAnterior = $subnominaAnterior->titulares;
                                            $empresasDiferencia = $empresasActual - $empresasAnterior;
                                            if($subnominaActual->titulares != 0 && $subnominaAnterior->titulares != 0)
                                            {
                                                $empresasPorcentaje = round(($empresasDiferencia / $empresasActual)*100, 2);
                                            }else{
                                                $empresasPorcentaje = 0;
                                            }
                                            if($empresasPorcentaje < 0)
                                            {
                                                $class = "text-danger";
                                                $signo = "";
                                            }
                                        @endphp
                                        <div class="flex-fill ms-3">
                                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                                <div>
                                                    <p class="text-muted mb-0">Titulares</p>
                                                    <h4 class="fw-semibold mt-1">{{ number_format($empresasActual, 0, ',', '.') }}</h4>
                                                </div>
                                                <div id="crm-conversion-ratio"></div>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between mt-1">
                                                <div>
                                                    <a class="text-success" href="{{ route('deudas.detalle', [$cobro_id, $corredorF]) }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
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
                                            $totalActual = $subnominaActual->polizas;
                                            $totalAnterior = $subnominaAnterior->polizas;
                                            $totalDiferencia = $totalActual - $totalAnterior;
                                            if($subnominaActual->polizas != 0 && $subnominaAnterior->polizas != 0)
                                            {
                                                $totalPorcentaje = round(($totalDiferencia / $totalActual)*100, 2);
                                            }else{
                                                $totalPorcentaje = 0;
                                            }
                                            if($totalPorcentaje < 0)
                                            {
                                                $class = "text-danger";
                                                $signo = "";
                                            }
                                        @endphp
                                        <div class="flex-fill ms-3">
                                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                                <div>
                                                    <p class="text-muted mb-0">Pólizas</p>
                                                    <h4 class="fw-semibold mt-1">{{ number_format($totalActual, 0, ',', '.') }}</h4>
                                                </div>
                                                <div id="crm-total-deals"></div>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between mt-1">
                                                <div>
                                                    <a class="text-warning" href="{{ route('deudas.detalle', [$cobro_id, $corredorF]) }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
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
                <div class="col-xl-6">
                    <div class="card custom-card">
                        <div class="card-header">
                            <div class="card-title">Total Movimientos Diarios</div>
                        </div>
                        <div class="card-body">
                            <div id="line-chart-datalabels2"></div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class="card custom-card">
                        <div class="card-header">
                            <div class="card-title">Asegurados Diarios</div>
                        </div>
                        <div class="card-body">
                            <div id="line-chart-datalabels"></div>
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
                            <div class="card-title">Cumplimiento SLA Período:  {{ $periodoActual }}</div>
                        </div>
                        <div class="card-body">
                            <div id="pie-chart-sla-cumplimiento"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xxl-9 col-xl-12">
            <div class="row">
                <div class="col-xl-6">
                    <div class="card custom-card">
                        <div class="card-header">
                            <div class="card-title">Preexistencias</div>
                        </div>
                        <div class="card-body">
                            <div id="line-chart-preexistencias"></div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class="card custom-card">
                        <div class="card-header">
                            <div class="card-title">Estado de Movimientos</div>
                        </div>
                        <div class="card-body">
                            <div id="line-chart-estados"></div>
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
                            <div class="card-title">Cumplimiento SLA Período: {{ $periodoAnterior }}</div>
                        </div>
                        <div class="card-body">
                            <div id="pie-chart-sla-cumplimiento-anterior"></div>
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
                            <div class="card-title">Estado de Movimientos</div>
                        </div>
                        <div class="card-body">
                            <div id="line-chart-estados2"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xxl-6 col-xl-12">
            <div class="row">
                <div class="card custom-card">
                    <div class="card-header justify-content-between">
                        <div class="card-title">
                            Detalle de Corredores
                        </div>
                        <div class="d-flex flex-wrap gap-2">

                            <div>
                                <a href="{{ route('dashboard.colectivo', [$cobro_id, $fecha, 0]) }}"  class="btn btn-wave waves-effect waves-light btn-sm btn-success-light">Ver Todos</a>
                            </div>
                                                        <!--
                            <div class="dropdown">
                                <a href="javascript:void(0);" class="btn btn-primary btn-sm btn-wave waves-effect waves-light" data-bs-toggle="dropdown" aria-expanded="false">
                                    Sort By<i class="ri-arrow-down-s-line align-middle ms-1 d-inline-block"></i>
                                </a>
                                <ul class="dropdown-menu" role="menu">
                                    <li><a class="dropdown-item" href="javascript:void(0);">New</a></li>
                                    <li><a class="dropdown-item" href="javascript:void(0);">Popular</a></li>
                                    <li><a class="dropdown-item" href="javascript:void(0);">Relevant</a></li>
                                </ul>
                            </div>
                            -->
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="tabla-paginada" style="width: 100%" class="table text-nowrap table-hover border table-bordered">
                                <thead>
                                    <tr>
                                        <th scope="col">Corredor</th>
                                        <th scope="col">Cantidad</th>
                                        <th scope="col">Filtrar</th>
                                        <th scope="col">Detalle</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($corredores as $corredore)
                                        <tr>
                                            <td>{{ $corredore->intermediario }}</td>
                                            <td>{{ $corredore->cantidad }}</td>
                                            <td>
                                                <div class="hstack gap-2 fs-15">
                                                    @php
                                                        $corredor = str_replace(" ", "-", $corredore->intermediario);
                                                    @endphp
                                                    <a href="{{ route('dashboard.colectivo', [$cobro_id, $fecha, $corredor]) }}"><i class="ri-filter-3-line btn btn-icon btn-wave waves-effect waves-light btn-sm btn-success-light"></i></a>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="hstack gap-2 fs-15">
                                                    <a href="{{ route('deudas.detalle', [$cobro_id, $corredor]) }}"><i class="ri-eye-line btn btn-icon btn-wave waves-effect waves-light btn-sm btn-secondary-light"></i></a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-6 col-xl-12">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card custom-card">
                        <div class="card-header">
                            <div class="card-title">Evolución diaria de SLA</div>
                        </div>
                        <div class="card-body">
                            <div id="barra-chart-evolucion-sla"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @push('js')
        <script>
        $(document).ready(function(){
            grafitoA(@json($cantidadPorDias), "#line-chart-datalabels2");
            graficoB(@json($cantidadTipoMovPorDias), "#line-chart-datalabels");
            graficoC(@json($cumplimientoSLActual), '#pie-chart-sla-cumplimiento');
            graficoC(@json($cumplimientoSLAnterior), '#pie-chart-sla-cumplimiento-anterior');
            graficoD(@json($preexistencias), "#line-chart-preexistencias");
            graficoE(@json($estadosMovimientos), "#line-chart-estados");
            graficoF(@json($evolucionDiariaSla), "#barra-chart-evolucion-sla");
            graficoG(@json($estadosMovimientos), "#line-chart-estados2");

        });

        function fn_filtrarGrafico(cobro_id, value)
        {
            window.location.href = route('dashboard.colectivo',[cobro_id, value]);
        }

        function graficoG(datos, idElemento){

            datos = datos;

            var data = datos;
            var fecha = [];
            var cantidadA = [];
            var cantidadR = [];
            var cantidadV = [];

            for (var i in data) {

                if( fecha.includes(data[i].fecha_proceso) == false)
                {
                    fecha.push(data[i].fecha_proceso);  
                }

                if(data[i].estado == 'APROBADO')
                {
                    cantidadA.push(data[i].cantidad); 
                }else if(data[i].estado == 'RECHAZADO')
                {
                    cantidadR.push(data[i].cantidad); 
                }else{
                    cantidadV.push(data[i].cantidad);
                }
            }

                /* stacked column chart */
            var options = {
                series: [
                    {
                        name: "APROBADO",
                        data: cantidadA
                    },
                    {
                        name: "RECHAZADO",
                        data: cantidadR
                    },
                    {
                        name: "VIGENTE",
                        data: cantidadV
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
                xaxis: {
                    //type: 'datetime',
                    categories: fecha,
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

        function graficoF(datos, idElemento)
        {
                var data = datos;
                var fecha = [];
                var porcentaje = [];
                var sla_promedio = [];

                for (var i in data) {
                    porcentaje.push(data[i].porcentaje); 
                    fecha.push(data[i].fecha_proceso); 
                    sla_promedio.push(data[i].sla_promedio);       
                }

                /* Asegurados Diarios */
                var options = {
                    series: [
                    //{
                    //    name: '% SLA',
                    //    data: porcentaje
                    //},
                    {
                     name:'TAT',
                     data: sla_promedio   
                    }
                    ],
                    chart: {
                        height: 320,
                        type: 'bar',
                    },
                    grid: {
                        borderColor: '#f2f5f7',
                    },
                    plotOptions: {
                        bar: {
                            borderRadius: 5,
                            dataLabels: {
                                position: 'top', // top, center, bottom
                            },
                        }
                    },
                    dataLabels: {
                        enabled: true,
                        formatter: function (val) {
                            return val + "";
                        },
                        offsetY: 20,
                        style: {
                            fontSize: '11px',
                            colors: ["#FFFFFF"]
                        }
                    },
                    colors: ["#845adf", "#c9c9c9"],
                    xaxis: {
                        categories: fecha,
                        position: 'top',
                        axisBorder: {
                            show: false
                        },
                        axisTicks: {
                            show: false
                        },
                        crosshairs: {
                            fill: {
                                type: 'gradient',
                                gradient: {
                                    colorFrom: '#D8E3F0',
                                    colorTo: '#BED1E6',
                                    stops: [0, 100],
                                    opacityFrom: 0.4,
                                    opacityTo: 0.5,
                                }
                            }
                        },
                        tooltip: {
                            enabled: true,
                        },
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
                    yaxis: {
                        axisBorder: {
                            show: false
                        },
                        axisTicks: {
                            show: false,
                        },
                        labels: {
                            show: false,
                            formatter: function (val) {
                                return val + "%";
                            }
                        }

                    },
                    title: {
                        text: 'Evolución Cumplimiento SLA (días)',
                        floating: true,
                        offsetY: 330,
                        align: 'center',
                        style: {
                            color: '#444'
                        }
                    }
                };
            var chart = new ApexCharts(document.querySelector(idElemento), options);
            chart.render();
        }

        function graficoE(datos, idElemento)
        {
                var data = datos;
                var fecha = [];
                var cantidadA = [];
                var cantidadR = [];
                var cantidadV = [];

                for (var i in data) {
                    
                    if( fecha.includes(data[i].fecha_proceso) == false)
                    {
                        fecha.push(data[i].fecha_proceso);  
                    }

                    if(data[i].estado == 'APROBADO')
                    {
                        cantidadA.push(data[i].cantidad); 
                    }else if(data[i].estado == 'RECHAZADO')
                    {
                        cantidadR.push(data[i].cantidad);        
                    }else{
                        cantidadV.push(data[i].cantidad);
                    }
                }

                /* Asegurados Diarios */
                var options = {
                series: [
                    {
                        name: "APROBADO",
                        data: cantidadA
                    },
                    {
                        name: "RECHAZADO",
                        data: cantidadR
                    },
                    {
                        name: "VIGENTE",
                        data: cantidadV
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
                colors: ['#845adf', '#23b7e5' , "#f5b849", "#49b6f5", "#e6533c"],
                dataLabels: {
                    enabled: true,
                },
                stroke: {
                    curve: 'smooth'
                },
                title: {
                    text: 'Estado de Movimientos',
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

        function graficoD(datos, idElemento)
        {
                var data = datos;
                var fecha = [];
                var cantidad = [];
                var cantidad1 = [];

                for (var i in data) {
                    
                    if( fecha.includes(data[i].fecha_proceso) == false)
                    {
                        fecha.push(data[i].fecha_proceso);  
                    }

                    if(data[i].preexistencia == 'SI')
                    {
                        cantidad.push(data[i].cantidad); 
                    }else{
                        cantidad1.push(data[i].cantidad);
                    }
                }

                /* Asegurados Diarios */
                var options = {
                series: [
                    {
                        name: "SI",
                        data: cantidad
                    },
                    {
                        name: "NO",
                        data: cantidad1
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
                    text: 'Preexistencias',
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

        function graficoC(datos, idElemento)
        {
                var data = datos;
                var estado = [];
                var cantidad = [];

                for (var i in data) {
                        cantidad.push(data[i].cantidad); 
                        estado.push(data[i].sla_estado);       
                }

                var options = {
                    series: cantidad,
                    chart: {
                        height: 300,
                        type: 'pie',
                    },
                    colors: ["#845adf", "#23b7e5", "#f5b849", "#49b6f5", "#e6533c"],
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

        function graficoB(datos, idElemento)
        {
                var data = datos;
                var fecha = [];
                var cantidad = [];
                var cantidad1 = [];

                for (var i in data) {
                    if(data[i].tipo_movimiento == 'Alta Titular')
                    {
                        cantidad.push(data[i].cantidad); 
                        fecha.push(data[i].fecha_proceso);       
                    }else{
                        cantidad1.push(data[i].cantidad);
                    }
                }

                /* Asegurados Diarios */
                var options = {
                series: [
                    {
                        name: "Altas Titular",
                        data: cantidad
                    },
                    {
                        name: "Alta Cargas",
                        data: cantidad1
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
                    text: 'Tipo de movimiento',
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

        function grafitoA(datos, idElemento)
        {
            var data = datos;
            var fecha = [];
            var cantidad = [];
            for (var i in data) {
                fecha.push(data[i].fecha_proceso);
                cantidad.push(data[i].cantidad);
            }
            /* Total Movimientos Diarios */
            var options = {
                    series: [
                        {
                            name: "Total Movimientos",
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
                        text: 'Movimientos',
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
                        //,
                        //min: 5,
                        //max: 500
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