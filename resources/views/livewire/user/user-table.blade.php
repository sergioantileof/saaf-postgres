<div>
    <div class="row mb-3 border rounded-lg">
        <div class="col-xl-2 my-2">
            <label for="nombres" class="form-label">Nombres</label>
            <input type="text" class="form-control" wire:model.live="nombres" placeholder="Nombres">
        </div>
        <div class="col-xl-2 my-2">
            <label for="apellidos" class="form-label">Apellidos</label>
            <input type="text" class="form-control" wire:model.live="apellidos" placeholder="Apellidos">
        </div>        
    </div>

    <div class="row my-3">
        <div class="table-responsive">
            <table class="table text-nowrap table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Nombres</th>
                        <th>Apellidos</th>
                        <th>Email</th>
                        <th>Empresa</th>
                        <th>Tipo Persona</th>
                        <th>Cargo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr scope="row">
                            <td>{{$user->id}}</td>
                            <td>{{ucwords($user->name)}}</td>
                            <td>{{ucwords($user->lastname)}}</td>
                            <td>{{ucwords($user->email)}}</td>
                            <td>{{ucwords($user->empresa->razon_social)}}</td>
                            <td>{{ucwords($user->tipo_persona->titulo)}}</td>
                            <td>{{ucwords($user->cargo->titulo)}}</td>
                            <td>
                                @can('usuarios.ver')
                                    <a class="btn btn-success-light m-1" href="{{ route('users.show', $user->id)}}" title="Ver detalle del usuario">Ver</a>
                                @endcan

                                @can('usuarios.editar')
                                    <a class="btn btn-secondary-light m-1" href="{{ route('users.edit', $user->id)}}" title="Modificar atributos del usuario">Editar</a>
                                @endcan

                                @can('usuarios.asignar.codigos')
                                    <a class="btn btn-primary-light m-1" href="{{ route('users.codigos', $user->id)}}" title="Asignar rut y código para visualizar información">Filtro Cartera</a>
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if( $users->hasPages())
                <div class="row pt-3">{{ $users->links() }}</div>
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