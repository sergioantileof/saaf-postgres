<div class="card custom-card">
    <div class="card-header">
        <div class="card-title">
            Agendar Importación de Archivos para Unificar
        </div>
    </div>
    <div class="card-body">

        <x-jet.msj-sesion />
    
        <div class="pt-3 pb-3 px-4">
            <form wire:submit.prevent="agendaUnificadorProceso">
                <div class="row">
                    <div class="col-6">
                        <div class="row border">
                            <div class="col-12 my-3">
                                <label for="unificadorClienteId" class="form-label">Cliente / Proceso</label>
                                <select class="form-select" wire:model.live="unificadorClienteId">
                                    <option value="">Elegir...</option>
                                    @foreach($unificadoresClientes as $unificadorCliente)
                                    <option value="{{$unificadorCliente->id}}">{{$unificadorCliente->id}} - {{ucwords($unificadorCliente->titulo)}}</option>                                    
                                    @endforeach
                                </select>
                                @error('unificadorClienteId')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-12 my-3">
                                <label for="fecha_entrega" class="form-label">Fecha del Proceso</label>
                                <input type="date" class="form-control" wire:model="fecha_entrega" value="{{old('fecha_entrega')}}">
                                @error('fecha_entrega')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        </div>
                        <br>
                        <br>
                        <h6>Ejecutar en fecha y hora específica</h6>
                        <br>
                        <div class="row border">
                            <div class="col-6 my-3">
                                <label for="fecha_ejecucion" class="form-label">Fecha Ejecución</label>
                                <input type="date" class="form-control" wire:model="fecha_ejecucion" value="{{old('fecha_ejecucion')}}">
                                @error('fecha_ejecucion')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-6 my-3">
                                <label for="hora_ejecucion" class="form-label">Hora Ejecucion</label>
                                <input type="time" class="form-control" wire:model="hora_ejecucion" value="{{old('hora_ejecucion')}}">
                                @error('hora_ejecucion')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="row">
                            @empty(!$unificadoresArchivos)
                            <h6>Archivos Configurados</h6>
                            <p>Sólo podrás seleccionar archivos que tengan campos configurados para leer del archivo.</p>
                                <div class="table-responsive">
                                    <table class="table text-nowrap table-bordered" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>&nbsp;</th>
                                                <th>Id</th>
                                                <th>Título</th>
                                                <th>Formato</th>
                                                <th>Delimitador</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($unificadoresArchivos as $unificadorArchivo)
                                                <tr scope="row">
                                                    <td>
                                                        @if($unificadorArchivo->columnas->count() > 0)
                                                            <input type="checkbox" wire:model="archivosIds" value="{{$unificadorArchivo->id}}">
                                                        @endif
                                                    </td>    
                                                    <td>{{$unificadorArchivo->id}}</td>
                                                    <td>{{ucwords($unificadorArchivo->titulo)}}</td>
                                                    <td>{{$unificadorArchivo->formato}}</td>
                                                    <td>{{ucwords($unificadorArchivo->delimitador)}}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    @error('archivosIds')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>                            
                            @endempty
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-center my-4">
                    <div class="row my-2">
                        <div class="col-4">
                            <button type="submit" class="btn btn-success-light m-1">Agendar Proceso</button>
                        </div>
                        <div class="col-8 d-flex justify-content-end">
                            <a href="{{ route('importador') }}" class="btn btn-secondary-light m-1">Importadores</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    @push('js')
        <script>
            Livewire.on('alerta', function(msj){
                Swal.fire('Mensaje', msj.titulo, msj.icono)
            });
        </script>
    @endpush    
</div>