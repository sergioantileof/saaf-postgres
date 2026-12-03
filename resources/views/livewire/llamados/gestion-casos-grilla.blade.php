<div>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Llamados</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Gestión</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Casos</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <!-- Page Header Close -->
    </x-slot>

    <div class="col-xxl-12 col-xl-12">
        <div class="row">
            <div class="col-xl-12">
                <div class="row">
                    <div class="col-xxl-3 col-lg-3 col-md-3">
                        <div class="card custom-card overflow-hidden">
                            <div class="card-body">
                                <div class="d-flex align-items-top justify-content-between">
                                    <div class="flex-fill ms-3">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                                            <div>
                                                <p class="text-muted mb-0">Total Registros</p>
                                                <h4 class="fw-semibold mt-1">{{number_format($datos->total(), 0, ',', '.')}}</h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-2 col-lg-2 col-md-2">
                        <div class="card custom-card overflow-hidden">
                            <div class="card-body">
                                <div class="d-flex align-items-top justify-content-between">
                                    <div class="flex-fill ms-3">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                                            <div>
                                                <p class="text-muted mb-0">Contactados</p>
                                                <h4 class="fw-semibold mt-1">{{number_format($totalGrupoContactados, 0, ',', '.')}}</h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-2 col-lg-2 col-md-2">
                        <div class="card custom-card overflow-hidden">
                            <div class="card-body">
                                <div class="d-flex align-items-top justify-content-between">
                                    <div class="flex-fill ms-3">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                                            <div>
                                                <p class="text-muted mb-0">Revisión</p>
                                                <h4 class="fw-semibold mt-1">{{number_format($totalGrupoRevision, 0, ',', '.')}}</h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-2 col-lg-2 col-md-2">
                        <div class="card custom-card overflow-hidden">
                            <div class="card-body">
                                <div class="d-flex align-items-top justify-content-between">
                                    <div class="flex-fill ms-3">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                                            <div>
                                                <p class="text-muted mb-0">En Gestión</p>
                                                <h4 class="fw-semibold mt-1">{{number_format($totalGrupoSinGestion, 0, ',', '.')}}</h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-2 col-lg-2 col-md-2">
                        <div class="card custom-card overflow-hidden">
                            <div class="card-body">
                                <div class="d-flex align-items-top justify-content-between">
                                    <div class="flex-fill ms-3">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                                            <div>
                                                <p class="text-muted mb-0">Finalizados</p>
                                                <h4 class="fw-semibold mt-1">{{number_format($totalGrupoFinalizados, 0, ',', '.')}}</h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>                    
                </div>
            </div>
        </div>
    </div>    

    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-body">
                    <div class="row d-flex">
                        <div class="col-sm-12 col-md-3 col-xl-3">
                            <label for="nominaId" class="form-label">Nómina</label>
                            <select class="form-select m-2" wire:model.live="nominaId">
                                <option value="">Elegir Nómina...</option>
                                @foreach($nominas as $nom)
                                    <option value="{{$nom->id}}" @selected($nom->id == $nominaId)>{{ucwords($nom->titulo)}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-12 col-md-3 col-xl-3">
                            <label for="subnominaId" class="form-label">Subnómina</label>
                            <select class="form-select m-2" wire:model.live="subnominaId">
                                <option value="">Elegir Subnómina...</option>
                                @empty(!$subnominas)
                                    @foreach($subnominas as $subnom)
                                        <option value="{{$subnom->id}}" @selected($subnom->id == $subnominaId)>{{ucwords($subnom->periodo)}} - {{$subnom->archivo}}</option>
                                    @endforeach
                                @endempty
                            </select>
                        </div>                        
                        <div class="col-sm-12 col-md-3 col-xl-3">
                            <label for="estado" class="form-label">Estados</label>
                            <select class="form-select m-2" wire:model.live="estado">
                                <option value="">Elegir estado...</option>
                                @foreach($estados as $stringEstado)
                                    <option value="{{$stringEstado->estado}}" @if($estado == $stringEstado->estado) selected @endif>{{ucwords($stringEstado->estado)}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-12 col-md-3 col-xl-3">
                            <label for="estado" class="form-label">Subestados</label>
                            <select class="form-select m-2" wire:model.live="motivo">
                                <option value="">Elegir motivo...</option>
                                @foreach($motivos as $stringMotivo)
                                    <option value="{{$stringMotivo->motivo}}" @if($motivo == $stringMotivo->motivo) selected @endif>{{ucwords($stringMotivo->motivo)}}</option>
                                @endforeach
                            </select>
                        </div>                        
                    </div>
                    <div class="row d-flex">
                        <div class="col-sm-12 col-md-3 col-xl-3">
                            <label for="rut" class="form-label">Rut</label>
                            <input class="form-control m-2" type="number" wire:model="rut">
                        </div>
                        <div class="col-sm-12 col-md-3 col-xl-2">
                            <label for="poliza" class="form-label">Póliza</label>
                            <input class="form-control m-2" type="number" wire:model="poliza">
                        </div>
                        <div class="col-sm-12 col-md-3 col-xl-3">
                            <label for="razonSocial" class="form-label">Razón Social</label>
                            <input class="form-control m-2" type="text" wire:model="razonSocial">
                        </div>
                        <div class="col-sm-12 col-md-6 col-xl-4 pt-4">
                            <div class="btn-group mt-2">
                                <button type="button" class="btn btn-primary-light" wire:click="filtrar" wire:loading.attr="disabled" wire:loading.class="opacity-50">
                                    <spam wire:loading.remove wire:target="filtrar">Filtrar</spam> 
                                    <spam wire:loading wire:target="filtrar">Filtrando...</spam>
                                </button>
                                <button type="button" class="btn btn-secondary-light" wire:click="resetearFiltros" wire:loading.attr="disabled" wire:loading.class="opacity-50">
                                    <spam wire:loading.remove wire:target="resetearFiltros">Resetear Filtros</spam> 
                                    <spam wire:loading wire:target="resetearFiltros">Reseteando...</spam>                                    
                                </button>
                                <button type="button" class="btn btn-warning-light" wire:click="gestionarCasos" wire:loading.attr="disabled" wire:loading.class="opacity-50">
                                    <spam wire:loading.remove wire:target="gestionarCasos">Gestionar</spam> 
                                    <spam wire:loading wire:target="gestionarCasos">Ejecutando...</spam>
                                </button>                                
                                <button type="button" class="btn btn-success-light" wire:click="exportarExcel" wire:loading.attr="disabled" wire:loading.class="opacity-50">
                                    <spam wire:loading.remove wire:target="exportarExcel">Exportar</spam> 
                                    <spam wire:loading wire:target="exportarExcel">Generando...</spam>
                                </button>
                            </div>
                        </div>                            
                    </div>                    
                    <x-jet.msj-sesion />
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">
                        Listado de Casos
                    </div>
                </div>
                <div class="card-body">
                    <div class="pt-1 pb-3">
                        <div class="table-responsive">
                            <table class="table text-nowrap table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>&nbsp;</th>
                                        <th>Cliente</th>
                                        <th>Póliza</th>
                                        <th>Rut</th>
                                        <th>Monto</th>
                                        <th>F. Vencimiento</th>
                                        <th>Medio Pago</th>
                                        <th>Estado/Motivo</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($datos as $dato)
                                        <tr scope="row">
                                            <td>
                                                <input type="checkbox" class="form-check-input" wire:model="deudasIds" value="{{$dato->id}}"> 
                                            </td>
                                            <td>
                                                {{ucwords($dato->razon_social)}} 
                                            </td>
                                            <td>{{$dato->poliza}}</td>
                                            <td>
                                                {{$dato->rut}}{{(!empty($dato->dv)) ? '-'.ucwords($dato->dv) : ''}}
                                            </td>
                                            <td>{{number_format($dato->total, 0, ",", ".")}}</td>
                                            <td>{{$dato->fecha_cargo}}</td>
                                            <td>{{ucwords($dato->agrupador_1)}}</td>
                                            <td>
                                                {{\App\Helpers\EstadosHelpers::getColorEstado($dato->estado)}}
                                                <br>
                                                {{ucwords($dato->motivo)}}
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-success-light m-1" wire:click="mostrarBitacora({{$dato->id}})">Bitácora</button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @if($datos->hasPages())
                                <div class="row pt-3">
                                    {{$datos->withQueryString()->links()}}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="visualizarBitacorasModal" tabindex="-1" aria-labelledby="visualizarBitacorasModal" data-bs-keyboard="false" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-dialog-scrollable" style="max-width: 90%; width: 90%;">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="visualizarBitacorasModalLabel">
                        Bitacoras
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="table-responsive my-3">
                            <h6 class="mt-2 mb-3">Listado de Bitácoras</h6>
                            @empty(!$bitacoras)
                                @foreach($bitacoras as $bitacora)
                                    <table class="table text-nowrap table-bordered border-primary" style="width:100%">
                                        <thead>
                                            <tr class="bg-light">
                                                <th scope="col" class="px-6 py-3">
                                                    ID
                                                </th>
                                                <th scope="col" class="px-6 py-3">
                                                    Fecha
                                                </th>
                                                <th scope="col" class="px-6 py-3">
                                                    Usuario
                                                </th> 
                                                <th scope="col" class="px-6 py-3">
                                                    Categoría / Clasificación
                                                </th>  
                                                <th scope="col" class="px-6 py-3">
                                                    Seguimiento
                                                </th>                                        
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr scope="row">
                                                <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                                    {{ $bitacora->id }}
                                                </th>
                                                <td class="px-6 py-4">
                                                    {{ \Carbon\Carbon::parse($bitacora->fecha)->format('d-m-Y') }}
                                                    <br>
                                                    <br>
                                                    {{ \Carbon\Carbon::parse($bitacora->fecha)->format('H:i:s') }}
                                                    <br>
                                                    <br>
                                                    {{ \Carbon\Carbon::parse($bitacora->fecha)->diffForHumans() }}
                                                </td>
                                                <td class="px-6 py-4">
                                                    {{ ucwords($bitacora->user->name) }} {{ ucwords($bitacora->user->lastname) }}
                                                </td>
                                                <td class="px-6 py-4">
                                                    {{ucwords($bitacora->categoria)}}
                                                    <br />
                                                    {{ucwords($bitacora->clasificacion)}}
                                                </td>
                                                <td class="px-6 py-4">
                                                    @if( !empty($bitacora->seguimiento_accion) and !empty($bitacora->seguimiento_fecha) )
                                                    {{ Str::ucfirst($bitacora->seguimiento_accion) }}
                                                    <br>
                                                    {{ \Carbon\Carbon::parse($bitacora->seguimiento_fecha)->format('d-m-Y') }}                                                
                                                    @endif
                                                </td>
                                            </tr>
                                            @if($bitacora->clasificacion == 'email')
                                                @php
                                                    $email = DB::table('emails')->where('mensaje_id', '=', $bitacora->parametro2)->first();
                                                    $emailMail = DB::table('email_mails')->where('mensaje_id', '=', $bitacora->parametro2)->where('tipo', '=', 'to')->first();
                                                    $emailArchivos = DB::table('email_archivos')->where('mensaje_id', '=', $bitacora->parametro2)->get();
                                                @endphp
                                                <tr class="bg-light" scope="row">
                                                    <td>Email</td>
                                                    <td>Origen</td>
                                                    <td>Asunto</td>
                                                    <td>Fecha Envío</td>
                                                    <td>Mensaje Id</td>
                                                </tr>
                                                @if(!empty($email))
                                                    <tr scope="row">
                                                        <td>{{(!empty($emailMail)) ? $emailMail->mail : NULL}}</td>
                                                        <td>{{$email->email}}</td>
                                                        <td>{{ \App\Support\Rfc2047::decode($email->asunto ?? '') }}</td>
                                                        <td>{{$email->fecha}}</td>
                                                        <td>{{$email->mensaje_id}}</td>
                                                    </tr>
                                                @endif
                                                @if(!empty($emailArchivos))
                                                    <tr>
                                                        <td colspan="5">
                                                            <h6>Archivos:</h6>
                                                            @foreach($emailArchivos as $emailArchivo)
                                                                {{strtoupper($emailArchivo->extension)}} - {{$emailArchivo->nombre}} <br />
                                                            @endforeach
                                                        </td>
                                                    </tr>
                                                @endif
                                            @endif
                                            @if($bitacora->clasificacion != 'email')
                                                <tr class="bg-light">
                                                    <th colspan="5" scope="col" class="px-6 py-3 bg-light">
                                                        Asunto Bitácora
                                                    </th>
                                                </tr>
                                                <tr scope="row">
                                                    <th colspan="5" scope="row" class="px-6 py-2 border-b border-secondary-200 bg-secondary-100 text-neutral-800">
                                                        {{$bitacora->glosa}}
                                                    </th>
                                                </tr> 
                                            @endif 
                                            <tr class="bg-light">
                                                <th colspan="5" scope="col" class="px-6 py-3 bg-light">
                                                    Observación
                                                </th>
                                            </tr>
                                            <tr scope="row">
                                                <th colspan="5" scope="row" class="px-6 py-4 border-b border-secondary-200 bg-secondary-100 text-neutral-800">
                                                    {!! \App\Support\HtmlSeguro::limpiar($bitacora->texto) !!}
                                                </th>
                                            </tr> 
                                        </tbody>
                                    </table>
                                    <hr class="border border-light" />
                                @endforeach
                            @endempty
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" wire:click="createUser" wire:loading.attr="disabled" wire:target="createUser">Guardar</button>
                </div>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="gestionarCasosModal" tabindex="-1" aria-labelledby="gestionarCasosModal" data-bs-keyboard="false" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-dialog-scrollable" style="max-width: 50%; width: 50%;">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="gestionarCasosModalLabel">
                        Bitacoras
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="table-responsive my-3">
                            <h6 class="mt-2 mb-3">Tienes {{count($deudasIds)}} registros seleccionados</h6>

                            
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" wire:click="createUser" wire:loading.attr="disabled" wire:target="createUser">Guardar</button>
                </div>
            </div>
        </div>
    </div>    
</div>