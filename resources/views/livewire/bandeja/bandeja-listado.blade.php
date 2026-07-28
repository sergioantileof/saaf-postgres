<div>
    <div class="row">
        @can('usuarios.crear')
            @livewire('bandeja.bandeja-create')
        @endcan
    </div>

    <div class="row my-3">
        <div class="table-responsive">
            <table class="table text-nowrap table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Email</th>
                        <th>Bandeja</th>
                        <th>Conexión Servidor</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bandejas as $bandeja)
                        <tr scope="row">
                            <td>{{$bandeja->id}}</td>
                            <td>
                                {{$bandeja->usuario}}
                                <br>
                                <br>
                                {{ucwords($bandeja->tipo)}}
                            </td>
                            <td>{{$bandeja->bandeja}}</td>
                            <td>
                                {{$bandeja->servidor}}
                                <br>
                                {{$bandeja->protocolo}}
                                <br>
                                {{$bandeja->encriptacion}}
                                <br>
                                {{$bandeja->puerto}}
                            </td>
                            <td>{{ucwords($bandeja->estado->titulo)}}</td>
                            <td>
                                @can('configuracion.bandeja.editar')
                                    <button type="button" class="btn btn-warning-light m-2" wire:click="formActualizar({{$bandeja->id}})" wire:loading.class="opacity-50" wire:loading.attr="disabled">Editar</button> 
                                @endcan
                                <button type="button" class="btn btn-success-light m-2" wire:click="formVisualizar({{$bandeja->id}})" wire:loading.class="opacity-50" wire:loading.attr="disabled">Ver</button>
                                @can('configuracion.bandeja.editar.contraseña')
                                    <button type="button" class="btn btn-danger-light m-2" wire:click="formActualizarPassword({{$bandeja->id}})" wire:loading.class="opacity-50" wire:loading.attr="disabled">Contraseña</button>
                                @endcan
                                <br>
                                @can('configuracion.bandeja.parametros.crear')
                                    <button type="button" class="btn btn-primary-light m-2" wire:click="formCrearConfiguraciones({{$bandeja->id}})" wire:loading.class="opacity-50" wire:loading.attr="disabled">Nueva Configuración</button>
                                @endcan
                                @can('configuracion.bandeja.parametros')
                                    <button type="button" class="btn btn-teal-light m-2" wire:click="formShowConfiguraciones({{$bandeja->id}})" wire:loading.class="opacity-50" wire:loading.attr="disabled">Configuraciones</button>
                                @endcan                                
                            </td>                            
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div wire:ignore.self class="modal fade" id="formActualizarModal" tabindex="-1" aria-labelledby="formActualizarModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formActualizarModalLabel">
                        Actualizar Bandeja Email
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="actualizar">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xl-3 mb-2">
                                <label for="titulo" class="form-label">Título</label>
                                <input type="text" class="form-control" wire:model="titulo" {{$disabled}}>
                                @error('titulo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-3 mb-2">
                                <label for="usuario" class="form-label">Email / Celular</label>
                                <input type="text" class="form-control" wire:model="usuario" {{$disabled}}>
                                @error('usuario')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-3 mb-2">
                                <label for="servidor" class="form-label">Servidor / Identificador Celular</label>
                                <input type="text" class="form-control" wire:model="servidor" {{$disabled}}>
                                @error('servidor')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-3 mb-2">
                                <label for="bandeja" class="form-label">Bandeja</label>
                                <input type="text" class="form-control" wire:model="bandeja" {{$disabled}}>
                                @error('bandeja')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-3 mb-2">
                                <label for="protocolo" class="form-label">Protocolo</label>
                                <select class="form-select" wire:model="protocolo" {{$disabled}}>
                                    <option value="">Elegir...</option>
                                    <option value="imap">IMAP</option>
                                    <option value="pop3">POP3</option>
                                    <option value="api">API</option>
                                </select>
                                @error('protocolo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-3 mb-2">
                                <label for="encriptacion" class="form-label">Encriptación</label>
                                <select class="form-select" wire:model="encriptacion" {{$disabled}}>
                                    <option value="">Elegir...</option>
                                    <option value="ssl">SSL</option>
                                    <option value="none">Ninguno</option>
                                </select>
                                @error('encriptacion')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-3 mb-2">
                                <label for="puerto" class="form-label">Puerto</label>
                                <input type="text" class="form-control" wire:model="puerto" {{$disabled}}>
                                @error('puerto')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-3 mb-2">
                                <label for="smtp" class="form-label">Smtp</label>
                                <input type="text" class="form-control" wire:model="smtp" {{$disabled}}>
                                @error('smtp')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-3 mb-2">
                                <label for="visible" class="form-label">Visible</label>
                                <select class="form-select" wire:model="visible" {{$disabled}}>
                                    <option value="">Elegir...</option>
                                    <option value="1">Si</option>
                                    <option value="0">No</option>
                                </select>
                                @error('visible')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-3 mb-2">
                                <label for="sla_tipo" class="form-label">SLA Tipo</label>
                                <select class="form-select" wire:model="sla_tipo" {{$disabled}}>
                                    <option value="">Elegir...</option>
                                    <option value="días">Días</option>
                                    <option value="horas">Horas</option>
                                </select>
                                @error('sla_tipo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-3 mb-2">
                                <label for="sla_valor" class="form-label">SLA Valor</label>
                                <input type="text" class="form-control" wire:model="sla_valor" {{$disabled}}>
                                @error('sla_valor')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-3 mb-2">
                                <label for="estado_id" class="form-label">Estado</label>
                                <select class="form-select" wire:model="estado_id" {{$disabled}}>
                                    <option value="">Elegir...</option>
                                    <option value="1">Activo</option>
                                    <option value="2">Inactivo</option>
                                </select>
                                @error('estado_id')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-3 mb-2">   
                                <label for="tipo" class="form-label">Tipo Bandeja</label>
                                <select class="form-select" wire:model="tipo">
                                    <option value="">Elegir...</option>
                                    <option value="email">Email</option>
                                    <option value="whatsapp">Whatsapp</option>
                                </select>
                                @error('tipo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>                                                         
                            <div class="col-xl-3 mb-2">
                                <label for="cobro_id" class="form-label">Nómina</label>
                                <select class="form-select" wire:model="cobro_id" {{$disabled}}>
                                    <option value="">Elegir...</option>
                                    @foreach($nominas as $nomina)
                                        <option value="{{$nomina->id}}">{{ucwords($nomina->titulo)}}</option>
                                    @endforeach
                                </select>
                                @error('cobro_id')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>

                            <div class="col-xl-12">&nbsp;</div>
                        </div>

                        <div class="row">
                            <div class="col-xl-3 mb-2">
                                <label for="label_parametro_1" class="form-label">Label Parámetro 1</label>
                                <input type="text" class="form-control" wire:model="label_parametro_1" {{$disabled}}>
                                <div class="form-check form-check-md form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" id="switch-md-1" value="si" wire:model="valida_parametro_1" {{$disabled}}>
                                    <label class="form-check-label" for="switch-md-1">Requerido</label>
                                </div>
                                @error('label_parametro_1')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-3 mb-2">
                                <label for="label_parametro_2" class="form-label">Label Parámetro 2</label>
                                <input type="text" class="form-control" wire:model="label_parametro_2" {{$disabled}}>
                                <div class="form-check form-check-md form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" id="switch-md-2" value="si" wire:model="valida_parametro_2" {{$disabled}}>
                                    <label class="form-check-label" for="switch-md-2">Requerido</label>
                                </div>
                                @error('label_parametro_2')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-3 mb-2">
                                <label for="label_parametro_3" class="form-label">Label Parámetro 3</label>
                                <input type="text" class="form-control" wire:model="label_parametro_3" {{$disabled}}>
                                <div class="form-check form-check-md form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" id="switch-md-3" value="si" wire:model="valida_parametro_3" {{$disabled}}>
                                    <label class="form-check-label" for="switch-md-3">Requerido</label>
                                </div>
                                @error('label_parametro_3')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-3 mb-2">
                                <label for="label_parametro_4" class="form-label">Label Parámetro 4</label>
                                <input type="text" class="form-control" wire:model="label_parametro_4" {{$disabled}}>
                                <div class="form-check form-check-md form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" id="switch-md-4" value="si" wire:model="valida_parametro_4" {{$disabled}}>
                                    <label class="form-check-label" for="switch-md-4">Requerido</label>
                                </div>
                                @error('label_parametro_4')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-3 mb-2">
                                <label for="label_parametro_5" class="form-label">Label Parámetro 5</label>
                                <input type="text" class="form-control" wire:model="label_parametro_5" {{$disabled}}>
                                <div class="form-check form-check-md form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" id="switch-md-5" value="si" wire:model="valida_parametro_5" {{$disabled}}>
                                    <label class="form-check-label" for="switch-md-1">Requerido</label>
                                </div>
                                @error('label_parametro_5')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-3 mb-2">
                                <label for="label_parametro_6" class="form-label">Label Parámetro 6</label>
                                <input type="text" class="form-control" wire:model="label_parametro_6" {{$disabled}}>
                                <div class="form-check form-check-md form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" id="switch-md-6" value="si" wire:model="valida_parametro_6" {{$disabled}}>
                                    <label class="form-check-label" for="switch-md-6">Requerido</label>
                                </div>
                                @error('label_parametro_6')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-3 mb-2">
                                <label for="label_parametro_7" class="form-label">Label Parámetro 7</label>
                                <input type="text" class="form-control" wire:model="label_parametro_7" {{$disabled}}>
                                <div class="form-check form-check-md form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" id="switch-md-7" value="si" wire:model="valida_parametro_7" {{$disabled}}>
                                    <label class="form-check-label" for="switch-md-7">Requerido</label>
                                </div>
                                @error('label_parametro_7')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-3 mb-2">
                                <label for="label_parametro_8" class="form-label">Label Parámetro 8</label>
                                <input type="text" class="form-control" wire:model="label_parametro_8" {{$disabled}}>
                                <div class="form-check form-check-md form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" id="switch-md-8" value="si" wire:model="valida_parametro_8" {{$disabled}}>
                                    <label class="form-check-label" for="switch-md-8">Requerido</label>
                                </div>
                                @error('label_parametro_8')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        @if($disabled == "")
                            <button type="button" class="btn btn-primary" wire:click="actualizar" wire:loading.attr="disabled" wire:target="actualizar" >Actualizar</button>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div wire:ignore.self class="modal fade" id="formActualizarPasswordModal" tabindex="-1" aria-labelledby="formActualizarPasswordModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formActualizarPasswordModalLabel">
                        Actualizar Contraseña
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="actualizarPassword">
                    <div class="modal-body">
                        <div class="col-xl-12 mb-1">
                            <label for="password" class="form-label">Contraseña</label>
                            <input type="password" class="form-control" wire:model="password">
                            @error('password')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary" wire:click="actualizarPassword" wire:loading.attr="disabled" wire:target="actualizarPassword" >Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div wire:ignore.self class="modal fade" id="crearConfiguracionBandejaModal" tabindex="-1" aria-labelledby="crearConfiguracionBandejaModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <form wire:submit.prevent="createConfigurracion">
                    <div class="modal-header">
                        <h6 class="modal-title" id="crearConfiguracionBandejaModalLabel">
                            Nueva Configuración {{ $bandejaId }}
                        </h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="col-xl-12 my-2">
                            <label for="grupo" class="form-label">Grupo</label>
                            <input type="text" class="form-control" wire:model="grupo">
                            @error('grupo')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 my-2">
                            <label for="subgrupo" class="form-label">Subgrupo</label>
                            <input type="text" class="form-control" wire:model="subgrupo">
                            @error('subgrupo')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 my-2">
                            <label for="tipo_dato" class="form-label">Tipo Dato</label>
                            <select class="form-select" wire:model="tipo_dato">
                                <option value="">Elegir...</option>
                                <option value="array">Matriz</option>
                                <option value="boolean">Boleano</option>
                                <option value="date">Fecha</option>
                                <option value="number">Número</option>
                                <option value="text">Texto</option>
                                <option value="textArray">Matriz Texto</option>
                                <option value="keyArray">Matriz Asociativa</option>
                            </select>
                            @error('tipo_dato')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 my-2">
                            <label for="titulo" class="form-label">Título</label>
                            <input type="text" class="form-control" wire:model="tituloConfig">
                            @error('titulo')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 my-2">
                            <label for="atributo" class="form-label">Atributo</label>
                            <input type="text" class="form-control" wire:model="atributo">
                            @error('atributo')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 my-2">
                            <label for="valor" class="form-label">Valor</label>
                            <input type="text" class="form-control" wire:model="valor">
                            @error('valor')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 my-2">
                            <label for="valor_posible" class="form-label">Valores Posible</label>
                            <input type="number" class="form-control" wire:model="valor_posible">
                            @error('valor_posible')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="create" >Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>       
    <div wire:ignore.self class="modal fade" id="formShowConfiguracionesModal" tabindex="-1" aria-labelledby="formShowConfiguracionesModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formShowConfiguracionesModalLabel">
                        Configuraciones
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="actualizarConfiguracion">
                    <div class="modal-body">
                        @empty(!$confiBandejas)
                            <div class="table-responsive">
                                <table class="table text-nowrap table-bordered" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>Id</th>
                                            <th>Grupo</th>
                                            <th>Subgrupo</th>
                                            <th>Tipo de Datos</th>
                                            <th>Título</th>
                                            <th>Atributo</th>
                                            <th>Valores Posibles</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($confiBandejas as $confiBandeja)
                                            <tr scope="row">
                                                <td>{{$confiBandeja->id}}</td>
                                                <td>{{$confiBandeja->grupo}}</td>
                                                <td>{{$confiBandeja->subgrupo}}</td>
                                                <td>{{ucwords($confiBandeja->tipo_dato)}}</td>
                                                <td>{{ucwords($confiBandeja->titulo)}}</td>
                                                <td>{{$confiBandeja->atributo}}</td>
                                                <td>{{$confiBandeja->valor_posible}}</td>
                                            </tr>
                                            <tr scope="row">
                                                <td colspan="7"><input type="text" class="form-control" wire:model="valores.{{$confiBandeja->id}}" size="20"></td>
                                                @error("valores.{{$confiBandeja->id}}")
                                                    <span class="text-danger">{{$message}}</span>
                                                @enderror
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endempty
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary-light" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary-light" wire:loading.attr="disabled" wire:target="actualizarConfiguracion" >Actualizar</button>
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
        Livewire.on('abrir-modal', function(msj){
            $('#formActualizarModal').modal('show');
        });
        Livewire.on('cerrar-modal', function(msj){
            $('#formActualizarModal').modal('hide');
        });
        Livewire.on('abrir-modal-pass', function(msj){
            $('#formActualizarPasswordModal').modal('show');
        });
        Livewire.on('cerrar-modal-pass', function(msj){
            $('#formActualizarPasswordModal').modal('hide');
        });        
        Livewire.on('alerta', function(msj){
            Swal.fire('Mensaje', msj.titulo, 'info')
        });
    </script>
@endpush        
</div>