<div>
    <div class="row mb-3 border rounded-lg">
        <div class="col-xl-2 my-2">
            <label for="razon_social" class="form-label">Razón Social</label>
            <input type="text" class="form-control" wire:model.live="razon_social" placeholder="Razón Social">
        </div>
        <div class="col-xl-2 my-2">
            <label for="rut" class="form-label">Rut</label>
            <input type="text" class="form-control" wire:model.live="rut" placeholder="Rut">
        </div>
    </div>

    <div class="row my-3">
        <div class="table-responsive">
            <table class="table text-nowrap table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Razón Social</th>
                        <th>Rut</th>
                        <th>Dv</th>
                        <th>Persona</th>
                        <th>Email</th>
                        <th>Teléfono</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($empresas as $empresa)
                        <tr scope="row">
                            <td>{{$empresa->id}}</td>
                            <td>{{ucwords($empresa->razon_social)}}</td>
                            <td>{{ucwords($empresa->rut)}}</td>
                            <td>{{ucwords($empresa->dv)}}</td>
                            <td>{{ucwords($empresa->persona)}}</td>
                            <td>{{ucwords($empresa->email)}}</td>
                            <td>{{ucwords($empresa->telefono)}}</td>
                            <td>
                                @can('empresas.ver')
                                <a class="btn btn-success-light m-1" href="{{ route('empresas.show', $empresa->id)}}">Ver</a>
                                @endcan
                                @can('empresas.editar')
                                <a class="btn btn-secondary-light m-1" href="{{ route('empresas.edit', $empresa->id)}}">Editar</a>
                                @endcan
                                @can('empresas.ver.nominas')
                                <a class="btn btn-primary-light m-1" href="{{ route('cobros', $empresa->id)}}">Cobros</a>
                                @endcan
                                @can('empresas.ver.clientes')
                                <a class="btn btn-warning-light m-1" href="{{ route('clientes', $empresa->id)}}">Clientes</a>
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if( $empresas->hasPages())
                <div class="row pt-3">{{ $empresas->links() }}</div>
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