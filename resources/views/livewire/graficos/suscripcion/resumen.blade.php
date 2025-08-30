<div class="col-xxl-12 col-xl-12">
    <div class="row">
        <div class="col-xl-12">
            <div class="row">
                <div class="col-xxl-3 col-lg-3 col-md-3">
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
                                            <p class="text-muted mb-0">Registros Procesados</p>
                                            <h4 class="fw-semibold mt-1">{{ number_format($registrosCantidad, 0, ',', '.') }}</h4>
                                            <h5 class="fw-semibold mt-1">{{ number_format($registrosTotal, 0, ',', '.') }}</h5>
                                        </div>
                                        <div id="crm-total-customers"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-3 col-lg-3 col-md-3">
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
                                            <p class="text-muted mb-0">Pendientes</p>
                                            <h4 class="fw-semibold mt-1">{{ number_format($pendientesCantidad, 0, ',', '.') }}</h4>
                                            <h5 class="fw-semibold mt-1">{{ number_format($pendientesTotal, 0, ',', '.') }}</h5>
                                        </div>
                                        <div id="crm-total-revenue"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-3 col-lg-3 col-md-3">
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
                                            <p class="text-muted mb-0">Cuadrados</p>
                                            <h4 class="fw-semibold mt-1">{{ number_format($cuadradosCantidad, 0, ',', '.') }}</h4>
                                            <h5 class="fw-semibold mt-1">{{ number_format($cuadradosTotal, 0, ',', '.') }}</h5>
                                        </div>
                                        <div id="crm-conversion-ratio"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-3 col-lg-3 col-md-3">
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
                                            <p class="text-muted mb-0">Histórico</p>
                                            <h4 class="fw-semibold mt-1">{{ number_format($historicosCantidad, 0, ',', '.') }}</h4>
                                            <h5 class="fw-semibold mt-1">{{ number_format($historicosTotal, 0, ',', '.') }}</h5>
                                        </div>
                                        <div id="crm-total-deals"></div>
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