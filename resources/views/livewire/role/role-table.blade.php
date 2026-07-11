<div>
    <div class="row mb-3 border rounded-lg">
        <div class="col-xl-2 my-2">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" class="form-control" wire:model.live="nombre" placeholder="Nombre">
        </div>
    </div>

    <div class="row my-3">
        <div class="table-responsive">
            <table class="table text-nowrap table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Nombre</th>
                        <th>Segmento</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($roles as $rol)
                        <tr scope="row">
                            <td>{{$rol->id}}</td>
                            <td>{{ucwords($rol->name)}}</td>
                            <td>{{ucwords($rol->guard_name)}}</td>
                            <td>
                                @can('usuarios.roles.permisos.ver')
                                    <a class="btn btn-success-light m-1" href="{{ route('roles.permisos.accesos', $rol->id)}}">Ver Permisos</a>
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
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