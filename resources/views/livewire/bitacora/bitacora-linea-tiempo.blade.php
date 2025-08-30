<div>
    <div class="row">
        <div class="col-sm-12 col-md-6 col-xl-4">
            <a class="btn btn-primary mb-3" href="{{ route('bitacoras.procesos', Auth::user()->empresa_id) }}">Tradicional</a>
        </div>
    </div>

    <div class="container">
        <ul class="timeline list-unstyled">
            @foreach($bitacorasProcesos as $bitacoraProceso)
            <li>
                <div class="timeline-time text-end">
                   <span class="date">{{ App\Helpers\Fechas::getDiaSemanaString($bitacoraProceso->created_at) }}</span>
                   <span class="time d-inline-block">{{date("H:i", strtotime($bitacoraProceso->created_at))}}</span>
                </div>
                <div class="timeline-icon">
                   <a href="javascript:void(0);"></a>
                </div>
                <div class="timeline-body">
                    <div class="d-flex align-items-top timeline-main-content flex-wrap mt-0">
                        <!--
                        <div class="avatar avatar-md online me-3 avatar-rounded mt-sm-0 mt-4">
                            <img alt="avatar" src="{{ asset('assets/images/faces/4.jpg') }}">
                        </div>
                    -->
                        <div class="flex-fill">
                            <div class="d-flex align-items-center">
                                <div class="mt-sm-0 mt-2">
                                    <p class="mb-0 fs-14 fw-semibold">{{ucwords($bitacoraProceso->categoria)}}</p>
                                    <p class="mb-0 text-muted">
                                        {{$bitacoraProceso->glosa}}
                                        <br>
                                        <span class="badge bg-primary-transparent fw-semibold mx-1">{{$bitacoraProceso->parametro1}}</span>
                                        <br>
                                        <span class="badge bg-secondary-transparent fw-semibold mx-1">{{$bitacoraProceso->parametro2}}</span>
                                        <br>
                                        <span class="badge bg-success-transparent fw-semibold mx-1">{{$bitacoraProceso->parametro3}}</span>
                                    </p>
                                </div>
                                <div class="ms-auto">
                                    <span class="float-end badge bg-light text-muted timeline-badge">
                                        {{ App\Helpers\Fechas::getfechaCompleta($bitacoraProceso->created_at)}}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </li>
            @endforeach
        </ul>
     </div>
</div>
