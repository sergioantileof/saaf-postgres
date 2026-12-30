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
                    <td>Fecha Emisión: {{date("d-m-Y")}}</td>
                </tr>
                <tr style="height: 0.8cm;">
                    <td>{{$datos['titulo_cliente']}}: {{$datos['cliente']}}</td>
                    <td>Hora Emisión: {{date("H:i")}}</td>
                </tr>
                <tr style="height: 0.8cm;">
                    <td>{{$datos['titulo_contrato']}}: {{$datos['poliza']}}</td>
                    <td>&nbsp;</td>
                </tr>
            </table>            
        </div>

        <hr style="width: 100%;" />
        
        @if( $datos['imprimirDetalle'] == 1)
            <div style="width: 100%; height: auto; margin-bottom: 0.5cm; padding:5px;">
                <h6 style="font-size: 12px;">{{ucwords($datos['titulo_zona_detalle'])}}</h6>
                <table style="width: 98%;border-collapse: collapse; border:1px solid #CCCCCC;">
                    <tr>
                        <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;"><strong>Período</strong></td>
                        <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;"><strong>Vencimiento</strong></td>
                        <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;"><strong>Contrato</strong></td>
                        <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;"><strong>Folio Documento</strong></td>
                        <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;"><strong>Total</strong></td>
                    </tr>
                    @foreach($datos['debitos'] as $debito)
                    <tr>
                        <td style="border:1px solid #CCCCCC; padding:5px;">{{\Carbon\Carbon::parse($debito->periodo)->format('d-m-Y')}}</td>
                        <td style="border:1px solid #CCCCCC; padding:5px;">{{\Carbon\Carbon::parse($debito->vencimiento)->format('d-m-Y')}}</td>
                        <td style="border:1px solid #CCCCCC; padding:5px;">{{$debito->contrato}}</td>
                        <td style="border:1px solid #CCCCCC; padding:5px;">{{$debito->folio_documento}}</td>
                        <td style="border:1px solid #CCCCCC; padding:5px;">{{number_format($debito->total, 0, ',', '.')}}</td>
                    </tr>
                    @endforeach
                </table>
            </div>
            
            <div style="width: 100%; height: auto; margin-bottom: 0.5cm; padding:5px;">
                <h6 style="font-size: 12px;">{{ucwords($datos['titulo_zona_pago'])}}</h6>
                <table style="width: 98%;border-collapse: collapse; border:1px solid #CCCCCC;">
                    <tr>
                        <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;"><strong>Rut</strong></td>
                        <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;"><strong>Fecha</strong></td>
                        <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;"><strong>Banco</strong></td>
                        <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;"><strong>Documento</strong></td>
                        <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;"><strong>Monto</strong></td>
                    </tr>
                    @foreach($datos['creditos'] as $credito)
                    <tr>
                        <td style="border:1px solid #CCCCCC; padding:5px;">{{$credito->rut}}-{{ucwords($credito->dv)}}</td>
                        <td style="border:1px solid #CCCCCC; padding:5px;">{{\Carbon\Carbon::parse($credito->fecha)->format('d-m-Y')}}</td>
                        <td style="border:1px solid #CCCCCC; padding:5px;">{{ucwords($credito->cartola->banco->titulo)}}</td>
                        <td style="border:1px solid #CCCCCC; padding:5px;">{{ucwords($credito->clasificacion)}}</td>
                        <td style="border:1px solid #CCCCCC; padding:5px;">{{number_format($credito->monto, 0, ',', '.')}}</td>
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