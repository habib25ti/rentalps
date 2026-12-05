@php($tahunSekarang = date('Y'))
<footer class="footer">
    <div class="footer-inner">
        <div>
            &copy; {{ $tahunSekarang }} <a href="{{ route('beranda') }}">{{ config('psone.nama_usaha') }}</a>. All rights reserved.
        </div>
        <div class="footer-meta">
            <span class="footer-dot" aria-hidden="true"></span>
            <span>Rental Playstation Dashboard</span>
        </div>
    </div>
</footer>
