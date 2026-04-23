<div>
    <div class="row mb-4">
        <div class="col-2">
            <label for="estado" class="form-label">Estado Transbank</label>
            <select class="form-select"  wire:model="estado">
                <option value="">Elegir...</option>
                <option value="INF">Informado</option>
                <option value="VIG">Vigente</option>
            </select>
            @error('estado')
                <span class="text-danger">{{$message}}</span>
            @enderror
        </div>
        <div class="col-2">
            <label for="estado" class="form-label">Estado Proceso</label>
            <select class="form-select"  wire:model="estadoProceso">
                <option value="">Elegir...</option>
                <option value="nuevo">Nuevos</option>
                <option value="eliminado">Eliminados</option>
            </select>
            @error('estado')
                <span class="text-danger">{{$message}}</span>
            @enderror
        </div>   
        <div class="col-2">
            <label for="fechaActivacion" class="form-label">Rango Fecha Actualización</label>
            <div class="input-group">
                <input type="date" class="form-control" wire:model="fechaActualizacionInicio">
                <input type="date" class="form-control" wire:model="fechaActualizacionFin">
            </div>
            @error('fechaActivacionInicio')
                <span class="text-danger">{{$message}}</span>
            @enderror
        </div>             
        <div class="col-2">
            <label for="fechaActivacion" class="form-label">Rango Fecha Activación</label>
            <div class="input-group">
                <input type="date" class="form-control" wire:model="fechaActivacionInicio">
                <input type="date" class="form-control" wire:model="fechaActivacionFin">
            </div>
            @error('fechaActivacionInicio')
                <span class="text-danger">{{$message}}</span>
            @enderror
        </div>   
        <div class="col-3 pt-4">
            <div class="input-group mt-1">
                <button type="button" class="btn btn-primary-light" wire:click="filtrarMandato">Filtrar</button>
                <button type="button" class="btn btn-secondary-light" wire:click="resetearFiltro">Resetear Filtro</button>
                <button type="button" class="btn btn-success-light" wire:click="exportarFiltro">Exportar</button>
            </div>
        </div>
    </div>

    <div class="row">
        @if($totalRegistros > 0)
            <div class="col-12 my-3 text-center">
                <span class="text-success">{{$totalRegistros}} registros</span>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table text-nowrap table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>Categoría</th>
                        <th>Banco</th>
                        <th>Convenio</th>
                        <th>Identificador</th>
                        <th>Cuenta</th>
                        <th>Expira</th>
                        <th>Estado</th>
                        <th>Acción</th>
                        <th>Fecha Activación</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($universos as $universo)
                        <tr scope="row">
                            <td>{{ucwords($universo->categoria)}}</td>
                            <td>{{$universo->banco_concentrador}}</td>
                            <td>{{$universo->convenio }}</td>
                            <td>{{$universo->identificador}}</td>
                            <td>{{$universo->cuenta}}</td>
                            <td>{{$universo->fecha_expira}}</td>
                            <td>{{$universo->tipo_accion}}</td>
                            <td>{{$universo->estado}}</td>
                            <td>{{$universo->fecha_activacion}}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>        
    </div>
</div>
