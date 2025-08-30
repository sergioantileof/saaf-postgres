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
                            <li class="breadcrumb-item active" aria-current="page">Detalle</li>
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
                            <a class="nav-link active" data-bs-toggle="tab" role="tab" aria-current="page" href="#personal-info" aria-selected="true">Información del Cliente</a>
                        </li>
                    </ul>
                </div>
                <form method="POST" action="{{ route('clientes.update') }}">
                @csrf
                <input type="hidden" name="id" value="{{ $cliente->id }}" />
                    <div class="card-body">
                        <div class="tab-content">
                            <div class="tab-pane show active" id="personal-info"
                                role="tabpanel">
                                <div class="p-sm-3 p-0">
                                    <h6 class="fw-semibold mb-3">
                                        Información Personal:
                                    </h6>
                                    <div class="row gy-4 mb-4">
                                        <div class="col-xl-6">
                                            <label for="first-name" class="form-label">Nombres</label>
                                            <input type="text" class="form-control" id="nombres" name="nombres" placeholder="Nombres" value="{{ $cliente->nombres }}" disabled>
                                        </div>
                                        <div class="col-xl-6">
                                            <label for="first-name" class="form-label">Apellidos</label>
                                            <input type="text" class="form-control" id="apellidos" name="apellidos" placeholder="Apellidos" value="{{ $cliente->apellidos }}" disabled>
                                        </div>
                                    </div>
                                    <div class="row gy-4 mb-4">
                                        <div class="col-xl-6">
                                            <label for="last-name" class="form-label">Rut</label>
                                            <input type="text" class="form-control" id="rut" name="rut" placeholder="Rut" value="{{ $cliente->rut }}" disabled>
                                        </div>
                                        <div class="col-xl-6">
                                            <label for="last-name" class="form-label">Dv</label>
                                            <input type="text" class="form-control" id="dv" name="dv" placeholder="Dv" value="{{ $cliente->dv }}" disabled>
                                        </div>
                                    </div>
                                    <h6 class="fw-semibold mb-3">
                                        Información Adicional:
                                    </h6>
                                    <div class="row gy-4 mb-4">
                                        <div class="col-xl-4">
                                            <label for="language" class="form-label">Tipo Persona:</label>
                                            <select class="form-control" name="tipo_persona" id="tipo_persona" disabled>
                                                <option value="natural" @php if($cliente->tipo_persona == "natural"){ @endphp selected @php } @endphp>Natural</option> 
                                                <option value="juridica" @php if($cliente->tipo_persona == "juridica"){ @endphp selected @php } @endphp>Jurídica</option>    
                                            </select>
                                        </div>
                                        <div class="col-xl-4">
                                            <label for="language" class="form-label">Empresa:</label>
                                            <select class="form-control" name="empresa_id" id="empresa_id" disabled>
                                                <option value="">Elige una empresa</option>
                                                @foreach ($empresas as $empresa)
                                                    <option value="{{ $empresa->id }}" @php if($cliente->id == $cliente->empresa_id){ @endphp selected @php } @endphp>{{ ucwords($empresa->razon_social) }}</option>    
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-xl-4">
                                            <label for="language" class="form-label">Estado:</label>
                                            <select class="form-control" name="estado_id" id="estado_id" disabled>
                                                @foreach ($estados as $estado)
                                                    <option value="{{ $estado->id }}" @php if($estado->id == $cliente->estado_id){ @endphp selected @php } @endphp>{{ ucwords($estado->titulo) }}</option>    
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <div class="float-end">
                            <a href="{{ route('clientes', $empresa->id) }}" class="btn btn-light m-1">Listado</a>
                            <a href="{{ route('clientes.edit', $cliente->id) }}"  class="btn btn-primary m-1">Editar</a>
                            <!--<button type="submit" class="btn btn-primary m-1">Actualizar</button>-->
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!--End::row-1 -->    
</x-app-layout>