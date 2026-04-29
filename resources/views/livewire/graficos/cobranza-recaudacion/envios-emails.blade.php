<div class="row">
    <div class="col-xl-12 text-center my-1">
        <h5>Envío de Correos Electrónicos</h5>
    </div>
    <div class="col-xl-3">
        <div class="row">
            <div class="col-xxl-12 col-lg-12 col-md-12">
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
                                        <a class="text-primary" href="{{ route('emails.subnomina', $cobroId) }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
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
            <div class="col-xxl-12 col-lg-12 col-md-12">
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
                                        <a class="text-secondary" href="{{ route('emails.subnomina', $cobroId) }}">Ver Detalle<i class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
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
    <div class="col-xl-3">
        <div class="card custom-card">
            <div class="card-header">
                <div class="card-title">Eventos de Entrega</div>
            </div>
            <div class="card-body">
                <div id="pie-eventos-entrega"></div>
            </div>
        </div>
    </div>
    <div class="col-xl-3">
        <div class="card custom-card">
            <div class="card-header">
                <div class="card-title">Eventos de Lectura</div>
            </div>
            <div class="card-body">
                <div id="pie-eventos-lectura"></div>
            </div>
        </div>
    </div>
    <div class="col-xl-3">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header  justify-content-between">
                    <div class="card-title">
                        Últimos eventos
                    </div>
                    <div class="dropdown">
                            <a class="text-secondary" href="{{ route('emails.subnomina', $cobroId) }}">Ver Detalle</a>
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
@push('js')
    <script>
    $(document).ready(function(){
        graficoPIE2(@json($arrayGrafico1), "#pie-eventos-entrega", "350", @json($colores1), "Seguimientos de Entrega", null, null, null);
        graficoPIE2(@json($arrayGrafico2), "#pie-eventos-lectura", "350", @json($colores2), "Seguimientos de Lectura", null, null, null);
    });
    </script>
@endpush    
</div>