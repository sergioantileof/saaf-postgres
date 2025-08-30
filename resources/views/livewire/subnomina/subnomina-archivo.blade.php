<div>
    <!-- Start:: row-4 -->
    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">
                            <a href="{{ route('cobros', [$empresa_id]) }}" class="btn  btn-primary">Cobros</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="file-export" class="table table-bordered text-nowrap" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Período</th>
                                    <th>Archivo</th>
                                    <th>Cantidad</th>
                                    <th>Total</th>
                                    <th>Asegurados</th>
                                    <th>Pólizas</th>
                                    <th>Empresas</th>
                                    <th>Comparaciones</th>
                                    <th>Procesar Archivos</th>
                                    <th>Procesar Emails</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach( $subnominas as $subnomina )
                                <tr>
                                    <td>{{ $subnomina->periodo }}</td>
                                    <td>{{ $subnomina->archivo }}</td>
                                    <td>{{ number_format($subnomina->cantidad, 0, ',', '.') }}</td>
                                    <td>{{ number_format($subnomina->total, 0, ',', '.') }}</td>
                                    <td>{{ number_format($subnomina->asegurados, 0, ',', '.') }}</td>
                                    <td>{{ number_format($subnomina->polizas, 0, ',', '.') }}</td>
                                    <td>{{ number_format($subnomina->empresas, 0, ',', '.') }}</td>
                                    <td><a href="{{ route('subnominas.comparacion', [$subnomina->id]) }}" class="btn btn-secondary">Detalle</a></td>
                                    <td>
                                        @php
                                        $periodoActual = date("Y-m-01", time());
                                        @endphp
                                        @if( $periodoActual === $subnomina->periodo)
                                            <form method="POST" id="formularioGenerarArchivos_{{$subnomina->id}}" action="{{ route('deudas.archivo.generar') }}">
                                                @csrf
                                                <input type="hidden" name="subnomina_id" value="{{ $subnomina->id }}" />
                                                <input type="hidden" name="cobro_id" value="{{ $subnomina->cobro_id }}" />
                                                <input type="hidden" name="periodo" value="{{ $subnomina->periodo }}" />
                                                <button type="submit" id="{{$subnomina->id}}"  class="btn btn-secondary generarArchivos">Generar Archivos</button>
                                            </form>
                                        @endif
                                    </td>
                                    <td>
                                        @if( $periodoActual === $subnomina->periodo)
                                            <form method="POST" id="formularioEnviarEmails_{{$subnomina->id}}" action="{{ route('deudas.email.procesar') }}">
                                                @csrf
                                                <input type="hidden" name="subnomina_id" value="{{ $subnomina->id }}" />
                                                <input type="hidden" name="cobro_id" value="{{ $subnomina->cobro_id }}" />
                                                <input type="hidden" name="periodo" value="{{ $subnomina->periodo }}" />
                                                <button type="submit" id="{{$subnomina->id}}" class="btn btn-secondary enviarEmails">Enviar Emails</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End:: row-4 -->
</div>
