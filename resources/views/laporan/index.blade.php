@extends('layout.app')
@section('title', 'Transaksi - ' . config('psone.nama_usaha'))

@section('content')
    @livewire('LaporanComponent')
@endsection
