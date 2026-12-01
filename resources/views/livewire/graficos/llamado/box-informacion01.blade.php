<div class="row">
    <div class="col-xxl-12 col-xl-12">
        <div class="row">
            <div class="col-xl-12">
                <div class="row">
                    <div class="col-xxl-3 col-lg-3 col-md-4">
                        <div class="card custom-card crm-highlight-card">
                            <div class="card-body">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <div class="fw-semibold fs-18 text-fixed-white mb-2">Objetivo</div>
                                        <span class="d-block fs-12 text-fixed-white"><span class="op-7">Has completado un</span> <span class="fw-semibold text-warning">{{$porcentajeAvanceObjetivo}}%</span> <span class="op-7">del objetivo, puedes consultar el detalle.</span>.</span>
                                        <span class="d-block fw-semibold mt-1"><a class="text-fixed-white" href="javascript:void(0);"><u>Ingresar Aquí</u></a></span>
                                    </div>
                                    <div>
                                        <div id="pie-avance-objetivo"></div>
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
                                            <i class="ti ti-wallet fs-16"></i>
                                        </span>
                                    </div>
                                    <div class="flex-fill ms-3">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                                            <div>
                                                <p class="text-muted mb-0">Monto Recaudado</p>
                                                <h4 class="fw-semibold mt-1">${{number_format($totalActual_T, 0, ',', '.')}}</h4>
                                            </div>
                                            <div id="crm-total-revenue"></div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between mt-1">
                                            <div>
                                                @if($nomina->recauda == 1)
                                                    <a class="text-secondary" href="{{ route('deudas.detalle', [$cobro_id, $corredorF]) }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                                @elseif($nomina->recauda == 0)
                                                    <a class="text-secondary" href="{{ route('deudas.detalle', [$cobro_id, $corredorF]) }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                                @endif
                                            </div>
                                            <div class="text-end">
                                                <p class="mb-0 {{$classP}} fw-semibold">{{$signoP}}{{ $polizasPorcentaje }}%</p>
                                                <span class="text-muted op-7 fs-11">Mes anterior: {{ number_format($polizasAnterior, 0, ',', '.') }}</span>
                                            </div>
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
                                            <i class="ti ti-briefcase fs-16"></i>
                                        </span>
                                    </div>
                                    <div class="flex-fill ms-3">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                                            <div>
                                                <p class="text-muted mb-0">Casos Recaudados</p>
                                                <h4 class="fw-semibold mt-1">{{number_format($totalActual, 0, ',', '.')}}</h4>
                                            </div>
                                            <div id="crm-total-deals"></div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between mt-1">
                                            <div>
                                            @if($nomina->recauda == 1)
                                                <a class="text-warning" href="{{ route('deudas.detalle', [$cobro_id, $corredorF]) }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                            @elseif($nomina->recauda == 0)
                                                <a class="text-warning" href="{{ route('deudas.detalle', [$cobro_id, $corredorF]) }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                            @endif
                                            </div>
                                            <div class="text-end">
                                                <p class="mb-0 {{$classT}} fw-semibold">{{$signoT}}{{ $totalPorcentaje }}%</p>
                                                <span class="text-muted op-7 fs-11">Mes anterior: {{ number_format($totalAnterior, 0, ',', '.') }}</span>
                                            </div>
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
                                            <i class="ti ti-briefcase fs-16"></i>
                                        </span>
                                    </div>
                                    <div class="flex-fill ms-3">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                                            <div>
                                                <p class="text-muted mb-0">Días de Cierre</p>
                                                <h4 class="fw-semibold mt-1">{{ number_format($tiempoPromedioAceptado, 0, ',', '.') }} días</h4>
                                            </div>
                                            <div id="crm-total-deals"></div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between mt-1">
                                            <div>
                                            @if($nomina->recauda == 1)
                                                <a class="text-primary" href="{{ route('deudas.detalle', [$cobro_id, $corredorF]) }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                            @elseif($nomina->recauda == 0)
                                                <a class="text-primary" href="{{ route('deudas.detalle', [$cobro_id, $corredorF]) }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                            @endif
                                            </div>
                                            <div class="text-end">
                                                <p class="mb-0 fw-semibold">&nbsp;</p>
                                                <span class="text-muted op-7 fs-11">Mes anterior: {{number_format($tiempoPromedioAceptado, 0, ',', '.')}} días</span>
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
</div>
@push('js')
    <script>
    $(document).ready(function(){
        graficoCirculo({{$porcentajeAvanceObjetivo}}, "#pie-avance-objetivo")
    });
    </script>
@endpush