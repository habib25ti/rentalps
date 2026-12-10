@extends('layout.app')
@section('title', (auth()->user()->role === 'pelanggan' ? 'Riwayat Rental' : 'Transaksi') . ' - ' . config('psone.nama_usaha'))

@section('content')
    @livewire('LihatComponent')
@endsection
