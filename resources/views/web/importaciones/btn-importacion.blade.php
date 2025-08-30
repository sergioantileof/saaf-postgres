<div class="inline-block">
    @if( $row['ruta_parametro'] == 1)
        <a class="btn btn-secondary-light m-1"  href="{{ route($row['ruta_vista'], $row->cobro_id) }}">Importar</a>
    @else
        <a class="btn btn-secondary-light m-1"  href="{{ route($row['ruta_vista']) }}">Importar</a>
    @endif
</div>