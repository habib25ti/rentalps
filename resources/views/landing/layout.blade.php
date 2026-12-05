<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('psone.nama_usaha') . ' — Rental PS4 & PS5 Rumbai')</title>
    <meta name="description" content="@yield('description', 'Rental PlayStation 4 dan PlayStation 5 di Rumbai, Pekanbaru. Cek jadwal unit, pilih paket, dan booking online di ' . config('psone.nama_usaha') . '.')">
    <meta name="theme-color" content="#050505">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    @if (!empty($logoUrl))
        <link rel="icon" href="{{ $logoUrl }}">
    @else
        <link rel="icon" href="{{ asset('favicon.ico') }}">
    @endif

    <link href="{{ asset('assets/css/landing.css') }}?v=1" rel="stylesheet">
    <script>document.documentElement.classList.add('rgh-js');</script>
</head>

<body class="rgh-body">
    <a class="rgh-skip-link" href="#main-content">Lewati ke konten utama</a>

    @include('landing.partials.navbar', ['logoUrl' => $logoUrl ?? null])

    <main id="main-content">
        @yield('content')
    </main>

    @include('landing.partials.footer', [
        'logoUrl' => $logoUrl ?? null,
        'waUrl' => $waUrl ?? null,
        'alamat' => $alamat ?? null,
        'mapsUrl' => $mapsUrl ?? null,
        'instagram' => $instagram ?? null,
        'jamOperasional' => $jamOperasional ?? null,
    ])

    <script src="{{ asset('assets/js/landing.js') }}?v=1" defer></script>
</body>

</html>
