<div>
    <div class="row">
        <form wire:submit="filtrar">
            <div class="row">
                <div class="col-sm-12 col-md-6 col-xl-3 my-1">
                    <input type="text" class="form-control" placeholder="Rut" aria-label="Rut" wire:model="rut">
                </div>
                <div class="col-sm-12 col-md-6 col-xl-3 my-1">
                    <input type="text" class="form-control" placeholder="Póliza / Contrato" aria-label="State" wire:model="poliza">
                </div>
                <div class="col-sm-12 col-md-6 col-xl-4 my-1">
                    <input type="text" class="form-control" placeholder="Nombre" aria-label="Nombre" wire:model="nombres">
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
                    <th>Nombres</th>
                    <th>Póliza/Contrato</th>
                    <th>Total</th>
                    <th>Pagado</th>
                    <th>Tipo</th>
                    <th>SLA</th>
                    <th>Estado SLA</th>
                    <th>Período</th>
                    <th>Vencimiento</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach($debitos as $debito)
                    <tr scope="row">
                        <td>{{ $debito->rut }}</td>
                        <td>{{ $debito->razon_social }}</td>
                        <td>{{ $debito->contrato }}</td>
                        <td>{{ number_format($debito->total, 0, ',', '.') }}</td>
                        <td>{{ number_format($debito->abono, 0, ',', '.') }}</td>
                        <td>{{ ucwords($debito->tipo_documento) }}</td>
                        <td>{{ $debito->sla }}</td>
                        <td>{{ ucwords($debito->sla_estado) }}</td>
                        <td>{{ $debito->periodo }}</td>
                        <td>{{ $debito->vencimiento }}</td>
                        <td>{{ ucwords($debito->estado->titulo) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @if( $debitos->hasPages())
            <div class="row pt-3">{{ $debitos->links() }}</div>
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