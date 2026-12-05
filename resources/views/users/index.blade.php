@extends('layout.app')
@section('title', 'User - ' . config('psone.nama_usaha'))

@section('content')
    @livewire('UsersComponent')
@endsection
