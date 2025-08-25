<div class="sidebar-wrapper">
    <div id="sidebarEffect">
        <canvas width="1536" height="386"></canvas>
    </div>
    <div>
        <div class="logo-wrapper logo-wrapper-center">
            <a href="{!! route('admin.dashboard') !!}" data-bs-original-title="" title="">
                <img class="img-fluid for-white" src="{!! asset('assets/images/logo/logo.png') !!}" alt="logo">
            </a>
            <div class="back-btn">
                <i class="fa fa-angle-left"></i>
            </div>
            <!-- <div class="toggle-sidebar" checked="checked">
                <i class="ri-apps-line status_toggle middle sidebar-toggle"></i>
            </div> -->
        </div>
        <div class="logo-icon-wrapper">
            <a href="{!! route('admin.dashboard') !!}" data-bs-original-title="" title="">
                <img class="img-fluid main-logo main-white" src="{!! asset('assets/images/logo/logo.png') !!}" alt="logo">
                <img class="img-fluid main-logo main-dark" src="{!! asset('assets/images/logo/logo.png') !!}" alt="logo">
            </a>
        </div>
        <nav class="sidebar-main">
            <div class="left-arrow disabled" id="left-arrow">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="feather feather-arrow-left">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
            </div>

            <div id="sidebar-menu">
                <ul class="sidebar-links" id="simple-bar">
                    <li class="back-btn"></li>

                    <li class="sidebar-list">
                        <a class="sidebar-link sidebar-title link-nav" href="{!! route('admin.dashboard') !!}"
                            data-bs-original-title="" title="">
                            <!-- <i class="ri-home-line"></i> -->
                            <img src="{!! asset('assets/images/sidebar/dashboard.svg') !!}" alt="dashboard" class="w-20">
                            <span>{!! __('dashboard.dashboard') !!}</span>
                            <div class="according-menu"><i class="ri-arrow-right-s-line"></i></div>
                        </a>
                    </li>
                    <li class="sidebar-list">
                        <a class="sidebar-link sidebar-title link-nav" href="{!! route('visits.index') !!}"
                            data-bs-original-title="" title="">
                            <!-- <i class="ri-home-line"></i> -->
                            <img src="{!! asset('assets/images/sidebar/category.svg') !!}" alt="bonds" class="w-20">
                            <span>List of visits</span>
                            <div class="according-menu"><i class="ri-arrow-right-s-line"></i></div>
                        </a>
                    </li>
                    @if (auth()->user()->hasPermission(2))
                        <li class="sidebar-list">
                            <a class="linear-icon-link sidebar-link sidebar-title" href="javascript:void(0)"
                                data-bs-original-title="" title="">
                                <img src="{!! asset('assets/images/sidebar/dashboard.svg') !!}" alt="clients" class="w-20">
                                <span>New Visit</span>
                                <div class="according-menu"><i class="ri-arrow-right-s-line"></i></div>
                            </a>
                            <ul class="sidebar-submenu" style="display: none;">
                                <li>
                                    <a href="{!! route('visits.create', ['type' => 1]) !!}" data-bs-original-title="" title="">IN</a>
                                </li>

                                <li>
                                    <a href="{!! route('visits.create', ['type' => 2]) !!}" data-bs-original-title="" title="">OUT</a>
                                </li>
                            </ul>
                        </li>
                    @endif
                    @if (auth()->user()->hasPermission(4))
                        <li class="sidebar-list">
                            <a class="sidebar-link sidebar-title link-nav" href="{!! route('users.index') !!}"
                                data-bs-original-title="" title="">
                                <!-- <i class="ri-home-line"></i> -->
                                <img src="{!! asset('assets/images/sidebar/customer.svg') !!}" alt="Leads" class="w-20">
                                <span>Users</span>
                                <div class="according-menu"><i class="ri-arrow-right-s-line"></i></div>
                            </a>
                        </li>
                    @endif
                </ul>
            </div>

            <div class="right-arrow" id="right-arrow">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" class="feather feather-arrow-right">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
            </div>
        </nav>
    </div>
</div>
