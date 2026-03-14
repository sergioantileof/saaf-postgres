<div>

    <div class="row my-2">
        <div class="col-xl-2 my-2">
            <label for="cliente" class="form-label">Nombre Cliente</label>
            <input type="text" class="form-control" wire:model="cliente">
        </div>
        <div class="col-xl-2 my-2">
            <label for="cliente" class="form-label">Rut Cliente</label>
            <input type="text" class="form-control" wire:model="rutDv">
        </div>
        <div class="col-xl-3 mt-3">
            <button type="button" class="btn btn-primary-light mt-3" wire:click="generarBusqueda" wire:loading.attr="disabled" wire:target="generarBusqueda">Filtrar</button>
            <button type="button" class="btn btn-secondary-light mt-3" wire:click="borrarBusqueda" wire:loading.attr="disabled" wire:target="borrarBusqueda">Borrar Filtros</button>
        </div>        
    </div>  

    <div class="row">
        <div class="table-responsive">
            <table id="tableSuscripciones" class="table text-nowrap table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>Cliente</th>
                        <th>Rut</th>
                        <th>Medio de Pago</th>
                        <th>Identificador</th>
                        <th>Día de Cobro</th>
                        <th>Monto</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($clientesMediosPagos as $clienteMedioPago)
                        <tr scope="row">
                            <td>{{ucwords($clienteMedioPago->nombres)}} {{ucwords($clienteMedioPago->apellidos)}} {{ucwords($clienteMedioPago->apellido_materno)}}</td>
                            <td>{{ucwords($clienteMedioPago->rut)}}-{{ucwords($clienteMedioPago->dv)}}</td>
                            <td>{{ucwords($clienteMedioPago->titulo)}}</td>
                            <td>{{ucwords($clienteMedioPago->identificador)}}</td>
                            <td>{{ucwords($clienteMedioPago->dia_cobro)}}</td>
                            <td>{{$clienteMedioPago->moneda}} {{number_format($clienteMedioPago->monto, 0, ',', '.') }}</td>
                            <td>{{ucwords($clienteMedioPago->estadoTitulo)}}</td>
                            <td>
                                <button type="button" class="btn btn-success-light m-1" wire:click="verQR({{$clienteMedioPago->id}})" wire:loading.attr="disabled" wire:target="verQR">QR</button>
                                <button type="button" class="btn btn-warning-light m-1" wire:click="verDetalle({{$clienteMedioPago->id}})" wire:loading.attr="disabled" wire:target="verDetalle">Detalle</button>
                                <button type="button" class="btn btn-teal-light m-1" wire:click="verCliente({{$clienteMedioPago->id}})" wire:loading.attr="disabled" wire:target="verCliente">Cliente</button>
                                <button type="button" class="btn btn-secondary-light m-1" wire:click="editarCliente({{$clienteMedioPago->id}})" wire:loading.attr="disabled" wire:target="editarCliente">Editar Cliente</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if($clientesMediosPagos->hasPages())
                <div class="row pt-3">{{$clientesMediosPagos->links()}}</div>
            @endif
        </div>
    </div>

    {{--  ###########################        ZONA DE MODALES  ################################## --}}

    {{--  MODAL VER QR  --}}
    <div class="modal fade" id="formVerQR" tabindex="-1" aria-labelledby="formVerQRLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="formVerQRLabel">Ver QR</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>
                        Código QR para iniciar el proceso de Suscripción
                    </p>

                    <p class="text-center">
                        <img src="{{$urlVerQR}}" width="70%">
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{--  MODAL VER DETALLE  --}}
    <div class="modal fade" id="formVerDetalle" tabindex="-1" aria-labelledby="formVerDetalleLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="formVerDetalleLabel">Detalle</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>
                        Detalle de la Suscripción
                    </p>
                    @empty(!$clienteMedioPagoList)
                        <div class="row">
                            <table class="table text-nowrap table-bordered my-3" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>ID Suscripción</th>
                                        <th>Cliente</th>
                                        <th>Moneda</th>
                                        <th>Monto</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr scope="row">
                                        <td>{{ucwords($clienteMedioPagoList->id)}}</td>
                                        <td>{{ucwords($clienteMedioPagoList->cliente->nombres)}} {{ucwords($clienteMedioPagoList->cliente->apellidos)}} {{ucwords($clienteMedioPagoList->cliente->apellido_materno)}}</td>
                                        <td>{{ucwords($clienteMedioPago->moneda)}}</td>
                                        <td>{{$clienteMedioPago->moneda}} {{number_format($clienteMedioPago->monto, 0, ',', '.') }}</td>
                                    </tr>
                                </tbody>
                            </table>

                            <table class="table text-nowrap table-bordered my-3" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Identificador</th>
                                        <th>Cliente</th>
                                        <th>Medio de Pago</th>
                                        <th>Banco / Empresa</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr scope="row">
                                        <td>{{ucwords($clienteMedioPagoList->identificador)}}</td>
                                        <td>{{ucwords($clienteMedioPagoList->dia_cobro)}}</td>
                                        <td>{{ucwords($clienteMedioPagoList->medio_pago->titulo)}}</td>
                                        <td>
                                            @if(isset($clienteMedioPagoList->pagable->titulo))
                                                {{$clienteMedioPagoList->pagable->codigo}} - {{ucwords($clienteMedioPagoList->pagable->titulo)}}
                                            @elseif(isset($clienteMedioPagoList->pagable->razon_social))
                                            {{number_format($clienteMedioPagoList->pagable->rut, 0, ',', '.')}}-{{ucwords($clienteMedioPagoList->pagable->dv)}}
                                            <br>
                                            <br>
                                            {{ucwords($clienteMedioPagoList->pagable->razon_social)}}
                                            @endif                                            
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            @empty(!$clienteMedioPagoList->suscripcion)
                                <table class="table text-nowrap table-bordered my-3" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>Proveedor</th>
                                            <th>Código Autorización</th>
                                            <th>Tipo Tarjeta</th>
                                            <th>Número Tarjeta</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr scope="row">
                                            <td>{{ucwords($clienteMedioPagoList->suscripcion->proveedor)}}</td>
                                            <td>{{ucwords($clienteMedioPagoList->suscripcion->codigo_autorizacion)}}</td>
                                            <td>{{ucwords($clienteMedioPagoList->suscripcion->tipo_tarjeta)}}</td>
                                            <td>{{ucwords($clienteMedioPagoList->suscripcion->numero_tarjeta)}}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            @endempty
                        </div>
                    @endempty
                </div>
            </div>
        </div>
    </div>

    {{--  MODAL VER CLIENTE  --}}
    <div class="modal fade" id="formVerCliente" tabindex="-1" aria-labelledby="formVerClienteLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="formVerClienteLabel">Detalle Cliente</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>
                        Detalle del Cliente
                    </p>
                    @empty(!$clienteDetalle)
                        <div class="row">
                            <div class="table-responsive">
                                <table class="table text-nowrap table-bordered my-3" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>Nombres</th>
                                            <th>Apellido Paterno</th>
                                            <th>Apellido Materno</th>
                                            <th>Rut</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr scope="row">
                                            <td>{{ucwords($clienteDetalle->nombres)}}</td>
                                            <td>{{ucwords($clienteDetalle->apellidos)}}</td>
                                            <td>{{ucwords($clienteDetalle->apellido_materno)}}</td>
                                            <td>{{number_format($clienteDetalle->rut, 0, ',', '.') }}-{{ucwords($clienteDetalle->dv)}}</td>
                                        </tr>
                                    </tbody>
                                </table>

                                <table class="table text-nowrap table-bordered my-3" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>Contacto Vía Celular</th>
                                            <th>Contacto Vía SMS</th>
                                            <th>Contacto Vía WSP</th>
                                            <th>Contacto Vía Email</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr scope="row">
                                            <td>{{ucwords($clienteDetalle->contactoCelular)}}</td>
                                            <td>{{($clienteDetalle->contacto_sms == '0') ? 'No' : 'Si'}}</td>
                                            <td>{{($clienteDetalle->contacto_wsp == '0') ? 'No' : 'Si'}}</td>
                                            <td>{{($clienteDetalle->contacto_email == '0') ? 'No' : 'Si'}}</td>                                        
                                        </tr>
                                    </tbody>
                                </table>

                                <table class="table text-nowrap table-bordered my-3" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>Sexo</th>
                                            <th>Fecha Nacimiento</th>
                                            <th>País</th>
                                            <th>Estado</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr scope="row">
                                            <td>{{ucwords($clienteDetalle->sexo)}}</td>
                                            <td>{{ucwords($clienteDetalle->fecha_nacimiento)}}</td>
                                            <td>{{ucwords($clienteDetalle->codigo_pais)}}</td>
                                            <td>{{ucwords($clienteDetalle->estado->titulo)}}</td>                                        
                                        </tr>
                                    </tbody>
                                </table>
                            </div>      
                        </div>
                    @endempty
                </div>
            </div>
        </div>
    </div>    

    {{--  MODAL VER CLIENTE  --}}
    <div class="modal fade" id="formEditarCliente" tabindex="-1" aria-labelledby="formEditarClienteLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="formEditarClienteLabel">Editar Cliente</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>
                        Detalle del Cliente
                    </p>
                    @empty(!$clienteDetalle)
                        <div class="row">
                            <div class="table-responsive">
                                <table class="table text-nowrap table-bordered my-3" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>Nombres</th>
                                            <th>Apellido Paterno</th>
                                            <th>Apellido Materno</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr scope="row">
                                            <td><input type="text" class="form-control" wire:model="cliNombre"></td>
                                            <td><input type="text" class="form-control" wire:model="cliPaterno"></td>
                                            <td><input type="text" class="form-control" wire:model="cliMaterno"></td>
                                        </tr>
                                    </tbody>
                                </table>

                                <table class="table text-nowrap table-bordered my-3" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>Contacto Vía Celular</th>
                                            <th>Contacto Vía SMS</th>
                                            <th>Contacto Vía WSP</th>
                                            <th>Contacto Vía Email</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr scope="row">
                                            <td>
                                                <select class="form-select" wire:model="cliContactoCelular">
                                                    <option value="">Elegir...</option>
                                                    <option value="1">Si</option>
                                                    <option value="0">No</option>
                                                </select>
                                            </td>
                                            <td>
                                                <select class="form-select" wire:model="cliContactoSms">
                                                    <option value="">Elegir...</option>
                                                    <option value="1">Si</option>
                                                    <option value="0">No</option>
                                                </select>
                                            </td>
                                            <td>
                                                <select class="form-select" wire:model="cliContactoWsp">
                                                    <option value="">Elegir...</option>
                                                    <option value="1">Si</option>
                                                    <option value="0">No</option>
                                                </select>                                                
                                            </td>
                                            <td>
                                                <select class="form-select" wire:model="cliContactoEmail">
                                                    <option value="">Elegir...</option>
                                                    <option value="1">Si</option>
                                                    <option value="0">No</option>
                                                </select>
                                            </td>                                        
                                        </tr>
                                    </tbody>
                                </table>

                                <table class="table text-nowrap table-bordered my-3" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>Sexo</th>
                                            <th>Fecha Nacimiento</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr scope="row">
                                            <td>
                                                <select class="form-select" wire:model="cliSexo">
                                                    <option value="">Elegir...</option>
                                                    <option value="F">Femenino</option>
                                                    <option value="M">Masculino</option>
                                                    <option value="N">No Informar</option>
                                                </select>                                                
                                            </td>
                                            <td><input type="date" class="form-control" wire:model="cliFechaNacimiento"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>      
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                            <button type="button" class="btn btn-primary" wire:click="procesoEditarCliente" wire:loading.attr="disabled" wire:target="procesoEditarCliente">Actualizar</button>
                        </div>                        
                    @endempty
                </div>
            </div>
        </div>
    </div>

</div>
@push('js')
<script>
    Livewire.on('modal', function(msj){
        $('#' + msj.id).modal(msj.estado);
    });
    Livewire.on('alerta', function(msj){
        Swal.fire('Mensaje', msj.titulo, msj.icono)
    });
</script>
@endpush