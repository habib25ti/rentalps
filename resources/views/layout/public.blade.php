<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>@yield('title')</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link href="{{ \App\Support\Branding::logoUrl() ?: asset('assets/img/favicon.ico') }}" rel="icon">
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
    @include('layout.animasi-head')
    @livewireStyles
    {{-- Tema monokrom yang sama dengan dashboard; harus dimuat paling akhir --}}
    <link href="{{ asset('assets/css/dashboard.css') }}?v=1" rel="stylesheet">
    <link href="{{ asset('assets/css/public-monokrom.css') }}?v=1" rel="stylesheet">
</head>

<body class="app-body public-body">
    <nav class="navbar navbar-expand navbar-dark public-nav px-4">
        <a href="{{ route('landing') }}" class="navbar-brand fw-bold">
            <i class="fa fa-gamepad me-2"></i>{{ config('psone.nama_usaha') }}
        </a>
        <div class="navbar-nav ms-auto align-items-center">
            <a href="{{ route('landing') }}" class="nav-item nav-link">Beranda</a>
            <a href="{{ route('katalog') }}" class="nav-item nav-link {{ request()->routeIs('katalog') ? 'active' : '' }}">Katalog</a>
            <a href="{{ route('jadwal') }}" class="nav-item nav-link {{ request()->routeIs('jadwal') ? 'active' : '' }}">Jadwal Unit</a>
            <a href="{{ route('login') }}" class="btn btn-sm btn-light ms-2">Login</a>
            <a href="{{ route('register') }}" class="btn btn-sm btn-outline-light ms-2">Daftar</a>
        </div>
    </nav>

    @yield('content')

    <div class="text-center text-muted py-4">&copy; {{ date('Y') }} {{ config('psone.nama_usaha') }}</div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    @include('layout.animasi-scripts')
    @livewireScripts
</body>

</html>
