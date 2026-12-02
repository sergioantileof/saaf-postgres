<div>
    <div class="container-fluid">
        <div class="main-chart-wrapper p-2 gap-2 d-lg-flex">
            <!-- INICIA ZONA DE USUARIOS Y CHATS -->
            <div class="chat-info border">
                <a aria-label="anchor" href="javascript:void(0)" class="btn btn-secondary btn-icon rounded-circle chat-add-icon">
                    <i class="ri-add-line"></i>
                </a>
                <div class="d-flex align-items-center justify-content-between w-100 p-3 border-bottom">
                    <div>
                        <h5 class="fw-semibold mb-0">Zona de Chats</h5>
                    </div>
                    <div class="dropdown">
                        <button aria-label="button" class="btn btn-icon btn-secondary-light btn-wave waves-light" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="ri-settings-3-line"></i>
                        </button>
                        <ul class="dropdown-menu">
                            <li><button class="dropdown-item" wire:click="actualizar">Actualizar</button></li>
                            <li><button class="dropdown-item" wire:click="iniciarChat">Iniciar Chat</button></li>
                        </ul>
                    </div>
                </div>
                <div class="chat-search p-3 border-bottom">
                    <div class="input-group">
                        <input type="text" class="form-control bg-light border-0" placeholder="Buscar Chat" aria-describedby="button-addon2" wire:model="stringBuscar">
                        <button aria-label="button" class="btn btn-light" type="button" id="button-addon2" wire:click="getUsersChatsBusquedas">
                            <i class="ri-search-line text-muted"></i>
                        </button>
                    </div>
                </div>
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active border-0 chat-users-tab" id="users-tab-pane" role="tabpanel" aria-labelledby="users-tab" tabindex="0">
                        <ul class="list-unstyled mb-0 mt-2 chat-users-tab" id="chat-msg-scroll">

                            <li class="pb-0" wire:loading wire:target="getUsersChatsBusquedas">
                                <p class="text-success fs-11 fw-semibold mb-2 op-7">Ejecutando búsqueda</p>
                            </li>
                            @if(!empty($stringBuscar))
                                <li class="pb-0">
                                    <p class="text-muted fs-11 fw-semibold mb-2 op-7">Resultados de búsqueda</p>
                                </li>
                                @if(!empty($chatsBusquedas))                                
                                    @foreach($chatsBusquedas as $chatBusqueda)
                                        <li class="checkforactive" wire:loading.remove wire:target="getUsersChatsBusquedas">
                                            <a href="javascript:void(0);" wire:click="seleccionarUser({{$chatBusqueda->user->id}})">
                                                <div class="d-flex align-items-top">
                                                    <div class="me-1 lh-1">
                                                        <span class="avatar avatar-md online me-2 avatar-rounded">
                                                            <img  src="{{asset('assets/images/faces/5.jpg')}}" alt="img">
                                                        </span>
                                                    </div>
                                                    <div class="flex-fill">
                                                        <p class="mb-0 fw-semibold">
                                                            {{ucwords($chatBusqueda->user->name)}} {{ucwords($chatBusqueda->user->lastname)}} <span class="float-end text-muted fw-normal fs-11">{{\Carbon\Carbon::parse($chatBusqueda->created_at)->format('H:i')}}</span>
                                                        </p>
                                                        <p class="fs-12 mb-0">
                                                            <span class="chat-msg text-truncate">{{$chatBusqueda->texto}}</span>
                                                            <span class="chat-read-icon float-end align-middle text-danger"><i class="ri-check-double-fill"></i></span>
                                                        </p>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                    @endforeach
                                @endif
                            @endif

                            <li class="pb-0">
                                <p class="text-muted fs-11 fw-semibold mb-2 op-7">Mis Chats Activos</p>
                            </li>
                            @if($getUsersOnlineChatsActivos->count() <= 0)
                                <li class="checkforactive">
                                    <span class="chat-msg fs-12">No existen chats activos</span>
                                </li>
                            @endif                            
                            @foreach($getUsersOnlineChatsActivos as $userOnlineChatActivo)
                                <li class="checkforactive">
                                    <a href="javascript:void(0);" wire:click="seleccionarUser({{$userOnlineChatActivo->id}})">
                                        <div class="d-flex align-items-top">
                                            <div class="me-1 lh-1">
                                                <span class="avatar avatar-md online me-2 avatar-rounded">
                                                    <img  src="{{asset('assets/images/faces/5.jpg')}}" alt="img">
                                                </span>
                                            </div>
                                            <div class="flex-fill">
                                                <p class="mb-0 fw-semibold">
                                                    {{ucwords($userOnlineChatActivo->name)}} {{ucwords($userOnlineChatActivo->lastname)}} <span class="float-end text-muted fw-normal fs-11">{{\Carbon\Carbon::parse($userOnlineChatActivo->chatsMensajes[0]->created_at)->format('H:i')}}</span>
                                                </p>
                                                <p class="fs-12 mb-0">
                                                    <span class="chat-msg text-truncate">{{$userOnlineChatActivo->chatsMensajes[0]->texto}}</span>
                                                    <span class="chat-read-icon float-end align-middle text-danger"><i class="ri-check-double-fill"></i></span>
                                                </p>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                            @endforeach
                            <li class="pb-0">
                                <p class="text-muted fs-11 fw-semibold mb-2 op-7">Otros Chats Activos</p>
                            </li>
                            @if($getUsersChatsActivos->count() <= 0)
                                <li class="checkforactive">
                                    <span class="chat-msg fs-12">No existen chats activos</span>
                                </li>
                            @endif                            
                            @foreach($getUsersChatsActivos as $userChatActivo)
                                <li class="checkforactive">
                                    <a href="javascript:void(0);" wire:click="seleccionarUser({{$userChatActivo->id}})">
                                        <div class="d-flex align-items-top">
                                            <div class="me-1 lh-1">
                                                <span class="avatar avatar-md online me-2 avatar-rounded">
                                                    <img  src="{{asset('assets/images/faces/5.jpg')}}" alt="img">
                                                </span>
                                            </div>
                                            <div class="flex-fill">
                                                <p class="mb-0 fw-semibold">
                                                    {{ucwords($userChatActivo->name)}} {{ucwords($userChatActivo->lastname)}} <span class="float-end text-muted fw-normal fs-11">{{\Carbon\Carbon::parse($userChatActivo->chatsMensajes[0]->created_at)->format('H:i')}}</span>
                                                </p>
                                                <p class="fs-12 mb-0">
                                                    <span class="chat-msg text-truncate">{{$userChatActivo->chatsMensajes[0]->texto}}</span>
                                                    <span class="chat-read-icon float-end align-middle"><i class="ri-check-double-fill"></i></span>
                                                </p>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                            @endforeach

                              <li class="pb-0">
                                <p class="text-muted fs-11 fw-semibold mb-2 op-7">Todos los Chats</p>
                            </li>
                            @if(empty($usersChatsTodos))
                                <li class="checkforactive">
                                    <span class="chat-msg fs-12">No existen chats</span>
                                </li>
                            @else
                                @foreach($usersChatsTodos as $userChatTodo)
                                    <li class="chat-inactive checkforactive" >
                                        <a href="javascript:void(0);" wire:click="seleccionarUser({{$userChatTodo->id}})">
                                            <div class="d-flex align-items-top">
                                                <div class="me-1 lh-1">
                                                    <span class="avatar avatar-md offline me-2 avatar-rounded">
                                                        <img  src="{{asset('assets/images/faces/5.jpg')}}" alt="img">
                                                    </span>
                                                </div>
                                                <div class="flex-fill">
                                                    <p class="mb-0 fw-semibold">
                                                        {{ucwords($userChatTodo->name)}} {{ucwords($userChatTodo->lastname)}} <span class="float-end text-muted fw-normal fs-11">{{\Carbon\Carbon::parse($userChatTodo->chat->created_at)->format('H:i')}}</span>
                                                    </p>
                                                    <p class="fs-12 mb-0">
                                                        <span class="chat-msg text-truncate">{{$userChatTodo->chatsMensajes[0]->texto}}</span>
                                                        <span class="chat-read-icon float-end align-middle"><i class="ri-check-double-fill"></i></span>
                                                    </p>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                @endforeach   
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
            <!-- FIN ZONA DE USUARIOS Y CHATS -->

            <!-- INICIA ZONA DEL CHAT -->
            <div class="main-chat-area border">
                <div class="d-flex align-items-center p-2 border-bottom">
                    @if(!empty($user))
                        <div class="me-2 lh-1">
                            <span class="avatar avatar-lg online me-2 avatar-rounded chatstatusperson">
                                <img class="chatimageperson" src="{{asset('assets/images/user_default.jpg')}}" alt="img">
                            </span>
                        </div>
                        <div class="flex-fill">
                            <p class="mb-0 fw-semibold fs-14">
                                <a href="javascript:void(0);" class="chatnameperson responsive-userinfo-open">
                                    {{ucwords($user->name)}} {{ucwords($user->lastname)}}
                                </a>
                            </p>
                            <p class="text-muted mb-0 chatpersonstatus">En línea</p>
                        </div>
                        <div class="d-flex">
                            <button aria-label="button" type="button" class="btn btn-icon btn-outline-light ms-2" title="Cerrar Chats" onclick="cerrarChatConfirm()">
                                <i class="ri-chat-delete-line"></i>
                            </button>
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
                        @if(!empty($user))
                            @foreach ($userChatsMensajes as $i => $userChatMensaje)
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
                                @if($userChatMensaje->user_creador_id != $userChatMensaje->user_asigna_id)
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
                                                        {{\Carbon\Carbon::parse($userChatMensaje->created_at)->format('H:i')}}</span> 
                                                        {{ucwords($userChatMensaje->user->name)}} {{ucwords($userChatMensaje->user->lastname)}}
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
                <div class="chat-footer">
                    <textarea id="mensaje" class="form-control @if($mensajeError == true) border border-danger @endif" placeholder="Ingresa el mensaje..." type="text" wire:model="textoMensaje" @disabled($disabled) wire:target="guardarMensaje" wire:loading.class="opacity-50" wire:loading.attr="disabled"></textarea>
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
@push('js')
<script>
    function cerrarChatConfirm()
    {
        Swal.fire({
            icon:"warning",
            title:"Deseas cerrar el chat?",
            //position: "bottom-end",
            showCancelButton: true,
            confirmButtonText: 'Confirmar',
            cancelButtonText: 'Cancelar',
            buttonsStyling: false,
            customClass: {
                confirmButton: "btn btn-success-light",
                cancelButton: "btn btn-primary-light"
            },
        }).then((result) => {
            if(result.isConfirmed)
            {
                @this.cerrarChat();
            }
        });
    }
    const textarea = document.getElementById('mensaje');
    textarea.addEventListener('keydown', function(event)
    {
        if (event.key === 'Tab' || event.keyCode === 9)
        {
            event.preventDefault();

            if(textarea.value == '')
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