<!-- Favicon -->
<link href="{{ asset('assets/images/brand-logos/favicon.ico') }}" type="image/x-icon" rel="icon">
<!-- Main Theme Js -->
<script src="{{ asset('assets/js/main.js') }}"></script>
<!-- Bootstrap Css -->
<link href="{{ asset('assets/libs/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" id="style">
<!-- Style Css -->
<link href="{{ asset('assets/css/styles.min.css') }}" rel="stylesheet" >
<!-- Icons Css -->
<link href="{{ asset('assets/css/icons.css') }}" rel="stylesheet" >
<link href="{{ asset('assets/libs/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
<link href="https://cdn.ckeditor.com/ckeditor5/43.1.1/ckeditor5.css" rel="stylesheet">
<style>
    .custom-scrollbar-all {
        height: 600px; /* Altura del div */
        overflow-y: auto; /* Scroll vertical */
        cursor: pointer;
    }

    /* Cambiar el color de la barra (solo navegadores Webkit: Chrome, Safari, Edge) */
    .custom-scrollbar-all::-webkit-scrollbar {
        width: 12px; /* Ancho de la barra */
    }

    .custom-scrollbar-all::-webkit-scrollbar-track {
        background: #FFFFFF; /* Color del fondo de la barra */
        border-radius: 10px;
    }

    .custom-scrollbar-all::-webkit-scrollbar-thumb {
        background: #080938; /* Color de la barra (ej: azul Bootstrap) */
        border-radius: 10px;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #080938; /* Color al pasar el mouse */
    }
</style>