<div>
    <div class="card custom-card">
        <x-jet.msj-sesion />
        <div class="row">
            <div class="col-xl-7">
                <div class="pt-4 pb-8 px-4">
                    <form wire:submit.prevent="agendarProceso">
                        <div class="row mb-3">
                            <div class="col-sm-12 col-md-12 col-xl-12">
                                <label for="cobroId" class="form-label">Nómina</label>
                                <select class="form-control" wire:model.live="cobroId">
                                    <option value="">Elegir...</option>
                                    @foreach($cobros as $cobro)
                                        <option value="{{$cobro->id}}" @selected($cobro->id == old('cobro_id'))>{{ucwords($cobro->titulo)}}</option>
                                    @endforeach
                                </select>
                                @error('cobroId')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror                                    
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-12 col-md-12 col-xl-12">
                                <label for="archivo" class="form-label">Archivo</label>
                                <input type="text" wire:model="archivo" accept="csv, xlsx" class="form-control" value="{{old('archivo')}}">
                                @error('archivo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="my-3">
                            <a href="{{ route('importador') }}" class="btn btn-secondary-light">Listado</a>
                            <button type="button" class="btn btn-primary-light" wire:click="agendarProceso" wire:loading.attr="disabled" wire:target="agendarProceso" {{$disabledButton}}>Agendar Proceso</button>
                        </div>
                    </form>
                </div>
                <div class="p-4">
                    <p>Para importar la respuesta de recaudación deben estar configurados los campos del archivo como llaves de filtro y los campos a actualizar.</p>
                    <p>Selecciona la nómina para visualizar la configuración existente.</p>
                </div>                
            </div>
            <div class="col-xl-5">
                <div class="pt-4 pb-8 px-4">
                    @empty(!$columnasKeys)
                        <div class="col-xl-12 my-4">
                            <h6>Campos para llave de actualización</h6>
                            <div class="table-responsive">
                                <table class="table text-nowrap table-bordered" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>Id</th>
                                            <th>Nombre</th>
                                            <th>Título</th>
                                            <th>Key</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($columnasKeys as $columnaKey)
                                            <tr scope="row">
                                                <td>{{$columnaKey->id}}</td>
                                                <td>{{$columnaKey->nombre}}</td>
                                                <td>{{ucwords($columnaKey->titulo)}}</td>
                                                <td>{{ucwords($columnaKey->key_cuadratura)}}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @else
                         <h6 class="my-3">No existen campos para llave de actualización</h6>
                    @endempty

                    @empty(!$columnas)
                        <div class="col-xl-12 my-4">
                            <h6>Campos para actualización</h6>
                            <div class="table-responsive">
                                <table class="table text-nowrap table-bordered" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>Id</th>
                                            <th>Nombre</th>
                                            <th>Título</th>
                                            <th>Key</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($columnas as $columna)
                                            <tr scope="row">
                                                <td>{{$columna->id}}</td>
                                                <td>{{$columna->nombre}}</td>
                                                <td>{{ucwords($columna->titulo)}}</td>
                                                <td>{{ucwords($columna->key_cuadratura)}}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @else
                         <h6 class="my-3">No existen campos para actualización</h6>                        
                    @endempty
                </div>
            </div>
        </div>
    </div>
@push('js')
<script>
    Livewire.on('alerta', function(msj){
        Swal.fire('Mensaje', msj.titulo, 'info')
    });
</script>
@endpush    
</div>
