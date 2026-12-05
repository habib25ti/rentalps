@php
    $brandLogo = \App\Support\Branding::logoUrl();
    $namaUsaha = config('psone.nama_usaha');
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Masuk - {{ $namaUsaha }}</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="description" content="Masuk ke dashboard rental PlayStation {{ $namaUsaha }}.">

    <!-- Favicon -->
    <link href="{{ $brandLogo ?: asset('assets/img/favicon.ico') }}" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Base + legacy theme -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/tema-gaming.css') }}?v=1" rel="stylesheet">
    <link href="{{ asset('assets/css/adminkit-theme.css') }}?v=1" rel="stylesheet">

    <!-- Auth theme (loaded last) -->
    <link href="{{ asset('assets/css/auth.css') }}?v=1" rel="stylesheet">
</head>

<body class="auth-body">
    <div class="auth-shell">
        <!-- Welcome panel -->
        <aside class="auth-aside">
            <a href="{{ route('landing') }}" class="auth-brand" aria-label="{{ $namaUsaha }}">
                <span class="auth-brand-mark">
                    @if ($brandLogo)
                        <img src="{{ $brandLogo }}" alt="Logo {{ $namaUsaha }}">
                    @else
                        {{ strtoupper(substr($namaUsaha, 0, 1)) }}
                    @endif
                </span>
                <span class="auth-brand-text">
                    <span class="auth-brand-name">{{ $namaUsaha }}</span>
                    <span class="auth-brand-sub">Rental PlayStation</span>
                </span>
            </a>

            <span class="auth-aside-compact-tag">Rental PlayStation</span>

            <div class="auth-aside-body">
                <span class="auth-kicker">Control Panel</span>
                <h2 class="auth-aside-title">Masuk ke pusat kendali rental.</h2>
                <p class="auth-aside-copy">Kelola unit, transaksi, dan pesanan dari satu dashboard yang rapi.</p>
                <ul class="auth-feature-list">
                    <li><i class="fa fa-gamepad" aria-hidden="true"></i><span>Pantau unit dan slot secara real-time</span></li>
                    <li><i class="fa fa-receipt" aria-hidden="true"></i><span>Konfirmasi transaksi lebih cepat</span></li>
                    <li><i class="fa fa-chart-line" aria-hidden="true"></i><span>Laporan pendapatan yang mudah dibaca</span></li>
                </ul>
            </div>

            <div class="auth-aside-foot">
                <a href="{{ route('landing') }}"><i class="fa fa-arrow-left" aria-hidden="true"></i>Kembali ke beranda</a>
            </div>
        </aside>

        <!-- Form panel -->
        <main class="auth-main">
            <div class="auth-panel">
                <div class="auth-heading">
                    <span class="auth-kicker">Masuk</span>
                    <h1>Selamat datang kembali</h1>
                    <p>Masuk untuk melanjutkan ke dashboard {{ $namaUsaha }}.</p>
                </div>

                @if ($errors->any())
                    <div class="auth-alert auth-alert-danger" role="alert">
                        <i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
                        <span>Periksa kembali data yang kamu masukkan.</span>
                    </div>
                @endif

                <form action="{{ route('login.proses') }}" method="POST" data-auth-form>
                    @csrf

                    <div class="auth-field">
                        <label class="auth-label" for="floatingInput">Email</label>
                        <div class="auth-control">
                            <input type="email" name="email" value="{{ old('email') }}"
                                class="auth-input @error('email') is-invalid @enderror"
                                id="floatingInput" placeholder="name@example.com"
                                autocomplete="email" required autofocus
                                aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                                @if ($errors->has('email')) aria-describedby="emailError" @endif>
                            <span class="auth-valid-mark" aria-hidden="true"><i class="fa fa-check"></i></span>
                        </div>
                        @error('email')
                            <span class="auth-error" id="emailError" role="alert">
                                <i class="fa fa-exclamation-circle" aria-hidden="true"></i>{{ $message }}
                            </span>
                        @enderror
                        <span class="auth-error" data-client-error hidden></span>
                    </div>

                    <div class="auth-field">
                        <label class="auth-label" for="floatingPassword">Password</label>
                        <div class="auth-control has-toggle">
                            <input type="password" name="password"
                                class="auth-input @error('password') is-invalid @enderror"
                                id="floatingPassword" placeholder="Masukkan password"
                                autocomplete="current-password" required
                                aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                                @if ($errors->has('password')) aria-describedby="passwordError" @endif>
                            <span class="auth-valid-mark" aria-hidden="true"><i class="fa fa-check"></i></span>
                            <button type="button" class="auth-toggle" data-password-toggle="floatingPassword"
                                aria-label="Tampilkan password" aria-pressed="false">
                                <i class="fa fa-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                        @error('password')
                            <span class="auth-error" id="passwordError" role="alert">
                                <i class="fa fa-exclamation-circle" aria-hidden="true"></i>{{ $message }}
                            </span>
                        @enderror
                        <span class="auth-error" data-client-error hidden></span>
                    </div>

                    <button type="submit" class="auth-submit" data-auth-submit data-loading-text="Memverifikasi...">
                        <span class="auth-btn-spinner" aria-hidden="true"></span>
                        <span class="auth-btn-label">Masuk</span>
                        <i class="fa fa-arrow-right auth-btn-icon" aria-hidden="true"></i>
                    </button>

                    <p class="auth-switch">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
                </form>

                <div class="auth-back">
                    <a href="{{ route('landing') }}"><i class="fa fa-arrow-left" aria-hidden="true"></i>Kembali ke beranda</a>
                </div>
            </div>
        </main>
    </div>

    <script src="{{ asset('assets/js/auth.js') }}?v=1"></script>
</body>

</html>
