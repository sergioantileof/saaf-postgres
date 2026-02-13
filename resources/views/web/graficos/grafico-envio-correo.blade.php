@php
$seguimientos = DB::table("envio_emails")->leftJoin("grupos", "grupos.titulo", "envio_emails.evento")
->select(
    DB::Raw("CONCAT(UPPER(LEFT(envio_emails.evento, 1)), LOWER(SUBSTRING(envio_emails.evento, 2))) as evento"),

    DB::Raw("COUNT(envio_emails.id) as cantidad")
)
->where("grupos.grupo", "final_respuesta")
->groupBy("envio_emails.evento")
->get();



$seguimientosAccion = DB::table("envio_emails")->leftJoin("grupos", "grupos.titulo", "envio_emails.evento_2")
                        ->select(
                            DB::Raw("CONCAT(UPPER(LEFT(envio_emails.evento_2, 1)), LOWER(SUBSTRING(envio_emails.evento_2, 2))) as evento"),

                            DB::Raw("COUNT(envio_emails.id) as cantidad")
                        )
                        ->where("grupos.grupo", "accion_respuesta")
                        ->groupBy("envio_emails.evento_2")
                        ->get();

@endphp
<script>
(function () {
    "use strict";
        /* basic pie chart */
        var options = {
            series:  {!! json_encode($seguimientos->pluck('cantidad')) !!},
            chart: {
                height: 300,
                type: 'pie',
            },
            colors: ["#845adf", "#23b7e5", "#f5b849", "#49b6f5", "#e6533c"],
            labels:  {!! json_encode($seguimientos->pluck('evento')) !!},
            legend: {
                position: "bottom"
            },
            dataLabels: {
                dropShadow: {
                    enabled: false
                }
            },
        };
        var chart = new ApexCharts(document.querySelector("#pie-basic"), options);
        chart.render();


        /* basic pie chart */
        var options = {
            series:  {!! json_encode($seguimientosAccion->pluck('cantidad')) !!},
            chart: {
                height: 300,
                type: 'pie',
            },
            colors: ["#845adf", "#23b7e5", "#f5b849", "#49b6f5", "#e6533c"],
            labels:  {!! json_encode($seguimientosAccion->pluck('evento')) !!},
            legend: {
                position: "bottom"
            },
            dataLabels: {
                dropShadow: {
                    enabled: false
                }
            },
        };
        var chart = new ApexCharts(document.querySelector("#pie-basic2"), options);
        chart.render();

    });
</script>

