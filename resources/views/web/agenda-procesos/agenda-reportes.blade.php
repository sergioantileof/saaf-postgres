<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">
                    Agendar Proceso
                </h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Formulario</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Agendar</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <!-- Page Header Close -->
    </x-slot>


    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">
                        Agendar Exportación Reporte: <strong>{{ucwords($informe->titulo)}}</strong>
                    </div>
                </div>
                <div class="card-body">

                    <x-jet.msj-sesion />
               
                    <div class="pt-3 pb-3 px-4">
                        <form method="POST" action="{{ route('agenda.reportes.form.proceso') }}" enctype="multipart/form-data">
                            @csrf
                            
                            <input type="hidden" name="url" value="{{ URL::current() }}">
                            <input type="hidden" name="informeId" value="{{$informe->id}}">

                            <div class="row">
                                <div class="col-12 my-3">
                                    <label for="subnomina_id" class="form-label">Selecciona el proceso importado</label>
                                    <select class="form-select" name="subnomina_id" required="1">
                                        <option value="">Elegir Proceso Importado...</option>
                                        @foreach($subnominas as $subnomina)
                                            <option value="{{$subnomina->id}}">{{$subnomina->id}} - {{$subnomina->periodo}} - {{$subnomina->archivo}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @foreach($informeFiltros as $datoInput)
                                <div class="col-3 my-3">
                                    <label for="{{$datoInput->nombre}}" class="form-label">{{ucwords($datoInput->titulo)}} (Operador: {{$datoInput->operador}})</label>
                                    @if($datoInput->tipo == 'select')
                                        @php
                                            $campo = $datoInput->nombre;
                                            $datos = DB::table("deudas")->select($campo)->where("deudas.cobro_id", "=", $cobroId)->distinct($campo)->get();
                                        @endphp
                                        <select class="form-select" name="{{$datoInput->nombre}}" required="{{$datoInput->requerido}}">
                                            <option value="">Elegir...</option>
                                            @foreach($datos as $dato)
                                                <option value="{{$dato->$campo}}">{{$dato->$campo}}</option>
                                            @endforeach
                                        </select>
                                    @else
                                        <input type="{{$datoInput->tipo}}" class="form-control" name="{{$datoInput->nombre}}" required="{{$datoInput->requerido}}">                                        
                                    @endif
                                </div>
                                @endforeach
                            </div>
                            <div class="row">
                                <div class="col-3 my-3">
                                    <label for="subnomina_id" class="form-label">Límite de Descarga</label>
                                    <input type="number" class="form-control" name="limite_descarga" required value="{{$nomina->parametro->limite_descarga}}">  
                                </div>
                            </div>

                            <div class="flex items-center justify-center my-4">
                                <a href="{{ route('importador') }}" class="btn btn-secondary-light">Importadores</a>
                                <a href="{{URL::previous()}}" class="btn btn-primary-light">Regresar</a>
                                <button type="submit" class="btn btn-success-light">Agendar Proceso</button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
    @push('js')
        <script>
            $(document).ready(function(){
                $('.select2').select2({});

            });
        </script>
    @endpush    
</x-app-layout>