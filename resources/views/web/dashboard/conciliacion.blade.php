<x-app-layout>
    <x-slot name="header">
        <div class="border">
            <p class="fw-semibold fs-18 mb-0">Bienvenido al sistema de administración {{session('fecha')}}.</p>
            <span class="fs-semibold text-muted">Realice un completo seguimiento de las actividad relacionadas a las Transacciones Conciliadas.</span>
        </div>
        <div class="btn-list mt-md-0 mt-2">
        </div>
    </x-slot>
    <div class="row">
        <div class="col-xxl-12 col-xl-12">
            <div class="row text-center">
                <div class="card custom-card overflow-hidden">
                    <form method="GET" action="{{route('dashboard.conciliacion', $cobro_id)}}">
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
        @livewire('graficos.conciliacion.resumen', ['cobroId' => $cobro_id, 'fecha' => $fecha], key(0))
    </div>
    <div class="row">
        <!-- Cantidad Transacciones por Día -->
        @livewire('graficos.conciliacion.grafico1', ['cobroId' => $cobro_id, 'fecha' => $fecha], key(1))

        <!-- Total Transacciones por Día -->
        @livewire('graficos.conciliacion.grafico3', ['cobroId' => $cobro_id, 'fecha' => $fecha], key(2))
        
        <!-- Cantidad Transacciones por Día y Estado -->
        @livewire('graficos.conciliacion.grafico4', ['cobroId' => $cobro_id, 'fecha' => $fecha], key(4))

        <!-- Distribución Tipo Transacción -->
        @livewire('graficos.conciliacion.grafico5', ['cobroId' => $cobro_id, 'fecha' => $fecha], key(5))

        <!-- Facturas del día AAAA-MM-DD -->
        @livewire('graficos.conciliacion.grafico2', ['cobroId' => $cobro_id, 'fecha' => $fecha], key(3))

        <!-- Transacciones por Fecha ($) -->
        @livewire('graficos.conciliacion.grafico6', ['cobroId' => $cobro_id, 'fecha' => $fecha], key(6))   

        <!-- Transacciones por Fecha (q) -->
        @livewire('graficos.conciliacion.grafico7', ['cobroId' => $cobro_id, 'fecha' => $fecha], key(6))           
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
                    type: tipo,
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
                plotOptions: {
                    pie: {
                        expandOnClick: true,
                        donut: {
                            labels: {
                                show: true,
                                name: {
                                    show: true,
                                    fontSize: '22px',
                                    fontFamily: 'Helvetica, Arial, sans-serif',
                                    fontWeight: 600,
                                    color: undefined,
                                    offsetY: -10,
                                    formatter: function (val) {
                                        return val
                                    }
                                },                                
                                value: {
                                    show: true,
                                    fontSize: '16px',
                                    fontFamily: 'Helvetica, Arial, sans-serif',
                                    fontWeight: 400,
                                    color: undefined,
                                    offsetY: 16,
                                    formatter: function (val) {
                                        return new Intl.NumberFormat().format(val);
                                    }
                                },
                                total: {
                                    showAlways: false,
                                    show: true,
                                    label: 'Total',
                                    fontSize: '20px',
                                    fontWeight: 600,
                                    color: '#373d3f',
                                    formatter: function(val){
                                        var tot = 0;
                                        var totales = val.globals.seriesTotals;
                                        for (let i = 0; i < totales.length; i++)
                                        {
                                            tot = tot + totales[i]*1;
                                        }
                                        return new Intl.NumberFormat().format(tot);
                                    }
                                }
                            }
                        }
                    }
                },
                title: {
                    text: titulo,
                    align: 'center',
                    style: {
                        fontSize: '18px',
                        fontWeight: 'bold',
                        color: '#8c9097'
                    },
                },                
                responsive: [{
                    breakpoint: 480,
                    options: {
                        chart: {
                            width: 200
                        },
                        legend: {
                            position: 'bottom'
                        }
                    }
                }]                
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
                            show: true
                        }
                    },
                    colors: colores,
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
                    dataLabels: {
                        enabled: true,
                    },
                    stroke: {
                        curve: 'smooth'
                    },
                    title: {
                        text: titulo,
                        align: 'center',
                        style: {
                            fontSize: '18px',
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
                                fontSize: '13px'
                            }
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
                            minHeight: 50,
                            maxHeight: 200,
                            style: {
                                colors: "#f2f5f7",
                                fontSize: '13px',
                                fontWeight: 500,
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
                                fontSize: '13px',
                                fontWeight: 500,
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

        function graficoBARCOMB(datos, idElemento, alto, colores, titulo, tituloX, tituloY, tipo)
        {
            /* stacked column chart */
            var options = {
                series: datos.datos,
                chart: {
                    type: tipo,
                    height: alto,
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
                colors: colores,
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
                title: {
                    text: titulo,
                    align: 'center',
                    style: {
                        fontSize: '18px',
                        fontWeight: 'bold',
                        color: '#8c9097'
                    },
                },                
                plotOptions: {
                    bar: {
                        horizontal: false,
                    },
                },
                dataLabels: {
                        enabled: true,
                        formatter: function(val){
                            return new Intl.NumberFormat().format(val);
                        },
                        offsetY: 0,
                        style: {
                            fontSize: '13px'
                        }
                }, 
                xaxis: {
                    type: 'text',
                    categories: datos.categorias,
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
                        minHeight: 50,
                        maxHeight: 200,
                        style: {
                            colors: "#8c9097",
                            fontSize: '13px',
                            fontWeight: 500,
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
                            fontSize: '13px',
                            fontWeight: 500,
                            cssClass: 'apexcharts-yaxis-label',
                        },
                    }
                    //,
                    //min: 5,
                    //max: 500
                }
            };
            var chart = new ApexCharts(document.querySelector(idElemento), options);
            chart.render();
        }
        </script>
    @endpush
</x-app-layout>