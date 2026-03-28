<!DOCTYPE html>
<html lang="en">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<head>
<style>
    @page{
        margin: 0.5cm 1.5cm 1.5cm 1.0cm;/*b-l-r-t*/
        font-size: 15px;
    }

    .asunto {
        font-size: 25px;
        font-family: 'DejaVu Sans', sans-serif;
    }        

    .contenedor {
        font-size: 30px;
        font-family: 'DejaVu Sans', sans-serif;
        page-break-inside: avoid !important;
    }

    .tableCSS {
        width: 100%;
    }

    table tr {
        page-break-inside: avoid !important;
    }    
</style>
</head>
<body>
    <div class="asunto">
        {!! $asunto !!}
    </div>

    <div class="contenedor">
        {!! $cuerpo !!}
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