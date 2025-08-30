<div>
<style>
.contenedor::-webkit-scrollbar {
    width: 8px;     /* Tamaño del scroll en vertical */
    height: 8px;    /* Tamaño del scroll en horizontal */
}
.contenedor::-webkit-scrollbar-thumb {
    background-color: rgb(159, 163, 159);
}
</style>
    <!-- Start:: row-4 -->
    <div class="row">
        <div class="col-xl-12">
            <!--<form>-->
                <div class="card custom-card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <div class="row my-3">
                                <div class="col-sm-12 col-md-12 col-xl-4">
                                    <label for="fechaFiltro" class="form-label">Fecha</label>
                                    <input type="date" class="form-control" wire:model.live="fechaFiltro" wire:loading.class="opacity-50" wire:loading.attr="disabled">
                                </div>
                            </div>
                            <table id="tabla-paginada1" class="table text-nowrap table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Banco</th>
                                        <th>Cuenta</th>
                                        <th>Cantidad</th>
                                        <th>Monto</th>
                                        <th>Detalle</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($creditos as $i => $credito)
                                    @php
                                    $class = ($credito->total < 0) ? "text-danger": "text-success";    
                                    @endphp
                                        <tr scope="row">
                                            <td>{{ ucwords($credito->banco->abreviado) }}</td>
                                            <td>{{ $credito->cta_cte }}</td>
                                            <td>{{ $credito->cantidad }}</td>
                                            <td>
                                                <span class="{{$class}}">{{ number_format($credito->total, 0, ',', '.') }}</span>
                                            </td>
                                            <td>
                                                @if($credito->cantidad > 0)
                                                    <button wire:click="verDetalleCreditos('{{ $fechaFiltro }}', '{{ $credito->cta_cte }}')" wire:key="{{$i}}" type="button" class="btn btn-secondary mb-1">Ver</button>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <!--</form>-->
        </div>
    </div>
    <!-- End:: row-4 -->
    <div wire:ignore.self class="modal fade" id="detalleCreditosModal" tabindex="-1" aria-labelledby="detalleCreditosModalLabel" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="detalleCreditosModalLabel">
                        <p>Detalle de créditos:</p>
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>
                        Fecha: <span class="text-success">{{$fecha}}</span> | Cta Cte: <span class="text-success">{{$cta_cte}}</span>
                    </p>
                    <!-- siempre se muestra -->
                    <div class="row text-left text-bold text-success pt-2 m-1 border">
                        <h6>Créditos<h6>
                        <div class="row mx-1">
                            <div style="height: 450px;" class="contenedor overflow-scroll">
                                <table class="table table-bordered text-nowrap" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>Rut</th>
                                            <th>Cta. Cte.</th>
                                            <th>Fecha</th>
                                            <th>Monto</th>
                                            <th>Glosa</th>
                                            <th>Estado</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($creditosElegidos as $i => $creditosElegido)
                                        @php
                                        
                                        $class = ($creditosElegido->titulo == 'ingresado') ? "text-success" : "";
                                        @endphp
                                            <tr class="{{$class}}">
                                                <td>{{ $creditosElegido->rut }}</td>
                                                <td>{{ $creditosElegido->cta_cte }}</td>
                                                <td>{{ $creditosElegido->fecha }}</td>
                                                <td>{{ $creditosElegido->monto }}</td>
                                                <td>{{ $creditosElegido->descripcion_movimiento }}</td>
                                                <td>{{ ucwords($creditosElegido->titulo) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@push('js')
<script>
Livewire.on('abrirModalDetalle', function(mjg){
        $('#detalleCreditosModal').modal('show');
});

Livewire.on('cerrarModalDetalle', function(mjg){
        $('#detalleCreditosModal').modal('hide');
});

Livewire.on('alerta', function(msg){

    Swal.fire('Mensaje', msg.titulo, 'info')
    
});
</script>
@endpush
</div>