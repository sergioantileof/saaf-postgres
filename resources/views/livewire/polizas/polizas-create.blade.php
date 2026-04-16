<div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#crearModal">Nueva Póliza</button>

    <div wire:ignore.self class="modal fade" id="crearModal" tabindex="-1" aria-labelledby="crearModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="crearModalLabel">
                        Crear Nueva Póliza
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="create">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xl-6 my-2">
                                <label for="codigo" class="form-label">Código / Póliza</label>
                                <input type="text" class="form-control" wire:model="codigo" {{$disabled}}>
                                @error('codigo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="grupo_principal" class="form-label">Grupo Principal</label>
                                <input type="text" class="form-control" wire:model="grupo_principal" {{$disabled}}>
                                @error('grupo_principal')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>                                                    
                            <div class="col-xl-6 my-2">
                                <label for="contratante_rut" class="form-label">Contratante Rut</label>
                                <input type="number" class="form-control" wire:model="contratante_rut" {{$disabled}}>
                                @error('contratante_rut')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>                        
                            <div class="col-xl-6 my-2">
                                <label for="contratante_nombre" class="form-label">Contratante Nombres</label>
                                <input type="text" class="form-control" wire:model="contratante_nombre" {{$disabled}}>
                                @error('contratante_nombre')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="contratante_apellido" class="form-label">Contratante Apellidos</label>
                                <input type="text" class="form-control" wire:model="contratante_apellido" {{$disabled}}>
                                @error('contratante_apellido')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>                            
                            <div class="col-xl-6 my-2">
                                <label for="contratante_holding" class="form-label">Contratante Holding</label>
                                <input type="text" class="form-control" wire:model="contratante_holding" {{$disabled}}>
                                @error('contratante_holding')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="intermediario_rut" class="form-label">Intermediario Rut</label>
                                <input type="number" class="form-control" wire:model="intermediario_rut" {{$disabled}}>
                                @error('intermediario_rut')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="intermediario_nombre" class="form-label">Intermediario Nombre</label>
                                <input type="text" class="form-control" wire:model="intermediario_nombre" {{$disabled}}>
                                @error('intermediario_nombre')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="tipo" class="form-label">Tipo</label>
                                <input type="text" class="form-control" wire:model="tipo" {{$disabled}}>
                                @error('tipo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="poliza_origen" class="form-label">Póliza Origen</label>
                                <input type="text" class="form-control" wire:model="poliza_origen" {{$disabled}}>
                                @error('poliza_origen')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="segmento_1" class="form-label">Segmento 1</label>
                                <input type="text" class="form-control" wire:model="segmento_1" {{$disabled}}>
                                @error('segmento_1')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="segmento_2" class="form-label">Segmento 2</label>
                                <input type="text" class="form-control" wire:model="segmento_2" {{$disabled}}>
                                @error('segmento_2')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="tipo_cobro" class="form-label">Tipo Cobro</label>
                                <select class="form-select" wire:model="tipo_cobro" {{$disabled}}>
                                    <option value="">Elegir...</option>
                                    <option value="no definido">No Definido</option>
                                    <option value="anticipado">Anticipado</option>
                                    <option value="vencido">Vencido</option>
                                </select>
                                @error('tipo_cobro')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="tipo_facturacion" class="form-label">Tipo Facturación</label>
                                <select class="form-select" wire:model="tipo_facturacion" {{$disabled}}>
                                    <option value="">Elegir...</option>
                                    <option value="no definido">No Definido</option>
                                    <option value="automatico">Automático</option>
                                    <option value="precobranza">Pre Cobranza</option>
                                    <option value="autocobranza">Auto Cobranza</option>
                                    <option value="contrapago">Contrapago</option>
                                </select>
                                @error('tipo_facturacion')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="periodicidad" class="form-label">Periodicidad</label>
                                <select class="form-select" wire:model="periodicidad" {{$disabled}}>
                                    <option value="">Elegir...</option>
                                    <option value="mensual">Mensual</option>
                                    <option value="bimensual">Bimensual</option>
                                    <option value="trimestral">Trimestral</option>
                                    <option value="semestral">Semestral</option>
                                    <option value="Anual">Anual</option>
                                    <option value="unica">Prima Única</option>
                                </select>                                
                                @error('periodicidad')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="orden_compra" class="form-label">Orden Compra</label>
                                <select class="form-select" wire:model="orden_compra" {{$disabled}}>
                                    <option value="">Elegir...</option>
                                    <option value="si">Si</option>
                                    <option value="no">No</option>
                                </select>
                                @error('orden_compra')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="dia_frontera" class="form-label">Día Frontera</label>
                                <input type="text" class="form-control" wire:model="dia_frontera" {{$disabled}}>
                                @error('dia_frontera')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="medio_pago" class="form-label">Medio Pago</label>
                                <input type="text" class="form-control" wire:model="medio_pago" {{$disabled}}>
                                @error('medio_pago')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="forma_pago" class="form-label">Forma Pago</label>
                                <input type="text" class="form-control" wire:model="forma_pago" {{$disabled}}>
                                @error('forma_pago')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="vigente" class="form-label">Vigente</label>
                                <input type="text" class="form-control" wire:model="vigente" {{$disabled}}>
                                @error('vigente')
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
                            <div class="col-xl-6 my-2">
                                <label for="estado" class="form-label">Estado</label>
                                <input type="text" class="form-control" wire:model="estado" {{$disabled}}>
                                @error('estado')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary" wire:click="create" wire:loading.attr="disabled" wire:target="create" >Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@push('js')
<script>
    Livewire.on('cerrar-modal', function(msj){
        $('#crearModal').modal('hide');
    });

    Livewire.on('alerta', function(msj){
        Swal.fire('Mensaje', msj.titulo, 'info')
    });
</script>
@endpush
</div>