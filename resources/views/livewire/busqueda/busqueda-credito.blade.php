<div>
    <div class="row">
        <form wire:submit="filtrar">
            <div class="row">
                <div class="col-sm-12 col-md-6 col-xl-2 my-1">
                    <input type="text" class="form-control" placeholder="Rut" aria-label="Rut" wire:model="rut">
                </div>
                <div class="col-sm-12 col-md-6 col-xl-2 my-1">
                    <input type="date" class="form-control" placeholder="Fecha" aria-label="State" wire:model="fecha">
                </div>
                <div class="col-sm-12 col-md-6 col-xl-2 my-1">
                    <input type="text" class="form-control" placeholder="Monto" aria-label="State" wire:model="monto">
                </div>
                <div class="col-sm-12 col-md-6 col-xl-4 my-1">
                    <input type="text" class="form-control" placeholder="Glosa" aria-label="Nombre" wire:model="nombres">
                </div>
                <div class="col-sm-12 col-md-6 col-xl-2 my-1">
                    <input type="submit" class="btn btn-primary" value=" Buscar " >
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
                    </tr>
                @endforeach
            </tbody>
        </table>
        @if( $creditos->hasPages())
            <div class="row pt-3">{{ $creditos->links() }}</div>
        @endif
    </div>
@push('js')
<script>
Livewire.on('alerta', function(msj){
    Swal.fire('Mensaje', msj.titulo, 'info')
});
</script>
@endpush
</div>
