<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>@yield('title')</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicon -->
    @php($brandFavicon = \App\Support\Branding::logoUrl())
    <link href="{{ $brandFavicon ?: asset('assets/img/favicon.ico') }}" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="{{ asset ('assets/lib/owlcarousel/assets/owl.carousel.min.css')}}" rel="stylesheet">
    <link href="{{ asset ('assets/lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css')}}" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset ('assets/css/bootstrap.min.css')}}" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{ asset ('assets/css/style.css')}}" rel="stylesheet">
    @include('layout.animasi-head')
    @livewireStyles

    <!-- Dashboard theme (dark monochrome, loaded last so it wins over legacy light theme) -->
    <link href="{{ asset('assets/css/dashboard.css') }}?v=1" rel="stylesheet">
    <link href="{{ asset('assets/css/dashboard-modal.css') }}" rel="stylesheet">
</head>

<body class="app-body">
    <a href="#main-content" class="app-skip-link">Lewati ke konten utama</a>

    <div class="app-shell position-relative d-flex p-0">
        <!-- Sidebar Start -->
        @include('layout.sidebar')
        <!-- Sidebar End -->

        <!-- Mobile sidebar backdrop -->
        <div class="app-sidebar-backdrop" id="sidebarBackdrop" aria-hidden="true"></div>

        <!-- Content Start -->
        <div class="content">
            <!-- Navbar Start -->
            @include('layout.navbar')
            <!-- Navbar End -->

            <!-- Page Content Start -->
            <main id="main-content" class="app-main" tabindex="-1">
                @yield('content')
            </main>
            <!-- Page Content End -->

            <!-- Footer Start -->
            @include('layout.footer')
            <!-- Footer End -->
        </div>
        <!-- Content End -->

        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top" aria-label="Kembali ke atas"><i class="bi bi-arrow-up"></i></a>
    </div>

    @if (session('login_success'))
        <div class="app-toast" id="appToast" role="status" aria-live="polite" data-autohide="5200">
            <span class="app-toast-icon" aria-hidden="true"><i class="fa fa-check"></i></span>
            <span class="app-toast-copy">
                <strong>Login berhasil</strong>
                <span>{{ session('login_success') }}</span>
            </span>
            <button type="button" class="app-toast-close" aria-label="Tutup notifikasi">
                <i class="fa fa-times" aria-hidden="true"></i>
            </button>
        </div>
    @endif

    <!-- Page navigation skeleton (covers the content while a link loads) -->
    @include('layout.nav-skeleton')

    <!-- Thin progress bar for Livewire requests -->
    <div class="app-progress" id="appProgress" aria-hidden="true"><span></span></div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset ('assets/lib/chart/chart.min.js')}}"></script>
    <script src="{{ asset ('assets/lib/easing/easing.min.js')}}"></script>
    <script src="{{ asset ('assets/lib/waypoints/waypoints.min.js')}}"></script>
    <script src="{{ asset ('assets/lib/owlcarousel/owl.carousel.min.js')}}"></script>
    <script src="{{ asset ('assets/lib/tempusdominus/js/moment.min.js')}}"></script>
    <script src="{{ asset ('assets/lib/tempusdominus/js/moment-timezone.min.js')}}"></script>
    <script src="{{ asset ('assets/lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js')}}"></script>

    <!-- Template Javascript -->
    <script src="{{ asset ('assets/js/main.js')}}"></script>
    @include('layout.animasi-scripts')
    @livewireScripts

    <!-- Dashboard interactions -->
    <script src="{{ asset('assets/js/dashboard.js') }}?v=1"></script>
</body>

</html>
