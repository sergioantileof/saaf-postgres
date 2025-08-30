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
                    <form method="GET" action="{{route('dashboard.sponsor', $cobro_id)}}">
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
        @foreach($graficos as $g => $grafico)
            @livewire('graficos.grafico-template', 
                        [
                            'graficoId' => $grafico->id,
                            'tipografico' => $grafico->tipo,
                            'periodo' => $periodoAct,
                            'cobroId' => $cobro_id, 
                            'labelId' => 'grafico'.$grafico->id, 
                            'titulo' => $grafico->titulo,
                            'tituloX' => $grafico->tituloX,
                            'tituloY' => $grafico->tituloY,
                            'espacio' => $grafico->espacio,
                            'alto' => $grafico->alto,
                            'colorString' => $grafico->colores
                        ], 
                        key($g))
        @endforeach
    </div>
    @push('js')
        <script>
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
        </script>
    @endpush
</x-app-layout>