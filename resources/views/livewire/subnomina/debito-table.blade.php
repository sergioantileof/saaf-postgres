<div>
    <div class="row mb-3 border rounded-lg">
        <div class="col-xl-2 my-2">
            <label for="contrato" class="form-label">Contrato</label>
            <input type="text" class="form-control" wire:model="contrato" placeholder="Contrato">
        </div>
        <div class="col-xl-2 my-2">
            <label for="rut" class="form-label">Rut</label>
            <input type="text" class="form-control" wire:model="rut" placeholder="Rut">
        </div>
        <div class="col-xl-2 my-2">
            <label for="razon_social" class="form-label">Razón Social</label>
            <input type="text" class="form-control" wire:model="razon_social" placeholder="Razón Social">
        </div>
        <div class="col-xl-2 my-2">
            <label for="periodo" class="form-label">Periodo</label>
            <input type="date" class="form-control" wire:model="periodo" placeholder="Periodo">
        </div>        
        <div class="col-xl-2 my-2">
            <button type="button" class="btn btn-primary-light m-2 mt-4" wire:click="filtrar" wire:target="filtrar" wire:loading.class="opacity-50" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="filtrar">Filtrar</span>
                <span wire:loading wire:target="filtrar">Filtrando</span>            
            </button>
            <button type="button" class="btn btn-secondary-light m-2 mt-4" wire:click="borrarFiltro" wire:target="borrarFiltro" wire:loading.class="opacity-50" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="borrarFiltro">Borrar Filtro</span>
                <span wire:loading wire:target="borrarFiltro">Borrando</span>
            </button>
            <button type="button" class="btn btn-warning-light m-2 mt-4" wire:click="exportarSelected" wire:target="exportarSelected" wire:loading.class="opacity-50" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="exportarSelected">Exportar</span>
                <span wire:loading wire:target="exportarSelected">Exportando</span>
            </button>
        </div>        
   </div>

    <div class="row my-3">
        <div class="table-responsive">
            <table class="table text-nowrap table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Período</th>
                        <th>Vencimiento</th>
                        <th>Contrato</th>
                        <th>Rut</th>
                        <th>Razón Social</th>
                        <th>Folio</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($debitos as $debito)
                        <tr scope="row">
                            <td>{{$debito->id}}</td>
                            <td>{{ucwords($debito->periodo)}}</td>
                            <td>{{ucwords($debito->vencimiento)}}</td>
                            <td>{{ucwords($debito->contrato)}}</td>
                            <td>{{ucwords($debito->rut)}}</td>
                            <td>{{ucwords($debito->razon_social)}}</td>
                            <td>{{ucwords($debito->folio_documento)}}</td>
                            <td>{{ucwords($debito->total)}}</td>
                            <td>{{ucwords($debito->estadoTable->titulo)}}</td>
                            <td>
                                @can('nominas.subnominas.ver.debitos.detalle')
                                    <a class="btn btn-secondary-light m-1" href="{{ route('subnominas.debitos.detalle', $debito->id) }}">Ver Detalle</a>
                                @endcan

                                @can('nominas.subnominas.ver.sin.envios')
                                    <button type="button" class="btn btn-success-light m-1" wire:click="verEnviosEmails('{{$debito->rut}}', '{{$debito->contrato}}')">Ver Envíos</button>
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if($debitos->hasPages())
                <div class="row pt-3">{{$debitos->links()}}</div>
            @endif
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="detalleEnviosEmailsModal" tabindex="-1" aria-labelledby="detalleEnviosEmailsModalLabel" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="detalleEnviosEmailsModalLabel">
                        Envíos de Emails
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row text-left text-bold text-success pt-2 m-4 border">
                        <div class="row mx-1">
                            <div class="table-responsive">
                                <table id="tabla-paginada" class="table table-bordered text-nowrap" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>Período</th>
                                            <th>Email</th>
                                            <th>Contrato/Póliza</th>
                                            <th>Tipo Envío</th>
                                            <th>Evento Envío</th>
                                            <th>Fecha Envío</th>
                                            <th>Evento Lectura</th>
                                            <th>Fecha Lectura</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if(!empty($enviosEmails))
                                            @foreach($enviosEmails as $envioEmail)
                                            <tr>
                                                <td>{{$envioEmail->periodo}}</td>
                                                <td>{{$envioEmail->email}}</td>
                                                <td>{{$envioEmail->parametro4}}</td>
                                                <td>{{ucwords($envioEmail->tipo_envio)}}</td>
                                                <td>{{ucwords($envioEmail->evento)}}</td>
                                                <td>{{$envioEmail->evento_fecha}}</td>
                                                <td>{{ucwords($envioEmail->evento_2)}}</td>
                                                <td>{{$envioEmail->evento_2_fecha}}</td>
                                            </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <th colspan="8">No existen registros para este rut</th>
                                            </tr>                                    
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>            
            </div>
        </div>
    </div>
    @push('js')
        <script>
            Livewire.on('alerta', function(msj){
                Swal.fire('Mensaje', msj.titulo, msj.icono)
            });
            Livewire.on('modal', function(msj){
                $('#'+msj.id).modal(msj.estado);
            });
        </script>
    @endpush
</div>