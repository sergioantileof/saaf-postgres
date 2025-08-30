<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Envío de Emails</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Envío de Emails</a></li>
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
                        Envío de planillas
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-12 col-md-6 col-xl-2">
                            <a class="btn btn-primary" href="{{ route('dashboard.empleador', [$cobro_id, date("Y-m-01")]) }}">Dashboard</a> 
                        </div>
                        <div class="col-sm-12 col-md-6 col-xl-3">
                            <div class="btn-group my-1">
                                <button type="button" class="btn btn-primary">Empresas Sin Envíos: Seleccionar Período</button>
                                <button type="button" class="btn btn-primary dropdown-toggle dropdown-toggle-split me-2" data-bs-toggle="dropdown" aria-expanded="false">
                                    <span class="visually-hidden">No existen registros</span>
                                </button>
                                <ul class="dropdown-menu">
                                    @foreach($subnominas as $subnomina)
                                    <li><a class="dropdown-item" href="{{ route('subnominas.sinenvios', $subnomina->id) }}">{{$subnomina->periodo}}</a></li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>



                    </div>

                    <x-jet.msj-sesion />
               
                    <div class="pt-4 pb-8 px-4">
                        @livewire('envio.envio-email-table', ['cobro_id' => $cobro_id, 'empresa_id' => $empresa_id])
                    </div>
                </div>

            </div>
        </div>
    </div>
@push('js')
<script>
function fn_redirigir(id)
{
    window.location.href = route('subnominas.sinenvios', id);
}
</script>
@endpush
</x-app-layout>