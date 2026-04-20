<div>
    <!-- Start:: row-4 -->
    <div class="row">
        <div class="col-xl-12">

            <x-jet.msj-sesion />

            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">
                            <a href="{{ route('cobros', [$empresa_id]) }}" class="btn  btn-primary">Nóminas</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="file-export" class="table table-bordered text-nowrap" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Período</th>
                                    <th>Archivo</th>
                                    <th>Cantidad</th>
                                    <th>Total</th>
                                    <th>Asegurados</th>
                                    <th>Pólizas</th>
                                    <th>Empresas</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($subnominas as $subnomina)
                                <tr>
                                    <td>{{$subnomina->periodo}}</td>
                                    <td>{{$subnomina->archivo}}</td>
                                    <td>{{number_format($subnomina->cantidad, 0, ',', '.')}}</td>
                                    <td>{{number_format($subnomina->total, 0, ',', '.')}}</td>
                                    <td>{{number_format($subnomina->asegurados, 0, ',', '.')}}</td>
                                    <td>{{number_format($subnomina->polizas, 0, ',', '.')}}</td>
                                    <td>{{number_format($subnomina->empresas, 0, ',', '.')}}</td>
                                    <td>{{ucwords($subnomina->estado->titulo)}}</td>
                                    <td>
                                        @can('nominas.subnominas.proceso.api.personas')
                                            <button class="btn btn-warning-light m-2" wire:click="formPoblarDatos({{$subnomina->id}})">Poblar Datos</button>
                                        @endcan

                                        @can('nominas.subnominas.ver.debitos')
                                            @if($subnomina->nomina->recauda == 1)
                                                <a href="{{ route('subnominas.debitos', [$subnomina->id]) }}" class="btn btn-primary-light m-2">Ver Detalle</a>
                                            @elseif($subnomina->nomina->recauda == 0)
                                                <a href="{{ route('deudas', [$subnomina->nomina->id, '&idSub='.$subnomina->id]) }}" class="btn btn-primary-light m-2">Ver Detalle</a>
                                            @endif
                                        @endcan

                                        @can('nominas.subnominas.detalle.comparacion')
                                            <a href="{{ route('subnominas.comparacion', [$subnomina->id]) }}" class="btn btn-success-light m-2">Ver Comparación</a>
                                        @endcan

                                        @can('nominas.subnominas.editar')
                                            <button type="button" class="btn btn-secondary-light m-2" wire:click="formEditar({{$subnomina->id}})">Editar</button>
                                        @endcan

                                        @can('nominas.subnominas.eliminar')
                                            @if($subnomina->estado->id == '1')
                                                <button type="button" class="btn btn-danger-light m-2" wire:click="formEliminar({{$subnomina->id}})">Eliminar</button>
                                            @endif
                                        @endcan                                        

                                        @can('nominas.subnominas.generar.archivos')
                                            @if($nomina->categoria == 'empresa' || $nomina->categoria == 'empresa-apv')
                                                @if( $periodoActual === \Carbon\Carbon::parse($subnomina->periodo)->format('Y-m'))
                                                    <form method="POST" id="formularioGenerarArchivos_{{$subnomina->id}}" action="{{ route('deudas.archivo.generar') }}">
                                                        @csrf
                                                        <input type="hidden" name="atributoNombreArchivo" value="{{$atributoNombreArchivo}}">
                                                        <input type="hidden" name="rutaAlmacenamiento" value="{{$rutaAlmacenamiento}}">
                                                        <input type="hidden" name="idDiscoAlmacenamiento" value="{{$idDiscoAlmacenamiento}}">
                                                        <input type="hidden" name="rutaAlmacenamientoServer" value="{{$rutaAlmacenamientoServer}}">
                                                        <input type="hidden" name="idDiscoAlmacenamientoServer" value="{{$idDiscoAlmacenamientoServer}}">
                                                        <input type="hidden" name="tratamientoArchivo" value="{{$tratamientoArchivo}}">
                                                        <input type="hidden" name="subnomina_id" value="{{ $subnomina->id }}" />
                                                        <input type="hidden" name="cobro_id" value="{{ $subnomina->cobro_id }}" />
                                                        <input type="hidden" name="periodo" value="{{ $subnomina->periodo }}" />
                                                        <button type="submit" id="{{$subnomina->id}}"  class="btn btn-warning-light m-2 generarArchivos">Generar Archivos</button>
                                                    </form>
                                                @endif
                                            @endif                                            
                                        @endcan

                                        @can('nominas.subnominas.generar.envio.emails')
                                            @if(($nomina->categoria == 'empresa' || $nomina->categoria == 'empresa-apv') && $nomina->email_empresa == 1)

                                                @if( $periodoActual ===  \Carbon\Carbon::parse($subnomina->periodo)->format('Y-m'))
                                                    <form method="POST" id="formularioEnviarEmails_{{$subnomina->id}}" action="{{route('agenda.envio.emails.empleador.proceso', [true, $subnomina->cobro_id, $subnomina->periodo]) }}">
                                                        @csrf
                                                        <input type="hidden" name="atributoNombreArchivo" value="{{$atributoNombreArchivo}}">
                                                        <input type="hidden" name="tratamientoArchivo" value="{{$tratamientoArchivo}}">
                                                        <input type="hidden" name="senderEmail" value="{{$senderEmail}}">
                                                        <input type="hidden" name="senderName" value="{{$senderName}}">
                                                        <input type="hidden" name="replyToEmail" value="{{$replyToEmail}}">
                                                        <input type="hidden" name="replyToName" value="{{$replyToName}}">
                                                        <input type="hidden" name="idTemplateEnvio" value="{{$idTemplateEnvio}}">
                                                        <input type="hidden" name="rutaAlmacenamientoServer" value="{{$rutaAlmacenamientoServer}}">
                                                        <input type="hidden" name="idDiscoAlmacenamientoServer" value="{{$idDiscoAlmacenamientoServer}}">                                                        
                                                        <input type="hidden" name="tagsEmail" value="{{$tagsEmail}}">
                                                        <input type="hidden" name="asuntoEmail" value="{{$asuntoEmail}}">
                                                        <input type="hidden" name="subnomina_id" value="{{$subnomina->id}}">
                                                        <input type="hidden" name="cobro_id" value="{{$subnomina->cobro_id}}">
                                                        <input type="hidden" name="periodo" value="{{$subnomina->periodo}}">
                                                        <button type="submit" id="{{$subnomina->id}}" class="btn btn-teal-light m-2 enviarEmails">Enviar Emails</button>
                                                    </form>
                                                @endif

                                            @elseif($nomina->categoria == 'campaña' && $nomina->email_cliente == 1 && $nomina->email_cliente_tipo == 'template único')

                                                @if( $periodoActual ===  \Carbon\Carbon::parse($subnomina->periodo)->format('Y-m'))
                                                    <form method="POST" id="formularioEnviarEmails_{{$subnomina->id}}" action="{{ route('comunicaciones.email.procesar.campana') }}">
                                                        @csrf
                                                        <input type="hidden" name="categoria" value="{{ $subnomina->nomina->categoria }}" />
                                                        <input type="hidden" name="email_cliente_tipo" value="{{ $subnomina->nomina->email_cliente_tipo }}" />
                                                        <input type="hidden" name="subnomina_id" value="{{ $subnomina->id }}" />
                                                        <input type="hidden" name="cobro_id" value="{{ $subnomina->cobro_id }}" />
                                                        <input type="hidden" name="periodo" value="{{ $subnomina->periodo }}" />
                                                        <button type="submit" id="{{$subnomina->id}}" class="btn btn-teal-light m-2 enviarEmails">Enviar Emails (Único)</button>
                                                    </form>
                                                @endif

                                            @elseif($nomina->categoria == 'campaña' && $nomina->email_cliente == 1 && $nomina->email_cliente_tipo == 'template dinámico')

                                                @if( $periodoActual === \Carbon\Carbon::parse($subnomina->periodo)->format('Y-m'))
                                                    <form method="POST" id="formularioEnviarEmails_{{$subnomina->id}}" action="{{ route('comunicaciones.email.procesar.campana') }}">
                                                        @csrf
                                                        <input type="hidden" name="categoria" value="{{ $subnomina->nomina->categoria }}" />
                                                        <input type="hidden" name="email_cliente_tipo" value="{{ $subnomina->nomina->email_cliente_tipo }}" />
                                                        <input type="hidden" name="subnomina_id" value="{{ $subnomina->id }}" />
                                                        <input type="hidden" name="cobro_id" value="{{ $subnomina->cobro_id }}" />
                                                        <input type="hidden" name="periodo" value="{{ $subnomina->periodo }}" />
                                                        <button type="submit" id="{{$subnomina->id}}" class="btn btn-success-light m-2 enviarEmails">Enviar Emails (Dinámico)</button>
                                                    </form>
                                                @endif

                                                @if( $periodoActual === \Carbon\Carbon::parse($subnomina->periodo)->format('Y-m'))
                                                    <form method="POST" id="formularioEnviarSMS_{{$subnomina->id}}" action="{{ route('comunicaciones.sms.procesar.campana') }}">
                                                        @csrf
                                                        <input type="hidden" name="categoria" value="{{ $subnomina->nomina->categoria }}" />
                                                        <input type="hidden" name="email_cliente_tipo" value="{{ $subnomina->nomina->email_cliente_tipo }}" />
                                                        <input type="hidden" name="subnomina_id" value="{{ $subnomina->id }}" />
                                                        <input type="hidden" name="cobro_id" value="{{ $subnomina->cobro_id }}" />
                                                        <input type="hidden" name="periodo" value="{{ $subnomina->periodo }}" />
                                                        <button type="submit" id="{{$subnomina->id}}" class="btn btn-success-light m-2 enviarSMS">Enviar SMS (Dinámico)</button>
                                                    </form>
                                                @endif

                                            @endif 
                                        @endcan
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="formActualizarModal" tabindex="-1" aria-labelledby="formActualizarModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formActualizarModalLabel">
                        Actualizar Estado Subnómina
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="actualizar">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xl-12 mb-2">
                                <label for="estado_id" class="form-label">Estado</label>
                                <select class="form-select" wire:model="estado_id">
                                    <option value="1">Activo</option>
                                    <option value="7">Finalizado</option>
                                </select>
                                @error('estado_id')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary" wire:click="actualizar" wire:loading.attr="disabled" wire:target="actualizar" >Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="formEliminarModal" tabindex="-1" aria-labelledby="formEliminarModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formEliminarModalLabel">
                        Eliminar Subnómina
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="agendarEliminacion">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xl-12 mb-2">
                                <label for="estado_id" class="form-label">Acción</label>
                                <select class="form-select" wire:model="accionEliminacion">
                                    <option value="">Elegir...</option>
                                    <option value="1">Eliminar registros importados</option>
                                    <option value="2">Eliminar registros importados y Subnómina</option>
                                </select>
                                @error('accionEliminacion')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary" wire:click="agendarEliminacion" wire:loading.attr="disabled" wire:target="agendarEliminacion" >Agendar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>   

    <div wire:ignore.self class="modal fade" id="formPoblarDatosModal" tabindex="-1" aria-labelledby="formPoblarDatosModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formPoblarDatosModalLabel">
                        Poblar Datos Subnómina
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="agendarPoblarDatos">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xl-12 mb-2">
                                <p>Selecciona los datos que deseas actualizar.</p>
                                <p>Se buscarán registros donde los campos seleccionados están vacíos para poblar con el proceso.</p>
                            </div>
                        </div>
                        <div class="row border m-2 p-2">
                            @empty(!$campos)
                                @foreach($campos as $campo)
                                    <div class="col-xl-12 mb-2">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" role="switch" id="camposSeleccionados" wire:model="camposSeleccionados" value="{{$campo->columna->id}}">
                                            <label class="form-check-label" for="camposSeleccionados">{{$campo->titulo}}</label>
                                        </div>
                                    </div>
                                @endforeach
                            @endempty
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary" wire:click="agendarPoblarDatos" wire:loading.attr="disabled" wire:target="agendarPoblarDatos" >Agendar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>       
@push('js')
    <script>
        Livewire.on('modal', function(msj){
            $('#'+msj.id).modal(msj.estado);
        });        
        Livewire.on('alerta', function(msj){
            Swal.fire('Mensaje', msj.titulo, msj.icono)
        });
    </script>
@endpush 
</div>
