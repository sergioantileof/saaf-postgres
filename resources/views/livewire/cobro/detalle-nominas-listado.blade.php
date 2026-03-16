<div>
    <!-- INICIO MODAL -->
    <div wire:ignore.self class="modal fade" id="formAprobarRechazarModal" tabindex="-1" aria-labelledby="formAprobarRechazarModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formAprobarRechazarModalLabel">
                        {{ucwords($estadoDebito)}} documento
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="ejecutarPago">
                    <div class="modal-body">
                        <p class="my-2">
                            {{$textoExplicativo}}
                        </p>
                        <hr class="my-3" style="border: 1px solid black;" />
                        <div class="row m-3">
                            <textarea class="form-control" wire:model="observacion" rows="5"></textarea>
                        </div>
                    
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary-light" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary-light" wire:click="ejecutarAprobarRechazar" wire:loading.attr="disabled" wire:target="ejecutarAprobarRechazar">Cambiar Estado</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- FIN MODAL -->    
    
    <!-- INICIO MODAL -->
    <div wire:ignore.self class="modal fade" id="formRecaudacionModal" tabindex="-1" aria-labelledby="formRecaudacionModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formRecaudacionModalLabel">
                        Seleccionar medio de recaudación
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="ejecutarPago">
                    <div class="modal-body">
                        <p class="my-2">Para una mejor experiencia, puedes realizar el pago a través de Webpay o transferencia electrónica</p>
                        
                        <div class="row pt-3 text-center">
                            <div class="col-12">
                                <h6>Total a Pagar: <strong class="text-success">$ {{number_format($totalPagar, 0, ',', '.')}}</strong></h6>
                            </div>
                        </div>                       
                        <hr class="my-3" style="border: 1px solid black;" />
                        <div class="row">
                            <div class="col-xl-2 my-1 align-self-center">
                                <input type="radio" name="medioPago" wire:model="medioPago" value="1">
                            </div>
                            <div class="col-xl-9 my-1">
                                <img src="{{asset('assets/images/medio_pago/transbank.png')}}" width="150" />
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xl-2 my-1 align-self-center">
                                <input type="radio" name="medioPago" wire:model="medioPago" value="2">
                            </div>
                            <div class="col-xl-9 my-2">
                                <img src="{{asset('assets/images/medio_pago/transferencia-bancaria.png')}}" width="150" />
                            </div>
                        </div>                        
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary-light" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary-light" wire:click="ejecutarPago" wire:loading.attr="disabled" wire:target="ejecutarPago" >Realizar Pago</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- FIN MODAL -->

    <!-- INICIO MODAL -->
    <div wire:ignore.self class="modal fade" id="formImportarRecaudacionModal" tabindex="-1" aria-labelledby="formImportarRecaudacionModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formAccionMasivaImportarLabel">
                        Importar Archivo Excel
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="procesoAccionMasivaImportar">
                    <div class="modal-body">
                        <p class="my-2">
                            Debes subir un archivo excel que no pese más de 3 MB
                        </p>
                        <div class="row m-3">

                            <label for="excel" class="form-label">Archivo</label>
                            <input class="form-control form-control-lg" type="file" wire:model="excel" onclick="fnDeleteArrayErrores()">
                            @error('excel')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-12" wire:loading wire:target="excel">
                                <p class="text-success text-center">
                                    Subiendo archivo...
                                </p>
                            </div>

                            <div class="col-12" wire:loading wire:target="procesoAccionMasivaImportar">
                                <p class="text-success text-center">
                                    Procesando archivo...
                                </p>
                            </div>
                        </div>


                        @if(!empty($errores))
                            <div class="row m-2" wire:loading.remove id="contenedorErrores">
                                <div class="col-12">
                                    <h6 class="text-danger">
                                        Se detectaron {{count($errores)}} errores de validación 
                                    </h6>
                                    <div class="row @if(count($errores) > 10) custom-scrollbar @endif">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Fila</th>
                                                    <th>Campo</th>
                                                    <th>Errores</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($errores as $erro)
                                                <tr>
                                                    <td>{{$erro['row']}}</td>
                                                    <td>{{$erro['attribute']}}</td>
                                                    <td>
                                                        @foreach($erro['errors'] as $err)
                                                            {{ $err }}<br>
                                                        @endforeach
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="row border">
                            <div class="col-12 mx-2 my-4">
                                <p class="text-success">
                                    Formato archivo Excel a importar
                                </p>
                                <table class="table table-bordered">
                                    <thead>
                                        <tr class="text-center">
                                            <th>A</th>
                                            <th>B</th>
                                            <th>C</th>
                                            <th>D</th>
                                            <th>E</th>
                                            <th>F</th>
                                        </tr>
                                        <tr>
                                            <th>Póliza</th>
                                            <th>Rut</th>
                                            <th>Nombres</th>
                                            <th>Total</th>
                                            <th>A Pagar</th>
                                            <th>Código Acción</th>
                                            <th>Período</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>
                        <div class="row border">
                            <div class="col-12 mx-2 my-4">
                                <p class="text-success">
                                    Códigos de Acciones
                                </p>
                                <ul>
                                    <li>1 = Desvinculado</li>
                                    <li>2 = Licencia Médica</li>
                                    <li>3 = Permiso sin gose de sueldo</li>
                                    <li>4 = Renuncia Voluntaria</li>
                                    <li>5 = Baja Titular</li>
                                    <li>6 = Baja Dependientes</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary-light" data-bs-dismiss="modal">Cerrar</button>
                        @if($excel)
                            <button type="button" class="btn btn-primary-light" wire:click="procesoAccionMasivaImportar" wire:loading.attr="disabled" wire:target="procesoAccionMasivaImportar">Procesar Archivo</button>
                        @endif                        
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- FIN MODAL -->

    <div class="row border rounded p-2">
        <div class="col-sm-12 col-md-6 col-xl-3">
            <div class="col-12">
                <h5>{{ucwords($nomina->titulo)}}</h5>
            </div>
            <div class="col-12 mt-2">
                Detalle período: <span class="badge bg-success-transparent">{{App\Helpers\Fechas::getfechaMesAnio($fecha)}}</span>
            </div>
            <div class="col-12 mt-2">
                Fecha de Vencimiento: <span class="badge bg-secondary-transparent">{{App\Helpers\Fechas::getfechaMesAnio(date("Y-m-01",strtotime($fecha."1 months")))}}</span>
            </div>
        </div>
        <div class="col-sm-12 col-md-6 col-xl-3">
            <div class="col-12 my-1">
                <h5>{{ucwords($razonSocial)}}</h5>
            </div>
            <div class="col-12 my-1">
                Rut: <span class="badge bg-primary-transparent">{{$rut}}</span>
            </div>
            <div class="col-12 my-1">
                <strong>$ {{number_format($totalPagar, 0, ',', '.')}}</strong>
            </div>
            @if( !empty($pago) )
            <div class="col-12 mt-3">
                <p>Tienes un pago agendado:</p>
                <p class="text-danger">
                    <ul>
                        <li class="text-danger">{{App\Helpers\MedioPago::getNombre($pago->medio_pago)}}</li>
                        <li class="text-danger">{{App\Helpers\Fechas::getfechaCompleta($pago->created_at)}}</li>
                    </ul>
                </p>
            </div>
            @endif
        </div>
        <div class="col-sm-12 col-md-12 col-xl-2">
            <div class="col-12">
                <h6>Total a pagar</h6>
            </div>
            <div class="col-12 my-2">
                @if($accionPagar)
                    <button type="button" class="btn btn-success-light m-2" wire:click="formPagar">Pagar</a>
                @endif
            </div>
        </div>
        <div class="col-sm-12 col-md-12 col-xl-2">
            <div class="col-12">
                <h6>Importar Recaudación</h6>
            </div>
            <div class="col-12 my-2">
                @if($accionImportar)
                    {{-- <button type="button" class="btn btn-secondary-light" wire:click="formImportarRecaudacion">Importar</a> --}}
                    <button type="button" class="btn btn-secondary-light m-2" data-bs-toggle="modal" data-bs-target="#formImportarRecaudacionModal">Importar</button>
                @endif
                 <button type="button" class="btn btn-success-light m-2" wire:click="accionMasivaExportar">Exportar</a>
            </div>
        </div>
        <div class="col-sm-12 col-md-12 col-xl-2">
            <div class="col-12">
                <h6>Prefactura / Precobranza</h6>
            </div>
            <div class="col-12 my-2">
                @if($accionAprobar)
                    <button type="button" class="btn btn-success-light m-2" wire:click="formAprobarRechazarModal('aproba')">Aprobar</a>
                @endif
                @if($accionRechazar)
                    <button type="button" class="btn btn-danger-light m-2" wire:click="formAprobarRechazarModal('rechazar')">Rechazar</a>
                @endif
            </div>
        </div>
        
        
    </div>
    <hr class="my-5" style="border: 1px solid black;" />
    <div class="row">
        <div class="table-responsive">
            <table class="table text-nowrap table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>Póliza</th>
                        <th>Rut</th>
                        <th>Nombres</th>
                        <th>Total</th>
                        <th>A Pagar</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($datalleNominas as $datalleNomina)
                        <tr scope="row">
                            <td>{{ $datalleNomina->poliza }}</td>
                            <td>{{ $datalleNomina->rut_2 }}</td>
                            <td>{{ $datalleNomina->nombres }}</td>
                            <td>{{ number_format($datalleNomina->total, 0, ',', '.') }}</td>
                            <td>
                                @if( empty($datalleNomina->codigo_respuesta_1) ) 
                                    <input type="text" class="form-control" value="{{ $datalleNomina->total }}">
                                @else
                                    <input type="text" class="form-control" value="0">
                                @endif
                            </td>
                            <td>
                                <select name="codigoRespuesta[]" class="form-select" onchange="fn_ActualizaNomina(this.value, '{{$datalleNomina->rut_2}}', '{{$datalleNomina->poliza}}', '{{$fecha}}')">
                                    <option value="">Elegir...</option>
                                    @if(in_array(1, $listadoCodigoAcciones))
                                        <option value="1" @selected($datalleNomina->codigo_respuesta_1 == 1)>Desvinculado</option>
                                    @endif
                                    @if(in_array(2, $listadoCodigoAcciones))
                                        <option value="2" @selected($datalleNomina->codigo_respuesta_1 == 2)>Licencia Médica</option>
                                    @endif
                                    @if(in_array(3, $listadoCodigoAcciones))
                                        <option value="3" @selected($datalleNomina->codigo_respuesta_1 == 3)>Permiso sin gose de sueldo</option>
                                    @endif
                                    @if(in_array(4, $listadoCodigoAcciones))
                                        <option value="4" @selected($datalleNomina->codigo_respuesta_1 == 4)>Renuncia Voluntaria</option>
                                    @endif
                                    @if(in_array(5, $listadoCodigoAcciones))
                                        <option value="5" @selected($datalleNomina->codigo_respuesta_1 == 5)>Baja titular</option>
                                    @endif
                                    @if(in_array(6, $listadoCodigoAcciones))
                                        <option value="6" @selected($datalleNomina->codigo_respuesta_1 == 6)>Baja dependientes</option>
                                    @endif
                                </select>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="card-footer d-sm-flex d-block align-items-center justify-content-between my-5">
            <div class="m-2 mt-sm-0 mt-2">
                &nbsp;
            </div>
            <div class="m-2 mt-sm-0 mt-2">
                <a href="{{ route('cobros.nominas') }}" class="btn btn-primary-light" >Volver a Períodos</a>
            </div>
        </div>
    </div>
@push('js')
<script>   
    function fn_ActualizaNomina(respuesta, rut, poliza, periodo)
    {
        @this.actualizarNomina(respuesta, rut, poliza, periodo);
    }
    Livewire.on('modal', function(obj){
        $('#'+obj.id).modal(obj.estado);            
    });
    Livewire.on('alerta', function(msj){
        Swal.fire('Mensaje', msj.titulo, msj.icono)
    });
    function fnDeleteArrayErrores()
    {
        const elemento = document.getElementById('contenedorErrores');
        if(elemento)
        {
            elemento.innerHTML = '';
            @this.errores = [];
        }
    }
</script>
@endpush
</div>