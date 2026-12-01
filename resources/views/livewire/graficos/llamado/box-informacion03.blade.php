<div class="row">
    <div class="col-xxl-12 col-xl-12">
        <div class="row">
            <div class="col-xl-12">
                <div class="row">
                    <div class="col-xxl-3 col-lg-3 col-md-4">
                        <div class="card custom-card overflow-hidden">
                            <div class="card-body">
                                <div class="d-flex align-items-top justify-content-between">
                                    <div>
                                        <span class="avatar avatar-md avatar-rounded bg-secondary">
                                            <i class="ri-customer-service-2-line fs-16"></i>
                                        </span>
                                    </div>
                                    <div class="flex-fill ms-3">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                                            <div>
                                                <p class="text-muted mb-0">Total Casos</p>
                                                <h4 class="fw-semibold mt-1">{{number_format($cantidades, 0, ',', '.') }}</h4>
                                            </div>
                                            <div id="crm-total-revenue"></div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between mt-1">
                                            <div>
                                                <a class="text-secondary" href="{{ route('contactabilidad.listado', '&sentido=out&estado=') }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                            </div>
                                            {{-- <div class="text-end">
                                                <p class="mb-0 {{$class}} fw-semibold">{{$signo}}{{ $llamadaOUTPorcentaje }}%</p>
                                                <span class="text-muted op-7 fs-11">Mes anterior: {{ number_format($llamadaOUTAnterior, 0, ',', '.') }}</span>
                                            </div> --}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-3 col-lg-3 col-md-4">
                        <div class="card custom-card overflow-hidden">
                            <div class="card-body">
                                <div class="d-flex align-items-top justify-content-between">
                                    <div>
                                        <span class="avatar avatar-md avatar-rounded bg-warning">
                                            <i class="ri-customer-service-2-line fs-16"></i>
                                        </span>
                                    </div>
                                    <div class="flex-fill ms-3">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                                            <div>
                                                <p class="text-muted mb-0">Monto Total</p>
                                                <h4 class="fw-semibold mt-1">${{number_format($totales, 0, ',', '.') }}</h4>
                                            </div>
                                            <div id="crm-total-deals"></div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between mt-1">
                                            <div>
                                                <a class="text-warning" href="{{ route('contactabilidad.listado', '&sentido=out&estado=Contestada') }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                            </div>
                                            {{-- <div class="text-end">
                                                <p class="mb-0 {{$class}} fw-semibold">{{$signo}}{{ $llamadaOUTContestadaPorcentaje }}%</p>
                                                <span class="text-muted op-7 fs-11">Mes anterior: {{ number_format($llamadaOUTContestadaAnterior, 0, ',', '.') }}</span>
                                            </div> --}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-3 col-lg-3 col-md-4">
                        <div class="card custom-card overflow-hidden">
                            <div class="card-body">
                                <div class="d-flex align-items-top justify-content-between">
                                    <div>
                                        <span class="avatar avatar-md avatar-rounded bg-primary">
                                            <i class="ri-customer-service-2-line fs-16"></i>
                                        </span>
                                    </div>
                                    <div class="flex-fill ms-3">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                                            <div>
                                                <p class="text-muted mb-0">Pólizas</p>
                                                <h4 class="fw-semibold mt-1">
                                                    {{number_format($polizas, 0, ',', '.')}}</h4>
                                            </div>
                                            <div id="crm-total-deals"></div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between mt-1">
                                            <div>
                                                <a class="text-primary" href="{{ route('contactabilidad.listado', '&sentido=in&estado=') }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                            </div>
                                            {{-- <div class="text-end">
                                                <p class="mb-0 {{$class}} fw-semibold">{{$signo}}{{ $llamadaINPorcentaje }}%</p>
                                                <span class="text-muted op-7 fs-11">Mes anterior: {{number_format($llamadaINVolumenAnterior, 0, ',', '.')}}</span>
                                            </div> --}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-3 col-lg-3 col-md-4">
                        <div class="card custom-card overflow-hidden">
                            <div class="card-body">
                                <div class="d-flex align-items-top justify-content-between">
                                    <div>
                                        <span class="avatar avatar-md avatar-rounded bg-secondary">
                                            <i class="ri-timer-line fs-16"></i>
                                        </span>
                                    </div>
                                    <div class="flex-fill ms-3">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                                            <div>
                                                <p class="text-muted mb-0">Rut's</p>
                                                <h4 class="fw-semibold mt-1">{{number_format($ruts, 0, ',', '.')}}</h4>
                                            </div>
                                            <div id="crm-total-deals"></div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between mt-1">
                                            <div>
                                                <a class="text-secondary" href="{{ route('contactabilidad.listado', '&sentido=out&estado=Contestada') }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                            </div>
                                            {{-- <div class="text-end">
                                                <p class="mb-0 {{$class}} fw-semibold">{{$signo}}{{ $llamadaOUTContestadaMinutosPorcentaje }}%</p>
                                                <span class="text-muted op-7 fs-11">Mes anterior: {{number_format($llamadaOUTContestadaMinutosAnterior, 1, ',', '.')}} días</span>
                                            </div> --}}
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
</div>
