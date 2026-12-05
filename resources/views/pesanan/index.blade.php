@extends('layout.app')
@section('title', 'Pesanan Menu - ' . config('psone.nama_usaha'))

@section('content')
    @livewire('pesanan-menu-component')
@endsection
