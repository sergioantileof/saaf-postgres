<div>
    <x-jet.header-logo-app-publica />

    <div class="card custom-card p-3">
        <h5 class="my-2">Subir Foto Cedula de Identidad</h5>
        <h6 class="my-2 text-success">Toma una foto del {{ucwords($tipo)}} de tu Carnet</h6>
        <div class="row my-2">

                <div>
                    <video id="video" width="100%"  autoplay></video>
                    <canvas id="canvas" width="550" height="650" style="display: none;"></canvas>
                    <button class="btn btn-success-light my-2 w-100" id="capturarBtn">Tomar Foto</button>
                </div>


                {{-- Vista previa de la imagen (opcional) --}}
                @if($imagen2)
                    <div class="mb-3">
                        <img src="{{$imagen2}}" alt="Vista previa" class="img-fluid mb-3" style="max-width: 100%; height: auto; object-fit: cover;">
                    </div>
                @endif

                {{-- Vista previa de la imagen (opcional) --}}
                @if($imagen)
                    <div class="row mb-3">
                        <div class="col-9" style="border: 1px solid red;">
                            <img src="{{$imagen}}" alt="Vista previa" class="img-fluid mb-3" style="max-width: 100%; height: auto; object-fit: cover;">
                        </div>
                    </div>
                @endif
                    
                @if($imagen2 || $imagen)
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

            {{-- Formulario con Bootstrap --}}
            <form wire:submit.prevent="grabarImagen">

                {{-- Input para subir archivo --}}
                <div class="my-4">
                    <label for="imagen" class="form-label">Seleccionar la foto del {{ucwords($tipo)}}</label>
                    <input wire:model="imagen" type="file" class="form-control" id="imagen">
                    @error('imagen')
                        <span class="error text-danger">{{$message}}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    {{-- Botón de subir --}}
                    <button type="submit" class="btn btn-primary-light my-2 w-100" wire:loading.attr="disabled" wire:target="grabarImagen">Subir Foto</button>
                </div>


            </form>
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