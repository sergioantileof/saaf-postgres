<div>
    <div class="row mb-5">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header d-sm-flex d-block">
                    <ul class="nav nav-tabs nav-tabs-header mb-0 d-sm-flex d-block" role="tablist">
                        <li class="nav-item m-1">
                            <a class="nav-link active" data-bs-toggle="tab" role="tab" aria-current="page" href="#personal-info" aria-selected="true">Información</a>
                        </li>
                    </ul>
                    <div class="row">
                        <p class="my-2">
                            Asignar rut y códigos permite que el usuario tenga acceso a información de nóminas filtradas por estos atributos. 
                            @if($mostrando == 'config')
                                Mostrando información configurada
                            @else
                                Mostrando información no configurada
                            @endif
                        </p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        <div class="tab-pane show active" id="personal-info"
                            role="tabpanel">
                            <div class="p-sm-3 p-0">
                                <div class="row my-3">
                                    <div class="col-xl-2">
                                        <label for="tipo_acceso" class="form-label">Tipo Acceso</label>
                                        <select class="form-select" wire:model.live="tipoAcceso">
                                            <option value="">Elegir...</option>
                                            <option value="poliza">Póliza</option>
                                            <option value="rut">Rut</option>
                                            <option value="rut_2">Rut 2</option>
                                            <option value="holding">Holding</option>
                                            <option value="intermediario">Intermediario</option>
                                            <option value="rut_supervisor">Rut Supervisor</option>
                                            <option value="rut_colaborador">Rut Colaborador</option>
                                        </select>
                                    </div>
                                    <div class="col-xl-3">
                                        <label for="tipo_acceso" class="form-label">Nóminas</label>
                                        <select class="form-select" wire:model="nominaId">
                                            <option value="">Elegir...</option>
                                            @foreach($nominas as $nomina)
                                                <option value="{{$nomina->id}}">{{ucwords($nomina->titulo)}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-xl-3">
                                        <label for="first-name" class="form-label">Nombres</label>
                                        <input type="text" class="form-control" id="name" name="name" placeholder="Nombres" value="{{ $user->name }}" disabled >
                                    </div>
                                    <div class="col-xl-3">
                                        <label for="last-name" class="form-label">Apellidos</label>
                                        <input type="text" class="form-control" id="lastname" name="lastname" placeholder="Apellidos" value="{{ $user->lastname }}" disabled>
                                    </div>
                                </div>

                                @if(!empty($campoCodigos))
                                    <h6 class="fw-semibold mt-2 text-success">
                                        Códigos:

                                        @if($mostrando == 'config')
                                            configurados
                                        @else
                                            no configurados
                                        @endif
                                    </h6>

                                    <div class="row my-3">
                                        <div class="card-footer col-sm-12 col-md-12 col-lg-9">
                                            <div class="float-end">
                                                <a href="{{ route('users') }}"  class="btn btn-light m-1">Listado</a>
                                                <button type="button" class="btn btn-secondary m-1" wire:click="generarExcel">Descargar Excel</button>
                                                <button type="button" class="btn btn-success m-1" wire:click="mostrarConfigurados">Mostrar Configurados</button>
                                                <button type="button" class="btn btn-warning m-1" wire:click="mostrarNoConfigurados">Mostrar No Configurados</button>
                                                <button type="button" class="btn btn-primary m-1" wire:click="actualizarCodigo">Actualizar Códigos</button>
                                            </div>
                                        </div>

                                        <div class="col-sm-12 col-md-12 col-lg-9 my-2">
                                            <div class="table-responsive">
                                                <table class="table table-bordered text-nowrap" style="width:100%">
                                                    <thead>
                                                        <tr>
                                                            <th>{{$campoCodigos->count()}} registros ({{$mostrando}})</th>
                                                            <th>Nro</th>
                                                            <th>Campo ({{ucwords($tipoAcceso)}})</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($campoCodigos as $i => $campoCodigo)
                                                        <tr>
                                                            <td><input class="form-checbox" type="checkbox" value="{{$campoCodigo->campo}}" wire:model="codigo"></td>
                                                            <td>{{($i+1)}}</td>
                                                            <td><input class="form-control" type="text" name="rut[]" value="{{$campoCodigo->campo}}"></td>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="float-end">
                        <a href="{{ route('users') }}"  class="btn btn-light m-1">Listado</a>
                        <button type="submit" class="btn btn-primary m-1">Actualizar Códigos</button>
                    </div>
                </div>

            </div>
        </div>
    </div>
@push('js')
    <script>
        $(document).ready(function(){
            $('.select-basico-multiple').select2({
                placeholder: "Elegir...",
            });

        });
        
    </script>
@endpush
</div>
