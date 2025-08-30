<div>
    <div class="row">
        <div class="table-responsive">
            <p><h6>Rendiciones cargadas en la plataforma para el usuario <strong>{{ucwords($username)}}</strong></h6></p>
            <table class="table text-nowrap table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>Estado</th>
                        <th>Usuario</th>
                        <th>Rendición</th>
                        <th>Fecha Carga</th>
                        <th>Fecha Cierre</th>
                        <th>Total</th>
                        <th>Cantidad</th>
                        <th>Pendientes</th>
                        <th>Gestionados</th>
                        <th>Duplicados</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($codigosEntregas as $codigoEntrega)
                    @php
                        $bg = 'warning';
                        $tx = 'dark';
                        $estado = 'en proceso';
                        $w = $codigoEntrega->gestionados + $codigoEntrega->duplicados;
                        if($codigoEntrega->pendientes == $codigoEntrega->total){
                            $tx = 'white';
                            $bg = 'danger';
                            $estado = 'no iniciado';
                        }elseif($codigoEntrega->pendientes == 0){
                            $tx = 'white';
                            $bg = 'success';
                            $estado = 'finalizado';                
                        }
                    @endphp
                    <tr scope="row">
                        <td class="bg-{{$bg}} text-{{$tx}}">{{ucwords($estado)}}</td>
                        <td>{{ucwords($codigoEntrega->usuario)}}</td>    
                        <td>{{ucwords($codigoEntrega->archivo)}}</td>
                        <td>{{$codigoEntrega->fechacarga}}</td>
                        <td>{{$codigoEntrega->fechacierre}}</td>
                        <td class="text-center">{{number_format($codigoEntrega->total, 0, ',', '.')}}</td>
                        <td class="text-center">{{number_format($codigoEntrega->cantidad, 0, ',', '.')}}</td>
                        <td class="text-center">{{number_format($codigoEntrega->pendientes, 0, ',', '.')}}</td>
                        <td class="text-center">{{number_format($codigoEntrega->gestionados, 0, ',', '.')}}</td>
                        <td class="text-center">{{number_format($codigoEntrega->duplicados, 0, ',', '.')}}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>  