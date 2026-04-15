<div>
    <div class="row mb-4">
        <div class="col-3">
            <label for="identificador" class="form-label">Identificador</label>
            <input type="text" class="form-control" placeholder="Ingresa un identificador" wire:model="identificador">
            @error('identificador')
                <span class="text-danger">{{$message}}</span>
            @enderror
        </div>
        <div class="col-3 pt-4">
            <div class="input-group mt-1">
                <button type="button" class="btn btn-primary-light" wire:click="filtrarMandato">Filtrar</button>
                <button type="button" class="btn btn-secondary-light" wire:click="resetearFiltro">Resetear Filtro</button>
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
                        <th>Tipo</th>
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
                    @if( ($universos->count() > 0) && (!empty($identificador)) )
                        @foreach($universos as $universo)
                            <tr scope="row">
                                <td>{{ucwords($universo->categoria)}}</td>
                                <td>{{$universo->banco_concentrador}}</td>
                                <td>{{$universo->tipo}}</td>
                                <td>{{$universo->convenio }}</td>
                                <td>{{$universo->identificador}}</td>
                                <td>{{$universo->cuenta}}</td>
                                <td>{{$universo->fecha_expira}}</td>
                                <td>{{$universo->tipo_accion}}</td>
                                <td>{{$universo->estado}}</td>
                                <td>{{$universo->fecha_activacion}}</td>
                            </tr>
                            <tr scope="row">
                                <td colspan="2"><strong>Estado Proceso</strong>: {{ucwords($universo->estado_proceso)}}</td>
                                <td colspan="2"><strong>Archivo Proceso</strong>: {{$universo->novedades}}</td>
                                <td colspan="2"><strong>Fecha Actualización</strong>: {{$universo->updated_at}}</td>
                                <td colspan="4">&nbsp;</td>
                            </tr>
                        @endforeach
                    @elseif( ($universos->count() == 0) && (!empty($identificador)) )
                            <tr scope="row">
                                <td colspan="9" class="text-center text-danger fs-6 p-3">
                                    No existen registros para el identificador <strong>{{$identificador}}</strong>
                                </td>
                            </tr>
                    @endif
                </tbody>
            </table>
        </div>        
    </div>
</div>