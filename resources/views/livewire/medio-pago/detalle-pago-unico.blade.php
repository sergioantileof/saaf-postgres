<div>
    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-body">
                    <h3>{{ucwords($deuda->nomina->titulo)}}</h3>
                    <div class="row gx-5">
                        <div class="col-xxl-9 col-xl-12">
                            <div class="row gx-5">
                                <div class="col-xl-8 mt-xxl-0 mt-3">
                                    <div>
                                        <p class="fs-18 fw-semibold mb-1">
                                            {{ucwords($deuda->cliente->nombres)}} 
                                            {{ucwords($deuda->cliente->apellidos)}} 
                                            {{ucwords($deuda->cliente->apellido_materno)}}
                                        </p>
                                        <p class="fs-18 fw-semibold mb-1">
                                            {{number_format($deuda->cliente->rut, 0, ',', '.')}}-{{strtoupper($deuda->cliente->dv)}}
                                        </p>
                                        <div class="row mb-4 my-3">
                                            <div class="col-xxl-3 col-xl-12">
                                                <p class="mb-1 lh-1 fs-11 text-success fw-semibold">Monto del Aporte</p>
                                                <p class="mb-1"><span class="h5">${{number_format($deuda->total, 0, ',', '.')}}</span></p>
                                            </div>
                                        </div>
                                        <div class="row mb-4 my-3">
                                            <div class="col-xxl-3 col-xl-12">
                                                <p class="mb-1 lh-1 fs-11 text-success fw-semibold">Estado</p>
                                                <p class="mb-1"><span class="h5">{{ucwords($deuda->estadoTitulo->titulo)}}</span></p>
                                            </div>
                                        </div> 
                                        
                                        @if($deuda->estado_id <> 4)
                                            <div class="row mb-4 my-3">
                                                <div class="col-xxl-3 col-xl-12">
                                                    <p class="mb-1 lh-1 fs-11 text-success fw-semibold">Estado Pago</p>
                                                    <p class="mb-1"><span class="h5">{{ucwords($deuda->codigo_respuesta_2)}}</span></p>
                                                </div>
                                            </div>
                                            <div class="row mb-4 my-3">
                                                <div class="col-xxl-3 col-xl-12">
                                                    <p class="mb-1 lh-1 fs-11 text-success fw-semibold">Fecha</p>
                                                    <p class="mb-1"><span class="h5">{{ucwords($deuda->fecha_respuesta)}}</span></p>
                                                </div>
                                            </div>
                                            <div class="row mb-4 my-3">
                                                <div class="col-xxl-3 col-xl-12">
                                                    <p class="mb-1 lh-1 fs-11 text-success fw-semibold">Tipo de Pago</p>
                                                    <p class="mb-1"><span class="h5">{{ucwords($deuda->agrupador_1)}}</span></p>
                                                </div>
                                            </div>
                                            <div class="row mb-4 my-3">
                                                <div class="col-xxl-3 col-xl-12">
                                                    <p class="mb-1 lh-1 fs-11 text-success fw-semibold">Código Autotización</p>
                                                    <p class="mb-1"><span class="h5">{{ucwords($deuda->numero_1)}}</span></p>
                                                </div>
                                            </div>
                                            <div class="row mb-4 my-3">
                                                <div class="col-xxl-3 col-xl-12">
                                                    <p class="mb-1 lh-1 fs-11 text-success fw-semibold">Código Respuesta</p>
                                                    <p class="mb-1"><span class="h5">{{ucwords($deuda->numero_2)}}</span></p>
                                                </div>
                                            </div>
                                        @endif

                                        <div class="mb-4">
                                            <div class="row">
                                                <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                                    <p class="fs-10 fw-semibold mb-2">Email:</p>
                                                    <p class="mb-1 d-flex">
                                                        @foreach($deuda->cliente->contactosEmails as $contactoEmail)
                                                            {{$contactoEmail->valor}}
                                                            <br>
                                                        @endforeach
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 mt-xxl-0 mt-3">
                                    <div class="mb-5">
                                        <div class="d-grid my-2">
                                            <button class="btn btn-success-light mb-2" wire:click="actualizarComponente" wire:loading.attr="disabled" wire:target="actualizarComponente">
                                                Actualizar
                                            </button>
                                        </div>
                                        <div class="d-grid my-2">
                                            <a href="{{route('mediopago.pago.unico')}}" class="btn btn-primary-light mb-2">
                                                Nuevo Pago Único
                                            </a>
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