<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Actualización de usuario</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Usuario</a></li>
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
                            <a class="nav-link active" data-bs-toggle="tab" role="tab" aria-current="page" href="#personal-info" aria-selected="true">Información Personal</a>
                        </li>
                    </ul>
                </div>
                <form method="POST" action="{{ route('users.update') }}">
                @csrf
                <input type="hidden" name="id" value="{{ $user->id }}" />
                    <div class="card-body">
                        <div class="tab-content">
                            <div class="tab-pane show active" id="personal-info"
                                role="tabpanel">
                                <div class="p-sm-3 p-0">
                                    <h6 class="fw-semibold mb-3">
                                        Foto :
                                    </h6>
                                    <div class="mb-4 d-sm-flex align-items-center">
                                        <div class="mb-0 me-5">
                                            <span class="avatar avatar-xxl avatar-rounded">
                                                @if( !empty($user->profile_photo_path) )
                                                    <img src="{{ asset($user->profile_photo_path) }}" alt="" id="profile-img">
                                                @endif
                                                <a href="javascript:void(0);" class="badge rounded-pill bg-primary avatar-badge">
                                                    <input type="file" name="photo" class="position-absolute w-100 h-100 op-0" id="profile-change">
                                                    <i class="fe fe-camera"></i>
                                                </a>
                                            </span>
                                        </div>
                                        <div class="btn-group">
                                            <button class="btn btn-primary">Cambiar</button>
                                            <button class="btn btn-light">Eliminar</button>
                                        </div>
                                    </div>
                                    <h6 class="fw-semibold mb-3">
                                        Perfil:
                                    </h6>
                                    <div class="row gy-4 mb-4">
                                        <div class="col-xl-6">
                                            <label for="first-name" class="form-label">Nombres</label>
                                            <input type="text" class="form-control" id="name" name="name" placeholder="Nombres" value="{{ $user->name }}" >
                                        </div>
                                        <div class="col-xl-6">
                                            <label for="last-name" class="form-label">Apellidos</label>
                                            <input type="text" class="form-control" id="lastname" name="lastname" placeholder="Apellidos" value="{{ $user->lastname }}">
                                        </div>
                                    </div>
                                    <h6 class="fw-semibold mb-3">
                                        Información Personal:
                                    </h6>
                                    <div class="row gy-4 mb-4">
                                        <div class="col-xl-6">
                                            <label for="email-address" class="form-label">Email:</label>
                                            <input type="text" class="form-control" id="email" name="email" placeholder="xyz@gmail.com" value="{{ $user->email }}">
                                        </div>
                                        <div class="col-xl-6">
                                            <label for="Contact-Details" class="form-label">Celular:</label>
                                            <input type="text" class="form-control" id="celular" name="celular" placeholder="contact details" value="{{ $user->celular }}">
                                        </div>
                                        <div class="col-xl-6">
                                            <label for="language" class="form-label">Empresa:</label>
                                            <select class="form-control" name="empresa_id" id="empresa_id">
                                                <option value="">Elige una empresa</option>
                                                @foreach ($empresas as $empresa)
                                                    <option value="{{ $empresa->id }}" @php if($empresa->id == $user->empresa_id){ @endphp selected @php } @endphp>{{ ucwords($empresa->razon_social) }}</option>    
                                                @endforeach
                                            </select>
                                        </div>
                                        <!--
                                        <div class="col-xl-6">
                                            <label class="form-label">Country :</label>
                                            <select class="form-control" data-trigger name="country-select" id="country-select">
                                                <option value="Choice 1">Usa</option>
                                                <option value="Choice 2">Australia</option>
                                                <option value="Choice 3">Dubai</option>
                                            </select>
                                        </div>
                                        -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <div class="float-end">
                            <a href="{{ route('users') }}"  class="btn btn-light m-1">Listado</a>
                            <button type="submit" class="btn btn-primary m-1">Actualizar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!--End::row-1 -->    
</x-app-layout>