<div>
    <div class="row mb-3 border rounded-lg">
        <div class="col-xl-2 my-2">
            <label for="evento_envio" class="form-label">Evento Envío</label>
            <select class="form-select" wire:model="evento_envio">
                <option value="">Elegir...</option>
                @foreach($entregaEventos as $entregaEvento)
                    <option value="{{$entregaEvento->dato}}">{{ucwords($entregaEvento->dato)}}</option>
                @endforeach
            </select>
        </div>
        <div class="col-xl-2 my-2">
            <label for="evento_lectura" class="form-label">Evento Lectura</label>
            <select class="form-select" wire:model="evento_lectura">
                <option value="">Elegir...</option>
                @foreach($lecturaEventos as $lecturaEvento)
                    <option value="{{$lecturaEvento->dato}}">{{ucwords($lecturaEvento->dato)}}</option>
                @endforeach
            </select>
        </div>
        <div class="col-xl-2 my-2">
            <label for="periodo" class="form-label">Periodo</label>
            <select class="form-select" wire:model="periodo">
                <option value="">Elegir...</option>
                @foreach($periodos as $periodo)
                    <option value="{{$periodo->dato}}">{{ucwords($periodo->dato)}}</option>
                @endforeach
            </select>
        </div>        
        <div class="col-xl-1 my-2">
            <label for="rut" class="form-label">Rut</label>
            <input type="text" class="form-control" wire:model="rut" placeholder="Rut">
        </div>
        <div class="col-xl-2 my-2">
            <label for="email" class="form-label">Email</label>
            <input type="text" class="form-control" wire:model="email" placeholder="Email">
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
            <button type="button" class="btn btn-warning-light m-2 mt-4" wire:click="exportarSelected" wire:target="exportarSelected" wire:loading.class="opacity-50" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="exportarSelected">Exportar</span>
                <span wire:loading wire:target="exportarSelected">Exportando</span>
            </button>
        </div>        
   </div>

    <div class="row my-3">
        <div class="table-responsive">
            <table class="table text-nowrap table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Categoría</th>
                        <th>Período</th>
                        <th>Email</th>
                        <th>Asunto</th>
                        <th>Rut</th>
                        <th>Envio</th>
                        <th>Envio Fecha</th>
                        <th>Lectura</th>
                        <th>Lectura Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($enviosEmails as $envioEmail)
                        <tr scope="row">
                            <td>{{$envioEmail->id}}</td>
                            <td>{{ucwords($envioEmail->categoria)}}</td>
                            <td>{{ucwords($envioEmail->periodo)}}</td>
                            <td>{{ucwords($envioEmail->email)}}</td>
                            <td>{{ucwords($envioEmail->asunto)}}</td>
                            <td>{{ucwords($envioEmail->rut)}}</td>
                            <td>{{ucwords($envioEmail->evento)}}</td>
                            <td>{{($envioEmail->evento_fecha)}}</td>
                            <td>{{ucwords($envioEmail->evento_2)}}</td>
                            <td>{{($envioEmail->evento_2_fecha)}}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if($enviosEmails->hasPages())
                <div class="row pt-3">{{$enviosEmails->links()}}</div>
            @endif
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
        </script>
    @endpush
</div>