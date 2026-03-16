<div class="col-sm-12 col-md-{{$espacio}} col-xl-{{$espacio}}">
    <div class="col-xl-12">
        <div class="card custom-card">
            <div class="card-header">
                <div class="card-title">
                    {{$titulo}}
                </div>
            </div>
            <div class="card-body">
                <table id="scroll-vertical-subnominas" class="table table-bordered text-nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Título</th>
                            <th>Registros</th>
                            <th>Fecha</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($datos as $dato)
                            <tr>
                                <td>{{$dato->id}}</td>
                                <td>{{$dato->archivo}}</td>
                                <td>{{$dato->cantidad}}</td>
                                <td>{{\Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $dato->created_at)->addHours(-4)->format('d-m-Y H:i')}}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@push('js')
    <script>
    $(document).ready(function(){
        $('#scroll-vertical-subnominas').DataTable({
            dom: 'Bfrtip',
            scrollY: '600px',
            scrollCollapse: true,
            paging: false,
            scrollX: true,
            order: [[0, 'desc']],
            buttons: [
                'copy', 'csv', 'excel'
            ],
            language: {
                searchPlaceholder: 'Buscar...',
                sSearch: '',
                decimal: ",",
                processing: "Procesando...",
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