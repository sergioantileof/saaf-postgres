<div>
    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">
                        Crear Despacho
                    </div>
                </div>
                <div class="card-body">
                    <x-jet.msj-sesion />
                    <div class="row">
                        <form action="{{ route('digitacion.proceso.upload') }}" method="post" enctype="multipart/form-data" id="image-upload" class="dropzone">
                            @csrf

                            <div class="row py-4">
                                <div class="col-sm-12 col-md-12 col-xl-12 my-3">
                                   <label for="password_confirmation" class="form-label">Nómina</label>
                                   <select class="form-select" name="nomina_id" id="nomina_id">
                                    <option value="">Elegir Nómina</option>
                                    @foreach($nominas as $nomina)
                                        <option value="{{$nomina->id}}">{{ucwords($nomina->titulo)}}</option>
                                    @endforeach
                                   </select>
                                </div>

                                <div class="col-sm-12 col-md-4 col-xl-4">
                                    <label for="poliza" class="form-label">Cantidad Documentos</label>
                                    <input class="form-control m-2" type="text" wire:model="cantidadDocumentos">
                                </div>

                            </div>
                        </form>
                        <div class="float-end my-2">
                                <button class="btn btn-secondary-light mt-1" wire:click="crearDespacho">Crear Despacho</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>