<div>
    <div class="row">
        <form wire:submit="filtrar">
            <div class="row">
                <div class="col-sm-12 col-md-6 col-xl-2 my-1">
                    <select class="form-select" wire:model="cobro_id">
                        <option value="">Elegir...</option>
                        @foreach($nominas as $nomina)
                            <option value="{{$nomina->id}}">{{ucwords($nomina->titulo)}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-12 col-md-6 col-xl-2 my-1">
                    <input type="text" class="form-control" placeholder="Rut" aria-label="Rut" wire:model="rut">
                </div>
                <div class="col-sm-12 col-md-6 col-xl-2 my-1">
                    <input type="text" class="form-control" placeholder="Póliza / Contrato" aria-label="State" wire:model="poliza">
                </div>
                <div class="col-sm-12 col-md-6 col-xl-3 my-1">
                    <input type="text" class="form-control" placeholder="Nombre" aria-label="Nombre" wire:model="nombres">
                </div>
                <div class="col-sm-12 col-md-6 col-xl-2 my-1">
                    <input type="submit" class="btn btn-primary" value=" Buscar " >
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
                            @if($titulo !== 'id')
                                <th>{{$titulo}}</th>
                            @endif
                        @endforeach
                        @can('nominas.deuda.ver.detalle')
                            <th>Detalle</th>
                            <th>Bitácora</th>
                        @endcan    
                    </tr>
                </thead>
                <tbody>
                    @foreach($asegurados as $asegurado)
                        <tr scope="row">
                            @foreach($campos as $campo)
                                @if($campo !== 'id')
                                    <td>{{ $asegurado->$campo }}</td>
                                @endif
                            @endforeach
                            @can('nominas.deuda.ver.detalle')
                                <td><a target="_blank" href="{{ route('deudas.show', $asegurado->id)}}" class="btn btn-success-light m-1">Ver</a></td>
                                <td><a target="_blank" href="{{ route('bitacoras.show', $asegurado->id)}}" class="btn btn-primary-light m-1">Ver</a></td>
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
