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
                        <th>Fecha Apertura</th>
                        <th>Fecha Cierre</th>
                        <th>Total</th>
                        <th>Debitos</th>
                        <th>Créditos</th>
                        <th>Diferencia</th>
                        <th>Cantidad</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cajas as $caja)
                        <tr scope="row">
                            <td>{{$caja->id}}</td>
                            <td>{{ucwords($caja->fecha_apertura)}}</td>
                            <td>{{ucwords($caja->fecha_cierre)}}</td>
                            <td>{{number_format($caja->total_caja, 0, ',', '.')}}</td>
                            <td>{{number_format($caja->total_debito, 0, ',', '.')}}</td>
                            <td>{{number_format($caja->total_credito, 0, ',', '.')}}</td>
                            <td>{{number_format($caja->total_diferencia, 0, ',', '.')}}</td>
                            <td>{{number_format($caja->cantidad_commprobante, 0, ',', '.')}}</td>
                            <td>{{ucwords($caja->estado->titulo)}}</td>
                            <td>
                                <a class="btn btn-secondary-light m-1" href="{{ route('pdf.reporte.caja', $caja->id) }}">PDF</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if($cajas->hasPages())
                <div class="row pt-3">{{$cajas->links()}}</div>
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