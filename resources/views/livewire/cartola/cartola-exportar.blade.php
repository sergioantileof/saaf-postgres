<div>
    <div class="row">
        <form wire:submit="exportar">
            <div class="row">
                <div class="col-sm-12 col-md-6 col-xl-3 my-1">
                    <label for="cta_cte" class="form-label">Cuenta Bancaria</label>
                    <select class="form-select" wire:model="cta_cte">
                        <option value="">Todas</option>
                        @foreach($cuentas as $cuenta)
                            <option value="{{$cuenta->cta_cte}}">{{ucwords($cuenta->cta_cte)}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-12 col-md-6 col-xl-2 my-1">
                    <label for="cargo_abono" class="form-label">Cargo/Abono</label>
                    <select class="form-select" wire:model="cargo_abono">
                        <option value="A">Abonos</option>
                        <option value="C">Cargos</option>
                    </select>
                </div>
                <div class="col-sm-12 col-md-6 col-xl-3 my-1">
                    <label for="clasificacion" class="form-label">Clasificación</label>
                    <select class="form-select" wire:model="clasificacion">
                        <option value="">Todos</option>
                        @foreach($clasificaciones as $clasificacion)
                            <option value="{{$clasificacion->clasificacion}}">{{ucwords($clasificacion->clasificacion)}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-12 col-md-6 col-xl-2 my-1">
                    <label for="fecha" class="form-label">Fecha</label>
                    <input type="date" class="form-control" wire:model="fecha">
                </div>
                <div class="col-sm-12 col-md-6 col-xl-2 my-1">
                    <input type="submit" class="btn btn-primary mt-4" value=" Buscar " wire:loading.class="opacity-25" wire:loading.attr="disabled" wire:target="exportar">
                </div>
            </div> 
        </form>
    </div> 
    <div wire:loading wire:target="exportar" class="row">
        <div class="timeline-loadmore-container1 my-2">
            <button class="btn btn-info-transparent btn-loader mx-auto">
                <span class="me-2">Loading</span>
                <span class="loading"><i class="ri-loader-4-line fs-16"></i></span>
            </button>
         </div>
    </div>
</div>
