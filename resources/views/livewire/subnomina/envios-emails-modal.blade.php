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
@push('js')
<script>
    Livewire.on('abrir-modal', function(msj){
        if(msj.modal == 'detalle')
        {
            $('#detalleModal').modal('show');

        }else if(msj.modal == 'detalleEmail')
        {
            $('#detalleEnviosEmailsModal').modal('show'); 

        }else{
            
            $('#formNuevoContactoModal').modal('show');
        
        }
    });
    Livewire.on('cerrar-modal', function(msj){
        if(msj.modal == 'detalle')
        {
            $('#detalleModal').modal('hide');  

        }else if(msj.modal == 'detalleEmail')
        {
            $('#detalleEnviosEmailsModal').modal('hide');  

        }else{

            $('#formNuevoContactoModal').modal('hide');
        }
    });
    Livewire.on('alerta', function(msj){
        Swal.fire('Mensaje', msj.titulo, 'info')
    });
</script>
@endpush
</div>