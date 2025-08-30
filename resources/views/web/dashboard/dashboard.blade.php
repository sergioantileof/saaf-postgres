<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="fw-semibold fs-18 mb-0">Bienvenido al sistema de administración.</p>
            <span class="fs-semibold text-muted">Realice un completo seguimiento de las actividad relacionadas a las Nóminas.</span>
        </div>
    </x-slot>
    <div class="row">
        <div class="col-xxl-12 col-xl-12">
            <div class="row text-center">
                <div class="card custom-card overflow-hidden">
                    <div class="row text-center py-2">
                        <div class="col-sm-12 col-md-6 col-lg-4">
                            <span class="badge ounded-pill bg-outline-success" style="font-size: 13px">Nómina: {{ ucwords($nomina->titulo) }}</span>
                        </div>
                        <div class="col-sm-12 col-md-6 col-lg-2">
                            <select name="periodo" class="form-select" onchange="fn_filtrarGrafico({{ $cobro_id }}, this.value)">
                                <option value="">Elegir...</option>
                                @foreach($periodos as $periodo)
                                    <option value="{{$periodo->periodo}}" @if($periodoActual == $periodo->periodo) selected @endif>{{$periodo->periodo}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        @php 
        $corredorF = (isset($corredor)) ? str_replace(" ", "-", $corredor) : 0;
        @endphp
        <div class="col-xxl-9 col-xl-12">
            <div class="row">
                <div class="col-xl-12">
                    <div class="row">
                        <div class="col-xxl-4 col-lg-4 col-md-4">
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
                                                    <a class="text-primary" href="{{ route('deudas.detalle', [$cobro_id, $corredorF]) }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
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
                        <div class="col-xxl-4 col-lg-4 col-md-4">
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
                                                    <a class="text-secondary" href="{{ route('deudas.detalle', [$cobro_id, $corredorF]) }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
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
                        <div class="col-xxl-4 col-lg-4 col-md-4">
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
                                                    <a class="text-success" href="{{ route('deudas.detalle', [$cobro_id, $corredorF]) }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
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
                        <div class="col-xxl-4 col-lg-4 col-md-4">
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
                                                    <a class="text-warning" href="{{ route('deudas.detalle', [$cobro_id, $corredorF]) }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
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
                        <div class="col-xxl-4 col-lg-4 col-md-4">
                            <div class="card custom-card overflow-hidden">
                                <div class="card-body">
                                    <div class="d-flex align-items-top justify-content-between">
                                        <div>
                                            <span class="avatar avatar-md avatar-rounded bg-primary">
                                                <i class="ti ti-briefcase fs-16"></i>
                                            </span>
                                        </div>
                                        @php
                                            $class = "text-success";
                                            $signo = "+";
                                            $envioCorreoActual = $totalEnvioCorreo->cantidad;
                                            $envioCorreoAnterior = $totalEnvioCorreoAnterior->cantidad;
                                            $envioCorreoDiferencia = $envioCorreoActual - $envioCorreoAnterior;
                                            if($totalEnvioCorreo->cantidad != 0 && $totalEnvioCorreoAnterior->cantidad != 0)
                                            {
                                                $envioCorreoPorcentaje = round(($envioCorreoDiferencia / $envioCorreoActual)*100, 2);
                                            }else{
                                                $envioCorreoPorcentaje = 0;
                                            }
                                            if($envioCorreoPorcentaje < 0)
                                            {
                                                $class = "text-danger";
                                                $signo = "";
                                            }
                                        @endphp
                                        <div class="flex-fill ms-3">
                                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                                <div>
                                                    <p class="text-muted mb-0">Envíos de Correos</p>
                                                    <h4 class="fw-semibold mt-1">{{ number_format($envioCorreoActual, 0, ',', '.') }}</h4>
                                                </div>
                                                <div id="crm-total-deals"></div>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between mt-1">
                                                <div>
                                                    <a class="text-primary" href="{{ route('emails.subnomina', $cobro_id) }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                                </div>
                                                <div class="text-end">
                                                    <p class="mb-0 {{$class}} fw-semibold">{{$signo}}{{ $envioCorreoPorcentaje }}%</p>
                                                    <span class="text-muted op-7 fs-11">Mes anterior: {{ number_format($envioCorreoAnterior, 0, ',', '.') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-4 col-lg-4 col-md-4">
                            <div class="card custom-card overflow-hidden">
                                <div class="card-body">
                                    <div class="d-flex align-items-top justify-content-between">
                                        <div>
                                            <span class="avatar avatar-md avatar-rounded bg-secondary">
                                                <i class="ti ti-briefcase fs-16"></i>
                                            </span>
                                        </div>
                                        @php
                                            $class = "text-success";
                                            $signo = "+";
                                            $leidoCorreoActual = $totalEnvioCorreoLeido->cantidad;
                                            $leidoCorreoAnterior = $totalEnvioCorreoAnteriorLeido->cantidad;
                                            $leidoCorreoDiferencia = $leidoCorreoActual - $leidoCorreoAnterior;
                                            if($totalEnvioCorreoLeido->cantidad != 0 && $totalEnvioCorreoAnteriorLeido->cantidad != 0)
                                            {
                                                $leidoCorreoPorcentaje = round(($leidoCorreoDiferencia / $leidoCorreoActual)*100, 2);
                                            }else{
                                                $leidoCorreoPorcentaje = 0;
                                            }
                                            if($leidoCorreoPorcentaje < 0)
                                            {
                                                $class = "text-danger";
                                                $signo = "";
                                            }
                                        @endphp
                                        <div class="flex-fill ms-3">
                                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                                <div>
                                                    <p class="text-muted mb-0">Email Leídos</p>
                                                    <h4 class="fw-semibold mt-1">{{ number_format($leidoCorreoActual, 0, ',', '.') }}</h4>
                                                </div>
                                                <div id="crm-total-deals"></div>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between mt-1">
                                                <div>
                                                    <a class="text-secondary" href="{{ route('emails.subnomina', $cobro_id) }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                                </div>
                                                <div class="text-end">
                                                    <p class="mb-0 {{$class}} fw-semibold">{{$signo}}{{ $leidoCorreoPorcentaje }}%</p>
                                                    <span class="text-muted op-7 fs-11">Mes anterior: {{ number_format($leidoCorreoAnterior, 0, ',', '.') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4">
                    <div class="card custom-card">
                        <div class="card-header">
                            <div class="card-title">Eventos de Entrega</div>
                        </div>
                        <div class="card-body">
                            <div id="pie-eventos-entrega"></div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4">
                    <div class="card custom-card">
                        <div class="card-header">
                            <div class="card-title">Eventos de Lectura</div>
                        </div>
                        <div class="card-body">
                            <div id="pie-eventos-lectura"></div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4">
                    <div class="col-xl-12">
                        <div class="card custom-card">
                            <div class="card-header  justify-content-between">
                                <div class="card-title">
                                    Últimos eventos
                                </div>
                                <div class="dropdown">
                                        <a class="text-secondary" href="{{ route('emails.subnomina', $cobro_id) }}">Ver Detalle</a>
                                </div>
                            </div>
                            <div class="card-body">
                                <ul class="list-unstyled crm-top-deals mb-0">
                                    @foreach($envioEmailSeguimientos as $envioEmailSeguimiento)
                                        <li>
                                            <div class="d-flex align-items-top flex-wrap">
                                                <div class="flex-fill">
                                                    <p class="fw-semibold mb-0">{{ $envioEmailSeguimiento->email }}</p>
                                                    <span class="text-muted fs-12">{{ $envioEmailSeguimiento->fecha }} {{ $envioEmailSeguimiento->hora }}</span>
                                                </div>
                                                <div class="fw-semibold fs-15">{{ ucwords($envioEmailSeguimiento->evento) }}</div>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-3 col-xl-12">
            <div class="row">
                <div class="col-xxl-12 col-xl-12">
                    <div class="row">
                        <div class="col-xl-12 col-xl-6">
                            <div class="card custom-card">
                                <div class="card-header justify-content-between">
                                    <div class="card-title">
                                        Última Subnómina
                                    </div>
                                </div>
                                <div class="card-body p-0 overflow-hidden">
                                    <div class="row row-cols-12 border-top border-block-start-dashed">
                                        <div class="col p-0">
                                            <div class="p-3 text-center border-end border-inline-end-dashed">
                                                @php
                                                    $total = (isset($subnominaUltima->total)) ? $subnominaUltima->total : 0;
                                                @endphp
                                                <span class="text-muted fs-12 mb-1 crm-lead-legend desktop d-inline-block">Prima</span>
                                                <div><span class="fs-16 fw-semibold">{{ number_format($total, 0, ',', '.') }}</span></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row row-cols-12 border-top border-block-start-dashed">
                                        <div class="col p-0">
                                            <div class="ps-4 py-3 pe-3 text-center border-end border-inline-end-dashed">
                                                @php
                                                    $cantidad = (isset($subnominaUltima->cantidad)) ? $subnominaUltima->cantidad : 0;
                                                @endphp
                                                <span class="text-muted fs-12 mb-1 crm-lead-legend mobile d-inline-block">Registros</span>
                                                <div><span class="fs-16 fw-semibold">{{ number_format($cantidad, 0, ',', '.') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col p-0">
                                            <div class="p-3 text-center border-end border-inline-end-dashed">
                                                @php
                                                    $asegurados = (isset($subnominaUltima->asegurados)) ? $subnominaUltima->asegurados : 0;
                                                @endphp
                                                <span class="text-muted fs-12 mb-1 crm-lead-legend laptop d-inline-block">Asegurados</span>
                                                <div><span class="fs-16 fw-semibold">{{ number_format($asegurados, 0, ',', '.') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col p-0">
                                            <div class="p-3 text-center">
                                                @php
                                                    $polizas = (isset($subnominaUltima->polizas)) ? $subnominaUltima->polizas : 0;
                                                @endphp
                                                <span class="text-muted fs-12 mb-1 crm-lead-legend tablet d-inline-block">Pólizas</span>
                                                <div><span class="fs-16 fw-semibold">{{ number_format($polizas, 0, ',', '.') }}</span></div>
                                            </div>
                                        </div>
                                        <div class="col p-0">
                                            <div class="p-3 text-center">
                                                @php
                                                    $empresas = (isset($subnominaUltima->empresas)) ? $subnominaUltima->empresas : 0;
                                                @endphp
                                                <span class="text-muted fs-12 mb-1 crm-lead-legend tablet d-inline-block">Empresas</span>
                                                <div><span class="fs-16 fw-semibold">{{ number_format($empresas, 0, ',', '.') }}</span></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-12 col-xl-6">
                            <div class="card custom-card">
                                <div class="card-header justify-content-between">
                                    <div class="card-title">
                                        Estados
                                    </div>
                                    <div class="dropdown">
                                        <a href="{{ route('emails.subnomina', $cobro_id) }}" class="p-2 fs-12 text-success">Ver Detalle</a>
                                    </div>
                                </div>
                                @php    
                                $total = 0;
                                @endphp
                                @foreach($seguimientos as $seguimiento )
                                @php    
                                $total += $seguimiento->cantidad;
                                @endphp
                                @endforeach
                                @php
                                $porcent = 0;
                                $color = ["primary", "info", "warning", "success", "danger", "secondary", "dark", "light"];
                                @endphp
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-3">
                                        <h4 class="fw-bold mb-0">{{ number_format($total, 0, ',', '.') }}</h4>
                                        <div class="ms-2">
                                            <!--<span class="badge bg-success-transparent">1.02<i class="ri-arrow-up-s-fill align-mmiddle ms-1"></i></span>
                                            <span class="text-muted ms-1">compared to last week</span>-->
                                        </div>
                                    </div>
                                    <div class="progress-stacked progress-animate progress-xs mb-4">
                                        @foreach($seguimientos as $i => $seguimiento )
                                        @php
                                            $porcent = round(($seguimiento->cantidad / $seguimientos->count()) * 100, 0);
                                        @endphp
                                        <div class="progress-bar bg-{{ $color[$i] }}" role="progressbar" style="width: {{$porcent}}%" aria-valuenow="26" aria-valuemin="0" aria-valuemax="100"></div>
                                        @endforeach
                                    </div>
                                    <ul class="list-unstyled mb-0 pt-2 crm-deals-status">
                                        @foreach($seguimientos as $i => $seguimiento )
                                        <li class="{{ $color[$i] }}">
                                            <div class="d-flex align-items-center justify-content-between">
                                                <div>{{ $seguimiento->evento }}</div>
                                                <div class="fs-12 text-muted">{{ $seguimiento->cantidad }} emails</div>
                                            </div>
                                        </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-xl-6">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">Evolución de Prima</div>
                </div>
                <div class="card-body">
                    <div id="evolucion-prima"></div>
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">Evolución de Asegurados</div>
                </div>
                <div class="card-body">
                    <div id="evolucion-asegurados"></div>
                </div>
            </div>
        </div>
    </div>
    @push('js')
        <script>
        $(document).ready(function(){
            graficoA(@json($subnominas), "#evolucion-prima");
            graficoB(@json($subnominas), "#evolucion-asegurados");
            graficoC(@json($seguimientosEntregas), "#pie-eventos-entrega", "evento");
            graficoC(@json($seguimientosLecturas), "#pie-eventos-lectura", "evento_2");
        });

        function fn_filtrarGrafico(cobro_id, value)
        {
            window.location.href = route('dashboard.empleador',[cobro_id, value]);
        }

        function graficoB(datos, idElemento)
        {
                var data = datos;
                var periodo = [];
                var asegurados = [];
                var polizas = [];

                for (var i in data) {
                    periodo.push(data[i].periodo); 
                    asegurados.push(data[i].asegurados);       
                    polizas.push(data[i].polizas);
                }

                /* Asegurados Diarios */
                var options = {
                series: [
                    {
                        name: "Asegurados",
                        data: asegurados
                    },
                    {
                        name: "Pólizas",
                        data: polizas
                    }
                ],
                chart: {
                    height: 320,
                    type: 'line',
                    events: {
                            dataPointSelection: function(event, chartContext, opts) {
                                console.log(opts.w.config.series[opts.dataPointIndex])
                                console.log(opts.w.config.labels[opts.dataPointIndex])
                            }
                    },
                    dropShadow: {
                        enabled: true,
                        color: '#000',
                        top: 18,
                        left: 7,
                        blur: 10,
                        opacity: 0.2
                    },
                    toolbar: {
                        show: false
                    }
                },
                colors: ['#845adf', '#23b7e5'],
                dataLabels: {
                    enabled: true,
                },
                stroke: {
                    curve: 'smooth'
                },
                title: {
                    text: 'Tipo de movimiento',
                    align: 'left',
                    style: {
                        fontSize: '13px',
                        fontWeight: 'bold',
                        color: '#8c9097'
                    },
                },
                grid: {
                    borderColor: '#f2f5f7',
                },
                markers: {
                    size: 1
                },
                dataLabels: {
                        enabled: true,
                        formatter: function (val) {
                            return new Intl.NumberFormat().format(val);
                        },
                        offsetY: 0,
                        style: {
                            fontSize: '11px'
                            //colors: ["#8c9097"]
                        }
                },
                xaxis: {
                    categories: periodo,
                    title: {
                        text: 'Fecha',
                        fontSize: '13px',
                        fontWeight: 'bold',
                        style: {
                            color: "#8c9097"
                        }
                    },
                    labels: {
                        show: true,
                        style: {
                            colors: "#8c9097",
                            fontSize: '11px',
                            fontWeight: 600,
                            cssClass: 'apexcharts-xaxis-label',
                        },
                    },
                },
                yaxis: {
                    title: {
                        text: 'Cantidad',
                        fontSize: '13px',
                        fontWeight: 'bold',
                        style: {
                            color: "#8c9097"
                        }
                    },
                    labels: {
                        show: true,
                        style: {
                            colors: "#8c9097",
                            fontSize: '11px',
                            fontWeight: 600,
                            cssClass: 'apexcharts-yaxis-label',
                        },
                    }
                },
                legend: {
                    position: 'top',
                    horizontalAlign: 'right',
                    floating: true,
                    offsetY: -25,
                    offsetX: -5
                }
            };
            var chart = new ApexCharts(document.querySelector(idElemento), options);
            chart.render();
        }

        function graficoA(datos, idElemento)
        {
            var data = datos;
            var periodo = [];
            var total = [];
            for (var i in data) {
                periodo.push(data[i].periodo);
                total.push(data[i].total);
            }
            /* Total Movimientos Diarios */
            var options = {
                    series: [
                        {
                            name: "Total Prima",
                            data: total
                        }
                    ],
                    chart: {
                        height: 320,
                        type: 'line',
                        events: {
                            dataPointSelection: function(event, chartContext, opts) {
                                var serie = opts.w.config.series[opts.dataPointIndex];
                                var label = opts.w.config.labels[opts.dataPointIndex];

                                console.log(opts.w.config.series[opts.dataPointIndex]);
                                console.log(opts.w.config.labels[opts.dataPointIndex]);

                                Swal.fire({
                                    title: "<strong>Mostrando el Label: <u>"+label+"</u></strong>",
                                    icon: "info",
                                    html: `
                                        You can use <b>bold text</b>,
                                        <a href="#" autofocus>links</a>,
                                        and other HTML tags
                                    `,
                                    showCloseButton: true,
                                    showCancelButton: true,
                                    focusConfirm: false,
                                    confirmButtonText: `<i class="fa fa-thumbs-up"></i> Great!`,
                                    confirmButtonAriaLabel: "Thumbs up, great!",
                                    cancelButtonText: `<i class="fa fa-thumbs-down"></i>`,
                                    cancelButtonAriaLabel: "Thumbs down"
                                });

                            }
                        },
                        dropShadow: {
                            enabled: true,
                            color: '#000',
                            top: 18,
                            left: 7,
                            blur: 10,
                            opacity: 0.2
                        },
                        toolbar: {
                            show: false
                        }
                    },
                    colors: ['#845adf', '#23b7e5'],
                    dataLabels: {
                        enabled: true,
                    },
                    stroke: {
                        curve: 'smooth'
                    },
                    title: {
                        text: 'Prima Mensual',
                        align: 'left',
                        style: {
                            fontSize: '13px',
                            fontWeight: 'bold',
                            color: '#8c9097'
                        },
                    },
                    grid: {
                        borderColor: '#f2f5f7',
                    },
                    markers: {
                        size: 1
                    },
                    dataLabels: {
                        enabled: true,
                        formatter: function (val) {
                            return new Intl.NumberFormat().format(val);
                        },
                        offsetY: 0,
                        style: {
                            fontSize: '11px'
                            //colors: ["#8c9097"]
                        }
                    },
                    xaxis: {
                        categories: periodo,
                        title: {
                            text: 'Período',
                            fontSize: '13px',
                            fontWeight: 'bold',
                            style: {
                                color: "#8c9097"
                            }
                        },
                        labels: {
                            show: true,
                            style: {
                                colors: "#8c9097",
                                fontSize: '11px',
                                fontWeight: 600,
                                cssClass: 'apexcharts-xaxis-label',
                            },
                        },
                    },
                    yaxis: {
                        title: {
                            text: 'Prima $',
                            fontSize: '13px',
                            fontWeight: 'bold',
                            style: {
                                color: "#8c9097"
                            }
                        },
                        labels: {
                            show: true,
                            style: {
                                colors: "#8c9097",
                                fontSize: '11px',
                                fontWeight: 600,
                                cssClass: 'apexcharts-yaxis-label',
                            },
                        }
                    },
                    legend: {
                        position: 'top',
                        horizontalAlign: 'right',
                        floating: true,
                        offsetY: -25,
                        offsetX: -5
                    }
                };
            var chart = new ApexCharts(document.querySelector(idElemento), options);
            chart.render();

        }

        function graficoC(datos, idElemento, nombre){

            var data = datos;
            var even = [];
            var cant = [];

                for (var i in data) {
                    even.push(data[i].evento);
                    cant.push(data[i].cantidad);
                }
                var options = {
                    series: cant,
                    chart: {
                        height: 300,
                        type: 'pie',
                        events: {
                            dataPointSelection: function(event, chartContext, opts){
                                var serie = opts.w.config.series[opts.dataPointIndex];
                                var label = opts.w.config.labels[opts.dataPointIndex];
                                $.ajax({
                                    type: "GET",
                                    url: route('api.graficos.detalle.evento', [label, nombre]),
                                    data: { 'label': label},
                                    cache: false,
                                    success: function(response) {
                                        Swal.fire({
                                            title: "Evento: <strong>"+label.toUpperCase()+"</strong>",
                                            width: 950,
                                            html: generarTable(response),
                                            showCloseButton: true,
                                            focusConfirm: false,
                                            confirmButtonText: 'Cerrar',
                                            backdrop: 'rgba(100, 100, 100, 0.4)'
                                        });
                                    },
                                    failure: function (response) {
                                        Swal.fire({
                                            title: "Error",
                                            text: "Se ha genero un error en la petición",
                                            icon: "danger"
                                        });
                                    }
                                });
                            }
                        }
                    },
                    //colors: ["#845adf", "#23b7e5", "#f5b849", "#49b6f5", "#e6533c", "#a7f242", "#748cab", "#894ea9", "#e2f242"],
                    labels: even,
                    legend: {
                        position: "bottom"
                    },
                    dataLabels: {
                        dropShadow: {
                            enabled: false
                        }
                    }
                };
                var chart = new ApexCharts(document.querySelector(idElemento), options);
                chart.render();
        }

        function generarTable(response)
        {
            var table  = "<div class='table-responsive' style='width: 100%; height: 600px; overflow: scroll; scrollbar-color: #CCC; scrollbar-width: thin;'>";
                table += "<table class='table table-bordered text-nowrap' style='width:100%;'>";
                table += "<tr>";
                table += "<th>Email</th>";
                table += "<th>Fecha</th>";
                table += "<th>Rut</th>";
                table += "<th>Póliza</th>";
                table += "<th>Tipo Envío</th>";
                table += "<th>Evento Entrega</th>";
                table += "<th>Evento Lectura</th>";
                table += "</tr>";
                    for (var i in response) {
                        table += "<tr>";
                        table += "<td style='text-align:left;'>"+response[i].email+"</td>";
                        table += "<td>"+response[i].fecha+"</td>";
                        table += "<td>"+response[i].rut+"</td>";
                        table += "<td>"+response[i].parametro4+"</td>";
                        table += "<td>"+response[i].tipo_envio.toUpperCase()+"</td>";
                        table += "<td>"+response[i].evento.toUpperCase()+"</td>";
                        table += "<td>"+response[i].evento_2.toUpperCase()+"</td>";
                        table += "</tr>";
                    }
                table += "</table>";
                table += "</div>";

            return table;
        }
        </script>
    @endpush
</x-app-layout>