<!-- Page Header Start-->
<div class="page-header">
            <div class="header-wrapper m-0">
                <div class="header-logo-wrapper p-0">
                    <div class="logo-wrapper">
                        <a href="index.html">
                            <img class="img-fluid main-logo" src="{!! asset('assets/images/logo/logo.png')!!}" alt="logo">
                            <img class="img-fluid white-logo" src="{!! asset('assets/images/logo/logo.png')!!}" alt="logo">
                        </a>
                    </div>
                    <div class="toggle-sidebar">
                        <i class="status_toggle middle sidebar-toggle" data-feather="align-center"></i>
                        <a href="index.html">
                            <img src="{!! asset('assets/images/logo/logo.png')!!}" class="img-fluid" alt="">
                        </a>
                    </div>
                </div>
                <div class="nav-right col-6 pull-right right-header p-0">
                    <ul class="nav-menus mb-0">
                        <li class = "d-none">
                            <div class="mode">
                                <i class="ri-moon-line"></i>
                            </div>
                        </li>
                        <li class="profile-nav onhover-dropdown pe-0 me-0">
                            <div class="media profile-media">
                               @php $authImage = config('constants.DUMMY_USER'); @endphp
                                <img class="user-profile rounded-circle" src="{!! asset($authImage)!!}" alt="">
                                <div class="user-name-hide media-body">
                                    <span>{!! auth()->user()->name !!}</span>
                                    <p class="mb-0 font-roboto">Admin<i class="middle ri-arrow-down-s-line"></i></p>
                                </div>
                            </div>
                            <ul class="profile-dropdown onhover-show-div">                                
                                <li>
                                    <a href="{!! route('admin.profile')!!}">
                                        <i data-feather="users"></i>
                                        <span>{!! __('login.profile')!!}</span>
                                    </a>
                                </li>
                                 <li>
                                    <a href="{!! route('admin.logout')!!}">
                                        <i data-feather="log-out"></i>
                                        <span>{!! __('login.logout')!!}</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- Page Header Ends-->