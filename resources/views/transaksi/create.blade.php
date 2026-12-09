{{-- Popup booking (tengah layar). Backdrop + modal; klik backdrop / tombol X / Esc = batal --}}
<div x-data="{
        init() { document.body.classList.add('app-overlay-open'); },
        destroy() { document.body.classList.remove('app-overlay-open'); }
    }"
    wire:keydown.escape.window="batal">

    <div class="app-overlay-backdrop" wire:click="batal"></div>

    <div class="app-modal-wrap" wire:click.self="batal" id="form-booking">
        <div class="app-modal app-modal--lg" role="dialog" aria-modal="true" aria-labelledby="judul-booking">

            {{-- ===================== HEADER ===================== --}}
            <div class="app-overlay-head">
                <div class="app-overlay-heading">
                    <span class="app-overlay-icon"><i class="fa fa-gamepad" aria-hidden="true"></i></span>
                    <div>
                        <h2 class="app-overlay-title" id="judul-booking">Formulir Booking</h2>
                        @if ($unitDipilih)
                            <p class="app-overlay-subtitle">
                                Unit <b class="text-white">{{ $unitDipilih->Type }}-{{ $unitDipilih->no_seri }}</b> &middot;
                                @rupiah($unitDipilih->harga_sewa) / jam &middot;
                                Buka {{ config('psone.jam_buka_label') }} - {{ config('psone.jam_tutup_label') }} WIB
                                (booking online hingga 24.00)
                            </p>
                        @endif
                    </div>
                </div>
                <button type="button" class="app-overlay-close" wire:click="batal" aria-label="Tutup formulir booking">
                    <i class="fa fa-times" aria-hidden="true"></i>
                </button>
            </div>

            {{-- Indikator langkah --}}
            <div class="app-steps" aria-label="Langkah booking">
                <span class="app-step {{ $langkah === 1 ? 'is-active' : 'is-done' }}">
                    <b>1</b> Pilih Waktu
                </span>
                <span class="app-step-line"></span>
                <span class="app-step {{ $langkah === 2 ? 'is-active' : '' }}">
                    <b>2</b> Paket &amp; Data
                </span>
            </div>

            {{-- ===================== BODY ===================== --}}
            <div class="app-overlay-body">
                @if (session()->has('error'))
                    <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
                @endif

                @if ($langkah === 1)
                    {{-- ================= LANGKAH 1: PILIH WAKTU ================= --}}
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_Pemesanan" class="form-label">Tanggal Main</label>
                            <input type="date" min="{{ now()->toDateString() }}" class="form-control"
                                wire:model.live="tanggal_Pemesanan" id="tanggal_Pemesanan">
                            @error('tanggal_Pemesanan')
                                <div class="app-form-error">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="jam_mulai" class="form-label">Jam Mulai</label>
                            <select id="jam_mulai" class="form-select" wire:model.live="jam_mulai">
                                <option value="">--Pilih--</option>
                                @foreach ($jamOpsi as $j)
                                    <option value="{{ $j }}">{{ sprintf('%02d:00', $j) }}</option>
                                @endforeach
                            </select>
                            @if (empty($jamOpsi))
                                <div class="app-form-error">Tidak ada jam tersisa pada tanggal ini. Pilih tanggal lain.</div>
                            @endif
                            @error('jam_mulai')
                                <div class="app-form-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                @else
                    {{-- ================= LANGKAH 2: PAKET, ADD-ONS, IDENTITAS ================= --}}
                    <p class="text-muted mb-4">
                        <i class="fa fa-calendar me-1" aria-hidden="true"></i>
                        {{ \Carbon\Carbon::parse($tanggal_Pemesanan)->format('d/m/Y') }}, mulai {{ sprintf('%02d:00', (int) $jam_mulai) }}
                        <a href="#" wire:click.prevent="kembali" class="ms-2">Ubah</a>
                    </p>

                    <h6 class="mb-3">Pilih Paket Main</h6>
                    <div class="row g-2 mb-2">
                        <div class="col-12 col-sm-4">
                            <button type="button" wire:click="pilihPaket('reguler')"
                                class="paket-opsi w-100 {{ $paket === 'reguler' ? 'aktif' : '' }}">
                                <span class="d-block fw-bold">Reguler</span>
                                <small>(Per Jam)</small>
                            </button>
                        </div>
                        <div class="col-12 col-sm-4">
                            <button type="button" wire:click="pilihPaket('paket_3_jam')"
                                class="paket-opsi w-100 {{ $paket === 'paket_3_jam' ? 'aktif' : '' }}"
                                @disabled(!$hematBisa)>
                                <span class="d-block fw-bold">Paket {{ config('psone.paket_hemat_jam', 3) }} Jam</span>
                                <small>(Hemat) &middot; @rupiah($hargaHemat)</small>
                            </button>
                        </div>
                        <div class="col-12 col-sm-4">
                            <button type="button" wire:click="pilihPaket('open_time')"
                                class="paket-opsi w-100 {{ $paket === 'open_time' ? 'aktif' : '' }}">
                                <span class="d-block fw-bold">Bebas Waktu</span>
                                <small>(Open Time)</small>
                            </button>
                        </div>
                    </div>
                    @if (!$hematBisa)
                        <div class="form-text mb-2">Paket Hemat tidak tersedia: melewati jam tutup.</div>
                    @endif

                    @if ($paket === 'reguler')
                        <div class="mb-3 mt-3">
                            <label for="durasi_jam" class="form-label">Durasi Main</label>
                            <select id="durasi_jam" class="form-select" wire:model.live="durasi_jam">
                                <option value="">--Pilih--</option>
                                @foreach ($durasiOpsi as $d)
                                    <option value="{{ $d }}">{{ $d }} jam</option>
                                @endforeach
                            </select>
                            @error('durasi_jam')
                                <div class="app-form-error">{{ $message }}</div>
                            @enderror
                        </div>
                    @elseif ($paket === 'open_time')
                        <div class="alert alert-info py-2 mt-3">Bebas Waktu: tagihan dihitung saat selesai main (per jam, dibulatkan ke atas,
                            toleransi {{ config('psone.toleransi_menit', 10) }} menit). Unit ditahan sampai kasir menutup sesi Anda, jadi hanya bisa dipilih bila tidak ada booking lain setelah jam mulai tersebut hari ini.</div>
                    @endif

                    @if ($infoSlot === 'tersedia')
                        <div class="alert alert-success py-2">Slot masih kosong.</div>
                    @elseif ($infoSlot === 'bentrok')
                        <div class="alert alert-danger py-2">Slot sudah dibooking. Pilih jam/paket lain atau cek
                            <a href="{{ route('jadwal') }}" target="_blank">Jadwal Unit</a>.</div>
                    @elseif ($infoSlot === 'melewati')
                        <div class="alert alert-danger py-2">Waktu main melewati jam tutup. Pilih paket/durasi lain.</div>
                    @endif

                    <h6 class="mt-4 mb-3">Katalog Tambahan (Add-ons)</h6>
                    <div class="mb-3">
                        @forelse ($menuAddon as $m)
                            <div class="addon-baris" wire:key="addon-{{ $m->id }}">
                                <div>
                                    <div>{{ $m->nama }} <small class="text-muted">(@rupiah($m->harga))</small></div>
                                    <small class="text-muted">Stok {{ $m->stok }}</small>
                                </div>
                                @if (isset($keranjang[$m->id]))
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-outline-secondary" wire:click="kurangAddon({{ $m->id }})">&minus;</button>
                                        <span class="btn btn-outline-secondary disabled">{{ $keranjang[$m->id] }}</span>
                                        <button type="button" class="btn btn-outline-secondary" wire:click="tambahAddon({{ $m->id }})">+</button>
                                    </div>
                                @else
                                    <button type="button" class="btn btn-sm btn-primary" wire:click="tambahAddon({{ $m->id }})">+ Tambah</button>
                                @endif
                            </div>
                        @empty
                            <p class="text-muted">Belum ada menu tambahan yang tersedia.</p>
                        @endforelse
                    </div>

                    <div class="ringkasan mb-4">
                        <div class="d-flex justify-content-between"><span>Subtotal Sewa:</span>
                            <span>@if ($paket === 'open_time') dihitung saat selesai @else @rupiah($subSewa) @endif</span></div>
                        <div class="d-flex justify-content-between"><span>Subtotal Add-ons:</span><span>@rupiah($subAddon)</span></div>
                        <div class="d-flex justify-content-between fw-bold text-white"><span>Total Bayar:</span>
                            <span>@if ($paket === 'open_time') @rupiah($subAddon) + sewa @else @rupiah($subSewa + $subAddon) @endif</span></div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" wire:model="nama" id="nama">
                            @error('nama')
                                <div class="app-form-error">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="no_telp" class="form-label">Nomor WhatsApp</label>
                            <input type="text" class="form-control" wire:model="no_telp" id="no_telp">
                            @error('no_telp')
                                <div class="app-form-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    @error('tanggal_Pemesanan')
                        <div class="app-form-error">{{ $message }}</div>
                    @enderror
                    @error('jam_mulai')
                        <div class="app-form-error">{{ $message }}</div>
                    @enderror
                @endif
            </div>

            {{-- ===================== FOOTER ===================== --}}
            <div class="app-overlay-foot">
                @if ($langkah === 1)
                    <button type="button" wire:click="batal" class="btn btn-outline-secondary">Batal</button>
                    <button type="button" wire:click="lanjut" class="btn btn-primary">
                        Lanjut <i class="fa fa-arrow-right" aria-hidden="true"></i>
                    </button>
                @else
                    <button type="button" wire:click="kembali" class="btn btn-outline-secondary">
                        <i class="fa fa-arrow-left" aria-hidden="true"></i> Kembali
                    </button>
                    <button type="button" wire:click="store" class="btn btn-primary"
                        wire:loading.attr="disabled" wire:target="store"
                        @disabled(in_array($infoSlot, ['bentrok', 'melewati'], true))>
                        @if (auth()->user()->role === 'pelanggan') Konfirmasi Booking &amp; Kirim via WhatsApp @else Simpan Booking @endif
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>
