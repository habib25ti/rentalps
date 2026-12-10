@extends('layout.app')
@section('title', 'Playstation - ' . config('psone.nama_usaha'))

@section('content')
    @livewire('PlaystationComponent')
    @if (auth()->user()->role === 'pelanggan')
        {{-- Booking memakai ulang workflow yang sudah ada, ditampilkan sebagai modal. --}}
        @livewire('TransaksiComponent')
    @endif
@endsection
