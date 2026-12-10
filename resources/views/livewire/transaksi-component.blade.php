<div class="container-fluid pt-4 px-4" id="booking-result">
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

    {{-- Booking berhasil: kirim pesan terformat ke WhatsApp kasir & lihat nota --}}
    @if ($booking)
        <div class="alert alert-info" role="alert">
            <b>Booking {{ $booking->nomor() }}</b> ({{ $booking->labelUnit() }}, {{ $booking->labelPaket() }},
            {{ $booking->waktu_mulai->format('d/m/Y') }} {{ $booking->rentangJam() }}) tersimpan.
            Kirim detail ke kasir agar cepat dikonfirmasi.
            <div class="mt-2">
                @if ($booking->waKasirUrl())
                    <a class="btn btn-sm btn-success" target="_blank" rel="noopener"
                        href="{{ $booking->waKasirUrl() }}"><i class="fab fa-whatsapp me-1"></i>Kirim via WhatsApp</a>
                @endif
                <a class="btn btn-sm btn-outline-secondary" target="_blank"
                    href="{{ route('transaksi.nota', $booking->id) }}">Lihat Nota</a>
            </div>
        </div>
    @endif

    @if ($addPage)
        @include('transaksi.create')
    @endif
</div>
