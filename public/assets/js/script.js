// Utilizado en https://kleupos.saaf-spa.com/bitacoras/{id}
function exportarCSV(nombreTabla)
{
    const tabla = document.getElementById(nombreTabla);

    const filas = Array.from(tabla.querySelectorAll("tr"));

    const csv = filas.map(fila => {
    const celdas = Array.from(fila.querySelectorAll("th, td"));
    return celdas.map(celda => `"${celda.innerText.replace(/"/g, '""')}"`).join(",");
    }).join("\n");

    const blob = new Blob(["\uFEFF" + csv], { type: "text/csv;charset=utf-8;" });

    const url = URL.createObjectURL(blob);

    const enlace = document.createElement("a");
    
    enlace.href = url;
    
    enlace.download = nombreTabla + ".CSV";
    
    enlace.click();
    
    URL.revokeObjectURL(url);

}

function mostrarContenido(el, txtA, txtC)
{

    const elemento = document.getElementById(el);
    const boton = document.getElementById('btn-' + el);

    if(elemento.classList.contains('d-none'))
    {
        // Quitar una clase
        elemento.classList.remove('d-none');
        boton.textContent = txtC;

    }else{
        elemento.classList.add('d-none');
        boton.textContent = txtA;
    }
}

function fn_filtrarGrafico(cobro_id, value)
{
    window.location.href = route('dashboard.campaña.cobranza',[cobro_id]) + "?p="+value;
}

