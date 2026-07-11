<div>
    <div class="row mb-3 border rounded-lg">
        <div class="col-xl-2 my-2">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" class="form-control" wire:model="nombre" placeholder="Nombre">
        </div>
        <div class="col-xl-2 my-2">
            <label for="valor" class="form-label">Email/Celular</label>
            <input type="text" class="form-control" wire:model="valor" placeholder="Email/Celular">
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
                        <th>Código</th>
                        <th>Rut</th>
                        <th>Nombre</th>
                        <th>Valor</th>
                        <th>Destino</th>
                        <th>Tipo</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($contactos as $contacto)
                        <tr scope="row">
                            <td>{{$contacto->id}}</td>
                            <td>{{ucwords($contacto->codigo)}}</td>
                            <td>{{ucwords($contacto->cliente->rut)}}</td>
                            <td>{{ucwords($contacto->nombre)}}</td>
                            <td>{{ucwords($contacto->valor)}}</td>
                            <td>{{ucwords($contacto->destino)}}</td>
                            <td>{{ucwords($contacto->tipo)}}</td>
                            <td>{{ucwords($contacto->estado->titulo)}}</td>
                            <td>
                                @can('clientes.lateral.contactos.ver')
                                    <a class="btn btn-success-light m-1" href="{{ route('contactos.show', $contacto->id)}}">Ver</a>
                                @endcan
                                
                                @can('clientes.lateral.contactos.editar')
                                    <a class="btn btn-secondary-light m-1" href="{{ route('contactos.edit', $contacto->id)}}">Editar</a>
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if($contactos->hasPages())
                <div class="row pt-3">{{$contactos->links()}}</div>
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