<div>
    <a href="javascript:void(0);" type="button" class="header-link dropdown-toggle" data-bs-toggle="modal" data-bs-target="#searchModal">
        <i class="bx bx-chat header-link-icon"></i>
        @if($cantidadMensajes > 0)
            <span class="badge bg-danger rounded-pill header-icon-badge pulse pulse-danger" id="notification-icon-badge1">{{$cantidadMensajes}}</span>
        @endif
    </a>
</div>