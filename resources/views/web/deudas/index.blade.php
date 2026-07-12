<x-app-layout>
    <x-slot name="header">
        <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
            <h1 class="page-title fw-semibold fs-18 mb-0">Detalle de Nóminas</h1>
        </div>
    </x-slot>    

    <div class="row pb-4">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">
                        Detalle Nómina
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-2">
                            @livewire('deuda.deuda-create', ['cobro_id' => $cobro->id, 'empresa_id' => $cobro->empresa_id])
                        </div>
                    </div>

                    <x-jet.msj-sesion />
               
                    <div class="pt-4 pb-8 px-4">
                        @livewire('deuda.deuda-table', ['idSub' => $idSub,'cobro_id' => $cobro->id, 'corredor' => str_replace("-", " ", $corredor)])
                    </div>
                </div>

            </div>
        </div>
    </div>
@push('js')
    <script>
        $(document).ready(function(){
            $('.select-basico-multiple').select2({
                placeholder: "Elegir Estados...",
            });

        });
        
    </script>
@endpush
</x-app-layout>