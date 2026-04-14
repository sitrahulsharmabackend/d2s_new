<header class="header">
    <div class="logo-env">
        <a href="{{route('dashboard')}}" class="logo">
            <img src="{{url('/uploads/app_image/logo.png')}}" height="40">
        </a>

        <div class="visible-xs toggle-sidebar-left" data-toggle-class="sidebar-left-opened" data-target="html" data-fire-event="sidebar-left-opened">
            <i class="fa fa-bars" aria-label="Toggle sidebar"></i>
        </div>
    </div>

    <div class="header-left hidden-xs">
        <ul class="header-menu">
            <!-- sidebar toggle button -->
            <li>
                <div class="header-menu-icon sidebar-toggle" data-toggle-class="sidebar-left-collapsed" data-target="html" data-fire-event="sidebar-left-toggle">
                    <i class="fas fa-bars" aria-label="Toggle sidebar"></i>
                </div>
            </li>
            <!-- full screen button -->
            <li>
                <div class="header-menu-icon s-expand">
                    <i class="fas fa-expand"></i>
                </div>
            </li>
            <!-- shortcut box -->
            
        </ul>

        <!-- search bar -->
        
    </div>

    <div class="header-right">
        <ul class="header-menu">
        
            <!-- website link -->
            <li>
                <a href="#" target="_blank" class="header-menu-icon" data-toggle="tooltip" data-placement="bottom"
                data-original-title="visit_home_page">
                    <i class="fas fa-globe"></i>
                </a>
            </li>
            <!-- session switcher box -->
            <li>
                <a href="#" class="dropdown-toggle header-menu-icon" data-toggle="dropdown">
                    <i class="far fa-calendar-alt"></i>
                </a>
                <div class="dropdown-menu header-menubox mh-oh">
                    <div class="notification-title">
                        <i class="far fa-calendar-alt"></i> academic_session
                    </div>
                    <div class="content hbox pr-none">
                        <div class="scrollable visible-slider dh-tf" data-plugin-scrollable>
                            <div class="scrollable-content">
                                <ul>

                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </li>
            
            <!-- languages switcher box -->
            <li>
                <a href="#" class="dropdown-toggle header-menu-icon" data-toggle="dropdown">
                    <i class="far fa-flag"></i>
                </a>
                <div class="dropdown-menu header-menubox mh-oh">
                    <div class="notification-title">
                        <i class="far fa-flag"></i> language
                    </div>
                    <div class="content hbox lb-pr">
                        <div class="scrollable visible-slider dh-tf" data-plugin-scrollable>
                            <div class="scrollable-content">
                                <ul>

                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </li>
            <!-- message alert box -->
            <li>
                <a href="#" class="dropdown-toggle header-menu-icon" data-toggle="dropdown">
                    <i class="far fa-bell"></i>
                    
                </a>
                <div class="dropdown-menu header-menubox qmsg-box-mw">
                    <div class="notification-title">
                        <i class="far fa-bell"></i> message
                    </div>
                    <div class="content">
                        <ul>
                            
                        </ul>
                    </div>
                    <div class="notification-footer">
                        <div class="text-right">
                            <a href="#" class="view-more">All Messages</a>
                        </div>
                    </div>
                </div>
            </li>
        </ul>

        <!-- user profile box -->
        <span class="separator"></span>
        <div id="userbox" class="userbox">
            <a href="#" data-toggle="dropdown">
                <figure class="profile-picture">
                    <img src="{{url('/uploads/app_image/defualt.png')}}" alt="user-image" class="img-circle" height="35">
                </figure>
            </a>
            <div class="dropdown-menu">
                <ul class="dropdown-user list-unstyled">
                    <li class="user-p-box">
                        <div class="dw-user-box">
                            <div class="u-img">
                                <img src="{{url('/uploads/app_image/defualt.png')}}" alt="user">
                            </div>
                            <div class="u-text">
                                <h4>{{@Auth::user()->name}}</h4>
                                <p class="text-muted">{{ @Auth::user()->role->name }}</p>

                                <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <a href="{{route('logout')}}" class="btn btn-danger btn-xs" onclick="event.preventDefault();
                                                this.closest('form').submit();"><i class="fas fa-sign-out-alt"></i> Logout</a>
                            </div>
                        </div>
                    </li>
                    <li role="separator" class="divider"></li>
                    <li><a href="{{route('profile.edit')}}"><i class="fas fa-user-shield"></i> profile</a></li>
                    <li><a href=""><i class="fas fa-mars-stroke-h"></i> Reset Password</a></li>
                    <li><a href=""><i class="far fa-envelope"></i> Mail</a></li>
                    
                        <li role="separator" class="divider"></li>
                        <li><a href=""><i class="fas fa-toolbox"></i> global_settings</a></li>
                        <li role="separator" class="divider"></li>
                        <li><a href="#"><i class="fas fa-school"></i> school_settings</a></li>
                    @if (session('admin_user_id'))
                        <li role="separator" class="divider"></li>
                        <li><a href="{{ route('revert.login') }}"><i class="fas fa-reply"></i> Back to Admin</a></li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
</header>