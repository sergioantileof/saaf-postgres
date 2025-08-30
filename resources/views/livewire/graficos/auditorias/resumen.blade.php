<div class="col-xxl-12 col-xl-12">
    <div class="row">
        <div class="col-xl-12">
            <div class="row">
                <div class="col-xxl-2 col-lg-2 col-md-3">
                    <div class="card custom-card crm-highlight-card">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <div class="fw-semibold fs-18 text-fixed-white mb-2">Objetivo</div>
                                    <span class="d-block fs-12 text-fixed-white"><span class="op-7">Se ha realizado un</span> <span class="fw-semibold text-warning">{{$porcentajeAvanceObjetivo}}%</span> <span class="op-7"> de auditorías a las llamas del mes.</span>
                                    <!--
                                        puedes consultar el detalle.</span>.</span>
                                    <span class="d-block fw-semibold mt-1"><a class="text-fixed-white" href="javascript:void(0);"><u>Ingresar Aquí</u></a></span>-->
                                </div>
                                <div>
                                    <div id="pie-avance-objetivo"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>                
                <div class="col-xxl-2 col-lg-2 col-md-3">
                    <div class="card custom-card overflow-hidden">
                        <div class="card-body">
                            <div class="d-flex align-items-top justify-content-between">
                                <div>
                                    <span class="avatar avatar-md avatar-rounded bg-primary">
                                        <i class="ri-money-dollar-box-line fs-16"></i>
                                    </span>
                                </div>
                                <div class="flex-fill ms-3">
                                    <div class="d-flex align-items-center justify-content-between flex-wrap">
                                        <div>
                                            <p class="text-muted mb-0">Llamadas Auditadas</p>
                                            <h4 class="fw-semibold mt-1">{{number_format($auditadasCantidad, 0, ',', '.')}}</h4>
                                            <h5 class="fw-semibold mt-1">&nbsp;</h5>
                                        </div>
                                        <div id="crm-total-customers"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-2 col-lg-2 col-md-3">
                    <div class="card custom-card overflow-hidden">
                        <div class="card-body">
                            <div class="d-flex align-items-top justify-content-between">
                                <div>
                                    <span class="avatar avatar-md avatar-rounded bg-secondary">
                                        <i class="ri-money-dollar-box-line fs-16"></i>
                                    </span>
                                </div>
                                <div class="flex-fill ms-3">
                                    <div class="d-flex align-items-center justify-content-between flex-wrap">
                                        <div>
                                            <p class="text-muted mb-0">Llamadas Salientes</p>
                                            <h4 class="fw-semibold mt-1">{{number_format($llamadasOutCantidad, 0, ',', '.')}}</h4>
                                            <h5 class="fw-semibold mt-1">&nbsp;</h5>
                                        </div>
                                        <div id="crm-total-revenue"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-2 col-lg-2 col-md-3">
                    <div class="card custom-card overflow-hidden">
                        <div class="card-body">
                            <div class="d-flex align-items-top justify-content-between">
                                <div>
                                    <span class="avatar avatar-md avatar-rounded bg-success">
                                        <i class="ri-money-dollar-box-line fs-16"></i>
                                    </span>
                                </div>
                                <div class="flex-fill ms-3">
                                    <div class="d-flex align-items-center justify-content-between flex-wrap">
                                        <div>
                                            <p class="text-muted mb-0">Llamadas Entrantes</p>
                                            <h4 class="fw-semibold mt-1">{{ number_format($llamadasInCantidad, 0, ',', '.') }}</h4>
                                            <h5 class="fw-semibold mt-1">&nbsp;</h5>
                                        </div>
                                        <div id="crm-conversion-ratio"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-2 col-lg-2 col-md-3">
                    <div class="card custom-card overflow-hidden">
                        <div class="card-body">
                            <div class="d-flex align-items-top justify-content-between">
                                <div>
                                    <span class="avatar avatar-md avatar-rounded bg-warning">
                                        <i class="ri-money-dollar-box-line fs-16"></i>
                                    </span>
                                </div>
                                <div class="flex-fill ms-3">
                                    <div class="d-flex align-items-center justify-content-between flex-wrap">
                                        <div>
                                            <p class="text-muted mb-0">Total Llamadas Salientes</p>
                                            <h4 class="fw-semibold mt-1">{{number_format($llamadasOutCantidadTotales, 0, ',', '.')}}</h4>
                                            <h6 class="mt-1" style="font-size: 11px;">{{$porcentajeEfectividadLlamado}}% llamadas efectivas</h6>
                                        </div>
                                        <div id="crm-total-deals">&nbsp;</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-2 col-lg-2 col-md-3">
                    <div class="card custom-card overflow-hidden">
                        <div class="card-body">
                            <div class="d-flex align-items-top justify-content-between">
                                <div>
                                    <span class="avatar avatar-md avatar-rounded bg-warning">
                                        <i class="ri-money-dollar-box-line fs-16"></i>
                                    </span>
                                </div>
                                <div class="flex-fill ms-3">
                                    <div class="d-flex align-items-center justify-content-between flex-wrap">
                                        <div>
                                            <p class="text-muted mb-0">Tiempo Llamadas</p>
                                            <h4 class="fw-semibold mt-1">{{number_format($llamadasInTiempo, 0, ',', '.')}} Seg.</h4>
                                            <h5 class="fw-semibold mt-1">&nbsp;</h5>
                                        </div>
                                        <div id="crm-total-deals">&nbsp;</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>                

            </div>
        </div>
    </div>
</div>