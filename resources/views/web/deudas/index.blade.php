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
                        <div class="col-10">
                            <form action="{{ route('exportar.deudas') }}" method="POST">
                                @csrf
                                <input type="hidden" name="corredor" value="{{ $corredor }}">
                                <input type="hidden" name="cobro_id" value="{{ $cobro->id }}">
                                <div class="row">
                                    <div class="col-3">
                                        <select class="form-select select-basico-multiple" name="estados[]" multiple>
                                            @foreach($columnaEstados as $columnaEstado)
                                                <option value="{{$columnaEstado->key}}">{{ucwords($columnaEstado->titulo)}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-1">
                                        <select class="form-select" name="operador">
                                            <option value="=" selected>Igual</option>
                                            <option value=">=">Mayor o Igual</option>
                                        </select>
                                    </div>
                                    <div class="col-2">
                                        <input class="form-control" type="date" name="periodo" value="{{(empty($periodo)) ? NULL : $periodo->periodo}}">
                                    </div>

                                    <div class="col-3">
                                        <button type="submit" class="btn btn-primary">Exportar</button>
                                    </div>
                                </div>
                            </form>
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