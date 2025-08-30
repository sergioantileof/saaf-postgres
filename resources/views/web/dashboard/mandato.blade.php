<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="fw-semibold fs-18 mb-0">Bienvenido al sistema de administración.</p>
            <span class="fs-semibold text-muted">Realice un completo seguimiento de las actividad relacionadas a las Nóminas.</span>
        </div>
    </x-slot>
    <div class="row">
        <div class="col-xxl-12 col-xl-12">
            <div class="row text-center">
                <div class="card custom-card overflow-hidden">
                    <div class="row text-center py-2">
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
                                                <i class="ti ti-wallet fs-16"></i>
                                            </span>
                                        </div>
                                        @php
                                            $class = "text-success";
                                            $signo = "+";
                                            $polizasActual = (isset($subnominaUltima->polizas)) ? $subnominaUltima->polizas : 0;
                                            $polizasAnterior = (isset($subnominaAnterior->polizas)) ? $subnominaAnterior->polizas : 0;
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
                                                    <p class="text-muted mb-0">Socios</p>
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
                                        @php
                                            $class = "text-success";
                                            $signo = "+";
                                            $totalActual = (isset($subnominaUltima->total)) ? $subnominaUltima->total : 0;
                                            $totalAnterior = (isset($subnominaAnterior->total)) ? $subnominaAnterior->total : 0;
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
                                                    <p class="text-muted mb-0">Total</p>
                                                    <h4 class="fw-semibold mt-1">{{ number_format($totalActual, 0, ',', '.') }}</h4>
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
                                                    <p class="text-muted mb-0">Días Promedio Activación</p>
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
                        <div class="col-xxl-3 col-lg-3 col-md-4">
                            <div class="card custom-card overflow-hidden">
                                <div class="card-body">
                                    <div class="d-flex align-items-top justify-content-between">
                                        <div>
                                            <span class="avatar avatar-md avatar-rounded bg-secondary">
                                                <i class="ti ti-briefcase fs-16"></i>
                                            </span>
                                        </div>
                                        @php
                                            $tiempoPromedioRechazado = (isset($tiempoRespuestaRechazado)) ? $tiempoRespuestaRechazado->promedio : NULL;
                                        @endphp
                                        <div class="flex-fill ms-3">
                                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                                <div>
                                                    <p class="text-muted mb-0">Días Promedio Rechazos</p>
                                                    <h4 class="fw-semibold mt-1">{{number_format($tiempoPromedioRechazado, 1, ',', '.')}} días</h4>
                                                </div>
                                                <div id="crm-total-deals"></div>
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
                                                    <p class="mb-0 fw-semibold">&nbsp;</p>
                                                    <span class="text-muted op-7 fs-11">Mes anterior: {{number_format($tiempoPromedioRechazado, 1, ',', '.')}} días</span>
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
        $cantidad = $estadosHistoricoPorPeriodo->count();
        $col = ($cantidad<=15) ? "6" : "12";
    @endphp
    <div class="row">
        <div class="col-xl-{{$col}}">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">Cantidad Diaria</div>
                </div>
                <div class="card-body">
                    <div id="evolucion-prima"></div>
                </div>
            </div>
        </div>
        <div class="col-xl-{{$col}}">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">Evolución por Estados</div>
                </div>
                <div class="card-body">
                    <div id="evolucion-por-estados"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-xl-4">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">Distribución Estados ({{$periodoActual}})</div>
                </div>
                <div class="card-body">
                    <div id="pie-estados-mes-actual"></div>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">Distribución Estados ({{$periodoAnterior}})</div>
                </div>
                <div class="card-body">
                    <div id="pie-estados-mes-anterior"></div>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">Distribución Estados Histórico</div>
                </div>
                <div class="card-body">
                    <div id="pie-estados-mes-historico"></div>
                </div>
            </div>
        </div>
    </div>
    @push('js')
        <script>
        $(document).ready(function(){
            graficoA(@json($subnominas), "#evolucion-prima");
            graficoB(@json($estadosHistoricoPorPeriodo), "#evolucion-por-estados");
            graficoC(@json($estadosMesActual), "#pie-estados-mes-actual", "evento");
            graficoC(@json($estadosMesAnterior), "#pie-estados-mes-anterior", "evento");
            graficoC(@json($estadosHistorico), "#pie-estados-mes-historico", "evento");

        });

        function fn_filtrarGrafico(cobro_id, value)
        {
            window.location.href = route('dashboard.mandato',[cobro_id]) + "?p="+value;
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
                    cantidadEP.push(data[i].enproceso);
                    cantidadAC.push(data[i].aceptado);
                    cantidadRE.push(data[i].rechazado); 
                }

                /* Asegurados Diarios */
                var options = {
                series: [
                    {
                        name: "En Proceso",
                        data: cantidadEP
                    },
                    {
                        name: "Rechazado",
                        data: cantidadRE
                    },
                    {
                        name: "Aceptado",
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
                    text: 'Estados',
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
                        events: {
                            dataPointSelection: function(event, chartContext, opts) {
                                var serie = opts.w.config.series[opts.dataPointIndex];
                                var label = opts.w.config.labels[opts.dataPointIndex];

                                console.log(opts.w.config.series[opts.dataPointIndex]);
                                console.log(opts.w.config.labels[opts.dataPointIndex]);

                                Swal.fire({
                                    title: "<strong>Mostrando el Label: <u>"+label+"</u></strong>",
                                    icon: "info",
                                    html: `
                                        You can use <b>bold text</b>,
                                        <a href="#" autofocus>links</a>,
                                        and other HTML tags
                                    `,
                                    showCloseButton: true,
                                    showCancelButton: true,
                                    focusConfirm: false,
                                    confirmButtonText: `<i class="fa fa-thumbs-up"></i> Great!`,
                                    confirmButtonAriaLabel: "Thumbs up, great!",
                                    cancelButtonText: `<i class="fa fa-thumbs-down"></i>`,
                                    cancelButtonAriaLabel: "Thumbs down"
                                });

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
                    colors: ['#845adf', '#23b7e5'],
                    dataLabels: {
                        enabled: true,
                    },
                    stroke: {
                        curve: 'smooth'
                    },
                    title: {
                        text: 'Cantidad por Día',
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
                            text: 'Prima $',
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
                        height: 300,
                        type: 'pie',
                        events: {
                            dataPointSelection: function(event, chartContext, opts){
                                var serie = opts.w.config.series[opts.dataPointIndex];
                                var label = opts.w.config.labels[opts.dataPointIndex];
                                $.ajax({
                                    type: "GET",
                                    url: route('api.graficos.detalle.evento', [label, nombre]),
                                    data: { 'label': label},
                                    cache: false,
                                    success: function(response) {
                                        Swal.fire({
                                            title: "Evento: <strong>"+label.toUpperCase()+"</strong>",
                                            width: 950,
                                            html: generarTable(response),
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
                    //colors: ["#845adf", "#23b7e5", "#f5b849", "#49b6f5", "#e6533c", "#a7f242", "#748cab", "#894ea9", "#e2f242"],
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
        </script>
    @endpush
</x-app-layout>