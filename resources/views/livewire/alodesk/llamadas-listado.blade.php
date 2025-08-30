<div>
    <div class="row my-3">
        <div class="col-sm-6 col-md-6 col-lg-2">
            <button type="button" class="btn btn-primary-light m-2" wire:click="exportarExcel" wire:loading.attr="disabled" wire:target="exportarExcel"><i class="ri-download-2-line"></i> Exportar</button>
        </div>
        @empty(!$idde)
        <div class="col-sm-6 col-md-6 col-lg-2">
            <a href="{{route('bitacoras.show', $idde)}}" class="btn btn-success-light m-2">Ver Bitácora</a>
        </div>
        @endif
    </div>
    <div class="row p-2 border">
        <div class="col-sm-6 col-md-4 col-lg-3 p-1">
            <label for="name" class="form-label">Número</label>
            <input class="form-control" type="number" wire:model.live="numero" placeholder="Número de Teléfono">
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3 p-1">
            <label for="name" class="form-label">Agente</label>
            <select class="form-select" wire:model.live="agenteCall">
                <option value="">Elegir Agente...</option>
                @foreach($agentes as $agente)
                    <option value="{{$agente->cs_agent}}">{{ucwords($agente->cs_agent)}}</option>
                @endforeach
            </select>
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3 p-1">
            <label for="name" class="form-label">Estado</label>
            <select class="form-select" wire:model.live="estado">
                <option value="">Elegir Estado...</option>
                @foreach($estados as $estad)
                    <option value="{{$estad->estado}}">{{$estad->estado}}</option>
                @endforeach
            </select>
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3 p-1">
            <label for="name" class="form-label">Sentido</label>
            <select class="form-select" wire:model.live="sentido">
                <option value="">Elegir Sentido...</option>
                <option value="out">Salida</option>
                <option value="in">Entrada</option>
            </select>
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3 p-1">
            <label for="name" class="form-label">Fecha Inicio</label>
            <input class="form-control" type="date" wire:model.live="fecha">
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3 p-1">
            <label for="name" class="form-label">Fecha Fin</label>
            <input class="form-control" type="date" wire:model.live="fecha_fin">
        </div>
        <div class="col-sm-6 col-md-2 col-lg-3 p-1">
            <label for="name" class="form-label">Registros</label>
            <select class="form-select" wire:model.live="registrosPaginas">
                <option value="10">10</option>
                <option value="20">20</option>
                <option value="30">30</option>
                <option value="50">50</option>
                <option value="100">100</option>
            </select>
        </div>
    </div>

    <div class="row my-3">
        <div class="table-responsive">
            <table class="table text-nowrap table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>Número</th>
                        <th>Agente</th>
                        <th>Fecha / Hora</th>
                        <th>Canal</th>
                        <th>Estado</th>
                        <th class="text-center">Sentido</th>
                        <th class="text-center">Duración (Seg)</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($llamadas as $llamada)
                        <tr scope="row">
                            <td>{{$llamada->callerId}}<br><br>{{$llamada->uniqueid}}</td>
                            <td>{{$llamada->cs_agent}}</td>
                            <td>
                                {{\Carbon\Carbon::parse($llamada->calldate)->format('d-m-Y')}}
                                <br>
                                {{\Carbon\Carbon::parse($llamada->calldate)->format('H:i')}}
                            </td>
                            <td>{{ucwords($llamada->kind)}}</td>
                            <td>{{ucwords($llamada->estado)}}</td>
                            <td class="text-center">{{ucwords($llamada->type)}}</td>
                            <td class="text-center">{{$llamada->callduration}}</td>
                            <td class="text-left">
                                <button type="button" class="btn btn-success-light m-2" wire:click="formBuscarCliente({{$llamada->callerId}})" wire:loading.class="opacity-50" wire:loading.attr="disabled">Detalle</button>                            
                                <button type="button" class="btn btn-secondary-light m-2" wire:click="formReproducirAudio({{$llamada->id}})" wire:loading.class="opacity-50" wire:loading.attr="disabled">Audio</button>
                                
                                @can('campañas.auditorias.llamados')
                                    @if(($llamada->auditada == '0') && ($llamada->callduration > 0))
                                        <button type="button" class="btn btn-danger-light m-2" wire:click="formAuditoriaLlamado({{$llamada->id}})" wire:loading.class="opacity-50" wire:loading.attr="disabled">Auditar</button>
                                    @endif
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if( $llamadas->hasPages())
            <div class="row pt-3">{{ $llamadas->links() }}</div>
        @endif
    </div>

    <div wire:ignore.self class="modal fade" id="formBuscarClienteModal" tabindex="-1" aria-labelledby="formBuscarClienteModalLabel" aria-hidden="true" role="dialog">
        <div class="modal-dialog modal-xl" role="document" style="width: 100%;">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formBuscarClienteModalLabel">
                        Información Asociada al Número: <span class="text-success">{{$numeroBuscado}}</span>
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">

                        <h6>Cliente</h6>

                        @if(!empty($cliente))
                            <div class="col-11 m-3">
                                <table class="table table-bordered text-nowrap" style="width:100%">
                                    <thead>
                                        <tr class="bg-light">
                                            <th>Id</th>
                                            <th>Nombres</th>
                                            <th>Apellidos</th>
                                            <th>Rut</th>
                                            <th>Dv</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>{{$cliente->id}}</td>
                                            <td>{{$cliente->nombres}}</td>
                                            <td>{{$cliente->apellidos}}</td>
                                            <td>{{$cliente->rut}}</td>
                                            <td>{{$cliente->dv}}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p>No existe información del cliente</p>
                        @endif

                        <h6>Contacto</h6>

                        @if(!empty($contacto))
                            <div class="col-11 m-3">
                                <table class="table table-bordered text-nowrap" style="width:100%">
                                    <thead>
                                        <tr class="bg-light">
                                            <th>Id</th>
                                            <th>Código</th>
                                            <th>Nombre</th>
                                            <th>Valor</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>{{$contacto->id}}</td>
                                            <td>{{$contacto->codigo}}</td>
                                            <td>{{$contacto->nombre}}</td>
                                            <td>{{$contacto->valor}}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p>No existe información de contactos</p>
                        @endif

                        <h6>Campañas</h6>

                        @if(!empty($deudas))
                        <div class="col-11 m-3">
                            <table class="table table-bordered text-nowrap" style="width:100%">
                                <thead>
                                    <tr class="bg-light">
                                        <th>Id</th>
                                        <th>Póliza</th>
                                        <th>Rut</th>
                                        <th>Razón Social</th>
                                        <th>Medio Pago</th>
                                        <th>Estado</th>
                                        <th>Detalle</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($deudas as $deuda)
                                        <tr>
                                            <td>{{$deuda->id}}</td>
                                            <td>{{$deuda->poliza}}</td>
                                            <td>{{$deuda->rut}}</td>
                                            <td>{{$deuda->razon_social}}</td>
                                            <td>{{$deuda->agrupador_1}}</td>
                                            <td>{{ucwords($deuda->estado)}}</td>
                                            <td><a target="_blank" href="{{route('bitacoras.show', $deuda->id)}}" class="btn btn-success-light m-1" wire:loading.class="opacity-50" wire:loading.attr="disabled">Bitácoras</a></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @else
                            <p>No existe información de campañas</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="formReproducirAudioModal" tabindex="-1" aria-labelledby="formReproducirAudioModalLabel" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formReproducirAudioModalLabel">
                        Audio LLamada: <span class="text-success">{{$idLlamada}}</span>
                    </h6>
                    <button id="btnCerrarGrabacion" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row m-1 p-3">
                        <div class="col-6">
                            <label for="name" class="form-label">Id Llamada</label>
                            <br>
                            {{$uniqueId}}
                        </div>
                        <div class="col-6">
                            <label for="name" class="form-label">Número</label>
                            <br>
                            {{$number}}
                        </div>
                    </div>
                    <div class="row m-1 p-3">
                        <div class="col-6">
                            <label for="name" class="form-label">Tipo Llamada</label>
                            <br>
                            {{ucwords($type)}}
                        </div>
                        <div class="col-6">
                            <label for="name" class="form-label">Fecha Llamada</label>
                            <br>
                            {{\Carbon\Carbon::parse($calldate)->format('d-m-Y H:i')}}
                        </div>
                    </div>
                    <div class="row m-4">
                        {!! $resultadoBase64 !!}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="formAuditarLlamadaModal" tabindex="-1" aria-labelledby="formAuditarLlamadaModalLabel" role="dialog">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formAuditarLlamadaModalLabel">
                        Auditar LLamada: <span class="text-success">{{$idLlamada}}</span>
                    </h6>
                    <button id="btnCerrarGrabacion" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row m-1 p-3">
                        <div class="col-3">
                            <label for="name" class="form-label">Id Llamada</label>
                            <br>
                            {{$uniqueId}}
                        </div>
                        <div class="col-3">
                            <label for="name" class="form-label">Número</label>
                            <br>
                            {{$number}}
                        </div>
                        <div class="col-3">
                            <label for="name" class="form-label">Tipo Llamada</label>
                            <br>
                            {{ucwords($type)}}
                        </div>
                        <div class="col-3">
                            <label for="name" class="form-label">Fecha Llamada</label>
                            <br>
                            {{\Carbon\Carbon::parse($calldate)->format('d-m-Y H:i')}}
                        </div>
                    </div>
                    <div class="row m-4">
                        <div class="col-12 text-center">
                            {!! $audioResultadoBase64 !!}
                        </div>
                    </div>

                    <form wire:submit="createAuditoria">
                        <div class="row m-4 border">
                            <h6 class="p-4">Conceptos a auditar</h6>
                            <table class="table text-nowrap table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Título</th>
                                        <th>Tipo Valor</th>
                                        <th>Observación</th>
                                    </tr>
                                </thead>
                                @empty(!$auditoriasConceptos)
                                    <tbody>
                                        @foreach($auditoriasConceptos as $a => $auditoriaConcepto)
                                            <tr scope="row">
                                                <td>
                                                    {{ucwords($auditoriaConcepto->titulo)}}
                                                    <input type="hidden" class="form-control" wire:model="idConcepto.{{$a}}">
                                                    @error('idConcepto.'.$a)
                                                        <span class="text-danger">{{$message}}</span>
                                                    @enderror
                                                </td>
                                                <td>
                                                    @php
                                                    if(!empty($auditoriaConcepto->valores))
                                                    {
                                                        $matrices = explode(",", $auditoriaConcepto->valores);
                                                    }else{
                                                        $matrices = [];
                                                    }
                                                    @endphp
                                                    @if($auditoriaConcepto->tipo_valor == 'unitario' || $auditoriaConcepto->tipo_valor == 'multiple')
                                                        <select class="form-select" wire:model="valor.{{$a}}" required>
                                                            <option value="">Elegir...</option>
                                                            @foreach($matrices as $valor)
                                                            <option value="{{trim($valor)}}">{{ucwords(trim($valor))}}</option>
                                                            @endforeach
                                                        </select>
                                                    @elseif($auditoriaConcepto->tipo_valor == 'text')
                                                        <input type="text" class="form-control" wire:model="valor.{{$a}}" required>
                                                    @endif
                                                    @error('valor.'.$a)
                                                        <span class="text-danger">{{$message}}</span>
                                                    @enderror
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control" wire:model="observacion.{{$a}}">
                                                    @error('observacion.'.$a)
                                                        <span class="text-danger">{{$message}}</span>
                                                    @enderror
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                @endempty
                            </table>
                        </div>
                        <div class="modal-footer m-4 border">
                            <button type="button" class="btn btn-secondary-light m-2" data-bs-dismiss="modal">Cerrar</button>
                            <button type="submit" class="btn btn-primary-light m-2"  wire:loading.attr="disabled" wire:target="createAuditoria" >Guardar</button>
                        </div>                        
                    </form>

                </div>
            </div>
        </div>
    </div>    
@push('js')
    <script>
        $(document).ready(function(){
            $("#btnCerrarGrabacion").on("click", function(){
                document.getElementById("grabacion").remove();
            });
        });
/*
        document.addEventListener('click', function(event){
            const modal = document.getElementById('formReproducirAudioModal'); // Reemplaza 'tu-modal-id' con el ID de tu modal
            const modal2 = document.getElementById('formAuditarLlamadaModal');
            
            if (!event.target.closest('#formReproducirAudioModal') || !event.target.closest('#formAuditarLlamadaModal')) {
                var elemento = document.getElementById("grabacion");
                if(elemento)
                {
                    document.getElementById("grabacion").remove();
                }
            }
        });
*/
   

        Livewire.on('removerGrabacion', function(msj){
            document.getElementById("grabacion").remove();
        });

        Livewire.on('alerta', function(msj){
            Swal.fire('Mensaje', msj.titulo, msj.icono)
        });

        Livewire.on('modal', function(msj){
            $('#'+msj.id).modal(msj.estado);
        });


    </script>
@endpush
</div>