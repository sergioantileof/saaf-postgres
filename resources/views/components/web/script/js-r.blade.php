<script src="https://code.jquery.com/jquery-3.6.1.min.js" integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script>
<!-- Popper JS -->
<script src="{{ asset('assets/libs/@popperjs/core/umd/popper.min.js') }}"></script>
<!-- Bootstrap JS -->
<script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<!-- Defaultmenu JS -->
<script src="{{ asset('assets/js/defaultmenu.min.js') }}"></script>
<!-- Node Waves JS-->
<!--<script src="{{ asset('assets/libs/node-waves/waves.min.js') }}"></script>-->
<!-- Sticky JS -->
<!--<script src="{{ asset('assets/js/sticky.js') }}"></script>-->
<!-- Simplebar JS -->
<!--<script src="{{ asset('assets/libs/simplebar/simplebar.min.js') }}"></script>-->
<!--<script src="{{ asset('assets/js/simplebar.js') }}"></script>-->
<!-- Color Picker JS -->
<!--<script src="{{ asset('assets/libs/@simonwep/pickr/pickr.es5.min.js') }}"></script>-->
<!-- JSVector Maps JS -->
<!--<script src="{{ asset('assets/libs/jsvectormap/js/jsvectormap.min.js') }}"></script>-->
<!-- JSVector Maps MapsJS -->
<!--<script src="{{ asset('assets/libs/jsvectormap/maps/world-merc.js') }}"></script>-->
<!-- Apex Charts JS -->
<script src="{{ asset('assets/libs/apexcharts/apexcharts.min.js') }}"></script>
<!-- Chartjs Chart JS -->
<!--<script src="{{ asset('assets/libs/chart.js/chart.min.js') }}"></script>-->
<!-- CRM-Dashboard -->
<!--<script src="{{ asset('assets/js/crm-dashboard.js') }}"></script>-->
<!-- Custom-Switcher JS -->
<!--<script src="{{ asset('assets/js/custom-switcher.min.js') }}"></script>-->
<!-- Custom JS -->
<!--<script src="{{ asset('assets/js/custom.js') }}"></script>-->
<!-- Sweetalerts JS -->
<script src="{{ asset('assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>

<!-- Datatables Cdn -->
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.3.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.6/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

<!-- Select2 Cdn -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- Internal Select-2.js -->
<script src="{{ asset('assets/js/select2.js') }}"></script>

<!-- Internal Datatables JS -->
<script src="{{ asset('assets/js/datatables.js') }}"></script>

@if(Route::currentRouteName() == 'dashboard.empleador' || Route::currentRouteName() == 'dashboard.recaudacion'  || Route::currentRouteName() == 'dashboard.conciliacion' || Route::currentRouteName() == 'dashboard.colectivo' )
<!-- Internal Apex Pie Charts JS -->
<script src="{{ asset('assets/js/apexcharts-pie.js') }}"></script>
@endif

@if(Route::currentRouteName() == 'dashboard.colectivo' )
<!-- Internal Apex Pie Charts JS -->
<script src="{{ asset('assets/js/apexcharts-line.js') }}"></script>
@endif

<!-- JS propio -->
<script src="{{ asset('assets/js-app/main.js') }}"></script>