<div>
    <div class="row mb-3 border rounded-lg">
        <div class="col-xl-1 my-2">
            <label for="rut" class="form-label">Rut</label>
            <input type="text" class="form-control" wire:model="rut" placeholder="Rut">
        </div>
        <div class="col-xl-2 my-2">
            <label for="glosa" class="form-label">Glosa</label>
            <input type="text" class="form-control" wire:model="glosa" placeholder="Glosa">
        </div>
        <div class="col-xl-2 my-2">
            <button type="button" class="btn btn-primary-light m-2 mt-4" wire:click="filtrar" wire:target="filtrar" wire:loading.class="opacity-50" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="filtrar">Filtrar</span>
                <span wire:loading wire:target="filtrar">Filtrando</span>            
            </button>
            <button type="button" class="btn btn-secondary-light m-2 mt-4" wire:click="borrarFiltro" wire:target="borrarFiltro" wire:loading.class="opacity-50" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="borrarFiltro">Borrar Filtro</span>
                <span wire:loading wire:target="borrarFiltro">Borrando</span>
            </button>
        </div>        
   </div>

    <div class="row my-3">
        <div class="table-responsive">
            <table class="table text-nowrap table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Glosa</th>
                        <th>Acción</th>
                        <th>Rut</th>
                        <th>Póliza</th>
                        <th>Contrato</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($glosasHistoricos as $glosaHistorico)
                        <tr scope="row">
                            <td>{{$glosaHistorico->id}}</td>
                            <td>{{ucwords($glosaHistorico->glosa)}}</td>
                            <td>{{ucwords($glosaHistorico->accion)}}</td>
                            <td>{{ucwords($glosaHistorico->rut)}}</td>
                            <td>{{ucwords($glosaHistorico->poliza)}}</td>
                            <td>{{ucwords($glosaHistorico->contrato)}}</td>
                            <td>
                                @can('recaudacion.glosa.editar')
                                    <button class="btn btn-secondary-light m-1" wire:click="editGlosa({{$glosaHistorico->id}})">Editar</button>
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if($glosasHistoricos->hasPages())
                <div class="row pt-3">{{$glosasHistoricos->links()}}</div>
            @endif
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="editarModal" tabindex="-1" aria-labelledby="editarModalLabel" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="editarModalLabel">
                            Modificar configuración de la glosa
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="updateGlosaHistorico">
                    <div class="modal-body">
                        
                        <div class="row text-left text-bold text-success pt-2 m-4">
                            <label for="glosa" class="form-label">Glosa</label>
                            <input type="text" wire:model="editGlosaHistorica" class="form-control" disabled>
                            <input type="hidden" wire:model="editId">
                        </div>
                        <div class="row text-left text-bold text-success pt-2 m-4 border">
                            <div class="row">
                                <div class="col-3 mb-2">
                                    <label for="accion" class="form-label">Acción</label>
                                    <select class="form-control" wire:model="editAccion">
                                        <option value="">Elegir...</option>
                                        <option value="procesa">Procesar</option>
                                        <option value="derivar">Derivar</option>
                                    </select>
                                </div>
                                <div class="col-3 mb-1">
                                    <label for="rut" class="form-label">Rut</label>
                                    <input type="text" class="form-control" value="" wire:model="editRut">                            
                                </div>
                                <div class="col-3 mb-1">
                                    <label for="poliza" class="form-label">Póliza</label>
                                    <input type="text" class="form-control" value="" wire:model="editPoliza">                            
                                </div>
                                <div class="col-3 mb-1">
                                    <label for="contrato" class="form-label">Contrato</label>
                                    <input type="text" class="form-control" value="" wire:model="editContrato">                            
                                </div>
                                <div class="col-3 mb-1">
                                    <label for="poliza" class="form-label">Agrupa Nómina</label>
                                    <select class="form-control" wire:model="editAgrupa">
                                        <option value="">Elegir...</option>
                                        <option value="1">Si</option>
                                        <option value="0">No</option>
                                    </select>
                                </div>
                                <div class="col-3 mb-2">
                                    <label for="accion" class="form-label">Nómina Cuadratura</label>
                                    <select class="form-control" id="choices-multiple-groups" wire:model="editCobroIds">
                                        <option value="">Elegir...</option>
                                        @foreach($nominas as $nomina)
                                            <option value="{{$nomina->id}}">{{ ucwords($nomina->titulo) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-3 mb-1">
                                    <label for="cobro_agrupa" class="form-label">Campos Agrupa</label>
                                    <input type="text" class="form-control" value="" placeholder="rut, periodo" wire:model="editCobroAgrupa">                            
                                </div>
                                <div class="col-3 mb-1">
                                    <label for="poliza" class="form-label">Deriva</label>
                                    <select class="form-control" wire:model="editDeriva">
                                        <option value="">Elegir...</option>
                                        <option value="1">Si</option>
                                        <option value="0">No</option>
                                    </select>
                                </div>
                                <div class="col-3 mb-2">
                                    <label for="accion" class="form-label">Usuario</label>
                                    <select class="form-control" wire:model="editDerivaUserId">
                                        <option value="">Elegir...</option>
                                        @foreach($users as $user)
                                            <option value="{{$user->id}}">{{ucwords($user->name)}} {{ucwords($user->lastname)}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                            <button type="submit" class="btn btn-primary">Procesar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @push('js')
        <script>
            Livewire.on('alerta', function(msj){
                Swal.fire('Mensaje', msj.titulo, msj.icono)
            });
            Livewire.on('modal', function(msj){
                $('#'+msj.id).modal(msj.estado);
            });        
            Livewire.on('aclararAbrirModal', function(mjg){
                
                if( mjg > 0 )
                {
                    $('#aclararModal').modal('show');
                }else
                {
                    Swal.fire(
                        'Validación',
                        'Debes seleccionar al menos 1 registro',
                        'warning'
                    )
                }
            
            });
        </script>
    @endpush 
</div>