<div>
    <div class="row my-3">
        <div class="table-responsive">
            <table class="table text-nowrap table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Tipo</th>
                        <th>Nombre</th>
                        <th>Origen Contenido</th>
                        <th>Nómina</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($templates as $template)
                        <tr scope="row">
                            <td>{{$template->id}}</td>
                            <td>{{$template->tipo}}</td>
                            <td>{{ucwords($template->nombre)}}</td>
                            <td>{{ucwords($template->origen_contenido)}}</td>
                            <td>{{ucwords($template->nomina->titulo)}}</td>
                            <td>{{ucwords($template->estado->titulo)}}</td>
                            <td>
                                <button type="button" class="btn btn-warning-light m-1" wire:click="formActualizar({{$template->id}})" title="Editar y modificar">Editar</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="formModificarModal" tabindex="-1" aria-labelledby="formModificarModalLabel" aria-hidden="true" role="dialog">
        <div class="modal-dialog modal-lg" role="document" style="width: 100%;">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formModificarModalLabel">
                        Actualizar
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form wire:submit="procesoActualizar">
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
                            <div class="col-xl-12">
                                <label for="nombre" class="form-label">Archivo Actual</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" aria-describedby="inputGroupFileAddon04" aria-label="Upload" value="{{$archivo}}" disabled>
                                    <button type="button"  class="btn btn-primary-light" wire:click="descargarArchivo">Descargar</button>
                                </div>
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

                                    <div class="col-12" wire:loading wire:target="procesoActualizar">
                                        <p class="text-success text-center">
                                            Procesando los datos y el archivo...
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                        <div class="modal-footer d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                            <button type="button" class="btn btn-primary" wire:click="procesoActualizar" wire:loading.class="opacity-50" wire:loading.attr="disabled">Modificar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @push('js')
        <script>
            Livewire.on('alerta', function(msj){
                Swal.fire('Mensaje', msj.titulo, 'info')
            });
            Livewire.on('modal', function(msj){
                $('#'+msj.id).modal(msj.estado);
            });
        </script>
    @endpush
</div>