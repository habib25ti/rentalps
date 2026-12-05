@php($brandName = config('psone.nama_usaha'))
<header class="rgh-header" data-rgh-header>
    <div class="rgh-container rgh-navbar">
        <a href="{{ route('landing') }}" class="rgh-brand" aria-label="{{ $brandName }} — Beranda">
            @if (!empty($logoUrl))
                <img src="{{ $logoUrl }}" alt="Logo {{ $brandName }}" class="rgh-brand-logo">
            @else
                <span class="rgh-brand-mark" aria-hidden="true">R</span>
            @endif
            <span class="rgh-brand-text">
                <span class="rgh-brand-name">{{ $brandName }}</span>
                <span class="rgh-brand-sub">PS4 &amp; PS5 Rental</span>
            </span>
        </a>

        <button class="rgh-menu-toggle" type="button" aria-label="Buka navigasi" aria-expanded="false" aria-controls="rgh-nav-panel" data-rgh-menu-toggle>
            <span></span>
            <span></span>
            <span></span>
        </button>

        <div class="rgh-nav-panel" id="rgh-nav-panel" data-rgh-nav-panel>
            <nav class="rgh-nav-links" aria-label="Navigasi utama">
                <a href="#home" class="rgh-nav-link is-active">Home</a>
                <a href="#keunggulan" class="rgh-nav-link">Keunggulan</a>
                <a href="#paket" class="rgh-nav-link">Paket Rental</a>
                <a href="#cara-rental" class="rgh-nav-link">Cara Rental</a>
                <a href="#kontak" class="rgh-nav-link">Kontak</a>
            </nav>

            <div class="rgh-nav-actions">
                @auth
                    <a href="{{ route('beranda') }}" class="rgh-btn rgh-btn-ghost">
                        <i class="fa-solid fa-gauge-high" aria-hidden="true"></i>
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="rgh-btn rgh-btn-ghost">
                        <i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i>
                        Masuk
                    </a>
                @endauth
                <a href="{{ route('jadwal') }}" class="rgh-btn rgh-btn-light">
                    Pesan Sekarang
                    <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </div>
</header>
