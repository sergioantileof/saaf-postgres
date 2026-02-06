<div>
    <x-jet.header-logo-app-publica />

    <div class="card custom-card">
        <div class="card-body p-5">
            <div class="row d-flex justify-content-center">
                <div class="col-xl-3 mx-2">
                    <div class="row gy-3">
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
                    </div>
                </div>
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