<div>
    <div class="row mb-3 border rounded-lg">
        <div class="col-xl-2 my-2">
            <label for="parametro1" class="form-label">Parámetro 1</label>
            <input type="text" class="form-control" wire:model="parametro1" placeholder="Parámetro 1">
        </div>
        <div class="col-xl-2 my-2">
            <label for="parametro2" class="form-label">Parámetro 2</label>
            <input type="text" class="form-control" wire:model="parametro2" placeholder="Parámetro 2">
        </div>
        <div class="col-xl-2 my-2">
            <label for="parametro3" class="form-label">Parámetro 3</label>
            <input type="text" class="form-control" wire:model="parametro3" placeholder="Parámetro 3">
        </div>
        <div class="col-xl-2 my-2">
            <button type="button" class="btn btn-primary-light m-2 mt-4" wire:click="filtrar">Filtrar</button>
            <button type="button" class="btn btn-secondary-light m-2 mt-4" wire:click="borrarFiltro">Borrar Filtro</button>
        </div>        
   </div>

    <div class="row my-3">
        <div class="table-responsive">
            <table class="table text-nowrap table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Rrut</th>
                        <th>Título</th>
                        <th>Parámetro 1</th>
                        <th>Parámetro 2</th>
                        <th>Parámetro 3</th>
                        <th>Registros</th>
                        <th>Fecha</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($documentos as $documento)
                        <tr scope="row">
                            <td>{{$documento->id}}</td>
                            <td>{{ucwords($documento->rut)}}</td>
                            <td>{{ucwords($documento->titulo)}}</td>
                            <td>{{ucwords($documento->parametro1)}}</td>
                            <td>{{ucwords($documento->parametro2)}}</td>
                            <td>{{ucwords($documento->parametro3)}}</td>
                            <td>{{ucwords($documento->cantidad)}}</td>
                            <td>{{ucwords($documento->created_at)}}</td>
                            <td>
                                @can('nominas.archivos.descargar')
                                    <a class="btn btn-secondary-light m-1" href="javascript:void(0)" onclick="confirmacion('{{$documento->id}}', 'descarga', 'Desear descargar el archivo?')">Descarga</a>
                                @endcan

                                @can('nominas.archivos.reenviar')
                                    <a class="btn btn-primary-light m-1" href="javascript:void(0)" onclick="confirmacion('{{$documento->id}}', 'reenviar', 'Desear reenviar la nómina?')">Reenviar</a>
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if($documentos->hasPages())
                <div class="row pt-3">{{$documentos->links()}}</div>
            @endif
        </div>
    </div>
    @push('js')
        <script>
            Livewire.on('alerta', function(msj){
                Swal.fire('Mensaje', msj.titulo, 'info')
            });
            Livewire.on('modal', function(msj){
                $('#'+msj.id).modal(msj.estado);
            });
        </script>
    @endpush
</div>