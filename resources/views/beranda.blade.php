@extends('layout.app')
@section('title', 'Home - ' . config('psone.nama_usaha'))

@section('content')
    @if (auth()->user()->role === 'kasir')
        @include('layout.card')
        @livewire('dashboard-kasir-component')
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

        <div class="container-fluid pt-4 px-4">
            <div class="welcome-panel">
                <div class="welcome-copy">
                    <span class="app-kicker">Rental PlayStation</span>
                    <h1 class="welcome-title" data-no-split>Halo, {{ auth()->user()->name }}</h1>
                    <p>
                        Siap main? Pilih unit PlayStation favoritmu, tentukan jadwal, dan amankan slot
                        sebelum unitnya dipakai orang lain.
                    </p>
                    <div class="welcome-actions">
                        <a href="{{ route('playstation') }}" class="btn btn-primary">
                            <i class="fa fa-gamepad" aria-hidden="true"></i> Jelajahi PlayStation
                        </a>
                        <a href="{{ route('transaksi') }}" class="btn btn-secondary">
                            <i class="fa fa-history" aria-hidden="true"></i> Riwayat Rental
                        </a>
                    </div>
                </div>
                <div class="welcome-side">
                    <span class="role-chip">{{ auth()->user()->role }}</span>
                    <div class="app-page-date">
                        <i class="fa fa-calendar-day" aria-hidden="true"></i>
                        <span>{{ now()->format('d M Y') }}</span>
                    </div>
                </div>
            </div>

            <div class="row g-3 mt-1">
                <div class="col-sm-6 col-xl-4">
                    <div class="stat-card">
                        <div class="stat-card-top">
                            <span class="stat-icon"><i class="fa fa-receipt" aria-hidden="true"></i></span>
                            <span class="stat-label">Total Rental</span>
                        </div>
                        <span class="stat-value">{{ $totalRental }}</span>
                        <span class="stat-foot">Rental yang tercatat untuk akun Anda</span>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-4">
                    <div class="stat-card">
                        <div class="stat-card-top">
                            <span class="stat-icon"><i class="fa fa-clock" aria-hidden="true"></i></span>
                            <span class="stat-label">Booking Aktif</span>
                        </div>
                        <span class="stat-value">{{ $bookingAktif }}</span>
                        <span class="stat-foot">Menunggu konfirmasi, dikonfirmasi, atau sedang main</span>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-4">
                    <div class="stat-card">
                        <div class="stat-card-top">
                            <span class="stat-icon"><i class="fa fa-check-circle" aria-hidden="true"></i></span>
                            <span class="stat-label">Rental Selesai</span>
                        </div>
                        <span class="stat-value">{{ $rentalSelesai }}</span>
                        <span class="stat-foot">Sesi rental yang sudah selesai</span>
                    </div>
                </div>
            </div>

            <div class="app-panel mt-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 p-3 border-bottom">
                    <div>
                        <h2 class="h6 mb-1">Aktivitas Rental Terbaru</h2>
                        <p class="mb-0 text-muted small">Maksimal lima rental terakhir dari akun Anda.</p>
                    </div>
                    <a href="{{ route('transaksi') }}" class="btn btn-secondary btn-sm">
                        Lihat Semua Riwayat <i class="fa fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>

                @if ($recentRentals->isEmpty())
                    <div class="app-empty">
                        <span class="app-empty-icon"><i class="fa fa-gamepad" aria-hidden="true"></i></span>
                        <strong>Belum ada riwayat rental</strong>
                        <span>Yuk mulai sesi pertamamu dan pilih unit PlayStation favorit di halaman PlayStation.</span>
                        <a href="{{ route('playstation') }}" class="btn btn-primary btn-sm mt-2">
                            <i class="fa fa-gamepad" aria-hidden="true"></i> Jelajahi PlayStation
                        </a>
                    </div>
                @else
                    <div class="table-responsive app-table-wrap">
                        <table class="table app-table align-middle">
                            <thead>
                                <tr>
                                    <th scope="col">PlayStation</th>
                                    <th scope="col">Tanggal Rental</th>
                                    <th scope="col">Durasi</th>
                                    <th scope="col">Total</th>
                                    <th scope="col">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentRentals as $rental)
                                    @php($meta = $statusMeta[$rental->status] ?? ['label' => ucfirst($rental->status), 'class' => 'bg-secondary'])
                                    <tr wire:key="recent-{{ $rental->id }}">
                                        <td data-label="PlayStation">
                                            <span class="app-cell-strong">{{ $rental->playstation?->Type ?? '-' }}</span>
                                            <small class="d-block text-muted">{{ $rental->labelUnit() }}</small>
                                        </td>
                                        <td data-label="Tanggal Rental">
                                            {{ $rental->waktu_mulai?->format('d/m/Y') ?? $rental->tanggal_Pemesanan ?? '-' }}
                                        </td>
                                        <td data-label="Durasi">{{ $rental->ringkasPaket() }}</td>
                                        <td data-label="Total">
                                            @if ($rental->paket === 'open_time' && $rental->status !== 'selesai')
                                                <span class="text-muted">Dihitung saat selesai</span>
                                            @else
                                                <span class="app-cell-strong">@rupiah($rental->Total_harga)</span>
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
                @endif
            </div>
        </div>
    @endif
@endsection
