<div>
    <div class="landing-banner" id="home">       
        <section class="section pb-0">
            <div class="container main-banner-container">
                <div class="row justify-content-center text-center">
                    <div class="col-xxl-7 col-xl-7 col-lg-8">
                        <div class="">
                            <h5 class="landing-banner-heading mb-3">
                                <span class="text-secondary fw-bold">
                                    NUESTROS PLANES
                                </span>
                            </h5>
                            <p class="fs-18 mb-5 op-8 fw-normal text-fixed-white">
                                Descripción general
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section> 
    </div>
    
    <!-- Start::row-3 -->
    <div class="row justify-content-center">
        <div class="col-xxl-8 col-xl-12 col-md-12 col-lg-12 col-sm-12">
            <div class="container-lg">
                <div class="card custom-card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered text-nowrap">
                                <tbody>
                                    <tr class="text-center bg-light">
                                        <td colspan="{{$colspan}}"><span class="fs-14 fw-semibold">Características Principales</span></td>
                                    </tr>
                                    <tr>
                                        <td class="border-bottom-0"></td>
                                        @foreach($planesSlugs as $planSlug)
                                            <td class="border-bottom-0"><a href="{{route('productos.contratar', $planSlug)}}" class="btn btn-primary btn-wave">Contratar</a></td>
                                        @endforeach
                                    </tr>                                    
                                    <tr>
                                        <td>Soporte </td>
                                        <td colspan="{{$colspan-1}}"><span>8/5 <span class="badge bg-primary ms-2">1 año</span></span></td>
                                    </tr>
                                    <tr class="text-center bg-light">
                                        <td colspan="{{$colspan}}">
                                            <span class="fs-14 fw-semibold">Descripción del Plan</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><span class="fw-bold fs-14">Dominio</span></td>
                                        @foreach($planesTitulos as $planTitulo)
                                            <td><span class="fw-semibold">{{strtoupper($planTitulo)}}</span></td>
                                        @endforeach
                                    </tr>
                                    @foreach($productosDetalles as $productoDetalle)
                                    <tr>
                                        <td><span class="fw-bold fs-14">{{ucwords($productoDetalle->titulo)}}</span></td>

                                        @foreach($planesIds as $planId)
                                        @php
                                        $campo = "plan".$planId;   
                                        $valor = $productoDetalle->$campo;
                                        @endphp
                                        <td>
                                            @if($valor == '-')
                                                <span class="badge bg-danger-transparent p-1 lh-1 rounded-circle"><i class="ri-close-line align-middle fw-semibold"></i></span>
                                            @else
                                                {{ucwords($valor)}}
                                            @endif
                                        </td>
                                        @endforeach
                                    </tr>
                                    @endforeach
                                    
                                    <tr class="text-center bg-light">
                                        <td colspan="{{$colspan}}"><span class="fs-14 fw-semibold">Precios</span></td>
                                    </tr>
                                    <tr>
                                        <th scope="row"><span class="fw-bold fs-14">Precio Mensual</span></th>
                                        @foreach($planesPrecios as $planPrecio)
                                            <td><span class="fs-18 fw-semibold text-dark">UF {{($planPrecio)}}</span></td>
                                        @endforeach
                                    </tr>
                                    <tr>
                                        <th scope="row"><span class="fw-bold fs-14">Suscripción Trimestral</span></th>
                                        @foreach($planesPrecios as $planPrecio)
                                            <td><span class="fs-18 fw-semibold text-dark">UF {{($planPrecio*2.9)}}</span></td>
                                        @endforeach
                                    </tr>                                    
                                    <tr>
                                        <th scope="row"><span class="fw-bold fs-14">Suscripción Semestral</span></th>
                                        @foreach($planesPrecios as $planPrecio)
                                            <td><span class="fs-18 fw-semibold text-dark">UF {{($planPrecio*5.5)}}</span></td>
                                        @endforeach
                                    </tr>                                    
                                    <tr>
                                        <th scope="row"><span class="fw-bold fs-14">Suscripción Anual</span></th>
                                        @foreach($planesPrecios as $planPrecio)
                                            <td><span class="fs-18 fw-semibold text-dark">UF {{($planPrecio*11)}}</span></td>
                                        @endforeach
                                    </tr>
                                    <tr>
                                        <td class="border-bottom-0"></td>
                                        @foreach($planesSlugs as $planSlug)
                                            <td class="border-bottom-0"><a href="{{route('productos.contratar', $planSlug)}}" class="btn btn-primary btn-wave">Contratar</a></td>
                                        @endforeach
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