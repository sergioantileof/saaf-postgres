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
    font-size: 14px;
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
                        <h4><strong>FORMULARIO ÚNICO DE NOTIFICACIÓN</strong></h4>
                        <h6><strong>{{ucwords($datos['cliente'])}}</strong></h6>
                    </td>
                    <td style="width: 40%;">
                        <img src="{{asset('assets/images/brand-logos/'.$datos['logo'])}}" height="100">
                    </td>
                </tr>
            </table>
        </div>

        <hr style="width: 100%;" />

        <div style="width: 100%; height: 6cm; margin-bottom: 0.2cm;">
            <h6 style="font-size: 14px;">ANTECEDENTES DEL CLIENTE / SOCIO</h6>
            <table style="width: 98%;border-collapse: collapse; border:1px solid #CCCCCC;">
                <tr>
                    <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;">APELLIDO PATERNO</td>
                    <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;">APELLIDO MATERNO</td>
                    <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;">NOMBRES</td>
                    <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;">RUT</td>
                </tr>
                <tr>
                    <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;"><strong>{{strtoupper($datos['paterno'])}}</strong></td>
                    <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;"><strong>{{strtoupper($datos['materno'])}}</strong></td>
                    <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;"><strong>{{strtoupper($datos['nombres'])}}</strong></td>
                    <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;"><strong>{{strtoupper($datos['rutPersona'])}}</strong></td>
                </tr>
            </table>

            <br>
            <br>

            <table style="width: 98%;border-collapse: collapse; border:1px solid #CCCCCC;">
                <tr>
                    <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;">FECHA DE NACIMIENTO</td>
                    <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;">FECHA EMISIÓN</td>
                    <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;">CÓDIGO CONTRATO</td>
                </tr>
                <tr>
                    <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;"><strong>{{strtoupper($datos['fechaNacimiento'])}}</strong></td>
                    <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;"><strong>{{date("d-m-Y H:i")}}</strong></td>
                    <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;"><strong>{{strtoupper($datos['codigoContrato'])}}</strong></td>
                </tr>
            </table>

            <br>
            <br>

            <table style="width: 98%;border-collapse: collapse; border:1px solid #CCCCCC;">
                <tr>
                    <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;">DIRECCIÓN</td>
                    <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;">COMUNA</td>
                    <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;">CIUDAD</td>
                    <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;">TELÉFONO</td>
                </tr>
                <tr>
                    <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;"><strong>&nbsp;</strong></td>
                    <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;"><strong>&nbsp;</strong></td>
                    <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;"><strong>&nbsp;</strong></td>
                    <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;"><strong>&nbsp;</strong></td>
                </tr>
            </table>               
        </div>

        <hr style="width: 100%;" />
        
        <div style="width: 100%; height: auto; margin-bottom: 0.5cm; padding:5px;">
            <h6 style="font-size: 14px;">ANTECEDENTES DEL EMPLEADOR</h6>
            <table style="width: 98%;border-collapse: collapse; border:1px solid #CCCCCC;">
                <tr>
                    <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;">RUT</td>
                    <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;">RAZÓN SOCIAL</td>
                    <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;">EMAIL</td>
                    <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;">MONTO A DESCONTAR</td>
                </tr>
                <tr>
                    <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;"><strong>{{strtoupper($datos['rutEmpresa'])}}</strong></td>
                    <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;"><strong>{{strtoupper($datos['razonSocial'])}}</strong></td>
                    <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;"><strong>{{strtoupper($datos['emailEmpresa'])}}</strong></td>
                    <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;"><strong>{{number_format($datos['montoDescuento'], 0, ',', '.')}}</strong></td>
                </tr>
            </table>

            <br>
            <br>

            <table style="width: 98%;border-collapse: collapse; border:1px solid #CCCCCC;">
                <tr>
                    <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;">DIRECCIÓN</td>
                    <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;">COMUNA</td>
                    <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;">CIUDAD</td>
                    <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;">TELÉFONO</td>
                </tr>
                <tr>
                    <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;"><strong>&nbsp;</strong></td>
                    <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;"><strong>&nbsp;</strong></td>
                    <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;"><strong>&nbsp;</strong></td>
                    <td style="border:1px solid #CCCCCC; padding:5px; text-align:center;"><strong>&nbsp;</strong></td>
                </tr>
            </table>            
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