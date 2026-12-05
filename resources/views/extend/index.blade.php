@extends(auth()->check() ? 'layout.app' : 'layout.public')
@section('title', 'Cek Status Extend - ' . config('psone.nama_usaha'))

@section('content')
    @livewire('extend-component', ['playstation' => $playstation])
@endsection
