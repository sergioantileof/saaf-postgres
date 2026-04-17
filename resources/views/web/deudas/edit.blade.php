<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Nómina</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Subnómina</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Editar</li>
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
                                <a href="{{ route('deudas', $deuda->cobro_id) }}" class="btn btn-success-light">Listado</a>
                                <a href="{{ route('deudas.show', $deuda->id) }}" class="btn btn-secondary-light">Ver Detalle</a>
                                <button type="submit" class="btn btn-primary-light">Actualizar</button>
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
                            }
                            @endphp
                                <div class="col-xl-3 my-2">
                                    <label for="first-name" class="form-label">{{$matrizTitulos[$i]}}</label>
                                    <input type="{{$tipo_input}}" class="form-control" name="{{$matrizCampo}}" value="{{$detalle->$matrizCampo}}" @disabled(!$matrizEditables[$i]) />
                                </div>
                            @endforeach
                        </div>
                        <div class="row py-2">
                            <div class="col-xl-5">
                                <a href="{{ route('deudas', $deuda->cobro_id) }}" class="btn btn-success-light">Listado</a>
                                <a href="{{ route('deudas.show', $deuda->id) }}" class="btn btn-secondary-light">Ver Detalle</a>
                                <button type="submit" class="btn btn-primary-light">Actualizar</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>