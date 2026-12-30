<!DOCTYPE html>
<html lang="en">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<head>
<style>
    @page{
        margin: 0.2cm 0.2cm 0.2cm 0.2cm;/*b-l-r-t*/
        font-size: 30px;
        width: fit-content;
        border: 1px solid red;
    }
</style>
</head>
<body>
{{-- SEGURIDAD (H-02): asunto y cuerpo vienen de correos y mensajes externos. El asunto se escapa y
     el cuerpo se limpia con HtmlSeguro (quita <script>, incluido type="text/php", iframes, eventos on*). --}}
<p><strong>{{ $asunto }}</strong></p>
{!! \App\Support\HtmlSeguro::limpiar($cuerpo) !!}
</body>
</html>