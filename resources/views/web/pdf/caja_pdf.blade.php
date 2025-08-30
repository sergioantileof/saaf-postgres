<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Reporte</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
<style>
    @page{
        margin: 2.5cm 0.5cm 1cm 0.5cm;
        font-size: 12px;
    }
#header {
    position: fixed;
    top: -2cm;
    left: 0cm;
}

.imgHeader {
    float: left;
    width: 5cm;
}

.infoHeader {
    float: left;
    margin-left: 1cm;
}

#contenedor {
    position:absolute;
    top: 0cm;
    left: 0cm;
    margin-bottom: 0.5cm;
}

#footer {
    position: fixed;
    bottom: -1cm;
    left: 0cm;
    width: 100%;
    border: 1px;
    border-top: 100%;
    border-top-color: darkolivegreen;
}
.textFooter {
    text-align: center;
    width: 100%;
}

.salto {
    page-break-after: always;
}
</style>
</head>
<body>
    <div id="header">
        <div class="d-flex justify-content-between">
            <div class="imgHeader">
                <img src="{{ asset('assets/images/brand-logos/logo-k-leu1-1.png') }}" width="120" alt="K-LEU" >
            </div>
            <div class="infoHeader">
                <h4>Reporte de créditos procesados</h4>
            </div>
        </div>
    </div>
    <h5>Detalle de Créditos</h5>
    <table class="table table-bordered table-striped text-sm" style="width:100%">
        <thead>
            <tr>
                <th>Rut</th>
                <th>Glosa</th>
                <th>Monto</th>
                <th>Medio Pago</th>
                <th>Fecha</th>
                <th>Cuenta</th>
            </tr>
        </thead>
        <tbody>
            @php
                $f = 1;
            @endphp
            @foreach($detallesCreditos as $i => $detallesCredito)
                <tr>
                    <td>{{$detallesCredito->rut_pagador}}</td>
                    <td>{{ $detallesCredito->descripcion_movimiento }}</td>
                    <td>{{ number_format($detallesCredito->total_credito, 0, ',', '.') }}</td>
                    <td>{{ ucwords($detallesCredito->medio_pago) }}</td>
                    <td>{{ $detallesCredito->fecha }}</td>
                    <td>{{ $detallesCredito->cta_cte }}</td>
                </tr>
            @php
                $f++;
            @endphp
            @endforeach
        </tbody>
    </table> 
    <div id="footer">
        <p class="textFooter">
            {{ config('app.name', 'Laravel') }}
        </p>
    </div>
    <script type="text/php">
        if(isset($pdf))
        {
            $pdf->page_script('
                $font = $fontMetrics->get_font("Arial, Helvetica, sans-serif", "normal");
                $pdf->text(500, 815, "Página $PAGE_NUM de $PAGE_COUNT", $font, 10);
            ');
        }
    </script>
</body>
</html>