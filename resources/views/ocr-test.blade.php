<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Prueba OCR Cédula</title>
    <style>
        body { font-family: sans-serif; margin: 2rem; }
        .box { border: 1px solid #ccc; padding: 1rem; max-width: 600px; }
        pre { background: #f8f8f8; padding: 1rem; overflow-x: auto; }
    </style>
</head>
<body>
<h1>Prueba OCR Cédula (anverso / reverso)</h1>

<div class="box">
    <form id="ocr-form">
        <label>
            Imagen de la cédula:
            <input type="file" name="imagen" id="imagen" accept="image/*" required>
        </label>
        <br><br>
        <button type="submit">Enviar al OCR</button>
    </form>
</div>

<h2>Respuesta JSON</h2>
<pre id="resultado">(aún no hay resultados)</pre>

<script>
document.getElementById('ocr-form').addEventListener('submit', async function(e) {
    e.preventDefault();

    const fileInput = document.getElementById('imagen');
    if (!fileInput.files.length) {
        alert('Selecciona una imagen');
        return;
    }

    const formData = new FormData();
    formData.append('imagen', fileInput.files[0]);

    document.getElementById('resultado').textContent = 'Procesando...';

    try {
        const response = await fetch('{{ url('/api/ocr/cedula') }}', {
            method: 'POST',
            body: formData,
            headers: {
                'Accept': 'application/json'
            }
        });

        const data = await response.json();
        document.getElementById('resultado').textContent = JSON.stringify(data, null, 2);
    } catch (err) {
        document.getElementById('resultado').textContent = 'Error: ' + err;
    }
});
</script>
</body>
</html>
