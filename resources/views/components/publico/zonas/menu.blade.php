<nav class="main-menu-container nav nav-pills sub-open">
    <div class="landing-logo-container">
        <div class="horizontal-logo">
            <a href="index.html" class="header-logo">
                <img src="{{asset('assets/images/brand-logos/logo-k-leu1-1.png')}}" alt="logo" class="desktop-logo">
            </a>
        </div>
    </div>
    <div class="slide-left" id="slide-left">
        <svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24" viewBox="0 0 24 24"> <path d="M13.293 6.293 7.586 12l5.707 5.707 1.414-1.414L10.414 12l4.293-4.293z"></path></svg>
    </div>
    <ul class="main-menu">
        <!-- Start::slide -->
        <li class="slide">
            <a class="side-menu__item" href="{{route('login')}}">
                <span class="side-menu__label">Inicio</span>
            </a>
        </li>
        <!-- End::slide -->
        <!-- Start::slide -->
        <li class="slide">
            <a href="{{route('productos')}}" class="side-menu__item">
                <span class="side-menu__label">Servicios</span>
            </a>
        </li>
        <!-- End::slide -->
        <!-- Start::slide -->
        <li class="slide">
            <a href="{{route('productos')}}" class="side-menu__item">
                <span class="side-menu__label">Productos</span>
            </a>
        </li>
        <!-- End::slide -->
        <!-- Start::slide -->
        <li class="slide">
            <a href="{{route('productos')}}" class="side-menu__item">
                <span class="side-menu__label">Clientes</span>
            </a>
        </li>
        <!-- End::slide -->
        <!-- Start::slide -->
        <li class="slide">
            <a href="{{route('productos')}}" class="side-menu__item">
                <span class="side-menu__label">Otros</span>
            </a>
        </li>
        <!-- End::slide -->

    </ul>
    <div class="slide-right" id="slide-right"><svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24" viewBox="0 0 24 24"> <path d="M10.707 17.707 16.414 12l-5.707-5.707-1.414 1.414L13.586 12l-4.293 4.293z"></path> </svg></div>
    <div class="d-lg-flex d-none">
        <div class="btn-list d-lg-flex d-none mt-lg-2 mt-xl-0 mt-0">
            <a href="{{route('productos.contratar', 0)}}" class="btn btn-wave btn-primary">
                Contratar
            </a>
            <a href="{{route('login')}}" class="btn btn-wave btn-secondary">
                Ingresar
            </a>
        </div>
    </div>
</nav>