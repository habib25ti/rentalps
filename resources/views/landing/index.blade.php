@extends('landing.layout')

@section('title', config('psone.nama_usaha') . ' — Rental PS4 & PS5 Rumbai, Pekanbaru')
@section('description', 'Rental PlayStation 4 dan PlayStation 5 di Rumbai, Pekanbaru. Cek jadwal unit, pilih paket, dan booking online di ' . config('psone.nama_usaha') . '.')

@section('content')
    @include('landing.partials.hero', [
        'totalUnits' => $totalUnits,
        'totalMenus' => $totalMenus,
        'jamOperasional' => $jamOperasional,
        'jamBooking' => $jamBooking,
        'waUrl' => $waUrl,
    ])

    @include('landing.partials.advantages')

    @include('landing.partials.packages', [
        'categories' => $categories,
        'totalUnits' => $totalUnits,
        'waUrl' => $waUrl,
        'jamBooking' => $jamBooking,
    ])

    @include('landing.partials.how-to-rent', [
        'jamBooking' => $jamBooking,
    ])

    @if ($totalMenus > 0)
        @include('landing.partials.menu', [
            'menuGroups' => $menuGroups,
            'totalMenus' => $totalMenus,
        ])
    @endif

    @include('landing.partials.contact', [
        'alamat' => $alamat,
        'mapsUrl' => $mapsUrl,
        'waUrl' => $waUrl,
        'waKasir' => $waKasir,
        'instagram' => $instagram,
        'jamOperasional' => $jamOperasional,
        'jamBooking' => $jamBooking,
    ])
@endsection
