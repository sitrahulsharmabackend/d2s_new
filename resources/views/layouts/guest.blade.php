<!doctype html>
<html class="no-js" lang="">


<!-- Mirrored from www.radiustheme.com/demo/html/psdboss/akkhor/akkhor/login.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 25 Oct 2025 09:15:38 GMT -->
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
     <meta name="keywords" content="">
    <meta name="description" content="School Management">
    <meta name="author" content="School Management">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="base_url" content="{{ url('/') }}">

    <title>Login || {{ config('app.name', 'School Management') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ url('/') . PUBLIC_URL }}img/favicon-logo.png">
    <!-- Normalize CSS -->
    <link rel="stylesheet" href="{{ url('/') . PUBLIC_URL }}css/normalize.css">
    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ url('/') . PUBLIC_URL }}css/main.css">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ url('/') . PUBLIC_URL }}css/bootstrap.min.css">
    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="{{ url('/') . PUBLIC_URL }}css/all.min.css">
    <!-- Flaticon CSS -->
    <link rel="stylesheet" href="{{ url('/') . PUBLIC_URL }}fonts/flaticon.css">
    <!-- Animate CSS -->
    <link rel="stylesheet" href="{{ url('/') . PUBLIC_URL }}css/animate.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ url('/') . PUBLIC_URL }}style.css">
    <!-- Modernize js -->
    <script src="{{ url('/') . PUBLIC_URL }}js/modernizr-3.6.0.min.js"></script>
    <script src="{{ url('/') . PUBLIC_URL }}js/jquery-3.3.1.min.js"></script>

    <script type="text/javascript">
        var base_url = $('meta[name="base_url"]').attr('content');
        $.ajaxSetup({
            headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content') }
        });

    </script>
</head>

<body oncontextmenu="return false;">
    <div id="preloader"></div>
    {{ $slot }}

    <!-- Login Page End Here -->
    <!-- jquery-->
    <!-- Plugins js -->
    <script src="{{ url('/') . PUBLIC_URL }}js/plugins.js"></script>
    <!-- Popper js -->
    <script src="{{ url('/') . PUBLIC_URL }}js/popper.min.js"></script>
    <!-- Bootstrap js -->
    <script src="{{ url('/') . PUBLIC_URL }}js/bootstrap.min.js"></script>
    <!-- Scroll Up Js -->
    <script src="{{ url('/') . PUBLIC_URL }}js/jquery.scrollUp.min.js"></script>
    <!-- Custom Js -->
    <script src="{{ url('/') . PUBLIC_URL }}js/main.js"></script>

</body>


<!-- Mirrored from www.radiustheme.com/demo/html/psdboss/akkhor/akkhor/login.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 25 Oct 2025 09:15:38 GMT -->
</html>
