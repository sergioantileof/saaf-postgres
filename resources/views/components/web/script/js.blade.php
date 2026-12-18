<script src="{{ asset('assets/js/jquery-4.0.0.slim.min.js') }}"></script>

<!-- Popper JS -->
<script src="{{ asset('assets/libs/@popperjs/core/umd/popper.min.js') }}"></script>
<!-- Bootstrap JS -->
<script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<!-- Defaultmenu JS -->
<script src="{{ asset('assets/js/defaultmenu.min.js') }}?v={{ @filemtime(public_path('assets/js/defaultmenu.min.js')) }}"></script>
<!-- Apex Charts JS -->
<script src="{{ asset('assets/libs/apexcharts/apexcharts.min.js') }}"></script>
<!-- Sweetalerts JS -->
<script src="{{ asset('assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>

<!-- Datatables Cdn -->
<script src="{{ asset('assets/js/datatables.min.js') }}"></script>
{{-- <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.3.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.6/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script> --}}
<!-- Select2 Cdn -->
<script src="{{ asset('assets/js/select2.min.js') }}"></script>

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
{{-- <script src="https://cdn.ckeditor.com/ckeditor5/18.0.0/classic/ckeditor.js"></script> --}}

<script src="{{ asset('assets/js/main.js') }}"></script>
<script src="{{ asset('assets/js/UTIF.js') }}"></script>
<script src="{{ asset('assets/js/eventos.js') }}"></script>
<script src="{{ asset('assets/js/script.js') }}"></script>
<script src="{{ asset('assets/js/livewire-select2.js') }}?v={{ @filemtime(public_path('assets/js/livewire-select2.js')) }}"></script>
  