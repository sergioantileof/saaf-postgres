<div>
    <!-- Start:: row-4 -->
    <div class="row">
        <div class="col-xl-12">
            <!--<form>-->
                <div class="card custom-card">
                    <div class="card-body">
                       <div class="table-responsive">
                            <table class="table text-nowrap table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Tipo</th>
                                        <th>Evento</th>
                                        <th>Secuencia</th>
                                        <th>Tiempo (Días)</th>
                                        <th>Usuario</th>
                                        <th>Estado</th>
                                        <th>Nómina</th>
                                        <th>Creado</th>
                                        <th>&nbsp;</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(!empty($comunicaciones))
                                        @foreach($comunicaciones as $comunicacion)
                                            <tr scope="row">
                                                <td>{{ucwords($comunicacion->tipo)}}</td>
                                                <td>{{ucwords($comunicacion->evento)}}</td>
                                                <td>{{$comunicacion->secuencia}}</td>
                                                <td>{{$comunicacion->tiempo}}</td>
                                                <td>{{ucwords($comunicacion->user->name)}} {{ucwords($comunicacion->user->lastname)}}</td>
                                                <td>{{ucwords($comunicacion->estado->titulo)}}</td>
                                                <td>{{ucwords($comunicacion->nomina->titulo)}}</td>
                                                <td>{{$comunicacion->created_at->format('d-m-Y')}}</td>
                                                <td>
                                                    @can('nominas.comunicaciones.modificar')
                                                        <a wire:click="formActualizaMedioPago({{$comunicacion->id}})" class="px-2 btn btn-danger-light btn-wave" wire:loading.class="opacity-50" wire:loading.attr="disabled">Modificar</a>
                                                    @endcan
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                       </div>
                    </div>
                </div>
            <!--</form>-->
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="modificarCobroComunicacionModal" tabindex="-1" aria-labelledby="modificarCobroComunicacionModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="crearCobroComunicacionModalLabel">
                        Crear Nueva Comunicación
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="modificarCobroComunicacion">
                    <div class="modal-body">
                        <div class="container">
                            <div class="row p-4">
                                <div class="col-12 my-1">
                                    <label for="cobro_id" class="form-label">Nómina</label>
                                    <select class="form-select @error('cobro_id') is-invalid @enderror" name="cobro_id" wire:model.live="cobro_id" required>
                                        <option value="">Elegir...</option>
                                        @foreach($nominas as $nomina)
                                            <option value="{{$nomina->id}}">{{ucwords($nomina->titulo)}}</option>
                                        @endforeach
                                    </select>
                                    @error('cobro_id')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-12 my-1">
                                    <label for="template_id" class="form-label">Template</label>
                                    <select class="form-select @error('template_id') is-invalid @enderror" name="template_id" wire:model.live="template_id" required>
                                        <option value="">Elegir...</option>
                                        @foreach($templates as $template)
                                            <option value="{{$template->id}}">{{ucwords($template->nombre)}}</option>
                                        @endforeach
                                    </select>
                                    @error('template_id')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-12 my-1">
                                    <label for="tipo" class="form-label">Tipo</label>
                                    <select class="form-select @error('tipo') is-invalid @enderror" name="tipo" wire:model.live="tipo" required>
                                        <option value="">Elegir...</option>
                                        <option value="sms">SMS</option>
                                        <option value="email">Email</option>
                                        <option value="wsp">Wsp</option>
                                    </select>
                                    @error('tipo')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-12 my-1">
                                    <label for="evento" class="form-label">Evento</label>
                                    <select class="form-select @error('evento') is-invalid @enderror" name="evento" wire:model.live="evento" required>
                                        <option value="">Elegir...</option>
                                        <option value="inicial">Inicial</option>
                                        <option value="no leído">No Leído</option>
                                        <option value="leído">Leído</option>
                                    </select>
                                    @error('evento')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-12 my-1">
                                    <label for="secuencia" class="form-label">Secuencia</label>
                                    <select class="form-select @error('secuencia') is-invalid @enderror" name="secuencia" wire:model.live="secuencia" required>
                                        <option value="1">Primero</option>
                                        <option value="2">Segundo</option>
                                        <option value="3">Tercero</option>
                                        <option value="4">Cuarto</option>
                                        <option value="5">Quinto</option>
                                    </select>
                                    @error('secuencia')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-12 my-1">
                                    <label for="tiempo" class="form-label">Tiempo (Días)</label>
                                    <input type="text" class="form-control @error('tiempo') is-invalid @enderror" name="tiempo" wire:model.live="tiempo" required>
                                    @error('tiempo')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-12 my-1">
                                    <label for="estado_id" class="form-label">Estado</label>
                                    <select class="form-select @error('estado_id') is-invalid @enderror" name="estado_id" wire:model.live="estado_id" required>
                                        <option value="">Elegir...</option>
                                        @foreach($estados as $estado)
                                            <option value="{{$estado->id}}">{{ucwords($estado->titulo)}}</option>
                                        @endforeach
                                    </select>
                                    @error('estado_id')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-12 my-1">
                                    <label for="observacion" class="form-label">Observación</label>
                                    <input type="text" class="form-control" name="observacion" wire:model="observacion">
                                    @error('observacion')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary" wire:click="modificarCobroComunicacion" wire:loading.attr="disabled" wire:target="modificarCobroComunicacion" >Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End:: row-4 -->
    @push('js')
        <script>
            Livewire.on('alerta', function(msj){
                Swal.fire('Mensaje', msj.titulo, 'info')
            });
            Livewire.on('abrirModal', function(msj){
                $('#'+msj.id).modal(msj.estado);
            });
        </script>
    @endpush
</div>