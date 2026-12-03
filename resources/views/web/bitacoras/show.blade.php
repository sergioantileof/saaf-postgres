<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">
                    Bitácora
                </h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Bitácora</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Detalle</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <!-- Page Header Close -->
    </x-slot>

    <div class="py-4">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="pt-4 pb-8 px-4">

                    <div class="row py-2">
                        <x-jet.msj-sesion />
                    </div>

                    @if(($cliente->contacto_cel == '0') || ($cliente->contacto_sms == '0') || ($cliente->contacto_wsp == '0') || ($cliente->contacto_email == '0'))
                        <div class="alert alert-danger alert-dismissible fade show my-2">
                            <ul>
                                @if(($cliente->contacto_cel == '0'))
                                    <li>Cliente no desea ser contactado por Teléfono</li>
                                @endif
                                @if(($cliente->contacto_sms == '0'))
                                    <li>Cliente no desea ser contactado por SMS</li>
                                @endif
                                @if(($cliente->contacto_wsp == '0'))
                                    <li>Cliente no desea ser contactado por Whatsapp</li>
                                @endif
                                @if(($cliente->contacto_email == '0'))
                                    <li>Cliente no desea ser contactado por Email</li>
                                @endif
                            </ul>
                        </div>
                    @endif

                    <div class="row py-2">
                        <div class="col-sm-12 col-md-12 col-xl-12">
                            <div class="table-responsive">
                                <table class="table text-nowrap table-bordered" style="width:100%">
                                    <tbody>
                                        <tr scope="row">
                                            <td class="px-2 py-2 flex items-center justify-end">
                                                <a href="{{route('deudas', $deuda->cobro_id)}}" class="btn btn-primary-light m-1">Listado</a>
                                                <a href="{{route('bitacoras.create', $deuda->id)}}" class="btn btn-teal-light m-1">Nueva Bitácora</a>
                                                <a href="{{route('clientes.edit', $deuda->cliente_id)}}" class="btn btn-success-light m-1">Editar Cliente</a>
                                                <a href="{{route('cobros.gestion.campaña')}}" class="btn btn-warning-light m-1">Gestionar Campaña</a>
                                                <a href="{{route('cobros.gestion.campaña.alertas', ['&idde='.$deuda->id])}}" class="btn btn-danger-light m-1">Alertas @if(count($deuda->alertas) > 0) ({{count($deuda->alertas)}}) @endif</a>
                                                <a href="{{route('cobros.gestion.campaña.envio.email', $deuda->id)}}" class="btn btn-secondary-light m-1">Enviar Email</a>
                                                <a href="{{route('cobros.gestion.campaña.envio.email.template', [$deuda->id, 0])}}" class="btn btn-warning-light ms-1"><i class="ri-mail-send-line"></i> Enviar Templates</a>
                                                @can('clientes.lateral.contactos.crear')
                                                    @empty(!$deuda->cliente_id)
                                                        <a href="{{route('contactos', [$deuda->cliente_id, $deuda->empresa_id, '&idde='.$deuda->id])}}" class="btn btn-teal-light m-1">Agregar Contacto</a>
                                                    @else
                                                    <a href="javascript:alert('No existe cliente asociado')" class="btn btn-teal-light m-1">Agregar Contacto</a>
                                                    @endempty
                                                @endcan

                                                @can('mandato.bancario.generar.pdf')
                                                    @empty(!$deuda->id)
                                                        <a href="{{route('deudas.create.mandato.bancario', $deuda->id)}}" class="btn btn-primary-light m-1">Mandato Bancario</a>
                                                    @endempty
                                                @endcan
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="px-2 py-2 flex items-center justify-end">
                                                @empty(!$deuda->templateScript)
                                                    <button type="button" class="btn btn-success m-1" data-bs-toggle="modal" data-bs-target="#crearBitacoraTipoModal">Template: {{$deuda->templateScript->tipo}}</button>

                                                    <div wire:ignore.self class="modal fade" id="crearBitacoraTipoModal" tabindex="-1" aria-labelledby="crearBitacoraTipoModalLabel" data-bs-keyboard="false" aria-hidden="true">
                                                        <div class="modal-dialog modal-lg">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h6 class="modal-title" id="crearBitacoraTipoModalLabel">
                                                                        {{$deuda->templateScript->nombre}}
                                                                    </h6>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                </div>
                                                                <form wire:submit.prevent="create">
                                                                    <div class="modal-body">
                                                                        <div class="text-start text-wrap">
                                                                            {!! \App\Support\HtmlSeguro::limpiar(nl2br((string) $deuda->templateScript->texto)) !!}
                                                                        </div>
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>                                                    
                                                @endempty
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="col-sm-12 col-md-12 col-xl-12">
                            <div class="table-responsive">
                                <table class="table text-nowrap table-bordered" style="width:100%">
                                    <thead>
                                        <tr class="bg-light">
                                            <th scope="col" class="px-6 py-3">
                                                Usuario
                                                @if( isset($deuda->estado) && !empty($deuda->estado))
                                                   / Estado / Motivo
                                                @endif
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Póliza / Identificador
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Razón Social / Rut
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Información Adicional
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Nómina
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr scope="row">
                                            <th scope="row" class="px-6 py-4 font-medium">
                                                {{ ucwords($deuda->user->name) }} {{ ucwords($deuda->user->lastname) }}
                                                <br>
                                                @if( isset($deuda->estado) && !empty($deuda->estado))
                                                    {{\App\Helpers\EstadosHelpers::getColorEstado($deuda->estado)}}
                                                    <br>
                                                    <br>
                                                    &nbsp;&nbsp;{{ucwords($deuda->motivo)}}
                                                @endif
                                            </th>
                                            <th scope="row" class="px-6 py-4 font-medium">
                                                {{ $deuda->poliza }}
                                                <br>
                                                <br>
                                                {{ $deuda->identificador }}
                                            </th>
                                            <td class="px-6 py-4">
                                                @if(!empty($deuda->razon_social))
                                                    {{ ucwords($deuda->razon_social) }}
                                                @else
                                                    {{ ucwords($deuda->nombres) }} {{ ucwords($deuda->apellidos_1) }} {{ ucwords($deuda->apellidos_2) }}
                                                @endif
                                                <br>
                                                {{ $deuda->rut }}@if(!empty($deuda->dv))-{{$deuda->dv}}@endif
                                            </td>
                                            <td class="px-6 py-4">
                                                @foreach($matrizInfoAdicionales as $matrizInfoAdicional)
                                                    @php
                                                    $campo = $matrizInfoAdicional->campo;
                                                    $tipoDato = $matrizInfoAdicional->dato;
                                                    @endphp
                                                    {{$matrizInfoAdicional->titulo}}: 
                                                        <strong>
                                                            @if($tipoDato === 'numero')
                                                                {{number_format($deuda->$campo, 0, ',', '.')}} 
                                                            @elseif($tipoDato === 'decimal')
                                                                {{number_format($deuda->$campo, 2, ',', '.')}}
                                                            @elseif($tipoDato === 'pesos')
                                                                $ {{number_format($deuda->$campo, 0, ',', '.')}}
                                                            @elseif($tipoDato === 'texto')
                                                                {{ucwords($deuda->$campo)}}
                                                            @elseif($tipoDato === 'fecha')
                                                                {{\Carbon\Carbon::parse($deuda->$campo)->format('d-m-Y')}}
                                                            @elseif($tipoDato === 'fecha-hora')
                                                                {{\Carbon\Carbon::parse($deuda->$campo)->format('d-m-Y H:i:s')}}
                                                            @endif
                                                        </strong>
                                                    <br>
                                                @endforeach
                                            </td>                                            
                                            <td class="px-6 py-4">
                                                {{ucwords($deuda->nomina->titulo)}}
                                            </td>
                                        </tr>

                                        @foreach($deudas as $deuda)
                                            <tr scope="row">
                                                <th scope="row" class="px-6 py-4 font-medium">
                                                    {{ ucwords($deuda->user->name) }} {{ ucwords($deuda->user->lastname) }}
                                                    <br>
                                                    @if( isset($deuda->estado) && !empty($deuda->estado))
                                                        {{\App\Helpers\EstadosHelpers::getColorEstado($deuda->estado)}}
                                                        <br>
                                                        <br>
                                                        &nbsp;&nbsp;{{ucwords($deuda->motivo)}}
                                                    @endif
                                                </th>
                                                <th scope="row" class="px-6 py-4 font-medium">
                                                    {{ $deuda->poliza }}
                                                    <br>
                                                    <br>
                                                    {{ $deuda->identificador }}
                                                </th>
                                                <td class="px-6 py-4">
                                                    @if(!empty($deuda->razon_social))
                                                        {{ ucwords($deuda->razon_social) }}
                                                    @else
                                                        {{ ucwords($deuda->nombres) }} {{ ucwords($deuda->apellidos_1) }} {{ ucwords($deuda->apellidos_2) }}
                                                    @endif
                                                    <br>
                                                    {{ $deuda->rut }}@if(!empty($deuda->dv))-{{$deuda->dv}}@endif
                                                </td>
                                                <td class="px-6 py-4">
                                                    @foreach($matrizInfoAdicionales as $matrizInfoAdicional)
                                                        @php
                                                        $campo = $matrizInfoAdicional->campo;
                                                        $tipoDato = $matrizInfoAdicional->dato;
                                                        @endphp
                                                        {{$matrizInfoAdicional->titulo}}: 
                                                            <strong>
                                                                @if($tipoDato === 'numero')
                                                                    {{number_format($deuda->$campo, 0, ',', '.')}} 
                                                                @elseif($tipoDato === 'decimal')
                                                                    {{number_format($deuda->$campo, 2, ',', '.')}}
                                                                @elseif($tipoDato === 'pesos')
                                                                    ${{number_format($deuda->$campo, 0, ',', '.')}}
                                                                @elseif($tipoDato === 'texto')
                                                                    {{ucwords($deuda->$campo)}}
                                                                @elseif($tipoDato === 'fecha')
                                                                    {{\Carbon\Carbon::parse($deuda->$campo)->format('d-m-Y')}}
                                                                @elseif($tipoDato === 'fecha-hora')
                                                                    {{\Carbon\Carbon::parse($deuda->$campo)->format('d-m-Y H:i:s')}}
                                                                @endif
                                                            </strong>
                                                            <br>
                                                    @endforeach
                                                </td>
                                                <td class="px-6 py-4">
                                                    {{ucwords($deuda->nomina->titulo)}}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        @empty(!$matrizBotonesDirectos)
                            <div class="col-sm-12 col-md-12 col-xl-12">
                                <div class="row my-2">
                                    @foreach($matrizBotonesDirectos as $matrizBotonesDirecto)
                                        <div class="col-xl-2">
                                            <form method="POST" name="{{$matrizBotonesDirecto->key}}" action="{{ route('bitacoras.store.direct', [$matrizBotonesDirecto->key, $deuda->id, $matrizBotonesDirecto->texto]) }}">
                                                @csrf
                                                <input type="hidden" name="query" value="{{$query}}">
                                                <button type="submit" class="btn btn-{{$matrizBotonesDirecto->color}}-light m-2">{{ucwords($matrizBotonesDirecto->titulo)}}</button>
                                            </form>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endempty

                        @if(!empty($contactos))
                            <div class="col-sm-12 col-md-12 col-xl-11">
                                <div class="table-responsive my-3">
                                    <h6 class="mt-2 mb-3">Contactos</h6>
                                    <table class="table text-nowrap table-bordered" style="width:100%">
                                        <thead>
                                            <tr class="bg-light">
                                                <th scope="col" class="px-6 py-3">
                                                    Código
                                                </th>
                                                <th scope="col" class="px-6 py-3">
                                                    Nombre
                                                </th>
                                                <th scope="col" class="px-6 py-3">
                                                    Email/Celular
                                                </th>
                                                <th scope="col" class="px-6 py-3">
                                                    Tipo
                                                </th>
                                                <th scope="col" class="px-6 py-3 text-center">
                                                    Estado
                                                </th>
                                                <th scope="col" class="px-6 py-3 text-center">
                                                    Fecha
                                                </th>                                                      
                                                <th scope="col" class="px-6 py-3 text-center">
                                                    Acciones
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($contactos as $contacto)
                                            <tr scope="row">
                                                <th scope="row" class="px-6 py-4">
                                                    {{$contacto->codigo}}
                                                </th>
                                                <td class="px-6 py-4">
                                                    {{ucwords($contacto->nombre)}}
                                                </td>
                                                <td class="px-6 py-4">
                                                    {{$contacto->valor}}
                                                </td>
                                                <td class="px-6 py-4">
                                                    {{ucwords($contacto->tipo)}}
                                                </td>
                                                <td class="px-6 py-4">
                                                    {{ucwords($contacto->estado->titulo)}}
                                                </td>
                                                <td class="px-6 py-4">
                                                    {{\Carbon\Carbon::parse($contacto->created_at)->format('d-m-Y H:i')}}

                                                    @if($contacto->nuevo == '1')
                                                        <span class="text-success fs-4"><i class="ri-check-double-line" title="Contactos nuevo"></i></span>
                                                    @endif
                                                </td>                                                
                                                <td class="px-6 py-4">
                                                    @can('clientes.lateral.contactos.editar')
                                                        <a href="{{route('contactos.edit', [$contacto->id, '&idde='.$deuda->id])}}" class="btn btn-danger-light m-1">Editar</a>
                                                    @endcan
                                                    @if((($contacto->tipo == 'celular') or ($contacto->tipo == 'teléfono')) && (strlen($contacto->valor) == 9))
                                                        <a href="{{route('contactabilidad.listado', ['&numero='.$contacto->valor.'&idde='.$deuda->id])}}" class="btn btn-primary-light m-1">Llamados</a>
                                                    @endif
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endif

                        <div class="table-responsive my-3">
                            <h6 class="mt-2 mb-3">Listado de Bitácoras</h6>
                            @foreach ($bitacoras as $bitacora)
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
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
