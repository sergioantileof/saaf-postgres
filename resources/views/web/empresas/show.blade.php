<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Empresas</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Empresas</a></li>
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
                            <a class="nav-link active" data-bs-toggle="tab" role="tab" aria-current="page" href="#personal-info" aria-selected="true">Información de la Empresa</a>
                        </li>
                    </ul>
                </div>
                <form method="POST" action="{{ route('empresas.update') }}">
                @csrf
                <input type="hidden" name="id" value="{{ $empresa->id }}" />
                    <div class="card-body">
                        <div class="tab-content">
                            <div class="tab-pane show active" id="personal-info"
                                role="tabpanel">
                                <div class="p-sm-3 p-0">
                                    <h6 class="fw-semibold mb-3">
                                        Empresa:
                                    </h6>
                                    <div class="row gy-4 mb-4">
                                        <div class="col-xl-12">
                                            <label for="first-name" class="form-label">Razón Social</label>
                                            <input type="text" class="form-control" id="razon_social" name="razon_social" placeholder="Razón Social" value="{{ $empresa->razon_social }}" disabled>
                                        </div>
                                    </div>
                                    <div class="row gy-4 mb-4">
                                        <div class="col-xl-6">
                                            <label for="last-name" class="form-label">Rut</label>
                                            <input type="text" class="form-control" id="rut" name="rut" placeholder="Rut" value="{{ $empresa->rut }}" disabled>
                                        </div>
                                        <div class="col-xl-6">
                                            <label for="last-name" class="form-label">Dv</label>
                                            <input type="text" class="form-control" id="dv" name="dv" placeholder="Dv" value="{{ $empresa->dv }}" disabled>
                                        </div>
                                    </div>
                                    <h6 class="fw-semibold mb-3">
                                        Información Contacto:
                                    </h6>
                                    <div class="row gy-4 mb-4">
                                        <div class="col-xl-6">
                                            <label for="email-address" class="form-label">Nombre:</label>
                                            <input type="text" class="form-control" id="persona" name="persona" placeholder="Nombre" value="{{ $empresa->persona }}" disabled>
                                        </div>
                                        <div class="col-xl-6">
                                            <label for="Contact-Details" class="form-label">Teléfono:</label>
                                            <input type="text" class="form-control" id="telefono" name="telefono" placeholder="Teléfono" value="{{ $empresa->telefono }}" disabled>
                                        </div>
                                        <div class="col-xl-6">
                                            <label for="Contact-Details" class="form-label">Email:</label>
                                            <input type="text" class="form-control" id="email" name="email" placeholder="Email" value="{{ $empresa->email }}" disabled>
                                        </div>
                                        <div class="col-xl-6">
                                            <label for="language" class="form-label">Estado:</label>
                                            <select class="form-control" name="estado_id" id="estado_id" disabled>
                                                @foreach ($estados as $estado)
                                                    <option value="{{ $estado->id }}" @php if($estado->id == $empresa->estado_id){ @endphp selected @php } @endphp>{{ ucwords($estado->titulo) }}</option>    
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
                            <a href="{{ route('empresas') }}" class="btn btn-light m-1">Listado</a>
                            <a href="{{ route('empresas.edit', $empresa->id) }}"  class="btn btn-primary m-1">Editar</a>
                            <!--<button type="submit" class="btn btn-primary m-1">Actualizar</button>-->
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!--End::row-1 -->    
</x-app-layout>