@extends('layout.app')
@section('title', 'Pengaturan Brand - ' . config('psone.nama_usaha'))

@section('content')
    <div class="container-fluid pt-4 px-4">
        <div class="bg-light rounded p-4">
            <div class="d-flex flex-wrap align-items-start justify-content-between gap-3 mb-4">
                <div>
                    <h6 class="mb-1">Pengaturan Brand</h6>
                    <p class="text-muted mb-0">
                        Upload logo usaha. Logo akan otomatis tampil di landing page,
                        sidebar dashboard, dan halaman login/register.
                    </p>
                </div>
                <a href="{{ route('landing') }}" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm">
                    <i class="fa fa-external-link-alt me-1"></i>Lihat Landing Page
                </a>
            </div>

            @if (session()->has('success'))
                <div class="alert alert-success" role="alert">{{ session('success') }}</div>
            @endif

            @error('logo')
                <div class="alert alert-danger" role="alert">{{ $message }}</div>
            @enderror

            <div class="row g-4 align-items-start">
                <div class="col-md-4">
                    <div class="bg-white border rounded p-4 text-center">
                        <div id="logo-preview-wrap">
                            @if ($logoUrl)
                                <img id="logo-preview" src="{{ $logoUrl }}" alt="Logo {{ config('psone.nama_usaha') }}"
                                    style="max-width: 100%; max-height: 140px; object-fit: contain; margin: 0 auto;">
                            @else
                                <div id="logo-preview-fallback"
                                    style="width: 96px; height: 96px; margin: 0 auto; display: flex; align-items: center; justify-content: center; border-radius: 18px; background: #222e3c; color: #fff; font-size: 2rem; font-weight: 700;">
                                    {{ strtoupper(substr(config('psone.nama_usaha'), 0, 1)) }}
                                </div>
                                <img id="logo-preview" src="" alt="Pratinjau logo" class="d-none"
                                    style="max-width: 100%; max-height: 140px; object-fit: contain; margin: 0 auto;">
                            @endif
                        </div>
                        <div class="mt-3 fw-semibold">{{ config('psone.nama_usaha') }}</div>
                        <div class="text-muted small">Logo saat ini</div>
                    </div>
                    <p class="text-muted small mt-3 mb-0">
                        Rekomendasi: gambar persegi atau horizontal dengan latar transparan,
                        ukuran maksimal 2 MB (JPG, PNG, atau WebP).
                    </p>
                </div>

                <div class="col-md-8">
                    <div class="bg-white border rounded p-4">
                        <h6 class="mb-3">Upload Logo Baru</h6>
                        <form action="{{ route('pengaturan.logo') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label for="logo" class="form-label">File logo</label>
                                <input class="form-control" type="file" id="logo" name="logo"
                                    accept="image/png,image/jpeg,image/webp" required>
                                <div class="form-text">
                                    Logo lama akan diganti otomatis setelah upload berhasil.
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-upload me-1"></i>Upload Logo
                            </button>
                        </form>

                        @if ($logoUrl)
                            <hr class="my-4">
                            <h6 class="mb-2">Hapus Logo</h6>
                            <p class="text-muted small mb-3">
                                Setelah dihapus, dashboard dan landing page akan memakai monogram
                                huruf awal nama usaha.
                            </p>
                            <form action="{{ route('pengaturan.logo.hapus') }}" method="POST"
                                onsubmit="return confirm('Hapus logo brand saat ini?');">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger">
                                    <i class="fa fa-trash me-1"></i>Hapus Logo
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            var input = document.getElementById('logo');
            var preview = document.getElementById('logo-preview');
            var fallback = document.getElementById('logo-preview-fallback');

            if (!input || !preview) {
                return;
            }

            input.addEventListener('change', function () {
                var file = input.files && input.files[0];
                if (!file) {
                    return;
                }

                var reader = new FileReader();
                reader.onload = function (event) {
                    preview.src = event.target.result;
                    preview.classList.remove('d-none');
                    if (fallback) {
                        fallback.classList.add('d-none');
                    }
                };
                reader.readAsDataURL(file);
            });
        })();
    </script>
@endsection
