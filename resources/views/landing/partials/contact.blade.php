<section class="rgh-section" id="kontak">
    <div class="rgh-container">
        <div class="rgh-contact-grid">
            <div class="rgh-contact-copy rgh-reveal">
                <span class="rgh-kicker">Kontak &amp; lokasi</span>
                <h2 class="rgh-section-title">Mampir, <span>main bareng.</span></h2>
                <p class="rgh-section-lead">
                    {{ config('psone.nama_usaha') }} berada di Rumbai, Pekanbaru.
                    Hubungi kami untuk pertanyaan, booking setelah tengah malam, atau info unit terbaru.
                </p>

                <div class="rgh-contact-list">
                    <a href="{{ $mapsUrl }}" target="_blank" rel="noopener" class="rgh-contact-item">
                        <span class="rgh-contact-icon"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span>
                        <span>
                            <small>Alamat</small>
                            <strong>{{ $alamat }}</strong>
                        </span>
                        <i class="fa-solid fa-arrow-up-right-from-square rgh-contact-arrow" aria-hidden="true"></i>
                    </a>

                    @if ($waUrl)
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="rgh-contact-item">
                            <span class="rgh-contact-icon"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i></span>
                            <span>
                                <small>WhatsApp</small>
                                <strong>+{{ $waKasir }}</strong>
                            </span>
                            <i class="fa-solid fa-arrow-up-right-from-square rgh-contact-arrow" aria-hidden="true"></i>
                        </a>
                    @endif

                    @if ($instagram)
                        <a href="{{ $instagram }}" target="_blank" rel="noopener" class="rgh-contact-item">
                            <span class="rgh-contact-icon"><i class="fa-brands fa-instagram" aria-hidden="true"></i></span>
                            <span>
                                <small>Instagram</small>
                                <strong>@rondagamehouse</strong>
                            </span>
                            <i class="fa-solid fa-arrow-up-right-from-square rgh-contact-arrow" aria-hidden="true"></i>
                        </a>
                    @endif

                    <div class="rgh-contact-item is-static">
                        <span class="rgh-contact-icon"><i class="fa-regular fa-clock" aria-hidden="true"></i></span>
                        <span>
                            <small>Jam operasional</small>
                            <strong>{{ $jamOperasional }}</strong>
                        </span>
                    </div>
                </div>

                <p class="rgh-contact-note">
                    <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                    Booking online tersedia {{ $jamBooking }}. Untuk jam 00.00–04.00,
                    silakan hubungi kasir via WhatsApp.
                </p>
            </div>

            <aside class="rgh-contact-card rgh-reveal">
                <span class="rgh-contact-card-kicker">Siap main?</span>
                <h3>Amankan unit favoritmu lebih dulu.</h3>
                <p>
                    Cek slot yang masih kosong, pilih PS4 atau PS5, lalu isi form booking.
                    Prosesnya cepat dan bisa dilakukan dari mana saja.
                </p>

                <div class="rgh-contact-card-actions">
                    <a href="{{ route('jadwal') }}" class="rgh-btn rgh-btn-light rgh-btn-block">
                        Cek Jadwal &amp; Booking
                        <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
                    @if ($waUrl)
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="rgh-btn rgh-btn-outline rgh-btn-block">
                            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                            Chat via WhatsApp
                        </a>
                    @endif
                </div>

                <div class="rgh-contact-card-foot">
                    <span><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> Unit terawat</span>
                    <span><i class="fa-solid fa-bolt" aria-hidden="true"></i> Booking instan</span>
                </div>
            </aside>
        </div>
    </div>
</section>
