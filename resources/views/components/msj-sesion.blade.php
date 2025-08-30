<div>
    @if(Session::has('mensaje'))
        <div class="alert alert-success" role="alert">
            <strong>Mensaje:</strong> {{Session::get('mensaje')}}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"><i class="bi bi-x"></i></button>
        </div>
    @endif
</div>