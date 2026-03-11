<div>
    <div class="row">
        <div class="col-2">
            <a href="{{route('monitor.index')}}" class="btn btn-secondary-light m-1" >Monitor de Procesos</a>
        </div>
    </div>
    <div class="row my-3">
        <div class="table-responsive">
            <table id="tablaPaginadaDatos" class="table text-nowrap table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Título</th>
                        <th>Ejecución</th>
                        <th>Formato</th>
                        <th>Tipo</th>
                        <th>Módulo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @empty(!$datos)
                        @foreach($datos as $dato)
                            <tr scope="row">
                                <td>{{$dato->id}}</td>
                                <td>{{ucwords($dato->titulo)}}</td>
                                <td>{{ucwords($dato->ejecucion)}}</td>
                                <td>{{ucwords($dato->formato)}}</td>
                                <td>{{ucwords($dato->tipo)}}</td>
                                <td>{{ucwords($dato->modulo)}}</td>
                                <td>
                                    @if( $dato->ruta_parametro == 1)
                                        <a class="btn btn-secondary-light m-1"  href="{{ route($dato->ruta_vista, $dato->id) }}">{{ucwords($dato->tipo)}}</a>
                                    @else
                                        <a class="btn btn-secondary-light m-1"  href="{{ route($dato->ruta_vista) }}">{{ucwords($dato->tipo)}}</a>
                                    @endif                                
                                </td>
                            </tr>
                        @endforeach
                    @endempty
                </tbody>
            </table>
        </div>
    </div>
@push('js')
    <script>
        $(function (e) {
            'use strict';

            // file export datatable
            $('#tablaPaginadaDatos').DataTable({
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'excel'
                ],
                scrollX: true,
                order: [[1, 'asc']],
                //search: {
                //    return: true
                //},
                lengthMenu: [
                    [20, 40, 60, -1],
                    [20, 40, 60, 'All']
                ],
                layout: {
                    topStart: {
                        buttons: ['copy']
                    }
                },
                language: {
                    decimal: ",",
                    processing: "Procesando...",
                    search: "Buscar:",
                    lengthMenu: "Ver _MENU_ registros",
                    info: "Mostrando el registro _START_ a _END_ de _TOTAL_ registros",
                    infoEmpty: "Mostrando el registro 0 a 0 de 0 registros",
                    infoFiltered: "(Filtrando de _MAX_ registros del total)",
                    infoPostFix: "",
                    loadingRecords: "Carga en curso...",
                    zeroRecords: "Ningún elemento para mostrar",
                    emptyTable: "No hay datos disponibles en la tabla",
                    paginate: {
                        first: "Primero",
                        previous: "Anterior",
                        next: "Próximo",
                        last: "Último"
                    },
                    aria: {
                        sortAscending:  ": permitir ordenar la columna en orden ascendente",
                        sortDescending: ": permitir ordenar las columnas en orden descendente"
                    }
                }
            });

        });        
    </script>
@endpush
</div>