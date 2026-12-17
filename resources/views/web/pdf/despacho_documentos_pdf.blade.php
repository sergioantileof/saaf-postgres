<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $titulo }} N° {{ $numero }}</title>
    <style>
        @page { margin: 18mm 16mm 18mm 16mm; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }

        /* Encabezado: logo del cliente a la izquierda, logo de la empresa proveedora a la derecha */
        .encabezado { width: 100%; border-collapse: collapse; }
        .encabezado td { width: 50%; height: 70px; vertical-align: middle; }
        .encabezado .der { text-align: right; }
        .encabezado img { max-height: 60px; max-width: 200px; }

        h1 { font-size: 20px; text-align: center; margin: 26px 0 4px; letter-spacing: .5px; }
        .subtitulo { text-align: center; color: #666; margin-bottom: 26px; }

        .datos { width: 100%; border-collapse: collapse; }
        .datos th, .datos td { border: 1px solid #c9c9c9; padding: 9px 12px; text-align: left; }
        .datos th { width: 38%; background: #f2f2f2; font-weight: bold; }
        .datos .cantidad { font-size: 18px; font-weight: bold; }

        /* Código de barras fijo en la parte inferior central de la página */
        .pie { position: fixed; bottom: 0; left: 0; right: 0; text-align: center; }
        .pie img { height: 60px; }
        .pie .numero { font-family: DejaVu Sans Mono, monospace; font-size: 13px; letter-spacing: 3px; margin-top: 4px; }
    </style>
</head>
<body>
    <table class="encabezado">
        <tr>
            <td>
                @if ($logoCliente)
                    <img src="{{ $logoCliente }}" alt="Cliente">
                @endif
            </td>
            <td class="der">
                @if ($logoProveedor)
                    <img src="{{ $logoProveedor }}" alt="Proveedor">
                @endif
            </td>
        </tr>
    </table>

    <h1>{{ $titulo }}</h1>
    <div class="subtitulo">Despacho N° {{ $numero }}</div>

    <table class="datos">
        <tr>
            <th>Nómina</th>
            <td>{{ $nomina }}</td>
        </tr>
        <tr>
            <th>Cantidad de documentos</th>
            <td class="cantidad">{{ $cantidad }}</td>
        </tr>
        <tr>
            <th>Generado por</th>
            <td>{{ $usuario }}@if ($usuarioEmail) <br><span style="color:#666">{{ $usuarioEmail }}</span>@endif</td>
        </tr>
        <tr>
            <th>Fecha de generación</th>
            <td>{{ $fecha }}</td>
        </tr>
    </table>

    @if ($codigoBarras)
        <div class="pie">
            <img src="{{ $codigoBarras }}" alt="{{ $codigo }}">
            <div class="numero">{{ $codigo }}</div>
        </div>
    @endif
</body>
</html>
