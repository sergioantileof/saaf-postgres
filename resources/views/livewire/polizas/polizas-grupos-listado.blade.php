<div>
    <div class="row my-3">
        <div class="col-xl-12">
            <div class="table-responsive">
                <table class="table text-nowrap table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Plan</th>
                            <th>Grupo/Subgrupo</th>
                            <th>Cobertura Código</th>
                            <th>Cobertura Título</th>
                            <th>Capital/Prima</th>
                            <th>Prorreateo</th>
                            <th>Edades</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    @empty(!$polizasGrupos)
                        <tbody>
                            @foreach($polizasGrupos as $polizaGrupo)
                                <tr scope="row">
                                    <td>{{$polizaGrupo->codigo}}</td>
                                    <td>{{$polizaGrupo->plan}}</td>
                                    <td>{{ucwords($polizaGrupo->grupo)}}<br>{{ucwords($polizaGrupo->subgrupo)}}</td>
                                    <td>{{ucwords($polizaGrupo->cobertura_codigo)}}</td>
                                    <td>{{ucwords($polizaGrupo->cobertura_titulo)}}</td>
                                    <td>
                                        Capital: {{ucwords($polizaGrupo->capital)}}
                                        <br>                                        
                                        Capital Tope: {{ucwords($polizaGrupo->capital_tope)}}
                                        <br>
                                        Prima: {{ucwords($polizaGrupo->prima)}}
                                    </td>
                                    <td>{{ucwords($polizaGrupo->prorrateo)}}</td>
                                    <td>
                                        Hijos: {{ucwords($polizaGrupo->edad_hijo_maxima)}}
                                        <br>
                                        Ingreso: {{ucwords($polizaGrupo->edad_ingreso)}}
                                        <br>
                                        Permanencia: {{ucwords($polizaGrupo->edad_permanencia)}}
                                        <br>
                                        Permanencia (días): {{ucwords($polizaGrupo->edad_permanencia_dias)}}                                        
                                    </td>
                                    <td>
                                        @can('configuracion.polizas.grupos.modificar')
                                            <button type="button" class="btn btn-warning-light m-1" wire:click="formActualizar({{$polizaGrupo->id}})">Editar</button> 
                                        @endcan
                                        <button type="button" class="btn btn-success-light m-1" wire:click="formVisualizar({{$polizaGrupo->id}})">Ver</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    @endempty
                </table>
            </div>
        </div>
    </div>
    <div wire:ignore.self class="modal fade" id="formActualizarModal" tabindex="-1" aria-labelledby="formActualizarModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formActualizarModalLabel">
                        Actualizar Grupo Póliza: {{$codigo}}
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="actualizar">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xl-6 my-2">
                                <label for="codigo" class="form-label">Código</label>
                                <input type="text" class="form-control" wire:model="codigo" {{$disabled}}>
                                @error('codigo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>  
                            <div class="col-xl-6 my-2">
                                <label for="codigo_fecu" class="form-label">Código FECU</label>
                                <input type="text" class="form-control" wire:model="codigo_fecu" {{$disabled}}>
                                @error('codigo_fecu')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>                              
                            <div class="col-xl-6 my-2">
                                <label for="plan" class="form-label">Plan</label>
                                <input type="text" class="form-control" wire:model="plan" {{$disabled}}>
                                @error('plan')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>                                                    
                            <div class="col-xl-6 my-2">
                                <label for="grupo" class="form-label">Grupo</label>
                                <input type="text" class="form-control" wire:model="grupo" {{$disabled}}>
                                @error('grupo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="subgrupo" class="form-label">Subgrupo</label>
                                <input type="text" class="form-control" wire:model="subgrupo" {{$disabled}}>
                                @error('subgrupo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>                            
                            <div class="col-xl-6 my-2">
                                <label for="cobertura_codigo" class="form-label">Cobertura Código</label>
                                <input type="text" class="form-control" wire:model="cobertura_codigo" {{$disabled}}>
                                @error('cobertura_codigo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="cobertura_titulo" class="form-label">Cobertura Título</label>
                                <input type="text" class="form-control" wire:model="cobertura_titulo" {{$disabled}}>
                                @error('cobertura_titulo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="capital" class="form-label">Capital</label>
                                <input type="text" class="form-control" wire:model="capital" {{$disabled}}>
                                @error('capital')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="capital_tope" class="form-label">Capital Tope</label>
                                <input type="text" class="form-control" wire:model="capital_tope" {{$disabled}}>
                                @error('capital_tope')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>                            
                            <div class="col-xl-6 my-2">
                                <label for="prima" class="form-label">Prima</label>
                                <input type="text" class="form-control" wire:model="prima" {{$disabled}}>
                                @error('prima')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="prorrateo" class="form-label">Prorrateo</label>
                                <input type="text" class="form-control" wire:model="prorrateo" {{$disabled}}>
                                @error('prorrateo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="prorrateo_matriz" class="form-label">Prorrateo Matriz</label>
                                <input type="text" class="form-control" wire:model="prorrateo_matriz" {{$disabled}}>
                                @error('prorrateo_matriz')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>                            
                            <div class="col-xl-6 my-2">
                                <label for="edad_hijo_maxima" class="form-label">Edad Máxima Hijos</label>
                                <input type="text" class="form-control" wire:model="edad_hijo_maxima" {{$disabled}}>
                                @error('edad_hijo_maxima')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="edad_ingreso" class="form-label">Edad Igreso</label>
                                <input type="number" class="form-control" wire:model="edad_ingreso" {{$disabled}}>
                                @error('edad_ingreso')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="edad_permanencia" class="form-label">Edad Permanencia</label>
                                <input type="number" class="form-control" wire:model="edad_permanencia" {{$disabled}}>
                                @error('edad_permanencia')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="edad_permanencia_dias" class="form-label">Edad Permanencia (Días)</label>
                                <input type="number" class="form-control" wire:model="edad_permanencia_dias" {{$disabled}}>
                                @error('edad_permanencia_dias')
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
@push('js')
    <script>
        Livewire.on('abrir-modal', function(msj){
            $('#formActualizarModal').modal('show');
        });
        Livewire.on('cerrar-modal', function(msj){
            $('#formActualizarModal').modal('hide');
        });
        Livewire.on('alerta', function(msj){
            Swal.fire('Mensaje', msj.titulo, 'info')
        });
    </script>
@endpush
</div>