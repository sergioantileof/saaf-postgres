<div>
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
                                            <th>{{$envioEmail->periodo}}</th>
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
                    <div class="modal-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>               
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="detalleModal" tabindex="-1" aria-labelledby="detalleModalLabel" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="detalleModalLabel">
                        Contactos
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                @if(!empty($contactos))
                    <div class="modal-body">
                        <div class="row text-left text-bold text-success pt-2 m-4 border">
                            <div class="row mx-1">
                                <table id="tabla-paginada" class="table table-bordered text-nowrap" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>Código</th>
                                            <th>Nombre</th>
                                            <th>Valor</th>
                                            <th>Monto</th>
                                            <th>Estado</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($contactos as $contacto)
                                        <tr>
                                            <th>{{$contacto->codigo}}</th>
                                            <td>{{ucwords($contacto->nombre) }}</td>
                                            <td>{{$contacto->valor }}</td>
                                            <td>{{ucwords($contacto->tipo) }}</td>
                                            <td>{{ucwords($contacto->estado->titulo) }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="modal-footer d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                            <button type="button" class="btn btn-success" wire:click="formAgregarContactos">Nuevo Contacto</button>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="formNuevoContactoModal" tabindex="-1" aria-labelledby="formNuevoContactoModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formNuevoContactoModalLabel">
                        Crear nuevo contacto
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="createContacto">
                    <div class="modal-body">
                        <div class="col-xl-12 my-2">
                            <label for="cliente_rut" class="form-label">Rut</label>
                            <input type="text" class="form-control" value="{{!empty($cliente->rut) ? $cliente->rut : NULL}}" disabled>
                        </div>
                        <div class="col-xl-12 my-2">
                            <label for="codigo" class="form-label">Código</label>
                            <select class="form-select" name="codigo" wire:model="codigo">
                                <option>Elegir...</option>
                                @foreach($codigosDeuda as $codigoDeuda)
                                    <option value="{{$codigoDeuda->codigo}}">{{ucwords($codigoDeuda->codigo)}}</option>
                                @endforeach
                            </select>
                            @error('codigo')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 my-2">
                            <label for="nombre" class="form-label">Nombres</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombres" wire:model="nombre">
                            @error('nombre')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 my-2">
                            <label for="tipo" class="form-label">Tipo Contacto</label>
                            <select class="form-select" aria-label="Default select example" name="tipo" wire:model="tipo">
                                <option>Elegir...</option>
                                <option value="email">Email</option>
                                <option value="celular">Celular</option>
                                <option value="teléfono">Teléfono</option>
                            </select>
                            @error('tipo')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 my-2">
                            <label for="valor" class="form-label">Valor (Email, Celular o Teléfono Fijo)</label>
                            <input type="text" class="form-control" id="valor" name="valor" placeholder="Valor" wire:model="valor">
                            @error('valor')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary" wire:click="createContacto" wire:loading.attr="disabled" wire:target="createContacto" >Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Start:: row-4 -->
    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-body">
                    <div class="row mb-2 border">
                        <label for="form-text" class="form-label fs-14 text-dark mt-2">Búsqueda</label>
                        <div class="col-sm-12 col-md-6 col-xl-3 my-2">
                            <input type="text" wire:model.live="contrato" class="form-control" placeholder="Escribe el Contrato o Póliza">
                        </div>
                        <div class="col-sm-12 col-md-6 col-xl-3 my-2">
                            <input type="text" wire:model.live="rut" class="form-control" placeholder="Escribe el Rut">
                        </div>
                        <div class="col-sm-12 col-md-6 col-xl-3 my-2">
                            <input type="text" wire:model.live="razon_social" class="form-control" placeholder="Escribe la Razón Social">
                        </div>
                        <div class="col-sm-12 col-md-6 col-xl-3 my-2">
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" placeholder="Ingresar Rut" aria-label="Ingresar Rut" aria-describedby="button-addon2" wire:model="rutContacto">
                                <button class="btn btn-primary" type="button" id="button-addon2" wire:click="verContactos">Ver Contactos</button>
                            </div>
                        </div>

                    </div>
                    <div class="row border p-1">
                        <div class="table-responsive">
                            <table id="file-export" class="table table-bordered text-nowrap" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Período</th>
                                        <th>Vencimiento</th>
                                        <th>Contrato</th>
                                        <th>Rut</th>
                                        <th>Razón Social</th>
                                        <th>Folio</th>
                                        <th>Total</th>
                                        <th>Envíos</th>
                                        <th>Reenviar</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach( $subnominas as $subnomina )
                                    <tr>
                                        <td>{{ $subnomina->periodo }}</td>
                                        <td>{{ $subnomina->vencimiento }}</td>
                                        <td>{{ $subnomina->contrato }}</td>
                                        <td>{{ $subnomina->rut }}</td>
                                        <td>{{ ucwords($subnomina->razon_social) }}</td>
                                        <td>{{ $subnomina->folio_documento }}</td>
                                        <td>{{ number_format($subnomina->total, 0, ',', '.') }}</td>
                                        <td>
                                            @can('nominas.subnominas.ver.sin.envios')
                                                <button type="button" class="btn btn-secondary" wire:click="verEnviosEmails('{{$subnomina->rut}}')" wire:loading.class="opacity-50" wire:loading.attr="disabled">Ver Envíos</button>
                                            @endcan
                                        </td>
                                        <td>
                                            @can('nominas.archivos.reenviar')
                                                <a class="btn btn-secondary m-1" wire:click="reenvioEmailSubnomina('{{$subnomina->rut}}', '{{$subnomina->contrato}}', '{{$subnomina->periodo}}')" wire:loading.class="opacity-50" wire:loading.attr="disabled">Reenviar</a>
                                            @endcan
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            <div class="row py-4">
                                {{$subnominas->links()}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End:: row-4 -->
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

        function confirmacion(id, accion, titulo)
        {

            Swal.fire({
                        title: titulo,
                        showCancelButton: true,
                        confirmButtonText: 'Confirmar'
            }).then((result)=>{
                
                if (result.isConfirmed) {
                    
                    if( accion == 'descarga' ){
                        window.location.href = route('subnominas.descarga', id);
                    }else if( accion == 'reenviar' ){
                        window.location.href = route('subnominas.reenviar', id);
                    }
                
                }
            });
        }
    </script>
    @endpush
</div>