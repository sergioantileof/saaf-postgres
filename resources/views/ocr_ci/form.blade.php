<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>PoC OCR Cédula Chilena</title>
</head>
<body>
    <h1>PoC OCR Cédula de Identidad Chilena</h1>

    @if ($errors->any())
        <div style="color: red;">
            <h3>Errores:</h3>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('ocr.ci.analyze') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div>
            <label for="front_image">Anverso (frontal) - JPG/PNG/PDF, máx 5MB:</label><br>
            <input type="file" name="front_image" id="front_image" required>
        </div>

        <br>

        <div>
            <label for="back_image">Reverso (trasero) - JPG/PNG/PDF, máx 5MB:</label><br>
            <input type="file" name="back_image" id="back_image" required>
        </div>

        <br>

        <button type="submit">Enviar a OCR</button>
    </form>
</body>
</html>
