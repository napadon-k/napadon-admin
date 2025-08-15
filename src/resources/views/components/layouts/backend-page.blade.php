<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8" />
        <title>{{ $title ?? 'Page Title' }}</title>
        <meta name="viewport"       content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
        <meta name="description"    content="" />
        <meta name="author"         content="" />

        <!-- ================== BEGIN core-css ================== -->
        <link rel="stylesheet" href="{{ asset('vendor/napadon/admin/css/vendor.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('vendor/napadon/admin/css/default/app.min.css') }}" />
        <!-- ================== END core-css ================== -->

        @vite('vendor/napadon/admin/src/resources/css/app.sass')

        <style>
            .app-sidebar .menu .menu-profile .menu-profile-cover {
                background-image: url('{{ asset('vendor/napadon/admin/img-admin/default-cover.jpg') }}')
            }
        </style>

    </head>
    <body>

        <!-- BEGIN #loader -->
        <div id="loader" class="app-loader">
            <span class="spinner"></span>
        </div>
        <!-- END #loader -->

        <div id="app" class="app app-header-fixed app-sidebar-fixed">
            <!-- BEGIN #header -->
            <div id="header" class="app-header">
                <!-- BEGIN navbar-header -->
                <div class="navbar-header">
                    <a href="{{ route('dashboard') }}" class="navbar-brand">
                        <img src="{{ config('napadon-admin.app_icon') }}" class="me-2" />
                        {!! config('napadon-admin.app_name_format_b') !!}
                    </a>
                    <button type="button" class="navbar-mobile-toggler" data-toggle="app-sidebar-mobile">
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                </div>
                <!-- END navbar-header -->
                <!-- BEGIN header-nav -->
                <div class="navbar-nav">
                    <div class="navbar-item navbar-form">
                        <form action="" method="POST" name="search">
                            <div class="form-group">
                                <input type="text" class="form-control" placeholder="Enter keyword" />
                                <button type="submit" class="btn btn-search"><i class="fa fa-search"></i></button>
                            </div>
                        </form>
                    </div>
                    <div class="navbar-item dropdown">
                        <a href="#" data-bs-toggle="dropdown" class="navbar-link dropdown-toggle icon">
                            <i class="fa fa-bell"></i>
                            <span class="badge">5</span>
                        </a>
                        <div class="dropdown-menu media-list dropdown-menu-end">
                            <div class="dropdown-header">NOTIFICATIONS (5)</div>
                            <a href="javascript:;" class="dropdown-item media">
                                <div class="media-left">
                                    <i class="fa fa-bug media-object bg-gray-500"></i>
                                </div>
                                <div class="media-body">
                                    <h6 class="media-heading">Server Error Reports <i class="fa fa-exclamation-circle text-danger"></i></h6>
                                    <div class="text-muted fs-10px">3 minutes ago</div>
                                </div>
                            </a>
                            <a href="javascript:;" class="dropdown-item media">
                                <div class="media-left">
                                    <img src="../assets/img/user/user-1.jpg" class="media-object" alt="" />
                                    <i class="fab fa-facebook-messenger text-blue media-object-icon"></i>
                                </div>
                                <div class="media-body">
                                    <h6 class="media-heading">John Smith</h6>
                                    <p>Quisque pulvinar tellus sit amet sem scelerisque tincidunt.</p>
                                    <div class="text-muted fs-10px">25 minutes ago</div>
                                </div>
                            </a>
                            <a href="javascript:;" class="dropdown-item media">
                                <div class="media-left">
                                    <img src="../assets/img/user/user-2.jpg" class="media-object" alt="" />
                                    <i class="fab fa-facebook-messenger text-blue media-object-icon"></i>
                                </div>
                                <div class="media-body">
                                    <h6 class="media-heading">Olivia</h6>
                                    <p>Quisque pulvinar tellus sit amet sem scelerisque tincidunt.</p>
                                    <div class="text-muted fs-10px">35 minutes ago</div>
                                </div>
                            </a>
                            <a href="javascript:;" class="dropdown-item media">
                                <div class="media-left">
                                    <i class="fa fa-plus media-object bg-gray-500"></i>
                                </div>
                                <div class="media-body">
                                    <h6 class="media-heading"> New User Registered</h6>
                                    <div class="text-muted fs-10px">1 hour ago</div>
                                </div>
                            </a>
                            <a href="javascript:;" class="dropdown-item media">
                                <div class="media-left">
                                    <i class="fa fa-envelope media-object bg-gray-500"></i>
                                    <i class="fab fa-google text-warning media-object-icon fs-14px"></i>
                                </div>
                                <div class="media-body">
                                    <h6 class="media-heading"> New Email From John</h6>
                                    <div class="text-muted fs-10px">2 hour ago</div>
                                </div>
                            </a>
                            <div class="dropdown-footer text-center">
                                <a href="javascript:;" class="text-decoration-none">View more</a>
                            </div>
                        </div>
                    </div>

                    <div class="navbar-item navbar-user dropdown">
                        <livewire:is :component="config('napadon-admin.livewire_components.user-navbar-profile')" />
                    </div>
                </div>
                <!-- END header-nav -->
            </div>
            <!-- END #header -->

            <!-- BEGIN #sidebar -->
            <div id="sidebar" class="app-sidebar" data-bs-theme="dark">
                <!-- BEGIN scrollbar -->
                <div class="app-sidebar-content" data-scrollbar="true" data-height="100%">
                    <!-- BEGIN menu -->
                    <div class="menu">
                        <livewire:is :component="config('napadon-admin.livewire_components.user-sidebar-profile')" />
                        <div id="appSidebarProfileMenu" class="collapse">
                            <div class="menu-item pt-5px">
                                <a href="javascript:;" class="menu-link">
                                    <div class="menu-icon"><i class="fa fa-cog"></i></div>
                                    <div class="menu-text">Settings</div>
                                </a>
                            </div>
                            <div class="menu-item">
                                <a href="javascript:;" class="menu-link">
                                    <div class="menu-icon"><i class="fa fa-pencil-alt"></i></div>
                                    <div class="menu-text"> Send Feedback</div>
                                </a>
                            </div>
                            <div class="menu-item pb-5px">
                                <a href="javascript:;" class="menu-link">
                                    <div class="menu-icon"><i class="fa fa-question-circle"></i></div>
                                    <div class="menu-text"> Helps</div>
                                </a>
                            </div>
                            <div class="menu-divider m-0"></div>
                        </div>
                        @foreach (config('napadon-admin.sidebar_menu_components') as $componentName)
                            <x-dynamic-component :component="$componentName" pageName="{{ $pageName ?? '' }}" />
                        @endforeach

                        <!-- BEGIN minify-button -->
                        <div class="menu-item d-flex">
                            <a href="javascript:;" class="app-sidebar-minify-btn ms-auto d-flex align-items-center text-decoration-none" data-toggle="app-sidebar-minify"><i class="fa fa-angle-double-left"></i></a>
                        </div>
                        <!-- END minify-button -->
                    </div>
                    <!-- END menu -->
                </div>
                <!-- END scrollbar -->
            </div>
            <div class="app-sidebar-bg" data-bs-theme="dark"></div>
            <div class="app-sidebar-mobile-backdrop"><a href="#" data-dismiss="app-sidebar-mobile" class="stretched-link"></a></div>
            <!-- END #sidebar -->

            <div id="content" class="app-content p-3">
                {{ $slot }}
            </div>

            <!-- BEGIN theme-panel -->
            <div class="theme-panel">
                <a href="javascript:;" data-toggle="theme-panel-expand" class="theme-collapse-btn"><i class="fa fa-cog"></i></a>
                <div class="theme-panel-content" data-scrollbar="true" data-height="100%">
                    <h5>App Settings</h5>

                    <div class="theme-panel-divider"></div>

                    <div class="row mt-10px">
                        <div class="col-8 control-label text-body fw-bold">
                            <div>Dark Mode</div>
                            <div class="lh-14">
                                <small class="text-body opacity-50">
                                    Adjust the appearance to reduce glare and give your eyes a break.
                                </small>
                            </div>
                        </div>
                        <div class="col-4 d-flex">
                            <div class="form-check form-switch ms-auto mb-0">
                                <input type="checkbox" class="form-check-input" name="app-theme-dark-mode" id="appThemeDarkMode" value="1" />
                                <label class="form-check-label" for="appThemeDarkMode">&nbsp;</label>
                            </div>
                        </div>
                    </div>

                    <div class="theme-panel-divider"></div>

                    <a href="https://seantheme.com/color-admin/documentation/" class="btn btn-dark d-block w-100 rounded-pill mb-10px fs-14px" style="font-weight: 500;" target="_blank">คู่มือการใช้งาน</a>
                    <a href="javascript:;" class="btn btn-default d-block w-100 rounded-pill" data-toggle="reset-local-storage"><b>Reset Local Storage</b></a>
                </div>
            </div>
            <!-- END theme-panel -->
            <!-- BEGIN scroll-top-btn -->
            <a href="javascript:;" class="btn btn-icon btn-circle btn-theme btn-scroll-to-top" data-toggle="scroll-to-top"><i class="fa fa-angle-up"></i></a>
            <!-- END scroll-top-btn -->
        </div>

        @stack('modal')

        <!-- ================== BEGIN core-js ================== -->
        <script src="{{ asset('vendor/napadon/admin/js/vendor.min.js') }}"></script>
        <script src="{{ asset('vendor/napadon/admin/js/app.min.js') }}"></script>
        <!-- ================== END core-js ================== -->

        <script src="{{ asset('vendor/napadon/admin/plugins/sweetalert/dist/sweetalert.min.js') }}"></script>

        @vite('vendor/napadon/admin/src/resources/js/app.js')

    </body>
</html>
