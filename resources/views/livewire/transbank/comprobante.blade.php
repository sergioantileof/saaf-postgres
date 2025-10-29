<div>
    <x-publico.general.top-ciclo titulo="comprobante" />
    <x-publico.general.barra-progreso titulo="contratación" porcentaje="100" />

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
                                                    {{$suscripcionMedioPago->periodicidadNombre}}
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
                                                    {{strtoupper($suscripcionMedioPago->moneda)}} {{$suscripcionMedioPago->monto}}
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
                                                    Día de Cobro {{$suscripcionMedioPago->dia_cobro}}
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
                                                    Plan: {{strtoupper($suscripcionMedioPago->productoPlan->titulo)}}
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
                                                        {{strtoupper($suscripcionMedioPago->medioPago->titulo)}}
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
                                                        {{strtoupper($suscripcionToken->codigo_autorizacion)}}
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
                                                        {{strtoupper($suscripcionToken->tarjeta_numero)}}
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
                                                        {{strtoupper($suscripcionToken->tarjeta_tipo)}}
                                                    </p>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-12 my-2 d-flex justify-content-end">
                            <a href="{{route('login', 'ide='.$userId.'&cod='.$codigoAcceso)}}" class="btn btn-primary m-2">Continúa La Configuración</a>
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