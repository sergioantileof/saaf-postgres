<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Clientes</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Clientes</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Parámetros</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <!-- Page Header Close -->
    </x-slot>

    <!-- Start::row-1 -->
    <div class="row mb-5">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header d-sm-flex d-block">
                    <ul class="nav nav-tabs nav-tabs-header mb-0 d-sm-flex d-block" role="tablist">
                        <li class="nav-item m-1">
                            <a class="nav-link active" data-bs-toggle="tab" role="tab" aria-current="page" href="#personal-info" aria-selected="true">Parámetros del Cliente</a>
                        </li>
                    </ul>
                </div>
                <form method="POST" action="{{ route('clientes.store.parametros.codigos') }}">
                    @csrf
                    @if(URL::current() === URL::previous())
                        <input type="hidden" name="url" value="{{route('clientes', $nominaId)}}" />
                    @else
                        <input type="hidden" name="url" value="{{URL::previous()}}" />
                    @endif
                    <input type="hidden" name="clienteId" value="{{$clienteId}}" />

                    <div class="card-body">
                        <div class="tab-content">
                            <div class="tab-pane show active" id="personal-info"
                                role="tabpanel">
                                <div class="p-sm-3 p-0">
                                    <h6 class="fw-semibold m-3">
                                        Información Personal:
                                    </h6>
                                    <div class="row gy-4 mb-4">
                                        <div class="col-sm-12 col-md-6 col-xl-2">
                                            <label for="nombres" class="form-label">Código Matriz</label>
                                            <input type="text" class="form-control" id="codigoMatriz" name="codigoMatriz" placeholder="Código Matriz" value="{{ucwords($codigoMatriz)}}" disabled>
                                        </div>                                        
                                        <div class="col-sm-12 col-md-6 col-xl-2">
                                            <label for="nombres" class="form-label">Nombres</label>
                                            <input type="text" class="form-control" id="nombres" name="nombres" placeholder="Nombres" value="{{ucwords($cliente->nombres)}}" disabled>
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-xl-2">
                                            <label for="apellidos" class="form-label">Apellidos</label>
                                            <input type="text" class="form-control" id="apellidos" name="apellidos" placeholder="Apellidos" value="{{ucwords($cliente->apellidos)}}" disabled>
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-xl-2">
                                            <label for="rut" class="form-label">Rut</label>
                                            <input type="text" class="form-control" id="rut" name="rut" placeholder="Rut" value="{{ $cliente->rut }}" disabled>
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-xl-2">
                                            <label for="dv" class="form-label">Dv</label>
                                            <input type="text" class="form-control" id="dv" name="dv" placeholder="Dv" value="{{ $cliente->dv }}" disabled>
                                        </div>
                                    </div>
                                    <h6 class="fw-semibold m-3">
                                        Configuraciones:
                                    </h6>
                                    <div class="row gy-4 mb-4">
                                        <div class="col-12 col-md-12 col-xl-12 col-xxl-7">
                                            <div class="table-responsive">
                                                <table class="table text-nowrap table-bordered" style="width:100%">
                                                    <thead>
                                                        <tr>
                                                            <th>&nbsp;</th>
                                                            <th>Código Matriz</th>
                                                            <th>Código Asociado</th>
                                                            <th>Estado</th>
                                                            <th>Nómina</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @php
                                                        $i = 0;
                                                        @endphp
                                                        @foreach($clienteParametrosCodigos as $clienteParametroCodigo)
                                                            <tr scope="row">
                                                                <td>
                                                                    <input class="form-checkbox" type="checkbox" name="incluidos[]" id="incluidos{{$i}}" value="{{$i}}">
                                                                    @error('incluidos')
                                                                        <span class="text-danger">{{$message}}</span>
                                                                    @enderror                                                                    
                                                                </td>
                                                                <td>
                                                                    <input class="form-control" type="hidden" name="ids[]" id="ids{{$i}}" value="{{$clienteParametroCodigo->id}}">
                                                                    <input class="form-control" type="hidden" name="cobro_ids[]" id="cobro_ids{{$i}}" value="{{$clienteParametroCodigo->cobro_id}}">
                                                                    <input class="form-control" type="text" name="codigos_matrices[]" id="codigos_matrices{{$i}}" value="{{$clienteParametroCodigo->codigo_matriz}}" readonly>
                                                                    @error('codigos_matrices.'.$i)
                                                                        <span class="text-danger">{{$message}}</span>
                                                                    @enderror
                                                                </td>                                                                                                                            
                                                                <td>
                                                                    <input class="form-control" type="text" name="codigos[]" id="codigos{{$i}}" value="{{$clienteParametroCodigo->codigo_asociado}}" readonly>
                                                                    @error('codigos')
                                                                        <span class="text-danger">{{$message}}</span>
                                                                    @enderror
                                                                </td>
                                                                <td>
                                                                    <select class="form-select" name="estado_ids[]" id="estado_ids{{$i}}">
                                                                        @foreach ($estados as $estado)
                                                                            <option value="{{ $estado->id }}" @selected($estado->id == $clienteParametroCodigo->estado_id)>{{ ucwords($estado->titulo) }}</option>    
                                                                        @endforeach
                                                                    </select>
                                                                    @error('estado_ids')
                                                                        <span class="text-danger">{{$message}}</span>
                                                                    @enderror
                                                                </td>
                                                                <td>
                                                                    {{ucwords($clienteParametroCodigo->nomina->titulo)}}
                                                                </td>
                                                            </tr>
                                                        @php
                                                        $i++;
                                                        @endphp
                                                        @endforeach

                                                        @foreach($polizas as $poliza)
                                                            <tr scope="row">
                                                                <td>
                                                                    <input class="form-checkbox" type="checkbox" name="incluidos[]" id="incluidos{{$i}}" value="{{$i}}">
                                                                    @error('incluidos')
                                                                        <span class="text-danger">{{$message}}</span>
                                                                    @enderror     
                                                                </td>
                                                                <td>
                                                                    <input class="form-control" type="hidden" name="ids[]" id="ids{{$i}}" value="0">
                                                                    <input class="form-control" type="hidden" name="cobro_ids[]" id="cobro_ids{{$i}}" value="{{$poliza->cobro_id}}">
                                                                    <input class="form-control" type="text" name="codigos_matrices[]" id="codigos_matrices{{$i}}" value="{{$codigoMatriz}}">
                                                                    @error('codigos_matrices.'.$i)
                                                                        <span class="text-danger">{{$message}}</span>
                                                                    @enderror                                                                    
                                                                </td>
                                                                <td>
                                                                    <input class="form-control" type="text" name="codigos[]" id="codigos{{$i}}" value="{{$poliza->poliza}}">
                                                                    @error('codigos')
                                                                        <span class="text-danger">{{$message}}</span>
                                                                    @enderror                                                                    
                                                                </td>                                                                
                                                                <td>
                                                                    <select class="form-select" name="estado_ids[]" id="estado_ids{{$i}}">
                                                                        @foreach ($estados as $estado)
                                                                            <option value="{{ $estado->id }}" @php if($estado->id == $cliente->estado_id){ @endphp selected @php } @endphp>{{ ucwords($estado->titulo) }}</option>    
                                                                        @endforeach
                                                                    </select>
                                                                    @error('estado_ids')
                                                                        <span class="text-danger">{{$message}}</span>
                                                                    @enderror
                                                                </td>
                                                                <td>
                                                                    {{ucwords($poliza->nomina->titulo)}}
                                                                </td>
                                                            </tr>
                                                        @php
                                                        $i++;
                                                        @endphp
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer m-3">
                        <div class="float-start">
                            <a href="{{ route('clientes', $cliente->empresa_id) }}" class="btn btn-light m-3">Listado</a>
                            <a href="{{ route('clientes.edit', $cliente->id) }}"  class="btn btn-secondary-light m-3">Editar</a>
                            <button type="submit" class="btn btn-primary-light m-3">Actualizar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!--End::row-1 -->    
</x-app-layout>