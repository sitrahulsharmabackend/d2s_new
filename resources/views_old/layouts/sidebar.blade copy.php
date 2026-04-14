<aside id="sidebar-left" class="sidebar-left">
    <div class="sidebar-header">
        <div class="sidebar-title">
            Main
        </div>
    </div>

    <div class="nano">
        <div class="nano-content">
            <nav id="menu" class="nav-main" role="navigation">
                <ul class="nav nav-main">
                    <!-- dashboard -->

                    <li class="{{ request()->routeIs('dashboard') ? 'nav-active' : '' }}">
                        <a href="{{ route('dashboard') }}">
                            <i class="icons icon-grid"></i><span>Dashboard</span>
                        </a>
                    </li>
                    @if (Auth()->user()->role_id == 1)
                        <li
                            class="nav-parent {{ request()->routeIs('city.*') || request()->routeIs('state.*') || request()->routeIs('session.*') ? 'nav-active nav-expanded' : '' }} ">
                            <a>
                                <i class="fa fa-sitemap"></i><span>Master</span>
                            </a>
                            <ul class="nav nav-children">
                                <li class="{{ request()->routeIs('state.*') ? 'nav-active' : '' }}">
                                    <a href="{{ route('state.index') }}">
                                        <span><i class="fas fa-caret-right" aria-hidden="true"></i> State</span>
                                    </a>
                                </li>
                                <li class="{{ request()->routeIs('city.*') ? 'nav-active' : '' }}">
                                    <a href="{{ route('city.index') }}">
                                        <span><i class="fas fa-caret-right" aria-hidden="true"></i> City</span>
                                    </a>
                                </li>
                                <li class="{{ request()->routeIs('session.*') ? 'nav-active' : '' }}">
                                    <a href="{{ route('session.index') }}">
                                        <span><i class="fas fa-caret-right" aria-hidden="true"></i> Session</span>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li
                            class="nav-parent {{ request()->routeIs('school.*') || request()->routeIs('subject.*') || request()->routeIs('class*') || request()->routeIs('section.*') ? 'nav-active nav-expanded' : '' }} ">
                            <a>
                                <i class="fa fa-graduation-cap"></i><span>School Management</span>
                            </a>
                            <ul class="nav nav-children">

                                <li class="{{ request()->routeIs('school.*') ? 'nav-active' : '' }}">
                                    <a href="{{ route('school.index') }}">
                                        <i class="fas fa-caret-right" aria-hidden="true"></i><span>School</span>
                                    </a>
                                </li>
                                <li class="{{ request()->routeIs('class.*') ? 'nav-active' : '' }}">
                                    <a href="{{ route('class.index') }}">
                                        <span><i class="fas fa-caret-right" aria-hidden="true"></i> Class</span>
                                    </a>
                                </li>

                                <li class="{{ request()->routeIs('section.*') ? 'nav-active' : '' }}">
                                    <a href="{{ route('section.index') }}">
                                        <span><i class="fas fa-caret-right" aria-hidden="true"></i> Section</span>
                                    </a>
                                </li>
                                <li class="{{ request()->routeIs('subject.*') ? 'nav-active' : '' }}">
                                    <a href="{{ route('subject.index') }}">
                                        <span><i class="fas fa-caret-right" aria-hidden="true"></i> Subject</span>
                                    </a>
                                </li>
                                <li class="">
                                    <a href="#">
                                        <span><i class="fas fa-caret-right" aria-hidden="true"></i>School Admin
                                            Permission</span>
                                    </a>
                                </li>

                            </ul>
                        </li>
                        <li
                            class="nav-parent {{ request()->routeIs('feestype.*') || request()->routeIs('installment.*') ? 'nav-active nav-expanded' : '' }} ">
                            <a>
                                <i class="fa fa-inr"></i><span>Fees Management</span>
                            </a>
                            <ul class="nav nav-children">

                                <li class="{{ request()->routeIs('feestype.*') ? 'nav-active' : '' }}">
                                    <a href="{{ route('feestype.index') }}">
                                        <span><i class="fas fa-caret-right" aria-hidden="true"></i> Fees type</span>
                                    </a>
                                </li>


                                <li class="{{ request()->routeIs('installment.*') ? 'nav-active' : '' }}">
                                    <a href="{{ route('installment.index') }}">
                                        <span><i class="fas fa-caret-right" aria-hidden="true"></i> Installments</span>
                                    </a>
                                </li>
                            </ul>

                        </li>
                    @endif

                    @if (Auth()->user()->role_id == 2)
                        <!-----School Management----->
                        <li
                            class="nav-parent {{ (request()->routeIs('student.*') || request()->routeIs('school.class.*') || request()->routeIs('school.section.*') || request()->routeIs('subjects.*') || request()->routeIs('bus.*') || request()->routeIs('bus-route.*') || request()->routeIs('hostel.*')) ? 'nav-active nav-expanded' : '' }} ">
                            <a>
                                <i class="fa fa-graduation-cap"></i><span>School Management</span>
                            </a>
                            <ul class="nav nav-children">
                                @hasPermission("student.index")
                                    <li class="{{ request()->routeIs('student.*') ? 'nav-active' : '' }}">
                                        <a href="{{ route('student.index') }}">
                                            <i class="fas fa-caret-right"></i><span>Student</span>
                                        </a>
                                    </li>
                                @endhasPermission
                                @hasPermission("school.class.index")
                                    <li class="{{ request()->routeIs('school.class.*') ? 'nav-active' : '' }}">
                                        <a href="{{ route('school.class.index') }}">
                                            <span><i class="fas fa-caret-right" aria-hidden="true"></i> Class</span>
                                        </a>
                                    </li>
                                @endhasPermission
                                @hasPermission("school.section.index")
                                    <li class="{{ request()->routeIs('school.section.*') ? 'nav-active' : '' }}">
                                        <a href="{{ route('school.section.index') }}">
                                            <span><i class="fas fa-caret-right" aria-hidden="true"></i> Section</span>
                                        </a>
                                    </li>
                                @endhasPermission
                                @hasPermission("subjects.index")
                                    <li class="{{ request()->routeIs('subjects.*') ? 'nav-active' : '' }}">
                                        <a href="{{ route('subjects.index') }}">
                                            <span><i class="fas fa-caret-right" aria-hidden="true"></i> Subject</span>
                                        </a>
                                    </li>
                                @endhasPermission
                                @hasPermission("bus.index")
                                    <li class="{{ request()->routeIs('bus.*') ? 'nav-active' : '' }}">
                                        <a href="{{ route('bus.index') }}">
                                            <span><i class="fas fa-caret-right" aria-hidden="true"></i> Bus</span>
                                        </a>
                                    </li>
                                @endhasPermission
                                @hasPermission("bus-route.index")
                                    <li class="{{ request()->routeIs('bus-route.*') ? 'nav-active' : '' }}">
                                        <a href="{{ route('bus-route.index') }}">
                                            <span><i class="fas fa-caret-right" aria-hidden="true"></i> Bus Route</span>
                                        </a>
                                    </li>
                                @endhasPermission
                                @hasPermission("hostel.index")
                                    <li class="{{ request()->routeIs('hostel.*') ? 'nav-active' : '' }}">
                                        <a href="{{ route('hostel.index') }}">
                                            <span><i class="fas fa-caret-right" aria-hidden="true"></i> Hostel</span>
                                        </a>
                                    </li>
                                @endhasPermission

                            </ul>
                        </li>

                        <!-----Fees Management----->
                        <li
                            class="nav-parent {{ request()->routeIs('fees.*') || request()->routeIs('fees-collection.*') ? 'nav-active nav-expanded' : '' }} ">
                            <a>
                                <i class="fa fa-inr"></i><span>Fees Management</span>
                            </a>
                            <ul class="nav nav-children">
                                @hasPermission("fees.index")
                                    <li class="{{ request()->routeIs('fees.*') ? 'nav-active' : '' }}">
                                        <a href="{{ route('fees.index') }}">
                                            <i class="fas fa-caret-right"></i><span>Assign Fees &amp; Installment</span>
                                        </a>
                                    </li>
                                @endhasPermission

                                <li class="">
                                    <a href="#">
                                        <span><i class="fas fa-caret-right" aria-hidden="true"></i> Discout</span>
                                    </a>
                                </li>
                                <li class="">
                                    <a href="#">
                                        <span><i class="fas fa-caret-right" aria-hidden="true"></i> Delay Fees
                                            Fine</span>
                                    </a>
                                </li>
                                @hasPermission("fees-collection.index")
                                    <li class="{{ request()->routeIs('fees-collection.*') ? 'nav-active' : '' }}">
                                        <a href="{{ route('fees-collection.index') }}">
                                            <span><i class="fas fa-caret-right" aria-hidden="true"></i> Collect
                                                Fees</span>
                                        </a>
                                    </li>
                                @endhasPermission

                            </ul>
                        </li>


                        <!-----Teacher Management----->
                        <li
                            class="nav-parent {{ request()->routeIs('teacher.*') || request()->routeIs('homework.*') ? 'nav-active nav-expanded' : '' }}">
                            <a>
                                <i class="fa fa-users"></i><span>Teacher Management</span>
                            </a>
                            <ul class="nav nav-children">
                                @hasPermission("teacher.index")
                                    <li class="{{ request()->routeIs('teacher.*') ? 'nav-active' : '' }}">
                                        <a href="{{ route('teacher.index') }}">
                                            <i class="fas fa-caret-right"></i><span>Manage Staff</span>
                                        </a>
                                    </li>
                                @endhasPermission

                                <li class="">
                                    <a href="#">
                                        <span><i class="fas fa-caret-right" aria-hidden="true"></i> Staff Role</span>
                                    </a>
                                </li>
                                <li class="">
                                    <a href="#">
                                        <span><i class="fas fa-caret-right" aria-hidden="true"></i> Staff
                                            Attendence</span>
                                    </a>
                                </li>
                                @hasPermission("homework.index")
                                    <li class="{{ request()->routeIs('homework.*') ? 'nav-active' : '' }}">
                                        <a href="{{ route('homework.index') }}">
                                            <i class="fas fa-caret-right"></i><span>Homework</span>
                                        </a>
                                    </li>
                                @endhasPermission

                            </ul>
                        </li>
                        <!-----Alert Management----->
                        <li
                            class="nav-parent {{ request()->routeIs('notice-board-template.*') || request()->routeIs('notice-boards.*') ? 'nav-active nav-expanded' : '' }}">
                            <a>
                                <i class="fa fa-bell"></i><span>Alert Management</span>
                            </a>
                            <ul class="nav nav-children">
                                {{-- @hasPermission("student.index") --}}
                                <li class="">
                                    <a href="#">
                                        <i class="fas fa-caret-right"></i><span>Suvichar</span>
                                    </a>
                                </li>
                                {{-- @endhasPermission --}}
                                @hasPermission("notice-board-template.index")
                                    <li class="{{ request()->routeIs('notice-board-template.*') ? 'nav-active' : '' }}">
                                        <a href="{{ route('notice-board-template.index') }}">
                                            <i class="fas fa-caret-right"></i><span>Notice Board Templates</span>
                                        </a>
                                    </li>
                                @endhasPermission
                                @hasPermission("notice-boards.index")
                                    <li class="{{ request()->routeIs('notice-boards.*') ? 'nav-active' : '' }}">
                                        <a href="{{ route('notice-boards.index') }}">
                                            <i class="fas fa-caret-right"></i><span>Notice Board/Circuler</span>
                                        </a>
                                    </li>
                                @endhasPermission

                                <li class="">
                                    <a href="#">
                                        <span><i class="fas fa-caret-right" aria-hidden="true"></i>Remark To
                                            Student</span>
                                    </a>
                                </li>
                                <li class="">
                                    <a href="#">
                                        <span><i class="fas fa-caret-right" aria-hidden="true"></i>App Releted
                                            Alert</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endif
                </ul>
            </nav>
        </div>
        <script>
            // maintain scroll position
            if (typeof localStorage !== 'undefined') {
                if (localStorage.getItem('sidebar-left-position') !== null) {
                    var initialPosition = localStorage.getItem('sidebar-left-position'),
                        sidebarLeft = document.querySelector('#sidebar-left .nano-content');
                    sidebarLeft.scrollTop = initialPosition;
                }
            }
        </script>
    </div>
