<div class="card custom-card">
    <div class="card-header">
        <div class="card-title">
            Agendar Exportación Reporte Seguros
        </div>
    </div>
    <div class="card-body">
        <x-jet.msj-sesion />
        <div class="pt-3 pb-3 px-4">
            <form wire:submit.prevent="agendarProceso">
                <div class="row">
                    <div class="col-12 p-2 m-1 border">
                        <div class="row">
                            <div class="col-2">
                                <label for="nominaIds" class="form-label">
                                    Nóminas
                                    @if(count($nominaIds) > 0)
                                        : <span class="text-success">{{count($nominaIds)}} seleccionada(s)</span>
                                    @endif
                                </label>
                                <br>
                                <button type="button" class="btn btn-primary-light" data-bs-toggle="modal" data-bs-target="#selectNominasModal">Seleccionar Nóminas</button>
                                <div wire:ignore.self class="modal fade" id="selectNominasModal" tabindex="-1" aria-labelledby="selectNominasModalLabel" data-bs-keyboard="false" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h6 class="modal-title" id="selectNominasModalLabel">
                                                    Nóminas
                                                </h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="table-responsive">
                                                    <table class="table text-nowrap table-striped table-bordered" style="width:100%">
                                                        <thead>
                                                            <tr>
                                                                <th scope="col" class="sticky-top">
                                                                    <button type="button" class="btn btn-secondary-light" wire:click="seleccionarNomimas">
                                                                        @if($seleccionarNomima == 1)
                                                                            Seleccionar Todos
                                                                        @elseif($seleccionarNomima == 2)
                                                                            Desmarcar Todos
                                                                        @endif
                                                                    </button>
                                                                </th>
                                                                <th scope="col" class="sticky-top">Id</th>
                                                                <th scope="col" class="sticky-top">Título</th>
                                                            </tr>
                                                        </thead>
                                                        @empty(!$nominas)
                                                            <tbody>
                                                                @foreach($nominas as $nomina)
                                                                    <tr scope="row">
                                                                        <td>
                                                                            <input class="form-check-input" type="checkbox" value="{{$nomina->id}}" wire:model.live="nominaIds">
                                                                        </td>
                                                                        <td>{{ucwords($nomina->id)}}</td>
                                                                        <td>{{ucwords($nomina->titulo)}}</td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        @endempty
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                @error('nominaIds')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-2">
                                <label for="corredoresRuts" class="form-label">
                                    Corredores
                                    @if(count($corredoresRuts) > 0)
                                        : <span class="text-success">{{count($corredoresRuts)}} seleccionada(s)</span>
                                    @endif
                                </label>
                                <br>
                                <button type="button" class="btn btn-primary-light" data-bs-toggle="modal" data-bs-target="#selectCorredoresModal">Seleccionar Corredores</button>
                                <div wire:ignore.self class="modal fade" id="selectCorredoresModal" tabindex="-1" aria-labelledby="selectCorredoresModalLabel" data-bs-keyboard="false" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h6 class="modal-title" id="selectCorredoresModalLabel">
                                                    Corredores
                                                </h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="table-responsive">
                                                    <table class="table text-nowrap table-striped table-bordered" style="width:100%">
                                                        <thead>
                                                            <tr>
                                                                <th scope="col" class="sticky-top">
                                                                    <button type="button" class="btn btn-secondary-light" wire:click="seleccionarCorredores">
                                                                        @if($seleccionarCorredor == 1)
                                                                            Seleccionar Todos
                                                                        @elseif($seleccionarCorredor == 2)
                                                                            Desmarcar Todos
                                                                        @endif
                                                                    </button>
                                                                </th>
                                                                <th>Rut</th>
                                                                <th>Razón Social</th>
                                                            </tr>
                                                        </thead>
                                                        @empty(!$corredores)
                                                            <tbody>
                                                                @foreach($corredores as $corredor)
                                                                    <tr scope="row">
                                                                        <td>
                                                                            <input class="form-check-input" type="checkbox" value="{{$corredor->intermediario_rut}}" wire:model.live="corredoresRuts">
                                                                        </td>
                                                                        <td>{{ucwords($corredor->intermediario_rut)}}</td>
                                                                        <td>{{ucwords($corredor->intermediario_nombre)}}</td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        @endempty
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                @error('corredoresRuts')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-2">
                                <label for="periodos" class="form-label">
                                    Períodos
                                    @if(count($periodos) > 0)
                                        : <span class="text-success">{{count($periodos)}} seleccionada(s)</span>
                                    @endif
                                </label>
                                <br>
                                <button type="button" class="btn btn-primary-light" data-bs-toggle="modal" data-bs-target="#selectPeriodosModal">Seleccionar Períodos</button>
                                <div wire:ignore.self class="modal fade" id="selectPeriodosModal" tabindex="-1" aria-labelledby="selectPeriodosModalLabel" data-bs-keyboard="false" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h6 class="modal-title" id="selectPeriodosModalLabel">
                                                    Períodos
                                                </h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="row">
                                                <div class="table-responsive">
                                                    <table class="table text-nowrap table-striped table-bordered" style="width:100%">
                                                        <thead>
                                                            <tr>
                                                                <th scope="col" class="sticky-top">
                                                                    <button type="button" class="btn btn-secondary-light" wire:click="seleccionarPeriodos">
                                                                        @if($seleccionarPeriodo == 1)
                                                                            Seleccionar Todos
                                                                        @elseif($seleccionarPeriodo == 2)
                                                                            Desmarcar Todos
                                                                        @endif
                                                                    </button>
                                                                </th>
                                                                <th>Período</th>
                                                            </tr>
                                                        </thead>
                                                        @empty(!$subnominas)
                                                            <tbody>
                                                                @foreach($subnominas as $subnomina)
                                                                    <tr scope="row">
                                                                        <td>
                                                                            <input class="form-check-input" type="checkbox" value="{{$subnomina->periodo}}" wire:model.live="periodos">
                                                                        </td>
                                                                        <td>{{ucwords($subnomina->periodo)}}</td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        @endempty
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                @error('periodos')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div> 
                            <div class="col-2">
                                <label for="anios" class="form-label">Año</label>
                                <div class="row">
                                    <div class="col-12">
                                        <input type="number" class="form-control" wire:model="anios">
                                    </div>
                                </div>
                                @error('anios')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>                                                                                   
                        </div>
                        <br>
                        <br>
                    </div>
                    <div class="col-12 p-2 m-1 border">
                        <h6>Ejecutar en fecha y hora específica</h6>
                        <br>
                        <div class="row">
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