<div class="container-fluid pt-4 px-4">
    <div class="app-page-head">
        <div>
            <span class="app-kicker">{{ auth()->user()->role === 'kasir' ? 'Inventaris' : 'Ketersediaan' }}</span>
            <h1 class="mt-2 mb-0" data-no-split>{{ auth()->user()->role === 'kasir' ? 'Playstation' : 'Unit Tersedia' }}</h1>
            <p class="app-page-desc">
                {{ auth()->user()->role === 'kasir'
                    ? 'Kelola unit, harga sewa, dan foto Playstation.'
                    : 'Unit Playstation yang sedang kosong dan bisa dipesan sekarang.' }}
            </p>
        </div>
        @if (auth()->user()->role === 'kasir')
            <button wire:click="create" class="btn btn-primary">
                <i class="fa fa-plus" aria-hidden="true"></i> Tambah Playstation
            </button>
        @endif
    </div>

    @if (session()->has('success'))
        <div class="alert alert-success app-flash" role="status">
            <i class="fa fa-check-circle" aria-hidden="true"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if (session()->has('error'))
        <div class="alert alert-danger app-flash" role="alert">
            <i class="fa fa-exclamation-circle" aria-hidden="true"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <div class="app-panel" wire:loading.class="is-loading"
        wire:loading.attr="aria-busy"
        wire:target="gotoPage,nextPage,previousPage,setPage">
        <x-table-skeleton :rows="5" :columns="auth()->user()->role === 'kasir' ? 6 : 5" />
        <div class="table-responsive app-table-wrap">
            <table class="table app-table">
                <thead>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Type</th>
                        <th scope="col">Serial Number</th>
                        <th scope="col">Harga / Jam</th>
                        <th scope="col">Foto</th>
                        @if (auth()->user()->role === 'kasir')
                            <th scope="col" class="text-end">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($playstation as $data)
                        <tr wire:key="ps-{{ $data->id }}">
                            <th scope="row" data-label="No">{{ $playstation->firstItem() + $loop->index }}</th>
                            <td data-label="Type"><span class="app-cell-strong">{{ $data->Type }}</span></td>
                            <td data-label="Serial Number">{{ $data->no_seri }}</td>
                            <td data-label="Harga / Jam"><span class="app-cell-strong">@rupiah($data->harga_sewa)</span></td>
                            <td data-label="Foto">
                                <div class="app-thumb">
                                    @if ($data->foto)
                                        <img src="{{ asset('storage/playstation/' . $data->foto) }}" alt="{{ $data->Type }}">
                                    @else
                                        <span class="app-thumb-empty"><i class="fa fa-image" aria-hidden="true"></i></span>
                                    @endif
                                </div>
                            </td>
                            @if (auth()->user()->role === 'kasir')
                                <td data-label="Aksi" class="text-end">
                                    <div class="app-row-actions">
                                        <button class="btn btn-secondary btn-sm"
                                            wire:click="edit({{ $data->id }})"
                                            aria-label="Edit unit {{ $data->Type }}">
                                            <i class="fa fa-pen" aria-hidden="true"></i> Edit
                                        </button>
                                        <a class="btn btn-secondary btn-sm" target="_blank"
                                            href="{{ route('unit.extend', $data->id) }}">
                                            <i class="fa fa-link" aria-hidden="true"></i> Link Extend
                                        </a>
                                        <button class="btn btn-danger btn-sm"
                                            wire:click="destroy({{ $data->id }})"
                                            wire:confirm="Hapus unit {{ $data->Type }}?">
                                            <i class="fa fa-trash" aria-hidden="true"></i> Hapus
                                        </button>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->role === 'kasir' ? 6 : 5 }}">
                                <div class="app-empty">
                                    <span class="app-empty-icon"><i class="fa fa-gamepad" aria-hidden="true"></i></span>
                                    <strong>{{ auth()->user()->role === 'kasir' ? 'Belum ada unit Playstation' : 'Tidak ada unit kosong saat ini' }}</strong>
                                    <span>{{ auth()->user()->role === 'kasir'
                                        ? 'Tambahkan unit pertama untuk mulai menerima booking.'
                                        : 'Coba cek kembali beberapa saat lagi atau lihat jadwal unit.' }}</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="app-table-foot">
            <span class="app-table-count">
                Menampilkan {{ $playstation->firstItem() ?? 0 }}–{{ $playstation->lastItem() ?? 0 }} dari {{ $playstation->total() }} unit
            </span>
            {{ $playstation->links() }}
        </div>
    </div>

    @if (auth()->user()->role === 'kasir')
        @if ($addPage)
            @include('playstation.create')
        @endif
        @if ($editPage)
            @include('playstation.edit')
        @endif
    @endif
</div>
