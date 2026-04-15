<div>
    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">
                        Importar Novedades
                    </div>
                </div>
                <div class="card-body">

                    <x-jet.msj-sesion />

                    <div class="row">
                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-6 col-xxl-6">
                            <form wire:submit.prevent="procesoImportar">
                                <div class="modal-body">
                                    <p class="my-2">
                                        El archivo a importar no debe superar los 3 MB
                                    </p>
                                    <div class="row m-3">
                                        <label for="cobroId" class="form-label">Tipo Archivo</label>
                                        <select class="form-select" name="cargo_id" wire:model="tipoArchivo">
                                            <option value="">Elegir...</option>
                                            <option value="novedades">Novedades</option>
                                            <option value="respuestas">Respuestas</option>                                    
                                        </select>
                                        @error('tipoArchivo')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>
                                    <div class="row m-3">
                                        <label for="cobroId" class="form-label">Nómina</label>
                                        <select class="form-select" name="cargo_id" wire:model="cobroId">
                                            <option value="">Elegir...</option>
                                            @foreach($nominas as $nomina)
                                            <option value="{{$nomina->id}}">{{ucwords($nomina->titulo)}}</option>                                    
                                            @endforeach
                                        </select>
                                        @error('cobroId')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>
                                    <div class="row m-3">
                                        <label for="archivoString" class="form-label">Nombre Archivo</label>
                                        <input class="form-control form-control-lg" type="text" wire:model="archivoString">
                                        @error('archivoString')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>                                                                        
                                    <div class="row m-3">
                                        <label for="archivo" class="form-label">Archivo</label>
                                        <input class="form-control form-control-lg" type="file" wire:model="archivo" onclick="fnDeleteArrayErrores()">
                                        @error('archivo')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="row">
                                        <div class="col-12" wire:loading wire:target="archivo">
                                            <p class="text-success text-center">
                                                Subiendo archivo...
                                            </p>
                                        </div>

                                        <div class="row flex justify-content items-center my-3" wire:loading wire:target="procesoImportar">
                                            <div class="col-4 text-success fs-6">
                                                <div class="spinner-grow spinner-grow-sm me-4" role="status">
                                                    <span class="visually-hidden">...</span>
                                                </div>
                                                Procesando archivo...
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer d-flex justify-content-between">
                                    <button type="button" class="btn btn-secondary-light" data-bs-dismiss="modal">Cerrar</button>
                                    <button type="button" class="btn btn-primary-light" wire:click="procesoImportar" wire:loading.attr="disabled" wire:target="procesoImportar">Procesar Archivo</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@push('js')
    <script type="text/javascript">
        Livewire.on('alerta', function(msj){
            Swal.fire('Mensaje', msj.titulo, msj.icono)
        });
        function fnDeleteArrayErrores()
        {
            const elemento = document.getElementById('contenedorErrores');
            if(elemento)
            {
                elemento.innerHTML = '';
                @this.errores = [];
            }
        }
    </script>
@endpush
</div>
