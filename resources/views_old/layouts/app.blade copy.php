@props(['title' => config('app.name', 'Laravel'), 'headerelements' => []])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="fixed sidebar-left-sm sidebar-light {{-- $theme_config['dark_skin'] == 'true' ? 'dark' : 'sidebar-light'--}}">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="base_url" content="{{ url('/') }}">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="keywords" content="">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="description" content="">
        <meta name="author" content="">
        <title>{{ $title }} || {{ config('app.name', 'Laravel') }}</title>
        <link rel="shortcut icon" href="{{url('uploads/app_image/favicon-logo.png')}}">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">

        <!-- Web Fonts  -->
        <link href="https://fonts.googleapis.com/css?family=Signika:300,400,600,700" rel="stylesheet">
        {{-- <link rel="stylesheet" href="{{url('assets/bootstrap/css/bootstrap.css')}}"> --}}
        <link rel="stylesheet" href="{{url('assets/vendor/bootstrap/css/bootstrap.css')}}">
        <link rel="stylesheet" href="{{url('assets/vendor/font-awesome/css/all.min.css')}}">

        <!-- Jquery Datatables CSS -->
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
        <!-- <link rel="stylesheet" href="{{url('assets/vendor/datatables/media/css/dataTables.bootstrap.min.css')}}"> -->

        <link rel="stylesheet" href="{{url('assets/vendor/select2/css/select2.css')}}">
        <link rel="stylesheet" href="{{url('assets/vendor/select2-bootstrap-theme/select2-bootstrap.min.css')}}">
        <link rel="stylesheet" href="{{url('assets/vendor/bootstrap-datepicker/css/bootstrap-datepicker3.min.css')}}">
        <link rel="stylesheet" href="{{url('assets/vendor/simple-line-icons/css/simple-line-icons.css')}}">
        <link rel="stylesheet" href="{{url('assets/vendor/magnific-popup/magnific-popup.css')}}">
        <link rel="stylesheet" href="{{url('assets/css/custom-style.css')}}">
        <link rel="stylesheet" href="{{url('assets/css/skins/default.css')}}">
        <link rel="stylesheet" href="{{url('assets/vendor/sweetalert/sweetalert-custom.css')}}">
        <!-- <link rel="stylesheet" href="{{url('assets/css/skins/square-borders.css')}}"> -->
        <link rel="stylesheet" href="{{ url('assets/css/toastr.min.css') }}">
        <!-- jquery -->
        <script src="{{ url('assets/vendor/jquery/jquery.min.js');}}"></script>
        <script src="{{ url('assets/vendor/jquery-ui/jquery-ui.min.js')}}"></script>
        <script src="{{ url('assets/vendor/modernizr/modernizr.js')}}"></script>
        @if(isset($headerelements))
            @foreach ($headerelements as $type => $element)
                @if ($type == 'css' && count($element))
                    @foreach ($element as $css)
                        <link rel="stylesheet" href="{{ url('assets/' . $css) }}">
                    @endforeach
                @elseif ($type == 'js' && count($element))
                    @foreach ($element as $js)
                        <script type="text/javascript" src="{{ url('assets/' . $js) }}"></script>
                    @endforeach
                @endif
            @endforeach
        @endif


        <link rel="stylesheet" href="{{url('assets/css/d2school.css');}}">

        <script type="text/javascript">
            var base_url = $('meta[name="base_url"]').attr('content');
            $.ajaxSetup({
                headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content') }
            });

        </script>
    </head>
    <!------oncontextmenu="return false;"------>
    @if (isset($global_config) && $global_config['preloader_backend'] == 1)
    <body class="loading-overlay-showing" data-loading-overlay >
        <div class="loading-overlay dark">
            <div class="ring-loader">
                Loading <span></span>
            </div>
        </div>

    @else
        <body>
    @endif
        <section class="body">
            <!-- Page Heading -->
            @include('layouts.navigation')
            <!-- Page Content -->
           <div class="inner-wrapper">

                @if (1==2)
                    @include('layouts.userrole.sidebar')
                @else
                    @include('layouts.sidebar')
                @endif

                <section role="main" class="content-body">
                <header class="page-header">
                    <a class="page-title-icon" href="{{route('dashboard')}}"><i class="fas fa-home"></i></a>
                    <h2><?php echo $title;?></h2>
                </header>

                {{ $slot }}
                </section>
            </div>
        </section>
        @include('layouts.script')
    </body>
</html>
