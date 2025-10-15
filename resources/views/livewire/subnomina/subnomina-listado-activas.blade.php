<div>
    <!-- Start:: row-4 -->
    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">
                            <a href="{{route('cobros', 1)}}" class="btn  btn-primary">Nóminas</a>
                    </div>
                </div>
                <div class="card-body">

                    <div class="row border my-4 py-2">
                        <div class="col-3">
                            <label for="name" class="form-label">Nómina</label>
                            <select class="form-select" wire:model.change="nominaIdFiltro">
                                <option value="">Elegir...</option>
                            @foreach($nominas as $nomina)
                                <option value="{{$nomina->cobro_id}}">{{$nomina->nomina->id}} - {{ucwords($nomina->nomina->titulo)}}</option>
                            @endforeach
                            </select>                            
                        </div>
                        <div class="col-3">
                            <label for="name" class="form-label">Período</label>
                            <select class="form-select" wire:model.change="periodoFiltro">
                                <option value="">Elegir...</option>
                            @foreach($periodos as $periodo)
                                <option value="{{$periodo->periodo}}">{{$periodo->periodo}}</option>
                            @endforeach
                            </select>
                        </div>
                        <div class="col-3">
                            <label for="name" class="form-label">Estado</label>
                            <select class="form-select" wire:model.change="estadoIdFiltro">
                                <option value="">Elegir...</option>
                            @foreach($estados as $estado)
                                <option value="{{$estado->estado_id}}">{{$estado->estado->id}} - {{ucwords($estado->estado->titulo)}}</option>
                            @endforeach
                            </select>                            
                        </div>
                        <div class="col-3">
                            <label for="name" class="form-label">Usuario</label>
                            <select class="form-select" wire:model.change="userIdFiltro">
                                <option value="">Elegir...</option>
                            @foreach($users as $user)
                                <option value="{{$user->user_id}}">{{ucwords($user->user->name)}} {{ucwords($user->user->lastname)}}</option>                                
                            @endforeach
                            </select>                            
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table id="file-export" class="table table-bordered text-nowrap" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Período</th>
                                    <th>Archivo /<br>Nómina</th>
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
                                    <td>
                                        {{$subnomina->archivo}}
                                        <br><br>
                                        {{ucwords($subnomina->nomina->titulo)}}
                                    </td>
                                    <td>{{number_format($subnomina->cantidad, 0, ',', '.')}}</td>
                                    <td>{{number_format($subnomina->total, 0, ',', '.')}}</td>
                                    <td>{{number_format($subnomina->asegurados, 0, ',', '.')}}</td>
                                    <td>{{number_format($subnomina->polizas, 0, ',', '.')}}</td>
                                    <td>{{number_format($subnomina->empresas, 0, ',', '.')}}</td>
                                    <td>{{ucwords($subnomina->estado->titulo)}}</td>
                                    <td>
                                        @can('nominas.subnominas.ver.debitos')
                                            @if($subnomina->nomina->recauda == 1)
                                                <a href="{{ route('subnominas.debitos', [$subnomina->id]) }}" class="btn btn-primary-light m-2">Ver Detalle</a>
                                            @elseif($subnomina->nomina->recauda == 0)
                                                <a href="{{ route('deudas', [$subnomina->nomina->id]) }}" class="btn btn-primary-light m-2">Ver Detalle</a>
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

                                        @can('nominas.subnominas.activas.informes')
                                            <a href="{{route('cobros.configuracion', $subnomina->nomina->id)}}" class="btn btn-teal-light m-2">Informes</button>
                                        @endcan

                                        @can('nominas.subnominas.generar.archivos')
                                            @if($subnomina->nomina->categoria == 'empresa')
                                                @if( $periodoActual === $subnomina->periodo)
                                                    <form method="POST" id="formularioGenerarArchivos_{{$subnomina->id}}" action="{{ route('deudas.archivo.generar') }}">
                                                        @csrf
                                                        <input type="hidden" name="subnomina_id" value="{{ $subnomina->id }}" />
                                                        <input type="hidden" name="cobro_id" value="{{ $subnomina->cobro_id }}" />
                                                        <input type="hidden" name="periodo" value="{{ $subnomina->periodo }}" />
                                                        <button type="submit" id="{{$subnomina->id}}"  class="btn btn-warning-light m-2 generarArchivos">Generar Archivos</button>
                                                    </form>
                                                @endif
                                            @endif                                        
                                        @endcan

                                        @can('nominas.subnominas.generar.envio.emails')
                                            @if($subnomina->nomina->categoria == 'empresa' && $subnomina->nomina->email_empresa == 1)

                                                @if( $periodoActual === $subnomina->periodo)
                                                    <form method="POST" id="formularioEnviarEmails_{{$subnomina->id}}" action="{{route('agenda.envio.emails.empleador.proceso', [true, $subnomina->cobro_id, $subnomina->periodo]) }}">
                                                        @csrf
                                                        <input type="hidden" name="subnomina_id" value="{{$subnomina->id}}">
                                                        <input type="hidden" name="cobro_id" value="{{$subnomina->cobro_id}}">
                                                        <input type="hidden" name="periodo" value="{{$subnomina->periodo}}">
                                                        <button type="submit" id="{{$subnomina->id}}" class="btn btn-teal-light m-2 enviarEmails">Enviar Emails</button>
                                                    </form>
                                                @endif

                                            @elseif($subnomina->nomina->categoria == 'campaña' && $subnomina->nomina->email_cliente == 1 && $subnomina->nomina->email_cliente_tipo == 'template único')

                                                @if( $periodoActual === $subnomina->periodo)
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

                                            @elseif($subnomina->nomina->categoria == 'campaña' && $subnomina->nomina->email_cliente == 1 && $subnomina->nomina->email_cliente_tipo == 'template dinámico')

                                                @if( $periodoActual === $subnomina->periodo)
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

                                                @if( $periodoActual === $subnomina->periodo)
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
