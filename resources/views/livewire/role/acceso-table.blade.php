<div>
    <div class="row">
        <div class="col-2">
            <a href="{{route('roles')}}" class="btn btn-secondary-light m-1" >Listado de Roles</a>
        </div>
    </div>
    <div class="row my-3">
        <div class="table-responsive">
            <table id="tablaPaginadaDatos" class="table text-nowrap table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Nombre</th>
                        <th>Módulo</th>
                        <th>Descripción</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($datos as $dato)
                        <tr scope="row">
                            <td>{{$dato->id}}</td>
                            <td>{{$dato->name}}</td>
                            <td>{{ucwords($dato->modulo)}}</td>
                            <td>{{ucwords($dato->descripcion)}}</td>
                        </tr>
                    @endforeach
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
                findSearchValue: 'rowing',
                buttons: [
                    'copy', 'csv', 'excel'
                ],
                scrollX: true,
                order: [[2, 'asc']],
                search: {
                    return: true
                },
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