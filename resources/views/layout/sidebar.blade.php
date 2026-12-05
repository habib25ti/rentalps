@php($brandLogo = \App\Support\Branding::logoUrl())
<div class="sidebar">
    <nav class="navbar bg-light navbar-light">
        <a href="{{ route('beranda') }}" class="navbar-brand">
            <h5 class="text-primary mb-0 d-flex align-items-center">
                @if ($brandLogo)
                    <img src="{{ $brandLogo }}" alt="Logo {{ config('psone.nama_usaha') }}"
                        class="brand-logo" style="object-fit: contain; background: #fff; padding: 3px;">
                @else
                    <span class="brand-logo">{{ strtoupper(substr(config('psone.nama_usaha'), 0, 1)) }}</span>
                @endif
                {{ config('psone.nama_usaha') }}
            </h5>
        </a>
        
        <p class="sidebar-heading">Menu Utama</p>
        <div class="navbar-nav w-100">
            <a href="{{ route('beranda') }}" class="nav-item nav-link {{ request()->route()->getName() == 'beranda' ? 'active' : '' }}">
                <i class="fa fa-tachometer-alt me-2">
                    </i>Dashboard</a>
            <a href="{{ route('playstation') }}" class="nav-item nav-link {{ request()->route()->getName() == 'playstation' ? 'active' : '' }}">
                <i class="fa fa-gamepad me-2">
                    </i>Playstation</a>
            <a href="{{ route('transaksi') }}" class="nav-item nav-link {{ request()->route()->getName() == 'transaksi' ? 'active' : '' }}">
                <i class="fa fa-shopping-cart me-2">
                    </i>Transaksi
                @php($menungguKonfirmasi = \App\Models\Transaksi::where('status', 'proses')->count()) @if ($menungguKonfirmasi > 0)<span class="badge bg-danger ms-2">{{ $menungguKonfirmasi }}</span> @endif</a>
            <a href="{{ route('jadwal') }}" class="nav-item nav-link {{ request()->route()->getName() == 'jadwal' ? 'active' : '' }}">
                <i class="fa fa-calendar-alt me-2">
                    </i>Jadwal Unit</a>
            <a href="{{ route('katalog') }}" class="nav-item nav-link {{ request()->route()->getName() == 'katalog' ? 'active' : '' }}">
                <i class="fa fa-tags me-2">
                    </i>Katalog</a>
            @if (auth()->user()->role === 'kasir')
                <p class="sidebar-heading">Administrasi</p>
                <a href="{{ route('laporan') }}" class="nav-item nav-link {{ request()->route()->getName() == 'laporan' ? 'active' : '' }}">
                    <i class="fa fa-file-invoice-dollar me-2">
                        </i>Laporan Transaksi</a>
                <a href="{{ route('users') }}" class="nav-item nav-link {{ request()->route()->getName() == 'users' ? 'active' : '' }}">
                    <i class="fa fa-users me-2">
                        </i>User</a>
                <a href="{{ route('pengaturan') }}" class="nav-item nav-link {{ request()->route()->getName() == 'pengaturan' ? 'active' : '' }}">
                    <i class="fa fa-image me-2">
                        </i>Pengaturan Brand</a>
            @endif
            <p class="sidebar-heading">Operasional</p>
            <a href="{{ route('menu') }}" class="nav-item nav-link {{ request()->route()->getName() == 'menu' ? 'active' : '' }}">
                <i class="fa fa-utensils me-2">
                    </i>Menu</a>
            <a href="{{ route('pesanan') }}" class="nav-item nav-link {{ request()->route()->getName() == 'pesanan' ? 'active' : '' }}">
                <i class="fa fa-receipt me-2">
                    </i>{{ auth()->user()->role === 'kasir' ? 'Pesanan Menu' : 'Pesanan Saya' }}</a>
        </div>
    </nav>
</div>
