<div>
    <x-publico.general.top-ciclo titulo="medio de pago" />
    <x-publico.general.barra-progreso titulo="contratación" porcentaje="75" />

    <div class="card custom-card">
        <div class="card-body p-5">
            <div class="row d-flex justify-content-center">
                <div class="col-xl-3 mx-2">
                    <div class="row gy-3">
                        <div class="card custom-card border">
                            <div class="card-header">
                                <div class="card-title">
                                    Resumen Del Plan
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <ul class="list-group list-group-flush">
                                    @foreach($productosPlanesDetalles as $productoPlanDetalle)
                                        <li class="list-group-item mb-2">
                                            <div class="d-flex">
                                                <span class="me-2">
                                                    <i class="ri-checkbox-circle-line fs-15 text-success"></i>
                                                </span>
                                                <div class="ms-2 flex-grow-1">
                                                    <p class="fw-semibold fs-14 mb-1">
                                                        <a href="javascript:void(0);">
                                                            {{ucwords($productoPlanDetalle->productoDetalle->titulo)}}
                                                        </a>
                                                    </p>
                                                </div>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 mx-2">
                    <div class="row gy-3">
                        <div class="col-xl-12 my-2">
                            <div class="card custom-card border">
                                <div class="card-header">
                                    <div class="card-title">
                                        Suscripción
                                    </div>
                                </div>
                                <div class="card-body p-0">
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item mb-2">
                                            <div class="d-flex">
                                                <div class="ms-2 flex-grow-1">
                                                    <p class="fw-semibold fs-14 mb-1">
                                                        <input type="radio" value="1" wire:model="periodicidad"> Mensual
                                                    </p>
                                                </div>
                                                <span>
                                                    UF {{$productoPlan->precio}}
                                                </span>
                                            </div>
                                        </li>
                                        <li class="list-group-item mb-2">
                                            <div class="d-flex">
                                                <div class="ms-2 flex-grow-1">
                                                    <p class="fw-semibold fs-14 mb-1">
                                                        <input type="radio" value="3" wire:model="periodicidad"> Trimestral
                                                    </p>
                                                </div>
                                                <span>
                                                    UF {{$productoPlan->precio*2.8}}
                                                </span>
                                            </div>
                                        </li>
                                        <li class="list-group-item mb-2">
                                            <div class="d-flex">
                                                <div class="ms-2 flex-grow-1">
                                                    <p class="fw-semibold fs-14 mb-1">
                                                        <input type="radio" value="6" wire:model="periodicidad"> Semestral
                                                    </p>
                                                </div>
                                                <span>
                                                    UF {{$productoPlan->precio*5.6}}
                                                </span>
                                            </div>
                                        </li>
                                        <li class="list-group-item mb-2">
                                            <div class="d-flex">
                                                <div class="ms-2 flex-grow-1">
                                                    <p class="fw-semibold fs-14 mb-1">
                                                        <input type="radio" value="12" wire:model="periodicidad"> Anual
                                                    </p>
                                                </div>
                                                <span>
                                                    UF {{$productoPlan->precio*11.5}}
                                                </span>
                                            </div>
                                        </li> 
                                        @error('periodicidad')
                                        <li class="list-group-item mb-2">
                                            <div class="d-flex">
                                                <div class="ms-2 flex-grow-1">
                                                    <p class="fw-semibold fs-14 mb-1">
                                                        <span class="text-danger">{{$message}}</span>
                                                    </p>
                                                </div>
                                            </div>
                                        </li>
                                        @enderror
                                    </ul>  
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-12 my-2">
                            <div class="card custom-card border">
                                <div class="card-header">
                                    <div class="card-title">
                                        Día de Cobro
                                    </div>
                                </div>
                                <div class="card-body p-0">
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item mb-2">
                                            <div class="d-flex">
                                                <div class="ms-2 flex-grow-1">
                                                    <p class="fw-semibold fs-14 mb-1">
                                                        <input type="radio" value="1" wire:model="dia_cobro">
                                                    </p>
                                                </div>
                                                <span>
                                                     1 del mes
                                                </span>
                                            </div>
                                        </li>
                                        <li class="list-group-item mb-2">
                                            <div class="d-flex">
                                                <div class="ms-2 flex-grow-1">
                                                    <p class="fw-semibold fs-14 mb-1">
                                                        <input type="radio" value="5" wire:model="dia_cobro">
                                                    </p>
                                                </div>
                                                <span>
                                                    5 del mes
                                                </span>
                                            </div>
                                        </li>
                                        <li class="list-group-item mb-2">
                                            <div class="d-flex">
                                                <div class="ms-2 flex-grow-1">
                                                    <p class="fw-semibold fs-14 mb-1">
                                                        <input type="radio" value="10" wire:model="dia_cobro">
                                                    </p>
                                                </div>
                                                <span>
                                                    10 del mes
                                                </span>
                                            </div>
                                        </li>
                                        <li class="list-group-item mb-2">
                                            <div class="d-flex">
                                                <div class="ms-2 flex-grow-1">
                                                    <p class="fw-semibold fs-14 mb-1">
                                                        <input type="radio" value="15" wire:model="dia_cobro">
                                                    </p>
                                                </div>
                                                <span>
                                                    15 del mes
                                                </span>
                                            </div>
                                        </li>
                                        @error('dia_cobro')
                                        <li class="list-group-item mb-2">
                                            <div class="d-flex">
                                                <div class="ms-2 flex-grow-1">
                                                    <p class="fw-semibold fs-14 mb-1">
                                                        <span class="text-danger">{{$message}}</span>
                                                    </p>
                                                </div>
                                            </div>
                                        </li>
                                        @enderror                                                                                
                                    </ul>
                                </div>
                            </div>
                        </div>                        
                    </div>
                </div>
                <div class="col-xl-3 mx-2">
                    <div class="row gy-3">  
                        <div class="col-xl-12 my-2">
                            <div class="card custom-card border">
                                <div class="card-header">
                                    <div class="card-title">
                                        Medio de Pago
                                    </div>
                                </div>
                                <div class="card-body p-0">
                                    <ul class="list-group list-group-flush">
                                        @foreach($mediosPagos as $medioPago)
                                        <li class="list-group-item mb-2">
                                            <div class="d-flex">
                                                <div class="ms-2 flex-grow-1">
                                                    <p class="fw-semibold fs-14 mb-1">
                                                        <input type="radio" value="{{$medioPago->id}}" wire:model="medioPago">
                                                    </p>
                                                </div>
                                                <span>
                                                    <img src="{{asset('assets/images/medio_pago/'.$medioPago->imagen)}}" width="75%">
                                                </span>
                                            </div>
                                        </li>
                                        @endforeach
                                        @error('medioPago')
                                        <li class="list-group-item mb-2">
                                            <div class="d-flex">
                                                <div class="ms-2 flex-grow-1">
                                                    <p class="fw-semibold fs-14 mb-1">
                                                        <span class="text-danger">{{$message}}</span>
                                                    </p>
                                                </div>
                                            </div>
                                        </li>
                                        @enderror                                        
                                    </ul>
                                </div>
                            </div>
                        </div>                                      
                        <div class="col-xl-12 my-2 d-flex justify-content-end">
                            <button type="button" class="btn btn-lg btn-primary my-2 me-2" wire:click="registrarMedioPago" wire:loading.attr="disabled" wire:loading.class="opacity-50" wire:target="registrarMedioPago">
                                <span wire:loading.remove wire:target="registrarMedioPago">Inscribir Medio de Pago</span>
                                <span wire:loading wire:target="registrarMedioPago">Inscribiendo Medio de Pago...</span>                                    
                            </button>                            
                        </div>                        
                    </div>
                </div>                
            </div>
        </div>
    </div>
@push('js')
<script>
    Livewire.on('alerta', function(msj){
        Swal.fire('Mensaje', msj.titulo, msj.icono);
    });
</script>
@endpush
</div>