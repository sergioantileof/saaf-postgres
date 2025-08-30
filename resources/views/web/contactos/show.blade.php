<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Detalle de contacto</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Contacto</a></li>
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
                            <a class="nav-link active" data-bs-toggle="tab" role="tab" aria-current="page" href="#personal-info" aria-selected="true">Información Personal</a>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        <div class="tab-pane show active" id="personal-info"
                            role="tabpanel">
                            <div class="p-sm-3 p-0">
                                <h6 class="fw-semibold mb-3">
                                    Perfil:
                                </h6>
                                <div class="row gy-4 mb-4">
                                    <div class="col-xl-6">
                                        <label for="first-name" class="form-label">Nombres</label>
                                        <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombres" value="{{ $contacto->nombre }}" disabled>
                                    </div>
                                    <div class="col-xl-6">
                                        <label for="last-name" class="form-label">Email/Teléfono</label>
                                        <input type="text" class="form-control" id="valor" name="valor" placeholder="Email/Teléfono" value="{{ $contacto->valor }}" disabled>
                                    </div>
                                </div>
                                <div class="row gy-4 mb-4">
                                    <div class="col-xl-3">
                                        <label for="email-address" class="form-label">Código:</label>
                                        <input type="text" class="form-control" id="codigo" name="codigo" placeholder="Código" value="{{ $contacto->codigo }}" disabled>
                                    </div>
                                    <div class="col-xl-3">
                                        <label for="Contact-Details" class="form-label">Destino:</label>
                                        <input type="text" class="form-control" id="destino" name="destino" placeholder="destino" value="{{ $contacto->destino }}" disabled>
                                    </div>
                                    <div class="col-xl-3">
                                        <label for="Contact-Details" class="form-label">Tipo Contacto:</label>
                                        <input type="text" class="form-control" id="tipo" name="tipo" placeholder="Tipo Contacto" value="{{ $contacto->tipo }}" disabled>
                                    </div>
                                    <div class="col-xl-3">
                                        <label for="language" class="form-label">Estado:</label>
                                        <select class="form-control" name="estado_id" id="estado_id" disabled>
                                            @foreach ($estados as $estado)
                                                <option value="{{ $estado->id }}" @php if($estado->id == $contacto->estado_id){ @endphp selected @php } @endphp>{{ ucwords($estado->titulo) }}</option>    
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-xl-3">
                                        <label for="Contact-Details" class="form-label">Validación:</label>
                                        <input type="text" class="form-control" id="validacion" name="validacion" value="{{ $contacto->validacion }}" disabled>
                                    </div>
                                    <div class="col-xl-3">
                                        <label for="Contact-Details" class="form-label">Fecha Validación:</label>
                                        <input type="text" class="form-control" id="validacion_fecha" name="validacion_fecha" value="{{ $contacto->validacion_fecha }}" disabled>
                                    </div>
                                    <div class="col-xl-3">
                                        <label for="Contact-Details" class="form-label">Fecha Creación:</label>
                                        <input type="text" class="form-control" id="created_at" name="created_at" value="{{ $contacto->created_at }}" disabled>
                                    </div>
                                    <div class="col-xl-6">
                                        <label for="observacion" class="form-label">Observación:</label>
                                        <textarea class="form-control" id="observacion" name="observacion" rows="5" disabled>{!! $contacto->observacion !!}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer">
                    <div class="float-end">
                        <a href="{{ URL::previous() }}" class="btn btn-secondary m-1">Volver</a>
                        <a href="{{ route('contactos', [$contacto->cliente_id, $contacto->empresa_id]) }}"  class="btn btn-light m-1">Listado</a>
                        <a href="{{ route('contactos.edit', $contacto->id) }}" class="btn btn-primary m-1">Editar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--End::row-1 -->    
</x-app-layout>