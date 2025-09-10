<div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#crearRendicionRecaudadorModal">Nueva Rendición Recaudador</button>

    <div wire:ignore.self class="modal fade" id="crearRendicionRecaudadorModal" tabindex="-1" aria-labelledby="crearRendicionRecaudadorModal" data-bs-keyboard="false" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="crearRendicionRecaudadorModalLabel">
                        Nueva Rendición Recaudador
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="createCobro">
                    <div class="modal-body">
                        <div class="container">
                            <div class="row my-2">
                                <div class="col-4 my-3">
                                    <label for="recaudador_id" class="form-label">Recaudador</label>
                                    <select class="form-select" name="delimitador" wire:model="recaudador_id" required>
                                        <option value="">Elegir...</option>
                                        @foreach ($recaudadores as $recaudador)
                                        <option value="{{$recaudador->id}}">{{ucwords($recaudador->razon_social)}}</option>                                            
                                        @endforeach
                                    </select>
                                    @error('recaudador_id')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-4 my-3">
                                    <label for="disco_id" class="form-label">Disco</label>
                                    <select class="form-select" name="disco_id" wire:model="disco_id" required>
                                        <option value="">Elegir...</option>
                                        @foreach ($discos as $disco)
                                            <option value="{{$disco->id}}">{{ucwords($disco->id)}} - {{ucwords($disco->driver)}} - {{ucwords($disco->ruta)}}</option>                                            
                                        @endforeach
                                    </select>
                                    @error('disco_id')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-4 my-3">
                                    <label for="titulo" class="form-label">Título</label>
                                    <input type="text" class="form-control" placeholder="Título" wire:model="titulo">
                                    @error('titulo')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-12 my-3">
                                    <label for="cobro_id" class="form-label">Nómina</label>
                                    <select class="form-select" name="cobro_id" wire:model="cobro_id">
                                        <option value="">Elegir...</option>
                                        @foreach($nominas as $nomina)
                                            <option value="{{$nomina->id}}">{{$nomina->id}} - {{ucwords($nomina->titulo)}}</option>                                            
                                        @endforeach
                                    </select>
                                    @error('cobro_id')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>                                
                                <div class="col-12 my-3">
                                    <label for="archivo" class="form-label">Nombre del Archivo</label>
                                    <input type="text" class="form-control" placeholder="Nombre del Archivo" wire:model="archivo">
                                    @error('archivo')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-4 my-3">
                                    <label for="formato" class="form-label">Formato</label>
                                    <select class="form-select" name="formato" wire:model="formato" required>
                                        <option value="">Elegir...</option>
                                        <option value="excel">Excel</option>
                                        <option value="csv">CSV</option>
                                        <option value="txt">TXT</option>
                                    </select>
                                    @error('formato')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-4 my-3">                                
                                    <label for="delimitador" class="form-label">Delimitador</label>
                                    <select class="form-select" name="delimitador" wire:model="delimitador" required>
                                        <option value="">Elegir...</option>
                                        <option value="sin delimitador">Sin Delimitador</option>
                                        <option value="punto coma">Punto Coma</option>
                                        <option value="coma">Coma</option>
                                        <option value="ancho fijo">Ancho Fijo</option>
                                    </select>
                                    @error('delimitador')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>                                
                                <div class="col-4 my-3">
                                    <label for="union" class="form-label">Union</label>
                                    <select class="form-select" name="union" wire:model="union" required>
                                        <option value="">Elegir...</option>
                                        <option value="rut">Rut</option>
                                        <option value="cuenta">Cuenta</option>
                                    </select>
                                    @error('union')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>                                
                                <div class="col-4 my-3">
                                    <label for="validacion" class="form-label">Validación</label>
                                    <select class="form-select" name="validacion" wire:model="validacion" required>
                                        <option value="">Elegir...</option>
                                        <option value="inicio">Inicio del Archivo</option>
                                        <option value="archivo">Archivo Completo</option>
                                    </select>
                                    @error('validacion')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-4 my-3">
                                    <label for="genera_rendicion" class="form-label">Genera Rendición</label>
                                    <select class="form-select" name="genera_rendicion" wire:model="genera_rendicion" required>
                                        <option value="">Elegir...</option>
                                        <option value="manual">Manual</option>
                                        <option value="automática">Automática</option>
                                    </select>
                                    @error('genera_rendicion')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>                                
                                <div class="col-4 my-3">
                                    <label for="fila_inicio" class="form-label">Fila Inicio</label>
                                    <input type="number" class="form-control" placeholder="Fila Inicio" wire:model="fila_inicio">
                                    @error('fila_inicio')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>                                
                                <div class="col-12 my-3">
                                    <label for="observacion" class="form-label">Observación</label>
                                    <input type="text" class="form-control @error('observacion') is-invalid @enderror" placeholder="Observación" wire:model="observacion">
                                    @error('observacion')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-4 my-3">
                                    <label for="key_agenda_proceso" class="form-label">Key Agenda Procesos</label>
                                    <select class="form-select" wire:model="key_agenda_proceso" required>
                                        <option value="">Elegir...</option>
                                        <option value="importar-rendicion-dinamica">importar-rendicion-dinamica</option>
                                        <option value="importar-reporte-remuneraciones">importar-reporte-remuneraciones</option>
                                        <option value="importar-reporte-cca">importar-reporte-cca</option>
                                    </select>
                                    @error('key_agenda_proceso')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>                                                                
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary" wire:click="createCobro" wire:loading.attr="disabled" wire:target="createCobro" >Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@push('js')
    <script>
        Livewire.on('cerrar-modal', function(msj){
            $('#crearRendicionRecaudadorModal').modal('hide');
        });
        Livewire.on('alerta', function(msj){
            Swal.fire('Mensaje', msj.titulo, msj.icono)
        });        
    </script>
@endpush
</div>