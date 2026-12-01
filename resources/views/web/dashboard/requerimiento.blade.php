<x-app-layout>
    <x-slot name="header">
        <div class="border">
            <p class="fw-semibold fs-18 mb-0">Bienvenido al sistema de administración.</p>
            <span class="fs-semibold text-muted">Realice un completo seguimiento de las actividad relacionadas a las Casillas de Requerimientos.</span>
        </div>
    </x-slot>

    <!-- Start::row-1 -->
    <div class="row">
        <div class="col-xxl-12 col-xl-12">
            <div class="row text-center">
                <div class="card custom-card overflow-hidden">
                    <form method="GET" action="{{route('dashboard.requerimientos', $idBandeja)}}">
                        <div class="row text-center py-2">
                            <div class="col-xl-4">
                                <span class="badge ounded-pill bg-outline-success" style="font-size: 13px">Casilla: {{(isset($bandeja->usuario) ? $bandeja->usuario : NULL)}}</span>

                                <span class="badge ounded-pill bg-outline-primary" style="font-size: 13px">Período: {{$periodoActual}}</span>
                            </div>    
                            <div class="col-xl-2">
                                <select class="form-select" name="ib">
                                    @foreach($bandejas as $bandeja)
                                        <option value="{{$bandeja->id}}" @if($bandeja->id == $idBandeja) selected @endif>{{$bandeja->usuario}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-xl-2" wire:ignore>
                                <select class="form-select" name="ac" >
                                    @foreach($periodos as $periodo)
                                        <option value="{{$periodo->periodo}}" @if($periodo->periodo == $periodoActual) selected @endif>{{$periodo->periodo}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-xl-2">
                                <input type="submit" class="btn btn-primary" value=" Filtrar ">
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
                <div class="col-xl-3">
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card custom-card crm-highlight-card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div>
                                            <div class="fw-semibold fs-18 text-fixed-white mb-2">Al día de hoy</div>
                                            <span class="d-block fs-12 text-fixed-white"><span class="op-7">Has respondido</span> <span class="fw-semibold text-warning">{{$porcentajeRespondidoMesActual}}%</span> <span class="op-7"> de los requerimientos</span>.</span>
                                            <span class="d-block fw-semibold mt-1"><a class="text-fixed-white" href="{{url('requerimientos?e=20&b='.$idBandeja.'&p='.$periodoActual)}}"><u>Ver Detalle</u></a></span>
                                        </div>
                                        <div>
                                            <div id="crm-main"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-9">
                    <div class="row">
                        <div class="col-xxl-3 col-lg-3 col-md-6">
                            <div class="card custom-card overflow-hidden">
                                <div class="card-body">
                                    <div class="d-flex align-items-top justify-content-between">
                                        <div>
                                            <span class="avatar avatar-md avatar-rounded bg-primary">
                                                <i class="ti ti-users fs-16"></i>
                                            </span>
                                        </div>
                                        <div class="flex-fill ms-3">
                                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                                <div>
                                                    <p class="text-muted mb-0">Total Requerimientos</p>
                                                    <h4 class="fw-semibold mt-1">{{$totalRecibidoMesActual}}</h4>
                                                </div>
                                                <div id="crm-total-customers"></div>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between mt-1">
                                                <div>
                                                    <a class="text-primary" href="{{url('requerimientos?e=0&b='.$idBandeja.'&p='.$periodoActual)}}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                                </div>
                                                <div class="text-end">
                                                    @php
                                                        $requerimientos = App\Helpers\NumerosHelpers::getPorcentaje($totalRecibidoMesActual, $totalRecibidoMesAnterior);
                                                    @endphp
                                                    <p class="mb-0 text-{{$requerimientos['color']}} fw-semibold">{{$requerimientos['porcentaje']}}%</p>
                                                    <span class="text-muted op-7 fs-11">Este mes</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-3 col-lg-3 col-md-6">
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
                                                    <p class="text-muted mb-0">Total Respondidos</p>
                                                    <h4 class="fw-semibold mt-1">{{$totalRespondidoMesActual}}</h4>
                                                </div>
                                                <div id="crm-total-revenue"></div>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between mt-1">
                                                <div>
                                                    <a class="text-secondary" href="{{url('requerimientos?e=20&b='.$idBandeja.'&p='.$periodoActual)}}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                                </div>
                                                <div class="text-end">
                                                    @php
                                                        $respondidos = App\Helpers\NumerosHelpers::getPorcentaje($totalRespondidoMesActual, $totalRespondidoMesAnterior);
                                                    @endphp
                                                    <p class="mb-0 text-{{$respondidos['color']}} fw-semibold">{{$respondidos['porcentaje']}}%</p>
                                                    <span class="text-muted op-7 fs-11">Este mes</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-3 col-lg-3 col-md-6">
                            <div class="card custom-card overflow-hidden">
                                <div class="card-body">
                                    <div class="d-flex align-items-top justify-content-between">
                                        <div>
                                            <span class="avatar avatar-md avatar-rounded bg-success">
                                                <i class="ti ti-wave-square fs-16"></i>
                                            </span>
                                        </div>
                                        <div class="flex-fill ms-3">
                                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                                <div>
                                                    <p class="text-muted mb-0">Pendientes</p>
                                                    <h4 class="fw-semibold mt-1">{{$totalPendienteMesActual}}</h4>
                                                </div>
                                                <div id="crm-conversion-ratio"></div>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between mt-1">
                                                <div>
                                                    <a class="text-success" href="{{url('requerimientos?e=4&b='.$idBandeja.'&p='.$periodoActual)}}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                                </div>
                                                <div class="text-end">
                                                    <p class="mb-0 text-danger fw-semibold">&nbsp;</p>
                                                    <span class="text-muted op-7 fs-11">&nbsp;</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-3 col-lg-3 col-md-6">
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
                                                    <p class="text-muted mb-0">Tiempo de Respuesta</p>
                                                    <h4 class="fw-semibold mt-1">{{round($tiempoRespuestaMesActual->promedio, 1)}} días</h4>
                                                </div>
                                                <div id="crm-total-deals"></div>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between mt-1">
                                                <div>
                                                    <a class="text-warning"  href="{{url('requerimientos?e=0&b='.$idBandeja.'&p='.$periodoActual)}}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                                </div>
                                                <div class="text-end">
                                                    <p class="mb-0 text-success fw-semibold">&nbsp;</p>
                                                    <span class="text-muted op-7 fs-11">&nbsp;</span>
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
        <div class="col-xl-3">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">Distribución: Total Recibidos</div>
                </div>
                <div class="card-body">
                    <div id="pie-total-recibidos"></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">Distribución: Pendientes</div>
                </div>
                <div class="card-body">
                    <div id="pie-total-pendientes"></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">Cumpliento SLA</div>
                </div>
                <div class="card-body">
                    <div id="pie-cumplimiento"></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">Estados</div>
                </div>
                <div class="card-body">
                    <div id="pie-estados"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-xl-6">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">Subcategorías</div>
                </div>
                <div class="card-body">
                    <div id="barra-subcategoria"></div>
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">Recibidos por Día</div>
                </div>
                <div class="card-body">
                    <div id="column-total-diarios"></div>
                </div>
            </div>
        </div>
    </div>
@push('js')
<script>
$(document).ready(function(){
    graficoDiaHoy("{{$porcentajeRespondidoMesActual}}");
    graficoPie(@json($emailRecibidoUsuarios), "#pie-total-recibidos");
    graficoPie(@json($emailPendienteUsuarios), "#pie-total-pendientes");
    graficoPie(@json($emailCumplimientoSla), "#pie-cumplimiento");
    graficoPie(@json($emailEstados), "#pie-estados");
    graficoColumnas(@json($emailPorDias), "#column-total-diarios");
    graficoBarras(@json($emailSubcategorias), "#barra-subcategoria");
});

function graficoBarras(data, elemento)
{
    var subcategoria = [];
    var cantidad = [];
    for (var i in data) {
        subcategoria.push(capitalizarPrimeraLetra(data[i].subcategoria));
        cantidad.push(data[i].cantidad);
    }
    var options = {
        series: [{
            data: cantidad
        }],
        chart: {
            type: 'bar',
            height: 320
        },
        plotOptions: {
            bar: {
                borderRadius: 6,
                horizontal: true,
            }
        },
        colors: ["#845adf"],
        grid: {
            borderColor: '#f2f5f7',
        },
        dataLabels: {
            enabled: false
        },
        xaxis: {
            categories: subcategoria,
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
            labels: {
                show: true,
                style: {
                    colors: "#8c9097",
                    fontSize: '11px',
                    fontWeight: 600,
                    cssClass: 'apexcharts-yaxis-label',
                },
            }
        }
    };
    var chart = new ApexCharts(document.querySelector(elemento), options);
    chart.render();
}

function graficoColumnas(data, elemento)
{
    var fecha = [];
    var cantidad = [];
    for (var i in data) {
        fecha.push(data[i].fecha.replace("T03:00:00.000000Z", "").replace("T04:00:00.000000Z", ""));
        cantidad.push(data[i].cantidad);
    }
    var options = {
        series: [{
            name: 'Cantidad',
            data: cantidad
        }],
        chart: {
            type: 'bar',
            height: 320
        },
        plotOptions: {
            bar: {
                horizontal: false,
                columnWidth: '80%',
                endingShape: 'rounded'
            },
        },
        grid: {
            borderColor: '#f2f5f7',
        },
        dataLabels: {
            enabled: false
        },
        colors: ["#845adf", "#23b7e5", "#f5b849"],
        stroke: {
            show: true,
            width: 2,
            colors: ['transparent']
        },
        xaxis: {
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
        yaxis: {
            title: {
                text: 'Cantidad',
                style: {
                    color: "#8c9097",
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
            }
        },
        fill: {
            opacity: 1
        },
        tooltip: {
            y: {
                formatter: function (val) {
                    return val;
                }
            }
        }
    };
    var chart = new ApexCharts(document.querySelector(elemento), options);
    chart.render();
}

function graficoPie(data, elemento)
{
    var usuario = [];
    var cantidad = [];
    for (var i in data) {
        usuario.push(data[i].usuario);
        cantidad.push(data[i].cantidad);
    }
    var options = {
        series: cantidad,
        chart: {
            height: 320,
            type: 'pie',
        },
        colors: ["#845adf", "#23b7e5", "#f5b849", "#49b6f5", "#e6533c"],
        labels: usuario,
        legend: {
            position: "bottom"
        },
        dataLabels: {
            dropShadow: {
                enabled: false
            }
        },
    };
    var chart = new ApexCharts(document.querySelector(elemento), options);
    chart.render();
}

function graficoDiaHoy(valor)
{
    var options = {
        chart: {
            height: 127,
            width: 100,
            type: "radialBar",
        },
        series: [valor],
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
    document.querySelector("#crm-main").innerHTML = "";
    var chart = new ApexCharts(document.querySelector("#crm-main"), options);
    chart.render();
}
</script>
@endpush
</x-app-layout>