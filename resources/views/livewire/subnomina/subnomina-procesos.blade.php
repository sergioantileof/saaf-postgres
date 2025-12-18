<div>
    <!-- Start:: row-4 -->
    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">
                            <a href="{{route('subnominas.activas', 1)}}" class="btn  btn-primary">Nóminas Activas</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="file-export" class="table table-bordered text-nowrap" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Módulo</th>
                                    <th>Título</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($procesos as $proceso)
                                <tr>
                                    <td>{{ucwords($proceso->modulo)}}</td>
                                    <td>{{ucfirst($proceso->titulo)}}</td>
                                    <td>{{ucwords($proceso->estado->titulo)}}</td>
                                    <td>
                                        @can('nominas.subnominas.reejecutar.procesos')
                                            <button wire:click="formPoblarDatos({{$proceso->proceso_id}})"  class="btn btn-success-light m-2">Agendar Proceso</button>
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

    <div wire:ignore.self class="modal fade" id="formReagendarProcesosModal" tabindex="-1" aria-labelledby="formReagendarProcesosModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formReagendarProcesosModalLabel">
                        Agendar Ejecución de Proceso
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="agendarPoblarDatos">
                    <div class="modal-body">
                        <p>
                            Estás agendando la reejecución del siguiente proceso
                        </p>
                        <p>
                            <ul>
                                <li>Id Subnómina: <strong>{{$idSubnomina}}</strong></li>
                                <li>Título Subnómina: <strong>{{$tituloSubnomina}}</strong></li>
                                <li>Id Proceso: <strong>{{$idProceso}}</strong></li>
                                <li>Título Proceso: <strong>{{$tituloProceso}}</strong></li>
                            </ul>
                        </p>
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
