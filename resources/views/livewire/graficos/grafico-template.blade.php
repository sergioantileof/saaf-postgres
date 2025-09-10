<div class="col-sm-12 col-md-{{$espacio}} col-xl-{{$espacio}}">

    @if($totalColumnas == 0)

            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title"><h5>No existen atributos configurados</h5></div>
                </div>
                <div class="card-body">
                    <div>&nbsp;</div>
                </div>
            </div>

    @elseif($totalColumnas > 0)

        <div class="card custom-card">
            <div class="card-header">
                <div class="card-title">{{$titulo}}</div>
            </div>
            <div class="card-body">
                <div id="{{$labelId}}"></div>
            </div>
        </div>
        @if(!empty($arrayGrafico))
            @push('js')
                <script>
                $(document).ready(function(){
                    if( "{{$tipografico}}" == 'pie' )
                    {
                        graficoPIE(@json($arrayGrafico), "{{'#'.$labelId}}", {{$alto}}, @json($colores), "{{$titulo}}", "{{$tituloX}}", "{{$tituloY}}", "{{$tipografico}}");
                    }else if( "{{$tipografico}}" == 'line' || "{{$tipografico}}" == 'bar' )
                    {
                        graficoLINEBAR(@json($arrayGrafico), "{{'#'.$labelId}}", {{$alto}}, @json($colores), "{{$titulo}}", "{{$tituloX}}", "{{$tituloY}}", "{{$tipografico}}");
                    }
                });
                </script>
            @endpush
        @endif
    @endif
</div>