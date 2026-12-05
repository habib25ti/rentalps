@extends('layout.app')
@section('title', 'Home - ' . config('psone.nama_usaha'))

@section('content')
    @if (auth()->user()->role === 'kasir')
        @include('layout.card')
        @livewire('dashboard-kasir-component')
    @else
        {{-- Pelanggan: langsung melihat Live Slot Board --}}
        @livewire('jadwal-slot-component')
    @endif
@endsection
