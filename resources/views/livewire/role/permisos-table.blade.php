<div>
    <div class="row mb-3 border rounded-lg">
        <div class="col-xl-2 my-2">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" class="form-control" wire:model.live="nombre" placeholder="Nombre">
        </div>
        <div class="col-xl-2 my-2">
            <label for="modulo" class="form-label">Módulo</label>
            <input type="text" class="form-control" wire:model.live="modulo" placeholder="Módulo">
        </div>
        <div class="col-xl-2 my-2">
            <label for="descripcion" class="form-label">Descripción</label>
            <input type="text" class="form-control" wire:model.live="descripcion" placeholder="Descripción">
        </div>
        <div class="col-xl-2 my-2">
            <label for="rol_id" class="form-label">Roles</label>
            <select class="form-select" wire:model="rol_id">
                <option value="">Elegir...</option>
                @foreach($roles as $rol)
                    <option value="{{$rol->id}}">{{ucwords($rol->name)}}</option>
                @endforeach
            </select>
        </div>
        <div class="col-xl-2 my-2">
            <button type="button" class="btn btn-success-light mt-4 ml-1" wire:click="asignarRol">Asignar Permisos</button>
        </div>                
    </div>

    <div class="row my-3">
        <div class="table-responsive">
            <table class="table text-nowrap table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>&nbsp;</th>
                        <th>Id</th>
                        <th>Nombre</th>
                        <th>Módulo</th>
                        <th>Descripción</th>
                        <th>Segmento</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($permisos as $permiso)
                        <tr scope="row">
                            <td><input type="checkbox" wire:model="selectedIds" value="{{$permiso->id}}"></td>
                            <td>{{$permiso->id}}</td>
                            <td>{{$permiso->name}}</td>
                            <td>{{ucwords($permiso->modulo)}}</td>
                            <td>{{ucwords($permiso->descripcion)}}</td>
                            <td>{{ucwords($permiso->guard_name)}}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if( $permisos->hasPages())
                <div class="row pt-3">{{ $permisos->links() }}</div>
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