@php
    $menu = config('menu');
    $userRole = auth()->user()->role_id;
@endphp
<div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">
            <div class="header-left">
                <a href="#" class="logo">
                    <img src="{{ url('/uploads/app_image/logo.png') }}" width="100" height="auto" alt="" />
                    <span class="text-uppercase"></span>
                </a>
            </div>
            <ul class="sidebar-ul">
                <li class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <a href="{{ route('dashboard') }}"><img src="{{ url('/latest_assets/img/sidebar/icon-1.png') }}"
                            alt="icon" /><span>Dashboard</span></a>
                </li>
                @if (Auth()->user()->role_id == 1)
                   

                    <li
                        class="submenu {{ request()->routeIs('city.*') || request()->routeIs('state.*') || request()->routeIs('session.*') ? 'active nav-expanded' : '' }}">
                        <a href="#"><img src="{{ url('/latest_assets/img/sidebar/icon-2.png') }}"
                                alt="icon" />
                            <span> Master</span> <span class="menu-arrow"></span></a>
                        <ul class="list-unstyled" style="display:{{ request()->routeIs('city.*') || request()->routeIs('state.*') || request()->routeIs('session.*') ? 'block' : 'none' }}">
                            <li class="{{ request()->routeIs('state.*') ? 'active' : '' }}">
                                <a href="{{ route('state.index') }}"><span>State</span></a>
                            </li>
                            <li class="{{ request()->routeIs('city.*') ? 'active' : '' }}">
                                <a href="{{ route('city.index') }}"><span>City</span></a>
                            </li>
                            <li class="{{ request()->routeIs('session.*') ? 'active' : '' }}">
                                <a href="{{ route('session.index') }}"><span>Session</span></a>
                            </li>
                        </ul>
                    </li>
                    <li
                        class="submenu {{ request()->routeIs('school.*') || request()->routeIs('subject.*') || request()->routeIs('class*') || request()->routeIs('section.*') ? 'active nav-expanded' : '' }} ">
                        <a href="#"><img src="{{ url('/latest_assets/img/sidebar/icon-1.png') }}"
                            alt="icon" />
                            <span>School Management</span><span class="menu-arrow"></span>
                        </a>
                        <ul class="list-unstyled" style="display: {{ request()->routeIs('school.*') || request()->routeIs('subject.*') || request()->routeIs('class*') || request()->routeIs('section.*') ? 'block' : 'none' }}">

                            <li class="{{ request()->routeIs('school.*') ? 'active' : '' }}">
                                <a href="{{ route('school.index') }}">
                                    <span>School</span>
                                </a>
                            </li>
                            <li class="{{ request()->routeIs('class.*') ? 'active' : '' }}">
                                <a href="{{ route('class.index') }}">
                                    <span> Class</span>
                                </a>
                            </li>

                            <li class="{{ request()->routeIs('section.*') ? 'active' : '' }}">
                                <a href="{{ route('section.index') }}">
                                    <span> Section</span>
                                </a>
                            </li>
                            <li class="{{ request()->routeIs('subject.*') ? 'active' : '' }}">
                                <a href="{{ route('subject.index') }}">
                                    <span> Subject</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="#">
                                    <span>School Admin
                                        Permission</span>
                                </a>
                            </li>

                        </ul>
                    </li>
                    <li
                        class="submenu {{ request()->routeIs('feestype.*') || request()->routeIs('installment.*') ? 'active nav-expanded' : '' }} ">
                        <a href="#"><img src="{{ url('/latest_assets/img/sidebar/icon-1.png') }}"
                            alt="icon" />
                            <span>Fees Management</span><span class="menu-arrow"></span>
                        </a>
                        <ul class="list-unstyled" style="display: {{ request()->routeIs('feestype.*') || request()->routeIs('installment.*') ? 'block' : 'none' }}">

                            <li class="{{ request()->routeIs('feestype.*') ? 'active' : '' }}">
                                <a href="{{ route('feestype.index') }}">
                                    <span> Fees type</span>
                                </a>
                            </li>


                            <li class="{{ request()->routeIs('installment.*') ? 'active' : '' }}">
                                <a href="{{ route('installment.index') }}">
                                    <span> Installments</span>
                                </a>
                            </li>
                        </ul>

                    </li>
                @endif

                @if (Auth()->user()->role_id == 2)
                    <!-----School Management----->
                    <li
                        class="submenu {{ request()->routeIs('student.*') || request()->routeIs('school.class.*') || request()->routeIs('school.section.*') || request()->routeIs('subjects.*') || request()->routeIs('bus.*') || request()->routeIs('bus-route.*') || request()->routeIs('hostel.*') ? 'active nav-expanded' : '' }} ">
                        <a href="#"><img src="{{ url('/latest_assets/img/sidebar/icon-3.png') }}"
                            alt="icon" />
                            <span>School Management</span><span class="menu-arrow"></span>
                        </a>
                        <ul class="list-unstyled" style="display: {{ request()->routeIs('student.*') || request()->routeIs('school.class.*') || request()->routeIs('school.section.*') || request()->routeIs('subjects.*') || request()->routeIs('bus.*') || request()->routeIs('bus-route.*') || request()->routeIs('hostel.*') ? 'block' : 'none' }}">
                            @hasPermission('student.index')
                                <li class="{{ request()->routeIs('student.*') ? 'active' : '' }}">
                                    <a href="{{ route('student.index') }}">
                                        <span>Student</span>
                                    </a>
                                </li>
                            @endhasPermission
                            @hasPermission('school.class.index')
                                <li class="{{ request()->routeIs('school.class.*') ? 'active' : '' }}">
                                    <a href="{{ route('school.class.index') }}">
                                        <span> Class</span>
                                    </a>
                                </li>
                            @endhasPermission
                            @hasPermission('school.section.index')
                                <li class="{{ request()->routeIs('school.section.*') ? 'active' : '' }}">
                                    <a href="{{ route('school.section.index') }}">
                                        <span> Section</span>
                                    </a>
                                </li>
                            @endhasPermission
                            @hasPermission('subjects.index')
                                <li class="{{ request()->routeIs('subjects.*') ? 'active' : '' }}">
                                    <a href="{{ route('subjects.index') }}">
                                        <span> Subject</span>
                                    </a>
                                </li>
                            @endhasPermission
                            @hasPermission('bus.index')
                                <li class="{{ request()->routeIs('bus.*') ? 'active' : '' }}">
                                    <a href="{{ route('bus.index') }}">
                                        <span> Bus</span>
                                    </a>
                                </li>
                            @endhasPermission
                            @hasPermission('bus-route.index')
                                <li class="{{ request()->routeIs('bus-route.*') ? 'active' : '' }}">
                                    <a href="{{ route('bus-route.index') }}">
                                        <span> Bus Route</span>
                                    </a>
                                </li>
                            @endhasPermission
                            @hasPermission('hostel.index')
                                <li class="{{ request()->routeIs('hostel.*') ? 'active' : '' }}">
                                    <a href="{{ route('hostel.index') }}">
                                        <span> Hostel</span>
                                    </a>
                                </li>
                            @endhasPermission

                        </ul>
                    </li>

                    <!-----Fees Management----->
                    <li
                        class="submenu {{ request()->routeIs('fees.*') || request()->routeIs('fees-collection.*') ? 'active nav-expanded' : '' }} ">
                        <a href="#"><img src="{{ url('/latest_assets/img/sidebar/icon-4.png') }}"
                            alt="icon" />
                            <span>Fees Management</span><span class="menu-arrow"></span>
                        </a>
                        <ul class="list-unstyled" style="display: {{ request()->routeIs('fees.*') || request()->routeIs('fees-collection.*') ? 'block' : 'none' }}">
                            @hasPermission('fees.index')
                                <li class="{{ request()->routeIs('fees.*') ? 'active' : '' }}">
                                    <a href="{{ route('fees.index') }}">
                                        <span>Assign Fees &amp; Installment</span>
                                    </a>
                                </li>
                            @endhasPermission

                            <li class="">
                                <a href="#">
                                    <span> Discount</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="#">
                                    <span> Delay Fees
                                        Fine</span>
                                </a>
                            </li>
                            @hasPermission('fees-collection.index')
                                <li class="{{ request()->routeIs('fees-collection.*') ? 'active' : '' }}">
                                    <a href="{{ route('fees-collection.index') }}">
                                        <span> Collect
                                            Fees</span>
                                    </a>
                                </li>
                            @endhasPermission

                        </ul>
                    </li>


                    <!-----Teacher Management----->
                    <li
                        class="submenu {{ request()->routeIs('teacher.*') || request()->routeIs('homework.*') ? 'active nav-expanded' : '' }}">
                        <a href="#"><img src="{{ url('/latest_assets/img/sidebar/icon-2.png') }}"
                            alt="icon" />
                            <span>Teacher Management</span><span class="menu-arrow"></span>
                        </a>
                        <ul class="list-unstyled" style="display: {{ request()->routeIs('teacher.*') || request()->routeIs('homework.*') ? 'block' : 'none' }}">
                            @hasPermission('teacher.index')
                                <li class="{{ request()->routeIs('teacher.*') ? 'active' : '' }}">
                                    <a href="{{ route('teacher.index') }}">
                                        <span>Manage Staff</span>
                                    </a>
                                </li>
                            @endhasPermission

                            <li class="">
                                <a href="#">
                                    <span> Staff Role</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="#">
                                    <span> Staff
                                        Attendence</span>
                                </a>
                            </li>
                            @hasPermission('homework.index')
                                <li class="{{ request()->routeIs('homework.*') ? 'active' : '' }}">
                                    <a href="{{ route('homework.index') }}">
                                        <span>Homework</span>
                                    </a>
                                </li>
                            @endhasPermission

                        </ul>
                    </li>
                    <!-----Alert Management----->
                    <li
                        class="submenu ">
                        <a href="#"><img src="{{ url('/latest_assets/img/sidebar/icon-9.png') }}"
                            alt="icon" />
                            <span>Alert Management</span><span class="menu-arrow"></span>
                        </a>
                        <ul class="list-unstyled" style="display:{{ request()->routeIs('notice-board-template.*') || request()->routeIs('notice-boards.*') ? 'block' : 'none' }}">
                            {{-- @hasPermission("student.index") --}}
                            <li class="">
                                <a href="#">
                                    <span>Suvichar</span>
                                </a>
                            </li>
                            {{-- @endhasPermission --}}
                            @hasPermission('notice-board-template.index')
                                <li class="{{ request()->routeIs('notice-board-template.*') ? 'active' : '' }}">
                                    <a href="{{ route('notice-board-template.index') }}">
                                        <span>Notice Board Templates</span>
                                    </a>
                                </li>
                            @endhasPermission
                            @hasPermission('notice-boards.index')
                                <li class="{{ request()->routeIs('notice-boards.*') ? 'active' : '' }}">
                                    <a href="{{ route('notice-boards.index') }}">
                                        <span>Notice Board/Circuler</span>
                                    </a>
                                </li>
                            @endhasPermission

                            <li class="">
                                <a href="#">
                                    <span>Remark To
                                        Student</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="#">
                                    <span>App Releted
                                        Alert</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif
                
        </div>
    </div>
</div>
