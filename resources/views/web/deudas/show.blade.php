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
                            <li class="breadcrumb-item active" aria-current="page">Detalle</li>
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
                <div class="pt-4 pb-8 px-4">
                    <div class="row py-2">
                        <div class="col-xl-5">
                            <a href="{{ route('deudas', $deuda->cobro_id) }}" class="btn btn-primary-light">Listado</a>
                            @can('nominas.deuda.editar.detalle')
                            <a href="{{ route('deudas.edit', $deuda->id) }}" class="btn btn-secondary-light">Editar</a>
                            @endcan
                        </div>
                    </div>
                    <div class="row py-2">
                        @foreach($matrizCampos as $i => $matrizCampo)
                        @php
                        $esImagen = '0';
                        $existeDocumento = false;
                        $existeDocumento2 = false;
                        $nombreArchivo = NULL;
                         if($matrizCampo == 'imagen_1'){
                            $esImagen = '1';
                            $existeDocumento = $disk->exists('faenastock/'.$detalle->$matrizCampo);
                            $existeDocumento2 = $disk->exists('faenastock/'.str_replace(".PDF", ".pdf", $detalle->$matrizCampo));

                            if($existeDocumento === true){
                                $nombreArchivo = $detalle->$matrizCampo;
                            }elseif($existeDocumento2 === true){
                                $nombreArchivo = str_replace(".PDF", ".pdf", $detalle->$matrizCampo);
                            }
                         }
                        @endphp
                            <div class="col-xl-3 my-2">
                                <label for="first-name" class="form-label">{{$matrizTitulos[$i]}}</label>
                                <input class="form-control" name="poliza" value="{{$detalle->$matrizCampo}}" disabled />
                                @if($esImagen == '1' )
                                    <br>
                                    <a href="{{route('deudas.descargar.id', [$idDeuda, $nombreArchivo])}}" class="btn btn-danger-light">Descargar</a>
                                @endif
                            </div>
                        @endforeach
                    </div>
                    <div class="row py-2">
                        <div class="col-xl-5">
                            <a href="{{ route('deudas', $deuda->cobro_id) }}" class="btn btn-primary-light">Listado</a>
                            @can('nominas.deuda.editar.detalle')
                            <a href="{{ route('deudas.edit', $deuda->id) }}" class="btn btn-secondary-light">Editar</a>
                            @endcan
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>