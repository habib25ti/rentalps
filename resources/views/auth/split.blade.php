@php
    $brandLogo = \App\Support\Branding::logoUrl();
    $namaUsaha = config('psone.nama_usaha');
    $isRegister = $authMode === 'register';
    $showLoginErrors = ! $isRegister && $errors->any();
    $showRegisterErrors = $isRegister && $errors->any();
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>{{ $isRegister ? 'Daftar' : 'Masuk' }} - {{ $namaUsaha }}</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="description" content="{{ $isRegister ? 'Daftar akun pelanggan' : 'Masuk ke dashboard' }} rental PlayStation {{ $namaUsaha }}.">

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
    <link href="{{ asset('assets/css/auth.css') }}?v=5" rel="stylesheet">
</head>

<body class="auth-body">
    <div class="auth-shell {{ $isRegister ? 'is-register' : '' }}" id="authShell"
        data-auth-mode="{{ $authMode }}"
        data-login-url="{{ route('login') }}"
        data-register-url="{{ route('register') }}"
        data-title-login="Masuk - {{ $namaUsaha }}"
        data-title-register="Daftar - {{ $namaUsaha }}">

        <!-- ============================ INFORMATION PANEL ============================ -->
        <aside class="auth-aside" aria-label="Informasi akun">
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

            <span class="auth-aside-compact-tag" data-auth-compact>{{ $isRegister ? 'Daftar akun' : 'Masuk akun' }}</span>

            <div class="auth-aside-stage">
                <!-- Login copy -->
                <div class="auth-aside-content auth-aside-content--login" data-auth-content="login"
                    @if ($isRegister) aria-hidden="true" inert @endif>
                    <span class="auth-kicker">Control Panel</span>
                    <h2 class="auth-aside-title">Welcome Back!</h2>
                    <p class="auth-aside-copy">
                        Masuk untuk melanjutkan ke dashboard {{ $namaUsaha }}. Pantau unit,
                        transaksi, dan jadwal main dalam satu tempat.
                    </p>
                    <ul class="auth-feature-list">
                        <li><i class="fa fa-gamepad" aria-hidden="true"></i><span>Pantau unit dan slot secara real-time</span></li>
                        <li><i class="fa fa-receipt" aria-hidden="true"></i><span>Konfirmasi transaksi lebih cepat</span></li>
                        <li><i class="fa fa-chart-line" aria-hidden="true"></i><span>Laporan pendapatan yang mudah dibaca</span></li>
                    </ul>
                    <a href="{{ route('register') }}" class="auth-aside-cta" data-auth-switch="register">
                        Create Account
                        <i class="fa fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>

                <!-- Register copy -->
                <div class="auth-aside-content auth-aside-content--register" data-auth-content="register"
                    @if (! $isRegister) aria-hidden="true" inert @endif>
                    <span class="auth-kicker">Pelanggan Baru</span>
                    <h2 class="auth-aside-title">Hello, Friend!</h2>
                    <p class="auth-aside-copy">
                        Satu akun untuk semua sesi bermain. Daftar untuk memesan unit,
                        memilih jadwal, dan menikmati pengalaman main yang lebih mudah.
                    </p>
                    <ul class="auth-feature-list">
                        <li><i class="fa fa-calendar-check" aria-hidden="true"></i><span>Booking unit tanpa antre</span></li>
                        <li><i class="fa fa-clock" aria-hidden="true"></i><span>Pantau durasi dan riwayat bermain</span></li>
                        <li><i class="fa fa-shield-alt" aria-hidden="true"></i><span>Data akun tersimpan dengan aman</span></li>
                    </ul>
                    <a href="{{ route('login') }}" class="auth-aside-cta" data-auth-switch="login">
                        Sign In
                        <i class="fa fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>

            <div class="auth-aside-foot">
                <a href="{{ route('landing') }}"><i class="fa fa-arrow-left" aria-hidden="true"></i>Kembali ke beranda</a>
            </div>
        </aside>

        <!-- ============================== FORM PANEL =============================== -->
        <main class="auth-main">
            <!-- Login form -->
            <section class="auth-form-panel auth-form-panel--login" data-auth-panel="login"
                @if ($isRegister) aria-hidden="true" inert @endif>
                <div class="auth-form-inner">
                    <div class="auth-heading">
                        <span class="auth-kicker">Masuk</span>
                        <h1>Selamat datang kembali</h1>
                        <p>Masuk untuk melanjutkan ke dashboard {{ $namaUsaha }}.</p>
                    </div>

                    @if ($showLoginErrors)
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
                                <input type="email" name="email" value="{{ $showLoginErrors ? old('email') : '' }}"
                                    class="auth-input @if ($showLoginErrors && $errors->has('email')) is-invalid @endif"
                                    id="floatingInput" placeholder="name@example.com"
                                    autocomplete="email" required @if (! $isRegister) autofocus @endif
                                    aria-invalid="{{ $showLoginErrors && $errors->has('email') ? 'true' : 'false' }}"
                                    @if ($showLoginErrors && $errors->has('email')) aria-describedby="emailError" @endif>
                                <span class="auth-valid-mark" aria-hidden="true"><i class="fa fa-check"></i></span>
                            </div>
                            @if ($showLoginErrors)
                                @error('email')
                                    <span class="auth-error" id="emailError" role="alert">
                                        <i class="fa fa-exclamation-circle" aria-hidden="true"></i>{{ $message }}
                                    </span>
                                @enderror
                            @endif
                            <span class="auth-error" data-client-error hidden></span>
                        </div>

                        <div class="auth-field">
                            <label class="auth-label" for="floatingPassword">Password</label>
                            <div class="auth-control has-toggle">
                                <input type="password" name="password"
                                    class="auth-input @if ($showLoginErrors && $errors->has('password')) is-invalid @endif"
                                    id="floatingPassword" placeholder="Masukkan password"
                                    autocomplete="current-password" required
                                    aria-invalid="{{ $showLoginErrors && $errors->has('password') ? 'true' : 'false' }}"
                                    @if ($showLoginErrors && $errors->has('password')) aria-describedby="passwordError" @endif>
                                <span class="auth-valid-mark" aria-hidden="true"><i class="fa fa-check"></i></span>
                                <button type="button" class="auth-toggle" data-password-toggle="floatingPassword"
                                    aria-label="Tampilkan password" aria-pressed="false">
                                    <i class="fa fa-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                            @if ($showLoginErrors)
                                @error('password')
                                    <span class="auth-error" id="passwordError" role="alert">
                                        <i class="fa fa-exclamation-circle" aria-hidden="true"></i>{{ $message }}
                                    </span>
                                @enderror
                            @endif
                            <span class="auth-error" data-client-error hidden></span>
                        </div>

                        <button type="submit" class="auth-submit" data-auth-submit data-loading-text="Memverifikasi...">
                            <span class="auth-btn-spinner" aria-hidden="true"></span>
                            <span class="auth-btn-label">Masuk</span>
                            <i class="fa fa-arrow-right auth-btn-icon" aria-hidden="true"></i>
                        </button>

                        <p class="auth-switch">Belum punya akun?
                            <a href="{{ route('register') }}" data-auth-switch="register">Daftar</a>
                        </p>
                    </form>
                </div>
            </section>

            <!-- Register form -->
            <section class="auth-form-panel auth-form-panel--register" data-auth-panel="register"
                @if (! $isRegister) aria-hidden="true" inert @endif>
                <div class="auth-form-inner">
                    <div class="auth-heading">
                        <span class="auth-kicker">Daftar</span>
                        <h1>Buat akun baru</h1>
                        <p>Isi data di bawah untuk mulai memesan di {{ $namaUsaha }}.</p>
                    </div>

                    @if ($isRegister && session()->has('success'))
                        <div class="auth-alert" role="status">
                            <i class="fa fa-check-circle" aria-hidden="true"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    @if ($showRegisterErrors)
                        <div class="auth-alert auth-alert-danger" role="alert">
                            <i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
                            <span>Periksa kembali data yang kamu masukkan.</span>
                        </div>
                    @endif

                    <form action="{{ route('register.store') }}" method="POST" data-auth-form>
                        @csrf

                        <div class="auth-field">
                            <label class="auth-label" for="registerName">Nama lengkap</label>
                            <div class="auth-control">
                                <input type="text" name="name" value="{{ $showRegisterErrors ? old('name') : '' }}"
                                    class="auth-input @if ($showRegisterErrors && $errors->has('name')) is-invalid @endif"
                                    id="registerName" placeholder="Nama lengkap"
                                    autocomplete="name" required @if ($isRegister) autofocus @endif
                                    aria-invalid="{{ $showRegisterErrors && $errors->has('name') ? 'true' : 'false' }}"
                                    @if ($showRegisterErrors && $errors->has('name')) aria-describedby="registerNameError" @endif>
                                <span class="auth-valid-mark" aria-hidden="true"><i class="fa fa-check"></i></span>
                            </div>
                            @if ($showRegisterErrors)
                                @error('name')
                                    <span class="auth-error" id="registerNameError" role="alert">
                                        <i class="fa fa-exclamation-circle" aria-hidden="true"></i>{{ $message }}
                                    </span>
                                @enderror
                            @endif
                            <span class="auth-error" data-client-error hidden></span>
                        </div>

                        <div class="auth-field">
                            <label class="auth-label" for="registerEmail">Email</label>
                            <div class="auth-control">
                                <input type="email" name="email" value="{{ $showRegisterErrors ? old('email') : '' }}"
                                    class="auth-input @if ($showRegisterErrors && $errors->has('email')) is-invalid @endif"
                                    id="registerEmail" placeholder="name@example.com"
                                    autocomplete="email" required
                                    aria-invalid="{{ $showRegisterErrors && $errors->has('email') ? 'true' : 'false' }}"
                                    @if ($showRegisterErrors && $errors->has('email')) aria-describedby="registerEmailError" @endif>
                                <span class="auth-valid-mark" aria-hidden="true"><i class="fa fa-check"></i></span>
                            </div>
                            @if ($showRegisterErrors)
                                @error('email')
                                    <span class="auth-error" id="registerEmailError" role="alert">
                                        <i class="fa fa-exclamation-circle" aria-hidden="true"></i>{{ $message }}
                                    </span>
                                @enderror
                            @endif
                            <span class="auth-error" data-client-error hidden></span>
                        </div>

                        <div class="auth-field">
                            <label class="auth-label" for="registerPassword">Password</label>
                            <div class="auth-control has-toggle">
                                <input type="password" name="password"
                                    class="auth-input @if ($showRegisterErrors && $errors->has('password')) is-invalid @endif"
                                    id="registerPassword" placeholder="Buat password"
                                    autocomplete="new-password" required
                                    aria-invalid="{{ $showRegisterErrors && $errors->has('password') ? 'true' : 'false' }}"
                                    @if ($showRegisterErrors && $errors->has('password')) aria-describedby="registerPasswordError" @endif>
                                <span class="auth-valid-mark" aria-hidden="true"><i class="fa fa-check"></i></span>
                                <button type="button" class="auth-toggle" data-password-toggle="registerPassword"
                                    aria-label="Tampilkan password" aria-pressed="false">
                                    <i class="fa fa-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                            @if ($showRegisterErrors)
                                @error('password')
                                    <span class="auth-error" id="registerPasswordError" role="alert">
                                        <i class="fa fa-exclamation-circle" aria-hidden="true"></i>{{ $message }}
                                    </span>
                                @enderror
                            @endif
                            <span class="auth-error" data-client-error hidden></span>
                        </div>

                        <button type="submit" class="auth-submit" data-auth-submit data-loading-text="Mendaftarkan...">
                            <span class="auth-btn-spinner" aria-hidden="true"></span>
                            <span class="auth-btn-label">Daftar</span>
                            <i class="fa fa-arrow-right auth-btn-icon" aria-hidden="true"></i>
                        </button>

                        <p class="auth-switch">Sudah punya akun?
                            <a href="{{ route('login') }}" data-auth-switch="login">Masuk</a>
                        </p>
                    </form>
                </div>
            </section>
        </main>
    </div>

    <script src="{{ asset('assets/js/auth.js') }}?v=3"></script>
</body>

</html>
