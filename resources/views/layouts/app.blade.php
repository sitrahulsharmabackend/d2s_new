@props(['title' => config('app.name', 'Laravel'), 'headerelements' => [], 'page_setting' => []])

<!doctype html>
<html class="no-js" lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="base_url" content="{{ url('/') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="keywords" content="">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>{{ $title ?? '' }} || {{ config('app.name', 'Laravel') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ url('/') . PUBLIC_URL }}img/favicon-logo.png">
    <!-- Normalize CSS -->
    <link rel="stylesheet" href="{{ url('/') . PUBLIC_URL }}css/normalize.css">
    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ url('/') . PUBLIC_URL }}css/main.css">
    <link rel="stylesheet" href="{{ url('/') . PUBLIC_URL }}css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ url('/') . PUBLIC_URL }}css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ url('/') . PUBLIC_URL }}css/datepicker.min.css">

    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="{{ url('/') . PUBLIC_URL }}css/all.min.css">
    <!-- Flaticon CSS -->
    <link rel="stylesheet" href="{{ url('/') . PUBLIC_URL }}fonts/flaticon.css">
    <!-- Animate CSS -->
    <link rel="stylesheet" href="{{ url('/') . PUBLIC_URL }}css/animate.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ url('/') . PUBLIC_URL }}style.css">
    <link rel="stylesheet" href="{{ url('/') . PUBLIC_URL }}css/toastr.min.css">

    <!-- Modernize js -->
    <script src="{{ url('/') . PUBLIC_URL }}js/modernizr-3.6.0.min.js"></script>
    <!-- jquery-->
    <script src="{{ url('/') . PUBLIC_URL }}js/jquery-3.3.1.min.js?v='{{ time() }}"></script>
    {{-- <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script> --}}
    <!-- Plugins js -->
    <script src="{{ url('/') . PUBLIC_URL }}js/plugins.js"></script>
    <!-- Popper js -->
    <script src="{{ url('/') . PUBLIC_URL }}js/popper.min.js"></script>
    <!-- Bootstrap js -->
    {{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> --}}
    <script src="{{ url('/') . PUBLIC_URL }}js/bootstrap.min.js"></script>
    <script src="{{ url('/') . PUBLIC_URL }}js/datepicker.min.js"></script>
    <!-- Counterup Js -->
    <script src="{{ url('/') . PUBLIC_URL }}js/jquery.counterup.min.js"></script>

    <script src="{{ url('/') . PUBLIC_URL }}js/modules/classTable.js?v='{{ time() }}"></script>

    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.5.2/dist/css/tom-select.css" rel="stylesheet">

    @if (isset($headerelements))
        @foreach ($headerelements as $type => $element)
            @if ($type == 'css' && count($element))
                @foreach ($element as $css)
                    <link rel="stylesheet" href="{{ url('assets_new/' . $css) }}">
                @endforeach
            @elseif ($type == 'js_element' && count($element))
                @foreach ($element as $key => $value)
                    <script>
                        window["{{ $key }}"] = @json($value);
                    </script>
                @endforeach
            @elseif ($type == 'js' && count($element))
                @foreach ($element as $js)
                    <?php
                    $js = strpos($js, '?v=') !== false ? $js : $js . '?v=' . time();
                    ?>
                    <script type="text/javascript" src="{{ url('assets_new/' . $js) }}"></script>
                @endforeach
            @endif
        @endforeach
    @endif


</head>

<style>
    /* Change height of the select2 box */
    .select2-container .select2-selection--single {
        height: 50px !important;
        /* your desired height */
        display: flex;
        align-items: center;
    }

    /* Adjust the text inside */
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 50px !important;
    }

    /* Adjust the arrow icon alignment */
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 50px !important;
    }
</style>

