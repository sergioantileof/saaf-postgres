<div>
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
                                <h6>Total a pagar: <strong class="text-success">$ {{number_format($totalPagar, 0, ',', '.')}}</strong></h6>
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
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary" wire:click="ejecutarPago" wire:loading.attr="disabled" wire:target="ejecutarPago" >Realizar Pago</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- FIN MODAL -->

    <div class="row border rounded p-2">
        <div class="col-sm-12 col-md-6 col-xl-4">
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
        <div class="col-sm-12 col-md-6 col-xl-4">
            <div class="col-12">
                <h5>{{ucwords($razonSocial)}}</h5>
            </div>
            <div class="col-12">
                Rut: <span class="badge bg-primary-transparent">{{$rut}}</span>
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
        <div class="col-sm-12 col-md-12 col-xl-4">
            <div class="col-12">
                <h6>Total a pagar</h6>
            </div>
            <div class="col-12 my-1">
                <strong>$ {{number_format($totalPagar, 0, ',', '.')}}</strong>
            </div>
            <div class="col-12">
                <button type="button" class="btn btn-success" wire:click="formPagar">Pagar</a>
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
                                    <option value="1" @if($datalleNomina->codigo_respuesta_1 == 1) selected @endif>Desvinculado</option>
                                    <option value="2" @if($datalleNomina->codigo_respuesta_1 == 2) selected @endif>Licencia Médica</option>
                                    <option value="3" @if($datalleNomina->codigo_respuesta_1 == 3) selected @endif>Permiso sin gose de sueldo</option>
                                    <option value="4" @if($datalleNomina->codigo_respuesta_1 == 4) selected @endif>Renuncia Voluntaria</option>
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
function fn_ActualizaNomina(respuesta, rut, poliza, periodo){
    @this.actualizarNomina(respuesta, rut, poliza, periodo);
}
Livewire.on('abrir-modal', function(){
    $('#formRecaudacionModal').modal('show');            
});
Livewire.on('cerrar-modal', function(){
    $('#formRecaudacionModal').modal('hide');            
});
Livewire.on('alerta', function(msj){
    Swal.fire('Mensaje', msj.titulo, 'info')
});
</script>
@endpush
</div>
