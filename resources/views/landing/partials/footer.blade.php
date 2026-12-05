@php($brandName = config('psone.nama_usaha'))
<footer class="rgh-footer">
    <div class="rgh-container">
        <div class="rgh-footer-grid">
            <div class="rgh-footer-brand">
                <a href="{{ route('landing') }}" class="rgh-brand">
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
                <p>
                    Rental PlayStation 4 dan PlayStation 5 di Rumbai, Pekanbaru.
                    Unit terawat, harga jelas, dan booking online yang mudah.
                </p>
                <div class="rgh-footer-social">
                    @if (!empty($instagram))
                        <a href="{{ $instagram }}" target="_blank" rel="noopener" aria-label="Instagram {{ $brandName }}">
                            <i class="fa-brands fa-instagram" aria-hidden="true"></i>
                        </a>
                    @endif
                    @if (!empty($waUrl))
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener" aria-label="WhatsApp {{ $brandName }}">
                            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                        </a>
                    @endif
                </div>
            </div>

            <div class="rgh-footer-column">
                <h3>Navigasi</h3>
                <a href="#home">Home</a>
                <a href="#keunggulan">Keunggulan</a>
                <a href="#paket">Paket Rental</a>
                <a href="#cara-rental">Cara Rental</a>
                <a href="#kontak">Kontak</a>
            </div>

            <div class="rgh-footer-column">
                <h3>Layanan</h3>
                <a href="{{ route('jadwal') }}">Jadwal Unit</a>
                <a href="{{ route('katalog') }}">Katalog Tarif</a>
                <a href="{{ route('register') }}">Daftar Akun</a>
                @auth
                    <a href="{{ route('beranda') }}">Dashboard</a>
                @else
                    <a href="{{ route('login') }}">Masuk</a>
                @endauth
            </div>

            <div class="rgh-footer-column rgh-footer-contact">
                <h3>Kontak</h3>
                @if (!empty($alamat))
                    <a href="{{ $mapsUrl ?? '#' }}" target="_blank" rel="noopener" class="rgh-footer-address">
                        <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                        <span>{{ $alamat }}</span>
                    </a>
                @endif
                @if (!empty($waUrl))
                    <a href="{{ $waUrl }}" target="_blank" rel="noopener">
                        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                        <span>WhatsApp Kasir</span>
                    </a>
                @endif
                <span class="rgh-footer-hours">
                    <i class="fa-regular fa-clock" aria-hidden="true"></i>
                    <span>{{ $jamOperasional ?? '08.00 – 04.00 WIB' }}</span>
                </span>
            </div>
        </div>

        <div class="rgh-footer-bottom">
            <span>&copy; {{ date('Y') }} {{ $brandName }}. All rights reserved.</span>
            <span>Dibuat untuk pengalaman main yang lebih baik.</span>
        </div>
    </div>
</footer>
