<div>
    <div class="row my-3">
        <div class="table-responsive">
            <table class="table text-nowrap table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>Id</th>
                        @foreach($matrizTitulos as $titulo)
                            <th>{{ucwords($titulo)}}</th>
                        @endforeach
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($deudas as $deuda)
                        <tr scope="row">
                            <td>{{$deuda->id}}</td>
                            @foreach($matrizColumnas as $columna)
                                <td>{{ucwords($deuda->$columna)}}</td>
                            @endforeach
                            <td>{{ucwords($deuda->estadoTitulo->titulo)}}</td>
                            <td>
                                @can('nominas.deuda.ver.detalle')
                                    <a href="{{ route('deudas.show', $deuda->id)}}" class="btn btn-success-light m-1">Ver</a>
                                @endcan
                                
                                @can('nominas.deuda.editar.detalle')
                                    <a href="{{ route('deudas.edit', $deuda->id)}}" class="btn btn-warning-light m-1">Editar</a>
                                @endcan

                                @can('nominas.deuda.ver.detalle.bitacora')
                                    <a href="{{route('bitacoras.show', $deuda->id)}}" class="btn btn-secondary-light m-1">Bitácora</a>
                                @endcan
                                
                                @can('nominas.deuda.ver.imagenes')
                                    <a href="{{route('deudas.imagenes', $deuda->id)}}" class="btn btn-primary-light m-1">Imágenes</a>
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
                Swal.fire('Mensaje', msj.titulo, msj.icono)
            });
            Livewire.on('modal', function(msj){
                $('#'+msj.id).modal(msj.estado);
            });
        </script>
    @endpush
</div>