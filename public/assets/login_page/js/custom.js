(function($) {
	'use strict';



	$(document).ready(function () {
		$.backstretch([
			base_url + "/uploads/login_image/slider_1.jpg",
			base_url + "/uploads/login_image/slider_2.jpg",
			base_url + "/uploads/login_image/slider_3.jpg",
		],{duration: 3000, fade: 750});


		// $('#loginForm').on('submit', function(e) {
        //         e.preventDefault();

        //         // Reset errors
        //         $('.error').text('');
                
        //         // Get form data
        //         var formData = {
        //             email: $('#email').val(),
        //             password: $('#password').val(),
        //             remember: $('#remember').is(':checked') ? 1 : 0,
        //             // _token: $('meta[name="csrf-token"]').attr('content')
        //         };
        //         console.log(formData);
        //         // Show loading state
        //         $('#btn_submit').attr('disabled', true);
        //         $('.btn-text').text('Logging in...');
        //         $('.spinner-border').removeClass('d-none');

        //         // AJAX Request
        //         $.ajax({
        //             url: $(this).attr('action'),
        //             type: "POST",
        //             data: formData,
        //             success: function(response) {
        //             	toastr('Successfully Login.');
        //             	setTimeout((function(){
        //                 	window.location.href = response.redirect; // Redirect after success
        //             	}),1500)
        //             },
        //             error: function(xhr) {
        //                 // Handle validation errors
        //                 if (xhr.status === 422) {
        //                     var errors = xhr.responseJSON.errors;
        //                     if (errors.email) $('#emailError').text(errors.email[0]);
        //                     if (errors.password) $('#passwordError').text(errors.password[0]);
        //                 } else {
        //                     toastr("Login failed. Please try again.");
        //                 }
        //             },
        //             complete: function() {
        //                 // Reset button state
        //                 $('#btn_submit').attr('disabled', false);
        //                 $('.btn-text').text('Log in');
        //                 $('.spinner-border').addClass('d-none');
        //             }
        //         });
        //     });

	});
	
})(jQuery);

    //swal toaster
// const Toast = Swal.mixin({
//           toast: true,
//           position: "top-right",
//           animation: false,
//           iconColor: "white",
//           customClass: {
//             popup: "colored-toast",
//           },
//           showConfirmButton: false,
//           timer: 1500,
//           timerProgressBar: true,
//           didOpen: (toast) => {
//             toast.addEventListener("mouseenter", Swal.stopTimer);
//             toast.addEventListener("mouseleave", Swal.resumeTimer);
//           },
//     });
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