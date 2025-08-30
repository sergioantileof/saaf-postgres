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
                            <li class="breadcrumb-item active" aria-current="page">Actualizar</li>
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
                <input type="hidden" name="id" value="{{ $cliente->id }}">
                <input type="text" name="urlPrevia" value="{{ URL::previous()}}">

                    <div class="card-body">
                        <div class="tab-content">
                            <div class="tab-pane show active" id="personal-info"
                                role="tabpanel">
                                <div class="p-sm-3 p-0">
                                    
                                    <div class="row gy-4 m-3 py-2 border">
                                        <h6 class="fw-semibold mb-3">Información Personal:</h6>                                    
                                        <div class="col-xl-3">
                                            <label for="nombres" class="form-label">Nombres</label>
                                            <input type="text" class="form-control" id="nombres" name="nombres" placeholder="Nombres" value="{{$cliente->nombres}}">
                                        </div>
                                        <div class="col-xl-3">
                                            <label for="apellidos" class="form-label">Apellidos</label>
                                            <input type="text" class="form-control" id="apellidos" name="apellidos" placeholder="Apellidos" value="{{$cliente->apellidos}}">
                                        </div>
                                        <div class="col-xl-3">
                                            <label for="rut" class="form-label">Rut</label>
                                            <input type="text" class="form-control" id="rut" name="rut" placeholder="Rut" value="{{$cliente->rut}}">
                                        </div>
                                        <div class="col-xl-3">
                                            <label for="dv" class="form-label">Dv</label>
                                            <input type="text" class="form-control" id="dv" name="dv" placeholder="Dv" value="{{$cliente->dv}}">
                                        </div>
                                    </div>

                                    <div class="row gy-4 m-3 py-2 border">
                                        <h6 class="fw-semibold mb-3">Información Adicional:</h6>
                                        <div class="col-xl-4">
                                            <label for="tipo_persona" class="form-label">Tipo Persona:</label>
                                            <select class="form-select" name="tipo_persona" id="tipo_persona">
                                                <option value="natural" @selected($cliente->tipo_persona == "natural")>Natural</option> 
                                                <option value="juridica" @selected($cliente->tipo_persona == "juridica")>Jurídica</option>    
                                            </select>
                                        </div>
                                        <div class="col-xl-4">
                                            <label for="empresa_id" class="form-label">Empresa:</label>
                                            <select class="form-select" name="empresa_id" id="empresa_id">
                                                <option value="">Elige una empresa</option>
                                                @foreach ($empresas as $empresa)
                                                    <option value="{{$empresa->id}}" @selected($empresa->id == $cliente->empresa_id)>{{ucwords($empresa->razon_social)}}</option>    
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-xl-4">
                                            <label for="estado_id" class="form-label">Estado:</label>
                                            <select class="form-select" name="estado_id" id="estado_id" required>
                                                @foreach ($estados as $estado)
                                                    <option value="{{$estado->id}}" @selected($estado->id == $cliente->estado_id)>{{ucwords($estado->titulo)}}</option>    
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row gy-4 m-3 py-2 border">
                                        <h6 class="fw-semibold mb-3">
                                            Información Contactabilidad:
                                        </h6>
                                        <div class="col-xl-3">
                                            <label for="contacto_cel" class="form-label">Teléfonico:</label>
                                            <select class="form-select" name="contacto_cel" id="contacto_cel">
                                                <option value="1" @selected($cliente->contacto_cel == 1)>Si</option> 
                                                <option value="0" @selected($cliente->contacto_cel == 0)>No</option>    
                                            </select>
                                        </div>
                                        <div class="col-xl-3">
                                            <label for="contacto_sms" class="form-label">SMS:</label>
                                            <select class="form-select" name="contacto_sms" id="contacto_sms">
                                                <option value="1" @selected($cliente->contacto_sms == 1)>Si</option> 
                                                <option value="0" @selected($cliente->contacto_sms == 0)>No</option>    
                                            </select>
                                        </div>
                                        <div class="col-xl-3">
                                            <label for="contacto_wsp" class="form-label">Whatsapp:</label>
                                            <select class="form-select" name="contacto_wsp" id="contacto_wsp">
                                                <option value="1" @selected($cliente->contacto_wsp == 1)>Si</option> 
                                                <option value="0" @selected($cliente->contacto_wsp == 0)>No</option>    
                                            </select>
                                        </div>
                                        <div class="col-xl-3">
                                            <label for="contacto_email" class="form-label">Email:</label>
                                            <select class="form-select" name="contacto_email" id="contacto_email">
                                                <option value="1" @selected($cliente->contacto_email == 1)>Si</option> 
                                                <option value="0" @selected($cliente->contacto_email == 0)>No</option>    
                                            </select>
                                        </div>                                                                                
                                    </div>                                    
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <div class="float-end">
                            <a href="{{ route('clientes', $cliente->empresa_id) }}" class="btn btn-light m-1">Listado</a>
                            <button type="submit" class="btn btn-primary m-1">Actualizar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!--End::row-1 -->    
</x-app-layout>