<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Procesos</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Procesos</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Listado</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <!-- Page Header Close -->
    </x-slot>

    <!-- Start::row-1 -->
    <div class="row m-2">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header d-sm-flex d-block">
                    <ul class="nav nav-tabs nav-tabs-header mb-0 d-sm-flex d-block" role="tablist">
                        <li class="nav-item m-1">
                            Procesos asociados a la nómina: 
                            <span class="nav-link active">
                                {{ucwords($nomina->titulo)}}
                            </span>
                        </li>
                    </ul>
                </div>

                <div class="card-body">
                    <form action="{{ route('procesos.update.configuraciones') }}" method="POST">
                        <input type="hidden" name="cobroId" value="{{$cobroId}}" />
                        <input type="hidden" name="procesoId" value="{{$procesoId}}" />
                        @csrf

                        <div class="row my-2">
                            <div class="col-2">
                                <a href="#" class="btn btn-secondary-light">Listado Nóminas</a>
                            </div>
                        </div>
                        <div class="tab-content">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th scope="col" class="px-6 py-3">
                                            Id
                                        </th>
                                        <th scope="col" class="px-6 py-3">
                                            Título
                                        </th>
                                        <th scope="col" class="px-6 py-3">
                                            Atributo
                                        </th>
                                        <th scope="col" class="px-6 py-3">
                                            Tipo de Dato
                                        </th>
                                        <th scope="col" class="px-6 py-3">
                                            Valor
                                        </th>
                                        <th scope="col" class="px-6 py-3">
                                            Valores Posibles
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($configuraciones as $configuracion)
                                        <tr class="bg-white border-b dark:bg-gray-900 dark:border-gray-700">
                                            <td class="px-6 py-4">
                                                <input type="hidden" name="ids[]" value="{{$configuracion->id}}">
                                                {{$configuracion->id}}
                                            </td>
                                            <td class="px-6 py-4">
                                                {{ucwords($configuracion->titulo)}}
                                            </td>
                                            <td class="px-6 py-4">
                                                {{$configuracion->atributo}}
                                            </td>
                                            <td class="px-6 py-4">
                                                {{$configuracion->tipo_dato}}
                                            </td>
                                            <td class="px-6 py-4">

                                                @if($configuracion->tipo_dato == 'boolean')
                                                    
                                                    <select name="valores[]" class="form-control">
                                                        <option value="">Elegir...</option>
                                                        <option value="true" @selected($configuracion->valor == 'true')>true</option>
                                                        <option value="false" @selected($configuracion->valor == 'false')>false</option>
                                                    </select>

                                                @elseif($configuracion->tipo_dato == 'text' || $configuracion->tipo_dato == 'textArray' || $configuracion['tipoDato'] == 'keyArray')

                                                    <input type="text" name="valores[]" class="form-control" value="{{$configuracion->valor}}">

                                                @elseif($configuracion->tipo_dato == 'number')

                                                    <input type="number" name="valores[]" class="form-control" value="{{$configuracion->valor}}">

                                                @elseif($configuracion->tipo_dato == 'array')

                                                    <input type="text" name="valores[]" class="form-control" value="{{$configuracion->valor}}">                                                                                                        

                                                @endif
                                            </td>
                                            <td class="px-6 py-4">
                                                {{$configuracion->valor_posible}}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="card-footer">
                            <div class="float-end">
                                <button type="submit" class="btn btn-primary-light">Guardar Cambios</button>
                                <a href="{{route('procesos.edit', $cobroId)}}" class="btn btn-secondary-light">Procesos</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@push('js')
    <script>
    </script>
@endpush
</x-app-layout>