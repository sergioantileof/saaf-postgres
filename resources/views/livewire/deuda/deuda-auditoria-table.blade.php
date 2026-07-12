<div>
    <div class="row mb-3 border rounded-lg">
        <div class="col-xl-2 my-2">
            <label for="categoria" class="form-label">Categoría</label>
            <select class="form-select" wire:model="categoria">
                <option value="">Elegir...</option>
                @foreach($categorias as $categoria)
                    <option value="{{$categoria->categoria}}">{{ucwords($categoria->categoria)}}</option>
                @endforeach
            </select>
        </div>
        <div class="col-xl-2 my-2">
            <label for="rut" class="form-label">Clasificación</label>
            <select class="form-select" wire:model="clasificacion">
                <option value="">Elegir...</option>
                @foreach($clasificaciones as $clasificacion)
                    <option value="{{$clasificacion->clasificacion}}">{{ucwords($clasificacion->clasificacion)}}</option>
                @endforeach
            </select>
        </div>
        <div class="col-xl-2 my-2">
            <label for="nombres" class="form-label">Nombres</label>
            <input type="text" class="form-control" wire:model="nombres" placeholder="Nombres">
        </div>
        <div class="col-xl-1 my-2">
            <label for="rut" class="form-label">Rut</label>
            <input type="text" class="form-control" wire:model="rut" placeholder="Rut">
        </div>
        <div class="col-xl-1 my-2">
            <label for="poliza" class="form-label">Póliza</label>
            <input type="text" class="form-control" wire:model="poliza" placeholder="Póliza">
        </div>        
        <div class="col-xl-2 my-2">
            <button type="button" class="btn btn-primary-light m-2 mt-4" wire:click="filtrar" wire:target="filtrar" wire:loading.class="opacity-50" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="filtrar">Filtrar</span>
                <span wire:loading wire:target="filtrar">Filtrando</span>            
            </button>
            <button type="button" class="btn btn-secondary-light m-2 mt-4" wire:click="borrarFiltro" wire:target="borrarFiltro" wire:loading.class="opacity-50" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="borrarFiltro">Borrar Filtro</span>
                <span wire:loading wire:target="borrarFiltro">Borrando</span>
            </button>
            <button type="button" class="btn btn-warning-light m-2 mt-4" wire:click="exportarSelected" wire:target="exportarSelected" wire:loading.class="opacity-50" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="exportarSelected">Exportar</span>
                <span wire:loading wire:target="exportarSelected">Exportando</span>
            </button>
        </div>        
   </div>

    <div class="row my-3">
        <div class="table-responsive">
            <table class="table text-nowrap table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Categoría</th>
                        <th>Clasificación</th>
                        <th>Rut</th>
                        <th>Nombres</th>
                        <th>Póliza</th>
                        <th>Período</th>
                        <th>$ Anterior</th>
                        <th>$ Actual</th>
                        <th>%</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($deudasAuditorias as $deudaAuditoria)
                        <tr scope="row">
                            <td>{{$deudaAuditoria->id}}</td>
                            <td>{{ucwords($deudaAuditoria->categoria)}}</td>
                            <td>{{ucwords($deudaAuditoria->clasificacion)}}</td>
                            <td>{{ucwords($deudaAuditoria->rut)}}</td>
                            <td>{{ucwords($deudaAuditoria->nombres)}}</td>
                            <td>{{ucwords($deudaAuditoria->poliza)}}</td>
                            <td>{{ucwords($deudaAuditoria->periodo)}}</td>
                            <td>{{number_format($deudaAuditoria->total_anterior, 0, ',', '.')}}</td>
                            <td>{{number_format($deudaAuditoria->total_actual, 0, ',', '.')}}</td>
                            <td>{{($deudaAuditoria->porcentaje*100)}}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if($deudasAuditorias->hasPages())
                <div class="row pt-3">{{$deudasAuditorias->links()}}</div>
            @endif
        </div>
    </div>

    @push('js')
        <script>
            Livewire.on('alerta', function(msj){
                Swal.fire('Mensaje', msj.titulo, msj.icono)
            });
            Livewire.on('modal', function(msj){
                $('#'+msj.id).modal(msj.estado);
            });
        </script>
    @endpush
</div>