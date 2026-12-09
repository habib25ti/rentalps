@extends('layout.app')
@section('title', 'Identitas Brand - ' . config('psone.nama_usaha'))

@section('content')
    <div class="container-fluid pt-4 px-4">
        <div class="bg-light rounded p-4">
            <div class="d-flex flex-wrap align-items-start justify-content-between gap-3 mb-4">
                <div>
                    <h6 class="mb-1">Identitas Brand</h6>
                    <p class="text-muted mb-0">
                        Logo bersama ini dipakai di landing page, sidebar dashboard, dan halaman login/register.
                    </p>
                </div>
                <a href="{{ route('landing') }}" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm">
                    <i class="fa fa-external-link-alt me-1"></i>Lihat Landing Page
                </a>
            </div>

            <div class="row g-4 align-items-start">
                <div class="col-md-4">
                    <div class="bg-white border rounded p-4 text-center">
                        <img src="{{ $logoUrl }}" alt="Logo {{ config('psone.nama_usaha') }}"
                            style="width: 96px; height: 96px; object-fit: contain; margin: 0 auto;">
                        <div class="mt-3 fw-semibold">{{ config('psone.nama_usaha') }}</div>
                        <div class="text-muted small">Logo aktif</div>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="bg-white border rounded p-4">
                        <h6 class="mb-3">Logo Tersinkron</h6>
                        <p class="text-muted mb-2">
                            File logo disimpan sekali sebagai aset publik dan dipakai bersama oleh seluruh halaman.
                        </p>
                        <p class="text-muted small mb-0">
                            Lokasi: <code>{{ \App\Support\Branding::SHARED_LOGO }}</code>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
