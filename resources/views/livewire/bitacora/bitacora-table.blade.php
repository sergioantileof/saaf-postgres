<div>
    <div class="row">
        <div class="col-xl-12 my-3 border border-light">
            <div class="row py-2">
                <div class="col-2">
                    <label for="clasificaciones" class="form-label">Clasificación</label>
                    <select class="form-select" wire:model="clasificaciones">
                        <option value="">Elegir...</option>
                        @foreach($clasificacionesListados as $clasificacionListado)
                            <option value="{{$clasificacionListado->key}}">{{ucwords($clasificacionListado->titulo)}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-2">
                    <label for="categorias" class="form-label">Rut</label>
                    <input class="form-control" type="number"  wire:model="rut">
                </div>
                <div class="col-2">
                    <label for="categorias" class="form-label">Glosa</label>
                    <input class="form-control" type="text"  wire:model="glosa">
                </div>
                <div class="col-3">
                    <button type="button" class="btn btn-primary-light mt-4 mr-1" wire:click="aplicarFiltros" wire:loading.class="opacity-50" wire:loading.attr="disabled" wire:target="aplicarFiltros">Buscar</button>
                    <button type="button" class="btn btn-secondary-light mt-4" wire:click="borrarFiltros" wire:loading.class="opacity-50" wire:loading.attr="disabled" wire:target="borrarFiltros">Borrar Filtros</button>
                </div>
            </div>
        </div>
        <div class="col-xl-12">
            <div class="table-responsive">
                <table class="table text-nowrap table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>Categoría</th>
                            <th>Glosa</th>
                            <th>Rut</th>
                            <th>Fecha</th>
                            <th>Clasificación</th>
                            <th>Usuario</th>
                            <!--<th>Acción</th>-->
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bitacoras as $bitacora)
                            <tr scope="row">
                                <td>{{ucwords($bitacora->categoria)}}</td>
                                <td>{{ucwords($bitacora->glosa)}}</td>
                                <td>{{$bitacora->rut}}</td>
                                <td>{{$bitacora->fecha}}</td>
                                <td>{{ucwords($bitacora->clasificacion)}}</td>
                                <td>{{ucwords($bitacora->user->name)}} {{ucwords($bitacora->user->lastname)}}</td>
                                <!--
                                <td>
                                    <button wire:click="formDetalle({{$bitacora->id}})" class="btn btn-success-light" wire:loading.class="opacity-50" wire:loading.attr="disabled">Detalle</button>
                                </td>
                                -->
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @if( $bitacoras->hasPages())
                    <div class="row pt-3">{{ $bitacoras->links() }}</div>
                @endif
            </div>
        </div>
    </div>
@push('js')
<script>
    $(document).ready(function(){
        $('.select-basico-multiple').select2();
    });
</script>
@endpush
</div>