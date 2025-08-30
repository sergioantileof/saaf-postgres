<div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#abrirFormCreateReporteModal">Nuevo Reporte</button>
    <div class="modal fade" id="abrirFormCreateReporteModal" tabindex="-1" aria-labelledby="abrirFormCreateReporteModalLabel"  aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="abrirFormCreateReporteModalLabel">
                        Agregar Reporte
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form wire:submit.prevent="createReporte">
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
                    <button type="button" class="btn btn-primary" wire:click="createReporte" wire:loading.attr="disabled" wire:target="createReporte" >Guardar</button>
                </div>
            </div>
        </div>
    </div>
@push('js')
<script>
    Livewire.on('abrir-Modal', function(msj){
        $('#'+msj.modal).modal('show');
    });

    Livewire.on('cerrar-Modal', function(msj){
        $('#'+msj.modal).modal('hide');
    });

    Livewire.on('alerta', function(msj){
        Swal.fire('Mensaje', msj.titulo, 'info')
    });
</script>
@endpush
</div>
