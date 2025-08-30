<div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#crearEstadoModuloModal">Asociar Estado a Módulo</button>

    <div wire:ignore.self class="modal fade" id="crearEstadoModuloModal" tabindex="-1" aria-labelledby="crearEstadoModuloModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form wire:submit.prevent="create">
                    <div class="modal-header">
                        <h6 class="modal-title" id="crearEstadoModuloModalLabel">
                            Asociar Estado a Módulo
                        </h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xl-12 mb-2">
                                <label for="estado_id" class="form-label">Estado</label>
                                <select class="form-select" wire:model="estado_id">
                                    <option value="">Elegir...</option>
                                    @foreach($estados as $estado)
                                        <option value="{{$estado->id}}">{{ucwords($estado->titulo)}}</option>
                                    @endforeach
                                </select>
                                @error('estado_id')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12 mb-2">
                                <label for="modulo" class="form-label">Módulo</label>
                                <select class="form-select" wire:model="modulo">
                                    <option value="">Elegir...</option>
                                    <option value="agenda_procesos">Agenda Procesos</option>
                                    <option value="alertas">Alertas</option>
                                    <option value="caja">Caja</option>
                                    <option value="clientes">Clientes</option>
                                    <option value="comprobante">Comprobantes</option>
                                    <option value="contactos">Contactos</option>
                                    <option value="credito">Créditos</option>
                                    <option value="deudas">Detalle Nóminas</option>
                                    <option value="empresas">Empresas</option>
                                    <option value="rendicion">Rendiciones</option>
                                    <option value="requerimientos">Requerimientos</option>
                                    <option value="users">Usuarios</option>
                                </select>
                                @error('modulo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-12 mb-2">
                                <label for="color" class="form-label">Color</label>
                                <select class="form-select" wire:model="color">
                                    <option value="">Elegir...</option>
                                    <option value="danger">Danger</option>
                                    <option value="dark">Dark</option>
                                    <option value="info">Info</option>
                                    <option value="light">Light</option>
                                    <option value="primary">Primary</option>
                                    <option value="secondary">Secondary</option>
                                    <option value="success">Success</option>
                                    <option value="warning">Warning</option>
                                </select>
                                @error('color')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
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
        $('#crearEstadoModuloModal').modal('hide');
    });
    Livewire.on('alerta', function(msj){
        Swal.fire('Mensaje', msj.titulo, 'info')
    });
</script>
@endpush
</div>