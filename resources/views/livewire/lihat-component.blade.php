<div class="container-fluid pt-4 px-4" wire:poll.20s>
    @if (auth()->user()->role === 'kasir')
        <div class="row g-4">
            <div class="col-sm-12 col-xl-12">
                <div class="bg-light rounded h-100 p-4">
                    <h6 class="mb-4">Data Booking</h6>
                    @if ($menunggu > 0)
                        <div class="alert alert-warning" role="alert">
                            <i class="fa fa-bell me-2"></i>Ada <b>{{ $menunggu }}</b> booking baru menunggu konfirmasi.
                        </div>
                    @endif
                    @if (session()->has('success'))
                        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
                    @endif
                    @if (session()->has('error'))
                        <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
                    @endif
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th scope="col">No</th>
                                    <th scope="col">Nama</th>
                                    <th scope="col">Unit / Paket</th>
                                    <th scope="col">No WA</th>
                                    <th scope="col">Tanggal</th>
                                    <th scope="col">Jam</th>
                                    <th scope="col">Total</th>
                                    <th scope="col">Status</th>
                                    <th>Proses</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($transaksi as $data)
                                    <tr wire:key="transaksi-{{ $data->id }}">
                                        <th scope="row">{{ $transaksi->firstItem() + $loop->index }}</th>
                                        <td>{{ $data->nama }}</td>
                                        <td>{{ $data->labelUnit() }}<br><small class="text-muted">{{ $data->ringkasPaket() }}</small></td>
                                        <td>{{ $data->no_telp }}</td>
                                        <td>{{ $data->waktu_mulai?->format('d/m/Y') ?? $data->tanggal_Pemesanan }}</td>
                                        <td>{{ $data->rentangJam() }}</td>
                                        <td>
                                            @if ($data->paket === 'open_time' && $data->status !== 'selesai')
                                                Open Time
                                            @else
                                                @rupiah($data->Total_harga)
                                            @endif
                                            @if ($data->total_addon > 0)
                                                <br><small class="text-muted">+ add-ons @rupiah($data->total_addon)</small>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($data->status === 'proses')
                                                <span class="badge bg-warning text-dark">Menunggu Konfirmasi</span>
                                            @elseif ($data->status === 'dikonfirmasi')
                                                <span class="badge bg-info text-dark">Dikonfirmasi</span>
                                            @elseif ($data->status === 'main')
                                                <span class="badge bg-danger">Sedang Main</span>
                                                @if ($data->permintaan_extend_jam > 0)
                                                    <br><span class="badge bg-info text-dark mt-1">Minta extend</span>
                                                @endif
                                            @elseif ($data->status === 'selesai')
                                                <span class="badge bg-success">Selesai</span>
                                            @else
                                                <span class="badge bg-secondary">Batal</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($data->status == 'proses')
                                                <button class="btn btn-sm btn-primary"
                                                    wire:click="konfirmasi({{ $data->id }})">Konfirmasi</button>
                                            @endif
                                            @if ($data->status == 'dikonfirmasi')
                                                @if ($data->waPelangganUrl())
                                                    <a class="btn btn-sm btn-outline-success" target="_blank"
                                                        rel="noopener" href="{{ $data->waPelangganUrl() }}">WA Pelanggan</a>
                                                @endif
                                                <button class="btn btn-sm btn-success"
                                                    wire:click="mulaiMain({{ $data->id }})">Mulai Main</button>
                                            @endif
                                            @if ($data->status == 'main')
                                                @if ($data->paket !== 'open_time')
                                                    <button class="btn btn-sm btn-outline-secondary"
                                                        wire:click="perpanjang({{ $data->id }})">+1 Jam</button>
                                                @endif
                                                <a class="btn btn-sm btn-primary"
                                                    href="{{ route('billing', $data->id) }}">Tagih &amp; Selesai</a>
                                            @endif
                                            @if (in_array($data->status, ['proses', 'dikonfirmasi']))
                                                <button class="btn btn-sm btn-outline-danger"
                                                    wire:click="batalkan({{ $data->id }})"
                                                    wire:confirm="Batalkan booking ini?">Batalkan</button>
                                            @endif
                                            <a class="btn btn-sm btn-outline-secondary" target="_blank"
                                                href="{{ route('transaksi.nota', $data->id) }}">Nota</a>
                                            <button class="btn btn-sm btn-danger"
                                                wire:click="destroy({{ $data->id }})"
                                                wire:confirm="Hapus data booking ini?">Delete</button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9">Data Booking Belum Ada</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $transaksi->links() }}
                </div>
            </div>
        </div>
    @else
        @php
            $statusMeta = [
                'proses' => ['label' => 'Menunggu Konfirmasi', 'class' => 'bg-warning text-dark'],
                'dikonfirmasi' => ['label' => 'Dikonfirmasi', 'class' => 'bg-info text-dark'],
                'main' => ['label' => 'Sedang Main', 'class' => 'bg-danger'],
                'selesai' => ['label' => 'Selesai', 'class' => 'bg-success'],
                'batal' => ['label' => 'Batal', 'class' => 'bg-secondary'],
            ];
        @endphp

        <div class="app-page-head">
            <div>
                <span class="app-kicker">Riwayat Rental</span>
                <h1 class="mt-2 mb-0" data-no-split>Transaksi Rental Anda</h1>
                <p class="app-page-desc">Semua booking dan rental PlayStation milik akun Anda tampil di sini.</p>
            </div>
            <a href="{{ route('playstation') }}" class="btn btn-primary">
                <i class="fa fa-gamepad" aria-hidden="true"></i> Booking PlayStation
            </a>
        </div>

        @if (session()->has('success'))
            <div class="alert alert-success app-flash" role="status">
                <i class="fa fa-check-circle" aria-hidden="true"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if (session()->has('error'))
            <div class="alert alert-danger app-flash" role="alert">
                <i class="fa fa-exclamation-circle" aria-hidden="true"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <div class="app-panel">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 p-3 border-bottom">
                <div>
                    <h2 class="h6 mb-1">Daftar Rental</h2>
                    <p class="mb-0 text-muted small">Hanya menampilkan transaksi milik akun Anda.</p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <label for="statusFilter" class="text-muted small mb-0">Status</label>
                    <select id="statusFilter" class="form-select form-select-sm" style="max-width: 220px;"
                        wire:model.live="statusFilter" wire:loading.attr="disabled">
                        <option value="">Semua status</option>
                        <option value="proses">Menunggu Konfirmasi</option>
                        <option value="dikonfirmasi">Dikonfirmasi</option>
                        <option value="main">Sedang Main</option>
                        <option value="selesai">Selesai</option>
                        <option value="batal">Batal</option>
                    </select>
                </div>
            </div>

            @if ($transaksi->isEmpty())
                <div class="app-empty">
                    <span class="app-empty-icon"><i class="fa fa-gamepad" aria-hidden="true"></i></span>
                    <strong>{{ $statusFilter ? 'Tidak ada rental dengan status ini' : 'Belum ada riwayat rental' }}</strong>
                    <span>
                        {{ $statusFilter
                            ? 'Coba pilih status lain untuk melihat riwayat rental Anda.'
                            : 'Mulai sesi pertamamu dengan memilih unit PlayStation yang tersedia.' }}
                    </span>
                    <a href="{{ route('playstation') }}" class="btn btn-primary btn-sm mt-2">
                        <i class="fa fa-gamepad" aria-hidden="true"></i> Jelajahi PlayStation
                    </a>
                </div>
            @else
                <div class="table-responsive app-table-wrap">
                    <table class="table app-table align-middle">
                        <thead>
                            <tr>
                                <th scope="col">ID Rental</th>
                                <th scope="col">PlayStation</th>
                                <th scope="col">Unit</th>
                                <th scope="col">Tanggal Booking</th>
                                <th scope="col">Mulai</th>
                                <th scope="col">Selesai</th>
                                <th scope="col">Total</th>
                                <th scope="col">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($transaksi as $data)
                                @php($meta = $statusMeta[$data->status] ?? ['label' => ucfirst($data->status), 'class' => 'bg-secondary'])
                                <tr wire:key="riwayat-{{ $data->id }}">
                                    <td data-label="ID Rental"><span class="app-cell-strong">{{ $data->nomor() }}</span></td>
                                    <td data-label="PlayStation">{{ $data->playstation?->Type ?? '-' }}</td>
                                    <td data-label="Unit">{{ $data->playstation?->no_seri ?? '-' }}</td>
                                    <td data-label="Tanggal Booking">{{ $data->created_at?->format('d/m/Y H:i') ?? '-' }}</td>
                                    <td data-label="Mulai">{{ $data->waktu_mulai?->format('d/m/Y H:i') ?? '-' }}</td>
                                    <td data-label="Selesai">
                                        @if ($data->paket === 'open_time' && $data->status !== 'selesai')
                                            Selesai main
                                        @else
                                            {{ $data->waktu_selesai?->format('d/m/Y H:i') ?? '-' }}
                                        @endif
                                    </td>
                                    <td data-label="Total">
                                        @if ($data->paket === 'open_time' && $data->status !== 'selesai')
                                            <span class="text-muted">Dihitung saat selesai</span>
                                        @else
                                            <span class="app-cell-strong">@rupiah($data->Total_harga)</span>
                                        @endif
                                    </td>
                                    <td data-label="Status">
                                        <span class="badge {{ $meta['class'] }}">{{ $meta['label'] }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="app-table-foot">
                    <span class="app-table-count">
                        Menampilkan {{ $transaksi->firstItem() ?? 0 }}–{{ $transaksi->lastItem() ?? 0 }} dari {{ $transaksi->total() }} rental
                    </span>
                    {{ $transaksi->links() }}
                </div>
            @endif
        </div>
    @endif
</div>
