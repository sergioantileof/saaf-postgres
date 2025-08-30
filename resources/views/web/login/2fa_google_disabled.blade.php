<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Usuarios del Sistema</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Usuarios</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Listado</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <!-- Page Header Close -->
    </x-slot>

    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">
                        Doble Factor de Authenticator
                    </div>
                </div>
                <div class="card-body">
                    <div class="container">
                        <div class="row py-5 justify-content-center">
                            <div class="col-md-6">
                                <div class="card p-4 bg-white">
                                    <h2>Deshabilitar autenticación de dos factores</h2>

                                    <form method="POST" action="{{ route('google2fa.2fa.disabled') }}">
                                        @csrf
                                        <div class="m-2">
                                            <p>
                                                Por favor, introduzca el código <strong>OTP</strong> generado en su aplicación Authenticator.
                                            </p>
                                            <p>
                                                Asegúrese de enviar el actual porque se actualiza cada 30 segundos.
                                            </p>
                                        </div>
                                        <div class="m-2">
                                            <label for="one_time_password">Ingrese OTP para deshabilitar 2FA:</label>
                                            <input type="number" name="otp" class="form-control" required>
                                        </div>
                                        <div class="m-2">
                                        @if (count($errors) > 0)
                                            @foreach ($errors->all() as $error)
                                                <p class="text-danger">{{ $error }}</p>
                                            @endforeach
                                        @endif
                                        </div>
                                        <div class="m-2">
                                            <button class="btn btn-danger-light mt-3" type="submit">Desactivar 2FA</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>