<body>
    <!-- Preloader Start Here -->
    @if (isset($global_config) && $global_config['preloader_backend'] == 1)
        <div id="preloader"></div>
    @endif
    <!-- Preloader End Here -->
    <div id="wrapper" class="wrapper bg-ash">
        <!-- Header Menu Area Start Here -->
        <div class="navbar navbar-expand-md header-menu-one bg-light">
            <div class="nav-bar-header-one">
                <div class="header-logo">
                    <a href="{{ url('/admin/dashboard') }}">
                        <img src="{{ url('/') . PUBLIC_URL }}img/logo.png" alt="logo">
                    </a>
                </div>
                <div class="toggle-button sidebar-toggle">
                    <button type="button" class="item-link">
                        <span class="btn-icon-wrap">
                            <span></span>
                            <span></span>
                            <span></span>
                        </span>
                    </button>
                </div>
            </div>
            <div class="d-md-none mobile-nav-bar">
                <button class="navbar-toggler pulse-animation" type="button" data-toggle="collapse"
                    data-target="#mobile-navbar" aria-expanded="false">
                    <i class="far fa-arrow-alt-circle-down"></i>
                </button>
                <button type="button" class="navbar-toggler sidebar-toggle-mobile">
                    <i class="fas fa-bars"></i>
                </button>
            </div>

            <div class="header-main-menu collapse navbar-collapse" id="mobile-navbar">
                <ul class="navbar-nav">
                    <li class="navbar-item header-search-bar">
                        <div class="input-group stylish-input-group">
                            <span class="input-group-addon">
                                <button type="submit">
                                    <span class="flaticon-search" aria-hidden="true"></span>
                                </button>
                            </span>
                            <input type="text" class="form-control input-n" placeholder="Find Something . . .">
                        </div>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="navbar-item dropdown header-admin">
                        <a class="navbar-nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown"
                            aria-expanded="false">
                            <div class="admin-title">
                                <h5 class="item-title">{{ @Auth::user()->name }}</h5>
                                <span>{{ @Auth::user()->role->name }}</span>
                            </div>
                            <div class="admin-img">
                                <img src="{{ url('/') . PUBLIC_URL }}img/figure/admin.jpg" alt="Admin">
                            </div>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            <div class="item-header">
                                <h6 class="item-title">{{ @Auth::user()->name }}</h6>
                            </div>
                            <div class="item-content">
                                <ul class="settings-list">
                                    {{-- <li><a href="#"><i class="flaticon-user"></i>My Profile</a></li>
                                    <li><a href="#"><i class="flaticon-list"></i>Task</a></li>
                                    <li>
                                        <a href="#"><i
                                                class="flaticon-chat-comment-oval-speech-bubble-with-text-lines"></i>Message
                                        </a>
                                    </li>
                                    <li><a href="#"><i class="flaticon-gear-loading"></i>Account Settings</a></li> --}}
                                    {{-- <li><a href="login.html"><i class="flaticon-turn-off"></i>Log Out</a></li> --}}
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <a href="{{ route('logout') }}"
                                                onclick="event.preventDefault();
                                                this.closest('form').submit();"><i
                                                    class="flaticon-turn-off"></i> Logout</a>
                                        </form>
                                    </li>
                                    @if (session('admin_user_id'))
                                        <li><a href="{{ route('revert.login') }}"><i class="fas fa-reply"></i> Back to
                                                Admin</a></li>
                                    @endif
                                </ul>
                            </div>
                        </div>
                    </li>
                    <!-- <li class="navbar-item dropdown header-message">
                        <a class="navbar-nav-link dropdown-toggle" href="#" role="button"
                            data-toggle="dropdown" aria-expanded="false">
                            <i class="far fa-envelope"></i>
                            <div class="item-title d-md-none text-16 mg-l-10">Message</div>
                            <span>5</span>
                        </a>

                        <div class="dropdown-menu dropdown-menu-right">
                            <div class="item-header">
                                <h6 class="item-title">05 Message</h6>
                            </div>
                            <div class="item-content">
                                <div class="media">
                                    <div class="item-img bg-skyblue author-online">
                                        <img src="{{ url('/') . PUBLIC_URL }}img/figure/student11.png"
                                            alt="img">
                                    </div>
                                    <div class="media-body space-sm">
                                        <div class="item-title">
                                            <a href="#">
                                                <span class="item-name">Maria Zaman</span>
                                                <span class="item-time">18:30</span>
                                            </a>
                                        </div>
                                        <p>What is the reason of buy this item.
                                            Is it usefull for me.....</p>
                                    </div>
                                </div>
                                <div class="media">
                                    <div class="item-img bg-yellow author-online">
                                        <img src="{{ url('/') . PUBLIC_URL }}img/figure/student12.png"
                                            alt="img">
                                    </div>
                                    <div class="media-body space-sm">
                                        <div class="item-title">
                                            <a href="#">
                                                <span class="item-name">Benny Roy</span>
                                                <span class="item-time">10:35</span>
                                            </a>
                                        </div>
                                        <p>What is the reason of buy this item.
                                            Is it usefull for me.....</p>
                                    </div>
                                </div>
                                <div class="media">
                                    <div class="item-img bg-pink">
                                        <img src="{{ url('/') . PUBLIC_URL }}img/figure/student13.png"
                                            alt="img">
                                    </div>
                                    <div class="media-body space-sm">
                                        <div class="item-title">
                                            <a href="#">
                                                <span class="item-name">Steven</span>
                                                <span class="item-time">02:35</span>
                                            </a>
                                        </div>
                                        <p>What is the reason of buy this item.
                                            Is it usefull for me.....</p>
                                    </div>
                                </div>
                                <div class="media">
                                    <div class="item-img bg-violet-blue">
                                        <img src="{{ url('/') . PUBLIC_URL }}img/figure/student11.png"
                                            alt="img">
                                    </div>
                                    <div class="media-body space-sm">
                                        <div class="item-title">
                                            <a href="#">
                                                <span class="item-name">Joshep Joe</span>
                                                <span class="item-time">12:35</span>
                                            </a>
                                        </div>
                                        <p>What is the reason of buy this item.
                                            Is it usefull for me.....</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li> -->
                    <li class="navbar-item dropdown header-notification">
                        <a class="navbar-nav-link dropdown-toggle" href="#" role="button"
                            data-toggle="dropdown" aria-expanded="false">
                            <i class="far fa-bell"></i>
                            <div class="item-title d-md-none text-16 mg-l-10">Notification</div>
                            <span>8</span>
                        </a>

                        <div class="dropdown-menu dropdown-menu-right">
                            <div class="item-header">
                                <h6 class="item-title">03 Notifiacations</h6>
                            </div>
                            <div class="item-content">
                                <div class="media">
                                    <div class="item-icon bg-skyblue">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div class="media-body space-sm">
                                        <div class="post-title">Complete Today Task</div>
                                        <span>1 Mins ago</span>
                                    </div>
                                </div>
                                <div class="media">
                                    <div class="item-icon bg-orange">
                                        <i class="fas fa-calendar-alt"></i>
                                    </div>
                                    <div class="media-body space-sm">
                                        <div class="post-title">Director Metting</div>
                                        <span>20 Mins ago</span>
                                    </div>
                                </div>
                                <div class="media">
                                    <div class="item-icon bg-violet-blue">
                                        <i class="fas fa-cogs"></i>
                                    </div>
                                    <div class="media-body space-sm">
                                        <div class="post-title">Update Password</div>
                                        <span>45 Mins ago</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    <!-- [
                                                'title' => 'Discount',
                                                'route' => 'fees-discount.index',
                                                'page' => 'discount',
                                                'active' => 'fees-discount.*',

                                                'type' => 'fees',
                                                'icon' => 'fas fa-angle-right',
                                            ], -->
                </ul>
            </div>
        </div>
        <!-- Header Menu Area End Here -->
        <!-- Page Area Start Here -->
        <div class="dashboard-page-one">
            <!-- Sidebar Area Start Here -->    
            <div class="sidebar-main sidebar-menu-one sidebar-expand-md sidebar-color sidebar-main-n">
                <div class="mobile-sidebar-header d-md-none">
                    <div class="header-logo">
                        <a href=""><img src="{{ url('/') . PUBLIC_URL }}img/logo1.png" alt="logo"></a>
                    </div>
                </div>
                <div class="sidebar-menu-content">
                    <ul class="nav nav-sidebar-menu sidebar-toggle-view">
                        @if (Auth()->user()->role_id == 1)
                            @php
                                // Define sidebar menu structure
                                $sidebarMenus = [
                                    [
                                        'title' => 'Master',
                                        'icon' => 'flaticon-technological',
                                        'children' => [
                                            [
                                                'title' => 'State',
                                                'route' => 'state.index',
                                                'icon' => 'fas fa-angle-right',
                                            ],
                                            [
                                                'title' => 'City',
                                                'route' => 'city.index',
                                                'icon' => 'fas fa-angle-right',
                                            ],
                                            [
                                                'title' => 'Session',
                                                'route' => 'session.index',
                                                'icon' => 'fas fa-angle-right',
                                            ],
                                        ],
                                    ],
                                    [
                                        'title' => 'School Management',
                                        'icon' => 'flaticon-technological',
                                        'children' => [
                                            [
                                                'title' => 'School',
                                                'route' => 'school.index',
                                                'icon' => 'fas fa-angle-right',
                                            ],
                                            [
                                                'title' => 'Classes',
                                                'route' => 'class.index',
                                                'icon' => 'fas fa-angle-right',
                                            ],
                                            [
                                                'title' => 'Section',
                                                'route' => 'section.index',
                                                'icon' => 'fas fa-angle-right',
                                            ],
                                            [
                                                'title' => 'Subject',
                                                'route' => 'subject.index',
                                                'icon' => 'fas fa-angle-right',
                                            ],
                                            [
                                                'title' => 'School Admin Permission',
                                                'route' => '#',
                                                'icon' => 'fas fa-angle-right',
                                            ],
                                            [
                                                'title' => 'Exam',
                                                'route' => 'exam.index',
                                                'icon' => 'fas fa-angle-right',
                                            ],

                                        ],
                                    ],
                                    [
                                        'title' => 'Fees Management',
                                        'icon' => 'flaticon-settings',
                                        'children' => [
                                            [
                                                'title' => 'Fees type',
                                                'route' => 'feestype.index',
                                                'icon' => 'fas fa-angle-right',
                                            ],
                                            [
                                                'title' => 'Installments',
                                                'route' => 'installment.index',
                                                'icon' => 'fas fa-angle-right',
                                            ],
                                        ],
                                    ],
                                ];
                            @endphp
                        @else
                            @php
                                $sidebarMenus = [
                                    [
                                        'title' => 'School Management',
                                        'icon' => 'flaticon-classmates',
                                        'children' => [
                                            [
                                                'title' => 'Student',
                                                'route' => 'student.index',
                                                'active' => 'student.*',
                                                'type' => 'school',
                                                'page' => 'student',
                                                'icon' => 'fas fa-angle-right',
                                            ],
                                            
                                            [
                                                'title' => 'Class',
                                                'route' => 'school.class.index',
                                                'active' => 'school.class.*',
                                                'type' => 'school',
                                                'page' => 'class',
                                                'icon' => 'fas fa-angle-right',
                                            ],
                                            [
                                                'title' => 'Section',
                                                'route' => 'school.section.index',
                                                'active' => 'school.section.*',
                                                'type' => 'school',
                                                'page' => 'section',
                                                'icon' => 'fas fa-angle-right',
                                            ],
                                            [
                                                'title' => 'Subject',
                                                'route' => 'subjects.index',
                                                'active' => 'subjects.*',
                                                'type' => 'school',
                                                'page' => 'subject',
                                                'icon' => 'fas fa-angle-right',
                                            ],
                                            [
                                                'title' => 'Bus',
                                                'route' => 'bus.index',
                                                'active' => 'bus.*',
                                                'type' => 'school',
                                                'page' => 'bus',
                                                'icon' => 'fas fa-angle-right',
                                            ],
                                            [
                                                'title' => 'Bus Route',
                                                'route' => 'bus-route.index',
                                                'active' => 'bus-route*',
                                                'type' => 'school',
                                                'page' => 'bus_route',
                                                'icon' => 'fas fa-angle-right',
                                            ],
                                            [
                                                'title' => 'Hostel',
                                                'route' => 'hostel.index',
                                                'active' => 'hostel.*',
                                                'type' => 'school',
                                                'page' => 'hostal',
                                                'icon' => 'fas fa-angle-right',
                                            ],
                                            

                                        ],
                                    ],
                                    [
                                        'title' => 'Fees Management',
                                        'icon' => 'flaticon-technological',
                                        'children' => [
                                            [
                                                'title' => 'Assign Fees & Installment',
                                                'route' => 'fees.index',
                                                'active' => 'fees.*',
                                                'type' => 'fees',
                                                'page' => 'assign_fees',
                                                'icon' => 'fas fa-angle-right',
                                            ],
                                            
                                            [
                                                'title' => 'Late Fees',
                                                'route' => 'late-fees.index',
                                                'active' => 'late-fees.*',
                                                'page' => 'late_fees',
                                                'type' => 'fees',
                                                'icon' => 'fas fa-angle-right',
                                            ],
                                            [
                                                'title' => 'Collect Fees',
                                                'type' => 'fees',
                                                'page' => 'collect_fees',
                                                'route' => 'fees-collection.index',
                                                'active' => 'fees-collection.*',
                                                'icon' => 'fas fa-angle-right',
                                            ],
                                            [
                                                'title' => 'Fees Report',
                                                'type' => 'fees',
                                                'page' => 'fees_report',
                                                'route' => 'fees-report.index',
                                                'active' => 'fees-report.*',
                                                'icon' => 'fas fa-angle-right',
                                            ],
                                        ],
                                    ],
                                    [
                                        'title' => 'Staff Management',
                                        'icon' => 'flaticon-multiple-users-silhouette',
                                        'children' => [
                                            [
                                                'title' => 'Manage Staff',
                                                'route' => 'teacher.index',
                                                'active' => 'teacher.*',
                                                'page' => 'manage_staff',
                                                'type' => 'staff',
                                                'icon' => 'fas fa-angle-right',
                                            ],
                                            [
                                                'title' => 'Staff Role',
                                                'route' => 'staff.index',
                                                'type' => 'staff',
                                                'page' => 'staff_role',
                                                'active' => 'staff.*',
                                                'icon' => 'fas fa-angle-right',
                                            ],
                                        ],
                                    ],
                                    [
                                        'title' => 'Alert Management',
                                        'icon' => 'flaticon-script',
                                        'children' => [
                                            [
                                                'title' => 'Suvichar',
                                                'route' => '#',
                                                'active' => '#',
                                                'type' => 'alert',
                                                'page' => 'suvichar',
                                                'icon' => 'fas fa-angle-right',
                                            ],
                                            [
                                                'title' => 'Notice Board/Circular',
                                                'route' => 'notice-boards.index',
                                                'active' => 'notice-boards.*',
                                                'type' => 'alert',
                                                'page' => 'notice_board',
                                                'icon' => 'fas fa-angle-right',
                                            ],
                                        ],
                                    ],
                                    [
                                        'title' => 'Class Management',
                                        'icon' => 'flaticon-classmates',
                                        'children' => [
                                            [
                                                'title' => 'Homework',
                                                'route' => 'homework.index',
                                                'active' => 'homework.*',
                                                'type' => 'class',
                                                'page' => 'homework',
                                                'icon' => 'fas fa-angle-right',
                                            ],
                                            [
                                                'title' => 'Attendance',
                                                'route' => 'school.attendance.index',
                                                'type' => 'class',
                                                'page' => 'attendance',
                                                'active' => 'school.attendance.index',
                                                'icon' => 'fas fa-angle-right',
                                            ],
                                            [
                                                'title' => 'Attendance Report',
                                                'type' => 'class',
                                                'route' => 'school.attendance.report',
                                                'active' => 'school.attendance.report',
                                                'page' => 'attendance_report',
                                                'icon' => 'fas fa-angle-right',
                                            ],
                                        ],
                                    ],
                                    [
                                        'title' => 'Exam Management',
                                        'icon' => 'flaticon-shopping-list',
                                        'children' => [
                                            [
                                                'title' => 'Exam Schedule',
                                                'route' => 'exam-schedule.index',
                                                'type' => 'exam',
                                                'active' => 'exam-schedule.*',
                                                'page' => 'exam_schedule',
                                                'icon' => 'fas fa-angle-right',
                                            ],
                                             [
                                                'title' => 'Exam Max Marks',
                                                'type' => 'exam',
                                                'route' => 'exam-max-marks.index',
                                                'active' => 'exam-max-marks.*',
                                                'page' => 'exam_max_marks',
                                                'icon' => 'fas fa-angle-right',
                                            ],
                                             [
                                                'title' => 'Exam Marks',
                                                'type' => 'exam',
                                                'route' => 'exam-marks.index',
                                                'active' => 'exam-marks.*',
                                                'page' => 'exam_marks',
                                                'icon' => 'fas fa-angle-right',
                                            ],
                                            [
                                                'title' => 'Admit Card',
                                                'type' => 'exam',
                                                'route' => 'admit-card.index',
                                                'page' => 'admit_card',
                                                'icon' => 'fas fa-angle-right',
                                            ],
                                        ],
                                    ],
                                    [
                                        'title' => 'Upload',
                                        'icon' => 'flaticon-menu-1',
                                        'children' => [
                                            [
                                                'title' => 'Gallery',
                                                'type' => 'upload',
                                                'route' => 'school.gallery.index',
                                                'active' => 'gallery.*',
                                                'page' => 'gallery',
                                                'icon' => 'fas fa-angle-right',
                                            ],
                                        ],
                                    ],
                                    [
                                        'title' => 'School Information',
                                        'icon' => 'flaticon-books',
                                        'children' => [
                                            [
                                                'title' => 'School Info',
                                                'route' => 'school.info',
                                                'active' => 'info.*',
                                                'page' => 'school_info',
                                                'type' => 'school_info',
                                                'icon' => 'fas fa-angle-right',
                                            ],
                                            [
                                                'title' => 'Book/Uniform Store',
                                                'route' => 'school.direction.index',
                                                'type' => 'school_info',
                                                'active' => 'direction.*',
                                                'page' => 'book_uniform_store',
                                                'icon' => 'fas fa-angle-right',
                                            ],
                                        ],
                                    ],
                                    
                                    
                                    [
                                        'title' => 'Reports',
                                        'icon' => 'flaticon-settings',
                                        'children' => [
                                            [
                                                'title' => 'Student Reports',
                                                'route' => 'school.student-report.index',
                                                'type' => 'report',
                                                'page' => 'student_report',
                                                'icon' => 'fas fa-angle-right',
                                            ],
                                            [
                                                'title' => 'Report by Class',
                                                'route' => 'school.class-report.index',
                                                'icon' => 'fas fa-angle-right',
                                            ],
                                            // [
                                            //     'title' => 'Admit Card Report',
                                            //     'route' => 'school.fees-report.index',
                                            //     'icon' => 'fas fa-angle-right',
                                            // ],
                                            // [
                                            //     'title' => 'Exam Result Report',
                                            //     'route' => 'school.fees-report.index',
                                            //     'icon' => 'fas fa-angle-right',
                                            // ],
                                            // [
                                            //     'title' => 'Attendance Report',
                                            //     'route' => 'school.fees-report.index',
                                            //     'icon' => 'fas fa-angle-right',
                                            // ],
                                            // [
                                            //     'title' => 'Mark Sheet Report',
                                            //     'route' => 'school.fees-report.index',
                                            //     'icon' => 'fas fa-angle-right',
                                            // ],
                                            // [
                                            //     'title' => 'T.C.',
                                            //     'route' => 'school.fees-report.index',
                                            //     'icon' => 'fas fa-angle-right',
                                            // ],
                                            // [
                                            //     'title' => 'Student Certificate',
                                            //     'route' => 'school.fees-report.index',
                                            //     'icon' => 'fas fa-angle-right',
                                            // ],
                                            // [
                                            //     'title' => 'Search',
                                            //     'route' => 'school.fees-report.index',
                                            //     'icon' => 'fas fa-angle-right',
                                            // ],
                                            // [
                                            //     'title' => 'Day Wise Absent Report',
                                            //     'route' => 'school.fees-report.index',
                                            //     'icon' => 'fas fa-angle-right',
                                            // ],
                                            // [
                                            //     'title' => 'ID Card',
                                            //     'route' => 'school.fees-report.index',
                                            //     'icon' => 'fas fa-angle-right',
                                            // ],
                                        ],
                                    ],
                                ];
                            @endphp
                        @endif
                        <!-- Sidebar Loop -->
                        @foreach ($sidebarMenus as $group)
                    @php
                        $isActiveGroup = collect($group['children'])->contains(function ($child) {
                            $parts = explode('.', $child['route']); 
                            array_pop($parts); 
                            $routePattern = implode('.', $parts) . '.*'; 
                            return request()->routeIs($routePattern);
                        });

                            @endphp
                            
                            @php
                                $visibleChildren = collect($group['children'])->filter(function($child){
                                    return !isset($child['type']) || hasStaffPermission($child['type'],$child['page'],'view');
                                });
                            @endphp
                            @if($visibleChildren->count())

                            <li class="nav-item sidebar-nav-item  {{ $isActiveGroup ? 'active' : '' }}">
                                <a href="#" class="nav-link">
                                    <i class="{{ $group['icon'] }}"></i>
                                    <span>{{ $group['title'] }}</span>
                                </a>

                                <ul class="nav sub-group-menu {{ $isActiveGroup ? 'sub-group-active' : '' }}">
                                    @foreach ($group['children'] as $child)
                                     @if(!isset($child['type']) || hasStaffPermission($child['type'],$child['page'],'view'))
                                        <li class="nav-item">
                                            @if ($child['route'] === '#')
                                                <a href="#" class="nav-link">
                                                    <i class="{{ $child['icon'] }}"></i>
                                                    {{ $child['title'] }}
                                                </a>
                                            @else
                                                <a href="{{ route($child['route']) }}"
                                                    class="nav-link {{ (Str::contains('.index', $child['active'] ?? $child['route']) ? request()->routeIs(Str::beforeLast($child['route'], '.') . '.*') : request()->routeIs($child['route'])) ? 'menu-active' : '' }}">
                                                    <i class="{{ $child['icon'] }}"></i>
                                                    {{ $child['title'] }}
                                                </a>
                                            @endif
                                        </li>
                                        @endif
                                    @endforeach
                                </ul>
                            </li>
                            @endif
                        @endforeach
                        {{-- <li class="nav-item sidebar-nav-item ">
                            <a href="#" class="nav-link"><i
                                    class="flaticon-technological"></i><span>Master</span></a>
                            <ul
                                class="nav sub-group-menu {{ request()->routeIs('city.*') || request()->routeIs('state.*') || request()->routeIs('session.*') ? 'sub-group-active' : '' }}">
                                <li class="nav-item">
                                    <a href="{{ route('state.index') }}"
                                        class="nav-link {{ request()->routeIs('state.*') ? 'menu-active' : '' }}"><i
                                            class="fas fa-angle-right"></i>State</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('city.index') }}"
                                        class="nav-link {{ request()->routeIs('city.*') ? 'menu-active' : '' }}"><i
                                            class="fas fa-angle-right"></i>City</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('session.index') }}"
                                        class="nav-link {{ request()->routeIs('session.*') ? 'menu-active' : '' }}"><i
                                            class="fas fa-angle-right"></i>Session</a>
                                </li>
                            </ul>
                        </li> --}}
                        {{-- <li class="nav-item sidebar-nav-item">
                            <a href="#" class="nav-link"><i
                                    class="flaticon-dashboard"></i><span>Dashboard</span></a>
                            <ul class="nav sub-group-menu">
                                <li class="nav-item">
                                    <a href="index.html" class="nav-link"><i class="fas fa-angle-right"></i>Admin</a>
                                </li>
                                <li class="nav-item">
                                    <a href="index3.html" class="nav-link"><i
                                            class="fas fa-angle-right"></i>Students</a>
                                </li>
                                <li class="nav-item">
                                    <a href="index4.html" class="nav-link"><i
                                            class="fas fa-angle-right"></i>Parents</a>
                                </li>
                                <li class="nav-item">
                                    <a href="index5.html" class="nav-link"><i
                                            class="fas fa-angle-right"></i>Teachers</a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item sidebar-nav-item">
                            <a href="#" class="nav-link"><i
                                    class="flaticon-classmates"></i><span>Students</span></a>
                            <ul class="nav sub-group-menu">
                                <li class="nav-item">
                                    <a href="all-student.html" class="nav-link"><i class="fas fa-angle-right"></i>All
                                        Students</a>
                                </li>
                                <li class="nav-item">
                                    <a href="student-details.html" class="nav-link"><i
                                            class="fas fa-angle-right"></i>Student Details</a>
                                </li>
                                <li class="nav-item">
                                    <a href="admit-form.html" class="nav-link"><i
                                            class="fas fa-angle-right"></i>Admission Form</a>
                                </li>
                                <li class="nav-item">
                                    <a href="student-promotion.html" class="nav-link"><i
                                            class="fas fa-angle-right"></i>Student Promotion</a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item sidebar-nav-item">
                            <a href="#" class="nav-link"><i
                                    class="flaticon-multiple-users-silhouette"></i><span>Teachers</span></a>
                            <ul class="nav sub-group-menu">
                                <li class="nav-item">
                                    <a href="all-teacher.html" class="nav-link"><i class="fas fa-angle-right"></i>All
                                        Teachers</a>
                                </li>
                                <li class="nav-item">
                                    <a href="teacher-details.html" class="nav-link"><i
                                            class="fas fa-angle-right"></i>Teacher Details</a>
                                </li>
                                <li class="nav-item">
                                    <a href="add-teacher.html" class="nav-link"><i class="fas fa-angle-right"></i>Add
                                        Teacher</a>
                                </li>
                                <li class="nav-item">
                                    <a href="teacher-payment.html" class="nav-link"><i
                                            class="fas fa-angle-right"></i>Payment</a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item sidebar-nav-item">
                            <a href="#" class="nav-link"><i
                                    class="flaticon-couple"></i><span>Parents</span></a>
                            <ul class="nav sub-group-menu">
                                <li class="nav-item">
                                    <a href="all-parents.html" class="nav-link"><i class="fas fa-angle-right"></i>All
                                        Parents</a>
                                </li>
                                <li class="nav-item">
                                    <a href="parents-details.html" class="nav-link"><i
                                            class="fas fa-angle-right"></i>Parents Details</a>
                                </li>
                                <li class="nav-item">
                                    <a href="add-parents.html" class="nav-link"><i class="fas fa-angle-right"></i>Add
                                        Parent</a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item sidebar-nav-item">
                            <a href="#" class="nav-link"><i class="flaticon-books"></i><span>Library</span></a>
                            <ul class="nav sub-group-menu">
                                <li class="nav-item">
                                    <a href="all-book.html" class="nav-link"><i class="fas fa-angle-right"></i>All
                                        Book</a>
                                </li>
                                <li class="nav-item">
                                    <a href="add-book.html" class="nav-link"><i class="fas fa-angle-right"></i>Add
                                        New
                                        Book</a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item sidebar-nav-item">
                            <a href="#" class="nav-link"><i
                                    class="flaticon-technological"></i><span>Acconunt</span></a>
                            <ul class="nav sub-group-menu">
                                <li class="nav-item">
                                    <a href="all-fees.html" class="nav-link"><i class="fas fa-angle-right"></i>All
                                        Fees
                                        Collection</a>
                                </li>
                                <li class="nav-item">
                                    <a href="all-expense.html" class="nav-link"><i
                                            class="fas fa-angle-right"></i>Expenses</a>
                                </li>
                                <li class="nav-item">
                                    <a href="add-expense.html" class="nav-link"><i class="fas fa-angle-right"></i>Add
                                        Expenses</a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item sidebar-nav-item">
                            <a href="#" class="nav-link"><i
                                    class="flaticon-maths-class-materials-cross-of-a-pencil-and-a-ruler"></i><span>Class</span></a>
                            <ul class="nav sub-group-menu">
                                <li class="nav-item">
                                    <a href="all-class.html" class="nav-link"><i class="fas fa-angle-right"></i>All
                                        Classes</a>
                                </li>
                                <li class="nav-item">
                                    <a href="add-class.html" class="nav-link"><i class="fas fa-angle-right"></i>Add
                                        New
                                        Class</a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a href="all-subject.html" class="nav-link"><i
                                    class="flaticon-open-book"></i><span>Subject</span></a>
                        </li>
                        <li class="nav-item">
                            <a href="class-routine.html" class="nav-link"><i
                                    class="flaticon-calendar"></i><span>Class
                                    Routine</span></a>
                        </li>
                        <li class="nav-item">
                            <a href="student-attendence.html" class="nav-link"><i
                                    class="flaticon-checklist"></i><span>Attendence</span></a>
                        </li>
                        <li class="nav-item sidebar-nav-item">
                            <a href="#" class="nav-link"><i
                                    class="flaticon-shopping-list"></i><span>Exam</span></a>
                            <ul class="nav sub-group-menu">
                                <li class="nav-item">
                                    <a href="exam-schedule.html" class="nav-link"><i
                                            class="fas fa-angle-right"></i>Exam
                                        Schedule</a>
                                </li>
                                <li class="nav-item">
                                    <a href="exam-grade.html" class="nav-link"><i class="fas fa-angle-right"></i>Exam
                                        Grades</a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a href="transport.html" class="nav-link"><i
                                    class="flaticon-bus-side-view"></i><span>Transport</span></a>
                        </li>
                        <li class="nav-item">
                            <a href="hostel.html" class="nav-link"><i
                                    class="flaticon-bed"></i><span>Hostel</span></a>
                        </li>
                        <li class="nav-item">
                            <a href="notice-board.html" class="nav-link"><i
                                    class="flaticon-script"></i><span>Notice</span></a>
                        </li>
                        <li class="nav-item">
                            <a href="messaging.html" class="nav-link"><i
                                    class="flaticon-chat"></i><span>Messeage</span></a>
                        </li>
                        <li class="nav-item sidebar-nav-item">
                            <a href="#" class="nav-link"><i class="flaticon-menu-1"></i><span>UI
                                    Elements</span></a>
                            <ul class="nav sub-group-menu sub-group-active">
                                <li class="nav-item">
                                    <a href="notification-alart.html" class="nav-link"><i
                                            class="fas fa-angle-right"></i>Alart</a>
                                </li>
                                <li class="nav-item">
                                    <a href="button.html" class="nav-link"><i
                                            class="fas fa-angle-right"></i>Button</a>
                                </li>
                                <li class="nav-item">
                                    <a href="grid.html" class="nav-link"><i class="fas fa-angle-right"></i>Grid</a>
                                </li>
                                <li class="nav-item">
                                    <a href="modal.html" class="nav-link menu-active"><i
                                            class="fas fa-angle-right"></i>Modal</a>
                                </li>
                                <li class="nav-item">
                                    <a href="progress-bar.html" class="nav-link"><i
                                            class="fas fa-angle-right"></i>Progress Bar</a>
                                </li>
                                <li class="nav-item">
                                    <a href="ui-tab.html" class="nav-link"><i class="fas fa-angle-right"></i>Tab</a>
                                </li>
                                <li class="nav-item">
                                    <a href="ui-widget.html" class="nav-link"><i
                                            class="fas fa-angle-right"></i>Widget</a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a href="map.html" class="nav-link"><i
                                    class="flaticon-planet-earth"></i><span>Map</span></a>
                        </li>
                        <li class="nav-item">
                            <a href="account-settings.html" class="nav-link"><i
                                    class="flaticon-settings"></i><span>Account</span></a>
                        </li> --}}
                    </ul>
                </div>
            </div>
            <!-- Sidebar Area End Here -->
            <div class="dashboard-content-one">

                {{ $slot }}

                <footer class="footer-wrap-layout1">
                    <div class="copyright">© {{ date('Y') }} <a href="#">School Management</a> .
                        Designed by <a href="#">Hemant Sharma</a></div>
                </footer>
            </div>
        </div>
        <!-- Page Area End Here -->
    </div>

    @include('layouts.script')
</body>

</html>
