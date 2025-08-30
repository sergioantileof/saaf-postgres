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
                        <form method="POST" action="{{ route('importador.respuesta.cargar') }}" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="cobro_id" value="{{ $cobro_id }}" />
                            <input type="hidden" name="empresa_id" value="{{ $empresa_id }}" />

                            <div class="row mb-3">
                                <label for="first-name" class="form-label">Subnómina</label>
                                <select name="subnomina_id" required class="form-control">
                                    @foreach($subnominas as $subnomina)
                                        <option value="{{$subnomina->id}}">{{$subnomina->periodo}} - {{$subnomina->archivo}}</option>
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