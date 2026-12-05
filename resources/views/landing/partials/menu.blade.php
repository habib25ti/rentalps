<section class="rgh-section rgh-section-alt" id="menu">
    <div class="rgh-container">
        <div class="rgh-section-head rgh-reveal">
            <span class="rgh-kicker">Menu &amp; add-on</span>
            <h2 class="rgh-section-title">Teman main, <span>teman ngemil.</span></h2>
            <p class="rgh-section-lead">
                Makanan dan minuman yang tersedia di {{ config('psone.nama_usaha') }}.
                Tambahkan ke booking saat mengisi form.
            </p>
        </div>

        <div class="rgh-menu-groups">
            @foreach (['makanan' => 'Makanan', 'minuman' => 'Minuman'] as $key => $label)
                @php($items = $menuGroups->get($key, collect()))
                @if ($items->isNotEmpty())
                    <div class="rgh-menu-group rgh-reveal">
                        <div class="rgh-menu-group-head">
                            <h3>{{ $label }}</h3>
                            <span>{{ $items->count() }} pilihan</span>
                        </div>
                        <div class="rgh-menu-grid">
                            @foreach ($items as $item)
                                <article class="rgh-menu-card">
                                    <div class="rgh-menu-media">
                                        @if ($item->foto)
                                            <img src="{{ asset('storage/menu/' . $item->foto) }}" alt="{{ $item->nama }}" loading="lazy"
                                                onerror="this.remove()">
                                        @endif
                                        <i class="fa-solid {{ $key === 'makanan' ? 'fa-burger' : 'fa-mug-hot' }}" aria-hidden="true"></i>
                                    </div>
                                    <div class="rgh-menu-body">
                                        <h4>{{ $item->nama }}</h4>
                                        @if ($item->deskripsi)
                                            <p>{{ $item->deskripsi }}</p>
                                        @endif
                                        <div class="rgh-menu-meta">
                                            <strong>Rp {{ number_format($item->harga, 0, ',', '.') }}</strong>
                                            <span>Stok {{ $item->stok }}</span>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</section>
