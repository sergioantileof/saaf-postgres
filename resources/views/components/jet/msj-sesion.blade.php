<div>
    @if(Session::has('mensaje'))
        @if(Session::has('alerta'))
            <div class="alert alert-{{Session::get('alerta')}} alert-dismissible fade show my-2">
        @else
            <div class="alert alert-success alert-dismissible fade show my-2">
        @endif
                {!! \App\Support\HtmlSeguro::limpiar(Session::get('mensaje')) !!}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"><i class="bi bi-x"></i></button>
            </div>
    @endif
</div>