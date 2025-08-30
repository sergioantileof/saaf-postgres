<div>
    <div class="row mb-5">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header d-sm-flex d-block">
                    <ul class="nav nav-tabs nav-tabs-header mb-0 d-sm-flex d-block" role="tablist">
                        <!--
                        <li class="nav-item m-1">
                            <a class="nav-link if($tab == 'informacion-personal') active endif" data-bs-toggle="tab" role="tab" aria-current="page" href="#informacion-personal" aria-selected="true" wire:click="verTabPage('informacion-personal')">Información Personal</a>
                        </li>
                        -->
                        <li class="nav-item m-1">
                            <a class="nav-link @if($tab == 'clientes') active @endif" data-bs-toggle="tab" role="tab" aria-current="page" href="#clientes" aria-selected="true" wire:click="verTabPage('clientes')">Clientes</a>
                        </li>
                        <li class="nav-item m-1">
                            <a class="nav-link @if($tab == 'contactabilidad') active @endif" data-bs-toggle="tab" role="tab" aria-current="page" href="#contactabilidad" aria-selected="true"wire:click="verTabPage('contactabilidad')">Contactabilidad</a>
                        </li>
                        <li class="nav-item m-1">
                            <a class="nav-link @if($tab == 'medios-de-pagos') active @endif" data-bs-toggle="tab" role="tab" aria-current="page" href="#medios-de-pagos" aria-selected="true"wire:click="verTabPage('medios-de-pagos')">Medios de Pago</a>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    @if(!empty($suscripcion) && !empty($tbkToken) && ($codigoRespuesta === 0))
                        <p>
                            Felicitaciones!!, se ha realizado con éxito la inscripción de tu tarjeta <strong>{{$suscripcion->tipo_tarjeta}}</strong> número <strong>{{$suscripcion->numero_tarjeta}}</strong>, el código de autorización es <strong>{{$suscripcion->codigo_autorizacion}}</strong>.
                        </p>
                    @elseif(empty($suscripcion) && !empty($tbkToken) && ($codigoRespuesta === -1))
                            <p>
                                Lo lamentamos, no fue posible inscribir la tarjeta, favor inténtalo nuevamente. 
                            </p>
                    @endif
                    <div class="tab-content">
                        <div class="tab-pane @if($tab == 'clientes') show active @endif" id="clientes" role="tabpanel">
                            @livewire('cliente.informacion-clientes', ['user' => $user])
                        </div>
                        <div class="tab-pane @if($tab == 'contactabilidad') show active @endif" id="contactabilidad" role="tabpanel">
                            @livewire('cliente.informacion-contactabilidad', ['user' => $user])
                        </div>
                        <div class="tab-pane @if($tab == 'medios-de-pagos') show active @endif p-0" id="medios-de-pagos" role="tabpanel">
                            @livewire('cliente.informacion-medios-pagos', ['user' => $user])
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
