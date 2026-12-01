<div class="row">
    <div class="col-xl-6">
        <div class="card custom-card">
            <div class="card-header">
                <div class="card-title">Tabla Tramo de Vigencia</div>
            </div>
            <div class="card-body">
                <table class="table text-nowrap table-bordered" style="width:100%">
                    <thead>
                        <tr class="bg-light">
                            <th>Tramo de Vigencia</th>
                            <th>Cantidad</th>
                            <th>Porcentaje</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($queryTramos as $queryTramo)
                            <tr scope="row">
                                <td>{{ucwords($queryTramo->tramo_tiempo)}}</td>
                                <td>{{$queryTramo->cantidad}}</td>
                                <td>{{$queryTramo->porcentaje}}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>   
</div>
