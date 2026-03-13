<div>
    <div class="row">
        <form wire:submit="exportar">
            <div class="row">
                <div class="col-sm-12 col-md-6 col-xl-2 my-1">
                    <label for="cta_cte" class="form-label">Cuenta Bancaria</label>
                    <select class="form-select" wire:model="cta_cte">
                        <option value="">Todas</option>
                        @foreach($cuentas as $cuenta)
                            <option value="{{$cuenta->cta_cte}}">{{ucwords($cuenta->cta_cte)}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-12 col-md-6 col-xl-2 my-1">
                    <label for="tiempo" class="form-label">Tiempo</label>
                    <select class="form-select" wire:model="tiempo">
                        <option value="">Elegir...</option>
                        <option value="0">Fecha Ingresada</option>
                        <option value="3">Mes anterior</option>
                        <option value="5">Rango de Fechas</option>
                        <option value="1">Últimos 7 días</option>
                        <option value="2">Últimos 30 días</option>
                        <option value="4">Últimos dos meses</option>
                    </select>
                    @error('tiempo')
                        <span class="text-danger">{{$message}}</span>
                    @enderror                    
                </div>
                <div class="col-sm-12 col-md-6 col-xl-2 my-1">
                    <label for="cargo_abono" class="form-label">Cargo/Abono</label>
                    <select class="form-select" wire:model="cargo_abono">
                        <option value="A">Abonos</option>
                        <option value="C">Cargos</option>
                    </select>
                </div>
                <div class="col-sm-12 col-md-6 col-xl-2 my-1">
                    <label for="clasificacion" class="form-label">Clasificación</label>
                    <select class="form-select" wire:model="clasificacion">
                        <option value="">Todos</option>
                        @foreach($clasificaciones as $clasificacion)
                            <option value="{{$clasificacion->clasificacion}}">{{ucwords($clasificacion->clasificacion)}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-12 col-md-6 col-xl-2 my-1">
                    <label for="sucursal_id" class="form-label">Sucursal</label>
                    <select class="form-select" wire:model="sucursal_id">
                        <option value="">Todas</option>
                        @foreach($sucursales as $sucursal)
                            <option value="{{$sucursal->sucursal_id}}">{{ucwords($sucursal->sucursal->titulo)}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-12 col-md-6 col-xl-1 my-1">
                    <input type="submit" class="btn btn-primary mt-4" value=" Buscar " wire:loading.class="opacity-25" wire:loading.attr="disabled" wire:target="exportar">
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12 col-md-6 col-xl-2 my-1">
                    <label for="fecha" class="form-label">Fecha Inicio</label>
                    <input type="date" class="form-control" wire:model="fecha">
                    @error('fecha')
                        <span class="text-danger">{{$message}}</span>
                    @enderror                     
                </div>
                <div class="col-sm-12 col-md-6 col-xl-2 my-1">
                    <label for="fechaFin" class="form-label">Fecha Fin</label>
                    <input type="date" class="form-control" wire:model="fechaFin">
                    @error('fechaFin')
                        <span class="text-danger">{{$message}}</span>
                    @enderror                     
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
