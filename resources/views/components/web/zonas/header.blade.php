<header class="app-header">

    <!-- Start::main-header-container -->
    <div class="main-header-container container-fluid">

        <!-- Start::header-content-left -->
        <div class="header-content-left">

            <!-- Start::header-element -->
            <div class="header-element">
                <div class="horizontal-logo">
                    <a href="index.html" class="header-logo">
                        <img src="{{ asset('assets/images/brand-logos/desktop-logo.png') }}" alt="logo" class="desktop-logo">
                        <img src="{{ asset('assets/images/brand-logos/toggle-logo.png') }}" alt="logo" class="toggle-logo">
                        <img src="{{ asset('assets/images/brand-logos/desktop-dark.png') }}" alt="logo" class="desktop-dark">
                        <img src="{{ asset('assets/images/brand-logos/toggle-dark.png') }}" alt="logo" class="toggle-dark">
                        <img src="{{ asset('assets/images/brand-logos/desktop-white.png') }}" alt="logo" class="desktop-white">
                        <img src="{{ asset('assets/images/brand-logos/toggle-white.png') }}" alt="logo" class="toggle-white">
                    </a>
                </div>
            </div>
            <!-- End::header-element -->

            <!-- Start::header-element -->
            <div class="header-element">
                <!-- Start::header-link -->
                <a aria-label="Hide Sidebar" class="sidemenu-toggle header-link animated-arrow hor-toggle horizontal-navtoggle" data-bs-toggle="sidebar" href="javascript:void(0);"><span></span></a>
                <!-- End::header-link -->
            </div>
            <!-- End::header-element -->

        </div>
        <!-- End::header-content-left -->

        <!-- Start::header-content-right -->
        <div class="header-content-right">

            <!-- Start::header-element -->
            <!--
            <div class="header-element header-search">
                <a href="javascript:void(0);" class="header-link" data-bs-toggle="modal" data-bs-target="#searchModal">
                    <i class="bx bx-search-alt-2 header-link-icon"></i>
                </a>
            </div>
            -->
            <!-- End::header-element -->

            @php
                $user = Auth::user();
                $userId = $user->id;
                $userAlertas = \App\Models\BitacoraAlerta::where("user_id", "=", $userId)
                                                ->where("fecha", "<=", date("Y-m-d 23:59:59"))
                                                ->where("estado_id", "=", "4")
                                                ->limit(3)
                                                ->get();
                $userAlertasTodas = \App\Models\BitacoraAlerta::where("user_id", "=", $userId)
                                                ->where("fecha", "<=", date("Y-m-d 23:59:59"))
                                                ->where("estado_id", "=", "4")
                                                ->count();
            @endphp

            <!-- Start::header-element -->
            <div class="header-element notifications-dropdown">
                <!-- Start::header-link|dropdown-toggle -->
                <a href="javascript:void(0);" class="header-link dropdown-toggle" data-bs-toggle="dropdown" data-bs-auto-close="outside" id="messageDropdown" aria-expanded="false">
                    <i class="bx bx-bell header-link-icon"></i>
                        <span class="badge bg-secondary rounded-pill header-icon-badge pulse pulse-secondary" id="notification-icon-badge">{{$userAlertasTodas}}</span>
                </a>
                <!-- End::header-link|dropdown-toggle -->
                <!-- Start::main-header-dropdown -->

                <div class="main-header-dropdown dropdown-menu dropdown-menu-end" data-popper-placement="none">
                    <div class="p-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <p class="mb-0 fs-17 fw-semibold">Notificaciones</p>
                            <span class="badge bg-secondary-transparent" id="notifiation-data">{{$userAlertas->count()}} sin leer</span>
                        </div>
                    </div>
                    <div class="dropdown-divider"></div>
                    @if(!empty($userAlertas))
                        <ul class="list-unstyled mb-0" id="header-notification-scroll">
                            @foreach($userAlertas as $userAlerta)
                                <li class="dropdown-item">
                                    <div class="d-flex align-items-start">
                                        <div class="pe-2">
                                            <span class="avatar avatar-md bg-success-transparent avatar-rounded"><i class="ti ti-clock fs-18"></i></span>
                                        </div>
                                        <div class="flex-grow-1 d-flex align-items-center justify-content-between">
                                            <div>
                                                <p class="mb-0 fw-semibold">
                                                    <a href="notifications.html">
                                                        {{ucwords($userAlerta->accion)}}
                                                        <br />
                                                        <span class="text-success">Fecha: {{\Carbon\Carbon::parse($userAlerta->fecha)->format('d-m-Y')}}</span>
                                                        <br />
                                                        <span class="text-success">Hora: {{\Carbon\Carbon::parse($userAlerta->fecha)->format('H:i')}}</span>
                                                    </a>
                                                </p>
                                                <!--<span class="text-muted fw-normal fs-12 header-notification-text">Order Delayed Unfortunately</span>-->
                                            </div>
                                            <!--
                                            <div>
                                                <a href="javascript:void(0);" class="min-w-fit-content text-muted me-1 dropdown-item-close1"><i class="ti ti-x fs-16"></i></a>
                                            </div>
                                            -->
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                        <div class="p-3 empty-header-item1 border-top">
                            <div class="d-grid">
                                <a href="{{route('cobros.gestion.campaña.alertas')}}" class="btn btn-primary">Ver Todo</a>
                            </div>
                        </div>
                    @else
                        <!--<div class="p-5 empty-item1 d-none">-->
                        <div class="p-5 empty-item1">
                            <div class="text-center">
                                <span class="avatar avatar-xl avatar-rounded bg-secondary-transparent">
                                    <i class="ri-notification-off-line fs-2"></i>
                                </span>
                                <h6 class="fw-semibold mt-3">No tiene nuevas notificaciones</h6>
                            </div>
                        </div>
                    @endif
                </div>
                <!-- End::main-header-dropdown -->
            </div>
            <!-- End::header-element -->

            <!-- Start::header-element -->
            <div class="header-element">
                @php
                    $user = \Auth::user();
                @endphp

                <!-- Start::header-link|dropdown-toggle -->
                <a href="#" class="header-link dropdown-toggle" id="mainHeaderProfile" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                    <div class="d-flex align-items-center">
                        <div class="me-sm-2 me-0">
                            @if((!empty($user->profile_photo_path)) && file_exists(public_path($user->profile_photo_path)))
                                <img src="{{asset($user->profile_photo_path)}}" alt="img" width="32" height="32" class="rounded-circle">
                            @else
                                <img src="{{ asset('assets/images/faces/9.jpg') }}" alt="img" width="32" height="32" class="rounded-circle">
                            @endif
                        </div>
                        <div class="d-sm-block d-none">
                            <p class="fw-semibold mb-0 lh-1">{{ ucwords($user->name) }} {{ ucwords($user->lastname) }}</p>
                            <span class="op-7 fw-normal d-block fs-11">{{ $user->email }}</span>
                        </div>
                    </div>
                </a>
                <!-- End::header-link|dropdown-toggle -->
                <ul class="main-header-dropdown dropdown-menu pt-0 overflow-hidden header-profile-dropdown dropdown-menu-end" aria-labelledby="mainHeaderProfile">
                    <li><a class="dropdown-item d-flex" href="{{route('users.perfil')}}"><i class="ti ti-user-circle fs-18 me-2 op-7"></i>Perfil</a></li>
                    <li><a class="dropdown-item d-flex" href="{{route('cobros.gestion.campaña.alertas')}}"><i class="ti ti-inbox fs-18 me-2 op-7"></i>Notificaciones <span class="badge bg-success-transparent ms-auto">{{$userAlertas->count()}}</span></a></li>
                    <!--
                    <li><a class="dropdown-item d-flex border-block-end" href="#"><i class="ti ti-clipboard-check fs-18 me-2 op-7"></i>Task Manager</a></li>
                    <li><a class="dropdown-item d-flex" href="#"><i class="ti ti-adjustments-horizontal fs-18 me-2 op-7"></i>Settings</a></li>
                    <li><a class="dropdown-item d-flex" href="chat.html"><i class="ti ti-headset fs-18 me-2 op-7"></i>Support</a></li>
                    -->
                    <li>
                        <a class="dropdown-item d-flex" href="javascript: void(0)" onclick="document.formSalir2.submit()" class="side-menu__item"><i class="ti ti-logout fs-18 me-2 op-7"></i> Cerrar Sesión</a>
                        <form method="POST" name="formSalir2" action="{{ route('logout') }}">
                            @csrf
                        </form>
                    </li>
                </ul>
            </div>  
            <!-- End::header-element -->

            <!-- Start::header-element -->
            <!--
            <div class="header-element">
                <a href="#" class="header-link switcher-icon" data-bs-toggle="offcanvas" data-bs-target="#switcher-canvas">
                    <i class="bx bx-cog header-link-icon"></i>
                </a>
            </div>
            -->
            <!-- End::header-element -->

        </div>
        <!-- End::header-content-right -->

    </div>
    <!-- End::main-header-container -->

</header>