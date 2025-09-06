<!DOCTYPE html>
<html lang="es" dir="ltr" data-nav-layout="vertical" data-vertical-style="overlay" data-theme-mode="light" data-header-styles="light" data-menu-styles="light" data-toggled="close">
<head>
    <!-- Meta Data -->
    <meta charset="UTF-8">
    <meta name='viewport' content='width=device-width, initial-scale=1.0, user-scalable=no'>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!--<meta http-equiv="X-Frame-Options" content="deny">-->
    <meta name="Description" content="Sistema de Gestión de Recaudación K-Leu SpA">
    <meta name="Author" content="K-Leu soluciones y servicios para tu negocio">
    <meta name="keywords" content="recaudación,mandato bancario digital,gestión de conbranza,conciliación operacional bancaria,automatización de procesos,pago automático,descuento por planilla, DxP">
    <title>{{ config('app.name') }} - Autorización</title>
    <!-- Favicon -->
    <link rel="icon" href="{{asset('assets/images/brand-logos/favicon.ico')}}" type="image/x-icon">
    <link id="style" href="{{asset('assets/libs/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">
    <!-- Style Css -->
    <link href="{{ asset('assets/css/styles.min.css') }}" rel="stylesheet" >    
    <style>
        .passport-authorize .container {
            margin-top: 30px;
        }

        .passport-authorize .scopes {
            margin-top: 20px;
        }

        .passport-authorize .buttons {
            margin-top: 25px;
            text-align: center;
        }

        .passport-authorize .btn {
            width: 125px;
        }

        .passport-authorize .btn-approve {
            margin-right: 15px;
        }

        .passport-authorize form {
            display: inline;
        }
    </style>
</head>
<body class="passport-authorize">
    <div class="container">

        <div class="card custom-card w-100">
            <div class="row m-4 d-flex justify-content-center">
                <img src="{{ asset('assets/images/brand-logos/logo-k-leu1-1.png') }}" alt="" style="width: 250px;">
            </div>
        </div>

        <div class="card custom-card w-100">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card card-default">
                        <div class="card-header">
                            <h5>Solicitud de Autorización</h5>
                        </div>
                        <div class="card-body">
                            <!-- Introduction -->
                            <p><strong>{{ucwords($client->name)}}</strong> está solicitando permiso para acceder a su cuenta.</p>
                            <!-- Scope List -->
                            @if(count($scopes) > 0)
                                <div class="scopes">
                                    <p><strong>Esta aplicación podrá:</strong></p>
                                    <ul>
                                        @foreach ($scopes as $scope)
                                            <li>{{ $scope->description }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            <div class="buttons">
                                <!-- Authorize Button -->
                                <form method="post" action="{{ route('passport.authorizations.approve') }}">
                                    @csrf
                                    <input type="hidden" name="state" value="{{ $request->state }}">
                                    <input type="hidden" name="client_id" value="{{ $client->getKey() }}">
                                    <input type="hidden" name="auth_token" value="{{ $authToken }}">
                                    <button type="submit" class="btn btn-success-light btn-approve">Autorizar</button>
                                </form>

                                <!-- Cancel Button -->
                                <form method="post" action="{{ route('passport.authorizations.deny') }}">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="state" value="{{ $request->state }}">
                                    <input type="hidden" name="client_id" value="{{ $client->getKey() }}">
                                    <input type="hidden" name="auth_token" value="{{ $authToken }}">
                                    <button class="btn btn-danger-light">Cancelar</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>