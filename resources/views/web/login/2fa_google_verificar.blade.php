<x-guest-layout>
    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card w-100">
                <div class="row m-4 d-flex justify-content-center">
                    <img src="{{ asset('assets/images/brand-logos/logo-k-leu1-1.png') }}" alt="" style="width: 250px;">
                </div>
                <div class="card-body p-5">
                    <h4>Autenticación dos factores</h4>
                    <form method="POST" action="{{route('google2fa.2fa.validar')}}">
                        @csrf
                        <div class="my-3">
                            <p>
                                Por favor, introduzca el código <strong>OTP</strong> generado en su aplicación Authenticator.
                            </p>
                            <p>
                                Asegúrese de enviar el actual porque se actualiza cada 30 segundos.
                            </p>
                        </div>
                        <div class="my-3">
                            <label for="one_time_password" class="form-label">Ingresa el OTP de 6 dígitos desde tu aplicación:</label>
                            <input type="number" name="one_time_password" class="form-control" required>
                        </div>
                        <div class="my-3">
                            @if (count($errors) > 0)
                                @foreach ($errors->all() as $error)
                                    <p class="text-danger">{{ $error }}</p>
                                @endforeach
                            @endif
                        </div>
                        <div class="my-3">
                            <button class="btn btn-primary mt-3" type="submit">Verificar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>