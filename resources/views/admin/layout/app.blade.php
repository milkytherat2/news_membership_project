<!DOCTYPE html>
<!--
Jampack
Author: Hencework
Contact: contact@hencework.com
-->
<html lang="en">
<head>
    <!-- Meta Tags -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kelola Berita | Indonesia News Special')</title>
    <meta name="description" content="Halaman pengelolaan berita untuk administrator Indonesia News Special." />
    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('jampack-assets/favicon.ico') }}">
    <link rel="icon" href="{{ asset('jampack-assets/favicon.ico') }}" type="image/x-icon">
    <!-- Data Table CSS -->
    <link href="{{ asset('jampack-assets/vendors/datatables.net-bs5/css/dataTables.bootstrap5.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('jampack-assets/vendors/datatables.net-responsive-bs5/css/responsive.bootstrap5.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- CSS -->
    <link href="{{ asset('jampack-assets/dist/css/style.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('jampack-assets/dist/css/charcoal.css') }}" rel="stylesheet" type="text/css">
</head>
<body>
    <!-- Wrapper -->
    <div class="hk-wrapper" data-layout="vertical" data-layout-style="collapsed" data-menu="light" data-footer="simple" data-hover="active">
        <!-- Top Navbar -->
        <nav class="hk-navbar navbar navbar-expand-xl navbar-light fixed-top">
            <div class="container-fluid">
                <!-- Start Nav -->
                <div class="nav-start-wrap">
                    <button class="btn btn-icon btn-rounded btn-flush-dark flush-soft-hover navbar-toggle d-xl-none" type="button" aria-label="Toggle menu"><span class="icon"><span class="feather-icon"><i data-feather="align-left"></i></span></span></button>
                    <span class="ms-3">{{ auth()->user()->name }}</span>
                </div>
                <!-- /Start Nav -->
                <!-- End Nav -->
                <div class="nav-end-wrap"><ul class="navbar-nav flex-row"><li class="nav-item"><a class="btn btn-icon btn-rounded btn-flush-dark flush-soft-hover" href="{{ route('home') }}" aria-label="Public home"><span class="icon"><span class="feather-icon"><i data-feather="home"></i></span></span></a></li><li class="nav-item"><form action="{{ route('logout') }}" method="POST">@csrf<button type="submit" class="btn btn-link">Logout</button></form></li></ul></div>
                <!-- /End Nav -->
            </div>
        </nav>
        <!-- /Top Navbar -->
        <!-- Vertical Nav -->
        <div class="hk-menu">
            <!-- Brand -->
            <div class="menu-header"><span>
                <a class="navbar-brand" href="{{ route('admin.index') }}">
                     <img class="brand-img img-fluid" src="{{ asset('jampack-assets/dist/img/brand-sm.svg') }}" alt="" />
                     <span class="brand-img">INS</span>
                </a>
                <button class="btn btn-icon btn-rounded btn-flush-dark flush-soft-hover navbar-toggle" type="button" aria-label="Toggle menu"><span class="icon"><span class="feather-icon"><i data-feather="arrow-left"></i></span></span></button>
            </span></div>
            <!-- /Brand -->
            <!-- Main Menu -->
            <div data-simplebar class="nicescroll-bar"><div class="menu-content-wrap">
                <div class="menu-group"><ul class="navbar-nav flex-column"><li class="nav-item"><a class="nav-link" href="{{ route('home') }}"><span class="nav-icon-wrap"><span class="feather-icon"><i data-feather="home"></i></span></span><span class="nav-link-text">Public home</span></a></li></ul></div>
                <div class="menu-gap"></div>
                <div class="menu-group"><div class="nav-header"><span>Apps</span></div><ul class="navbar-nav flex-column"><li class="nav-item active"><a class="nav-link" href="{{ route('admin.index') }}" aria-current="page"><span class="nav-icon-wrap"><span class="feather-icon"><i data-feather="file-text"></i></span></span><span class="nav-link-text">Blog · Posts</span></a></li></ul></div>
            </div></div>
            <!-- /Main Menu -->
        </div>
        <div id="hk_menu_backdrop" class="hk-menu-backdrop"></div>
        <!-- /Vertical Nav -->
        <!-- Main Content -->
        <div class="hk-pg-wrapper pb-0"><div class="hk-pg-body py-0">
            @yield('content')
        </div><!-- /Page Body --></div>
        <!-- /Main Content -->
    </div>
    <!-- /Wrapper -->
    <!-- jQuery -->
    <script src="{{ asset('jampack-assets/vendors/jquery/dist/jquery.min.js') }}"></script>
    <!-- Bootstrap Core JS -->
    <script src="{{ asset('jampack-assets/vendors/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <!-- FeatherIcons JS -->
    <script src="{{ asset('jampack-assets/dist/js/feather.min.js') }}"></script>
    <!-- Fancy Dropdown JS -->
    <script src="{{ asset('jampack-assets/dist/js/dropdown-bootstrap-extended.js') }}"></script>
    <!-- Simplebar JS -->
    <script src="{{ asset('jampack-assets/vendors/simplebar/dist/simplebar.min.js') }}"></script>
    <!-- Data Table JS -->
    <script src="{{ asset('jampack-assets/vendors/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('jampack-assets/vendors/datatables.net-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
    <!-- Init JS -->
    <script src="{{ asset('jampack-assets/dist/js/init.js') }}"></script>
    <!-- Maintenance: omit blog-data.js; it deletes selected demo rows and injects fake bulk actions. -->
</body>
</html>
