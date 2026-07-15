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