<div>
    <x-jet.header-logo-app-publica />
    <div class="card custom-card p-3">

        @if($estadoDisco == 'error')
            <p>Se generó un error al acceder al almacenamiento.</p>
            <p>Mensaje: {{$mensajeDisco}}</p>
        @endif

        <h5 class="my-2">Toma una Foto de la Cedula de Identidad</h5>
        <div class="row my-2">
            <div>
                <video id="video" width="100%" height="auto" autoplay></video>
                <canvas id="canvas" width="550" height="750" style="display: none;"></canvas>
                <button class="btn btn-success-light my-2 w-100" id="capturarBtn">Tomar Foto</button>
            </div>

            @if($resultadoOCR)
               @php print_r($resultadoOCR) @endphp
            @endif

            {{-- Vista previa de la imagen (opcional) --}}
            @if($imagen2)
                <div class="row my-1">
                    <img src="{{$imagen2}}" alt="Vista previa" class="img-fluid mb-3" style="max-width: 100%; height: auto; object-fit: cover;">
                </div>
                <div class="row my-2">
                    <div class="col-6">
                        <button type="button" wire:click="confirmarFoto(1, '1')" class="btn btn-success-light my-2 w-100" wire:loading.attr="disabled" wire:target="confirmarFoto">
                            Confirmar Foto
                        </button>
                    </div>
                    <div class="col-6">
                        <button type="button" wire:click="confirmarFoto(1, '0')" class="btn btn-danger-light my-2 w-100" wire:loading.attr="disabled" wire:target="confirmarFoto">
                            Eliminar Foto
                        </button>
                    </div>
                </div>
            @endif
        </div>

        <div class="row my-2">
            <a href="{{route('mediopago.inscribir', 'origen=scaner')}}" type="submit" class="btn btn-warning-light my-5">
                Inscribir Con Formulario
            </a>
        </div>
    </div>

@push('js')
<script>
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const ctx = canvas.getContext('2d');
    const capturarBtn = document.getElementById('capturarBtn');
    const fileInput = document.getElementById('imagen');

    // 1. Acceder a la cámara
    navigator.mediaDevices.getUserMedia({ video: true, video:{facingMode: 'environment'} })
        .then(stream => { video.srcObject = stream; })
        .catch(err => { console.error("Error al acceder a la cámara:", err); });

    // 2. Capturar el fotograma
    capturarBtn.addEventListener('click', () => {
        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
        // 3. Convertir a URL de datos
        const dataURL = canvas.toDataURL('image/png');
        //console.log(dataURL); // Puedes usar esto para mostrar la imagen
        
        // 4. Crear un objeto File y asignarlo al input
        if(dataURL)
        {
            @this.capturarImagen(dataURL);            
        }
         //fetch(dataURL)
        //    .then(res => res.blob())
        //    .then(blob => {
        //        @this.capturarImagen(dataURL);
        //    });
    });
</script>
@endpush
</div>