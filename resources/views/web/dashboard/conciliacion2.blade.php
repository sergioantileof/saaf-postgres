<x-app-layout>
    <x-slot name="header">
        <div class="border">
            <p class="fw-semibold fs-18 mb-0">Bienvenido al sistema de administración.</p>
            <span class="fs-semibold text-muted">Realice un completo seguimiento de las actividad relacionadas a la Recaudación y Conciliación Bancaria.</span>
        </div>
        <div class="btn-list mt-md-0 mt-2" style="border: 1px solid red;">
            <!--
            <button type="button" class="btn btn-primary btn-wave">
                <i class="ri-filter-3-fill me-2 align-middle d-inline-block"></i>Filters
            </button>
            <button type="button" class="btn btn-outline-secondary btn-wave">
                <i class="ri-upload-cloud-line me-2 align-middle d-inline-block"></i>Export
            </button>
            -->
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
                        <div class="col-sm-12 col-md-6 col-lg-2">
                            <select class="form-control"onchange="fn_filtrarGrafico({{ $cobro_id }}, this.value)" id="filtroCtacte">
                                <option value="">Elegir cuenta</option>
                                @foreach($cartolas as $cartola)
                                <option value="{{$cartola->cta_cte}}" @if($cartola->cta_cte == $cta_cte) selected @endif>{{$cartola->cta_cte}}</option>                    
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-12 col-md-6 col-lg-2">
                            <input type="date" name="periodo"  id="filtroFecha" onchange="fn_filtrarGrafico({{ $cobro_id }}, this.value)" class="form-control" placeholder="Ingresa un período">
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
                                            $aseguradosActual = 150;
                                            $aseguradosAnterior = 150;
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
                                                    <a class="text-primary" href="{{ route('deudas.detalle', [$cobro_id, 0]) }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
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
                                            $totalActual = $subnominaActual->polizas;
                                            $totalAnterior = $subnominaAnterior->polizas;
                                            $totalDiferencia = $totalActual - $totalAnterior;
                                            if($subnominaActual->titulares != 0 && $subnominaAnterior->titulares != 0)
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
            </div>
        </div>
        <div class="col-xxl-3 col-xl-12">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card custom-card">
                        <div class="card-header">
                            <div class="card-title">Clasificación de Recaudación:  {{ $periodoActual }}</div>
                        </div>
                        <div class="card-body">
                            <div id="pie-chart-clasificacion-actual"></div>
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
                            <div class="card-title">Recaudación Diaria (Registros)</div>
                        </div>
                        <div class="card-body">
                            <div id="line-chart-recaudacion-cantidad-diaria"></div>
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
    <div class="row">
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
    </div>
    <div class="row">
        <div class="col-xxl-12 col-xl-12">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card custom-card">
                        <div class="card-header">
                            <div class="card-title">Recaudación Cartera</div>
                        </div>
                        <div class="card-body">
                            <div id="line-chart-recaudacion-cartera"></div>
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
            graficoE(@json($recaudacionCartera), "#line-chart-recaudacion-cartera");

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

        function graficoE(datos, idElemento){

            var data = datos;
            var periodo = [];
            var total = [];
            var abono = [];

            for (var i in data)
            {
                periodo.push(data[i].periodo);  
                total.push(data[i].total); 
                abono.push(data[i].abono);
            }

                /* stacked column chart */
            var options = {
                series: [
                    {
                        name: "Total",
                        data: total
                    },
                    {
                        name: "Abono",
                        data: abono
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
                var cantidadA = [];
                var cantidadR = [];
                var cantidadV = [];

                for (var i in data) {
                    
                    if( fecha.includes(data[i].fecha) == false)
                    {
                        fecha.push(data[i].fecha);  
                    }

                    if(data[i].estado_id == '4')
                    {
                        cantidadA.push(data[i].cantidad); 
                    }else if(data[i].estado_id == '11')
                    {
                        cantidadR.push(data[i].cantidad);        
                    }else{
                        if(data[i].cantidad > 0)
                        {
                            cantidadV.push(data[i].cantidad);
                        }else{
                            cantidadV.push("0");                            
                        }

                    }
                }

                /* Asegurados Diarios */
                var options = {
                series: [
                    {
                        name: "Pendiente",
                        data: cantidadA
                    },
                    {
                        name: "Ingresado",
                        data: cantidadR
                    },
                    {
                        name: "Gestionado",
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
                        clasificacion.push(data[i].clasificacion);       
                }

                var options = {
                    series: cantidad,
                    chart: {
                        height: 300,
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