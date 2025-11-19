<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Sistem Absensi</title>

    {{-- ======================= --}}
    {{-- SB ADMIN 2 STYLES --}}
    {{-- ======================= --}}
    <link href="{{ asset('sb-admin/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('sb-admin/css/sb-admin-2.min.css') }}" rel="stylesheet">

    {{-- Optional custom CSS --}}
    <style>
        body { font-family: 'Nunito', sans-serif; }
        .sidebar .nav-item .nav-link span { font-size: 0.95rem; }
    </style>
</head>

<body id="page-top">

    {{-- ======================= --}}
    {{-- PAGE WRAPPER --}}
    {{-- ======================= --}}
    <div id="wrapper">

        {{-- Sidebar --}}
        @include('layouts.sidebar')

        {{-- Content Wrapper --}}
        <div id="content-wrapper" class="d-flex flex-column">

            {{-- Main Content --}}
            <div id="content">

                {{-- Topbar --}}
                @include('layouts.navbar')

                {{-- Page Content --}}
                <div class="container-fluid py-4">
                    @yield('content')
                </div>
            </div>

            {{-- Footer --}}
            @include('layouts.footer')

        </div>
    </div>

    {{-- Scroll to Top Button--}}
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    {{-- ======================= --}}
    {{-- JAVASCRIPT ASSETS --}}
    {{-- ======================= --}}

    {{-- jQuery --}}
    <script src="{{ asset('sb-admin/vendor/jquery/jquery.min.js') }}"></script>

    {{-- Bootstrap Bundle (with Popper) --}}
    <script src="{{ asset('sb-admin/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    {{-- jQuery Easing --}}
    <script src="{{ asset('sb-admin/vendor/jquery-easing/jquery.easing.min.js') }}"></script>

    {{-- SB Admin Core Script --}}
    <script src="{{ asset('sb-admin/js/sb-admin-2.min.js') }}"></script>

    {{-- Optional custom JS for pages --}}
    @stack('scripts')
</body>
</html>
