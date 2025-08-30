<div class="inline-block">
    @can('nominas.archivos.descargar')
    <a class="btn btn-secondary-light m-1" href="javascript:void(0)" onclick="confirmacion('{{$value}}', 'descarga', 'Desear descargar el archivo?')">Descarga</a>
    @endcan
    @can('nominas.archivos.reenviar')
    <a class="btn btn-primary-light m-1" href="javascript:void(0)" onclick="confirmacion('{{$value}}', 'reenviar', 'Desear reenviar la nómina?')">Reenviar</a>
    @endcan
</div>
