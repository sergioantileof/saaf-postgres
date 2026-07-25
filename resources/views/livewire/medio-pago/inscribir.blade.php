<div>
    <x-jet.header-logo-app-publica />
    <div class="card custom-card p-3">
        @empty(!$mensaje)
            <div>
                <div class="alert alert-{{$mensajeColor}} alert-dismissible fade show my-2">
                    {{$mensaje}}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"><i class="bi bi-x"></i></button>
                </div>
            </div>
        @endempty

        <div class="row {{$vPaso1}}">

           <h5>
                Inscripción de:
                @if(isset($configuraciones['persona']) && empty($configuraciones['persona']))
                    <strong>{{ucwords($this->configuraciones['persona'])}}</strong>
                @endif
            </h5>
            <p>&nbsp;</p>

            <div class="col-md-6 mb-3">
                <label for="nominaId" class="form-label">Nóminas {{ $nominaId }}</label>
                <select class="form-select" wire:model.live="nominaId">
                    <option value="">Elegir...</option>
                    @empty(!$nominas)
                        @foreach($nominas as $nomina)
                            @if( ($nomina->atributo == 'activarNomina') && ($nomina->valor == 'true') )
                                <option value="{{ucwords($nomina->id)}}" @selected($nomina->id == $nominaId)>{{ucwords($nomina->titulo)}}</option>
                            @endif
                        @endforeach
                    </select>
                    @endempty
                @error('nominaId')
                    <span class="text-danger">{{$message}}</span>
                @enderror        
            </div>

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
            @if(isset($configuraciones['moneda']) && !empty($configuraciones['moneda']))
                <div class="col-md-6 mb-3">
                    <label class="form-label">Moneda</label>
                    <select class="form-select" wire:model="moneda">
                        <option value="">Elegir...</option>
                        <option value="CLP">CLP - Pesos Chilenos</option>
                        <option value="UF">UF - Unidad de Fomento</option>
                        <option value="USD">USD - Dolar</option>
                        <option value="EUR">EUR - Euro</option>                    
                    </select>            
                    @error('moneda')
                        <span class="text-danger">{{$message}}</span>
                    @enderror        
                </div> 
            @endif

                <div class="col-md-6 mb-3">
                    <label for="medioPagoId" class="form-label">Medio de Pago </label>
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


            <div class="col-md-12">
                <button type="submit" class="btn btn-primary-light w-100" wire:click="procesarVerificar" wire:loading.attr="disabled" wire:target="procesarVerificar">
                    Siguiente
                </button>
            </div>

            @empty($vPaso1)
                <div class="col-12 my-2">
                    <a href="{{route('mediopago.inscribir.escaner')}}" type="submit" class="btn btn-success-light my-3 w-100">
                        Inscribir Escáner
                    </a>
                </div>
            @endempty
        </div>

        <div class="row {{$vPaso2}}">

            <h5>
                Completa los datos del 
                @if(isset($configuraciones['persona']) && empty($configuraciones['persona']))
                    <strong>{{ucwords($this->configuraciones['persona'])}}</strong>
                @endif
            </h5>
            <p>&nbsp;</p>

            <div class="col-md-6 mb-3">
                <label class="form-label">Nombres</label>
                <input type="text" class="form-control" placeholder="Nombres" aria-label="Nombres" wire:model="nombres">
                @error('nombres')
                    <span class="text-danger">{{$message}}</span>
                @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Apellido Paterno</label>
                <input type="text" class="form-control" placeholder="Apellido Paterno" aria-label="Apellido Paterno" wire:model="paterno">
                @error('paterno')
                    <span class="text-danger">{{$message}}</span>
                @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Apellido Materno</label>
                <input type="text" class="form-control" placeholder="Apellido Materno" aria-label="Apellido Materno" wire:model="materno">
                @error('materno')
                    <span class="text-danger">{{$message}}</span>
                @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Fecha de Nacimiento</label>
                <input type="date" class="form-control" placeholder="Fecha de Nacimiento" aria-label="Fecha de Nacimiento" wire:model="fechaNacimiento">
                @error('fechaNacimiento')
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
                <label class="form-label">Celular</label>
                <input type="number" class="form-control" placeholder="Celular" aria-label="Celular" wire:model="celular">
                @error('celular')
                    <span class="text-danger">{{$message}}</span>
                @enderror
            </div>
            <div class="col-md-12">
                <button type="submit" class="btn btn-primary-light my-1" wire:click="procesarInscripcion" wire:loading.attr="disabled" wire:target="procesarInscripcion">
                    Registrar 
                    @if(isset($configuraciones['persona']) && empty($configuraciones['persona']))
                        {{ucwords($this->configuraciones['persona'])}}
                    @endif
                </button>
            </div>
            <div class="col-md-12">
                <button type="submit" class="btn btn-warning-light my-1" wire:click="regresarPaso('paso1')" wire:loading.attr="disabled" wire:target="regresarPaso">
                    Retroceder
                </button>
            </div>        

        </div>

        <div class="row {{$vPaso3}}">
            @if($medioPagoId == 5 || $medioPagoId == 6)

                <h5>Selecciona el banco y el día de cargo</h5>
                <p>&nbsp;</p>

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
                @empty($identificador)
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Identificador</label>
                        <input type="text" class="form-control" placeholder="Identificador" aria-label="Identificador" wire:model="identificador">
                        @error('identificador')
                            <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>
                @endempty
                @empty($diaCargo)
                    <div class="col-md-6 mb-3">
                        <label for="diaCargo" class="form-label">Día de Cargo</label>
                        <select class="form-select" wire:model="diaCargo">
                            <option value="">Elegir...</option>
                            @if(isset($configuraciones['diaCargo']) && empty($configuraciones['diaCargo']))
                                @foreach($this->configuraciones['diaCargo'] as $diaCargo)
                                    <option value="{{$diaCargo}}">Día {{$diaCargo}}</option>
                                @endforeach
                            @endif
                        </select>
                        @error('diaCargo')
                            <span class="text-danger">{{$message}}</span>
                        @enderror        
                    </div>
                @endempty

            @elseif($medioPagoId == 7)

                <h5>Registrar datos de empresa</h5>
                <p>&nbsp;</p>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Rut-Dv Empresa</label>
                    <input type="text" class="form-control" placeholder="Rut-Dv Empresa" aria-label="Rut-Dv Empresa" wire:model="rutDvEmp" id="rutDvEmp">
                    @error('rutDvEmp')
                        <span class="text-danger">{{$message}}</span>
                    @enderror        
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Razón Social</label>
                    <input type="text" class="form-control" placeholder="Razón Social" aria-label="Razón Social" wire:model="razonSocial">
                    @error('razonSocial')
                        <span class="text-danger">{{$message}}</span>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nombre Encargado</label>
                    <input type="text" class="form-control" placeholder="Nombre Encargado" aria-label="Nombre Encargado" wire:model="encargado">
                    @error('encargado')
                        <span class="text-danger">{{$message}}</span>
                    @enderror
                </div>            
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email Empresa</label>
                    <input type="email" class="form-control" placeholder="Email Empresa" aria-label="Email Empresa" wire:model="emailEmpresa">
                    @error('emailEmpresa')
                        <span class="text-danger">{{$message}}</span>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Teléfono Empresa</label>
                    <input type="text" class="form-control" placeholder="Teléfono Empresa" aria-label="Teléfono Empresa" wire:model="telefonoEmpresa">
                    @error('telefonoEmpresa')
                        <span class="text-danger">{{$message}}</span>
                    @enderror
                </div>
            @endif              

            <div class="col-md-12">
                <button type="submit" class="btn btn-primary-light" wire:click="procesarMedioPago" wire:loading.attr="disabled" wire:target="procesarMedioPago">
                    Registrar Medio de Pago
                </button>
            </div>

            <div class="col-md-12">
                <button type="submit" class="btn btn-warning-light my-1" wire:click="regresarPaso('paso2')" wire:loading.attr="disabled" wire:target="regresarPaso">
                    Retroceder
                </button>
            </div>           
        </div>

        <div class="row {{$vPaso4}}">

            @if($medioPagoClienteExiste == 0)

            <h4 class="my-2">
                Proceso finalizado con éxito
            </h4>
            
            <h5 class="my-2">
                Se ha creado el nuevo cliente/socio
            </h5>

            @if($medioPagoId == 5 || $medioPagoId == 6)

                <p class="my-2">
                    Solicítale a la persona que escanee con su teléfono este código QR para iniciar el flujo de inscripción
                </p>

                <div class="col-md-6 my-3">
                    <img src="{{$url}}" width="80%">
                </div>

            @elseif($medioPagoId == 7)

                <div class="col-md-12 my-4">
                    
                    <h6 class="my-3">Se generó el documento PDF y se envió al contacto de la empresa</h6>

                    @empty(!$medioPagoClienteId)
                        <button class="btn btn-secondary-light m-2 w-100" wire:click="descargarPdfEmpresa({{$medioPagoClienteId}})" wire:loading.attr="disabled" wire:target="descargarPdfEmpresa">
                            Descargar PDF
                        </button>
                    @endempty
                
                </div>
            
            @endif

            <div class="col-md-12 my-4">

                @empty(!$medioPagoClienteId)
                    <a class="btn btn-success-light m-2 w-100" href="{{route('mediopago.detalle.inscripcion', [$clienteId, $medioPagoClienteId])}}">
                        Detalle Inscripción
                    </a>
                @endempty
            
            </div>

            @elseif($medioPagoClienteExiste > 0)

                <h4 class="my-2">
                    Proceso no finalizó correctamente.
                </h4>
            @endif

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
        
        const rutInputEmp = document.getElementById('rutDvEmp');

        if (rutInputEmp){

            rutInputEmp.addEventListener('input', function(e){
                // 1. Limpiar: eliminar todo lo que no sea número o la K
                let value = this.value.replace(/[^0-9kK]/g, '');

                // 2. Separar el DV (dígito verificador) del cuerpo
                let body = value.slice(0, -1);
                let dv = value.slice(-1);

                if(body.length > 3)
                {
                    // 3. Formatear con puntos y guion
                    value = body.replace(/\B(?=(\d{3})+(?!\d))/g, ".") + '-' + dv;
                }else
                {
                    value = body + '-' + dv;
                }

                value = (value == '-') ? '' : value;

                // 4. Actualizar el valor del input
                this.value = value;
            });
        }

    </script>
    @endpush
</div>