function graficoCirculo(datos, idElemento)
{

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
            cantidadEP.push(data[i].pendiente);
            cantidadAC.push(data[i].asignado);
            cantidadRE.push(data[i].finalizado); 
        }

        /* Asegurados Diarios */
        var options = {
        series: [
            {
                name: "Pendiente",
                data: cantidadEP
            },
            {
                name: "Finalizado",
                data: cantidadRE
            },
            {
                name: "Asignado",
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
            text: 'Estados de Campañas',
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
                text: 'Período',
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
                text: 'Cantidad',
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
                height: 370,
                type: 'pie',
                events: {
                    dataPointSelection: function(event, chartContext, opts){
                        var serie = opts.w.config.series[opts.dataPointIndex];
                        var label = opts.w.config.labels[opts.dataPointIndex];
                        $.ajax({
                            type: "GET",
                            url: route('api.graficos.detalle.evento.llamadas', [label, nombre]),
                            data: { 'label': label},
                            cache: false,
                            success: function(response) {
                                Swal.fire({
                                    title: "Evento: <strong>"+label.toUpperCase()+"</strong>",
                                    width: 950,
                                    html: generarTableLlamada(response),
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
            colors: ["#f5b849", "#49b6f5", "#845adf", "#23b7e5", "#e6533c", "#894ea9", "#a7f242", "#748cab", "#e2f242"],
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

function graficoC1(datos, idElemento, nombre){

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
                height: 370,
                type: 'pie',
                events: {
                    dataPointSelection: function(event, chartContext, opts){
                        var serie = opts.w.config.series[opts.dataPointIndex];
                        var label = opts.w.config.labels[opts.dataPointIndex];
                        $.ajax({
                            type: "GET",
                            url: route('api.graficos.detalle.evento.campaña', [label, nombre]),
                            data: { 'label': label},
                            cache: false,
                            success: function(response) {
                                Swal.fire({
                                    title: "Evento: <strong>"+label.toUpperCase()+"</strong>",
                                    width: 950,
                                    html: generarTableCampaña(response),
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
            colors: ["#a7f242", "#748cab", "#894ea9", "#e2f242", "#845adf", "#23b7e5", "#f5b849", "#49b6f5", "#e6533c"],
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

function graficoC2(datos, idElemento, nombre){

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
                height: 370,
                type: 'pie',
                events: {
                    dataPointSelection: function(event, chartContext, opts){
                        var serie = opts.w.config.series[opts.dataPointIndex];
                        var label = opts.w.config.labels[opts.dataPointIndex];
                        $.ajax({
                            type: "GET",
                            url: route('api.graficos.detalle.evento.bitacoras', [label, nombre]),
                            data: { 'label': label},
                            cache: false,
                            success: function(response) {
                                Swal.fire({
                                    title: "Evento: <strong>"+label.toUpperCase()+"</strong>",
                                    width: 950,
                                    html: generarTableBitacoras(response),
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
            colors: ["#845adf", "#23b7e5", "#f5b849", "#49b6f5", "#e6533c", "#a7f242", "#748cab", "#894ea9", "#e2f242"],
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

function generarTableLlamada(response)
{
    var table  = "<div class='table-responsive' style='width: 100%; height: 600px; overflow: scroll; scrollbar-color: #CCC; scrollbar-width: thin;'>";
        table += "<table class='table table-bordered text-nowrap' style='width:100%;'>";
        table += "<tr>";
        table += "<th>Número</th>";
        table += "<th>Fecha</th>";
        table += "<th>Ejecutiva</th>";
        table += "<th>estado</th>";
        table += "</tr>";
            for (var i in response) {
                table += "<tr>";
                table += "<td style='text-align:left;'>"+response[i].callerId+"</td>";
                table += "<td>"+response[i].calldate+"</td>";
                table += "<td>"+response[i].agent+"</td>";
                table += "<td>"+response[i].estado+"</td>";
                table += "</tr>";
            }
        table += "</table>";
        table += "</div>";

    return table;
}

function generarTableCampaña(response)
{
    var table  = "<div class='table-responsive' style='width: 100%; height: 600px; overflow: scroll; scrollbar-color: #CCC; scrollbar-width: thin;'>";
        table += "<table class='table table-bordered text-nowrap' style='width:100%;'>";
        table += "<tr>";
        table += "<th>Póliza</th>";
        table += "<th>Rut</th>";
        table += "<th>Razón Social</th>";
        table += "<th>Medio Pago</th>";
        table += "<th>Estado</th>";
        table += "<th>Motivo</th>";
        table += "</tr>";
            for (var i in response) {
                table += "<tr>";
                table += "<td style='text-align:left;'>"+response[i].poliza+"</td>";
                table += "<td style='text-align:left;'>"+response[i].rut+"</td>";
                table += "<td style='text-align:left;'>"+response[i].razon_social.toUpperCase()+"</td>";
                table += "<td>"+response[i].agrupador_1.toUpperCase()+"</td>";
                table += "<td style='text-align:left;'>"+response[i].estado.toUpperCase()+"</td>";
                table += "<td style='text-align:left;'>"+response[i].motivo.toUpperCase()+"</td>";
                table += "</tr>";
            }
        table += "</table>";
        table += "</div>";

    return table;
}

function generarTableBitacoras(response)
{
    var table  = "<div class='table-responsive' style='width: 100%; height: 600px; overflow: scroll; scrollbar-color: #CCC; scrollbar-width: thin;'>";
        table += "<table class='table table-bordered text-nowrap' style='width:100%;'>";
        table += "<tr>";
        table += "<th>Categoría</th>";
        table += "<th>Fecha</th>";
        table += "<th>Glosa</th>";
        table += "<th>Rut</th>";
        table += "<th>Clasificación</th>";
        table += "</tr>";
            for (var i in response) {
                table += "<tr>";
                table += "<td style='text-align:left;'>"+response[i].categoria.toUpperCase()+"</td>";
                table += "<td style='text-align:left;'>"+response[i].fecha+"</td>";
                table += "<td style='text-align:left;'>"+response[i].glosa.toUpperCase()+"</td>";
                table += "<td>"+response[i].rut+"</td>";
                table += "<td style='text-align:left;'>"+response[i].clasificacion.toUpperCase()+"</td>";
                table += "</tr>";
            }
        table += "</table>";
        table += "</div>";

    return table;
}

Livewire.on('modal', function(m){
    $('#' + m.id).modal(m.estado);
});

Livewire.on('alerta', function(m){
    Swal.fire(m.titulo, m.texto, m.icono)
});