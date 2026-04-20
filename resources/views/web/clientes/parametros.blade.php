<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Clientes</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Clientes</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Parámetros</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <!-- Page Header Close -->
    </x-slot>

    <!-- Start::row-1 -->
    <div class="row mb-5">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header d-sm-flex d-block">
                    <ul class="nav nav-tabs nav-tabs-header mb-0 d-sm-flex d-block" role="tablist">
                        <li class="nav-item m-1">
                            <a class="nav-link active" data-bs-toggle="tab" role="tab" aria-current="page" href="#personal-info" aria-selected="true">Parámetros del Cliente</a>
                        </li>
                    </ul>
                </div>
                <form method="POST" action="{{ route('clientes.store.parametros') }}">
                @csrf
                <input type="hidden" name="url" value="{{URL::previous()}}" />
                <input type="hidden" name="clienteId" value="{{ $cliente->id }}" />
                <input type="hidden" name="clienteRut" value="{{ $cliente->rut }}" />
                    <div class="card-body">
                        <div class="tab-content">
                            <div class="tab-pane show active" id="personal-info"
                                role="tabpanel">
                                <div class="p-sm-3 p-0">
                                    <h6 class="fw-semibold m-3">
                                        Información Personal:
                                    </h6>
                                    <div class="row gy-4 mb-4">
                                        <div class="col-sm-12 col-md-6 col-xl-3">
                                            <label for="nombres" class="form-label">Nombres</label>
                                            <input type="text" class="form-control" id="nombres" name="nombres" placeholder="Nombres" value="{{ucwords($cliente->nombres)}}" disabled>
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-xl-3">
                                            <label for="apellidos" class="form-label">Apellidos</label>
                                            <input type="text" class="form-control" id="apellidos" name="apellidos" placeholder="Apellidos" value="{{ucwords($cliente->apellidos)}}" disabled>
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-xl-3">
                                            <label for="rut" class="form-label">Rut</label>
                                            <input type="text" class="form-control" id="rut" name="rut" placeholder="Rut" value="{{ $cliente->rut }}" disabled>
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-xl-3">
                                            <label for="dv" class="form-label">Dv</label>
                                            <input type="text" class="form-control" id="dv" name="dv" placeholder="Dv" value="{{ $cliente->dv }}" disabled>
                                        </div>
                                    </div>
                                    <h6 class="fw-semibold m-3">
                                        Configuraciones:
                                    </h6>
                                    <div class="row gy-4 mb-4">

                                        <div class="table-responsive">
                                            <table class="table text-nowrap table-bordered" style="width:100%">
                                                <thead>
                                                    <tr>
                                                        <th>&nbsp;</th>
                                                        <th>Código</th>
                                                        <th>Generación de Planilla ( Formato / Columna Inicio / Fila Inicio )</th>
                                                        <th>Día Aviso</th>
                                                        <th>Método Envío</th>
                                                        <th>Comprobante PDF</th>
                                                        <th>Nómina Asegurados</th>
                                                        <th>Comprobante Pago</th>
                                                        <th>Estado</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php
                                                    $i = 0;
                                                    @endphp
                                                    @foreach($clienteParametros as $clienteParametro)
                                                        <tr scope="row">
                                                            <td>
                                                                <input class="form-checkbox" type="checkbox" name="incluidos[]" id="incluidos{{$i}}" value="{{$i}}">
                                                            </td>                                                            
                                                            <td>
                                                                <input class="form-control" type="hidden" name="ids[]" id="ids{{$i}}" value="{{$clienteParametro->id}}">
                                                                <input class="form-control" type="hidden" name="cobro_ids[]" id="cobro_ids{{$i}}" value="{{$clienteParametro->cobro_id}}">
                                                                <input class="form-control" type="text" name="codigos[]" id="codigos{{$i}}" value="{{$clienteParametro->codigo}}">
                                                            </td>
                                                            <td>
                                                                <div class="input-group">
                                                                    <select class="form-select w-25" name="formatos_planillas[]" id="formatos_planillas{{$i}}">
                                                                        <option value="excel" @selected($clienteParametro->formato_planilla === 'excel')>Excel</option>
                                                                        <option value="txt-ancho-fijo" @selected($clienteParametro->formato_planilla === 'txt-ancho-fijo')>Txt Ancho Fijo</option>
                                                                    </select>
                                                                    <input class="form-control w-25" type="text" name="columnas_inicios[]" id="columnas_inicios{{$i}}" value="{{$clienteParametro->columna_inicio}}">
                                                                    <input class="form-control w-25" type="number" name="filas_inicios[]" id="filas_inicios{{$i}}" value="{{$clienteParametro->fila_inicio}}">
                                                                </div>
                                                            </td>
                                                            <td><input class="form-control" type="number" name="dia_avisos[]" id="dia_avisos{{$i}}" value="{{$clienteParametro->dia_aviso}}"></td>
                                                            <td>
                                                                <select class="form-select" name="metodo_envios[]" id="metodo_envios{{$i}}">
                                                                    <option value="email" @selected($clienteParametro->metodo_envio == 'email')>Email</option>
                                                                    <option value="sms" @selected($clienteParametro->metodo_envio == 'sms')>SMS</option>
                                                                    <option value="descarga" @selected($clienteParametro->metodo_envio == 'descarga')>Descarga Directa</option>
                                                                    <option value="web empresa" @selected($clienteParametro->metodo_envio == 'web empresa')>Web Empresa</option>
                                                                    <option value="rpa" @selected($clienteParametro->metodo_envio == 'rpa')>RPA</option>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <div class="form-check form-check-md">
                                                                    <input class="form-check-input" type="radio" name="generar_comprobantes[{{$i}}]" id="generar_comprobantes{{$i}}" @checked($clienteParametro->generar_comprobante == '0') value="0">
                                                                    <label class="form-check-label" for="generar_comprobantes">No</label>
                                                                </div>
                                                                <div class="form-check form-check-md">
                                                                    <input class="form-check-input" type="radio" name="generar_comprobantes[{{$i}}]" id="generar_comprobantes{{$i}}" @checked($clienteParametro->generar_comprobante == '1') value="1">
                                                                    <label class="form-check-label" for="generar_comprobantes">Si</label>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-check form-check-md">
                                                                    <input class="form-check-input" type="radio" name="generar_nomina_asegurados[{{$i}}]" id="generar_nomina_asegurados{{$i}}" @checked($clienteParametro->generar_nomina_asegurado == '0') value="0">
                                                                    <label class="form-check-label" for="generar_nomina_asegurados">No</label>
                                                                </div>
                                                                <div class="form-check form-check-md">
                                                                    <input class="form-check-input" type="radio" name="generar_nomina_asegurados[{{$i}}]" id="generar_nomina_asegurados{{$i}}"  @checked($clienteParametro->generar_nomina_asegurado == '1') value="1">
                                                                    <label class="form-check-label" for="generar_nomina_asegurados">Si</label>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-check form-check-md">
                                                                    <input class="form-check-input" type="radio" name="generar_comprobante_pagos[{{$i}}]" id="generar_comprobante_pagos{{$i}}" @checked($clienteParametro->generar_comprobante_pago == '0') value="0">
                                                                    <label class="form-check-label" for="generar_comprobante_pagos">No</label>
                                                                </div>
                                                                <div class="form-check form-check-md">
                                                                    <input class="form-check-input" type="radio" name="generar_comprobante_pagos[{{$i}}]" id="generar_comprobante_pagos{{$i}}" @checked($clienteParametro->generar_comprobante_pago == '1') value="1">
                                                                    <label class="form-check-label" for="generar_comprobante_pagos">Si</label>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <select class="form-select" name="estado_ids[]" id="estado_ids{{$i}}">
                                                                    @foreach ($estados as $estado)
                                                                        <option value="{{ $estado->id }}" @selected($estado->id == $clienteParametro->estado_id)>{{ ucwords($estado->titulo) }}</option>    
                                                                    @endforeach
                                                                </select>
                                                            </td>
                                                        </tr>
                                                    @php
                                                    $i++;
                                                    @endphp
                                                    @endforeach

                                                    @foreach($polizas as $poliza)
                                                        <tr scope="row">
                                                            <td>
                                                                <input class="form-checkbox" type="checkbox" name="incluidos[]" id="incluidos{{$i}}" value="{{$i}}">
                                                            </td>
                                                            <td>
                                                                <input class="form-control" type="hidden" name="ids[]" id="ids{{$i}}" value="0">
                                                                <input class="form-control" type="hidden" name="cobro_ids[]" id="cobro_ids{{$i}}" value="{{$poliza->cobro_id}}">
                                                                <input class="form-control" type="text" name="codigos[]" id="codigos{{$i}}" value="{{$poliza->poliza}}">
                                                            </td>
                                                            <td>
                                                                <div class="input-group">
                                                                    <select class="form-select w-25" name="formatos_planillas[]" id="formatos_planillas{{$i}}">
                                                                        <option value="excel" selected>Excel</option>
                                                                        <option value="txt-ancho-fijo">Txt Ancho Fijo</option>
                                                                    </select>
                                                                    <input class="form-control w-25" type="text" name="columnas_inicios[]" id="columnas_inicios{{$i}}" value="A">
                                                                    <input class="form-control w-25" type="number" name="filas_inicios[]" id="filas_inicios{{$i}}" value="1">
                                                                </div>
                                                            </td>
                                                            <td><input class="form-control" type="number" name="dia_avisos[]" id="dia_avisos{{$i}}"></td>
                                                            <td>
                                                                <select class="form-select" name="metodo_envios[]" id="metodo_envios{{$i}}">
                                                                    <option value="email" selected>Email</option>
                                                                    <option value="sms">SMS</option>
                                                                    <option value="descarga">Descarga Directa</option>
                                                                    <option value="web empresa">Web Empresa</option>
                                                                    <option value="rpa">RPA</option>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <div class="form-check form-check-md">
                                                                    <input class="form-check-input" type="radio" name="generar_comprobantes[{{$i}}]" id="generar_comprobantes{{$i}}" checked value="0">
                                                                    <label class="form-check-label" for="generar_comprobantes">No</label>
                                                                </div>
                                                                <div class="form-check form-check-md">
                                                                    <input class="form-check-input" type="radio" name="generar_comprobantes[{{$i}}]" id="generar_comprobantes{{$i}}" value="1">
                                                                    <label class="form-check-label" for="generar_comprobantes">Si</label>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-check form-check-md">
                                                                    <input class="form-check-input" type="radio" name="generar_nomina_asegurados[{{$i}}]" id="generar_nomina_asegurados{{$i}}" value="0">
                                                                    <label class="form-check-label" for="generar_nomina_asegurados">No</label>
                                                                </div>
                                                                <div class="form-check form-check-md">
                                                                    <input class="form-check-input" type="radio" name="generar_nomina_asegurados[{{$i}}]" id="generar_nomina_asegurados{{$i}}" checked value="1">
                                                                    <label class="form-check-label" for="generar_nomina_asegurados">Si</label>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-check form-check-md">
                                                                    <input class="form-check-input" type="radio" name="generar_comprobante_pagos[{{$i}}]" id="generar_comprobante_pagos{{$i}}" checked value="0">
                                                                    <label class="form-check-label" for="generar_comprobante_pagos">No</label>
                                                                </div>
                                                                <div class="form-check form-check-md">
                                                                    <input class="form-check-input" type="radio" name="generar_comprobante_pagos[{{$i}}]" id="generar_comprobante_pagos{{$i}}" value="1">
                                                                    <label class="form-check-label" for="generar_comprobante_pagos">Si</label>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <select class="form-select" name="estado_ids[]" id="estado_ids{{$i}}">
                                                                    @foreach ($estados as $estado)
                                                                        <option value="{{ $estado->id }}" @php if($estado->id == $cliente->estado_id){ @endphp selected @php } @endphp>{{ ucwords($estado->titulo) }}</option>    
                                                                    @endforeach
                                                                </select>
                                                            </td>
                                                        </tr>
                                                    @php
                                                    $i++;
                                                    @endphp
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer m-3">
                        <div class="float-end">
                            <a href="{{ route('clientes', $cliente->empresa_id) }}" class="btn btn-light m-3">Listado</a>
                            <a href="{{ route('clientes.edit', $cliente->id) }}"  class="btn btn-secondary m-3">Editar</a>
                            <button type="submit" class="btn btn-primary m-3">Actualizar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!--End::row-1 -->    
</x-app-layout>