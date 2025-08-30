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
                        <div class="row justify-content-center">
                            <div class="col-md-6">
                                <h4>
                                    Habilitar la autenticación de dos factores
                                </h4>
                                <p class="mt-4">
                                    Configure su autenticación de dos factores escaneando el código QA.
                                </p>
                                <p>
                                    También puede usar el código <strong>{{$secret}}</strong>
                                </p>
                                <p>
                                    Asegúrese de enviar el actual porque se actualiza cada 30 segundos.
                                </p>
                                <p>
                                    <img src="data:image/svg+xml;base64,{{$qrCodeSvg}}" alt="QR Code">
                                </p>
                                <form method="POST" action="{{route('google2fa.2fa.otp')}}" class="mt-4">
                                    @csrf
                                    <div class="form-group">
                                        <label for="otp" class="form-label">Ingresar código OTP desde la aplicación:</label>
                                        <input type="number" name="otp" id="otp" class="form-control" required>
                                    </div>
                                    @error('otp')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                    @if (session('error') && !$errors->has('otp'))
                                        <span class="invalid-feedback" role="alert" style="display: block;">
                                            <strong>{{session('error')}}</strong>
                                        </span>
                                    @endif
                                    <button class="btn btn-primary-light my-2" type="submit">Habilitar 2FA</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>