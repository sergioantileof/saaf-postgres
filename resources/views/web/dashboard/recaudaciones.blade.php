<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="fw-semibold fs-18 mb-0">Bienvenido al sistema de administración.</p>
            <span class="fs-semibold text-muted">Realice un completo seguimiento de las actividad relacionadas a la Cobranza y Recaudación.</span>
        </div>
    </x-slot>

    @livewire('graficos.recaudaciones.recaudacion-actual')
    @livewire('graficos.recaudaciones.recaudacion-global')

    @push('js')
        <script>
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
                return chart;
            }

            function graficoLINEBAR(datos, idElemento, alto, colores, titulo, tituloX, tituloY, tipo, agrupar)
            {
                var options = {
                        series: datos.series,
                        chart: {
                            height: alto,
                            type: tipo,
                            stacked: agrupar,
                            //stackType: '100%',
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
                        plotOptions: {
                            bar: {
                            horizontal: false,
                            borderRadius: 10,
                            borderRadiusApplication: 'end', // 'around', 'end'
                            borderRadiusWhenStacked: 'last', // 'all', 'last'
                            dataLabels: {
                                total: {
                                enabled: true,
                                style: {
                                    fontSize: '12px',
                                    fontWeight: 400,
                                },
                                },
                            },
                            },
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
                return chart;
            }

            function graficoLINEBAR_DUO(datos, idElemento, alto, colores, titulo, tituloX, tituloY, tipo)
            {

                var options = {
                        series: datos.series,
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
                        stroke: {
                            curve: 'smooth',
                            width: [2, 2] // Ancho de línea para columna y línea respectivamente
                        },
                        fill: {
                            type: 'solid', // / gradient, solid, pattern, image
                        },
                        grid: {
                            borderColor: '#f2f5f7',
                        },
                        markers: {
                            size: 1,
                            //colors: ['#F44336', '#E91E63', '#9C27B0']
                        },
                        dataLabels: {
                            enabled: true,
                            formatter: function (val, seriesIndex, dataPointIndex)
                            {
                                if(seriesIndex.seriesIndex == 0)
                                {
                                    valor = val.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                                }else{
                                    valor = Math.round(val / 1000000, 0).toLocaleString('es-ES') + ' MM';
                                }
                                return valor;
                            },
                            offsetY: 0,
                            style: {
                                fontSize: '13px'
                            },
                            style: {
                                colors: ['#999999', '#FFFFFF']
                            }                        
                        },                    
                        xaxis: {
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
                                    colors: "#f2f5f7",
                                    fontSize: '13px',
                                    fontWeight: 500,
                                    cssClass: 'apexcharts-xaxis-label',
                                },
                            },
                        },
                        yaxis: [
                            {
                                axisTicks: { show: true },
                                axisBorder: { show: true, color: '#CCCCCC' },
                                labels: { style: { colors: '#CCCCCC' } },
                                title: { text: "Cantidad", style: { color: '#CCCCCC' } },
                            },
                            {
                                opposite: true, // Eje secundario a la derecha
                                axisTicks: { show: true },
                                axisBorder: { show: true, color: '#CCCCCC' },
                                labels: { style: {colors: '#CCCCCC', fontSize: '13px', fontWeight: 500, cssClass: 'apexcharts-yaxis-label'}},
                                title: { text: "Monto (MM)", style: { color: '#CCCCCC' } },
                            },
                        ],                    
                        tooltip: {
                            shared: true,
                            intersect: false
                        }
                    };
                var chart = new ApexCharts(document.querySelector(idElemento), options);
                chart.render();
                return chart;
            }         
        </script>
    @endpush
</x-app-layout>