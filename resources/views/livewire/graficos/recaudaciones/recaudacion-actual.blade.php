<div>
    <div class="row border">
        <div class="card custom-card">
            <div class="card-header">
                <div class="col-xl-12 text-left">
                    <h5>
                        Recaudación Mes Actual
                    </h5>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="card custom-card">
            <div class="card-header">
                <div class="col-xl-2">
                    <label for="nomina" class="form-label">Nómina</label>
                    <select class="form-select" wire:model.live="nomina">
                        <option value="">Elegir...</option>
                        @foreach($nominas as $nomina)
                        <option value="{{$nomina->id}}">{{ucwords($nomina->titulo)}}</option>                                    
                        @endforeach
                    </select>
                </div>
                <div class="col-xl-2">
                    <label for="periodoInicio" class="form-label">Periodo</label>
                    <select class="form-select" wire:model.live="periodoInicio">
                        <option value="">Elegir...</option>
                        @foreach($periodos as $periodo)
                        <option value="{{$periodo->periodo}}">{{ucwords($periodo->periodo)}}</option>                                    
                        @endforeach
                    </select>                    
                </div>
                <div class="col-xl-2">
                    <button type="button" class="btn btn-primary-light m-2 mt-4" wire:click="actualizar" wire:target="actualizar" wire:loading.class="opacity-50" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="actualizar">Actualizar</span>
                        <span wire:loading wire:target="actualizar">Actualizando</span>            
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="row border">
        <div class="col-12 my-3 py-2 text-center bg-white" style="height: 100px;" wire:loading="boot">
            <h5 class="text-success pt-3">
                Actualizando y generando gráficos de efectividad
            </h5>
        </div>
    </div>

    <div class="row my-1" wire:loading.remove="boot">
        
        <div class="col-sm-12 col-md-12 col-xl-4">
            <div class="card custom-card h-100">
                <div class="card-header">
                    <div class="card-title">Efectividad del Mes por Nómina</div>
                </div>
                <div class="card-body">
                    <div wire:ignore id="grafico-efectividad-agrupada"></div>
                </div>
            </div>
        </div>
        
        <div class="col-sm-12 col-md-12 col-xl-4">
            <div class="card custom-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div style="text-align: center;">
                            <h4 class="mb-0 lh-1" style="text-align: center;">Comparación de Efectividad</h4>
                        </div>
                    </div>
                    <ul class="mb-0 pt-3 list-unstyled">
                        <li class="mb-0" style="text-align: left;">
                            <div class="row">
                                <div class="col-4 py-2 border fs-13 text-left"><h6>Medio de Recaudación</h6></div>
                                <div class="col-3 py-2 border fs-13"><strong>{{\Carbon\Carbon::parse($periodoInicio)->format("m-Y")}}</strong></div>
                                <div class="col-3 py-2 border fs-13"><strong>{{\Carbon\Carbon::parse($periodoInicioAnterior)->format("m-Y")}}</strong></div>
                                <div class="col-2 py-2 border fs-13"><h6>Var</h6></div>
                            </div>
                        </li>                    
                        @foreach($nominasEfectividadActual as $nominaId => $efectividadActual)
                        <li class="mb-0" style="text-align: left;">
                            @php
                                $porcentajeAnterior = (!empty($nominasEfectividadAnterior)) ? $nominasEfectividadAnterior[$nominaId]["efectividad"] : 0;
                                $porcentajeActual = $efectividadActual["efectividad"];
                                $variacion = round(($porcentajeActual - $porcentajeAnterior), 2);
                                $icono = ($porcentajeActual <= $porcentajeAnterior) ? "down" : "up";
                                $color = ($porcentajeActual <= $porcentajeAnterior) ? "danger" : "success";
                            @endphp
                            <div class="row">
                                <div class="col-4 py-2 border text-left"><h6>{{$efectividadActual["titulo"]}}</h6></div>
                                <div class="col-3 py-2 border fs-13"><i class="ti ti-trending-{{$icono}} fs-16 text-{{$color}}"></i> {{$porcentajeActual}}%</div>
                                <div class="col-3 py-2 border fs-13">{{$porcentajeAnterior}}%</div>
                                <div class="col-2 py-2 border fs-13"><span class="text-{{$color}}">{{$variacion}}%</span></div>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-sm-12 col-md-12 col-xl-4">
            <div class="card custom-card h-100">
                <div class="card-header">
                    <div class="card-title">Efectividad Mes Anterior por Nómina</div>
                </div>
                <div class="card-body">
                    <div wire:ignore id="grafico-efectividad-agrupada-anterior"></div>
                </div>
            </div>
        </div>        
    </div>

    @push('js')
        <script>
            document.addEventListener('livewire:init', () => {

                var datos = @json($graficoEfectividadAgrupada);
                var options = {
                    series: datos.series,
                    chart: {
                        height: 500,
                        type: 'radialBar',
                        offsetX: 0 
                    },
                    plotOptions: {
                        radialBar: {
                            offsetY: 0,
                            startAngle: 0,
                            endAngle: 360,
                            hollow: {
                                margin: 15,
                                size: '40%',
                                background: 'transparent',
                                image: undefined,
                            },
                            dataLabels: {
                                name: {
                                    show: true,
                                },
                                value: {
                                    show: true,
                                }
                            }
                        }
                    },
                    colors: @json($colores),
                    labels: datos.categorias,
                    legend: {
                        show: true,
                        floating: true,
                        fontSize: '11px',
                        position: 'bottom',
                        labels: {
                            useSeriesColors: true,
                        },
                        markers: {
                            size: 0
                        },
                        formatter: function (seriesName, opts) {
                            return seriesName + ":  " + opts.w.globals.series[opts.seriesIndex] + "%"
                        },
                        itemMargin: {
                            vertical: 3
                        }
                    },
                    responsive: [{
                        breakpoint: 480,
                        options: {
                            legend: {
                                show: false
                            }
                        }
                    }]
                };

                var chartA = new ApexCharts(document.querySelector("#grafico-efectividad-agrupada"), options);
                chartA.render();    

                Livewire.on('grafico-efectividad-agrupada', (event) => {
                    series = (event.datos.series === null) ? [] : event.datos.series;
                    categorias = (event.datos.categorias === null) ? [] : event.datos.categorias;
                    chartA.updateSeries(series);
                    chartA.updateOptions({labels: categorias});
                });


                var datosB = @json($graficoEfectividadAgrupadaAnterior);
                var options = {
                    series: datosB.series,
                    chart: {
                        height: 500,
                        type: 'radialBar',
                        offsetX: 0 
                    },
                    plotOptions: {
                        radialBar: {
                            offsetY: 0,
                            startAngle: 0,
                            endAngle: 360,
                            hollow: {
                                margin: 15,
                                size: '40%',
                                background: 'transparent',
                                image: undefined,
                            },
                            dataLabels: {
                                name: {
                                    show: true,
                                },
                                value: {
                                    show: true,
                                },
                            }
                        }
                    },
                    colors: @json($colores),
                    labels: datosB.categorias,
                    legend: {
                        show: true,
                        floating: true,
                        fontSize: '11px',
                        position: 'bottom',
                        labels: {
                            useSeriesColors: true,
                        },
                        markers: {
                            size: 0
                        },
                        formatter: function (seriesName, opts) {
                            return seriesName + ":  " + opts.w.globals.series[opts.seriesIndex] + "%"
                        },
                        itemMargin: {
                            vertical: 3
                        }
                    },
                    responsive: [{
                        breakpoint: 480,
                        options: {
                            legend: {
                                show: false
                            }
                        }
                    }]
                };

                var chartB = new ApexCharts(document.querySelector("#grafico-efectividad-agrupada-anterior"), options);
                chartB.render();    

                Livewire.on('grafico-efectividad-agrupada-anterior', (event) => {
                    series = (event.datos.series === null) ? [] : event.datos.series;
                    categorias = (event.datos.categorias === null) ? [] : event.datos.categorias;
                    chartB.updateSeries(series);
                    chartB.updateOptions({labels: categorias});
                });                
          
            }); 
        </script>
    @endpush
</div>