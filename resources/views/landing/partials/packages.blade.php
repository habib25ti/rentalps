@php use Illuminate\Support\Facades\Storage; @endphp
<section class="rgh-section rgh-section-alt" id="paket">
    <div class="rgh-container">
        <div class="rgh-section-head rgh-reveal">
            <span class="rgh-kicker">Paket rental</span>
            <h2 class="rgh-section-title">Pilih konsol, <span>atur sesi mainmu.</span></h2>
            <p class="rgh-section-lead">
                Tarif di bawah diambil langsung dari data unit yang tersedia di dashboard kasir.
                Harga dan ketersediaan selalu mengikuti pembaruan terbaru.
            </p>
        </div>

        @if ($totalUnits === 0)
            <div class="rgh-empty-banner rgh-reveal" role="status">
                <div class="rgh-empty-icon"><i class="fa-solid fa-box-open" aria-hidden="true"></i></div>
                <div>
                    <h3>Unit sedang disiapkan</h3>
                    <p>
                        Belum ada unit PlayStation yang terdaftar. Hubungi kami untuk informasi
                        ketersediaan, atau cek kembali halaman ini setelah kasir menambahkan unit.
                    </p>
                </div>
                <div class="rgh-empty-actions">
                    @if ($waUrl)
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="rgh-btn rgh-btn-light">
                            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                            Tanya via WhatsApp
                        </a>
                    @endif
                    <a href="{{ route('jadwal') }}" class="rgh-btn rgh-btn-outline">Cek Jadwal Unit</a>
                </div>
            </div>
        @endif

        <div class="rgh-pin" data-rgh-pin>
            <div class="rgh-pin-sticky">
                <div class="rgh-package-grid rgh-pin-track" data-rgh-pin-track>
            @foreach ($categories as $category)
                <article class="rgh-package-card rgh-reveal">
                    <div class="rgh-package-head">
                        <span class="rgh-package-badge">{{ $category['short'] }}</span>
                        @if ($category['units']->isNotEmpty())
                            <span class="rgh-availability is-ready">
                                <span class="rgh-dot"></span>
                                {{ $category['units']->count() }} unit
                            </span>
                        @else
                            <span class="rgh-availability">
                                <span class="rgh-dot"></span>
                                Belum tersedia
                            </span>
                        @endif
                    </div>

                    <h3>{{ $category['label'] }}</h3>
                    <p class="rgh-package-desc">{{ $category['description'] }}</p>

                    @if ($category['min_harga'] !== null)
                        <div class="rgh-price-block">
                            <span>Mulai dari</span>
                            <div>
                                <strong>Rp {{ number_format($category['min_harga'], 0, ',', '.') }}</strong>
                                <em>/ jam</em>
                            </div>
                        </div>

                        <div class="rgh-package-options">
                            @foreach ($category['paket'] as $paket)
                                <div class="rgh-package-option">
                                    <span>{{ $paket['label'] }}</span>
                                    <strong>{{ $paket['price'] }}</strong>
                                    <small>{{ $paket['note'] }}</small>
                                </div>
                            @endforeach
                        </div>

                        <div class="rgh-unit-list">
                            <span class="rgh-unit-list-title">Pilih unit</span>
                            @foreach ($category['units'] as $unit)
                                @php($fotoUrl = $unit->foto && Storage::disk('public')->exists('playstation/' . $unit->foto)
                                    ? Storage::url('playstation/' . $unit->foto)
                                    : null)
                                <a href="{{ route('playstation', ['unit' => $unit->id]) }}" class="rgh-unit-row">
                                    <span class="rgh-unit-media">
                                        @if ($fotoUrl)
                                            <img src="{{ $fotoUrl }}" alt="{{ $unit->Type }}-{{ $unit->no_seri }}" loading="lazy">
                                        @else
                                            <i class="fa-solid fa-gamepad" aria-hidden="true"></i>
                                        @endif
                                    </span>
                                    <span class="rgh-unit-name">
                                        {{ $unit->Type }}-{{ $unit->no_seri }}
                                    </span>
                                    <span class="rgh-unit-price">Rp {{ number_format($unit->harga_sewa, 0, ',', '.') }}/jam</span>
                                    <span class="rgh-unit-arrow"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
                                </a>
                            @endforeach
                        </div>

                        <a href="{{ route('playstation') }}" class="rgh-btn rgh-btn-outline rgh-btn-block">
                            Pilih Unit &amp; Booking
                        </a>
                    @else
                        <div class="rgh-package-empty">
                            <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                            <p>Tarif untuk kategori ini belum tersedia. Silakan hubungi kami untuk info terbaru.</p>
                        </div>
                        @if ($waUrl)
                            <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="rgh-btn rgh-btn-outline rgh-btn-block">
                                <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                                Tanya via WhatsApp
                            </a>
                        @else
                            <a href="{{ route('jadwal') }}" class="rgh-btn rgh-btn-outline rgh-btn-block">Cek Jadwal Unit</a>
                        @endif
                    @endif
                </article>
            @endforeach
                </div>
            </div>
        </div>

        <div class="rgh-package-footer rgh-reveal">
            <p>
                <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                Booking online tersedia {{ $jamBooking }}. Untuk jam setelah tengah malam,
                silakan hubungi kasir langsung.
            </p>
            <a href="{{ route('katalog') }}" class="rgh-text-link">
                Lihat katalog lengkap
                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </a>
        </div>
    </div>
</section>
