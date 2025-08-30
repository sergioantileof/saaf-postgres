<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Nómina: {{ucwords($cobro->titulo)}}</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Digitación</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Nóminas</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <!-- Page Header Close -->
    </x-slot>

    <div class="py-4">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <form method="POST" action="{{ route('deudas.update') }}">
                    @csrf
                    <input type="hidden" name="id" value="{{ $deuda->id }}" />
                    <input type="hidden" name="cobro_id" value="{{ $deuda->cobro_id }}" />
                    <input type="hidden" name="empresa_id" value="{{ $deuda->empresa_id }}" />
                    <input type="hidden" name="cliente_id" value="{{ $deuda->cliente_id }}" />
                    <input type="hidden" name="estado_id" value="{{ $deuda->estado_id }}" />
                    
                    <div class="pt-4 pb-8 px-4">
                        <div class="row py-2">
                            <div class="col-xl-5">
                                <a href="{{ route('deudas', $deuda->cobro_id) }}" class="btn btn-secondary">Listado</a>
                                <a href="{{ route('deudas.show', $deuda->id) }}" class="btn btn-secondary">Ver Detalle</a>
                                <button type="submit" class="btn btn-secondary">Actualizar</button>
                            </div>
                        </div>
                        <div class="row py-2">
                            @foreach($matrizCampos as $i => $matrizCampo)
                            @php
                            $tipo_input = "text";
                            if($matrizTipoDatos[$i] == "numero"){
                                $tipo_input = "number";
                            }elseif($matrizTipoDatos[$i] == "fecha"){
                                $tipo_input = "date";
                            }elseif($matrizTipoDatos[$i] == "matriz"){
                                $tipo_input = "select";    
                            }
                            $disabled = ($matrizOrigenes[$i] == 'visualizacion') ? 'disabled' : NULL;
                            @endphp
                                <div class="col-sm-12 col-md-6 col-lg-4 col-xl-2 my-2">
                                    <label for="first-name" class="form-label">{{$matrizTitulos[$i]}}</label>
                                    
                                    @if($tipo_input == 'select')
                                        @php
                                            $valores = explode(';', $matrizMatrices[$i]);
                                        @endphp
                                        <select class="form-select" name="{{$matrizCampo}}" {{$disabled}}>
                                            <option value="">Elegir...</option>
                                            @foreach($valores as $valor)
                                                <option value="{{$valor}}">{{$valor}}</option>
                                            @endforeach
                                        </select>
                                    @else
                                        <input type="{{$tipo_input}}" class="form-control" name="{{$matrizCampo}}" value="{{$detalle->$matrizCampo}}" {{$disabled}}>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        <div class="row py-3">
                            @foreach($matrizImagenes as $Imagen)
                                <div class="col-sm-12 col-md-12 col-lg-4 col-xl-2">
                                    <a target="__blank" href="{{route('deudas.descargar', str_replace('/', ';', $Imagen))}}" class="btn btn-primary">
                                        <i class="ri-file-download-fill"></i> {{str_replace('archivos/digitacion/formularios/', '', $Imagen)}}
                                    </a>    
                                </div>
                            @endforeach
                        </div>
                        <div class="row py-4">
                            <div class="col-xl-5">
                                <a href="{{ route('deudas', $deuda->cobro_id) }}" class="btn btn-secondary">Listado</a>
                                <a href="{{ route('deudas.show', $deuda->id) }}" class="btn btn-secondary">Ver Detalle</a>
                                <button type="submit" class="btn btn-secondary">Actualizar</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>