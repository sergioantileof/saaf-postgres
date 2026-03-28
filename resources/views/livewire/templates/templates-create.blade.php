<div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#crearBitacoraTipoModal">Nuevo Template</button>

    <div wire:ignore.self class="modal fade" id="crearBitacoraTipoModal" tabindex="-1" aria-labelledby="crearBitacoraTipoModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="crearBitacoraTipoModalLabel">
                        Crear Nuevo Template
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="create">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xl-4">
                                <label for="tipo" class="form-label">Tipo</label>
                                <select class="form-select" wire:model="tipo">
                                    <option value="">Elegir...</option>
                                    <option value="email adjuntos">Email con Adjuntos</option>
                                    <option value="email">Email</option>
                                    <option value="sms">SMS</option>
                                    <option value="llamado">Script Llamado</option>
                                    <option value="whatsapp">Whatsapp</option>
                                </select>
                                @error('tipo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-4">
                                <label for="cobro_id" class="form-label">Nómina</label>
                                <select class="form-select" wire:model="cobro_id">
                                    <option value="">Elegir...</option>
                                    @foreach($nominas as $nomina)
                                        <option value="{{$nomina->id}}">{{ucwords($nomina->titulo)}}</option>
                                    @endforeach
                                </select>
                                @error('cobro_id')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-4">
                                <label for="origen_contenido" class="form-label">Origen Contenido</label>
                                <select class="form-select" wire:model="origen_contenido">
                                    <option value="">Elegir...</option>
                                    <option value="archivo">Archivo HTML</option>
                                    <option value="texto">Campo Texto</option>
                                    <option value="template">Template WSP</option>
                                </select>
                                @error('origen_contenido')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12">
                                <label for="nombre" class="form-label">Nombre</label>
                                <input type="text" class="form-control" wire:model="nombre">
                                @error('nombre')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12">
                                <label for="observacion" class="form-label">Observación</label>
                                <input type="text" class="form-control" wire:model="observacion">
                                @error('observacion')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>

                            <div class="col-xl-12 m-1">
                                <label for="texto" class="form-label">Texto</label>
                                <textarea class="form-control" wire:model="texto" rows="8"></textarea>
                                @error('texto')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12 m-1">
                                <label for="template_wsp" class="form-label">Nombre Template WSP</label>
                                <input type="text" class="form-control" wire:model="template_wsp">
                                @error('template_wsp')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>                            
                            <div class="col-xl-12 m-1">
                                <label for="fileHtml" class="form-label">Archivo HTML</label>
                                <input class="form-control form-control-lg" type="file" wire:model="fileHtml" onclick="fnDeleteArrayErrores()">
                                @error('fileHtml')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                                <div class="row">
                                    <div class="col-12" wire:loading wire:target="fileHtml">
                                        <p class="text-success text-center">
                                            Subiendo archivo...
                                        </p>
                                    </div>

                                    <div class="col-12" wire:loading wire:target="create">
                                        <p class="text-success text-center">
                                            Procesando los datos y el archivo...
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary" wire:click="create" wire:loading.attr="disabled" wire:target="create" >Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@push('js')
<script>
    Livewire.on('cerrar-modal', function(msj){
        $('#crearBitacoraTipoModal').modal('hide');
    });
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