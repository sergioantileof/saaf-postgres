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
    margin: 0.5cm 0.5cm 0.5cm 0.5cm;
    font-size: 10px;
}

#header {
    position: fixed;
    top: -2cm;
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
        <p><img src="{{asset('archivos/imagenes/'.$datos['imagen1'])}}" style="width: 100%;"></p>
    </div>
    <div>
        <p><img src="{{asset('archivos/imagenes/'.$datos['imagen2'])}}" style="width: 100%;"></p>
    </div>
    <div>
        <p><img src="{{asset('archivos/imagenes/'.$datos['imagen3'])}}" style="width: 100%;"></p>
    </div>
</body>
</html>