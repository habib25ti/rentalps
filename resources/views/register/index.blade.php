@php
    $brandLogo = \App\Support\Branding::logoUrl();
    $namaUsaha = config('psone.nama_usaha');
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Daftar - {{ $namaUsaha }}</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="description" content="Daftar akun pelanggan rental PlayStation {{ $namaUsaha }}.">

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
                <span class="auth-kicker">Pelanggan Baru</span>
                <h2 class="auth-aside-title">Satu akun untuk semua sesi bermain.</h2>
                <p class="auth-aside-copy">Daftar untuk memesan unit, memilih jadwal, dan memesan menu langsung dari web.</p>
                <ul class="auth-feature-list">
                    <li><i class="fa fa-calendar-check" aria-hidden="true"></i><span>Booking unit tanpa antre</span></li>
                    <li><i class="fa fa-utensils" aria-hidden="true"></i><span>Pesan menu favorit lebih awal</span></li>
                    <li><i class="fa fa-clock" aria-hidden="true"></i><span>Pantau durasi bermain</span></li>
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
                    <span class="auth-kicker">Daftar</span>
                    <h1>Buat akun baru</h1>
                    <p>Isi data di bawah untuk mulai memesan di {{ $namaUsaha }}.</p>
                </div>

                @if (session()->has('success'))
                    <div class="auth-alert" role="status">
                        <i class="fa fa-check-circle" aria-hidden="true"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="auth-alert auth-alert-danger" role="alert">
                        <i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
                        <span>Periksa kembali data yang kamu masukkan.</span>
                    </div>
                @endif

                <form action="{{ route('register.store') }}" method="POST" data-auth-form>
                    @csrf

                    <div class="auth-field">
                        <label class="auth-label" for="floatingText">Nama lengkap</label>
                        <div class="auth-control">
                            <input type="text" name="name" value="{{ old('name') }}"
                                class="auth-input @error('name') is-invalid @enderror"
                                id="floatingText" placeholder="Nama lengkap"
                                autocomplete="name" required autofocus
                                aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"
                                @if ($errors->has('name')) aria-describedby="nameError" @endif>
                            <span class="auth-valid-mark" aria-hidden="true"><i class="fa fa-check"></i></span>
                        </div>
                        @error('name')
                            <span class="auth-error" id="nameError" role="alert">
                                <i class="fa fa-exclamation-circle" aria-hidden="true"></i>{{ $message }}
                            </span>
                        @enderror
                        <span class="auth-error" data-client-error hidden></span>
                    </div>

                    <div class="auth-field">
                        <label class="auth-label" for="floatingInput">Email</label>
                        <div class="auth-control">
                            <input type="email" name="email" value="{{ old('email') }}"
                                class="auth-input @error('email') is-invalid @enderror"
                                id="floatingInput" placeholder="name@example.com"
                                autocomplete="email" required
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
                                id="floatingPassword" placeholder="Buat password"
                                autocomplete="new-password" required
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

                    <button type="submit" class="auth-submit" data-auth-submit data-loading-text="Mendaftarkan...">
                        <span class="auth-btn-spinner" aria-hidden="true"></span>
                        <span class="auth-btn-label">Daftar</span>
                        <i class="fa fa-arrow-right auth-btn-icon" aria-hidden="true"></i>
                    </button>

                    <p class="auth-switch">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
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
