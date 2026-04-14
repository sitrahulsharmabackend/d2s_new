<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="keywords" content="">
    <meta name="description" content="School Management">
    <meta name="author" content="School Management">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="base_url" content="{{ url('/') }}">

    <title>Login || {{ config('app.name', 'School Management') }}</title>
    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ url('uploads/app_image/favicon-logo.png') }}">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Signika:300,400,600,700" rel="stylesheet" />

    <!-- Stylesheets -->
    <link rel="stylesheet" href="{{ url('assets/vendor/bootstrap/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ url('assets/vendor/font-awesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ url('assets/login_page/css/style.css') }}">
    <link rel="stylesheet" href="{{ url('assets/css/toastr.min.css') }}">

    <!-- Scripts -->
    <script src="{{ url('assets/vendor/jquery/jquery.js') }}"></script>
    <script type="text/javascript">
        var base_url = $('meta[name="base_url"]').attr('content');
        $.ajaxSetup({
            headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content') }
        });

    </script>
</head>
<body oncontextmenu="return false;">
    <div class="auth-main">
        <div class="container">
            <div class="slideIn">
                <!-- Left Side - School Information -->
                <div class="col-lg-4 col-lg-offset-1 col-md-4 col-md-offset-1 col-sm-12 col-xs-12 no-padding fitxt-center">
                    <div class="image-area">
                        <div class="content">
                            <div class="image-header">
                                <h2>Welcome To</h2>
                            </div>
                            <div class="center img-hol-p">
                                <img src="{{ url('uploads/app_image/logo.png') }}" height="60" alt="School">
                            </div>
                            <div class="address">
                                <p></p>
                            </div>
                            <div class="f-social-links center">
                                <a href="#" target="_blank"><span class="fab fa-facebook-f"></span></a>
                                <a href="#" target="_blank"><span class="fab fa-twitter"></span></a>
                                <a href="#" target="_blank"><span class="fab fa-linkedin-in"></span></a>
                                <a href="#" target="_blank"><span class="fab fa-youtube"></span></a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Side - Login Section -->
                <div class="col-lg-6 col-lg-offset-right-1 col-md-6 col-md-offset-right-1 col-sm-12 col-xs-12 no-padding">
                    <div class="sign-area">
                        <div class="sign-hader">
                            <img src="{{ url('uploads/app_image/logo.png') }}" height="54" alt="School Logo">
                            <h2>School Management</h2>
                        </div>
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript Files -->
    <!-- <script src="{{ url('assets/js/sweetalert2@11.js') }}"></script> -->
    <script src="{{ url('assets/js/toastr.js') }}"></script>
    {{-- <script src="{{ url('assets/vendor/bootstrap/js/bootstrap.js') }}"></script> --}}
    <script src="{{ url('assets/bootstrap/js/bootstrap.js') }}"></script>
    <script src="{{ url('assets/vendor/jquery-placeholder/jquery-placeholder.js') }}"></script>
    <script src="{{ url('assets/login_page/js/jquery.backstretch.min.js') }}"></script>
    <script src="{{ url('assets/login_page/js/custom.js') }}"></script>
    <script>
        @if(session('success'))
            toaster("{{ session('success') }}",'success');
        @endif

        @if(session('error'))
            toaster("{{ session('error') }}",'error');
        @endif
    </script>
</body>
</html>
