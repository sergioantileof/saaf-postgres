<div>
    <div class="tab-pane show active" id="personal-info" role="tabpanel">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-xl-7">
                <form wire:submit="agendarCargaDebito">

                    @if($procesoDebito == 2)
                        <div class="alert alert-danger alert-dismissible fade show my-2">
                            <p>La nómina seleccionada no tiene habilitado el proceso para importar nóminas.</p>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"><i class="bi bi-x"></i></button>
                        </div>
                    @endif

                    <div class="mb-3">
                        <label for="cobroId" class="form-label">Nómina</label>
                        <select class="form-select" wire:model.live="cobroId" wire:loading.attr="disabled">
                            <option value="">Elegir...</option>
                            @foreach($nominas as $nomina)
                            <option value="{{ $nomina->id }}">{{ ucwords($nomina->titulo) }}</option>
                            @endforeach
                        </select>
                        @error('cobroId')
                            <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="proceso" class="form-label">Proceso</label>
                        <select class="form-select" wire:model.live="proceso" wire:loading.attr="disabled">
                            <option value="">Elegir...</option>
                            @foreach($bases as $base)
                            <option value="{{$base->proceso}}">{{ucwords($base->titulo)}}</option>
                            @endforeach
                        </select>
                        @error('proceso')
                            <span class="text-danger">{{$message}}</span>
                        @enderror                        
                    </div>
                    <div class="mb-3">
                        <label for="first-name" class="form-label">Acción</label>
                        <select class="form-select" wire:model="accion" wire:loading.attr="disabled">
                            <option value="ejecutar">Ejecutar</option>
                            <option value="validar">Validar</option>
                        </select>
                        @error('accion')
                            <span class="text-danger">{{$message}}</span>
                        @enderror                        
                    </div>

                    <div class="my-3">
                        <label for="periodo" class="form-label">Periodo</label>
                        <input class="form-control" type="date" wire:model="periodo" wire:loading.attr="disabled">
                        @error('periodo')
                            <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>

                    <div class="my-3">
                        <label for="fecha" class="form-label">Fecha Ejecución</label>
                        <input class="form-control" type="date" wire:model="fecha" wire:loading.attr="disabled">
                        @error('fecha')
                            <span class="text-danger">{{$message}}</span>
                        @enderror 
                    </div>

                    <div class="my-3">
                        <label for="hora" class="form-label">Hora Ejecución</label>
                        <input class="form-control" type="time" wire:model="hora" wire:loading.attr="disabled">
                        @error('hora')
                            <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>
                    <div class="my-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" @checked(old('forzarImportacion') == 1) wire:model="forzarImportacion" value="1">
                            <label class="form-check-label" for="forzarImportacion">Forzar Importación</label>
                        </div>
                        @error('forzarImportacion')
                            <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>
                    <br>

                    <input type="hidden" wire:model="var_archivo">
                    <input type="hidden" wire:model="var_fecha_entrega">
                    <input type="hidden" wire:model="var_parametro1">
                    <input type="hidden" wire:model="var_parametro2">
                    <input type="hidden" wire:model="var_parametro3">
                    <input type="hidden" wire:model="var_user_asigna_id">

                    @empty(!$baseSelect)

                       <h6 class="my-3">
                            Importación de: <span class="text-success">{{ucwords($titulo)}}</span>
                        </h6>

                        @if($baseSelect->var_archivo == 1)

                            <div class="my-3">
                                <label for="archivo" class="form-label">Nombre Nómina a Importar</label>
                                <input class="form-control" type="text" placeholder="Nombre del archivo con extensión" wire:model="archivo" wire:loading.attr="disabled">
                                <p>Si no ingresa el nombre del archivo, la plataforma buscará el nombre configurado por defecto.</p>
                                @error('archivo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        @endif
 
                        @if($baseSelect->var_fecha_entrega == 1)
                            <div class="my-3">
                                <label for="fecha_entrega" class="form-label">Fecha Entrega</label>
                                <input class="form-control" type="text" wire:model="fecha_entrega" wire:loading.attr="disabled">
                                @error('fecha_entrega')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror    
                            </div>
                        @endif

                        @if($baseSelect->var_parametro1 == 1)
                            <div class="my-3">
                                <label for="parametro1" class="form-label">Parámetro 1</label>
                                <input class="form-control" type="text" wire:model="parametro1" wire:loading.attr="disabled">
                                @error('parametro1')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        @endif

                        @if($baseSelect->var_parametro2 == 1)
                            <div class="my-3">
                                <label for="parametro2" class="form-label">Parámetro 2</label>
                                <input class="form-control" type="text" wire:model="parametro2" wire:loading.attr="disabled">
                                @error('parametro2')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        @endif

                        @if($baseSelect->var_parametro3 == 1)
                            <div class="my-3">
                                <label for="parametro3" class="form-label">Parámetro 3</label>
                                <input class="form-control" type="text" wire:model="parametro3" wire:loading.attr="disabled">
                                @error('parametro3')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        @endif

                        @if($baseSelect->var_user_asigna_id == 1)
                            <div class="my-3">
                                <label for="user_asigna_id" class="form-label">User Asigna</label>
                                <select class="form-select" wire:model="user_asigna_id" wire:loading.attr="disabled">
                                    <option value="">Elegir...</option>
                                    @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ucwords($user->name)}} {{ucwords($user->lastname)}}</option>
                                    @endforeach
                                </select>
                                @error('parametro3')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror 
                            </div>
                        @endif

                    @endempty
                    <div class="col-12 text-center mb-3">
                        <a href="{{ route('cobros',1) }}" class="btn btn-success">Listado</a>
                        <button type="submit" class="btn btn-success" @disabled($procesoDebito == 2 || $activar == 0)>Importar Archivo</button>
                    </div>
                </form>
            </div>
            <div class="col-sm-12 col-md-12 col-xl-5">
                @empty(!$disco_ruta)
                    <div class="row mb-2">
                        <div class="col-sm-12 col-md-12 col-xl-4">Ruta en Disco</div>
                        <div class="col-sm-12 col-md-12 col-xl-8">: <span class="font-weight-bold">{{$disco_ruta}}</span></div>
                    </div>
                @endempty
                @empty(!$baseSelect)
                    <div class="row mb-2">
                        <div class="col-sm-12 col-md-12 col-xl-4">Estructura Archivo</div>
                        <div class="col-sm-12 col-md-12 col-xl-8">: <span class="font-weight-bold">{{$archivo_default}}</span></div>
                    </div>
                @endempty
            </div>
        </div>
    </div>

    @empty(!$agendasProcesos)
        <h6>Procesos agendados</h6>
        <div class="row border">
            <div class="col-12 my-3">
                <table id="tableConciliaciones1" class="table text-nowrap table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Archivo</th>
                            <th>Fecha</th>
                            <th>Período</th>
                            <th>Fecha Entrega</th>
                            <th>Estado</th>
                            <th>Usuario</th>
                            <th>Creación</th>
                            <th>Finalización</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($agendasProcesos as $agendaProceso)
                            <tr scope="row">
                                <td>{{$agendaProceso->id}}</td>
                                <td>{{$agendaProceso->archivo}}</td>
                                <td>{{$agendaProceso->fecha}}</td>
                                <td>{{$agendaProceso->periodo}}</td>
                                <td>{{$agendaProceso->fecha_entrega}}</td>
                                <td>{{ucwords($agendaProceso->estado->titulo)}}</td>
                                <td>{{ucwords($agendaProceso->user->name)}} {{ucwords($agendaProceso->user->lastname)}}</td>
                                <td>{{$agendaProceso->created_at}}</td>
                                <td>{{$agendaProceso->updated_at}}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endempty 
@push('js')
<script>
    Livewire.on('alerta', function(msj){
        Swal.fire('Mensaje', msj.titulo, 'info')
    });
</script>
@endpush
</div>
