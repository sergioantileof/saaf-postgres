<div>
    <div class="row mb-3 border rounded-lg">
        <form wire:submit="filtrar">
            <div class="row">
                <div class="col-sm-12 col-md-6 col-xl-2 my-1">
                    <label for="rut" class="form-label">Rut</label>
                    <input type="text" class="form-control" placeholder="Rut" wire:model="rut">
                </div>
                <div class="col-sm-12 col-md-6 col-xl-2 my-1">
                    <label for="poliza" class="form-label">Póliza / Contrato</label>
                    <input type="text" class="form-control" placeholder="Póliza / Contrato" wire:model="poliza">
                </div>
                <div class="col-sm-12 col-md-6 col-xl-2 my-1">
                    <label for="nombres" class="form-label">Nombre / Razón Social</label>
                    <input type="text" class="form-control" placeholder="Nombre / Razón Social" wire:model="nombres">
                </div>
                <div class="col-sm-12 col-md-6 col-xl-2 my-1">
                    <label for="folio_documento" class="form-label">Folio Documento</label>
                    <input type="text" class="form-control" placeholder="Folio Documento" wire:model="folio_documento">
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
                    <th>Nombres</th>
                    <th>Póliza/Contrato<br>Folio Documento</th>
                    <th>Total</th>
                    <th>Pagado</th>
                    <th>Tipo</th>
                    <th>Período<br>Vencimiento</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach($debitos as $debito)
                    <tr scope="row">
                        <td>{{$debito->rut}}</td>
                        <td>{{ucwords($debito->razon_social)}}</td>
                        <td>
                            {{$debito->contrato}}
                            <br>
                            {{$debito->folio_documento}}
                        </td>
                        <td>{{number_format($debito->total, 0, ',', '.')}}</td>
                        <td>{{number_format($debito->abono, 0, ',', '.')}}</td>
                        <td>
                            {{ucwords($debito->nomina->titulo)}}
                            <br>
                            {{ucwords($debito->subnomina->archivo)}}
                        </td>
                        <td>
                            {{$debito->periodo}}
                            <br>
                            {{$debito->vencimiento}}
                        </td>
                        <td>{{ucwords($debito->estadoTable->titulo)}}</td>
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