</aside>
@php
    $menu = config('menu');
    $userRole = auth()->user()->role_id;
@endphp

<nav id="menu" class="nav-main" role="navigation">
    <ul class="nav nav-main">
        @foreach ($menu as $item)
            @if (in_array($userRole, $item['roles']))
                @php
                    $hasChildren = isset($item['children']);
                    $isParentActive = false;
                    if ($hasChildren) {
                        foreach ($item['children'] as $child) {
                            if (request()->routeIs($child['route'] ?? '')) {
                                $isParentActive = true;
                                break;
                            }
                        }
                    } else {
                        $isParentActive = request()->routeIs($item['route'] ?? '');
                    }
                @endphp

                <li class="{{ $hasChildren ? 'nav-parent' : '' }} {{ $isParentActive ? 'nav-active nav-expanded' : '' }}">
                    <a href="{{ $item['route'] != '#' ? route($item['route']) : '#' }}">
                        @if(isset($item['icon']))
                            <i class="{{ $item['icon'] }}"></i>
                        @endif
                        <span>{{ $item['title'] }}</span>
                    </a>

                    @if ($hasChildren)
                        <ul class="nav nav-children">
                            @foreach ($item['children'] as $child)
                                @php
                                    $showItem = true;
                                    if (isset($child['permission']) && !auth()->user()->can($child['permission'])) {
                                        $showItem = false;
                                    }
                                @endphp
                                @if ($showItem)
                                    <li class="{{ request()->routeIs($child['route'] ?? '') ? 'nav-active' : '' }}">
                                        <a href="{{ $child['route'] != '#' ? route($child['route']) : '#' }}">
                                            <i class="fas fa-caret-right" aria-hidden="true"></i>
                                            <span>{{ $child['title'] }}</span>
                                        </a>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    @endif
                </li>
            @endif
        @endforeach
    </ul>
</nav>
