<div>
    <x-jet.header-logo-app-publica />

    <div class="card custom-card">
        <div class="card-body p-5">
            <div class="row d-flex justify-content-center">
                <div class="col-xl-3 mx-2">
                    <div class="row gy-3">
                        <div class="card-body p-0">
                            <div class="row">
                                @if($deuda->codigo_respuesta_1 === "-1")
                                    <div class="col-2">
                                        <span class="text-danger h1"><i class="ri-error-warning-fill"></i></span>
                                    </div>
                                    <div class="col-9 pt-2">
                                        <span class="text-danger h6">Pago Rechazado</span>
                                    </div>
                                    <div class="col-12 pt-2">
                                        <h6>Puedes reintentar el pago</h6>
                                    </div>
                                @elseif($deuda->codigo_respuesta_1 === "0")
                                    <div class="col-2">
                                        <span class="text-success h1"><i class="ri-check-double-fill"></i></i></span>
                                    </div>
                                    <div class="col-9 pt-2">
                                        <span class="text-success h6">Pago Exitoso</span>
                                    </div>
                                    <div class="col-12 pt-2">
                                        <h6>Por favor infórmale este código al ejecutivo: <strong>{{$deuda->id}}</strong></h6>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="card custom-card border">
                            <div class="card-header">
                                <div class="card-title">
                                    Detalle Pago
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
                                                    {{ucwords($deuda->rut)}}-{{ucwords($deuda->dv)}}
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
                                                    Monto: ${{number_format($deuda->total, 0, ',', '.')}}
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
                                                    Estado: {{ucwords($deuda->estadoTitulo->titulo)}}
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
                                                    Estado Pago: {{ucwords($deuda->codigo_respuesta_2)}}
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
                                                    Fecha: {{ucwords($deuda->fecha_respuesta)}}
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
                                                    Tipo de Pago: {{ucwords($deuda->agrupador_1)}}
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
                                                    Código Autotización: {{ucwords($deuda->numero_1)}}
                                                </p>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        @if($deuda->codigo_respuesta_1 === "-1")
                            <div class="col-12">
                                <a href="{{route('mediopago.inicia.flujo.pago', $deuda->id)}}" class="btn btn-success-light m-2">Reintentar Pago</a>
                            </div>
                        @endif
                                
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