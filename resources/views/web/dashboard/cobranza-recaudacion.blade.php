<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="fw-semibold fs-18 mb-0">Bienvenido al sistema de administración.</p>
            <span class="fs-semibold text-muted">Realice un completo seguimiento de las actividad relacionadas a las Nóminas.</span>
        </div>
    </x-slot>


    @livewire('graficos.cobranza-recaudacion.buscador', [
        'periodos' => $periodos, 
        'titulo' => $nomina->titulo, 
        'cobroId' => $cobro_id, 
        'periodoActual' => $periodoActual
    ])
    
    @livewire('graficos.cobranza-recaudacion.totales-superiores', [
        'corredor' => $corredor, 
        'subnominaUltima' => $subnominaUltima, 
        'subnominaAnterior' => $subnominaAnterior, 
        'cobroId' => $cobro_id,
        'periodoActual' => $periodoActual,
        'periodoAnterior' => $periodoAnterior
    ])

    @if( $totalEnvioCorreo->cantidad > 0)
        @livewire('graficos.cobranza-recaudacion.envios-emails', [
            'totalEnvioCorreo' => $totalEnvioCorreo, 
            'totalEnvioCorreoAnterior' => $totalEnvioCorreoAnterior, 
            'totalEnvioCorreoLeido' => $totalEnvioCorreoLeido,
            'totalEnvioCorreoAnteriorLeido' => $totalEnvioCorreoAnteriorLeido, 
            'envioEmailSeguimientos' => $envioEmailSeguimientos,
            'cobroId' => $cobro_id
        ])
    @endif

    <div class="row">
        <div class="col-xl-12 text-center my-1">
            <h5>Recaudación</h5>
        </div>
        @livewire('graficos.cobranza-recaudacion.evolucion-prima', ['cobroId' => $cobro_id])
        @livewire('graficos.cobranza-recaudacion.evolucion-asegurados', ['cobroId' => $cobro_id])
        @livewire('graficos.cobranza-recaudacion.recaudacion-mes', ['cobroId' => $cobro_id, 'periodoActual' => $periodoActual])
        @livewire('graficos.cobranza-recaudacion.evolucion-recaudacion', ['cobroId' => $cobro_id, 'periodoActual' => $periodoActual])
        @livewire('graficos.cobranza-recaudacion.recaudacion-efectividad', ['cobroId' => $cobro_id, 'periodoActual' => $periodoActual])
        @livewire('graficos.cobranza-recaudacion.recaudacion-respuestas', ['cobroId' => $cobro_id, 'periodoActual' => $periodoActual])
    </div>

    @push('js')
        <script>
        function fn_filtrarGrafico(cobro_id, value)
        {
            window.location.href = route('dashboard.empleador',[cobro_id, value]);
        }

        // function graficoB(datos, idElemento)
        // {
        //         var data = datos;
        //         var periodo = [];
        //         var asegurados = [];
        //         var polizas = [];

        //         for (var i in data) {
        //             periodo.push(data[i].periodo); 
        //             asegurados.push(data[i].asegurados);       
        //             polizas.push(data[i].polizas);
        //         }

        //         /* Asegurados Diarios */
        //         var options = {
        //         series: [
        //             {
        //                 name: "Asegurados",
        //                 data: asegurados
        //             },
        //             {
        //                 name: "Pólizas",
        //                 data: polizas
        //             }
        //         ],
        //         chart: {
        //             height: 320,
        //             type: 'line',
        //             events: {
        //                     dataPointSelection: function(event, chartContext, opts) {
        //                         console.log(opts.w.config.series[opts.dataPointIndex])
        //                         console.log(opts.w.config.labels[opts.dataPointIndex])
        //                     }
        //             },
        //             dropShadow: {
        //                 enabled: true,
        //                 color: '#000',
        //                 top: 18,
        //                 left: 7,
        //                 blur: 10,
        //                 opacity: 0.2
        //             },
        //             toolbar: {
        //                 show: false
        //             }
        //         },
        //         colors: ['#845adf', '#23b7e5'],
        //         dataLabels: {
        //             enabled: true,
        //         },
        //         stroke: {
        //             curve: 'smooth'
        //         },
        //         title: {
        //             text: 'Tipo de movimiento',
        //             align: 'left',
        //             style: {
        //                 fontSize: '13px',
        //                 fontWeight: 'bold',
        //                 color: '#8c9097'
        //             },
        //         },
        //         grid: {
        //             borderColor: '#f2f5f7',
        //         },
        //         markers: {
        //             size: 1
        //         },
        //         dataLabels: {
        //                 enabled: true,
        //                 formatter: function (val) {
        //                     return new Intl.NumberFormat().format(val);
        //                 },
        //                 offsetY: 0,
        //                 style: {
        //                     fontSize: '11px'
        //                     //colors: ["#8c9097"]
        //                 }
        //         },
        //         xaxis: {
        //             categories: periodo,
        //             title: {
        //                 text: 'Fecha',
        //                 fontSize: '13px',
        //                 fontWeight: 'bold',
        //                 style: {
        //                     color: "#8c9097"
        //                 }
        //             },
        //             labels: {
        //                 show: true,
        //                 style: {
        //                     colors: "#8c9097",
        //                     fontSize: '11px',
        //                     fontWeight: 600,
        //                     cssClass: 'apexcharts-xaxis-label',
        //                 },
        //             },
        //         },
        //         yaxis: {
        //             title: {
        //                 text: 'Cantidad',
        //                 fontSize: '13px',
        //                 fontWeight: 'bold',
        //                 style: {
        //                     color: "#8c9097"
        //                 }
        //             },
        //             labels: {
        //                 show: true,
        //                 style: {
        //                     colors: "#8c9097",
        //                     fontSize: '11px',
        //                     fontWeight: 600,
        //                     cssClass: 'apexcharts-yaxis-label',
        //                 },
        //             }
        //         },
        //         legend: {
        //             position: 'top',
        //             horizontalAlign: 'right',
        //             floating: true,
        //             offsetY: -25,
        //             offsetX: -5
        //         }
        //     };
        //     var chart = new ApexCharts(document.querySelector(idElemento), options);
        //     chart.render();
        // }

        // function graficoA(datos, idElemento)
        // {
        //     var data = datos;
        //     var periodo = [];
        //     var total = [];
        //     for (var i in data) {
        //         periodo.push(data[i].periodo);
        //         total.push(data[i].total);
        //     }
        //     /* Total Movimientos Diarios */
        //     var options = {
        //             series: [
        //                 {
        //                     name: "Total Prima",
        //                     data: total
        //                 }
        //             ],
        //             chart: {
        //                 height: 320,
        //                 type: 'line',
        //                 events: {
        //                     dataPointSelection: function(event, chartContext, opts) {
        //                         var serie = opts.w.config.series[opts.dataPointIndex];
        //                         var label = opts.w.config.labels[opts.dataPointIndex];

        //                         console.log(opts.w.config.series[opts.dataPointIndex]);
        //                         console.log(opts.w.config.labels[opts.dataPointIndex]);

        //                         Swal.fire({
        //                             title: "<strong>Mostrando el Label: <u>"+label+"</u></strong>",
        //                             icon: "info",
        //                             html: `
        //                                 You can use <b>bold text</b>,
        //                                 <a href="#" autofocus>links</a>,
        //                                 and other HTML tags
        //                             `,
        //                             showCloseButton: true,
        //                             showCancelButton: true,
        //                             focusConfirm: false,
        //                             confirmButtonText: `<i class="fa fa-thumbs-up"></i> Great!`,
        //                             confirmButtonAriaLabel: "Thumbs up, great!",
        //                             cancelButtonText: `<i class="fa fa-thumbs-down"></i>`,
        //                             cancelButtonAriaLabel: "Thumbs down"
        //                         });

        //                     }
        //                 },
        //                 dropShadow: {
        //                     enabled: true,
        //                     color: '#000',
        //                     top: 18,
        //                     left: 7,
        //                     blur: 10,
        //                     opacity: 0.2
        //                 },
        //                 toolbar: {
        //                     show: false
        //                 }
        //             },
        //             colors: ['#845adf', '#23b7e5'],
        //             dataLabels: {
        //                 enabled: true,
        //             },
        //             stroke: {
        //                 curve: 'smooth'
        //             },
        //             title: {
        //                 text: 'Prima Mensual',
        //                 align: 'left',
        //                 style: {
        //                     fontSize: '13px',
        //                     fontWeight: 'bold',
        //                     color: '#8c9097'
        //                 },
        //             },
        //             grid: {
        //                 borderColor: '#f2f5f7',
        //             },
        //             markers: {
        //                 size: 1
        //             },
        //             dataLabels: {
        //                 enabled: true,
        //                 formatter: function (val) {
        //                     return new Intl.NumberFormat().format(val);
        //                 },
        //                 offsetY: 0,
        //                 style: {
        //                     fontSize: '11px'
        //                     //colors: ["#8c9097"]
        //                 }
        //             },
        //             xaxis: {
        //                 categories: periodo,
        //                 title: {
        //                     text: 'Período',
        //                     fontSize: '13px',
        //                     fontWeight: 'bold',
        //                     style: {
        //                         color: "#8c9097"
        //                     }
        //                 },
        //                 labels: {
        //                     show: true,
        //                     style: {
        //                         colors: "#8c9097",
        //                         fontSize: '11px',
        //                         fontWeight: 600,
        //                         cssClass: 'apexcharts-xaxis-label',
        //                     },
        //                 },
        //             },
        //             yaxis: {
        //                 title: {
        //                     text: 'Prima $',
        //                     fontSize: '13px',
        //                     fontWeight: 'bold',
        //                     style: {
        //                         color: "#8c9097"
        //                     }
        //                 },
        //                 labels: {
        //                     show: true,
        //                     style: {
        //                         colors: "#8c9097",
        //                         fontSize: '11px',
        //                         fontWeight: 600,
        //                         cssClass: 'apexcharts-yaxis-label',
        //                     },
        //                 }
        //             },
        //             legend: {
        //                 position: 'top',
        //                 horizontalAlign: 'right',
        //                 floating: true,
        //                 offsetY: -25,
        //                 offsetX: -5
        //             }
        //         };
        //     var chart = new ApexCharts(document.querySelector(idElemento), options);
        //     chart.render();

        // }

        // function graficoC(datos, idElemento, nombre){

        //     var data = datos;
        //     var even = [];
        //     var cant = [];

        //         for (var i in data) {
        //             even.push(data[i].evento);
        //             cant.push(data[i].cantidad);
        //         }
        //         var options = {
        //             series: cant,
        //             chart: {
        //                 height: 300,
        //                 type: 'pie',
        //                 events: {
        //                     dataPointSelection: function(event, chartContext, opts){
        //                         var serie = opts.w.config.series[opts.dataPointIndex];
        //                         var label = opts.w.config.labels[opts.dataPointIndex];
        //                         $.ajax({
        //                             type: "GET",
        //                             url: route('api.graficos.detalle.evento', [label, nombre]),
        //                             data: { 'label': label},
        //                             cache: false,
        //                             success: function(response) {
        //                                 Swal.fire({
        //                                     title: "Evento: <strong>"+label.toUpperCase()+"</strong>",
        //                                     width: 950,
        //                                     html: generarTable(response),
        //                                     showCloseButton: true,
        //                                     focusConfirm: false,
        //                                     confirmButtonText: 'Cerrar',
        //                                     backdrop: 'rgba(100, 100, 100, 0.4)'
        //                                 });
        //                             },
        //                             failure: function (response) {
        //                                 Swal.fire({
        //                                     title: "Error",
        //                                     text: "Se ha genero un error en la petición",
        //                                     icon: "danger"
        //                                 });
        //                             }
        //                         });
        //                     }
        //                 }
        //             },
        //             //colors: ["#845adf", "#23b7e5", "#f5b849", "#49b6f5", "#e6533c", "#a7f242", "#748cab", "#894ea9", "#e2f242"],
        //             labels: even,
        //             legend: {
        //                 position: "bottom"
        //             },
        //             dataLabels: {
        //                 dropShadow: {
        //                     enabled: false
        //                 }
        //             }
        //         };
        //         var chart = new ApexCharts(document.querySelector(idElemento), options);
        //         chart.render();
        // }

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


        function graficoPorcentaje(datos, idElemento, alto, colores, titulo, tituloX, tituloY, tipo)
        {
            var options = {
                chart: {
                    height: 120,
                    width: 100,
                    type: "radialBar",
                },
                series: [datos],
                colors: [colores],
                plotOptions: {
                    radialBar: {
                        hollow: {
                            margin: 0,
                            size: "50%",
                            background: "#fff"
                        },
                        dataLabels: {
                            name: {
                                offsetY: -10,
                                color: "#4b9bfa",
                                fontSize: "10px",
                                show: false
                            },
                            value: {
                                offsetY: 5,
                                color: "#4b9bfa",
                                fontSize: "12px",
                                show: true,
                                fontWeight: 700
                            }
                        }
                    }
                },
                stroke: {
                    lineCap: "round"
                },
                labels: ["Followers"]
            };
            document.querySelector(idElemento).innerHTML = "";
            var chart5 = new ApexCharts(document.querySelector(idElemento), options);
            chart5.render();
        }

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

        function graficoLINEBAR_DUO(datos, idElemento, alto, colores, titulo, tituloX, tituloY, tipo)
        {
            var options = {
                    series: [
                        {
                            name: "Cantidad",
                            data: datos.cantidad,
                            type: 'line',
                        },
                        {
                            name: "Monto (MM)",
                            data: datos.total,
                            type: 'bar',                            
                        },    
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

        } 
        
        function graficoLINE_DUO(datos, idElemento, alto, colores, titulo, tituloX, tituloY, tipo)
        {
            var options = {
                    series: [
                        {
                            name: "Cantidad",
                            data: datos.cantidad,
                            type: 'line',
                        },
                        {
                            name: "Monto (MM)",
                            data: datos.total,
                            type: 'line',                            
                        },    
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