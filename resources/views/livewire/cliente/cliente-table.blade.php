<div>
    <div class="row mb-3 border rounded-lg">
        <div class="col-xl-2 my-2">
            <label for="rut" class="form-label">Rut</label>
            <input type="text" class="form-control" wire:model="rut" placeholder="Rut">
        </div>
        <div class="col-xl-2 my-2">
            <label for="nombres" class="form-label">Nombres</label>
            <input type="text" class="form-control" wire:model="nombres" placeholder="Nombres">
        </div>
        <div class="col-xl-2 my-2">
            <label for="apellido_paterno" class="form-label">Apellido Paterno</label>
            <input type="text" class="form-control" wire:model="apellido_paterno" placeholder="Apellidos">
        </div>
        <div class="col-xl-2 my-2">
            <label for="apellido_materno" class="form-label">Apellido Materno</label>
            <input type="text" class="form-control" wire:model="apellido_materno" placeholder="Apellido Materno">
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
                        <th>Rut</th>
                        <th>Nombres</th>
                        <th>Apellido Paterno</th>
                        <th>Apellido Materno</th>
                        <th>Tipo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($clientes as $cliente)
                        <tr scope="row">
                            <td>{{$cliente->id}}</td>
                            <td>{{$cliente->rut}}-{{ucwords($cliente->dv)}}</td>
                            <td>{{ucwords($cliente->nombres)}}</td>
                            <td>{{ucwords($cliente->apellidos)}}</td>
                            <td>{{ucwords($cliente->apellido_materno)}}</td>
                            <td>{{ucwords($cliente->tipo_persona)}}</td>
                            <td>
                                @can('clientes.ver')
                                    <a class="btn btn-success-light m-1" href="{{ route('clientes.show', $cliente->id)}}">Ver</a>
                                @endcan
                                
                                @can('clientes.editar')
                                    <a class="btn btn-secondary-light m-1" href="{{ route('clientes.edit', $cliente->id)}}">Editar</a>
                                @endcan
                                
                                @can('clientes.configurar.parametros')
                                    <a class="btn btn-primary-light m-1" href="{{ route('clientes.parametros', $cliente->id)}}">Parámetros</a>
                                    <a class="btn btn-purple-light m-1" href="{{ route('clientes.parametros.codigos', $cliente->id)}}">Códigos Asociados</a>
                                @endcan

                                <br>

                                @can('clientes.ver.contactos')
                                    <a class="btn btn-primary-light m-1" href="{{ route('contactos', [$cliente->id, $cliente->empresa_id])}}">Contactos</a>
                                @endcan
                                
                                @can('clientes.ver.mediospagos')
                                    <a class="btn btn-warning-light m-1" href="{{ route('clientes.mediospagos', [$cliente->id])}}">Medios Pagos</a>
                                @endcan
                                
                                <br>

                                @can('clientes.configurar.archivo.salida')
                                    <a class="btn btn-danger-light m-1" href="{{ route('configuracion.columna.cliente.crear', [$cliente->id, 'salida'])}}">Archivo Salida</a>
                                @endcan

                                @can('clientes.configurar.archivo.respuesta')
                                    <a class="btn btn-teal-light m-1" href="{{ route('configuracion.columna.cliente.crear', [$cliente->id, 'respuesta'])}}">Archivo Respuesta</a>
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if($clientes->hasPages())
                <div class="row pt-3">{{$clientes->links()}}</div>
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