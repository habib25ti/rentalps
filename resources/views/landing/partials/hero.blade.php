<section class="rgh-hero" id="home">
    <div class="rgh-hero-bg" aria-hidden="true">
        <span class="rgh-grid" data-rgh-parallax="8"></span>
        <span class="rgh-orb rgh-orb-one" data-rgh-parallax="-16"></span>
        <span class="rgh-orb rgh-orb-two" data-rgh-parallax="14"></span>
        <span class="rgh-noise" data-rgh-parallax="5"></span>
    </div>

    <div class="rgh-container rgh-hero-grid">
        <div class="rgh-hero-copy rgh-reveal">
            <span class="rgh-eyebrow">
                <span class="rgh-pulse" aria-hidden="true"></span>
                Rental PlayStation · Rumbai, Pekanbaru
            </span>

            <h1 class="rgh-hero-title">
                Main PS4 &amp; PS5,
                <span class="rgh-hero-title-accent">tanpa ribet.</span>
            </h1>

            <p class="rgh-hero-lead">
                {{ config('psone.nama_usaha') }} menyediakan unit PlayStation 4 dan PlayStation 5
                yang terawat, koleksi game seru, dan ruang main nyaman. Cek jadwal, pilih unit,
                lalu booking dalam hitungan menit.
            </p>

            <div class="rgh-hero-actions">
                <a href="{{ route('jadwal') }}" class="rgh-btn rgh-btn-light rgh-btn-lg">
                    Pesan Sekarang
                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
                <a href="#paket" class="rgh-btn rgh-btn-outline rgh-btn-lg">
                    <i class="fa-solid fa-tags" aria-hidden="true"></i>
                    Lihat Paket
                </a>
            </div>

            <p class="rgh-hero-note">
                <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                Booking online memerlukan akun. Daftar gratis, lalu pilih unit dan jadwal main.
            </p>

            <div class="rgh-hero-stats" role="list">
                <div class="rgh-stat" role="listitem">
                    <strong>{{ $totalUnits > 0 ? number_format($totalUnits, 0, ',', '.') : 'PS4 & PS5' }}</strong>
                    <span>{{ $totalUnits > 0 ? 'Unit tersedia' : 'Dua generasi konsol' }}</span>
                </div>
                <div class="rgh-stat" role="listitem">
                    <strong>{{ $jamOperasional }}</strong>
                    <span>Jam operasional</span>
                </div>
                <div class="rgh-stat" role="listitem">
                    <strong>Rumbai</strong>
                    <span>Pekanbaru, Riau</span>
                </div>
                <div class="rgh-stat" role="listitem">
                    <strong>Online</strong>
                    <span>{{ $totalMenus > 0 ? number_format($totalMenus, 0, ',', '.') . ' menu add-on' : 'Booking via dashboard' }}</span>
                </div>
            </div>
        </div>

        <div class="rgh-hero-visual rgh-reveal" aria-hidden="true">
            <div class="rgh-hero-glow"></div>
            <div class="rgh-art-orbit orbit-one"></div>
            <div class="rgh-art-orbit orbit-two"></div>

            <div class="rgh-console">
                <div class="rgh-console-top">
                    <span class="rgh-console-badge">PS5</span>
                    <span class="rgh-console-light"></span>
                </div>
                <div class="rgh-console-body">
                    <span class="rgh-console-slit"></span>
                    <span class="rgh-console-slit short"></span>
                    <span class="rgh-console-disc"></span>
                    <span class="rgh-console-word">SONY</span>
                </div>
                <div class="rgh-console-base"></div>
            </div>

            <div class="rgh-controller">
                <div class="rgh-controller-top">
                    <span class="rgh-touchpad"></span>
                </div>
                <div class="rgh-controller-body">
                    <span class="rgh-dpad"></span>
                    <span class="rgh-stick left"></span>
                    <span class="rgh-stick right"></span>
                    <span class="rgh-action-dot x"></span>
                    <span class="rgh-action-dot circle"></span>
                    <span class="rgh-action-dot square"></span>
                    <span class="rgh-action-dot triangle"></span>
                </div>
            </div>

            <div class="rgh-art-chip chip-one" data-rgh-parallax="10">
                <i class="fa-solid fa-bolt" aria-hidden="true"></i>
                Next-gen ready
            </div>
            <div class="rgh-art-chip chip-two" data-rgh-parallax="-9">
                <i class="fa-solid fa-gamepad" aria-hidden="true"></i>
                PS4 &amp; PS5
            </div>
            <div class="rgh-art-chip chip-three" data-rgh-parallax="7">
                <i class="fa-solid fa-clock" aria-hidden="true"></i>
                {{ $jamBooking }}
            </div>
        </div>
    </div>
</section>
