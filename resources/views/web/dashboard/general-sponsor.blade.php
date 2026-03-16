<x-app-layout>
    <x-slot name="header">
        <div class="border">
            <p class="fw-semibold fs-18 mb-0">Bienvenido al sistema de administración.</p>
            <span class="fs-semibold text-muted">Realice un completo seguimiento de las actividad relacionadas a Movimientos Colectivos.</span>
        </div>
        <div class="btn-list mt-md-0 mt-2">
        </div>
    </x-slot>

     {{-- @livewire('graficos.generales.sponsor')  --}}

    <div class="row">
        <div class="col-xxl-12 col-xl-12">
            <div class="row text-center">
                <div class="card custom-card overflow-hidden">
                    <form method="GET" action="{{route('dashboard.general.sponsor')}}">
                        <div class="row text-center py-2">
                            <div class="col-xl-2">
                                <select name="periodo" class="form-select">
                                    @foreach($periodos as $periodo)
                                        <option value="{{$periodo->periodo}}">{{$periodo->periodo}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-xl-2">
                                <button type="submit" class="btn btn-primary btn-wave">
                                    <i class="ri-filter-3-fill me-2 align-middle d-inline-block"></i>Filtrar
                                </button>
                            </div>
                            <div class="col-xl-8">
                                &nbsp;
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
                            <span class="badge ounded-pill bg-outline-success" style="font-size: 13px">
                                Periodo Actual:  {{$periodoInicio}} al {{$periodoFinal}}
                            </span>
                        </div>
                        <div class="col-xl-3">
                            <span class="badge ounded-pill bg-outline-warning" style="font-size: 13px">
                                Periodo Anterior:  {{$periodoInicioAnterior}} al {{$periodoFinalAnterior}}
                            </span>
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
                        <div class="col-xxl-2 col-lg-3 col-md-2">
                            <div class="card custom-card crm-highlight-card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div>
                                            <div class="fw-semibold fs-18 text-fixed-white mb-2">Objetivo</div>
                                            <span class="d-block fs-12 text-fixed-white"><span class="op-7">Llevas un avance del</span> <span class="fw-semibold text-warning">{{$porcentajeAvance}}%</span></span>.</span>
                                            <span class="d-block fw-semibold mt-1 d-md-none"><a class="text-fixed-white" href="javascript:void(0);"><u>Ingresar Aquí</u></a></span>
                                        </div>
                                        <div>
                                            <div id="pie-avance-objetivo"></div>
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
                                            <span class="avatar avatar-md avatar-rounded bg-primary">
                                                <i class="ti ti-users fs-16"></i>
                                            </span>
                                        </div>
                                        @php
                                            $class = "text-success";
                                            $signo = "+";
                                            if($matrizResmen['cantidad'] != 0 && $matrizResmenAnterior['cantidad'] != 0)
                                            {
                                                $cantidadPorcentaje = round((($matrizResmen['cantidad'] - $matrizResmenAnterior['cantidad']) / $matrizResmen['cantidad'])*100, 2);
                                            }else{
                                                $cantidadPorcentaje = 0;
                                            }
                                            if($cantidadPorcentaje < 0)
                                            {
                                                $class = "text-danger";
                                                $signo = "";
                                            }
                                        @endphp
                                        <div class="flex-fill ms-3">
                                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                                <div>
                                                    <p class="text-muted mb-0">Registros Procesados</p>
                                                    <h4 class="fw-semibold mt-1">
                                                        {{number_format($matrizResmen['cantidad'], 0, ',', '.') }}
                                                    </h4>
                                                </div>
                                                <div id="crm-total-customers"></div>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between mt-1">
                                                <div class="d-md-none">
                                                    <a class="text-primary" href="#">
                                                        Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i>
                                                    </a>
                                                </div>
                                                <div class="text-end">
                                                    <p class="mb-0 {{$class}} fw-semibold">
                                                        {{$signo}}{{$cantidadPorcentaje}}%
                                                    </p>
                                                     <span class="text-muted op-7 fs-11">
                                                        Mes anterior: 
                                                        {{number_format($matrizResmenAnterior['cantidad'], 0, ',', '.') }}
                                                    </span>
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
                                            if($matrizResmen['total'] != 0 && $matrizResmenAnterior['total'] != 0)
                                            {
                                                $totalPorcentaje = round((($matrizResmen['total'] - $matrizResmenAnterior['total']) / $matrizResmen['total'])*100, 2);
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
                                                    <p class="text-muted mb-0">Total</p>
                                                    <h4 class="fw-semibold mt-1">
                                                        {{number_format($matrizResmen['total'], 0, ',', '.')}}
                                                    </h4>
                                                </div>
                                                <div id="crm-total-revenue"></div>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between mt-1">
                                                <div class="d-md-none">
                                                    <a class="text-secondary" href="#">
                                                        Ver Detalle <i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i>
                                                    </a>
                                                </div>
                                                <div class="text-end">
                                                    <p class="mb-0 {{$class}} fw-semibold">
                                                        {{$signo}}{{$totalPorcentaje}}%
                                                    </p>
                                                     <span class="text-muted op-7 fs-11">
                                                        Mes anterior: 
                                                        {{number_format($matrizResmenAnterior['total'], 0, ',', '.') }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-2 col-lg-3 col-md-2">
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
                                            if($matrizResmen['asegurados'] != 0 && $matrizResmenAnterior['asegurados'] != 0)
                                            {
                                                $aseguradosPorcentaje = round((($matrizResmen['asegurados'] - $matrizResmenAnterior['asegurados']) / $matrizResmen['asegurados'])*100, 2);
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
                                                    <p class="text-muted mb-0">Asegurados</p>
                                                    <h4 class="fw-semibold mt-1">
                                                        {{number_format($matrizResmen['asegurados'], 0, ',', '.')}}
                                                    </h4>
                                                </div>
                                                <div id="crm-conversion-ratio"></div>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between mt-1">
                                                <div class="d-md-none">
                                                    <a class="text-success" href="#">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                                </div>
                                                <div class="text-end">
                                                    <p class="mb-0 {{$class}} fw-semibold">
                                                        {{$signo}}{{$aseguradosPorcentaje}}%
                                                    </p>
                                                    <span class="text-muted op-7 fs-11">
                                                        Mes anterior: 
                                                        {{number_format($matrizResmenAnterior['asegurados'], 0, ',', '.') }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-2 col-lg-3 col-md-2">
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
                                            if($matrizResmen['polizas'] != 0 && $matrizResmenAnterior['polizas'] != 0)
                                            {
                                                $polizasPorcentaje = round((($matrizResmen['polizas'] - $matrizResmenAnterior['polizas']) / $matrizResmen['polizas'])*100, 2);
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
                                                    <p class="text-muted mb-0">Pólizas</p>
                                                    <h4 class="fw-semibold mt-1">
                                                        {{number_format($matrizResmen['polizas'], 0, ',', '.')}}
                                                    </h4>
                                                </div>
                                                <div id="crm-total-deals"></div>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between mt-1">
                                                <div class="d-md-none">
                                                    <a class="text-warning" href="#">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                                </div>
                                                <div class="text-end">
                                                    <p class="mb-0 {{$class}} fw-semibold">
                                                        {{$signo}}{{$polizasPorcentaje}}
                                                        %
                                                    </p>
                                                    <span class="text-muted op-7 fs-11">
                                                        Mes anterior: 
                                                        {{number_format($matrizResmenAnterior['polizas'], 0, ',', '.') }}
                                                    </span>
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
        @livewire('graficos.generales.sponsor.grafico1', ['periodoInicio' => $periodoInicio, 'periodoFinal' => $periodoFinal, 'nominasCantidad' => $nominasCantidad, 'indice' => 1], key(1)) 
        @livewire('graficos.generales.sponsor.grafico2', ['periodoInicio' => $periodoInicio, 'periodoFinal' => $periodoFinal, 'nominasCantidad' => $nominasCantidad, 'indice' => 2], key(2)) 
    </div>
    <div class="row">
        @livewire('graficos.generales.sponsor.tabla1', ['nominas' => $nominas, 'nominasEstados' => $nominasEstados], key(3)) 
        @livewire('graficos.generales.sponsor.tabla2', ['subnominas' => $subnominas], key(4))         
    </div>    
    @push('js')
        <script>
            $(document).ready(function(){
                graficoCirculo({{$porcentajeAvance}}, "#pie-avance-objetivo")
            });

        //Actualizado
        function graficoPIE(datos, idElemento, alto, colores, titulo, tituloX, tituloY, tipo)
        {
            var options = {
                series: datos.cantidad,
                chart: {
                    height: alto,
                    type: 'pie',
                },
                colors: colores,
                labels: datos.campo,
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

        function graficoLINEBAR(datos, idElemento, alto, colores, titulo, tituloX, tituloY, tipo)
        {
            var options = {
                    series: [
                        {
                            name: titulo,
                            data: datos.cantidad
                        }
                    ],
                    chart: {
                        height: alto,
                        type: tipo,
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
                    colors: colores,
                    dataLabels: {
                        enabled: true,
                    },
                    stroke: {
                        curve: 'smooth'
                    },
                    title: {
                        text: titulo,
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
                        categories: datos.campo,
                        title: {
                            text: tituloX,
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
                            text: tituloY,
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
        </script>
    @endpush     
</x-app-layout>