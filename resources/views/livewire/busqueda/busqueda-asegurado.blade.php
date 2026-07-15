<div>
    <div class="row mb-3 border rounded-lg">
        <form wire:submit="filtrar">
            <div class="row">
                <div class="col-sm-12 col-md-6 col-xl-2 my-1">
                    <label for="cobro_id" class="form-label">Nómina</label>
                    <select class="form-select" wire:model="cobro_id">
                        <option value="">Elegir...</option>
                        @foreach($nominas as $nomina)
                            <option value="{{$nomina->id}}">{{ucwords($nomina->titulo)}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-12 col-md-6 col-xl-2 my-1">
                    <label for="rut" class="form-label">Rut Empresa</label>
                    <input type="text" class="form-control" placeholder="Rut Empresa" wire:model="rut">
                </div>
                <div class="col-sm-12 col-md-6 col-xl-2 my-1">
                    <label for="rut_asegurado" class="form-label">Rut Asegurado</label>
                    <input type="text" class="form-control" placeholder="Rut Asegurado" wire:model="rut_asegurado">
                </div>
                <div class="col-sm-12 col-md-6 col-xl-2 my-1">
                    <label for="poliza" class="form-label">Póliza / Contrato</label>
                    <input type="text" class="form-control" placeholder="Póliza / Contrato" wire:model="poliza">
                </div>
                <div class="col-sm-12 col-md-6 col-xl-2 my-1">
                    <label for="nombres" class="form-label">Nombres</label>
                    <input type="text" class="form-control" placeholder="Nombre" wire:model="nombres">
                </div>
                <div class="col-sm-12 col-md-6 col-xl-2 my-1">
                    <button type="submit" class="btn btn-primary-light m-2 mt-4" wire:target="filtrar" wire:loading.class="opacity-50" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="filtrar">Buscar</span>
                        <span wire:loading wire:target="filtrar">Buscando</span>
                    </button>
                    <button type="button" class="btn btn-secondary-light m-2 mt-4" wire:click="borrarFiltro" wire:target="borrarFiltro" wire:loading.class="opacity-50" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="borrarFiltro">Borrar Filtro</span>
                        <span wire:loading wire:target="borrarFiltro">Borrando</span>
                    </button>                    
                </div>
            </div> 
        </form>
    </div> 
    <div class="row my-3">
        @if(!empty($titulos))
            <table id="tableConciliaciones1" class="table text-nowrap table-bordered" style="width:100%">
                <thead>
                    <tr>
                        @foreach($titulos as $titulo)
                            @if(($titulo !== 'Id') && ($titulo !== 'CobroId') && ($titulo !== 'SubnominaId'))
                                <th>{{$titulo}}</th>
                            @endif
                        @endforeach
                        @can('nominas.deuda.ver.detalle')
                            <th>Nómina</th>
                            <th>Acciones</th>
                        @endcan    
                    </tr>
                </thead>
                <tbody>
                    @foreach($asegurados as $asegurado)
                        <tr scope="row">
                            @foreach($campos as $campo)
                                @if(($campo !== 'id') && ($campo !== 'cobro_id') && ($campo !== 'subnomina_id'))
                                    <td>{{ $asegurado->$campo }}</td>
                                @endif
                            @endforeach
                            @can('nominas.deuda.ver.detalle')
                                <td>
                                    {{ucwords($asegurado->nomina->titulo)}}
                                    <br>
                                    {{$asegurado->subnomina->archivo}}
                                </td>
                                <td>
                                    <a target="_blank" href="{{ route('deudas.show', $asegurado->id)}}" class="btn btn-success-light m-1">Detalle</a>
                                    <a target="_blank" href="{{ route('bitacoras.show', $asegurado->id)}}" class="btn btn-primary-light m-1">Bitácoras</a>
                                </td>
                            @endcan
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if( $asegurados->hasPages())
                <div class="row pt-3">{{ $asegurados->links() }}</div>
            @endif
        @else
        <table id="tableConciliaciones1" class="table text-nowrap table-bordered" style="width:100%">
            <thead>
                <tr>
                    <th>La nómina no tiene configurado los campos para mostrar información, favor configúralos o contáctate con el administrador del sistema.</th>
                </tr>
            </thead>
        </table>
        @endif
    </div>
@push('js')
<script>
Livewire.on('alerta', function(msj){
    Swal.fire('Mensaje', msj.titulo, 'info')
});
</script>
@endpush
</div>