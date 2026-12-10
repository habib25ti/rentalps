@php
    $ruteAktif = request()->route()?->getName();
    $halaman = [
        'beranda' => ['Dashboard', 'Overview', 'Utama'],
        'playstation' => ['Playstation', 'Inventaris ', 'Operasional'],
        'transaksi' => ['Transaksi', 'Riwayat', 'Utama'],
        'jadwal' => ['Jadwal Unit', ' Slot', 'Utama'],
        'katalog' => ['Katalog', 'Produk', 'Utama'],
        'laporan' => ['Laporan Transaksi', 'Rekap pendapatan', 'Administrasi'],
        'users' => ['User', 'Manajemen akun', 'Administrasi'],
        'menu' => ['Menu', 'Stok', 'Operasional'],
        'pesanan' => ['Pesanan', 'Antrean', 'Operasional'],
    ];
    if (auth()->user()->role === 'pelanggan') {
        $halaman['playstation'] = ['Playstation', 'Pilih unit & booking', 'Rental'];
        $halaman['transaksi'] = ['Riwayat Rental', 'Transaksi rental Anda', 'Rental'];
    }
    [$judulHalaman, $deskripsiHalaman, $grupHalaman] = $halaman[$ruteAktif] ?? ['Dashboard', 'Ringkasan', 'Utama'];
@endphp
<nav class="navbar navbar-expand app-navbar bg-white navbar-light sticky-top px-4 py-0">
    <a href="{{ route('beranda') }}" class="navbar-brand d-flex d-lg-none me-3" aria-label="Beranda">
        <span class="app-brand-mark">{{ strtoupper(substr(config('psone.nama_usaha'), 0, 1)) }}</span>
    </a>
    <button type="button" class="sidebar-toggler app-icon-btn flex-shrink-0" aria-label="Buka atau tutup navigasi" aria-controls="appSidebar" aria-expanded="false">
        <i class="fa fa-bars" aria-hidden="true"></i>
    </button>
    <span class="app-page-context">
        <span class="app-page-kicker">{{ $grupHalaman }}</span>
        <span class="app-page-title">{{ $judulHalaman }} · {{ $deskripsiHalaman }}</span>
    </span>
    <form class="navbar-search d-none d-md-flex ms-4" role="search">
        <i class="fa fa-search app-search-icon" aria-hidden="true"></i>
        <input class="form-control" type="search" placeholder="Cari..." aria-label="Pencarian">
    </form>
    <div class="navbar-nav align-items-center ms-auto">


        <div class="nav-item dropdown">
            <a href="#" class="nav-link dropdown-toggle app-user-trigger" data-bs-toggle="dropdown" aria-label="Menu pengguna">
                <span class="app-avatar" aria-hidden="true">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>
                <span class="d-none d-lg-inline-flex app-user-meta">
                    <span class="app-user-name">{{ auth()->user()->name }}</span>
                    <span class="app-user-role">{{ auth()->user()->role }}</span>
                </span>
            </a>
            <div class="dropdown-menu dropdown-menu-end m-0">
                <a href="{{ route('landing') }}" class="dropdown-item"><i class="fa fa-external-link-alt" aria-hidden="true"></i>Landing Page</a>
                <a href="#" class="dropdown-item"><i class="fa fa-user" aria-hidden="true"></i>My Profile</a>
                <a href="#" class="dropdown-item"><i class="fa fa-cog" aria-hidden="true"></i>Settings</a>
                <hr class="dropdown-divider">
                <a href="{{ route('login.keluar') }}" class="dropdown-item"><i class="fa fa-sign-out-alt" aria-hidden="true"></i>Log Out</a>
            </div>
        </div>
    </div>
</nav>
