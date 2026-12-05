@php
    $brandLogo = \App\Support\Branding::logoUrl();
    $namaUsaha = config('psone.nama_usaha');
    $ruteAktif = request()->route()?->getName();
@endphp
<aside class="sidebar" id="appSidebar" aria-label="Navigasi utama">
    <div class="app-sidebar-inner">
        <div class="app-sidebar-head">
            <a href="{{ route('beranda') }}" class="app-brand" aria-label="{{ $namaUsaha }} - Dashboard">
                <span class="app-brand-mark">
                    @if ($brandLogo)
                        <img src="{{ $brandLogo }}" alt="Logo {{ $namaUsaha }}">
                    @else
                        {{ strtoupper(substr($namaUsaha, 0, 1)) }}
                    @endif
                </span>
                <span class="app-brand-text">
                    <span class="app-brand-name">{{ $namaUsaha }}</span>
                    <span class="app-brand-sub">Control Panel</span>
                </span>
            </a>
            <button type="button" class="app-sidebar-close sidebar-toggler d-lg-none" aria-label="Tutup navigasi">
                <i class="fa fa-times" aria-hidden="true"></i>
            </button>
        </div>

        <nav class="app-sidebar-nav">
            <p class="app-nav-label">Menu Utama</p>
            <a href="{{ route('beranda') }}" class="app-nav-link {{ $ruteAktif == 'beranda' ? 'active' : '' }}" @if ($ruteAktif == 'beranda') aria-current="page" @endif>
                <i class="fa fa-tachometer-alt" aria-hidden="true"></i><span>Dashboard</span>
            </a>
            <a href="{{ route('playstation') }}" class="app-nav-link {{ $ruteAktif == 'playstation' ? 'active' : '' }}" @if ($ruteAktif == 'playstation') aria-current="page" @endif>
                <i class="fa fa-gamepad" aria-hidden="true"></i><span>Playstation</span>
            </a>
            <a href="{{ route('transaksi') }}" class="app-nav-link {{ $ruteAktif == 'transaksi' ? 'active' : '' }}" @if ($ruteAktif == 'transaksi') aria-current="page" @endif>
                <i class="fa fa-shopping-cart" aria-hidden="true"></i><span>Transaksi</span>
                @php($menungguKonfirmasi = \App\Models\Transaksi::where('status', 'proses')->count())
                @if ($menungguKonfirmasi > 0)
                    <span class="badge bg-danger ms-2">{{ $menungguKonfirmasi }}</span>
                @endif
            </a>
            <a href="{{ route('jadwal') }}" class="app-nav-link {{ $ruteAktif == 'jadwal' ? 'active' : '' }}" @if ($ruteAktif == 'jadwal') aria-current="page" @endif>
                <i class="fa fa-calendar-alt" aria-hidden="true"></i><span>Jadwal Unit</span>
            </a>
            <a href="{{ route('katalog') }}" class="app-nav-link {{ $ruteAktif == 'katalog' ? 'active' : '' }}" @if ($ruteAktif == 'katalog') aria-current="page" @endif>
                <i class="fa fa-tags" aria-hidden="true"></i><span>Katalog</span>
            </a>

            @if (auth()->user()->role === 'kasir')
                <p class="app-nav-label">Administrasi</p>
                <a href="{{ route('laporan') }}" class="app-nav-link {{ $ruteAktif == 'laporan' ? 'active' : '' }}" @if ($ruteAktif == 'laporan') aria-current="page" @endif>
                    <i class="fa fa-file-invoice-dollar" aria-hidden="true"></i><span>Laporan Transaksi</span>
                </a>
                <a href="{{ route('users') }}" class="app-nav-link {{ $ruteAktif == 'users' ? 'active' : '' }}" @if ($ruteAktif == 'users') aria-current="page" @endif>
                    <i class="fa fa-users" aria-hidden="true"></i><span>User</span>
                </a>
                <a href="{{ route('pengaturan') }}" class="app-nav-link {{ $ruteAktif == 'pengaturan' ? 'active' : '' }}" @if ($ruteAktif == 'pengaturan') aria-current="page" @endif>
                    <i class="fa fa-image" aria-hidden="true"></i><span>Pengaturan Brand</span>
                </a>
            @endif

            <p class="app-nav-label">Operasional</p>
            <a href="{{ route('menu') }}" class="app-nav-link {{ $ruteAktif == 'menu' ? 'active' : '' }}" @if ($ruteAktif == 'menu') aria-current="page" @endif>
                <i class="fa fa-utensils" aria-hidden="true"></i><span>Menu</span>
            </a>
            <a href="{{ route('pesanan') }}" class="app-nav-link {{ $ruteAktif == 'pesanan' ? 'active' : '' }}" @if ($ruteAktif == 'pesanan') aria-current="page" @endif>
                <i class="fa fa-receipt" aria-hidden="true"></i><span>{{ auth()->user()->role === 'kasir' ? 'Pesanan Menu' : 'Pesanan Saya' }}</span>
            </a>
        </nav>

        <div class="app-sidebar-foot">
            <div class="app-sidebar-user">
                <span class="app-avatar app-avatar-sm" aria-hidden="true">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>
                <span class="app-sidebar-user-meta">
                    <span class="app-sidebar-user-name">{{ auth()->user()->name }}</span>
                    <span class="app-sidebar-user-role">{{ auth()->user()->role }}</span>
                </span>
            </div>
            <a href="{{ route('landing') }}" class="app-sidebar-landing">
                <i class="fa fa-external-link-alt" aria-hidden="true"></i><span>Lihat Landing Page</span>
            </a>
        </div>
    </div>
</aside>
