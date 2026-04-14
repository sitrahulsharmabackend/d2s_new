<!--SET DYNAMIC VARIABLE IN JAVASCRIPT-->
<script type="text/javascript">
    //name space & settings
    NX = (typeof NX == 'undefined') ? {} : NX;
    NXJS = (typeof NXJS == 'undefined') ? {} : NXJS;
    NXLANG = (typeof NXLANG == 'undefined') ? {} : NXLANG;
    NXINVOICE = (typeof NXINVOICE == 'undefined') ? {} : NXINVOICE;
    NXDOC = (typeof NXDOC == 'undefined') ? {} : NXDOC;
    NX.data = (typeof NX.data == 'undefined') ? {} : NX.data;

    NXINVOICE.DATA = {};
    NXINVOICE.DOM = {};
    NXINVOICE.CALC = {};

    //variables
    NX.site_url = "{{ url('/') }}";
    NX.system_type = "tenant"; //landlord/tenant/frontend
    NX.csrf_token = "{{ csrf_token() }}";


    //javascript console debug modes
    NX.debug_javascript = true;

    //arrays to use generically
    NX.array_1 = [];
    NX.array_2 = [];
    NX.array_3 = [];
    NX.array_4 = [];
</script>

<!-- Moment Js -->
<script src="{{ url('/') . PUBLIC_URL }}js/moment.min.js"></script>
<!-- Waypoints Js -->
<script src="{{ url('/') . PUBLIC_URL }}js/jquery.waypoints.min.js"></script>
<!-- Scroll Up Js -->
<script src="{{ url('/') . PUBLIC_URL }}js/jquery.scrollUp.min.js"></script>
<!-- Full Calender Js -->
<script src="{{ url('/') . PUBLIC_URL }}js/fullcalendar.min.js"></script>
<!-- Chart Js -->
<script src="{{ url('/') . PUBLIC_URL }}js/Chart.min.js?v=1"></script>
<!-- Custom Js -->
<script src="{{ url('/') . PUBLIC_URL }}js/main.js"></script>


<!-- old <script src="{{ url('/') . PUBLIC_URL }}js/jquery.dataTables.min.js?v=1"></script>
<script src="https://cdn.datatables.net/buttons/1.5.6/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.html5.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script> old-->

<script src="{{ url('/') . PUBLIC_URL }}js/jquery.dataTables.min.js?v=1"></script>

<script src="https://cdn.datatables.net/buttons/1.5.6/js/dataTables.buttons.min.js"></script>

<script src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.colVis.min.js"></script>

<script src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.html5.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>

<script type="text/javascript">
    var base_url = $('meta[name="base_url"]').attr('content');
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content')
        }
    });
    var _ajax_table = null;
</script>

<script src="{{ url('/') . PUBLIC_URL }}js/app.js?v={{ time() }}"></script>
<script src="{{ url('/') . PUBLIC_URL }}js/ajax.js?v={{ time() }}"></script>
<script src="{{ url('/') . PUBLIC_URL }}js/update-status.js?v={{ time() }}"></script>
<style>
    .toast-success {
        background-color: #28a745 !important;
        color: #fff !important;
    }

    .toast-error {
        background-color: #dc3545 !important;
        color: #fff !important;
    }

    .toast-title {
        font-weight: bold;
    }

    .toast-message {
        font-size: 14px;
    }

    .badge-success {
        background-color: #28a745 !important;
    }
</style>

<script src="{{ url('assets/vendor/sweetalert/sweetalert.min.js') }}"></script>
<script src="{{ url('assets/js/sweetalert2@11.js') }}"></script>
<script src="{{ url('/') . PUBLIC_URL }}/js/toastr.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.3/additional-methods.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.5.2/dist/js/tom-select.complete.min.js"></script>
<script>
    const toaster = (msg, type) => {

        type = type == 'success' ? 'success' : 'error';

        Command: toastr[type](msg)

        toastr.options = {
            "closeButton": true,
            "debug": false,
            "newestOnTop": false,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "preventDuplicates": false,
            "showDuration": "300",
            "hideDuration": "1000",
            "timeOut": "5000",
            "extendedTimeOut": "1000",
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        }
    }

    @if (session('success'))
        toaster("{{ session('success') }}", 'success');
    @endif

    @if (session('error'))
        toaster("{{ session('error') }}", 'error');
    @endif

</script>
