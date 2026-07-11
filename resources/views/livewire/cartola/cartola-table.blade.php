<div>
    <div class="row mb-3 border rounded-lg">
        <div class="col-xl-2 my-2">
            <label for="banco" class="form-label">Banco</label>
            <select class="form-select" wire:model.live="banco">
                <option value="">Elegir...</option>
                @foreach($bancos as $banco)
                    <option value="{{$banco->id}}">{{ucwords($banco->abreviado)}}</option>
                @endforeach
            </select>
        </div>
        <div class="col-xl-2 my-2">
            <label for="cuenta" class="form-label">Cuenta</label>
            <input type="text" class="form-control" wire:model.live="cuenta" placeholder="Cuenta">
        </div>
    </div>

    <div class="row my-3">
        <div class="table-responsive">
            <table class="table text-nowrap table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Banco</th>
                        <th>Cta Cte</th>
                        <th>Abono/cargo</th>
                        <th>Frecuencia</th>
                        <th>Moneda</th>
                        <th>Ejecución</th>
                        <th>Formato</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cartolas as $cartola)
                        <tr scope="row">
                            <td>{{$cartola->id}}</td>
                            <td>{{ucwords($cartola->banco->abreviado)}}</td>
                            <td>{{ucwords($cartola->cta_cte)}}</td>
                            <td>{{ucwords($cartola->cargo_abono)}}</td>
                            <td>{{ucwords($cartola->frecuencia)}}</td>
                            <td>{{ucwords($cartola->moneda)}}</td>
                            <td>{{ucwords($cartola->ejecucion)}}</td>
                            <td>{{ucwords($cartola->formmato)}}</td>
                            <td>{{ucwords($cartola->estado->titulo)}}</td>
                            <td>
                                @can('cartolas.crear')
                                    <a class="btn btn-success-light m-1" href="{{ route('cartolas.show', $cartola->id)}}">Ver</a>
                                @endcan
                                @can('cartolas.editar')
                                    <a class="btn btn-secondary-light m-1" href="{{ route('cartolas.edit', $cartola->id)}}">Editar</a>
                                @endcan
                                @can('cartolas.usuarios')
                                    <a class="btn btn-primary-light m-1" href="{{ route('cartolas.edit', $cartola->id)}}">Usuarios</a>
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if($cartolas->hasPages())
                <div class="row pt-3">{{$cartolas->links()}}</div>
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