<div>
    <x-jet.header-logo-app-publica />
    <div class="card custom-card p-3">
        @empty(!$mensaje)
            <div>
                <div class="alert alert-{{$mensajeColor}} alert-dismissible fade show my-2">
                    {!! \App\Support\HtmlSeguro::limpiar($mensaje) !!}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"><i class="bi bi-x"></i></button>
                </div>
            </div>
        @endempty

        <div class="row {{$vPaso1}}">
            <h5>Pago Único</h5>
            <p>&nbsp;</p>
            <div class="col-md-6 mb-3">
                <label class="form-label">Rut-Dv</label>
                <input type="text" class="form-control" placeholder="Rut-Dv" aria-label="Rut-Dv" wire:model="rutDv" id="rutDv">
                @error('rutDv')
                    <span class="text-danger">{{$message}}</span>
                @enderror        
            </div>        
            <div class="col-md-6 mb-3">
                <label class="form-label">Monto Aporte Mínimo: {{(isset($configuraciones['aporteMinimo'])) ? $configuraciones['aporteMinimo'] : NULL}}</label>
                <input type="number" class="form-control" placeholder="Monto" aria-label="Monto" wire:model="monto">
                @error('monto')
                    <span class="text-danger">{{$message}}</span>
                @enderror        
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" placeholder="Email" aria-label="email" wire:model="email">
                @error('email')
                    <span class="text-danger">{{$message}}</span>
                @enderror        
            </div>             
            <div class="col-md-6 mb-3">
                <label for="medioPagoId" class="form-label">Medio de Pago</label>
                @if(isset($configuraciones['mediosPagos']) && !empty($configuraciones['mediosPagos']))
                    @foreach($mediosPagos as $medioPago)
                        @if(in_array($medioPago->id, $configuraciones['mediosPagos']))
                            <div class="border p-2 m-1">
                                <div class="form-check form-check-md">
                                    <input class="form-check-input" type="radio" wire:model="medioPagoId" value="{{$medioPago->id}}">
                                    <label class="form-check-label" for="medioPagoId">{{ucwords($medioPago->titulo)}}</label>
                                </div>
                            </div>
                        @endif
                    @endforeach
                @endif
                @error('medioPagoId')
                    <span class="text-danger">{{$message}}</span>
                @enderror        
            </div>            
            <div class="col-md-6 mb-3">
                <label for="bancoId" class="form-label">Banco</label>
                <select class="form-select" wire:model="bancoId">
                    <option value="">Elegir...</option>
                    @foreach($bancos as $banco)
                        <option value="{{$banco->id}}">{{ucwords($banco->abreviado)}}</option>                    
                    @endforeach
                </select>
                @error('bancoId')
                    <span class="text-danger">{{$message}}</span>
                @enderror        
            </div>            
            <div class="col-md-12">
                <button type="submit" class="btn btn-primary-light w-100" wire:click="procesarVerificar" wire:loading.attr="disabled" wire:target="procesarVerificar">
                    Siguiente
                </button>
            </div>
        </div>

        <div class="row {{$vPaso2}}">
            <h4 class="my-2">
                Proceso finalizado con éxito
            </h4>
            @if($medioPagoId == 3 || $medioPagoId == 2)
                <p class="my-2">
                    Solicítale a la persona que escanee con su teléfono este código QR para iniciar el flujo de pago único.
                </p>
                <div class="col-md-6 my-3">
                    <img src="{{$url}}" width="80%">
                </div>
            @endif
            <div class="col-md-12 my-4">
                @empty(!$deudaId)
                    <a class="btn btn-success-light m-2 w-100" href="{{route('mediopago.detalle.pago.unico', [$deudaId])}}">
                        Detalle Pago Único
                    </a>
                @endempty
            </div>
            <div class="col-md-12 my-4">
                <a class="btn btn-primary-light m-2 w-100" href="{{route('mediopago.pago.unico')}}">
                    Nuevo Pago Único
                </a>
            </div>            
        </div>
    </div>

    @push('js')
    <script>
        Livewire.on('alerta', function(msj){
            Swal.fire('Mensaje', msj.titulo, msj.icono)
        });

        const rutInput = document.getElementById('rutDv');
        rutInput.addEventListener('input', function(e){
            // 1. Limpiar: eliminar todo lo que no sea número o la K
            let value = this.value.replace(/[^0-9kK]/g, '');

            // 2. Separar el DV (dígito verificador) del cuerpo
            let body = value.slice(0, -1);
            let dv = value.slice(-1);

            if(body.length > 3)
            {
                // 3. Formatear con puntos y guion
                value = body.replace(/\B(?=(\d{3})+(?!\d))/g, ".") + '-' + dv;
                console.log('A: ' + value);
                
            }else
            {
                value = body + '-' + dv;
                console.log('B: ' + value);
            }

            value = (value == '-') ? '' : value;

            // 4. Actualizar el valor del input
            this.value = value;
        });
    </script>
    @endpush
</div>