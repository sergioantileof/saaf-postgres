<div>
    <div class="row my-2">
        <div class="col-4">
            <input type="text" class="form-control" wire:model.live="tituloReporte" placeholder="Escribe el título del reporte">
        </div>
    </div>
    <div class="table-responsive">
        <table class="table text-nowrap table-bordered" style="width:100%">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Módulo</th>
                    <th>Título</th>
                    <th>Tabla</th>
                    <th>Parámetro 1</th>
                    <th>Parámetro 2</th>
                    <th>Parámetro 3</th>
                    <th>Parámetro 4</th>
                    <th>Parámetro 5</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reportes as $reporte)
                    <tr scope="row">
                        <td>{{ $reporte->id }}</td>
                        <td>{{ ucwords($reporte->modulo) }}</td>
                        <td>{{ ucwords($reporte->titulo) }}</td>
                        <td>{{ ucwords($reporte->tabla) }}</td>
                        <td>{{ $reporte->parametro1 }} {{$reporte->operador1}}</td>
                        <td>{{ $reporte->parametro2 }} {{$reporte->operador2}}</td>
                        <td>{{ $reporte->parametro3 }} {{$reporte->operador3}}</td>
                        <td>{{ $reporte->parametro4 }} {{$reporte->operador4}}</td>
                        <td>{{ $reporte->parametro5 }} {{$reporte->operador5}}</td>
                        <td>{{ ucwords($reporte->estado->titulo) }}</td>
                        <td>
                            @can('reportes.lateral.ejecutar')
                                <a wire:click="prepararQuery({{ $reporte->id }})" class="px-2 btn btn-danger-light btn-wave p-1" wire:loading.class="opacity-50" wire:loading.attr="disabled" title="Ejecutar Query">
                                    <i class="ri-settings-2-line"></i>
                                </a>
                            @endcan
                            @can('reportes.lateral.editar')
                                <a wire:click="verDetalle({{ $reporte->id }})" class="px-2 btn btn-success-light btn-wave p-1" wire:loading.class="opacity-50" wire:loading.attr="disabled" title="Visualizar">
                                    <i class="ri-eye-line me-1 d-inline-block align-middle"></i>
                                </a>
                            @endcan
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- INICIO: MODAL PARA MODIFICAR LA QUERY -->
    <div class="modal fade" id="formUpdateReporteModal" tabindex="-1" aria-labelledby="formUpdateReporteModalLabel"  aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formUpdateReporteModalLabel">
                        Modificar Reporte ID: {{$idReporte}}
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form wire:submit.prevent="updateReporte">
                        <div class="row my-1">
                            <div class="col-sm-12 col-md-12 col-xl-12 mb-1">
                                <label for="cobro_id" class="form-label">Nómina</label>
                                <select class="form-select" wire:model="cobro_id">
                                    <option value="">Elegir...</option>
                                    @foreach($nominas as $nomina)
                                        <option value="{{$nomina->id}}">{{ucwords($nomina->titulo)}}</option>
                                    @endforeach
                                </select>
                                @error('cobro_id')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="row my-1">
                            <div class="col-sm-12 col-md-6 col-xl-4 mb-1">
                                <label for="modulo" class="form-label">Módulo</label>
                                <select class="form-select" wire:model="modulo">
                                    <option value="">Elegir...</option>
                                    @foreach($modulos as $modul)
                                        <option value="{{$modul['key']}}">{{ucwords($modul['titulo'])}}</option>
                                    @endforeach
                                </select>
                                @error('modulo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-sm-12 col-md-6 col-xl-4 mb-1">
                                <label for="titulo" class="form-label">Título</label>
                                <input type="text" class="form-control" wire:model="titulo">
                                @error('titulo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-sm-12 col-md-6 col-xl-4 mb-1">
                                <label for="tabla" class="form-label">Tabla</label>
                                <input type="text" class="form-control" wire:model="tabla">
                                @error('tabla')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="row my-1">
                            <div class="col-sm-12 col-md-12 col-xl-12 mb-1">
                                <label for="campos" class="form-label">Campos</label>
                                <input type="text" class="form-control" wire:model="campos">
                                @error('campos')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        </div>

                        <div x-data="{ showParam: false }">
                            <div class="row my-3">
                                <h6>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" x-on:click="showParam = !showParam">
                                        <label class="form-check-label" for="checkebox-sm">
                                            Parámetros de la Consulta
                                        </label>
                                    </div>
                                </h6>
                            </div>
                            <div x-show="showParam">
                                <div class="row my-1">                            
                                    <div class="col-sm-12 col-md-4 col-xl-4 mb-1">
                                        <input type="text" class="form-control" placeholder="Parámetro 1" wire:model="parametro1">
                                        @error('parametro1')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>
                                    <div class="col-sm-12 col-md-4 col-xl-4 mb-1">
                                        <select class="form-select" wire:model="operador1">
                                            <option value="">Operador 1</option>
                                            <option value="="> = </option>
                                            <option value=">=">>=</option>
                                            <option value="<="><=</option>
                                        </select>
                                        @error('operador1')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror                                    
                                    </div>
                                    <div class="col-sm-12 col-md-4 col-xl-4 mb-1">
                                        <select class="form-select" wire:model="tipo_dato1">
                                            <option value="">Tipo Dato 1</option>
                                            <option value="texto">Texto</option>
                                            <option value="numero">Número</option>
                                        </select>
                                        @error('tipo_dato1')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror 
                                    </div>
                                </div>
                                <div class="row my-1">                            
                                    <div class="col-sm-12 col-md-4 col-xl-4 mb-1">
                                        <input type="text" class="form-control" placeholder="Parámetro 2" wire:model="parametro2">
                                        @error('parametro2')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>
                                    <div class="col-sm-12 col-md-4 col-xl-4 mb-1">
                                        <select class="form-select" wire:model="operador2">
                                            <option value="">Operador 2</option>
                                            <option value="="> = </option>
                                            <option value=">=">>=</option>
                                            <option value="<="><=</option>
                                        </select>
                                        @error('operador2')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror                                    
                                    </div>
                                    <div class="col-sm-12 col-md-4 col-xl-4 mb-1">
                                        <select class="form-select" wire:model="tipo_dato2">
                                            <option value="">Tipo Dato 2<option>
                                            <option value="texto">Texto</option>
                                            <option value="numero">Número</option>
                                        </select>
                                        @error('tipo_dato2')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror 
                                    </div>
                                </div>
                                <div class="row my-1">                            
                                    <div class="col-sm-12 col-md-4 col-xl-4 mb-1">
                                        <input type="text" class="form-control" placeholder="Parámetro 3" wire:model="parametro3">
                                        @error('parametro3')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>
                                    <div class="col-sm-12 col-md-4 col-xl-4 mb-1">
                                        <select class="form-select" wire:model="operador3">
                                            <option value="">Operador 3</option>
                                            <option value="="> = </option>
                                            <option value=">=">>=</option>
                                            <option value="<="><=</option>
                                        </select>
                                        @error('operador3')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror                                    
                                    </div>
                                    <div class="col-sm-12 col-md-4 col-xl-4 mb-1">
                                        <select class="form-select" wire:model="tipo_dato3">
                                            <option value="">Tipo Dato 3<option>
                                            <option value="texto">Texto</option>
                                            <option value="numero">Número</option>
                                        </select>
                                        @error('tipo_dato3')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row my-1">                            
                                    <div class="col-sm-12 col-md-4 col-xl-4 mb-1">
                                        <input type="text" class="form-control" placeholder="Parámetro 4" wire:model="parametro4">
                                        @error('parametro4')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>
                                    <div class="col-sm-12 col-md-4 col-xl-4 mb-1">
                                        <select class="form-select" wire:model="operador4">
                                            <option value="">Operador 4</option>
                                            <option value="="> = </option>
                                            <option value=">=">>=</option>
                                            <option value="<="><=</option>
                                        </select>
                                        @error('operador4')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror                                    
                                    </div>
                                    <div class="col-sm-12 col-md-4 col-xl-4 mb-1">
                                        <select class="form-select" wire:model="tipo_dato4">
                                            <option value="">Tipo Dato 4<option>
                                            <option value="texto">Texto</option>
                                            <option value="numero">Número</option>
                                        </select>
                                        @error('tipo_dato4')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row my-1">                            
                                    <div class="col-sm-12 col-md-4 col-xl-4 mb-1">
                                        <input type="text" class="form-control" placeholder="Parámetro 5" wire:model="parametro5">
                                        @error('parametro5')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>
                                    <div class="col-sm-12 col-md-4 col-xl-4 mb-1">
                                        <select class="form-select" wire:model="operador5">
                                            <option value="">Operador 5</option>
                                            <option value="="> = </option>
                                            <option value=">=">>=</option>
                                            <option value="<="><=</option>
                                        </select>
                                        @error('operador5')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror                                    
                                    </div>
                                    <div class="col-sm-12 col-md-4 col-xl-4 mb-1">
                                        <select class="form-select" wire:model="tipo_dato5">
                                            <option value="">Tipo Dato 5<option>
                                            <option value="texto">Texto</option>
                                            <option value="numero">Número</option>
                                        </select>
                                        @error('tipo_dato5')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row my-3">
                            <h6>SQL Crudo</h6>
                        </div>
                        <div class="row my-1">                            
                            <div class="col-sm-12 col-md-12 col-xl-12 mb-1">
                                <input type="text" class="form-control" placeholder="Variables {}" wire:model="variables">
                                @error('variables')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="row my-1">                            
                            <div class="col-sm-12 col-md-12 col-xl-12 mb-1">
                                <textarea rows="10" cols="20"  class="form-control" placeholder="SQL Crudo" wire:model="sql"></textarea>
                                @error('sql')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" wire:click="updateReporte" wire:loading.attr="disabled" wire:target="updateReporte">Actualizar</button>
                </div>
            </div>
        </div>
    </div>
    <!-- FIN: MODAL PARA MODIFICAR LA QUERY -->

    <!-- INICIO: MODAL PARA PREPARAR QUERY -->
    <div class="modal fade" id="modalPrepararQuery" tabindex="-1" aria-labelledby="modalPrepararQueryLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalPrepararQueryLabel">Generar Reporte</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @if(!empty($reporteEjec))
                        <form wire:submit="ejecutarQuery">
                            <div class="row my-3">
                                <h6 class="text-success">Reporte: <strong>{{ucfirst($reporteEjec->titulo)}}</strong></h6>
                            </div>
                            <div class="row">
                                @if(!empty($reporteEjec->variables) && !empty($reporteEjec->sql))
                                    <div class="mb-3">
                                        <label for="parametro1" class="form-label">Parámetros:</label>
                                        <input type="text" class="form-control" wire:model="parametro1" name="parametro1">
                                    </div>
                                @endif
                                @if(!empty($reporteEjec->parametro1))
                                    <div class="mb-3">
                                        <label for="parametro1" class="form-label">Parámetro: {{$reporteEjec->parametro1}}</label>
                                        <input type="text" class="form-control" wire:model="parametro1" name="parametro1">
                                    </div>
                                @endif
                                @if(!empty($reporteEjec->parametro2))
                                    <div class="mb-3">
                                        <label for="parametro2" class="form-label">Parámetro: {{$reporteEjec->parametro2}}</label>
                                        <input type="text" class="form-control" wire:model="parametro2" name="parametro2">
                                    </div>
                                @endif
                                @if(!empty($reporteEjec->parametro3))
                                    <div class="mb-3">
                                        <label for="parametro3" class="form-label">Parámetro: {{$reporteEjec->parametro3}}</label>
                                        <input type="text" class="form-control" wire:model="parametro3" name="parametro3">
                                    </div>
                                @endif
                                @if(!empty($reporteEjec->parametro4))
                                    <div class="mb-3">
                                        <label for="parametro4" class="form-label">Parámetro: {{$reporteEjec->parametro4}}</label>
                                        <input type="text" class="form-control" wire:model="parametro4" name="parametro4">
                                    </div>
                                @endif
                                @if(!empty($reporteEjec->parametro5))
                                    <div class="mb-3">
                                        <label for="parametro5" class="form-label">Parámetro: {{$reporteEjec->parametro5}}</label>
                                        <input type="text" class="form-control" wire:model="parametro5" name="parametro5">
                                    </div>
                                @endif
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <button type="submit" class="px-2 btn btn-primary btn-wave my-4 mx-2" wire:loading.class="opacity-50" wire:loading.attr="disabled" title="Ver Adjuntos">
                                        Generar Reporte
                                    </button>
                                </div>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <!-- FIN: MODAL PARA PREPARAR QUERY -->

@push('js')
<script>
Livewire.on('abrirModal', function(msj){
    $('#'+msj.modal).modal('show');
});

Livewire.on('cerrarModal', function(msj){
    $('#'+msj.modal).modal('hide');
});

Livewire.on('alerta', function(msg){
    Swal.fire('Mensaje', msg.titulo, 'info')
})
</script>
@endpush
</div>