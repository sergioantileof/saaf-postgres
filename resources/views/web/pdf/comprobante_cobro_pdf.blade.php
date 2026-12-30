<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Comprobante</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
<style>
@page{
    margin: 1.5cm 0.5cm 1cm 0.5cm;
    font-size: 12px;
}

#header {
    position: fixed;
    top: -2cm;
}

#header table {
    width: 100%;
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
    position:relative;
    top: 2.5cm;
    left: 0cm;
    margin-bottom: 0.5cm;
}

#footer {
    position: fixed;
    bottom: -0.1cm;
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
    <div>
        <div style="background-color: #FFFFFF; height: 2.0cm; padding-top:0.1cm; top: -2cm;">
            <table style="width: 100%;">
                <tr>
                    <td style="width: 10%;">
                        &nbsp;
                    </td>
                    <td style="width: 50%;">
                        <h4><strong>{{strtoupper($datos['titulo'])}}</strong></h4>
                        @if( !empty($datos['subtitulo']) )
                            <h6><strong>{{strtoupper($datos['subtitulo'])}}</strong></h6>
                        @endif
                    </td>
                    <td style="width: 40%;">
                        <img src="{{asset('assets/images/brand-logos/'.$datos['logo'])}}" width="200">
                    </td>
                </tr>
            </table>
        </div>

        <hr style="width: 100%;" />

        <div style="width: 100%; height: 3cm; margin-bottom: 0.2cm;">
            <table style="width: 100%;">
                <tr style="height: 1cm;">
                    <td style="width: 40%;"><strong>Información del Cliente</strong></td>
                    <td style="width: 20%;" rowspan="4">&nbsp;</td>
                    <td style="width: 40%;"><strong>Información del Documento</strong></td>
                </tr>
                <tr style="height: 0.8cm;">
                    <td>{{$datos['titulo_rut']}}: {{$datos['rut']}}</td>
                    <td>N° Convenio: {{$datos['convenio']}}</td>
                </tr>
                <tr style="height: 0.8cm;">
                    <td>{{$datos['titulo_cliente']}}: {{$datos['cliente']}}</td>
                    <td>N° Documento: {{$datos['documento']}}</td>
                </tr>
                <tr style="height: 0.8cm;">
                    <td>{{$datos['titulo_contrato']}}: {{$datos['poliza']}}</td>
                    <td>Vencimiento: {{$datos['fechaVencimiento']}}</td>
                </tr>
            </table>            
        </div>

        <div style="width: 100%; height: 1.5cm; margin-bottom: 0.2cm;">
            <table style="width: 100%;">
                <tr>
                    <td style="width: 30%;">{{$datos['titulo_zona_uf_dia']}}: {{$datos['tasaCambioFecha']}}</td>
                    <td style="width: 30%;">{{$datos['titulo_zona_uf_total']}}: {{$datos['primaTotalUf']}}</td>
                    <td style="width: 40%;">&nbsp;</td>
                </tr>
                <tr>
                    <td>{{ucwords($datos['titulo_zona_uf_pesos'])}}: ${{$datos['tasaCambioPesos']}}</td>
                    <td>{{ucwords($datos['titulo_zona_total'])}}: ${{$datos['primaTotalPesos']}}</td>
                    <td>&nbsp;</td>
                </tr>
            </table>
        </div>
        
        <hr style="width: 100%;" />
        
        @if( $datos['imprimirDetalle'] == 1)
            <div style="width: 100%; height: 10cm; margin-bottom: 0.5cm; padding:5px;">
                <h6 style="font-size: 12px;">{{ucwords($datos['titulo_zona_detalle'])}}</h6>
                <table style="width: 98%;border-collapse: collapse; border:1px solid #CCCCCC;">
                    <tr>
                        @foreach($datos['titulos'] as $titulo)
                            <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;"><strong>{{ucwords($titulo)}}</strong></td>
                        @endforeach
                    </tr>
                    @foreach($datos['deudas'] as $deuda)
                    <tr>
                        @foreach($datos['campos'] as $campo)
                            <td style="border:1px solid #CCCCCC; padding:5px;">{{$deuda->$campo}}</td>
                        @endforeach
                    </tr>
                    @endforeach
                </table>
            </div>
        @endif

        @if( !empty($datos['texto']) )
            <div style="width: 100%; margin-bottom: 0.2cm;">
                <h6 style="font-size: 12px;">Observaciones:</h6>
                <table style="width: 100%;">
                    <tr>
                        <td style="width: 100%;">{!! nl2br(\App\Support\HtmlSeguro::limpiar($datos['texto'])) !!}{{-- H-02: plantilla con PHP habilitado: el texto configurable no puede traer <script> --}}</td>
                    </tr>
                </table>
            </div>
        @endif

        <div id="footer" style="width: 100%; height: 1.5cm;">
            @if( isset($datos['idPago']) && $datos['idPago'] > 0 )
                <h6>{{ucwords($datos['titulo_zona_pago'])}}</h6>
                <table style="width: 100%;">
                    <tr>
                        <td style="width: 25%;">Banco: {{$datos['banco']}}</td>
                        <td style="width: 25%;">Fecha: {{$datos['fechaPago']}}</td>
                        <td style="width: 25%;">Monto: ${{$datos['monto']}}</td>
                        <td style="width: 25%;">Fecha Emisión: {{$datos['fechaEmision']}}</td>
                    </tr>
                </table>
            @endif
        </div>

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