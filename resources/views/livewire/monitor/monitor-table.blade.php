<div @if ($existenEnProceso) wire:poll.10s @endif>
    <div class="row">
        <div class="col-12 my-3">
            <div class="row">
                <div class="col-sm-12 col-md-4 col-xl-2 p-2">
                    <label for="proceso" class="form-label">Proceso</label>
                    <select class="form-select" wire:model.live="proceso" wire:loading.class="opacity-50" wire:loading.attr="disabled">
                        <option value="" selected>Elegir proceso...</option>
                        @foreach($procesos as $proceso)
                        <option value="{{ $proceso->proceso }}">{{ $proceso->proceso }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-12 col-md-4 col-xl-2 p-2">
                    <label for="nomina" class="form-label">Nómina</label>
                    <select class="form-select" wire:model.live="nomina" wire:loading.class="opacity-50" wire:loading.attr="disabled">
                        <option value="" selected>Elegir nómina...</option>
                        @foreach($nominas as $nomina)
                        <option value="{{$nomina->id}}">{{$nomina->id}} - {{ucwords($nomina->titulo)}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-12 col-md-4 col-xl-2 p-2">
                    <label for="fecha" class="form-label">Fecha</label>
                    <input type="date" class="form-control" wire:model.live="fecha" wire:loading.class="opacity-50" wire:loading.attr="disabled">
                </div>         
                <div class="col-sm-12 col-md-4 col-xl-2 p-2">
                    <label for="estado_id" class="form-label">Estado</label>
                    <select class="form-select" wire:model.live="estado_id" wire:loading.class="opacity-50" wire:loading.attr="disabled">
                        <option value="" selected>Elegir estado...</option>
                        @foreach($estados as $estado)
                        <option value="{{$estado->id}}">{{ucwords($estado->titulo)}}</option>
                        @endforeach
                    </select>
                </div>                       
                <div class="col-sm-12 col-md-12 col-xl-2 p-2">
                    <div class="form-label">&nbsp;</div>
                    <button type="button" class="btn btn-primary-light m-2" wire:click="actualizar" wire:loading.class="opacity-50" wire:loading.attr="disabled">Actualizar</button>
                   <button type="button" class="btn btn-secondary-light m-2" wire:click="borrarFiltros" wire:loading.class="opacity-50" wire:loading.attr="disabled">Borrar Fiiltros</button>
                </div>                
            </div>
        </div>
    </div>
    <div class="row">
        <div class="table-responsive">
            <table class="table text-nowrap table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Proceso</th>
                        <th>Nómina / Subnómina</th>
                        <th>Fecha</th>
                        <th>Archivo / Título</th>
                        <th>Período</th>
                        <th>Fecha Entrega</th>
                        <th>Estado</th>
                        <th>Inicio</th>
                        <th>Fin</th>
                        <th>Usuario</th>
                        <th>&nbsp;</th>
                    </tr>
                </thead>
                @empty(!$agendas)
                    <tbody>
                        @foreach($agendas as $agenda)
                            <tr scope="row">
                                <td>{{$agenda->id}}</td>
                                <td>{{ $agenda->proceso }}</td>
                                <td>
                                    @if(!empty($agenda->nomina))
                                    {{ucwords($agenda->nomina->id)}} - {{ucwords($agenda->nomina->titulo)}}
                                    @endif
                                    @if(!empty($agenda->subnomina->id))
                                        <br>
                                        <br>
                                        {{$agenda->subnomina->id}} - {{$agenda->subnomina->archivo}}
                                    @endif
                                </td>
                                <td>{{ $agenda->fecha }}</td>
                                <td>{{ $agenda->archivo }}</td>
                                <td>{{ $agenda->periodo }}</td>
                                <td>{{ $agenda->fecha_entrega }}</td>
                                <td class="text-center">
                                    {{ ucwords($agenda->estado->titulo) }}
                                    @can('monitor.procesos.aprobacion')
                                        @if($agenda->estado->id == 4)
                                            <br>
                                            <br>
                                            <button onclick="fn_cambioEstadoProceso({{$agenda->id}}, 1, 'proceso aprobado por')" class="btn btn-teal-light m-2">Autorizar</button>
                                            <button onclick="fn_cambioEstadoProceso({{$agenda->id}}, 12, 'proceso anulado por')" class="btn btn-danger-light m-2">Anular</button>
                                        @elseif($agenda->estado->id == 17)
                                            <br>
                                            <button onclick="fn_cambioEstadoProceso({{$agenda->id}}, 1, 'proceso reagendado por')" class="btn btn-teal-light m-2">Reagendar</button>
                                        @elseif($agenda->estado->id == 1)
                                            <br>
                                            <button onclick="fn_cambioEstadoProceso({{$agenda->id}}, 12, 'proceso anulado por')" class="btn btn-danger-light m-2">Anular Ejecución</button>                                            
                                        @endif
                                    @endcan
                                </td>
                                <td>
                                    {{$agenda->created_at->format('Y-m-d')}}
                                    <br><br>
                                    {{$agenda->created_at->format('H:i:s')}}
                                </td>
                                <td>
                                    {{$agenda->updated_at->format('Y-m-d')}}
                                    <br><br>
                                    {{$agenda->updated_at->format('H:i:s')}}
                                </td>
                                <td>{{ ucwords($agenda->user->name.' '.$agenda->user->lastname) }}</td>
                                <td>
                                    @if(count($agenda->agenda_detalles) > 0)
                                        <button class="btn btn-success-light m-1" type="button" wire:click="verDetalle({{$agenda->id}})">Detalle</button>
                                    @endif
                                </td>
                            </tr>
                            @if(!empty($agenda->parametro1) || !empty($agenda->parametro2) || !empty($agenda->parametro3))
                                <tr scope="row" class="bg-light border-top">
                                    <td colspan="4" class="text-wrap">
                                        @if(!empty($agenda->parametro1))
                                            Parámetro 1:
                                            <br>
                                            <br>
                                            <strong>{{$agenda->parametro1}}</strong>
                                        @endif
                                    </td>
                                    <td colspan="4" class="text-wrap">
                                        @if(!empty($agenda->parametro2))
                                            Parámetro 2: 
                                            <br>
                                            <br>
                                            <strong>{{$agenda->parametro2}}</strong>
                                        @endif
                                    </td>
                                    <td colspan="4" class="text-wrap">
                                        @if(!empty($agenda->parametro3))
                                            Parámetro 3:
                                            <br>
                                            <br>
                                            <strong>{{$agenda->parametro3}}</strong>
                                        @endif
                                    </td>
                                </tr>
                            @endif
                            @empty(!$agenda->matriz)
                                <tr scope="row" class="bg-light border-top">
                                    <td colspan="12" class="text-wrap">
                                        @foreach(json_decode($agenda->matriz) as $key => $matriz)
                                            {{ucwords(preg_replace('/(?<!^)([A-Z])/', ' $1', $key))}}
                                            <strong>
                                                : &nbsp;&nbsp;{!! stripslashes(str_replace(["[","]", "\"", ","], ["","",""," "], json_encode($matriz))) !!}
                                            </strong>
                                            <br> 
                                        @endforeach
                                    </td>
                                </tr>
                            @endempty
                            <tr scope="row" class="bg-light border-top">
                                <td colspan="12" class="text-wrap">{!! \App\Support\HtmlSeguro::limpiar($agenda->observacion) !!}</td>
                            </tr>
                        @endforeach
                    </tbody>
                @endempty
            </table>
        </div>
    </div>
   
    <div wire:ignore.self class="modal fade" id="formMostrarDetalleProcesoModal" tabindex="-1" aria-labelledby="formMostrarDetalleProcesoModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formMostrarDetalleProcesoModalLabel">
                        Detalle Proceso
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table text-nowrap table-bordered overflow-x" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Estado Id</th>
                                    <th>Título</th>
                                    <th>Mensaje</th>
                                    <th>Categoría</th>
                                    <th>Fecha</th>
                                </tr>
                            </thead>
                            @empty(!$detalles)
                                <tbody>
                                    @foreach($detalles as $agendaDetalle)
                                        <tr scope="row">
                                            <td>{{$agendaDetalle->estado_id}}</td>
                                            <td>{{ucwords($agendaDetalle->titulo)}}</td>
                                            <td class="text-wrap">{!! \App\Support\HtmlSeguro::limpiar($agendaDetalle->mensaje) !!}</td>
                                            <td>{{ucwords($agendaDetalle->categoria)}}</td>
                                            <td>{{$agendaDetalle->created_at}}</td>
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
@push('js')
    <script>
        Livewire.on('abrir-modal', function(msj){
            $('#formMostrarDetalleProcesoModal').modal('show');
        });
        Livewire.on('cerrar-modal', function(msj){
            $('#formMostrarDetalleProcesoModal').modal('hide');
        });
        function fn_cambioEstadoProceso(id, estado, observacion)
        {
            Swal.fire({
                icon: "warning",
                title: "Estás seguro que deseas cambiar el estado?",
                showCancelButton: true,
                confirmButtonText: "Si, confirmo",
                customClass: {
                    confirmButton: "btn btn-success-light m-2",
                    cancelButton: "btn btn-danger-light m-2",
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    @this.cambioEstadoProceso(id, estado, observacion);
                }
            });
        }
        Livewire.on('alerta', function(msj){
            Swal.fire('Mensaje', msj.titulo, msj.icono)
        });

    </script>
@endpush
</div>