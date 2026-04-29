<div>
    <!-- Start:: row-4 -->
    <div class="row">
        <div class="col-xl-12">
            <h5>Nómina <span class="text-success">{{ucwords($nomina->titulo)}}</span></h5>
            <div class="card custom-card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table text-nowrap table-bordered" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Título</th>
                                    <th>Tipo</th>
                                    <th>Periodicidad</th>
                                    <th>Acción</th>
                                    <th>Estado</th>
                                    <th>Ciclos</th>
                                    <th>&nbsp;</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(!empty($comunicaciones))
                                    @foreach($comunicaciones as $comunicacion)
                                        <tr scope="row">
                                            <td>{{ucwords($comunicacion->id)}}</td>
                                            <td>{{ucwords($comunicacion->titulo)}}</td>
                                            <td>{{ucwords($comunicacion->tipo)}}</td>
                                            <td>{{ucwords($comunicacion->periodicidad)}}</td>
                                            <td>{{ucwords($comunicacion->accion)}}</td>
                                            <td>{{ucwords($comunicacion->estado->titulo)}}</td>
                                            <td>{{ucwords($comunicacion->ciclos->count())}}</td>
                                            <td>
                                                <div class="btn-group">
                                                    @can('nominas.comunicaciones.modificar')
                                                        <a wire:click="formActualizaMedioPago({{$comunicacion->id}})" class="btn btn-danger-light" wire:loading.class="opacity-50" wire:loading.attr="disabled" wire:target="formActualizaMedioPago">Modificar</a>
                                                    @endcan
                                                    @can('nominas.comunicaciones.ciclos')
                                                        <a href="{{route('cobros.comunicaciones.ciclos', [$comunicacion->id, $comunicacion->cobro_id])}}"  class="btn btn-warning-light" wire:loading.class="opacity-50" wire:loading.attr="disabled">Ciclos</a>
                                                    @endcan
                                                    @can('nominas.comunicaciones.agendar')
                                                        <a wire:click="formAgendarEnvio({{$comunicacion->id}})" class="btn btn-success-light" wire:loading.class="opacity-50" wire:loading.attr="disabled" wire:target="formAgendarEnvio">Agendar Envío</a>
                                                    @endcan
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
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
                        <div class="row">
                            <div class="col-12 my-2">
                                <label for="titulo" class="form-label">Título</label>
                                <input type="text" class="form-control" wire:model="titulo">
                                @error('titulo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-12 my-2">
                                <label for="tipo" class="form-label">Tipo</label>
                                <select class="form-select" wire:model="tipo">
                                    <option value="">Elegir...</option>
                                    <option value="email">Email</option>
                                    <option value="sms">SMS</option>
                                    <option value="whatsapp">Whatsapp</option>
                                    <option value="llamado">Llamado</option>
                                </select>
                                @error('tipo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-12 my-2">
                                <label for="periodicidad" class="form-label">Periodicidad</label>
                                <select class="form-select" wire:model="periodicidad">
                                    <option value="">Elegir...</option>
                                    <option value="diario">Diario</option>
                                    <option value="semanal">Semanal</option>
                                    <option value="quicenal">Quicenal</option>
                                    <option value="mensual">Mensual</option>
                                    <option value="único">Único</option>
                                </select>
                                @error('periodicidad')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-12 my-2">
                                <label for="accion" class="form-label">Acción</label>
                                <select class="form-select" wire:model="accion">
                                    <option value="">Elegir...</option>
                                    <option value="manual">Manual</option>
                                    <option value="automático">Automático</option>
                                </select>
                                @error('accion')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>                            
                            <div class="col-12 my-2">
                                <label for="estado_id" class="form-label">Estado</label>
                                <select class="form-select" wire:model="estado_id">
                                    <option value="">Elegir...</option>
                                    <option value="1">Activo</option>
                                    <option value="2">Inactivo</option>
                                </select>
                                @error('estado_id')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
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

    <div wire:ignore.self class="modal fade" id="formAgendarEnvioComunicacionModal" tabindex="-1" aria-labelledby="formAgendarEnvioComunicacionModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formAgendarEnvioComunicacionModalLabel">
                        Agendar Envío de Comunicación
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="procesoAgendarEnvio">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12 my-2">
                                <label for="fechaEnvio" class="form-label">Fecha de Envío</label>
                                <div class="input-group">
                                    <input type="date" class="form-control" wire:model="fechaEnvio">
                                    <input type="time" class="form-control" wire:model="horaEnvio">
                                </div>
                                @error('fechaEnvio')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                                @error('horaEnvio')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror                                
                            </div>
                            <div class="col-12 my-2">
                                <label for="comunicacionCicloId" class="form-label">Tipo</label>
                                <select class="form-select" wire:model="comunicacionCicloId">
                                    <option value="">Elegir...</option>
                                    @empty(!$comunicacionesCiclos)
                                        @foreach($comunicacionesCiclos as $comunicacionCiclo)
                                        <option value="{{$comunicacionCiclo->id}}">{{$comunicacionCiclo->secuencia}} - {{$comunicacionCiclo->evento}} - {{$comunicacionCiclo->asunto}}</option>
                                        @endforeach
                                    @endempty
                                </select>
                                @error('comunicacionCicloId')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-12 my-2">
                                <label for="subnominaId" class="form-label">Subnómina</label>
                                <select class="form-select" wire:model="subnominaId">
                                    <option value="">Elegir...</option>
                                    @empty(!$subnominas)
                                        @foreach($subnominas as $subnomina)
                                        <option value="{{$subnomina->id}}">{{$subnomina->id}} - {{$subnomina->periodo}} - {{$subnomina->archivo}}</option>
                                        @endforeach
                                    @endempty
                                </select>
                                @error('subnominaId')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary-light" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary-light" wire:click="procesoAgendarEnvio" wire:loading.attr="disabled" wire:target="procesoAgendarEnvio" >Agendar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>    
    <!-- End:: row-4 -->
    @push('js')
        <script>
            Livewire.on('alerta', function(msj){
                Swal.fire('Mensaje', msj.titulo, msj.icono ?? 'info');
            });
            Livewire.on('abrirModal', function(msj){
                $('#'+msj.id).modal(msj.estado);
            });
        </script>
    @endpush
</div>