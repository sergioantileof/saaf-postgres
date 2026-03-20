<div>
    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-body">
                    <h3>{{ucwords($medioPagoCliente->cliente->nomina->titulo)}}</h3>
                    <div class="row gx-5">
                        <div class="col-xxl-9 col-xl-12">
                            <div class="row gx-5">
                                <div class="col-xl-8 mt-xxl-0 mt-3">
                                    <div>
                                        <p class="fs-18 fw-semibold mb-1">
                                            {{ucwords($medioPagoCliente->cliente->nombres)}} 
                                            {{ucwords($medioPagoCliente->cliente->apellidos)}} 
                                            {{ucwords($medioPagoCliente->cliente->apellido_materno)}}
                                        </p>
                                        <p class="fs-18 fw-semibold mb-1">
                                            {{number_format($medioPagoCliente->cliente->rut, 0, ',', '.')}}-{{strtoupper($medioPagoCliente->cliente->dv)}}
                                        </p>
                                        <div class="row mb-4 my-3">
                                            <div class="col-xxl-3 col-xl-12">
                                                <p class="mb-1 lh-1 fs-11 text-success fw-semibold">Monto del Aporte (MOD)</p>
                                                <p class="mb-1"><span class="h5"><sup class="fs-10">{{$medioPagoCliente->moneda}}</sup> {{number_format($medioPagoCliente->monto, 0, ',', '.')}}</span></p>
                                            </div>
                                        </div>
                                        <div class="mb-4">
                                            <div class="row">
                                                <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                                    <p class="fs-10 fw-semibold mb-2">Email:</p>
                                                    <p class="mb-1 d-flex">
                                                        @foreach($medioPagoCliente->cliente->contactosEmails as $contactoEmail)
                                                            {{$contactoEmail->valor}}
                                                            <br>
                                                        @endforeach
                                                    </p>
                                                </div>
                                                <div class="col-xl-6 col-xl-6 col-lg-6 col-md-6 col-sm-12 mt-md-0 mt-3">
                                                    <p class="fs-10 fw-semibold mb-2">Celular:</p>
                                                    <p class="mb-1 d-flex">
                                                        @foreach($medioPagoCliente->cliente->contactosCelulares as $contactoCelular)
                                                            {{$contactoCelular->valor}}
                                                            <br>
                                                        @endforeach
                                                    </p>
                                                </div>
                                                <div class="col-xl-6 col-xl-6 col-lg-6 col-md-6 col-sm-12 mt-md-0 mt-3">
                                                    <p class="fs-10 fw-semibold mb-2">Día de Cobro:</p>
                                                    <p class="mb-1 d-flex">
                                                        {{$medioPagoCliente->dia_cobro}}
                                                    </p>
                                                </div>
                                                <div class="col-xl-6 col-xl-6 col-lg-6 col-md-6 col-sm-12 mt-md-0 mt-3">
                                                    @if(isset($medioPagoCliente->pagable->titulo))
                                                        
                                                        <p class="fs-10 fw-semibold mb-2">Banco:</p>
                                                        <p class="mb-1 d-flex">{{$medioPagoCliente->pagable->codigo}} - {{ucwords($medioPagoCliente->pagable->titulo)}}</p>

                                                    @elseif(isset($medioPagoCliente->pagable->razon_social))
                                                        
                                                        <p class="fs-10 fw-semibold mb-2">Empleador:</p>
                                                        <p class="mb-1 d-flex">{{ucwords($medioPagoCliente->pagable->razon_social)}}</p>
                                                        
                                                    @endif
                                                </div>
                                                <div class="col-xl-6 col-xl-6 col-lg-6 col-md-6 col-sm-12 mt-md-0 mt-3">
                                                    <p class="fs-10 fw-semibold mb-2">Comentario:</p>
                                                    <p class="mb-1 d-flex">{{ucwords($medioPagoCliente->comentario)}}</p>
                                                </div>                                                
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 mt-xxl-0 mt-3">
                                    <div class="mb-5">
                                        <div class="offer-promotion mb-4">
                                            <div class="d-xxl-flex d-lg-block d-sm-flex flex-wrap justify-content-between align-items-center">
                                                <div class="text-warning">Estado: <span class="promotion-code fw-semibold text-danger">{{ucwords($medioPagoCliente->estado->titulo)}}</span></div>
                                            </div>
                                        </div>
                                        <div class="mb-4">
                                            <p class="text-success mb-0 fs-16">Medio de Pago</p>
                                            <p class="mb-0 fs-12">{{ucwords($medioPagoCliente->medio_pago->titulo)}}</p>
                                        </div>

                                        @if($this->estadoActualId !== 28)
                                            <div class="d-grid my-4">
                                                <label for="folioCodigo" class="form-label">Código</label>
                                                <input type="number" class="form-control mb-2" placeholder="Código" wire:model="folioCodigo" @disabled($this->estadoActualId !== 7)>
                                                <div class="text-{{$status}} my-2">
                                                    @error('folioCodigo')
                                                        <span class="text-danger">{{$message}}</span>
                                                    @enderror
                                                </div>

                                                @if(!empty($mensaje))
                                                    <div class="text-{{$status}} my-2">{{$mensaje}}</div>
                                                @endif
        
                                                <button class="btn btn-teal-light mb-2" wire:click="finalizarProceso" wire:loading.attr="disabled" wire:target="finalizarProceso" @disabled($this->estadoActualId !== 7)>
                                                    Finalizar
                                                </button>
                                            </div>
                                        @endif

                                        <div class="d-grid my-2">
                                            <button class="btn btn-primary-light mb-2" wire:click="actualizarComponente" wire:loading.attr="disabled" wire:target="actualizarComponente">
                                                Actualizar
                                            </button>
                                        </div>
                                        <div class="d-grid my-2">
                                            <a href="{{route('mediopago.inscribir')}}" class="btn btn-success-light mb-2">
                                                Nueva Inscripción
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