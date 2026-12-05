@php
    $ruteAktif = request()->route()?->getName();
    $halaman = [
        'beranda' => ['Dashboard', 'Ringkasan', 'Utama'],
        'playstation' => ['Playstation', 'Inventaris unit', 'Utama'],
        'transaksi' => ['Transaksi', 'Riwayat & konfirmasi', 'Utama'],
        'jadwal' => ['Jadwal Unit', 'Ketersediaan slot', 'Utama'],
        'katalog' => ['Katalog', 'Tampilan publik', 'Utama'],
        'laporan' => ['Laporan Transaksi', 'Rekap pendapatan', 'Administrasi'],
        'users' => ['User', 'Manajemen akun', 'Administrasi'],
        'pengaturan' => ['Pengaturan Brand', 'Identitas usaha', 'Administrasi'],
        'menu' => ['Menu', 'Menu & stok', 'Operasional'],
        'pesanan' => ['Pesanan', 'Antrean pesanan', 'Operasional'],
    ];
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
            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown" aria-label="Pesan">
                <i class="fa fa-envelope me-lg-2" aria-hidden="true"></i>
                <span class="d-none d-lg-inline-flex">Message</span>
            </a>
            <div class="dropdown-menu dropdown-menu-end m-0">
                <a href="#" class="dropdown-item">
                    <div class="app-msg-item">
                        <span class="app-avatar app-avatar-sm" aria-hidden="true">JD</span>
                        <div class="app-msg-copy">
                            <h6>Jhon send you a message</h6>
                            <small>15 minutes ago</small>
                        </div>
                    </div>
                </a>
                <hr class="dropdown-divider">
                <a href="#" class="dropdown-item">
                    <div class="app-msg-item">
                        <span class="app-avatar app-avatar-sm" aria-hidden="true">SA</span>
                        <div class="app-msg-copy">
                            <h6>Sarah send you a message</h6>
                            <small>28 minutes ago</small>
                        </div>
                    </div>
                </a>
                <hr class="dropdown-divider">
                <a href="#" class="dropdown-item">
                    <div class="app-msg-item">
                        <span class="app-avatar app-avatar-sm" aria-hidden="true">MP</span>
                        <div class="app-msg-copy">
                            <h6>Michael send you a message</h6>
                            <small>1 hour ago</small>
                        </div>
                    </div>
                </a>
                <hr class="dropdown-divider">
                <a href="#" class="dropdown-item text-center">See all message</a>
            </div>
        </div>

        <div class="nav-item dropdown">
            <a href="#" class="nav-link dropdown-toggle app-user-trigger" data-bs-toggle="dropdown" aria-label="Menu pengguna">
                <span class="app-avatar" aria-hidden="true">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>
                <span class="d-none d-lg-inline-flex app-user-meta">
                    <span class="app-user-name">{{ auth()->user()->name }}</span>
                    <span class="app-user-role">{{ auth()->user()->role }}</span>
                </span>
            </a>
            <div class="dropdown-menu dropdown-menu-end m-0">
                <a href="{{ route('landing') }}" class="dropdown-item"><i class="fa fa-external-link-alt" aria-hidden="true"></i>Lihat Landing Page</a>
                @if (auth()->user()->role === 'kasir')
                    <a href="{{ route('pengaturan') }}" class="dropdown-item"><i class="fa fa-image" aria-hidden="true"></i>Pengaturan Brand</a>
                @endif
                <a href="#" class="dropdown-item"><i class="fa fa-user" aria-hidden="true"></i>My Profile</a>
                <a href="#" class="dropdown-item"><i class="fa fa-cog" aria-hidden="true"></i>Settings</a>
                <hr class="dropdown-divider">
                <a href="{{ route('login.keluar') }}" class="dropdown-item"><i class="fa fa-sign-out-alt" aria-hidden="true"></i>Log Out</a>
            </div>
        </div>
    </div>
</nav>
