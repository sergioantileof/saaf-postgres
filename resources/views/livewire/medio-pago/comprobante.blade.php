<div>
    <x-jet.header-logo-app-publica />

    <div class="card custom-card">
        <div class="card-body p-5">
            <div class="row d-flex justify-content-center">
                <div class="col-xl-3 mx-2">
                    <div class="row gy-3">
                        <div class="card-body p-0">
                            <div class="row">
                                @if($medioPagoCliente->suscripcion->codigo_respuesta === -1)
                                    <div class="col-2">
                                        <span class="text-danger h1"><i class="ri-error-warning-fill"></i></span>
                                    </div>
                                    <div class="col-9 pt-2">
                                        <span class="text-danger h6">Suscripción Rechazada</span>
                                    </div>
                                    <div class="col-12 pt-2">
                                        <h6>Puedes reintentar la suscripción</h6>
                                    </div>
                                @elseif($medioPagoCliente->suscripcion->codigo_respuesta === 0)
                                    <div class="col-2">
                                        <span class="text-success h1"><i class="ri-check-double-fill"></i></i></span>
                                    </div>
                                    <div class="col-9 pt-2">
                                        <span class="text-success h6">Suscripción Exitosa</span>
                                    </div>
                                    <div class="col-12 pt-2">
                                        <h6>Por favor infórmale este código al ejecutivo: <strong>{{$medioPagoCliente->folio}}</strong></h6>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="card custom-card border">
                            <div class="card-header">
                                <div class="card-title">
                                    Suscripción
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item mb-2">
                                        <div class="d-flex">
                                            <span class="me-2">
                                                <i class="ri-checkbox-circle-line fs-15 text-success"></i>
                                            </span>
                                            <div class="ms-2 flex-grow-1">
                                                <p class="fw-semibold fs-14 mb-1">
                                                    {{ucwords($medioPagoCliente->cliente->nombres)}} {{ucwords($medioPagoCliente->cliente->apellidos)}} {{ucwords($medioPagoCliente->cliente->apellido_materno)}}
                                                </p>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="list-group-item mb-2">
                                        <div class="d-flex">
                                            <span class="me-2">
                                                <i class="ri-checkbox-circle-line fs-15 text-success"></i>
                                            </span>
                                            <div class="ms-2 flex-grow-1">
                                                <p class="fw-semibold fs-14 mb-1">
                                                    Monto {{$medioPagoCliente->medio_pago->modena}}: {{number_format($medioPagoCliente->medio_pago->monto, 0, ',', '.')}}
                                                </p>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="list-group-item mb-2">
                                        <div class="d-flex">
                                            <span class="me-2">
                                                <i class="ri-checkbox-circle-line fs-15 text-success"></i>
                                            </span>
                                            <div class="ms-2 flex-grow-1">
                                                <p class="fw-semibold fs-14 mb-1">
                                                    Día de Cobro: {{$medioPagoCliente->medio_pago->dia_cobro}}
                                                </p>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="list-group-item mb-2">
                                        <div class="d-flex">
                                            <span class="me-2">
                                                <i class="ri-checkbox-circle-line fs-15 text-success"></i>
                                            </span>
                                            <div class="ms-2 flex-grow-1">
                                                <p class="fw-semibold fs-14 mb-1">
                                                    Estado Cliente: {{ucwords($medioPagoCliente->cliente->estado->titulo)}}
                                                </p>
                                            </div>
                                        </div>
                                    </li>                                    
                                </ul>
                            </div>
                        </div>

                        @if($medioPagoCliente->suscripcion->codigo_respuesta === -1)
                            <div class="col-12">
                                <a href="{{route('mediopago.tokenizacion', $medioPagoCliente->id)}}" class="btn btn-success-light m-2">Reintentar Suscripción</a>
                            </div>
                        @endif
                        
                                
                    </div>
                </div>

                @if($medioPagoCliente->suscripcion->codigo_respuesta !== -1)
                    <div class="col-xl-3 mx-2">
                        <div class="row gy-3">
                            <div class="col-xl-12 my-2">
                                <div class="card custom-card border">
                                    <div class="card-header">
                                        <div class="card-title">
                                            Medio de Pago
                                        </div>
                                    </div>
                                    <div class="card-body p-0">
                                        <ul class="list-group list-group-flush">
                                            <li class="list-group-item mb-2">
                                                <div class="d-flex">
                                                    <span class="me-2">
                                                        <i class="ri-checkbox-circle-line fs-15 text-success"></i>
                                                    </span>
                                                    <div class="ms-2 flex-grow-1">
                                                        <p class="fw-semibold fs-14 mb-1">
                                                            {{strtoupper($medioPagoCliente->suscripcion->codigo_respuesta)}}
                                                        </p>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="list-group-item mb-2">
                                                <div class="d-flex">
                                                    <span class="me-2">
                                                        <i class="ri-checkbox-circle-line fs-15 text-success"></i>
                                                    </span>
                                                    <div class="ms-2 flex-grow-1">
                                                        <p class="fw-semibold fs-14 mb-1">
                                                            {{strtoupper($medioPagoCliente->suscripcion->codigo_autorizacion)}}
                                                        </p>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="list-group-item mb-2">
                                                <div class="d-flex">
                                                    <span class="me-2">
                                                        <i class="ri-checkbox-circle-line fs-15 text-success"></i>
                                                    </span>
                                                    <div class="ms-2 flex-grow-1">
                                                        <p class="fw-semibold fs-14 mb-1">
                                                            {{strtoupper($medioPagoCliente->suscripcion->numero_tarjeta)}}
                                                        </p>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="list-group-item mb-2">
                                                <div class="d-flex">
                                                    <span class="me-2">
                                                        <i class="ri-checkbox-circle-line fs-15 text-success"></i>
                                                    </span>
                                                    <div class="ms-2 flex-grow-1">
                                                        <p class="fw-semibold fs-14 mb-1">
                                                            {{ucwords($medioPagoCliente->suscripcion->tipo_tarjeta)}}
                                                        </p>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="list-group-item mb-2">
                                                <div class="d-flex">
                                                    <span class="me-2">
                                                        <i class="ri-checkbox-circle-line fs-15 text-success"></i>
                                                    </span>
                                                    <div class="ms-2 flex-grow-1">
                                                        <p class="fw-semibold fs-14 mb-1">
                                                            {{ucwords($medioPagoCliente->suscripcion->estado->titulo)}}
                                                        </p>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@push('js')
<script>
    Livewire.on('alerta', function(msj){
        Swal.fire('Mensaje', msj.titulo, msj.icono);
    });
</script>
@endpush
</div>