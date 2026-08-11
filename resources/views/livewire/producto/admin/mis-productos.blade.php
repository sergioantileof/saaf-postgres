<div>
    <!-- Start::row-1 -->
    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-body">
                    <div class="d-flex flex-wrap align-items-top justify-content-between gap-2">
                        <div>
                            <div class="d-flex flex-wrap gap-2">
                                <div>
                                    <h4 class="fw-bold mb-0 d-flex align-items-center"><a href="javascript:void(0);">{{ucwords($empresa->razon_social)}}</a></h4>
                                    <a href="javascript:void(0);" class="fw-semibold"><i class="bi bi-building"></i> {{ucwords($user->name)}} {{ucwords($user->lastname)}}</a>
                                    <div class="d-flex fs-14 mt-3">
                                        <div>
                                            <p class="mb-1"><i class="bi bi-geo-alt me-1"></i>{{ucwords($empresa->direccion)}}, {{ucwords($empresa->comuna)}}, {{ucwords($empresa->ciudad)}}</p>
                                            <p class="mb-1"><i class="bi bi-person-check-fill me-1"></i>{{ucwords($empresa->persona)}}</p>
                                            <p class="mb-1"><i class="bi bi-envelope me-1"></i>{{ucwords($empresa->email)}}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="btn-list mb-2">
                                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#apply">
                                    <i class="fa fa-check me-1"></i> Pagos
                                </a>
                                <a href="#" class="btn btn-primary">
                                    <i class="ri-heart-line"></i> Pago Anticipado
                                </a>
                            </div>
                            <p class="mb-0">
                                <i class="bi bi-info-circle text-danger" data-bs-toggle="tooltip" data-bs-placement="top" title="45 days left"></i>
                                Creado hace <b>{{$empresa->created_at->diffForHumans()}}</b></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--End::row-1 -->

    <!-- Start::row-2 -->
    <div class="row">
        <div class="col-xl-7">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">Suscripción</div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-4">
                            <p class="fs-14 mb-2">
                                <span class="avatar avatar-rounded me-2 bg-light text-default">
                                    <i class="ri-time-line fs-15"></i>
                                </span>
                                {{ (empty($suscripcionMedioPago)) ? NULL : $suscripcionMedioPago->periodicidadNombre}}
                            </p>
                            <p class="fs-14 mb-2">
                                <span class="avatar avatar-rounded me-2 bg-light text-default">
                                    <i class="bi bi-cash fs-15"></i>
                                </span>
                                {{ (empty($suscripcionMedioPago)) ? NULL : strtoupper($suscripcionMedioPago->moneda) .' '. ($suscripcionMedioPago->monto * $suscripcionMedioPago->periodicidad)}}
                            </p>
                        </div>
                        <div class="col-sm-4">
                            <p class="fs-14 mb-2">
                                <span class="avatar avatar-rounded me-2 bg-light text-default">
                                    <i class="bi bi-calendar fs-15"></i>
                                </span>
                                {{ (empty($suscripcionMedioPago)) ? NULL : $suscripcionMedioPago->dia_cobro}} del mes
                            </p>
                            <p class="fs-14 mb-2">
                                <span class="avatar avatar-rounded me-2 bg-light text-default">
                                    <i class="bi bi-credit-card fs-15"></i>
                                </span>
                                {{ (empty($medioPago)) ? NULL : ucwords($medioPago->titulo)}}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">Medio de Pago Registrado</div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-4">
                            <p class="fs-14 mb-2">
                                <span class="avatar avatar-rounded me-2 bg-light text-default">
                                    <i class="ri-time-line fs-15"></i>
                                </span>
                                {{ (empty($suscripcionMedioPago)) ? NULL : $suscripcionMedioPago->periodicidadNombre}}
                            </p>
                            <p class="fs-14 mb-2">
                                <span class="avatar avatar-rounded me-2 bg-light text-default">
                                    <i class="bi bi-cash fs-15"></i>
                                </span>
                                {{ (empty($suscripcionMedioPago)) ? NULL : strtoupper($suscripcionMedioPago->moneda) .' '. $suscripcionMedioPago->monto * $suscripcionMedioPago->periodicidad}}
                            </p>
                        </div>
                        <div class="col-sm-4">
                            <p class="fs-14 mb-2">
                                <span class="avatar avatar-rounded me-2 bg-light text-default">
                                    <i class="bi bi-calendar fs-15"></i>
                                </span>
                                {{ (empty($suscripcionMedioPago)) ? NULL : $suscripcionMedioPago->dia_cobro}} del mes
                            </p>
                            <p class="fs-14 mb-2">
                                <span class="avatar avatar-rounded me-2 bg-light text-default">
                                    <i class="bi bi-credit-card fs-15"></i>
                                </span>
                                {{ (empty($medioPago)) ? NULL : ucwords($medioPago->titulo)}}
                            </p>
                        </div>
                    </div>
                </div>
            </div>            
            
            <div class="card custom-card border bg-primary-transparent shadow-none">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-lg-6">
                            <h5 class="fw-semibold mb-0">Procesos a Configurar</h5>
                        </div>
                    </div>
                </div>
            </div> 
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @foreach($productosPlanesDetallesConfigurables as $productoPlanDetalleConfigurable)
                    <li class="list-group-item mb-2">
                        <div class="d-flex">
                            <span>
                                <i class="bi bi-check-all text-success"></i>
                            </span>
                            <div class="ms-2 flex-grow-1">
                                <div class="row">
                                    <div class="col-9">
                                        <p class="fw-semibold fs-14 mb-1"><a href="javascript:void(0);"> {{ucwords($productoPlanDetalleConfigurable->productoDetalle->titulo)}}</a></p>
                                        <p class="mb-0 me-3"><i class="bi bi-building text-muted"></i>  {{ucwords($productoPlanDetalleConfigurable->valor)}}</p>
                                    </div>
                                    <div class="col-3">
                                        <a type="button" class="btn btn-success-light" href="{{route('onboarding.nominas')}}"><i class="bi bi-gear"></i> Configurar</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
        <div class="col-xl-5">
            <div class="card custom-card border">
                <div class="card-header">
                    <div class="card-title">
                        Detalle del Plan
                    </div>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @foreach($productosPlanesDetalles as $productoPlanDetalle)
                        <li class="list-group-item mb-2">
                            <div class="d-flex">
                                <span>
                                    <i class="bi bi-check-all text-success"></i>
                                </span>
                                <div class="ms-2 flex-grow-1">
                                    <p class="fw-semibold fs-14 mb-1"><a href="javascript:void(0);"> {{ucwords($productoPlanDetalle->productoDetalle->titulo)}}</a></p>
                                    <p class="mb-0 me-3"><i class="bi bi-building text-muted"></i>  {{ucwords($productoPlanDetalle->valor)}}</p>
                                </div>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- End::row-2 -->
</div>
