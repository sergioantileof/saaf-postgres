<div>
    <div class="col-xl-12">
        <div class="card custom-card">
            <div class="card-header">
                <div class="card-title">
                    Llamados por Agentes Período: {{$periodoActual}}
                </div>
            </div>
            <div class="card-body">
                <div class="progress progress-lg mb-4">
                    @foreach($porcentajes as $p => $porcentaje)
                    <div class="progress-bar bg-{{$colores[$p]}}" role="progressbar" style="width: {{$porcentaje}}%" aria-valuenow="{{$porcentaje}}" aria-valuemin="0" aria-valuemax="100">{{$porcentaje}}%</div>
                    @endforeach
                </div>
                <ul class="list-group">
                    @php
                    $totalLlamadas = 0;   
                    @endphp
                    @foreach($llamadasOutTotalesAgentes as $l => $llamadaOutTotalAgente)
                        <li class="list-group-item">
                            {{ucwords($llamadaOutTotalAgente->agente)}}
                            <span class="badge float-end bg-{{$colores[$l]}}-transparent">{{number_format($llamadaOutTotalAgente->cantidad, 0, ',', '.')}}</span>
                        </li>
                    @php
                    $totalLlamadas += $llamadaOutTotalAgente->cantidad;   
                    @endphp                    
                    @endforeach
                    <li class="list-group-item">
                        Total Llamadas
                        <span class="badge float-end bg-{{$colores[1]}}-transparent">{{number_format($totalLlamadas, 0, ',', '.')}}</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="col-xl-12">
        <div class="card custom-card">
            <div class="card-header">
                <div class="card-title">
                    Llamados {{$hoy}}
                </div>
            </div>
            <div class="card-body">
                <div class="progress progress-lg mb-4">
                    @foreach($actualPorcentajes as $p => $actualPorcentaje)
                    <div class="progress-bar bg-{{$colores[$p]}}" role="progressbar" style="width: {{$actualPorcentaje}}%" aria-valuenow="{{$actualPorcentaje}}" aria-valuemin="0" aria-valuemax="100">{{$actualPorcentaje}}%</div>
                    @endforeach
                </div>
                <ul class="list-group">
                    @php
                    $totalLlamadasH = 0;   
                    @endphp
                    @foreach($actualLlamadasOutTotalesAgentes as $l => $actualLlamadaOutTotalAgente)
                        <li class="list-group-item">
                            {{ucwords($actualLlamadaOutTotalAgente->agente)}}
                            <span class="badge float-end bg-{{$colores[$l]}}-transparent">{{number_format($actualLlamadaOutTotalAgente->cantidad, 0, ',', '.')}}</span>
                        </li>
                    @php
                    $totalLlamadasH += $actualLlamadaOutTotalAgente->cantidad;   
                    @endphp                    
                    @endforeach
                    <li class="list-group-item">
                        Total Llamadas
                        <span class="badge float-end bg-{{$colores[1]}}-transparent">{{number_format($totalLlamadasH, 0, ',', '.')}}</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="col-xl-12">
        <div class="card custom-card">
            <div class="card-header">
                <div class="card-title">
                    Llamados {{$ayer}}
                </div>
            </div>
            <div class="card-body">
                <div class="progress progress-lg mb-4">
                    @foreach($anteriorPorcentajes as $p => $anteriorPorcentaje)
                    <div class="progress-bar bg-{{$colores[$p]}}" role="progressbar" style="width: {{$anteriorPorcentaje}}%" aria-valuenow="{{$anteriorPorcentaje}}" aria-valuemin="0" aria-valuemax="100">{{$anteriorPorcentaje}}%</div>
                    @endforeach
                </div>
                <ul class="list-group">
                    @php
                    $totalLlamadasA = 0;   
                    @endphp
                    @foreach($anteriorLlamadasOutTotalesAgentes as $l => $anteriorLlamadaOutTotalAgente)
                        <li class="list-group-item">
                            {{ucwords($anteriorLlamadaOutTotalAgente->agente)}}
                            <span class="badge float-end bg-{{$colores[$l]}}-transparent">{{number_format($anteriorLlamadaOutTotalAgente->cantidad, 0, ',', '.')}}</span>
                        </li>
                    @php
                    $totalLlamadasA += $anteriorLlamadaOutTotalAgente->cantidad;   
                    @endphp                    
                    @endforeach
                    <li class="list-group-item">
                        Total Llamadas
                        <span class="badge float-end bg-{{$colores[1]}}-transparent">{{number_format($totalLlamadasA, 0, ',', '.')}}</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>    
</div>