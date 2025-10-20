<!DOCTYPE html>
<html lang="zxx">
    <head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

		<link rel="stylesheet" href="{{ asset('assets/css/sidebar-menu.css') }}">
		<link rel="stylesheet" href="{{ asset('assets/css/simplebar.css') }}">
		<link rel="stylesheet" href="{{ asset('assets/css/prism.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/quill.snow.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/remixicon.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/swiper-bundle.min.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/jsvectormap.min.css') }}">
		<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
		
		<link rel="icon" type="image/png" href="{{ asset('assets/images/favicon.png') }}">
        
		<title>Fila - Bootstrap 5 Admin Dashboard Template</title>
        <style>
            .only-file-upload .is-dragover {
                border-color: #0d6efd !important;
                background-color: #f0f8ff !important;
            }
        </style>
    </head>
    <body class="bg-body-bg">
        
        <div class="preloader" id="preloader">
            <div class="preloader">
                <div class="waviy position-relative">
                    <span class="d-inline-block">F</span>
                    <span class="d-inline-block">I</span>
                    <span class="d-inline-block">L</span>
                    <span class="d-inline-block">A</span>
                </div>
            </div>
        </div>
        @include('layouts.partials._sidebar')

        <div class="container-fluid">
            <div class="main-content d-flex flex-column">
                
                @include('layouts.partials._header')

                <div class="main-content-container overflow-hidden">
                    @yield('content')
                </div>

                <div class="flex-grow-1"></div>

                @include('layouts.partials._footer')

            </div>
        </div>
        <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
        <script src="{{ asset('assets/js/sidebar-menu.js') }}"></script>
        <script src="{{ asset('assets/js/quill.min.js') }}"></script>
        <script src="{{ asset('assets/js/data-table.js') }}"></script>
        <script src="{{ asset('assets/js/prism.js') }}"></script>
        <script src="{{ asset('assets/js/clipboard.min.js') }}"></script>
        <script src="{{ asset('assets/js/simplebar.min.js') }}"></script>
        <script src="{{ asset('assets/js/apexcharts.min.js') }}"></script>
        <script src="{{ asset('assets/js/echarts.min.js') }}"></script>
        <script src="{{ asset('assets/js/swiper-bundle.min.js') }}"></script>
        <script src="{{ asset('assets/js/fullcalendar.main.js') }}"></script>
        <script src="{{ asset('assets/js/jsvectormap.min.js') }}"></script>
        <script src="{{ asset('assets/js/world-merc.js') }}"></script>
        <script src="{{ asset('assets/js/custom/apexcharts.js') }}"></script>
        <script src="{{ asset('assets/js/custom/echarts.js') }}"></script>
        <script src="{{ asset('assets/js/custom/maps.js') }}"></script>
        <script src="{{ asset('assets/js/custom/custom.js') }}"></script>
    </body>
</html>