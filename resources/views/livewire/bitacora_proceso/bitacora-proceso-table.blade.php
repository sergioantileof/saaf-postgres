<div>
    <div class="row mb-3 border rounded-lg">
        <div class="col-xl-2 my-2">
            <label for="categoria" class="form-label">Categoría</label>
            <input type="text" class="form-control" wire:model.live="categoria" placeholder="Categoría">
        </div>
        <div class="col-xl-2 my-2">
            <label for="glosa" class="form-label">Glosa</label>
            <input type="text" class="form-control" wire:model.live="glosa" placeholder="Glosa">
        </div>
    </div>

    <div class="row my-3">
        <div class="table-responsive">
            <table class="table text-nowrap table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Categoría</th>
                        <th>Glosa</th>
                        <th>Parámetro</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bitacoraProcesos as $bitacoraProceso)
                        <tr scope="row">
                            <td>{{$bitacoraProceso->id}}</td>
                            <td>{{ucwords($bitacoraProceso->categoria)}}</td>
                            <td>{{ucwords($bitacoraProceso->glosa)}}</td>
                            <td>{{ucwords($bitacoraProceso->parametro3)}}</td>
                            <td>{{ucwords($bitacoraProceso->created_at)}}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if($bitacoraProcesos->hasPages())
                <div class="row pt-3">{{$bitacoraProcesos->links()}}</div>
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