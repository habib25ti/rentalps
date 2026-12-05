@extends('layout.app')
@section('title', 'Billing - ' . config('psone.nama_usaha'))

@section('content')
    @livewire('billing-component', ['transaksi' => $transaksi])
@endsection
