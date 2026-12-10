<section class="rgh-section" id="cara-rental">
    <div class="rgh-container">
        <div class="rgh-section-head rgh-reveal">
            <span class="rgh-kicker">Cara rental</span>
            <h2 class="rgh-section-title">Empat langkah, <span>langsung main.</span></h2>
            <p class="rgh-section-lead">
                Alurnya simpel dan terhubung langsung dengan dashboard kasir kami.
                Booking online tersedia {{ $jamBooking }}.
            </p>
        </div>

        <ol class="rgh-steps">
            <li class="rgh-step rgh-reveal">
                <span class="rgh-step-number">01</span>
                <span class="rgh-step-icon"><i class="fa-solid fa-calendar-days" aria-hidden="true"></i></span>
                <h3>Pilih unit &amp; jadwal</h3>
                <p>Buka halaman jadwal untuk melihat slot kosong, lalu pilih unit PS4 atau PS5 yang ingin dimainkan.</p>
            </li>

            <li class="rgh-step rgh-reveal">
                <span class="rgh-step-number">02</span>
                <span class="rgh-step-icon"><i class="fa-solid fa-user-plus" aria-hidden="true"></i></span>
                <h3>Masuk atau daftar</h3>
                <p>Booking online memerlukan akun. Daftar gratis sebagai pelanggan, lalu kembali ke form booking unit pilihanmu.</p>
            </li>

            <li class="rgh-step rgh-reveal">
                <span class="rgh-step-number">03</span>
                <span class="rgh-step-icon"><i class="fa-solid fa-clipboard-check" aria-hidden="true"></i></span>
                <h3>Isi &amp; konfirmasi booking</h3>
                <p>Lengkapi tanggal, jam, dan durasi main. Kasir akan mengonfirmasi booking kamu.</p>
            </li>

            <li class="rgh-step rgh-reveal">
                <span class="rgh-step-number">04</span>
                <span class="rgh-step-icon"><i class="fa-solid fa-gamepad" aria-hidden="true"></i></span>
                <h3>Datang &amp; main</h3>
                <p>Datang sesuai jadwal, duduk santai, dan nikmati sesi mainmu di {{ config('psone.nama_usaha') }}.</p>
            </li>
        </ol>

        <div class="rgh-steps-cta rgh-reveal">
            <a href="{{ route('playstation') }}" class="rgh-btn rgh-btn-light rgh-btn-lg">
                Pilih Unit &amp; Booking
                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </a>
            <span>Belum punya akun? <a href="{{ route('register') }}">Daftar gratis di sini</a>.</span>
        </div>
    </div>
</section>
