@extends('layout.app')
@section('title', 'Playstation - ' . config('psone.nama_usaha'))

@section('content')
    @livewire('PlaystationComponent')
@endsection
