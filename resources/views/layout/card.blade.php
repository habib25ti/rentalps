<div class="container-fluid pt-4 px-4">
    <div class="app-page-head">
        <div>
            <span class="app-kicker">Overview</span>
            <h1 class="mt-2 mb-0" data-no-split>Ringkasan operasional</h1>
            <p class="app-page-desc">Pantau unit, transaksi, dan aktivitas rental dari satu tempat.</p>
        </div>
        <div class="app-page-date">
            <i class="fa fa-calendar-day" aria-hidden="true"></i>
            <span>{{ now()->format('d M Y') }}</span>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-sm-6 col-xl-4">
            <div class="stat-card">
                <div class="stat-card-top">
                    <span class="stat-icon"><i class="fa fa-gamepad" aria-hidden="true"></i></span>
                    <span class="stat-label">Playstation</span>
                </div>
                <span class="stat-value">{{ $playstation }}</span>
                <span class="stat-foot">Unit terdaftar</span>
            </div>
        </div>
        @if (auth()->user()->role === 'kasir')
            <div class="col-sm-6 col-xl-4">
                <div class="stat-card">
                    <div class="stat-card-top">
                        <span class="stat-icon"><i class="fa fa-dollar-sign" aria-hidden="true"></i></span>
                        <span class="stat-label">Total Transaksi</span>
                    </div>
                    <span class="stat-value">@rupiah ($transaksi)</span>
                    <span class="stat-foot">Akumulasi pendapatan</span>
                </div>
            </div>
            <div class="col-sm-6 col-xl-4">
                <div class="stat-card">
                    <div class="stat-card-top">
                        <span class="stat-icon"><i class="fa fa-users" aria-hidden="true"></i></span>
                        <span class="stat-label">Users</span>
                    </div>
                    <span class="stat-value">{{ $user }}</span>
                    <span class="stat-foot">Akun terdaftar</span>
                </div>
            </div>
        @endif
    </div>

    <div class="welcome-panel mt-3">
        <div class="welcome-copy">
            <span class="app-kicker">Selamat datang</span>
            <h2 class="welcome-title" data-no-split>Halo, {{ auth()->user()->name }}</h2>
            <p>Kelola unit, pantau booking masuk, dan siapkan pengalaman bermain terbaik untuk pelanggan {{ config('psone.nama_usaha') }}.</p>
            <div class="welcome-actions">
                <a href="{{ route('playstation') }}" class="btn btn-primary">
                    <i class="fa fa-gamepad" aria-hidden="true"></i>Kelola Playstation
                </a>
                <a href="{{ route('transaksi') }}" class="btn btn-secondary">
                    <i class="fa fa-receipt" aria-hidden="true"></i>Lihat Transaksi
                </a>
                @if (auth()->user()->role === 'kasir')
                    <a href="{{ route('laporan') }}" class="btn btn-outline-secondary">
                        <i class="fa fa-chart-line" aria-hidden="true"></i>Laporan
                    </a>
                @endif
            </div>
            <div class="welcome-meta">
                <span><i class="fa fa-user-shield" aria-hidden="true"></i> Akses sebagai {{ auth()->user()->role }}</span>
                <span><i class="fa fa-clock" aria-hidden="true"></i> {{ now()->format('H:i') }} WIB</span>
            </div>
        </div>
        <div class="welcome-side">
            <span class="role-chip">{{ auth()->user()->role }}</span>
            <small>Gabut? Yuu Rental di {{ config('psone.nama_usaha') }}</small>
        </div>
    </div>
</div>
