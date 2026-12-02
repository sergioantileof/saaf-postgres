<div>
    <div wire:ignore.self class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="searchModal" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title">
                        Chatea con Soporte
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    <div class="main-chart-wrapper p-2 gap-2 d-lg-flex">
                        <!-- INICIA ZONA DEL CHAT -->
                        <div class="main-chat-area border">
                            <div class="d-flex align-items-center p-2 border-bottom">
                                @if(!empty($userOnline))
                                    <div class="me-2 lh-1">
                                        <span class="avatar avatar-lg online me-2 avatar-rounded chatstatusperson">
                                            <img class="chatimageperson" src="{{asset('assets/images/user_default.jpg')}}" alt="img">
                                        </span>
                                    </div>
                                    <div class="flex-fill">
                                        <p class="mb-0 fw-semibold fs-14">
                                            <a href="javascript:void(0);" class="chatnameperson responsive-userinfo-open">
                                                {{ucwords($userOnline->name)}} {{ucwords($userOnline->lastname)}}
                                            </a>
                                        </p>
                                        <p class="text-muted mb-0 chatpersonstatus">En línea</p>
                                    </div>
                                    <div class="d-flex">
                                        <button aria-label="button" type="button" class="btn btn-icon btn-outline-light ms-2">
                                            <i class="ti ti-phone"></i>
                                        </button>
                                        <button aria-label="button" type="button" class="btn btn-icon btn-outline-light ms-2">
                                            <i class="ti ti-video"></i>
                                        </button>
                                        <button aria-label="button" type="button" class="btn btn-icon btn-outline-light ms-2 responsive-userinfo-open">
                                            <i class="ti ti-user-circle" id="responsive-chat-close"></i>
                                        </button>
                                        <div class="dropdown ms-2">
                                            <button aria-label="button" class="btn btn-icon btn-outline-light btn-wave waves-light" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="ti ti-dots-vertical"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item" href="#">Profile</a></li>
                                                <li><a class="dropdown-item" href="#">Clear Chat</a></li>
                                                <li><a class="dropdown-item" href="#">Delete User</a></li>
                                                <li><a class="dropdown-item" href="#">Block User</a></li>
                                                <li><a class="dropdown-item" href="#">Report</a></li>
                                            </ul>
                                        </div>
                                        <button aria-label="button" type="button" class="btn btn-icon btn-outline-light ms-2 responsive-chat-close">
                                            <i class="ri-close-line"></i>
                                        </button>
                                    </div>
                                @endif                        
                            </div>
                            <div class="chat-content" id="main-chat-content" style="overflow-y: scroll;">
                                <ul class="list-unstyled">
                                    @if(!empty($userChatsMensajes))
                                        @foreach($userChatsMensajes as $i => $userChatMensaje)
                                            @php
                                                $b = ($i > 0) ? ($i-1) : 0;
                                            @endphp
                                            <li class="chat-day-label">
                                                @if(($userChatMensaje->fecha_creacion != $userChatsMensajes[$b]->fecha_creacion) or ($i == 0))
                                                    <span>
                                                        {{$userChatMensaje->fecha_creacion}}
                                                    </span>
                                                @endif
                                            </li>

                                            @if($userChatMensaje->user->id != $userId)
                                                <li class="chat-item-start">
                                                    <div class="chat-list-inner">
                                                        <div class="chat-user-profile">
                                                            <span class="avatar avatar-md online avatar-rounded chatstatusperson">
                                                                <img class="chatimageperson" src="{{asset('assets/images/user_default.jpg')}}" alt="img">
                                                            </span>
                                                        </div>
                                                        <div class="ms-3">
                                                            <span class="chatting-user-info">
                                                                <span class="chatnameperson">{{ucwords($userChatMensaje->user->name)}} {{ucwords($userChatMensaje->user->lastname)}}</span> 
                                                                <span class="msg-sent-time">{{\Carbon\Carbon::parse($userChatMensaje->created_at)->format('H:i')}}</span>
                                                            </span>
                                                            <div class="main-chat-msg">
                                                                <div>
                                                                    <p class="mb-0">{!! nl2br(e($userChatMensaje->texto)) !!}</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                            @else
                                                <li class="chat-item-end">
                                                    <div class="chat-list-inner">
                                                        <div class="me-3">
                                                            <span class="chatting-user-info">
                                                                <span class="msg-sent-time">
                                                                    @if($userChatMensaje->leido == '0')
                                                                        <span class="chat-read-mark align-middle d-inline-flex"><i class="ri-check-line"></i></span>
                                                                    @elseif($userChatMensaje->leido == '1')
                                                                        <span class="chat-read-mark align-middle d-inline-flex"><i class="ri-check-double-line"></i></span>
                                                                    @endif                                                                    
                                                                    {{\Carbon\Carbon::parse($userChatMensaje->created_at)->format('H:i')}}
                                                                </span> {{ucwords($userChatMensaje->user->name)}} {{ucwords($userChatMensaje->user->lastname)}}
                                                            </span>
                                                            <div class="main-chat-msg">
                                                                <div>
                                                                    <p class="mb-0">{!! nl2br(e($userChatMensaje->texto)) !!}</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="chat-user-profile">
                                                            <span class="avatar avatar-md online avatar-rounded">
                                                                <img src="{{asset('assets/images/user_default.jpg')}}" alt="img">
                                                            </span>
                                                        </div>
                                                    </div>
                                                </li>
                                            @endif
                                        @endforeach
                                    @else
                                        &nbsp;                                    
                                    @endif                            
                                </ul>
                            </div>
                            @if($mensajeError == true)
                                <div class="chat-footer">
                                    <p>Error...</p>
                                </div>
                            @endif
                            <div class="chat-footer">
                                <textarea id="mensajeInvitado" class="form-control @if($mensajeError == true) border border-danger @endif" placeholder="Ingresa el mensaje..." type="text" wire:model="textoMensaje" @disabled($disabled) wire:target="guardarMensaje" wire:loading.class="opacity-50" wire:loading.attr="disabled"></textarea>
                                <!--
                                <button aria-label="anchor" class="btn btn-icon mx-2 btn-success-light" href="javascript:void(0)">
                                    <i class="ri-emotion-line"></i>
                                </button>
                                -->
                                <button aria-label="anchor" class="btn btn-primary mx-2 btn-icon btn-send" wire:click="guardarMensaje" @disabled($disabled) wire:target="guardarMensaje" wire:loading.class="opacity-50" wire:loading.attr="disabled">
                                    <i class="ri-send-plane-2-line"></i>
                                </button>
                            </div>
                        </div>
                        <!-- FIN ZONA DEL CHAT -->
                    </div>

                </div>
            </div>
        </div>
    </div>
@push('js')
<script>
    Livewire.on('alertaMensaje', function(msj){
        Swal.fire({
            position: "bottom-end",
            icon: "error",
            title: "Debes ingresar un mensaje",
            showConfirmButton: false,
            timer: 1500
        });
    });    
    const textareaInv = document.getElementById('mensajeInvitado');
    textareaInv.addEventListener('keydown', function(event)
    {
        if (event.key === 'Tab' || event.keyCode === 9)
        {
            event.preventDefault();

            if(textareaInv.value == '')
            {
                Swal.fire({
                    position: "bottom-end",
                    icon: "error",
                    title: "Debes ingresar un mensaje",
                    showConfirmButton: false,
                    timer: 1500
                });
            }else
            {
                @this.guardarMensaje();
            }
        }
    });       
</script>
@endpush
</div>