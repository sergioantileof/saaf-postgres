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
                                                @can('nominas.comunicaciones.modificar')
                                                    <a wire:click="formActualizaMedioPago({{$comunicacion->id}})" class="px-2 btn btn-danger-light btn-wave m-1" wire:loading.class="opacity-50" wire:loading.attr="disabled">Modificar</a>
                                                @endcan
                                                @can('nominas.comunicaciones.ciclos')
                                                    <a href="{{route('cobros.comunicaciones.ciclos', [$comunicacion->id, $comunicacion->cobro_id])}}"  class="px-2 btn btn-warning-light btn-wave m-1" wire:loading.class="opacity-50" wire:loading.attr="disabled">Ciclos</a>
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