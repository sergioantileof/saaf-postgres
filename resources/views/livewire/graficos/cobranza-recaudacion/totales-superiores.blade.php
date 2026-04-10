<div class="row">
    @php 
    $corredorF = (isset($corredor)) ? str_replace(" ", "-", $corredor) : 0;
    @endphp                
    <div class="col-xl-12">
        <div class="row">
            <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-4 col-sm-6">
                <div class="card custom-card overflow-hidden">
                    <div class="card-body">
                        <div class="d-flex align-items-top justify-content-between">
                            <div>
                                <span class="avatar avatar-md avatar-rounded bg-primary">
                                    <i class="ti ti-users fs-16"></i>
                                </span>
                            </div>
                            @php
                                $class = "text-success";
                                $signo = "+";
                                $aseguradosActual = (isset($subnominaUltima->asegurados)) ? $subnominaUltima->asegurados : 0;
                                $aseguradosAnterior = (isset($subnominaAnterior->asegurados)) ? $subnominaAnterior->asegurados : 0;
                                $aseguradosPorcentaje = App\Helpers\NumerosHelpers::porcentaje($aseguradosActual, $aseguradosAnterior);
                                if($aseguradosPorcentaje < 0)
                                {
                                    $class = "text-danger";
                                    $signo = "";
                                }
                            @endphp
                            <div class="flex-fill ms-3">
                                <div class="d-flex align-items-center justify-content-between flex-wrap">
                                    <div>
                                        <p class="text-muted mb-0">Asegurados</p>
                                        <h4 class="fw-semibold mt-1">{{ number_format($aseguradosActual, 0, ',', '.') }}</h4>
                                    </div>
                                    <div id="crm-total-customers"></div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mt-1">
                                    <div>
                                        <a class="text-primary" href="{{ route('deudas.detalle', [$cobroId, $corredorF]) }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                    </div>
                                    <div class="text-end">
                                        <p class="mb-0 {{$class}} fw-semibold">{{$signo}}{{ $aseguradosPorcentaje }}%</p>
                                        <span class="text-muted op-7 fs-11">Mes anterior: {{ number_format($aseguradosAnterior, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-4 col-sm-6">
                <div class="card custom-card overflow-hidden">
                    <div class="card-body">
                        <div class="d-flex align-items-top justify-content-between">
                            <div>
                                <span class="avatar avatar-md avatar-rounded bg-secondary">
                                    <i class="ti ti-wallet fs-16"></i>
                                </span>
                            </div>
                            @php
                                $class = "text-success";
                                $signo = "+";
                                $polizasActual = (isset($subnominaUltima->polizas)) ? $subnominaUltima->polizas : 0;
                                $polizasAnterior = (isset($subnominaAnterior->polizas)) ? $subnominaAnterior->polizas : 0;
                                $polizasPorcentaje = App\Helpers\NumerosHelpers::porcentaje($polizasActual, $polizasAnterior);
                                if($polizasPorcentaje < 0)
                                {
                                    $class = "text-danger";
                                    $signo = "";
                                }
                            @endphp
                            <div class="flex-fill ms-3">
                                <div class="d-flex align-items-center justify-content-between flex-wrap">
                                    <div>
                                        <p class="text-muted mb-0">Pólizas</p>
                                        <h4 class="fw-semibold mt-1">{{ number_format($polizasActual, 0, ',', '.') }}</h4>
                                    </div>
                                    <div id="crm-total-revenue"></div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mt-1">
                                    <div>
                                        <a class="text-secondary" href="{{ route('deudas.detalle', [$cobroId, $corredorF]) }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                    </div>
                                    <div class="text-end">
                                        <p class="mb-0 {{$class}} fw-semibold">{{$signo}}{{ $polizasPorcentaje }}%</p>
                                        <span class="text-muted op-7 fs-11">Mes anterior: {{ number_format($polizasAnterior, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-4 col-sm-6">
                <div class="card custom-card overflow-hidden">
                    <div class="card-body">
                        <div class="d-flex align-items-top justify-content-between">
                            <div>
                                <span class="avatar avatar-md avatar-rounded bg-success">
                                    <i class="ti ti-wave-square fs-16"></i>
                                </span>
                            </div>
                            @php
                                $class = "text-success";
                                $signo = "+";
                                $empresasActual = (isset($subnominaUltima->empresas)) ? $subnominaUltima->empresas : 0;
                                $empresasAnterior = (isset($subnominaAnterior->empresas)) ? $subnominaAnterior->empresas : 0;
                                $empresasPorcentaje = App\Helpers\NumerosHelpers::porcentaje($empresasActual, $empresasAnterior);
                                if($empresasPorcentaje < 0)
                                {
                                    $class = "text-danger";
                                    $signo = "";
                                }
                            @endphp
                            <div class="flex-fill ms-3">
                                <div class="d-flex align-items-center justify-content-between flex-wrap">
                                    <div>
                                        <p class="text-muted mb-0">Empresas</p>
                                        <h4 class="fw-semibold mt-1">{{ number_format($empresasActual, 0, ',', '.') }}</h4>
                                    </div>
                                    <div id="crm-conversion-ratio"></div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mt-1">
                                    <div>
                                        <a class="text-success" href="{{ route('deudas.detalle', [$cobroId, $corredorF]) }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                    </div>
                                    <div class="text-end">
                                        <p class="mb-0 {{$class}} fw-semibold">{{$signo}}{{ $empresasPorcentaje }}%</p>
                                        <span class="text-muted op-7 fs-11">Mes anterior: {{ number_format($empresasAnterior, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-4 col-sm-6">
                <div class="card custom-card overflow-hidden">
                    <div class="card-body">
                        <div class="d-flex align-items-top justify-content-between">
                            <div>
                                <span class="avatar avatar-md avatar-rounded bg-warning">
                                    <i class="ti ti-briefcase fs-16"></i>
                                </span>
                            </div>
                            @php
                                $class = "text-success";
                                $signo = "+";
                                $totalActual = (isset($subnominaUltima->total)) ? $subnominaUltima->total : 0;
                                $totalAnterior = (isset($subnominaAnterior->total)) ? $subnominaAnterior->total : 0;
                                $totalPorcentaje = App\Helpers\NumerosHelpers::porcentaje($totalActual, $totalAnterior);
                                if($totalPorcentaje < 0)
                                {
                                    $class = "text-danger";
                                    $signo = "";
                                }
                            @endphp
                            <div class="flex-fill ms-3">
                                <div class="d-flex align-items-center justify-content-between flex-wrap">
                                    <div>
                                        <p class="text-muted mb-0">Prima</p>
                                        <h4 class="fw-semibold mt-1">{{ number_format($totalActual, 0, ',', '.') }}</h4>
                                    </div>
                                    <div id="crm-total-deals"></div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mt-1">
                                    <div>
                                        <a class="text-warning" href="{{ route('deudas.detalle', [$cobroId, $corredorF]) }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                    </div>
                                    <div class="text-end">
                                        <p class="mb-0 {{$class}} fw-semibold">{{$signo}}{{ $totalPorcentaje }}%</p>
                                        <span class="text-muted op-7 fs-11">Mes anterior: {{ number_format($totalAnterior, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-4 col-sm-6">
                <div class="card custom-card">
                    <div class="card-body p-1">
                        <div class="d-flex align-items-center flex-wrap">
                            <div id="porcentajeRecaudacion"></div>
                            <div class="ms-1">
                                <p class="mb-1 text-muted">Efectividad Actual</p>
                                <h5 class="fw-semibold mb-0">{{number_format($recaudacionActual, 0, ',', '.')}}</h5>
                            </div>
                        </div>
                    </div>
                    <br>
                    <br>
                </div>
            </div>
            <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-4 col-sm-6">
                <div class="card custom-card">
                    <div class="card-body p-1">
                        <div class="d-flex align-items-center flex-wrap">
                            <div id="porcentajeRecaudacion2"></div>
                            <div class="ms-1">
                                <p class="mb-1 text-muted">Efectividad Anterior</p>
                                <h5 class="fw-semibold mb-0">{{number_format($recaudacionAnterior, 0, ',', '.')}}</h5>
                            </div>
                        </div>
                    </div>
                    <br>
                    <br>
                </div>
            </div>            
        </div>
    </div>
</div>

@push('js')
    <script>
    $(document).ready(function(){
        graficoPorcentaje({{$efectividadPorcentaje}}, "#porcentajeRecaudacion", "200", "#23b7e5", "", "", "", "");
        graficoPorcentaje({{$efectividadPorcentajeAnterior}}, "#porcentajeRecaudacion2", "200", "#49b6f5", "", "", "", "");
    });
    </script>
@endpush