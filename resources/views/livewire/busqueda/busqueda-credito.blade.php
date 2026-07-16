<div>
    <div class="row mb-3 border rounded-lg">
        <form wire:submit="filtrar">
            <div class="row">
                <div class="col-sm-12 col-md-6 col-xl-2 my-1">
                    <label for="rut" class="form-label">Rut</label>
                    <input type="text" class="form-control" placeholder="Rut" wire:model="rut">
                </div>
                <div class="col-sm-12 col-md-6 col-xl-2 my-1">
                    <label for="fecha" class="form-label">Fecha</label>
                    <input type="date" class="form-control" placeholder="Fecha" wire:model="fecha">
                </div>
                <div class="col-sm-12 col-md-6 col-xl-2 my-1">
                    <label for="monto" class="form-label">Monto</label>
                    <input type="text" class="form-control" placeholder="Monto" wire:model="monto">
                </div>
                <div class="col-sm-12 col-md-6 col-xl-3 my-1">
                    <label for="glosa" class="form-label">Glosa</label>
                    <input type="text" class="form-control" placeholder="Glosa" wire:model="glosa">
                </div>
                <div class="col-sm-12 col-md-6 col-xl-2 my-1">
                    <button type="submit" class="btn btn-primary-light m-2 mt-4" wire:target="filtrar" wire:loading.class="opacity-50" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="filtrar">Buscar</span>
                        <span wire:loading wire:target="filtrar">Buscando</span>
                    </button>
                    <button type="button" class="btn btn-secondary-light m-2 mt-4" wire:click="borrarFiltro" wire:target="borrarFiltro" wire:loading.class="opacity-50" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="borrarFiltro">Borrar Filtro</span>
                        <span wire:loading wire:target="borrarFiltro">Borrando</span>                  
                    </button>
                </div>
            </div>
        </form>
    </div> 
    <div class="row my-3">
        <table id="tableConciliaciones1" class="table text-nowrap table-bordered" style="width:100%">
            <thead>
                <tr>
                    <th>Rut</th>
                    <th>Fecha</th>
                    <th>Glosa</th>
                    <th>Cta. Cte.</th>
                    <th>Total</th>
                    <th>Clasificación</th>
                    <th>SLA</th>
                    <th>Estado SLA</th>
                    <th>Estado</th>
                    <th>Usuario</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($creditos as $credito)
                    <tr scope="row">
                        <td>{{ $credito->rut }}</td>
                        <td>{{ $credito->fecha }}</td>
                        <td>{{ $credito->descripcion_movimiento }}</td>
                        <td>{{ $credito->cta_cte }}</td>
                        <td>{{ number_format($credito->monto, 0, ',', '.') }}</td>
                        <td>{{ ucwords($credito->clasificacion) }}</td>
                        <td>{{ $credito->sla }}</td>
                        <td>{{ ucwords($credito->sla_estado) }}</td>
                        <td>{{ ucwords($credito->estado->titulo) }}</td>
                        <td>{{ ucwords($credito->user->name) }} {{ ucwords($credito->user->lastname) }}</td>
                        <td>
                            @if(!empty($credito->comprobanteDetalle))
                                <button type="button" class="btn btn-success-light m-2 mt-4" wire:click="verDetalleComprobante({{$credito->comprobanteDetalle->encabezado_id}})" wire:target="verDetalleComprobante" wire:loading.class="opacity-50" wire:loading.attr="disabled">
                                    <span wire:loading.remove wire:target="verDetalleComprobante">Ver</span>
                                    <span wire:loading wire:target="verDetalleComprobante">Ver...</span>
                                </button>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @if( $creditos->hasPages())
            <div class="row pt-3">{{ $creditos->links() }}</div>
        @endif
    </div>

    <div class="modal fade" id="formModalDetalle" tabindex="-1" aria-labelledby="formModalDetalleLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="formModalDetalleLabel">Detalle de Comprobante</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @if( !empty($comprobanteEncabezado) )
                        <h6>
                            Revisa el detalle del comprobante
                        </h6>
                        <div class="row">
                            <div class="col-3 my-1 py-2 border">
                                <strong>Rut:</strong>
                                <br>
                                {{$comprobanteEncabezado->rut_pagador}}
                            </div>
                            <div class="col-9 my-1 py-2 border">
                                <strong>Pagador:</strong>
                                <br>
                                {{$comprobanteEncabezado->nombre_pagador}}
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-2 my-1 py-2 border">
                                <strong>Código:</strong>
                                <br>
                                {{$comprobanteEncabezado->id}}
                            </div>
                            <div class="col-2 my-1 py-2 border">
                                <strong>Fecha:</strong>
                                <br>
                                {{$comprobanteEncabezado->fecha}}
                            </div>
                            <div class="col-4 my-1 py-2 border">
                                <strong>Medio Pago:</strong>
                                <br>
                                {{ ucwords($comprobanteEncabezado->medio_pago) }}
                            </div>
                            <div class="col-3 my-1 py-2 border">
                                <strong>Usuario:</strong>
                                <br>
                                {{ ucwords($comprobanteEncabezado->user->name) }} {{ ucwords($comprobanteEncabezado->user->lastname) }}
                            </div>                            
                        </div>
                        <div class="row my-2">
                            <div class="col-12 mb-3">
                                <table class="table text-nowrap table-bordered" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>Fecha</th>
                                            <th>Débito</th>
                                            <th>Crédito</th>
                                            <th>Diferencia</th>
                                            <th>Documento</th>
                                            <th>Tipo Documento</th>
                                            <th>Glosa</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $totalesDebitos = 0;
                                            $totalesCreditos = 0;
                                            $totalesDiferencias = 0;
                                        @endphp
                                        @foreach($comprobanteDetalles as $comprobanteDetalle)
                                            <tr scope="row">
                                                <td>{{$comprobanteDetalle->fecha}}</td>
                                                <td>
                                                    @php
                                                        $total_debito = $comprobanteDetalle->total_debito;
                                                        $totalesDebitos += $total_debito;
                                                    @endphp
                                                    {{number_format($total_debito, 0, ',', '.')}}
                                                </td>
                                                <td>
                                                    @php
                                                        $total_credito = $comprobanteDetalle->total_credito;
                                                        $totalesCreditos += $total_debito;
                                                    @endphp
                                                    {{number_format($total_credito, 0, ',', '.')}}
                                                </td>
                                                <td>
                                                    @php
                                                        $total_diferencia = $comprobanteDetalle->total_diferencia;
                                                        $totalesDiferencias += $total_diferencia;
                                                    @endphp
                                                    {{number_format($total_diferencia, 0, ',', '.')}}
                                                </td>
                                                <td>{{ucwords($comprobanteDetalle->documento)}}</td>
                                                <td>{{ucwords($comprobanteDetalle->tipo_documento)}}</td>
                                                <td>
                                                    @if($comprobanteDetalle->total_credito > 0)
                                                        {{$comprobanteDetalle->credito->descripcion_movimiento}}
                                                    @elseif($comprobanteDetalle->total_debito > 0)
                                                        {{$comprobanteDetalle->debito->razon_social}}
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                        <tr scope="row">
                                            <td><strong>Totales:</strong></td>
                                            <td><strong>{{number_format($totalesDebitos, 0, ',', '.')}}</strong></td>
                                            <td><strong>{{number_format($totalesCreditos, 0, ',', '.')}}</strong></td>
                                            <td><strong>{{number_format($totalesDiferencias, 0, ',', '.')}}</strong></td>
                                            <td colspan="3">&nbsp;</td>
                                        </tr>                                    
                                </table>
                            </div>                    
                            <div class="modal-footer d-flex justify-content-between">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>    
@push('js')
<script>
Livewire.on('alerta', function(msj){
    Swal.fire('Mensaje', msj.titulo, 'info')
});
Livewire.on('modal', function(obj){
        $('#'+obj.id).modal(obj.estado);
});
</script>
@endpush
</div>