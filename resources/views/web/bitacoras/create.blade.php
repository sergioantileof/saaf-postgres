<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">
                    Agregar Nueva Bitácora  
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
                    <form method="POST" action="{{ route('bitacoras.store') }}">
                        @csrf
                        <div class="row py-2">
                            <h5>Nómina: <span class="fs-bold text-success">{{ucwords($nomina->titulo)}}</span></h5>
                            
                            <div class="flex items-center justify-between my-3">
                                <a href="{{ route('bitacoras.show', $deuda->id) }}" class="btn btn-secondary">Bitácoras</a>
                                <button type="submit" class="btn btn-primary">Guardar</button>
                            </div>

                            <div class="table-responsive">
                                <table class="table text-nowrap table-bordered" style="width:100%">
                                    <thead>
                                        <tr class="bg-light">
                                            <th scope="col" class="px-6 py-3">
                                                Póliza
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Rut
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Razón Social
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Nómina
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr scope="row">
                                            <th scope="row" class="px-6 py-4 font-medium">
                                                {{ $deuda->poliza }}
                                            </th>
                                            <td class="px-6 py-4">
                                                {{ $deuda->rut }}
                                                @if(!empty($deuda->dv))
                                                    -{{ $deuda->dv }}
                                                @endif
                                            </td>
                                            <td class="px-6 py-4">
                                                @if(!empty($deuda->razon_social))
                                                    {{ ucwords($deuda->razon_social) }}
                                                @else
                                                    {{ ucwords($deuda->nombres) }} {{ ucwords($deuda->apellidos_1) }} {{ ucwords($deuda->apellidos_2) }}
                                                @endif
                                            </td>
                                            <td class="px-6 py-4">
                                                {{ucwords($deuda->nomina->titulo)}}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            
                            <div class="row mt-2">
                                <input type="hidden" name="deuda_id" value="{{$deuda->id}}">
                                <div class="my-2">
                                    <div class="table-responsive">
                                        <table class="table text-nowrap table-bordered" style="width:100%">
                                            <thead>
                                                <tr class="bg-light">
                                                    @if(!empty($columnaEstados))
                                                    <th scope="col" class="px-6 py-3">
                                                        Estado
                                                    </th>
                                                    @endif
                                                    @if(!empty($motivos))
                                                    <th scope="col" class="px-6 py-3">
                                                        Motivo
                                                    </th>
                                                    @endif
                                                    <th scope="col" class="px-6 py-3">
                                                        Clasificación Bitácora
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    @php
                                                        $existeEstado = in_array($deuda->estado, $appBloqueoBitacoras);
                                                    @endphp
                                                    {{$existeEstado}}
                                                    @if(!empty($columnaEstados))
                                                        <th scope="row" class="px-6 py-4">
                                                            <select class="form-select" name="estado" required>
                                                                @if($existeEstado == 0)
                                                                    @foreach($columnaEstados as $columnaEstado)
                                                                        <option value="{{$columnaEstado->key}}" @selected($deuda->estado == $columnaEstado->key)>{{ucwords($columnaEstado->titulo)}}</option>
                                                                    @endforeach
                                                                @else
                                                                        <option value="{{$deuda->estado}}" selected>{{ucwords($deuda->estado)}}</option>
                                                                @endif
                                                            </select>
                                                        </td>
                                                    @endif
                                                    @if(!empty($motivos))
                                                        <th scope="row" class="px-6 py-4">
                                                            <select class="form-select" name="motivo">
                                                                <option value="">Elegir Motivo</option>
                                                                @if($existeEstado == 0)
                                                                    @foreach($motivos as $motivo)
                                                                        <option value="{{$motivo->key}}" @if($deuda->motivo == $motivo->key) selected @endif>{{ucwords($motivo->titulo)}}</option>
                                                                    @endforeach
                                                                @else
                                                                    <option value="{{$deuda->estado}}" selected>{{ucwords($deuda->estado)}}</option>
                                                                @endif
                                                            </select>
                                                        </td>
                                                    @endif
                                                    <th scope="row" class="px-6 py-4">
                                                        <select class="form-select" name="clasificacion" required>
                                                            <option value="">Elegir Clasificación</option>
                                                            @foreach($clasificaciones as $clasificacion)
                                                                <option value="{{$clasificacion->key}}" @if($deuda->clasificacion == $clasificacion->key) selected @endif>{{ucwords($clasificacion->titulo)}}</option>
                                                            @endforeach
                                                        </select>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>

                                        <br>

                                        <table class="table text-nowrap table-bordered" style="width:100%">
                                            <thead>
                                                <tr class="bg-light">
                                                    <th scope="col" class="px-6 py-3">
                                                        Casos pendientes
                                                    </th>
                                                    <th scope="col" class="px-6 py-3">
                                                        Mensaje
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <th scope="row" class="px-6 py-4 w-25">
                                                        <table class="table text-nowrap table-bordered" style="width:100%">
                                                            <thead>
                                                                <tr class="bg-secondary-">
                                                                    <th>&nbsp;</th>
                                                                    <th>Id</th>
                                                                    <th>Póliza</th>
                                                                    <th>Período</th>
                                                                    <th>Monto</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach($casos as $caso)
                                                                <tr>
                                                                    <th>
                                                                        @if($deuda->id == $caso->id)
                                                                            <input type="checkbox" name="deudaId[]" checked value="{{$caso->id}}" disabled>
                                                                        @else                                                                        
                                                                            <input type="checkbox" name="deudaId[]" checked value="{{$caso->id}}">
                                                                        @endif
                                                                    </td>
                                                                    <th>{{$caso->id}}</td>
                                                                    <th>{{$caso->poliza}}</td>
                                                                    <th>{{$caso->periodo}}</td>
                                                                    <th>{{number_format($caso->total, 0, ',', '.')}}</td>                                                    
                                                                </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </td>
                                                    <th scope="row" class="px-6 py-4 w-75">
                                                        <textarea class="form-control" name="texto" placeholder="Escribe tu mensaje" rows="10" required></textarea>
                                                    </td>                                                    
                                                </tr>
                                            </tbody>
                                        </table>
                                        
                                        <p>&nbsp;</p>

                                        <h5>Programar Alertas</h5>

                                        <table class="table text-nowrap table-bordered" style="width:100%">
                                            <thead>
                                                <tr class="bg-light">
                                                    <th scope="col" class="px-6 py-3">
                                                        Acción
                                                    </th>
                                                    <th scope="col" class="px-6 py-3">
                                                        Fecha
                                                    </th>
                                                    <th scope="col" class="px-6 py-3">
                                                        Hora
                                                    </th>
                                                    <th scope="col" class="px-6 py-3">
                                                        Rut
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <th scope="row" class="px-6 py-4">
                                                        <select class="form-select" name="seguimiento_accion">
                                                            <option value="">Elegir Acción</option>
                                                            @foreach($acciones as $accion)
                                                                <option value="{{$accion->key}}">{{ucwords($accion->titulo)}}</option>
                                                            @endforeach
                                                        </select>
                                                    </th>
                                                    <td class="px-6 py-4">
                                                        <input class="form-control" type="date" name="seguimiento_fecha">
                                                    </td>
                                                    <td class="px-6 py-4">
                                                        <input class="form-control" type="time" name="seguimiento_hora">
                                                    </td>
                                                    <td class="px-6 py-4">
                                                        <input class="form-control" type="number" name="seguimiento_rut">
                                                    </td>
                                                </tr>
                                                <tr class="bg-light">
                                                    <th scope="col" class="px-6 py-3">
                                                        Email
                                                    </th>
                                                    <th scope="col" class="px-6 py-3">
                                                        Celular
                                                    </th>
                                                    <th scope="col" class="px-6 py-3">
                                                        Información Adicional
                                                    </th>
                                                    <th scope="col" class="px-6 py-3">
                                                        Información Adicional
                                                    </th>
                                                </tr>
                                                <tr>
                                                    <td class="px-6 py-4">
                                                        <input class="form-control" type="text" name="seguimiento_email">
                                                    </td>
                                                    <td class="px-6 py-4">
                                                        <input class="form-control" type="text" name="seguimiento_celular">
                                                    </td>
                                                    <td class="px-6 py-4">
                                                        <input class="form-control" type="text" name="seguimiento_parametro1">
                                                    </td>
                                                    <td class="px-6 py-4">
                                                        <input class="form-control" type="text" name="seguimiento_parametro2">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th colspan="4" scope="col" class="px-6 py-3 bg-light">
                                                        Observación
                                                    </th>
                                                </tr>
                                                <tr>
                                                    <td colspan="4">
                                                        <textarea class="form-control" type="text" name="seguimiento_texto" rows="4"></textarea>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between mt-4 mb-5">
                                    <a href="{{ route('bitacoras.show', $deuda->id) }}" class="btn btn-secondary">Bitácoras</a>
                                    <button type="submit" class="btn btn-primary">Guardar</button>
                                </div>                                
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>