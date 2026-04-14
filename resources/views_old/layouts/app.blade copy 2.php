@props(['title' => config('app.name', 'Laravel'), 'headerelements' => []])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    class="fixed sidebar-left-sm sidebar-light {{-- $theme_config['dark_skin'] == 'true' ? 'dark' : 'sidebar-light' --}}">

<head>
    <meta charset="UTF-8">
    <meta name="base_url" content="{{ url('/') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="keywords" content="">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">



    <title>{{ $title }} || {{ config('app.name', 'Laravel') }}</title>


    <link rel="shortcut icon" type="image/x-icon"href="{{ url('uploads/app_image/favicon-logo.png') }}">


    <link href="{{ url("/latest_assets/css?family=Roboto:300,400,500,700,900") }}" rel="stylesheet" />

    <link rel="stylesheet" href="{{ url("/latest_assets/css/bootstrap.min.css")}}" />

    <link rel="stylesheet" href="{{ url("/latest_assets/plugins/fontawesome/css/all.min.css")}}" />
    <link rel="stylesheet" href="{{ url("/latest_assets/plugins/fontawesome/css/fontawesome.min.css")}}" />

    <link rel="stylesheet" href="{{ url("/latest_assets/css/fullcalendar.min.css")}}" />

    <link rel="stylesheet" href="{{ url("/latest_assets/css/dataTables.bootstrap4.min.css")}}" />

    <link rel="stylesheet" href="{{ url("/latest_assets/plugins/morris/morris.css")}}" />

    <link rel="stylesheet" href="{{ url("/latest_assets/css/style.css")}}" />


    @if (isset($headerelements))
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


    <link rel="stylesheet" href="{{ url('assets/css/d2school.css') }}">

    <script type="text/javascript">
        var base_url = $('meta[name="base_url"]').attr('content');
        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content')
            }
        });
    </script>
</head>
<!------oncontextmenu="return false;"------>
@if (isset($global_config) && $global_config['preloader_backend'] == 1)

    <body class="loading-overlay-showing" data-loading-overlay>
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

        @if (1 == 2)
            @include('layouts.userrole.sidebar')
        @else
            @include('layouts.sidebar')
        @endif

        <section role="main" class="content-body">
            <header class="page-header">
                <a class="page-title-icon" href="{{ route('dashboard') }}"><i class="fas fa-home"></i></a>
                <h2><?php echo $title; ?></h2>
            </header>

            {{ $slot }}
        </section>
    </div>
</section>
@include('layouts.script')
</body>

</html>
