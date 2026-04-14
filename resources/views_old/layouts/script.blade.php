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
.badge-success{
    background-color: #28a745 !important;
}
  </style>
<!-- Other Plugins -->
{{-- <script src="{{ url('/latest_assets/js/select2.min.js') }}"></script> --}}
<script src="{{ url('/latest_assets/js/moment.min.js') }}"></script>
<script src="{{ url('/latest_assets/js/fullcalendar.min.js') }}"></script>
<script src="{{ url('/latest_assets/js/jquery.fullcalendar.js') }}"></script>
<script src="{{ url('/latest_assets/plugins/morris/morris.min.js') }}"></script>
<script src="{{ url('/latest_assets/plugins/raphael/raphael-min.js') }}"></script>


{{-- <script src="{{ url('/latest_assets/js/apexcharts.js') }}"></script>
 <script src="{{ url('/latest_assets/js/chart-data.js') }}"></script>  --}}
 
<script src="{{ url('assets/vendor/jquery-appear/jquery-appear.js')}}"></script>
<script src="{{ url('assets/vendor/jquery-validation/jquery.validate.js')}}"></script>
<script src="{{ url('assets/vendor/magnific-popup/jquery.magnific-popup.js')}}"></script>
<script src="{{ url('assets/vendor/screenfull/screenfull.min.js')}}"></script>
<script src="{{ url('assets/vendor/sweetalert/sweetalert.min.js') }}"></script>
<script src="{{ url('assets/js/sweetalert2@11.js') }}"></script>
<script src="{{ url('assets/js/toastr.js') }}"></script>
<script src="{{ url('assets/js/custom.js')}}"></script>
<script src="{{ url('assets/js/plug.init.js')}}"></script>
<script src="{{ url('/latest_assets/js/app.js') }}"></script>
<script src="{{ url('assets/js/app.fn.js') }}"></script>



{{-- old --}}
{{-- <script src="{{ url('assets/vendor/jquery-browser-mobile/jquery.browser.mobile.js')}}"></script>


 <script src="{{ url('assets/vendor/nanoscroller/nanoscroller.js')}}"></script>
<script src="{{ url('assets/vendor/bootstrap-datepicker/js/bootstrap-datepicker.js')}}"></script>
<script src="{{ url('assets/vendor/jquery-placeholder/jquery-placeholder.js')}}"></script>
<script src="{{ url('assets/vendor/select2/js/select2.js')}}"></script>
<script src="{{ url('assets/vendor/fuelux/js/spinner.js')}}"></script>

<!-- Jquery Datatables JS -->
<script src="{{ url('assets/vendor/datatables/media/js/jquery.dataTables.min.js')}}"></script>
<script src="{{ url('assets/vendor/datatables/media/js/dataTables.bootstrap.min.js')}}"></script>
<script src="{{ url('assets/vendor/datatables/extras/TableTools/Buttons-1.4.2/js/dataTables.buttons.min.js')}}"></script>
<script src="{{ url('assets/vendor/datatables/extras/TableTools/Buttons-1.4.2/js/buttons.bootstrap.min.js')}}"></script>
<script src="{{ url('assets/vendor/datatables/extras/TableTools/Buttons-1.4.2/js/buttons.html5.min.js')}}"></script>
<script src="{{ url('assets/vendor/datatables/extras/TableTools/Buttons-1.4.2/js/buttons.print.min.js')}}"></script>
<script src="{{ url('assets/vendor/datatables/extras/TableTools/Buttons-1.4.2/js/buttons.colVis.min.js')}}"></script>
<script src="{{ url('assets/vendor/datatables/extras/TableTools/JSZip-2.5.0/jszip.min.js')}}"></script>
<script src="{{ url('assets/vendor/datatables/extras/TableTools/pdfmake-0.1.32/pdfmake.min.js')}}"></script>
<script src="{{ url('assets/vendor/datatables/extras/TableTools/pdfmake-0.1.32/vfs_fonts.js')}}"></script>
<script src="{{ url('assets/vendor/datatables/extras/TableTools/RowGroup-1.0.2/js/dataTables.rowGroup.min.js')}}"></script>

<script src="{{ url('assets/vendor/jquery-appear/jquery-appear.js')}}"></script>
<script src="{{ url('assets/vendor/jquery-validation/jquery.validate.js')}}"></script>
<script src="{{ url('assets/vendor/magnific-popup/jquery.magnific-popup.js')}}"></script>
<script src="{{ url('assets/vendor/screenfull/screenfull.min.js')}}"></script>
<script src="{{ url('assets/vendor/sweetalert/sweetalert.min.js')}}"></script>
<script src="{{ url('assets/js/sweetalert2@11.js') }}"></script>
<script src="{{ url('assets/js/toastr.js') }}"></script>
<script src="{{ url('assets/js/custom.js')}}"></script>
<script src="{{ url('assets/js/plug.init.js')}}"></script> --}}
<script src="{{ url('assets/js/app.js') }}"></script>
{{-- <script src="{{ url('assets/js/app.fn.js')}}"></script>  --}}
<script>

	const toaster = (msg,type) => {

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

    @if(session('success'))
        toaster("{{ session('success') }}",'success');
    @endif

    @if(session('error'))
        toaster("{{ session('error') }}",'error');
    @endif
</script>
<script type="text/javascript">
	jQuery.extend(jQuery.validator.messages, {
		required: "this_value_is_required",
		email: "enter_valid_email",
		url: "Please enter a valid URL.",
		date: "Please enter a valid date.",
		dateISO: "Please enter a valid date (ISO).",
		number: "Please enter a valid number.",
		digits: "Please enter only digits.",
		remote: "Please fix this field.",
		creditcard: "Please enter a valid credit card number.",
		equalTo: "Please enter the same value again.",
		accept: "Please enter a value with a valid extension.",
		maxlength: jQuery.validator.format("Please enter no more than {0} characters."),
		minlength: jQuery.validator.format("Please enter at least {0} characters."),
		rangelength: jQuery.validator.format("Please enter a value between {0} and {1} characters long."),
		range: jQuery.validator.format("Please enter a value between {0} and {1}."),
		max: jQuery.validator.format("Please enter a value less than or equal to {0}."),
		min: jQuery.validator.format("Please enter a value greater than or equal to {0}.")
	});
</script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        let hash = window.location.hash;
        if (hash) {
            let targetTab = document.querySelector(`a[href="${hash}"]`);
            if (targetTab) {
                targetTab.click(); // Simulate click to activate tab
            }
        }

        // Update URL when a tab is clicked
        document.querySelectorAll('.nav-tabs a').forEach(tab => {
            tab.addEventListener('click', function () {
                history.pushState(null, null, this.getAttribute('href'));
            });
        });
    });
</script>
