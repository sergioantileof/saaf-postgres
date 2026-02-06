<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Resultado OCR Cédula Chilena</title>
</head>
<body>
    <h1>Resultado OCR - Cédula Chilena</h1>

    {{-- ANVERSO --}}
    <h2>Anverso (front)</h2>

    @if ($front['error'])
        <p style="color:red;">Error al procesar anverso: {{ $front['error'] }}</p>
    @else
        <h3>Texto detectado (anverso)</h3>
        <pre>{{ $front['text'] }}</pre>

        <h3>JSON completo (anverso)</h3>
        <pre>{{ json_encode($front['json_array'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>

        <h3>Datos estructurados (anverso)</h3>
        <pre>{{ json_encode($front['parsed'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>

        <h4>Objetos en Google Cloud Storage (anverso)</h4>
        <ul>
            <li>Imagen: {{ $front['gcs_image'] }}</li>
            <li>Resultado JSON: {{ $front['gcs_json'] }}</li>
        </ul>
    @endif

    <hr>

    {{-- REVERSO --}}
    <h2>Reverso (back)</h2>

    @if ($back['error'])
        <p style="color:red;">Error al procesar reverso: {{ $back['error'] }}</p>
    @else
        <h3>Texto detectado (reverso)</h3>
        <pre>{{ $back['text'] }}</pre>

        {{-- Por ahora NO mostramos JSON completo ni datos estructurados del reverso --}}

        <h4>Objetos en Google Cloud Storage (reverso)</h4>
        <ul>
            <li>Imagen: {{ $back['gcs_image'] }}</li>
            <li>Resultado JSON: {{ $back['gcs_json'] }}</li>
        </ul>
    @endif

    <hr>

    <a href="{{ route('ocr.ci.form') }}">Volver al formulario</a>
</body>
</html>
