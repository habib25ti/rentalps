@extends('layout.app')
@section('title', 'Transaksi - ' . config('psone.nama_usaha'))

@section('content')
@livewire('LihatComponent')
    @livewire('TransaksiComponent')
@endsection
