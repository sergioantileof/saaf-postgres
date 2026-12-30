<div>
    <x-jet.header-logo-app-publica />

    <div class="card custom-card p-3">
        <h5>Tómate una Selfie</h5>
        <div class="row my-2">

            <div>
                <video id="video" width="100%" autoplay></video>
                <canvas id="canvas" width="550" height="700" style="display: none;"></canvas>
                <button class="btn btn-success-light my-2 w-100" id="capturarBtn">Tomar Foto</button>
                @error('imagen')
                    <span class="error text-danger">{{$message}}</span>
                @enderror
            </div>


            {{-- Vista previa de la imagen (opcional) --}}
            @if($imagen2)
                <div class="mb-3">
                    <img src="{{$imagen2}}" alt="Vista previa" class="img-fluid mb-3" style="max-width: 100%; height: 100%; object-fit: cover;">
                </div>
            @endif

            @if($imagen2)
                <div class="row mb-3">
                    <div class="col-6">
                        <button type="button" wire:click="confirmarFoto({{$suscripcionesDocumentoId}}, '1')" class="btn btn-success-light my-2 w-100" wire:loading.attr="disabled" wire:target="confirmarFoto">
                            Confirmar Foto
                        </button>
                    </div>
                    <div class="col-6">
                        <button type="button" wire:click="confirmarFoto({{$suscripcionesDocumentoId}}, '0')" class="btn btn-danger-light my-2 w-100" wire:loading.attr="disabled" wire:target="confirmarFoto">
                            Eliminar Foto
                        </button>
                    </div>
                </div>
            @endif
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
    navigator.mediaDevices.getUserMedia({ video: true, video:{facingMode: 'user'} })
        .then(stream => { video.srcObject = stream; })
        .catch(err => { console.error("Error al acceder a la cámara:", err); });

    // 2. Capturar el fotograma
    capturarBtn.addEventListener('click', () => {
        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
        // 3. Convertir a URL de datos
        const dataURL = canvas.toDataURL('image/png');
        //console.log(dataURL); // Puedes usar esto para mostrar la imagen
        
        // 4. Crear un objeto File y asignarlo al input
        fetch(dataURL)
            .then(res => res.blob())
            .then(blob => {
                @this.capturarImagen(dataURL);
            });
    });
</script>
@endpush
</div>