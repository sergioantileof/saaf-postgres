<div>
    <div wire:ignore.self class="modal fade" id="estructuraArchivoModal" tabindex="-1" aria-labelledby="estructuraArchivoModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="estructuraArchivoModalLabel">
                        Estructura del Archivo 
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form wire:submit.prevent="createUser">
                    <div class="modal-body">
                        <div class="row">

                            <h6 class="my-2">
                                Llenado del archivo a importar para configuración masiva de accesos
                            </h6>

                            <p class="my-2">
                                <strong>Explicación de los campos:</strong>
                            </p>

                            <ul class="mx-4">
                                <li><strong>Columna A (Código):</strong> especificar el número de la póliza / rut / rut del asegurado, debe tener relación con el Tipo</li>
                                <li><strong>Columna B (User Id):</strong> corresponde al id único generado para cada usuario, se puede visualizar en la opción "Usuarios"</li>
                                <li><strong>Columna C (Tipo):</strong> debe ser poliza, rut, rut_2 (rut_ = rut asegurado)</li>
                                <li><strong>Columna D (Estado id):</strong> ingrersar numero 1 = activo o 2 = inactivo</li>
                                <li><strong>Columna E (Acción):</strong> permite la acción de agregar o modificar</li>
                            </ul>

                            <p class="my-2">
                                <strong>Ejemplo de llenado:</strong>
                            </p>

                            <table class="table table-bordered text-nowrap mx-2" style="width:95%">
                                <thead>
                                    <tr>
                                        <th>Código</th>
                                        <th>User Id</th>
                                        <th>Tipo</th>
                                        <th>Estado Id</th>
                                        <th>Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1111111111</td>
                                        <td>1</td>
                                        <td>poliza</td>
                                        <td>1</td>
                                        <td>agregar</td>
                                    </tr>
                                </tbody>                                
                            </table>

                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary-light" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="row mb-1">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header d-sm-flex d-block">
                    <div class="row">
                        <h6 class="my-1">
                            Asignar rut y códigos permite que el usuario tenga acceso a información de nóminas filtradas por estos atributos. 
                            @if($mostrando == 'config')
                                Mostrando información configurada
                            @else
                                Mostrando información no configurada
                            @endif
                        </h6>
                    </div>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        <div class="tab-pane show active" id="personal-info" role="tabpanel">
                            <div class="p-sm-3 p-0">
                                <div class="row my-1">
                                    <div class="col-xl-2">
                                        <label for="tipo_acceso" class="form-label">Tipo Acceso</label>
                                        <select class="form-select" wire:model.live="tipoAcceso">
                                            <option value="">Elegir...</option>
                                            <option value="poliza">Póliza</option>
                                            <option value="rut">Rut</option>
                                            <option value="rut_2">Rut 2</option>
                                            {{-- <option value="holding">Holding</option> --}}
                                            {{-- <option value="intermediario">Intermediario</option> --}}
                                            {{-- <option value="rut_supervisor">Rut Supervisor</option> --}}
                                            {{-- <option value="rut_colaborador">Rut Colaborador</option> --}}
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
                                    <div class="row my-2">
                                        <h6 class="fw-semibold my-2 text-success">
                                            Códigos:

                                            @if($mostrando == 'config')
                                                configurados
                                            @else
                                                no configurados
                                            @endif
                                        </h6>
                                    </div>

                                    <div class="row my-1">
                                        {{-- <div class="card-footer col-sm-12 col-md-12 col-lg-9">
                                            <div class="float-end">
                                                <a href="{{ route('users') }}"  class="btn btn-light m-1">Listado</a>
                                                <button type="button" class="btn btn-secondary m-1" wire:click="generarExcel">Descargar Excel</button>
                                                <button type="button" class="btn btn-success m-1" wire:click="mostrarConfigurados">Mostrar Configurados</button>
                                                <button type="button" class="btn btn-warning m-1" wire:click="mostrarNoConfigurados">Mostrar No Configurados</button>
                                                <button type="button" class="btn btn-primary m-1" wire:click="actualizarCodigo">Actualizar Códigos</button>
                                            </div>
                                        </div> --}}
                                        <div class="col-sm-12 col-md-12 col-lg-9 my-2">
                                            <div class="table-responsive">
                                                <table class="table table-bordered text-nowrap" style="width:100%">
                                                    <thead>
                                                        <tr>
                                                            <th>
                                                                <input type="text" class="form-control w-80" wire:model="campoFiltro" placeholder="Ingresa el {{ucwords($tipoAcceso)}}">
                                                            </th>
                                                            <th>
                                                                <button type="button" class="btn btn-primary-light m-1" wire:click="aplicarFiltro" wire:loading.class="opacity-20" wire:loading.attr="disabled" wire:target="aplicarFiltro">Filtrar</button>
                                                                <button type="button" class="btn btn-teal-light m-1" wire:click="resetearFiltro" wire:loading.class="opacity-20" wire:loading.attr="disabled" wire:target="resetearFiltro">Borrar Filtro</button>
                                                            </th>
                                                        </tr>                                                        
                                                    </thead>
                                                </table>

                                                <table class="table table-bordered text-nowrap" style="width:100%">
                                                    <thead>
                                                        <tr>
                                                            <th>{{$campoCodigos->count()}} registros ({{$mostrando}})</th>
                                                            <th>Nro</th>
                                                            <th>Campo ({{ucwords($tipoAcceso)}})</th>
                                                            <th>Razón Social</th>
                                                            @if($mostrando === 'config')
                                                            <th>Eliminar</th>
                                                            @elseif($mostrando === 'no config')
                                                            <th>Agregar</th>
                                                            @endif
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($campoCodigos as $i => $campoCodigo)
                                                        <tr>
                                                            <td><input class="form-checbox" type="checkbox" value="{{$campoCodigo->campo}}" wire:model="codigo"></td>
                                                            <td>{{($i+1)}}</td>
                                                            <td><input class="form-control" type="text" name="rut[]" value="{{$campoCodigo->campo}}"></td>
                                                            <td><input class="form-control" type="text" value="{{$campoCodigo->razon_social}}"></td>
                                                            @if($mostrando === 'config')
                                                            <td><button type="button" class="btn btn-danger-light m-1" onclick="actualizarEstado('{{$campoCodigo->campo}}')"  wire:loading.class="opacity-20" wire:loading.attr="disabled" wire:target="actualizarEstado"><i class="ri-delete-bin-6-fill"></i></button></td>
                                                            @elseif($mostrando === 'no config')
                                                            <td><button type="button" class="btn btn-success-light m-1" onclick="actualizarAgregar('{{$campoCodigo->campo}}')"  wire:loading.class="opacity-20" wire:loading.attr="disabled" wire:target="actualizarAgregar"><i class="ri-add-box-fill"></i></i></button></td>
                                                            @endif
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-12 col-lg-3 my-2">
                                            <div class="card-footer col-sm-12 col-md-12 col-lg-12">
                                                <div class="float-end">
                                                    <button type="button" class="btn btn-danger-light" data-bs-toggle="modal" data-bs-target="#estructuraArchivoModal">Explicación Llenado</button>
                                                    <br><br>
                                                    <a href="{{ route('users') }}"  class="btn btn-light m-1">Listado</a>
                                                    <br><br>
                                                    <button type="button" class="btn btn-secondary-light m-1" wire:click="generarExcel" wire:loading.class="opacity-20" wire:loading.attr="disabled" wire:target="generarExcel">Descargar Excel</button>
                                                    <br><br>
                                                    <button type="button" class="btn btn-success-light m-1" wire:click="mostrarQuery('config')" wire:loading.class="opacity-20" wire:loading.attr="disabled" wire:target="mostrarQuery">Mostrar Configurados</button>
                                                    <br><br>
                                                    <button type="button" class="btn btn-warning-light m-1" wire:click="mostrarQuery('noconfig')" wire:loading.class="opacity-20" wire:loading.attr="disabled" wire:target="mostrarQuery">Mostrar No Configurados</button>
                                                    <br><br>
                                                    <button type="button" class="btn btn-primary-light m-1" wire:click="actualizarCodigo" wire:loading.class="opacity-20" wire:loading.attr="disabled" wire:target="actualizarCodigo" @disabled($mostrando === 'config')>Actualizar Códigos</button>
                                                </div>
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
                        <button type="submit" class="btn btn-primary-light m-1" wire:click="actualizarCodigo" wire:loading.class="opacity-20" wire:loading.attr="disabled" wire:target="actualizarCodigo" @disabled($mostrando === 'config')>Actualizar Códigos</button>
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
        Livewire.on('modal', function(msj){
            $('#'+msj.id).modal(msj.estado);
        });        
        Livewire.on('alerta', function(msj){
            Swal.fire('Mensaje', msj.titulo, msj.icono)
        });

        function actualizarEstado(codigo)
        {
            Swal.fire({
                title: "Estás seguro que deseas eliminar?",
                // showDenyButton: true,
                showCancelButton: true,
                confirmButtonText: "Confirmar",
                // denyButtonText: `Don't save`
            }).then((result) => {
                if(result.isConfirmed)
                {
                    let timerInterval;
                    Swal.fire({
                    title: "Procesando la solicitud",
                    timer: 20000,
                    timerProgressBar: true,
                    didOpen: () => {
                        Swal.showLoading();
                        const timer = Swal.getPopup().querySelector("b");
                        timerInterval = setInterval(() => {
                            timer.textContent = `${Swal.getTimerLeft()}`;
                        }, 100);
                        },
                        willClose: () => {
                        clearInterval(timerInterval);
                        }
                    });

                    @this.actualizarEstado(codigo);
                }
            });
        }

        function actualizarAgregar(codigo)
        {
            Swal.fire({
                title: "Estás seguro que deseas agregar?",
                // showDenyButton: true,
                showCancelButton: true,
                confirmButtonText: "Confirmar",
                // denyButtonText: `Don't save`
            }).then((result) => {
                if(result.isConfirmed)
                {
                    let timerInterval;
                    Swal.fire({
                    title: "Agregando la información",
                    timer: 20000,
                    timerProgressBar: true,
                    didOpen: () => {
                        Swal.showLoading();
                        const timer = Swal.getPopup().querySelector("b");
                        timerInterval = setInterval(() => {
                            timer.textContent = `${Swal.getTimerLeft()}`;
                        }, 100);
                        },
                        willClose: () => {
                        clearInterval(timerInterval);
                        }
                    });

                    @this.actualizarAgregar(codigo);
                }
            });
        }        
    </script>
@endpush
</div>
