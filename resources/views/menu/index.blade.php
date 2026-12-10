@extends('layout.app')
@section('title', 'Menu - ' . config('psone.nama_usaha'))

@section('content')
    {{-- Menu hanya dikelola kasir. Pelanggan melihat menu sebagai konten promosi di Landing Page. --}}
    @livewire('menu-component')
@endsection
