<div>
    <x-publico.general.top-ciclo titulo="{{strtoupper($productoPlan->titulo)}}" subtitulo="{{strtoupper($productoPlan->descripcion)}}" />

    <!-- Start::row-3 -->
    <div class="row justify-content-center">
        <div class="col-xxl-8 col-xl-12 col-md-12 col-lg-12 col-sm-12">
            <div class="container-lg">
                <div class="card custom-card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered text-nowrap">
                                <thead>
                                    <tr>
                                        <th scope="col">
                                            <span class="fs-15 fw-semibold">
                                                <a href="{{route('productos.planes')}}">Consulta nuestros planes</a>
                                            </span>
                                        </th>
                                        <th scope="col"><span class="fs-15 fw-semibold">{{strtoupper($productoPlan->titulo)}}</span></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="text-center bg-light">
                                        <td colspan="2"><span class="fs-14 fw-semibold">Características Principales</span></td>
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td><span>Soporte 8/5 <span class="badge bg-primary ms-2">1 año</span></span></td>
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td><span>Capacidad de Almacenamiento <span class="badge bg-success ms-2">1 TB</span></span></td>
                                    </tr>
                                    <tr class="text-center bg-light">
                                        <td colspan="2">
                                            <span class="fs-14 fw-semibold">Descripción del Plan</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><span class="fw-bold fs-14">Dominio</span></td>
                                        <td><span class="fw-semibold">2 </span> nombre dominios</td>
                                    </tr>
                                    @foreach($productosPlanesDetalles as $productoPlanDetalle)
                                    <tr>
                                        <td><span class="fw-bold fs-14">{{ucwords($productoPlanDetalle->productoDetalle->titulo)}}</span></td>
                                        <td>
                                            @if($productoPlanDetalle->valor == '-')
                                                <span class="badge bg-danger-transparent p-1 lh-1 rounded-circle"><i class="ri-close-line align-middle fw-semibold"></i></span>
                                            @else
                                                {{ucwords($productoPlanDetalle->valor)}}
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                    
                                    <tr class="text-center bg-light">
                                        <td colspan="2"><span class="fs-14 fw-semibold">Pricing</span></td>
                                    </tr>
                                    <tr>
                                        <th scope="row"><span class="fw-bold fs-14">Precio Mensual</span></th>
                                        <td><span class="fs-18 fw-semibold text-dark">UF {{($productoPlan->precio)}}</span></td>
                                    </tr>
                                    <tr>
                                        <th scope="row"><span class="fw-bold fs-14">Suscripción Anual</span></th>
                                        <td><span class="fs-18 fw-semibold text-dark">UF {{($productoPlan->precio*11.5)}}</span></td>
                                    </tr>
                                    <tr>
                                        <td class="border-bottom-0"></td>
                                        <td class="border-bottom-0"><button class="btn btn-primary btn-wave">Contratar</button></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--End::row-3 -->

    <!-- Start:: Section-10 -->
    <x-publico.zonas.seccion10 />
    <!-- End:: Section-10 -->

    <!-- Start:: Section-11 -->
    <x-publico.zonas.seccion11 />
    <!-- End:: Section-11 -->

    <!-- Start:: Section-12 -->
    <x-publico.zonas.seccion12 />
    <!-- End:: Section-12 -->
</div>