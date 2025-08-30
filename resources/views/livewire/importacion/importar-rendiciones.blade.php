<div>
    <div class="tab-pane show active" id="personal-info" role="tabpanel">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-xl-7">
                <form wire:submit="agendarCargaDebito">
                    <div class="mb-3">
                        <label for="cobro_id" class="form-label">Usuario Asignación</label>
                        <select class="form-select" name="user_asigna_id" wire:model.live="user_asigna_id">
                            <option value="">Elegir...</option>
                            @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ucwords($user->name)}} {{ucwords($user->lastname)}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="cobro_id" class="form-label">Nómina</label>
                        <select class="form-select" name="cobroId" wire:model.live="cobroId">
                            <option value="">Elegir...</option>
                            @foreach($nominas as $nomina)
                            <option value="{{ $nomina->id }}">{{ ucwords($nomina->titulo) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="first-name" class="form-label">Fecha Rendición</label>
                        <input class="form-control" type="date" placeholder="Fecha Rendición" name="fecha_entrega" wire:model="fecha_entrega" />
                    </div>
                    <div class="mb-3">
                        <label for="first-name" class="form-label">Categoría</label>
                        <select class="form-select" name="parametro1" wire:model="parametro1">
                            <option value="">Elegir...</option>
                            <option value="depósito">Depósito</option>
                            <option value="transferencia">Transferencia</option>
                            <option value="móvil">Móvil</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="first-name" class="form-label">Proceso</label>
                        <select class="form-select" name="parametro2" wire:model="parametro2">
                            <option value="">Elegir...</option>
                            <option value="domiciliaria">Domiciliaria</option>
                            <option value="móvil">Móvil</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="first-name" class="form-label">Nombre Nómina a Importar</label>
                        <input class="form-control" type="text" placeholder="Archivo" name="archivo" wire:model="archivo"/>
                    </div>
                    <div class="col-12 text-center mb-3">
                        <a href="{{ route('importador') }}" class="btn btn-success">Listado</a>
                        <button type="submit" class="btn btn-success">Importar Archivo</button>
                    </div>
                </form>
            </div>
            <div class="col-sm-12 col-md-12 col-xl-5">
                <div class="row mb-2">
                    <div class="col-sm-12 col-md-12 col-xl-4">Método</div>
                    <div class="col-sm-12 col-md-12 col-xl-8">: <span class="font-weight-bold">{{$importar}}</span></div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-12 col-md-12 col-xl-4">Formato</div>
                    <div class="col-sm-12 col-md-12 col-xl-8">: <span class="font-weight-bold">{{$importar_formato}}</span></div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-12 col-md-12 col-xl-4">Estructura Archivo</div>
                    <div class="col-sm-12 col-md-12 col-xl-8">: <span class="font-weight-bold">{{$disco_archivo}}</span></div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-12 col-md-12 col-xl-4">Ruta en Disco</div>
                    <div class="col-sm-12 col-md-12 col-xl-8">: <span class="font-weight-bold">{{$disco_ruta}}</span></div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-12 col-md-12 col-xl-4">Categoría</div>
                    <div class="col-sm-12 col-md-12 col-xl-8">: <span class="font-weight-bold">{{$categoria}}</span></div>
                </div>
            </div>
        </div>
    </div>
@push('js')
<script>
    Livewire.on('alerta', function(msj){
        Swal.fire('Mensaje', msj.titulo, 'info')
    });
</script>
@endpush
</div>
