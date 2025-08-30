<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Importador</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Subnóminas</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Respuestas Emails</li>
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
                <x-jet.msj-sesion />
                <div class="pt-4 pb-8 px-4">
                    <div class="pt-4 pb-8 px-4">
                        <form method="POST" action="{{ route('importador.agendar.importar.usercodigosfiltros') }}">
                            @csrf
                            <div class="row mb-3">
                                <label for="first-name" class="form-label">Nómina</label>
                                <select name="cobro_id" required class="form-control">
                                    <option value="">Elegir...</option>
                                    @foreach($cobros as $cobro)
                                        <option value="{{$cobro->id}}">{{ucwords($cobro->titulo)}}</option>
                                    @endforeach
                                </select>
                            </div>     
                            <div class="row mb-3">
                                <label for="first-name" class="form-label">Usuario</label>
                                <select name="user_id" required class="form-control">
                                    <option value="">Elegir...</option>
                                    @foreach($usuarios as $usuario)
                                        <option value="{{$usuario->id}}">{{ucwords($usuario->name)}} {{ucwords($usuario->lastname)}}</option>
                                    @endforeach
                                </select>
                            </div>                            
                            <div class="row mb-3">
                                <label for="archivo" class="form-label">Archivo</label>
                                <input type="text" name="archivo" autofocus required accept="csv, xlsx" class="form-control" />
                            </div>

                            <p>Archivo debe estar alijado en S3, ruta <strong>k-leu-test/respuesta-emails</strong></p>
                            <div class="my-3">
                                <a href="{{ route('importador') }}" class="btn btn-secondary">Listado</a>
                                <button type="submit" class="btn btn-secondary">Importar Archivo</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>