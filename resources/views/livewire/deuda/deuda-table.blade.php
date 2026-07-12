<div>
    <div class="row mb-3 border rounded-lg">
        <div class="col-xl-2 my-2">
            <label for="razon_social" class="form-label">Razón Social</label>
            <input type="text" class="form-control" wire:model="razon_social" placeholder="Razón Social">
        </div>
        <div class="col-xl-2 my-2">
            <label for="nombres" class="form-label">Nombres</label>
            <input type="text" class="form-control" wire:model="nombres" placeholder="Nombres">
        </div>
        <div class="col-xl-1 my-2">
            <label for="rut" class="form-label">Rut Contratante</label>
            <input type="text" class="form-control" wire:model="rut" placeholder="Rut Contratante">
        </div>
        <div class="col-xl-1 my-2">
            <label for="rut_2" class="form-label">Rut Asegurado</label>
            <input type="text" class="form-control" wire:model="rut_2" placeholder="Rut Asegurado">
        </div>        
        <div class="col-xl-1 my-2">
            <label for="poliza" class="form-label">Póliza</label>
            <input type="text" class="form-control" wire:model="poliza" placeholder="Póliza">
        </div>
        <div class="col-xl-1 my-2">
            <label for="periodo" class="form-label">Periodo</label>
            <select class="form-select" wire:model="periodo">
                <option value="">Elegir...</option>
                @foreach($subnominas as $subnomina)
                    <option value="{{$subnomina->periodo}}">{{ucwords($subnomina->periodo)}}</option>
                @endforeach
            </select>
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
                        @foreach($matrizTitulos as $titulo)
                            <th>{{ucwords($titulo)}}</th>
                        @endforeach
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($deudas as $deuda)
                        <tr scope="row">
                            <td>{{$deuda->id}}</td>
                            @foreach($matrizColumnas as $columna)
                                <td>{{ucwords($deuda->$columna)}}</td>
                            @endforeach
                            <td>{{ucwords($deuda->estadoTitulo->titulo)}}</td>
                            <td>
                                @can('nominas.deuda.ver.detalle')
                                    <a href="{{ route('deudas.show', $deuda->id)}}" class="btn btn-success-light m-1">Ver</a>
                                @endcan
                                
                                @can('nominas.deuda.editar.detalle')
                                    <a href="{{ route('deudas.edit', $deuda->id)}}" class="btn btn-warning-light m-1">Editar</a>
                                @endcan

                                @can('nominas.deuda.ver.detalle.bitacora')
                                    <a href="{{route('bitacoras.show', $deuda->id)}}" class="btn btn-secondary-light m-1">Bitácora</a>
                                @endcan
                                
                                @can('nominas.deuda.ver.imagenes')
                                    <a href="{{route('deudas.imagenes', $deuda->id)}}" class="btn btn-primary-light m-1">Imágenes</a>
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if($deudas->hasPages())
                <div class="row pt-3">{{$deudas->links()}}</div>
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