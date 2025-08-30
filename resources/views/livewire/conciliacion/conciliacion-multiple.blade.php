<div>
    <!-- Start:: row-4 -->
    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-12 col-md-10 col-lg-10 border">
                            <div class="row mb-2">
                                <p class="pl-2 pt-3 pb-2 fs-6">Crédito seleccionado:</p>
                                <div class="table-responsive">
                                    <table id="tableConciliaciones1" class="table text-nowrap table-bordered" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>Id</th>
                                                <th>Rut</th>
                                                <th>Fecha</th>
                                                <th>Monto</th>
                                                <th>Glosa</th>
                                                <th>Cuenta</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr scope="row">
                                                <td>{{ $credito->id }}</td>
                                                <td>{{ $credito->rut }}</td>
                                                <td>{{ $credito->fecha }}</td>
                                                <td>{{ number_format($credito->monto, 0, ',', '.') }}</td>
                                                <td>{{ $credito->descripcion_movimiento }}</td>
                                                <td>{{ $credito->cta_cte }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="row mb-2">
                                @if( !empty($debitosBusqueda) )
                                <p class="pl-2 pt-3 pb-2 fs-6">Resultado de búsqueda:</p>
                                    <div class="table-responsive">
                                        <table id="tableConciliaciones1" class="table text-nowrap table-bordered" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>Rut</th>
                                                    <th>Nombre</th>
                                                    <th>Contrato</th>
                                                    <th>Período</th>
                                                    <th>Monto</th>
                                                    <th>Monto Pagado</th>
                                                    <th>Acción</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($debitosBusqueda as $debitoBusqueda)
                                                    <tr scope="row">
                                                        <td>{{ $debitoBusqueda->rut }}</td>
                                                        <td>{{ $debitoBusqueda->razon_social }}</td>
                                                        <td>{{ $debitoBusqueda->poliza }}</td>
                                                        <td>{{ $debitoBusqueda->periodo }}</td>
                                                        <td>{{ number_format($debitoBusqueda->total, 0, ',', '.') }}</td>
                                                        <td><input type="text" name="montoPagar[]" id="{{$debitoBusqueda->id}}" value="{{$debitoBusqueda->total}}" onkeyup="asignarMonto(this.id, this.value)"></td>
                                                        <td><button type="button" class="btn btn-secondary" wire:click="agregarDebito({{$debitoBusqueda->id}})">Agregar</button></td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif

                                <br />

                                <form wire:submit="generarConciliacion" >
                                    @if( !empty(Session::get('debitos')) )
                                        <p class="pl-2 pt-3 pb-2 fs-6">Débitos seleccionados para conciliar:</p>
                                        <div class="table-responsive">
                                            <table id="tableConciliaciones1" class="table text-nowrap table-bordered" style="width:100%">
                                                <thead>
                                                    <tr>
                                                        <th>&nbsp;</th>
                                                        <th>Id</th>
                                                        <th>Rut</th>
                                                        <th>Nombre</th>
                                                        <th>Contrato</th>
                                                        <th>Período</th>
                                                        <th>Monto</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php
                                                    $total = 0;   
                                                    @endphp
                                                    @foreach(Session::get('debitos') as $debito)
                                                    @php
                                                    $total += $debito['debito_total'];
                                                    @endphp
                                                        <tr scope="row">
                                                            <td><input type="checkbox" value="{{ $debito['debito_id'] }}" wire:model="debitoId"></td>
                                                            <td>{{ $debito['debito_id'] }}</td>
                                                            <td>{{ $debito['debito_rut'] }}</td>
                                                            <td>{{ $debito['debito_nombre'] }}</td>
                                                            <td>{{ $debito['debito_contrato'] }}</td>
                                                            <td>{{ $debito['debito_periodo'] }}</td>
                                                            <td>{{ $debito['debito_total'] }}</td>
                                                        </tr>
                                                    @endforeach
                                                        <tr>
                                                            <td colspan="6" class="text-end">Total:</td>
                                                            <td>{{$total}}</td>
                                                        </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="row mt-2 justify-content-between">
                                            <div class="col-sm-12 col-md-6 col-lg-3 p-2 justify-start">
                                                <button type="button" class="btn btn-success" wire:click="eliminarDebitos">Borrar Débitos</button>
                                            </div>
                                            <div class="col-sm-12 col-md-6 col-lg-3 p-2 justify-end">
                                                <button type="submit" class="btn btn-primary">Conciliar</button>
                                            </div>
                                        </div>
                                    @else
                                        <p class="pl-2 pt-3 pb-2 fs-6">No existen débitos asignados para la conciliación</p>
                                    @endif
                                </form>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-2 col-lg-2 border">
                            <div class="row py-4">
                                <div class="row">
                                    <div class="col-sm-12 col-md-6 col-lg-4 pb-1">
                                        Crédito:
                                    </div>
                                    <div class="col-sm-12 col-md-6 col-lg-6 pb-1">
                                        {{number_format($creditoTotal, 0, ',', '.')}}
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-12 col-md-6 col-lg-4 pb-1">
                                        Débitos:
                                    </div>
                                    <div class="col-sm-12 col-md-6 col-lg-6 pb-1">
                                        {{number_format($debitoTotal, 0, ',', '.')}}
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-12 col-md-6 col-lg-4 pb-1">
                                        Saldo:
                                    </div>
                                    <div class="col-sm-12 col-md-6 col-lg-6 pb-1">
                                        {{number_format($creditoSaldo, 0, ',', '.')}}
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-2">
                                <form wire:submit="buscarDebitos">
                                    <div class="row">
                                        <div class="col-sm-12 col-md-12 col-lg-12 pb-1">
                                            <input wire:model="rutBuscar" type="text" class="form-control" name="rutBuscar" placeholder="Rut">
                                        </div>
                                        <div class="col-sm-12 col-md-12 col-lg-12 pb-1">
                                            <input wire:model="razonSocialBuscar" type="text" class="form-control" name="razonSocialBuscar" placeholder="Razón social / Nombres Apellidos">
                                        </div>
                                        <div class="col-sm-12 col-md-12 col-lg-12 pb-1">
                                            <input wire:model="polizaBuscar" type="text" class="form-control" name="polizaBuscar" placeholder="Id Tercero / Contrato">
                                        </div>
                                        <div class="col-sm-12 col-md-12 col-lg-12 pb-1">
                                            <input wire:model="folioDocumentoBuscar" type="text" class="form-control" name="folioDocumentoBuscar" placeholder="Folio Documento">
                                        </div>
                                        <div class="col-sm-12 col-md-12 col-lg-12 pb-1">
                                            <input wire:model="montoBuscar" type="text" class="form-control" name="montoBuscar" placeholder="Monto">
                                        </div>
                                        <div class="col-sm-12 col-md-12 col-lg-12 pl-3 pt-3 pr-3">
                                            <input type="submit" value="Buscar Débitos" class="btn btn-primary w-100">
                                        </div>
                                        <div class="col-sm-12 col-md-12 col-lg-12 pl-3 pt-3 pr-3">
                                            <a href="{{ route('conciliacion') }}" class="btn btn-secondary w-100">Buscar Otro Crédito</a>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End:: row-4 -->

@push('js')
<script>
Livewire.on('alerta', function(msg){
    Swal.fire('Mensaje', msg.titulo, 'info')
});

function asignarMonto(id, monto)
{
    @this.modificaMonto(id, monto);
}
</script>
@endpush
</div>