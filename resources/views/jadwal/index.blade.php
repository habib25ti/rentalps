@extends(auth()->check() ? 'layout.app' : 'layout.public')
@section('title', 'Jadwal Unit - ' . config('psone.nama_usaha'))

@section('content')
    @livewire('jadwal-slot-component')
@endsection
