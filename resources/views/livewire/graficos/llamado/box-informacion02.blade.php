<div class="row">
    @php
        //Saliente
        $class = "text-success";
        $signo = "+";
        $llamadaOUTActual = (!empty($llamadasOUTVolumenTodoMesActual)) ? $llamadasOUTVolumenTodoMesActual->cantidad : 0;
        $llamadaOUTAnterior = (!empty($llamadasOUTVolumenTodoMesAnterior)) ? $llamadasOUTVolumenTodoMesAnterior->cantidad : 0;
        $llamadaOUTPorcentaje = App\Helpers\NumerosHelpers::porcentaje($llamadaOUTActual, $llamadaOUTAnterior);
        if($llamadaOUTPorcentaje < 0)
        {
            $class = "text-danger";
            $signo = "";
        }
    
        //Salientes Exitosas
        $class = "text-success";
        $signo = "+";
        $llamadaOUTContestadaActual = (!empty($llamadasOUTVolumenContestadaMesActual)) ? $llamadasOUTVolumenContestadaMesActual->cantidad : 0;
        $llamadaOUTContestadaAnterior = (!empty($$llamadasOUTVolumenContestadaMesAnterior)) ? $llamadasOUTVolumenContestadaMesAnterior->cantidad : 0;
        $llamadaOUTContestadaPorcentaje = App\Helpers\NumerosHelpers::porcentaje($llamadaOUTContestadaActual, $llamadaOUTContestadaAnterior);
        if($llamadaOUTContestadaPorcentaje < 0)
        {
            $class = "text-danger";
            $signo = "";
        }

        //Salientes Recibidas
        $class = "text-success";
        $signo = "+";
        $llamadaOUTContestadaMinutosActual = (!empty($llamadasOUTVolumenContestadaMesActual)) ? $llamadasOUTVolumenContestadaMesActual->minutos : 0;
        $llamadaOUTContestadaMinutosAnterior = (!empty($llamadasOUTVolumenContestadaMesAnterior)) ? $llamadasOUTVolumenContestadaMesAnterior->minutos : 0;
        $llamadaOUTContestadaMinutosPorcentaje = App\Helpers\NumerosHelpers::porcentaje($llamadaOUTContestadaMinutosActual, $llamadaOUTContestadaMinutosAnterior);
        if($llamadaOUTContestadaMinutosPorcentaje < 0)
        {
            $class = "text-danger";
            $signo = "";
        }

        //Salientes Exitosas
        $class = "text-success";
        $signo = "+";
        $llamadaINVolumenActual = (!empty($llamadasINVolumenMesActual)) ? $llamadasINVolumenMesActual->cantidad : 0;
        $llamadaINVolumenAnterior = (!empty($llamadasINVolumenMesAnterior)) ? $llamadasINVolumenMesAnterior->cantidad : 0;
        $llamadaINPorcentaje = App\Helpers\NumerosHelpers::porcentaje($llamadaINVolumenActual, $llamadaINVolumenAnterior);
        if($llamadaINPorcentaje < 0)
        {
            $class = "text-danger";
            $signo = "";
        }
    @endphp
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
                                                <p class="text-muted mb-0">Saliente</p>
                                                <h4 class="fw-semibold mt-1">{{ number_format($llamadaOUTActual, 0, ',', '.') }}</h4>
                                            </div>
                                            <div id="crm-total-revenue"></div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between mt-1">
                                            <div>
                                                <a class="text-secondary" href="{{ route('contactabilidad.listado', '&sentido=out&estado=') }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                            </div>
                                            <div class="text-end">
                                                <p class="mb-0 {{$class}} fw-semibold">{{$signo}}{{ $llamadaOUTPorcentaje }}%</p>
                                                <span class="text-muted op-7 fs-11">Mes anterior: {{ number_format($llamadaOUTAnterior, 0, ',', '.') }}</span>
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
                                            <i class="ri-customer-service-2-line fs-16"></i>
                                        </span>
                                    </div>
                                    <div class="flex-fill ms-3">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                                            <div>
                                                <p class="text-muted mb-0">Salientes Recibidas</p>
                                                <h4 class="fw-semibold mt-1">{{ number_format($llamadaOUTContestadaActual, 0, ',', '.') }}</h4>
                                            </div>
                                            <div id="crm-total-deals"></div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between mt-1">
                                            <div>
                                                <a class="text-warning" href="{{ route('contactabilidad.listado', '&sentido=out&estado=Contestada') }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                            </div>
                                            <div class="text-end">
                                                <p class="mb-0 {{$class}} fw-semibold">{{$signo}}{{ $llamadaOUTContestadaPorcentaje }}%</p>
                                                <span class="text-muted op-7 fs-11">Mes anterior: {{ number_format($llamadaOUTContestadaAnterior, 0, ',', '.') }}</span>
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
                                            <i class="ri-customer-service-2-line fs-16"></i>
                                        </span>
                                    </div>
                                    <div class="flex-fill ms-3">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                                            <div>
                                                <p class="text-muted mb-0">Efectidad Llamada</p>
                                                <h4 class="fw-semibold mt-1">
                                                    {{ ($llamadaOUTActual > 0) ? round((($llamadaOUTContestadaActual/$llamadaOUTActual)*100), 2) : 0}}%</h4>
                                            </div>
                                            <div id="crm-total-deals"></div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between mt-1">
                                            <div>
                                                <a class="text-primary" href="{{ route('contactabilidad.listado', '&sentido=in&estado=') }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                            </div>
                                            <div class="text-end">
                                                <p class="mb-0 {{$class}} fw-semibold">{{$signo}}{{ $llamadaINPorcentaje }}%</p>
                                                <span class="text-muted op-7 fs-11">Mes anterior: {{number_format($llamadaINVolumenAnterior, 0, ',', '.')}}</span>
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
                                        <span class="avatar avatar-md avatar-rounded bg-secondary">
                                            <i class="ri-timer-line fs-16"></i>
                                        </span>
                                    </div>
                                    @php
                                        $tiempoPromedioRechazado = 0;
                                    @endphp
                                    <div class="flex-fill ms-3">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                                            <div>
                                                <p class="text-muted mb-0">Tiempo Llamadas</p>
                                                <h4 class="fw-semibold mt-1">{{number_format($llamadaOUTContestadaMinutosActual, 1, ',', '.')}} minutos</h4>
                                            </div>
                                            <div id="crm-total-deals"></div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between mt-1">
                                            <div>
                                                <a class="text-secondary" href="{{ route('contactabilidad.listado', '&sentido=out&estado=Contestada') }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                            </div>
                                            <div class="text-end">
                                                <p class="mb-0 {{$class}} fw-semibold">{{$signo}}{{ $llamadaOUTContestadaMinutosPorcentaje }}%</p>
                                                <span class="text-muted op-7 fs-11">Mes anterior: {{number_format($llamadaOUTContestadaMinutosAnterior, 1, ',', '.')}} días</span>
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
