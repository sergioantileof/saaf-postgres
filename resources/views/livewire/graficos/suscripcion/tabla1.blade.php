<div class="col-sm-12 col-md-{{$espacio}} col-xl-{{$espacio}}">
    <div class="col-xl-12">
        <div class="card custom-card">
            <div class="card-header">
                <div class="card-title">
                    {{$titulo}}
                </div>
            </div>
            <div class="card-body">
                <table id="scroll-vertical" class="table table-bordered text-nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>Código Req.</th>
                            <th>Nombre</th>
                            <th>Rut</th>
                            <th>Email</th>
                            <th>Celular</th>
                            <th>Activo</th>
                            <th>Firmado</th>
                            <th>Enviado</th>
                            <th>Finalizado</th>
                            <th>Crea</th>
                            <th>Actualiza</th>
                            <th>Días</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($datos as $dato)
                            <tr>
                                <td>{{$dato->codigorequerimiento}}</td>
                                <td>{{$dato->fulltName}}</td>
                                <td>{{$dato->dni}}</td>
                                <td>{{$dato->email}}</td>
                                <td>{{$dato->phone}}</td>
                                <td>{{$dato->activo}}</td>
                                <td>{{$dato->firmado}}</td>
                                <td>{{$dato->enviadoconsorcio}}</td>
                                <td>{{$dato->finalizadousuario}}</td>
                                <td>{{\Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $dato->fechacrea)->addHours(-4)->format('Y-m-d H:i')}}</td>
                                <td>{{\Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $dato->fechacambio)->addHours(-4)->format('Y-m-d H:i')}}</td>
                                <td>{{$dato->dias}}</td>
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
        $('#scroll-vertical').DataTable({
            dom: 'Bfrtip',
            scrollY: '600px',
            scrollCollapse: true,
            paging: false,
            scrollX: true,
            order: [[9, 'desc'], [10, 'desc']],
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